<?php
// includes/uploads.php
declare(strict_types=1);

/** Resolve only existing, regular images directly in the product upload directory. */
function product_image_local_file(string $path, string $uploadDirectory): ?string
{
    if (!preg_match('~\Auploads/products/([a-zA-Z0-9_-][a-zA-Z0-9_.-]*\.(?:jpe?g|png|gif|webp))\z~i', $path, $match)) return null;
    $root = realpath($uploadDirectory);
    if ($root === false) return null;
    $candidate = $root . DIRECTORY_SEPARATOR . $match[1];
    $resolved = realpath($candidate);
    return $resolved !== false && dirname($resolved) === $root && !is_link($candidate) && is_file($resolved) ? $resolved : null;
}

/**
 * The saved extension always comes from the file's detected content type,
 * never from the name the browser sent.
 */
const UPLOAD_IMAGE_TYPES = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/gif'  => 'gif',
    'image/webp' => 'webp',
];

/** Returns a safe extension for image bytes on disk, or null if not an allowed image. */
function upload_image_ext_for_file(string $path): ?string
{
    $fi = finfo_open(FILEINFO_MIME_TYPE);
    $mime = $fi ? (string)finfo_file($fi, $path) : '';
    if ($fi) finfo_close($fi);
    if (!isset(UPLOAD_IMAGE_TYPES[$mime])) return null;
    if (@getimagesize($path) === false) return null;
    return UPLOAD_IMAGE_TYPES[$mime];
}

/** Same check for image bytes held in memory. */
function upload_image_ext_for_data(string $data): ?string
{
    $fi = finfo_open(FILEINFO_MIME_TYPE);
    $mime = $fi ? (string)finfo_buffer($fi, $data) : '';
    if ($fi) finfo_close($fi);
    if (!isset(UPLOAD_IMAGE_TYPES[$mime])) return null;
    if (@getimagesizefromstring($data) === false) return null;
    return UPLOAD_IMAGE_TYPES[$mime];
}

function upload_random_name(string $prefix, string $ext): string
{
    return $prefix . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
}

/**
 * Fetch a bounded HTTPS image using the validated IPv4 address for the connection.
 */
function upload_fetch_remote_image(string $url): ?string
{
    $p = parse_url($url);
    if (!function_exists('curl_init') || !$p || !filter_var($url, FILTER_VALIDATE_URL)
        || strtolower($p['scheme'] ?? '') !== 'https' || ($p['port'] ?? 443) !== 443
        || isset($p['user']) || isset($p['pass'])) return null;
    $host = $p['host'] ?? '';
    if (!preg_match('/\A(?:[a-z0-9-]+\.)+[a-z][a-z0-9-]*\z/i', $host)) return null;
    $ips = gethostbynamel($host) ?: [];
    if (!$ips) return null;
    foreach ($ips as $ip) {
        if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 | FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) return null;
        $octets = array_map('intval', explode('.', $ip));
        if ($octets[0] >= 224 || ($octets[0] === 100 && $octets[1] >= 64 && $octets[1] <= 127)
            || ($octets[0] === 198 && in_array($octets[1], [18, 19], true))) return null;
    }
    $data = '';
    $ch = curl_init($url);
    if (!$ch) return null;
    $configured = curl_setopt_array($ch, [
        CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_PROXY => '',
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_RESOLVE => [$host . ':443:' . $ips[0]],
        CURLOPT_WRITEFUNCTION => static function ($handle, string $chunk) use (&$data): int {
            if (strlen($data) + strlen($chunk) > 5 * 1024 * 1024) return 0;
            $data .= $chunk;
            return strlen($chunk);
        },
    ]);
    $ok = $configured && curl_exec($ch) && (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE) === 200;
    curl_close($ch);
    return $ok && upload_image_ext_for_data($data) !== null ? $data : null;
}
