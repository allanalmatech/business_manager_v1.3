<?php
// includes/branding.php — the client's own name and logo, shown in the menu and on sign-in,
// and the developer credit shown in the footer and on the About page.
declare(strict_types=1);

require_once __DIR__ . '/settings.php';

const BM_DEVELOPER = [
    'name'     => 'Alma Tech Labs Inc.',
    'website'  => 'https://almatechconsults.com',
    'site'     => 'almatechconsults.com',
    'whatsapp' => '+256 700 868 939',
    'wa_link'  => 'https://wa.me/256700868939',
    'phone'    => '0783 016 411',
    'tel_link' => 'tel:+256783016411',
    'handle'   => '@almatechuganda',
];

function brand_name(): string
{
    return setting('business_name', 'Business Manager');
}

function brand_tagline(): string
{
    return setting('brand_tagline', 'Business Manager');
}

/** URL of the uploaded logo, or '' when the business has not set one (or the file is gone). */
function brand_logo_url(string $baseUrl = ''): string
{
    $path = setting('business_logo', '');
    if ($path === '' || !preg_match('~^uploads/branding/[A-Za-z0-9_.-]{1,80}$~', $path)) return '';
    $file = dirname(__DIR__) . '/' . $path;
    if (!is_file($file)) return '';
    return rtrim($baseUrl, '/') . '/' . $path . '?v=' . filemtime($file);
}
