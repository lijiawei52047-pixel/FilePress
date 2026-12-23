<?php
if (!defined('IN_OAOOA')) exit('Access Denied');
require_once DZZ_ROOT . 'core/api/oss.php';

class FilepressOssUpload
{
    const TTL = 86400;

    public static function library($appid, $pfid = '')
    {
        $app = C::t('pichome_vapp')->fetch($appid);
        if (!getglobal('uid') || !$app || !empty($app['isdelete']) || intval($app['type']) !== 3 ||
            !C::t('pichome_vappmember')->checkuserperm_by_appid($appid)) {
            throw new RuntimeException('No permission to upload to this library.');
        }
        if ($pfid) {
            $folder = C::t('pichome_folder')->fetch($pfid);
            if (!$folder || $folder['appid'] !== $appid || !empty($folder['isdelete']) ||
                intval($folder['level']) > intval(getglobal('pichomelevel'))) {
                throw new RuntimeException('Invalid destination folder.');
            }
        }
        return $app;
    }

    public static function validateFile($input, $app)
    {
        $name = isset($input['name']) ? $input['name'] : '';
        if (!is_string($name) || !$name || !preg_match('//u', $name) || mb_strlen($name, 'UTF-8') > 100 ||
            preg_match('~[/\\\\\x00-\x1f\x7f]~', $name)) {
            throw new InvalidArgumentException('Invalid file name.');
        }
        $size = isset($input['size']) ? $input['size'] : 0;
        if (!is_numeric($size) || $size < 1 || $size > 5 * 1024 * 1024 * 1024 * 1024 || floor($size) != $size) {
            throw new InvalidArgumentException('Invalid file size.');
        }
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        if (strlen($ext) > 15) throw new InvalidArgumentException('File extension is too long.');
        foreach (array('allowext', 'notallowext') as $field) {
            $list = preg_split('/[,;\s]+/', strtolower(str_replace('*.', '', isset($app[$field]) ? $app[$field] : '')), -1, PREG_SPLIT_NO_EMPTY);
            if (($field === 'allowext' && $list && !in_array($ext, $list, true)) ||
                ($field === 'notallowext' && in_array($ext, $list, true))) {
                throw new RuntimeException('This file type is not allowed in this library.');
            }
        }
        return array('name' => $name, 'size' => (float)$size, 'ext' => $ext);
    }

    public static function save($token, $data)
    {
        C::t('cache')->insert_cachedata_by_cachename(array(
            'cachekey' => 'OSSUPLOAD_' . $token, 'cachevalue' => serialize($data), 'dateline' => TIMESTAMP
        ), self::TTL);
    }

    public static function session($token)
    {
        if (!is_string($token) || !preg_match('/^[a-f0-9]{32}$/D', $token)) throw new RuntimeException('Invalid upload session.');
        $data = C::t('cache')->fetch_cachedata_by_cachename('OSSUPLOAD_' . $token, self::TTL);
        if (!$data || $data['uid'] != getglobal('uid') || $data['expires'] < time()) throw new RuntimeException('Upload session expired.');
        self::library($data['appid'], $data['pfid']);
        return $data;
    }

    public static function storage($id)
    {
        $storage = C::t('connect_storage')->fetch($id);
        if (!$storage || $storage['bz'] !== 'ALIOSS') throw new RuntimeException('OSS storage not found.');
        return $storage;
    }

    public static function start($input)
    {
        $appid = isset($input['appid']) ? trim($input['appid']) : '';
        $pfid = isset($input['pfid']) ? trim($input['pfid']) : '';
        $app = self::library($appid, $pfid);
        $file = self::validateFile($input, $app);
        $relative = isset($input['relativePath']) ? trim($input['relativePath'], '/') : '';
        if (strlen($relative) > 2000 || preg_match('~(?:^|/)\.\.?(?:/|$)|[\\\\\x00-\x1f]~', $relative)) throw new RuntimeException('Invalid folder path.');
        $storage = C::t('connect_storage')->fetch_default_space();
        if (!$storage || $storage['bz'] !== 'ALIOSS') throw new RuntimeException('OSS is no longer the default storage. Refresh the page.');
        $token = bin2hex(random_bytes(16));
        // The existing attachment table stores object keys in CHAR(60), extensions in CHAR(15).
        $key = 'dzz/' . date('Ym') . '/' . bin2hex(random_bytes(16)) . ($file['ext'] ? '.' . $file['ext'] : '');
        $partSize = max(8 * 1024 * 1024, ceil($file['size'] / 10000 / 1024 / 1024) * 1024 * 1024);
        $client = FilepressOss::client($storage);
        $uploadId = $client->initiateMultipartUpload($storage['bucket'], $key);
        $data = $file + array(
            'uid' => getglobal('uid'), 'appid' => $appid, 'pfid' => $pfid,
            'relativePath' => $relative, 'did' => $storage['id'], 'key' => $key,
            'uploadId' => $uploadId, 'partSize' => $partSize, 'expires' => time() + self::TTL
        );
        self::save($token, $data);
        return array('token' => $token, 'partSize' => $partSize);
    }

    public static function sign($input)
    {
        $data = self::session($input['token']);
        if (!empty($data['result']) || !empty($data['aborted'])) throw new RuntimeException('Upload session closed.');
        $part = isset($input['part']) ? intval($input['part']) : 0;
        if ($part < 1 || $part > ceil($data['size'] / $data['partSize'])) throw new RuntimeException('Invalid part number.');
        $storage = self::storage($data['did']);
        $options = array('uploadId' => $data['uploadId'], 'partNumber' => $part,
            \OSS\OssClient::OSS_CONTENT_TYPE => 'application/octet-stream');
        return array('url' => FilepressOss::client($storage, true)->signUrl($storage['bucket'], $data['key'], 900, 'PUT', $options));
    }

    public static function finish($input)
    {
        $token = $input['token'];
        $data = self::session($token);
        // Serialize completion and retries across PHP workers, including a lost completion response.
        // Folder creation is shared by concurrent files in the same library.
        $lock = 'filepress_oss_' . md5($data['appid']);
        if (!DB::result_first('SELECT GET_LOCK(%s, 5)', array($lock))) throw new RuntimeException('Upload is being finalized. Retry shortly.');
        try {
            $data = self::session($token);
            if (!empty($data['result'])) return $data['result'];
            if (!empty($data['aborted'])) throw new RuntimeException('Upload was cancelled.');
            $storage = self::storage($data['did']);
            $client = FilepressOss::client($storage);
            if (empty($data['completed']) && $client->doesObjectExist($storage['bucket'], $data['key'])) {
                // CompleteMultipartUpload may have succeeded before its response or cache write was lost.
                $data['completed'] = true;
                self::save($token, $data);
            }
            if (empty($data['completed'])) {
                // Read part sizes/ETags from OSS itself rather than trusting browser completion metadata.
                $parts = array();
                $total = 0;
                $marker = 0;
                do {
                    $page = $client->listParts($storage['bucket'], $data['key'], $data['uploadId'], array('part-number-marker' => $marker, 'max-parts' => 1000));
                    foreach ($page->getListPart() as $part) {
                        $number = $part->getPartNumber();
                        $expected = min($data['partSize'], $data['size'] - ($number - 1) * $data['partSize']);
                        if ($number !== count($parts) + 1 || (float)$part->getSize() !== (float)$expected) throw new RuntimeException('Incomplete OSS upload.');
                        $parts[] = array('PartNumber' => $number, 'ETag' => $part->getETag());
                        $total += $part->getSize();
                    }
                    $marker = $page->getNextPartNumberMarker();
                } while ($page->getIsTruncated() === 'true');
                if ($total != $data['size'] || count($parts) != ceil($data['size'] / $data['partSize'])) throw new RuntimeException('Incomplete OSS upload.');
                $client->completeMultipartUpload($storage['bucket'], $data['key'], $data['uploadId'], $parts);
                $data['completed'] = true;
                self::save($token, $data);
            }
            $meta = $client->getObjectMeta($storage['bucket'], $data['key']);
            if ((float)$meta['content-length'] !== (float)$data['size']) throw new RuntimeException('OSS file size mismatch.');
            $folder = C::t('pichome_folder')->createfolerbypath($data['appid'], $data['relativePath'], $data['pfid']);
            $fid = !empty($folder['fid']) ? $folder['fid'] : $data['pfid'];
            if ($data['relativePath'] && empty($folder['fid'])) throw new RuntimeException('Could not create destination folder.');
            self::library($data['appid'], $fid);
            if (empty($data['aid'])) {
                // Do not deduplicate globally using a checksum supplied by a browser.
                $attachment = array(
                    'filesize' => $data['size'], 'attachment' => $data['key'], 'filetype' => $data['ext'],
                    'filename' => $data['name'], 'remote' => $data['did'], 'copys' => 0,
                    'md5' => '', 'unrun' => 0, 'dateline' => TIMESTAMP
                );
                $data['aid'] = C::t('attachment')->insert($attachment, true);
                if (!$data['aid']) throw new RuntimeException('Could not save attachment.');
                self::save($token, $data);
            }
            $attach = C::t('attachment')->fetch($data['aid']);
            $existing = DB::result_first('select rid from %t where path = %s and appid = %s', array('pichome_resources_attr', $data['aid'], $data['appid']));
            if ($existing) {
                $resource = C::t('pichome_resources')->fetch_by_rid($existing);
                if (!$resource) throw new RuntimeException('Could not read uploaded resource.');
                $resource['addnum'] = 1;
            }
            else {
                $io = new io_ALIOSS();
                $resource = $io->uploadToattachment($attach, $data['appid'], $fid, isset($folder['level']) ? $folder['level'] : 0);
                if (isset($resource['error'])) throw new RuntimeException($resource['error']);
            }
            $data['result'] = array('icoarr' => array($resource), 'folder' => C::t('pichome_folder')->fetch_allfolder_by_fid($fid));
            self::save($token, $data);
            return $data['result'];
        } finally {
            DB::result_first('SELECT RELEASE_LOCK(%s)', array($lock));
        }
    }

    public static function abort($input)
    {
        $token = $input['token'];
        $data = self::session($token);
        $lock = 'filepress_oss_' . md5($data['appid']);
        if (!DB::result_first('SELECT GET_LOCK(%s, 5)', array($lock))) throw new RuntimeException('Upload is being finalized.');
        try {
            $data = self::session($token);
            if (empty($data['completed']) && empty($data['aborted'])) {
                $storage = self::storage($data['did']);
                FilepressOss::client($storage)->abortMultipartUpload($storage['bucket'], $data['key'], $data['uploadId']);
                $data['aborted'] = true;
                self::save($token, $data);
            }
        } finally {
            DB::result_first('SELECT RELEASE_LOCK(%s)', array($lock));
        }
        return array();
    }
}

function filepress_oss_upload_dispatch($operation)
{
    try {
        if (!submitcheck('oss_submit')) throw new RuntimeException('Invalid request. Refresh and try again.');
        $action = substr($operation, 4);
        if (!in_array($action, array('start', 'sign', 'finish', 'abort'), true)) throw new RuntimeException('Invalid OSS operation.');
        $result = call_user_func(array('FilepressOssUpload', $action), $_GET);
        exit(json_encode(array('success' => true, 'data' => $result)));
    } catch (Exception $e) {
        exit(json_encode(array('success' => false, 'msg' => $e->getMessage())));
    }
}
