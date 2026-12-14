<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require_once dirname(__DIR__) . '/includes/uploads.php';

$dir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'bm-security-' . bin2hex(random_bytes(8));
if (!mkdir($dir, 0700)) exit(1);
$image = $dir . DIRECTORY_SEPARATOR . 'fixture.jpg';
$other = $dir . DIRECTORY_SEPARATOR . 'fixture.txt';
$failed = 0;
try {
    file_put_contents($image, 'fixture');
    file_put_contents($other, 'fixture');
    $cases = [
        'existing image' => ['uploads/products/fixture.jpg', realpath($image)],
        'missing image' => ['uploads/products/absent.jpg', null],
        'non-image extension' => ['uploads/products/fixture.txt', null],
        'external URL' => ['https://example.invalid/fixture.jpg', null],
        'absolute path' => [$image, null],
        'nested path' => ['uploads/products/subfolder/fixture.jpg', null],
    ];
    foreach ($cases as $name => [$input, $expected]) {
        $ok = product_image_local_file($input, $dir) === $expected;
        echo ($ok ? 'PASS ' : 'FAIL ') . $name . PHP_EOL;
        if (!$ok) $failed++;
    }
} finally {
    unlink($image);
    unlink($other);
    rmdir($dir);
}
exit($failed ? 1 : 0);
