<?php
if (!defined('IN_OAOOA')) {
    exit('Access Denied');
}
require_once __DIR__ . '/oss_sdk/autoload.php';

class FilepressOss
{
    public static function region($storage)
    {
        $extra = isset($storage['extra']) ? @unserialize($storage['extra'], array('allowed_classes' => false)) : array();
        if (!empty($extra['region'])) return $extra['region'];
        if (preg_match('/oss-([a-z0-9-]+?)(?:-internal)?\.aliyuncs\.com/', $storage['hostname'], $match)) return $match[1];
        throw new InvalidArgumentException('Invalid OSS region.');
    }

    public static function settings($input, $old = array())
    {
        $region = trim(isset($input['region']) ? $input['region'] : '');
        $bucket = trim(isset($input['bucket']) ? $input['bucket'] : '');
        if (strlen($region) > 64 || !preg_match('/^[a-z]{2}(?:-[a-z0-9]+)+$/D', $region)) throw new InvalidArgumentException('Invalid OSS region, for example cn-hongkong.');
        if (!preg_match('/^[a-z0-9][a-z0-9-]{1,61}[a-z0-9]$/D', $bucket)) throw new InvalidArgumentException('Invalid OSS bucket.');
        if (strlen($bucket) > 30) throw new InvalidArgumentException('This FilePress database supports bucket names up to 30 characters.');
        $id = trim(isset($input['access_id']) ? $input['access_id'] : '');
        $secret = trim(isset($input['access_key']) ? $input['access_key'] : '');
        if (!$id) $id = isset($old['access_id']) ? $old['access_id'] : '';
        if (!$id || (!$secret && empty($old['access_key']))) throw new InvalidArgumentException('AccessKey ID and Secret are required.');
        if (!$secret && !empty($old['access_id']) && $old['access_id'] !== $id) throw new InvalidArgumentException('Enter the new AccessKey Secret too.');
        $host = rtrim(trim(isset($input['host']) ? $input['host'] : ''), '/');
        if ($host && (strlen($host) > 255 || !preg_match('~^https://[a-z0-9](?:[a-z0-9.-]*[a-z0-9])?$~iD', $host))) {
            throw new InvalidArgumentException('Use an HTTPS domain without a path.');
        }
        return array(
            'uid' => 0, 'bz' => 'ALIOSS', 'bucket' => $bucket,
            'cloudname' => trim(isset($input['cloudname']) ? $input['cloudname'] : '') ?: 'OSS: ' . $bucket,
            'access_id' => $id, 'access_key' => $secret ? dzzencode($secret, 'ALIOSS', 0) : $old['access_key'],
            'hostname' => 'https://oss-' . $region . '.aliyuncs.com',
            'internalhostname' => !empty($input['use_internal']) ? 'https://oss-' . $region . '-internal.aliyuncs.com' : '',
            'host' => $host, 'extra' => serialize(array('region' => $region)), 'dateline' => TIMESTAMP
        );
    }

    // Server operations use the explicitly selected endpoint. Browser URLs always use public HTTPS.
    public static function client($storage, $public = false, $customDomain = false)
    {
        $endpoint = (!$public && !empty($storage['internalhostname'])) ? $storage['internalhostname'] : $storage['hostname'];
        $cname = $public && $customDomain && !empty($storage['host']);
        if ($cname) $endpoint = $storage['host'];
        $provider = new \OSS\Credentials\StaticCredentialsProvider($storage['access_id'], dzzdecode($storage['access_key'], 'ALIOSS'));
        $client = new \OSS\OssClient(array(
            'provider' => $provider, 'endpoint' => $endpoint, 'cname' => (bool)$cname,
            'region' => self::region($storage), 'signatureVersion' => \OSS\OssClient::OSS_SIGNATURE_VERSION_V4
        ));
        $client->setConnectTimeout(5);
        $client->setTimeout(120);
        return $client;
    }

    public static function check($storage)
    {
        $client = self::client($storage);
        $key = 'tmpupload/connection-check/' . bin2hex(random_bytes(16)) . '.txt';
        $content = bin2hex(random_bytes(16));
        try {
            $client->putObject($storage['bucket'], $key, $content);
            if ($client->getObject($storage['bucket'], $key) !== $content) throw new RuntimeException('OSS read test failed.');
        } catch (Exception $e) {
            try { $client->deleteObject($storage['bucket'], $key); }
            catch (Exception $cleanupError) {}
            throw $e;
        }
        $client->deleteObject($storage['bucket'], $key);
    }

    public static function url($storage, $key, $downloadName = '')
    {
        $options = array();
        if ($downloadName !== '') {
            $name = rawurlencode(str_replace(array("\r", "\n"), '', $downloadName));
            $options['response-content-disposition'] = "attachment; filename=\"download\"; filename*=UTF-8''" . $name;
            $options['response-content-type'] = 'application/octet-stream';
        }
        return self::client($storage, true, true)->signUrl($storage['bucket'], $key, 7200, 'GET', $options);
    }

    public static function publicSettings($storage)
    {
        unset($storage['access_id'], $storage['access_key'], $storage['extra'], $storage['specialext']);
        return $storage;
    }

    public static function downloadUrl($path, $name)
    {
        if (strpos($path, 'attach::') === 0) {
            $attach = C::t('attachment')->fetch(intval(substr($path, 8)));
            if (!$attach) throw new RuntimeException('Attachment not found.');
            $storage = C::t('connect_storage')->fetch($attach['remote']);
            if (!$storage || $storage['bz'] !== 'ALIOSS') return '';
            $key = $attach['attachment'];
        } elseif (strpos($path, 'ALIOSS:') === 0) {
            $io = new io_ALIOSS();
            $arr = $io->parsePath($path);
            $storage = $io->storage($path);
            $key = $arr['object'];
        } else return '';
        return self::url($storage, $key, $name);
    }

    // Call only after the route has checked its download token and resource clearance.
    public static function redirectDownload($path, $name)
    {
        try {
            $url = self::downloadUrl($path, $name);
            if (!$url) return;
            header('Cache-Control: private, no-store');
            header('Location: ' . $url, true, 302);
            exit;
        } catch (Exception $e) {
            http_response_code(502);
            exit('OSS download unavailable.');
        }
    }
}
