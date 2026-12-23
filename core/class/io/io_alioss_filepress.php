<?php
if (!defined('IN_OAOOA')) {
    exit('Access Denied');
}

// Keep the legacy directory API available while adapting native libraries to the current data model.
class io_ALIOSS extends io_ALIOSS_legacy
{
    public function __construct($path = '') {}

    public function storage($path)
    {
        $parts = explode(':', $path, 3);
        $storage = C::t('connect_storage')->fetch(isset($parts[1]) ? intval($parts[1]) : 0);
        if (!$storage || $storage['bz'] !== 'ALIOSS') throw new RuntimeException('OSS storage not found.');
        return $storage;
    }

    public function init($path, $isguest = 0)
    {
        try { return FilepressOss::client($this->storage($path)); }
        catch (Exception $e) { return array('error' => $e->getMessage()); }
    }

    public function parsePath($path)
    {
        $parts = explode(':', $path, 3);
        $storage = $this->storage($path);
        $key = ltrim(isset($parts[2]) ? $parts[2] : '', '/');
        // Accept old bucket-prefixed references as well as current attachment-relative keys.
        if (strpos($key, $storage['bucket'] . '/') === 0) $key = substr($key, strlen($storage['bucket']) + 1);
        if ($key === $storage['bucket']) $key = '';
        return array('bz' => 'ALIOSS:' . $storage['id'] . ':', 'bucket' => $storage['bucket'], 'object' => $key);
    }

    public function authorize($refer = '')
    {
        global $_GET;
        try {
            if (getglobal('adminid') != 1 || !submitcheck('addspace')) throw new RuntimeException('Permission denied.');
            $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
            $old = $id ? $this->storage('ALIOSS:' . $id . ':') : array();
            $storage = FilepressOss::settings($_GET, $old);
            if ($old && ($old['bucket'] !== $storage['bucket'] || FilepressOss::region($old) !== FilepressOss::region($storage))) {
                throw new RuntimeException('Create a new storage location to use a different bucket or region.');
            }
            FilepressOss::check($storage);
            if ($id) C::t('connect_storage')->update($id, $storage);
            else {
                $storage['cloudname'] = C::t('connect_storage')->getcloudname($storage['cloudname']);
                $storage += array('imagestatus' => 1, 'mediastatus' => 0, 'docstatus' => 0, 'isdefault' => 0);
                $id = C::t('connect_storage')->insert($storage, true);
                if (!$id) throw new RuntimeException('Could not save OSS storage.');
            }
            exit(json_encode(array('success' => true, 'id' => $id)));
        } catch (Exception $e) {
            exit(json_encode(array('success' => false, 'msg' => $e->getMessage())));
        }
    }

    public function getFileUri($path, $checkexist = false)
    {
        try {
            $arr = $this->parsePath($path);
            if ($checkexist && !$this->checkfileexists($path)) return array('error' => 'File not found.');
            return FilepressOss::url($this->storage($path), $arr['object']);
        } catch (Exception $e) { return array('error' => $e->getMessage()); }
    }

    public function getStream($path, $checkexist = false)
    {
        return $this->getFileUri($path, $checkexist);
    }

    public function getServerStream($path)
    {
        $arr = $this->parsePath($path);
        return FilepressOss::client($this->storage($path))->signUrl($arr['bucket'], $arr['object'], 7200);
    }

    public function getMeta($path, $getimagedata = 0)
    {
        try {
            $arr = $this->parsePath($path);
            $headers = $arr['object'] ? FilepressOss::client($this->storage($path))->getObjectMeta($arr['bucket'], $arr['object']) : array();
            $ext = strtolower(pathinfo($arr['object'], PATHINFO_EXTENSION));
            $meta = array(
                'path' => $arr['bz'] . $arr['object'], 'bz' => $arr['bz'], 'remoteid' => $this->storage($path)['id'],
                'name' => $this->get_basename($arr['object']), 'ext' => $ext, 'type' => getTypeByExt($ext),
                'size' => isset($headers['content-length']) ? (float)$headers['content-length'] : 0,
                'dateline' => isset($headers['last-modified']) ? strtotime($headers['last-modified']) : 0
            );
            if ($getimagedata && in_array($ext, array('jpg', 'jpeg', 'png', 'webp', 'gif', 'bmp'))) {
                $info = @getimagesize($this->getServerStream($path));
                $meta['width'] = $info ? $info[0] : 0;
                $meta['height'] = $info ? $info[1] : 0;
            }
            return $meta;
        } catch (Exception $e) { return array('error' => $e->getMessage()); }
    }

    public function getFileSzie($path)
    {
        $meta = $this->getMeta($path);
        return isset($meta['error']) ? $meta : $meta['size'];
    }

    public function checkfileexists($path, $isdir = false)
    {
        try {
            $arr = $this->parsePath($path);
            $client = FilepressOss::client($this->storage($path));
            if (!$isdir) return $client->doesObjectExist($arr['bucket'], $arr['object']);
            $result = $client->listObjects($arr['bucket'], array('prefix' => rtrim($arr['object'], '/') . '/', 'max-keys' => 1));
            return count($result->getObjectList()) > 0;
        } catch (Exception $e) { return false; }
    }

    public function listFiles($path, $nextmarker = '', $by = 'time', $order = 'DESC', $limit = 1000, $force = 0)
    {
        try {
            $arr = $this->parsePath($path);
            $prefix = $arr['object'] ? rtrim($arr['object'], '/') . '/' : '';
            $result = FilepressOss::client($this->storage($path))->listObjects($arr['bucket'], array(
                'prefix' => $prefix, 'delimiter' => '/', 'marker' => $nextmarker, 'max-keys' => min(1000, max(1, intval($limit)))
            ));
            $data = array('folder' => array(), 'file' => array(), 'NextMarker' => $result->getNextMarker(), 'IsTruncated' => $result->getIsTruncated() === 'true');
            foreach ($result->getPrefixList() as $folder) $data['folder'][] = $folder->getPrefix();
            foreach ($result->getObjectList() as $object) {
                if ($object->getSize() > 0 && substr($object->getKey(), -1) !== '/') $data['file'][] = $object->getKey();
            }
            return $data;
        } catch (Exception $e) { return array('error' => $e->getMessage()); }
    }

    public function getFolderlist($path, $nextmarker = '', $by = 'time', $order = 'DESC', $limit = 1000, $force = 0)
    {
        return $this->listFiles($path, $nextmarker, $by, $order, $limit, $force);
    }

    public function getFileContent($path)
    {
        $arr = $this->parsePath($path);
        return FilepressOss::client($this->storage($path))->getObject($arr['bucket'], $arr['object']);
    }

    public function moveThumbFile($path, $filepath)
    {
        try {
            $arr = $this->parsePath($path);
            $client = FilepressOss::client($this->storage($path));
            if (strpos($filepath, $arr['bz']) === 0) {
                $source = $this->parsePath($filepath);
                $client->copyObject($source['bucket'], $source['object'], $arr['bucket'], $arr['object']);
            } else {
                $source = is_file($filepath) ? $filepath : IO::getServerStream($filepath);
                if (is_array($source)) return $source;
                if (is_file($source)) $client->multiuploadFile($arr['bucket'], $arr['object'], $source);
                else {
                    $tmp = tempnam(getglobal('setting/attachdir') . 'cache/', 'oss');
                    try {
                        if (!copy($source, $tmp)) throw new RuntimeException('Could not read source file.');
                        $client->multiuploadFile($arr['bucket'], $arr['object'], $tmp);
                    } finally { if (is_file($tmp)) unlink($tmp); }
                }
            }
            return $this->getFileUri($path);
        } catch (Exception $e) { return array('error' => $e->getMessage()); }
    }

    public function upload_content($path, $content)
    {
        try {
            $arr = $this->parsePath($path);
            return FilepressOss::client($this->storage($path))->putObject($arr['bucket'], $arr['object'], $content);
        } catch (Exception $e) { return array('error' => $e->getMessage()); }
    }

    public function Delete($path, $force = false)
    {
        try {
            $arr = $this->parsePath($path);
            if (!$arr['object'] || substr($arr['object'], -1) === '/') return array('error' => 'A file key is required.');
            FilepressOss::client($this->storage($path))->deleteObject($arr['bucket'], $arr['object']);
            return array('icoid' => md5($path), 'success' => true);
        } catch (Exception $e) { return array('error' => $e->getMessage()); }
    }

    public function createThumbByOriginal($path, $data, $width = 0, $height = 0, $thumbtype = 1, $original = 0, $extraparams = array(), $filesize = 0)
    {
        // Use the existing GD/Imagick watermark pipeline and persist derivatives to the default storage.
        $local = new io_dzz();
        return $local->createThumbByOriginal($path, $data, $width, $height, $thumbtype, $original, $extraparams, $filesize);
    }

    public function movetmpdataToattachment($path, $data)
    {
        // OSS uploads must be finalized through the owner-bound upload session, never client-supplied object keys.
        return array('error' => 'Use the OSS upload session.');
    }

    public function uploadToattachment($attach, $appid, $fid = '', $level = 0, $nohook = 0)
    {
        global $_G;
        $setarr = array(
            'lastdate' => TIMESTAMP, 'appid' => $appid, 'apptype' => 3,
            'uid' => $_G['uid'], 'username' => $_G['username'],
            'size' => $attach['filesize'], 'type' => getTypeByExt($attach['filetype']), 'ext' => $attach['filetype'],
            'mtime' => TIMESTAMP * 1000, 'dateline' => TIMESTAMP * 1000, 'btime' => TIMESTAMP * 1000,
            'width' => 0, 'height' => 0, 'level' => $level, 'name' => $attach['filename'], 'fids' => $fid
        );
        $rid = C::t('pichome_resources')->insert_data($setarr);
        if (!$rid || !C::t('pichome_resources')->fetch($rid)) return array('error' => 'Could not register OSS file.');
        $setarr['rid'] = $rid;
        C::t('pichome_resources_attr')->insert(array('rid' => $rid, 'appid' => $appid, 'path' => $attach['aid'], 'searchval' => $setarr['name']));
        if (!C::t('pichome_resources_attr')->fetch($rid)) {
            C::t('pichome_resources')->delete($rid);
            return array('error' => 'Could not save OSS resource metadata.');
        }
        if ($fid) C::t('pichome_folderresources')->insert(array('appid' => $appid, 'rid' => $rid, 'fid' => $fid));
        C::t('attachment')->update($attach['aid'], array('copys' => $attach['copys'] + 1));
        C::t('pichome_vapp')->addcopy_by_appid($appid);
        C::t('pichome_vapp')->update($appid, array('dateline' => TIMESTAMP));
        addFileuploadStats($rid, 1);
        $setarr += array(
            'aid' => $attach['aid'], 'path' => 'ALIOSS:' . $attach['remote'] . ':' . $attach['attachment'],
            'dpath' => dzzencode($rid, '', 0, 0), 'addnum' => 1, 'icondata' => false,
            'realpath' => FilepressOss::url($this->storage('ALIOSS:' . $attach['remote'] . ':'), $attach['attachment']),
            'fsize' => formatsize($setarr['size']), 'ftype' => getFileTypeName($setarr['type'], $setarr['ext']),
            'fdateline' => dgmdate(TIMESTAMP)
        );
        $setarr['width'] = $setarr['height'] = 900;
        Hook::listen('createafter_addindex', $setarr);
        return $setarr;
    }
}
