<?php
// Run with: php tests/avatar.test.php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

define('IN_OAOOA', true);
define('DZZ_ROOT', str_replace('\\', '/', sys_get_temp_dir()) . '/filepress-avatar-test-' . bin2hex(random_bytes(8)) . '/');
$_G = array('setting' => array('avatarmethod' => 0));
require dirname(__DIR__) . '/core/function/function_core.php';
require dirname(__DIR__) . '/user/function/function_user.php';

function verify_avatar($condition, $message)
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

function avatar_pixel($image, $x, $y)
{
    return imagecolorsforindex($image, imagecolorat($image, $x, $y));
}

mkdir(DZZ_ROOT);
try {
    $source = imagecreatetruecolor(400, 200);
    imagealphablending($source, false);
    imagesavealpha($source, true);
    imagefill($source, 0, 0, imagecolorallocatealpha($source, 0, 0, 0, 127));
    imagefilledrectangle($source, 0, 60, 79, 139, imagecolorallocatealpha($source, 255, 0, 0, 0));
    imagefilledrectangle($source, 320, 60, 399, 139, imagecolorallocatealpha($source, 0, 0, 255, 0));
    $original = DZZ_ROOT . 'source.png';
    imagepng($source, $original);

    foreach (array('png', 'jpg', 'gif') as $format) {
        $path = DZZ_ROOT . 'source.' . $format;
        $writer = array('png' => 'imagepng', 'jpg' => 'imagejpeg', 'gif' => 'imagegif');
        $writer[$format]($source, $path);
        verify_avatar(profile_avatar_write(123, $path), "$format upload");
        foreach (array('big' => 200, 'middle' => 120, 'small' => 48) as $size => $pixels) {
            $target = DZZ_ROOT . 'data/avatar/' . get_avatar(123, $size);
            $info = getimagesize($target);
            verify_avatar($info[0] === $pixels && $info[1] === $pixels && $info[2] === IMAGETYPE_PNG, "$format $size dimensions and format");
            $saved = imagecreatefrompng($target);
            $left = avatar_pixel($saved, 2, (int) ($pixels / 2));
            $right = avatar_pixel($saved, $pixels - 3, (int) ($pixels / 2));
            verify_avatar($left['red'] > 230 && $right['blue'] > 230, "$format $size keeps both edges");
            if ($format === 'png') {
                verify_avatar(avatar_pixel($saved, 0, 0)['alpha'] === 127, "$size transparent padding");
                verify_avatar(avatar_pixel($saved, (int) ($pixels / 2), (int) ($pixels / 2))['alpha'] === 127, "$size transparent original");
            }
            imagedestroy($saved);
        }
        echo "PASS: $format, three sizes, full image and valid PNG output.\n";
    }
    imagedestroy($source);

    $before = avatar(123, 'middle', true);
    verify_avatar(strpos(avatar(123, 'middle', true, false, true), '.png?v=') !== false, 'static avatar prefers PNG');
    verify_avatar(profile_avatar_write(123, $original), 'replace avatar');
    verify_avatar(avatar(123, 'middle', true) !== $before, 'replacement changes URL');
    $before = avatar(123, 'middle', true);
    verify_avatar(profile_avatar_write(123, $original), 'repeat same image');
    verify_avatar(avatar(123, 'middle', true) === $before, 'same image keeps content version');
    $invalid = DZZ_ROOT . 'invalid.txt';
    file_put_contents($invalid, 'not an image');
    verify_avatar(!profile_avatar_write(123, $invalid), 'reject invalid image');
    verify_avatar(avatar(123, 'middle', true) === $before, 'failure keeps existing image');
    verify_avatar(substr(get_avatar(456), -4) === '.jpg', 'legacy JPEG fallback');
    echo "PASS: replacement, cache versions, static URL, failure preservation and legacy fallback.\n";
} finally {
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(DZZ_ROOT, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
    foreach ($files as $file) {
        $file->isDir() ? rmdir($file->getPathname()) : unlink($file->getPathname());
    }
    rmdir(DZZ_ROOT);
}
