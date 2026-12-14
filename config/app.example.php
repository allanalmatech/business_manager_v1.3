<?php
// config/app.example.php

return [
    'app_name'     => 'Business Manager Pro',
    'app_version'  => '1.4.0',
    'mobile_apk_url' => 'https://github.com/allanalmatech/business_manager_v1.3/releases/download/mobile-latest/business-manager.apk',
    // Set this in config/app.php on the live server. Never commit the real key.
    'catalog_api_key' => '',
    'public_url' => '', // Canonical HTTPS URL including any app subfolder; required for reset email.
    'timezone'     => 'Africa/Kampala',

    'base_url'     => '', // auto-detect if empty

    'currency'     => 'UGX',
    'date_format'  => 'Y-m-d',
    'time_format'  => 'H:i',

    'uploads_dir'  => __DIR__ . '/../uploads',
    'storage_dir'  => __DIR__ . '/../storage',

    'maintenance'  => false, // toggled during updates
];
