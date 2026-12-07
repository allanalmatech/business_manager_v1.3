<?php
// api/settings/logo.php — upload or remove the business logo (super admin only).
// POST file=<image> uploads and replaces; POST remove=1 clears it.
require_once dirname(__DIR__) . '/_admin_api.php';
require_once dirname(dirname(__DIR__)) . '/includes/settings.php';
require_once dirname(dirname(__DIR__)) . '/includes/branding.php';
api_require_post();

$root = dirname(dirname(__DIR__));
$dir = $root . '/uploads/branding';
$old = setting('business_logo', '');

$removeOld = static function () use ($old, $root): void {
    if ($old !== '' && preg_match('~^uploads/branding/[A-Za-z0-9_.-]{1,80}$~', $old) && is_file($root . '/' . $old)) {
        @unlink($root . '/' . $old);
    }
};

if (!empty($_POST['remove'])) {
    $err = setting_save($db, 'business_logo', '');
    if ($err !== null) api_out(['success' => false, 'message' => $err], 422);
    $removeOld();
    audit_log('settings.update', 'settings', 'business_logo', 'Logo removed');
    api_out(['success' => true, 'message' => 'Logo removed', 'url' => '']);
}

$f = $_FILES['file'] ?? null;
if (!$f || ($f['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file((string)$f['tmp_name'])) {
    api_out(['success' => false, 'message' => 'Choose an image to upload.'], 422);
}
if ((int)$f['size'] > 2 * 1024 * 1024) api_out(['success' => false, 'message' => 'The logo must be 2 MB or smaller.'], 422);

// Trust the file's contents, not its name: only real PNG, JPEG or WebP images
$info = @getimagesize((string)$f['tmp_name']);
$types = [IMAGETYPE_PNG => 'png', IMAGETYPE_JPEG => 'jpg', IMAGETYPE_WEBP => 'webp'];
if (!$info || !isset($types[$info[2]])) api_out(['success' => false, 'message' => 'Use a PNG, JPG or WebP image.'], 422);
if ($info[0] < 32 || $info[1] < 32) api_out(['success' => false, 'message' => 'The logo is too small. Use at least 128 × 128 pixels.'], 422);

if (!is_dir($dir) && !@mkdir($dir, 0755, true)) api_out(['success' => false, 'message' => 'Could not create the uploads/branding folder.'], 500);
$name = 'logo_' . date('Ymd_His') . '_' . bin2hex(random_bytes(3)) . '.' . $types[$info[2]];
if (!move_uploaded_file((string)$f['tmp_name'], $dir . '/' . $name)) api_out(['success' => false, 'message' => 'Could not save the file.'], 500);
@chmod($dir . '/' . $name, 0644);

$err = setting_save($db, 'business_logo', 'uploads/branding/' . $name);
if ($err !== null) {
    @unlink($dir . '/' . $name);
    api_out(['success' => false, 'message' => $err], 422);
}
$removeOld();
audit_log('settings.update', 'settings', 'business_logo', 'Logo uploaded: ' . $name);
api_out(['success' => true, 'message' => 'Logo updated', 'url' => brand_logo_url($GLOBALS['BASE_URL'] ?? '')]);
