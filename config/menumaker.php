<?php

return [
    // Base URL encoded in table QR codes (leave empty to use the current request host).
    'public_base_url' => rtrim((string) env('PUBLIC_BASE_URL', ''), '/'),
    // First super admin, created on first run if no admin exists.
    'superadmin_email' => env('SUPERADMIN_EMAIL'),
    'superadmin_password' => env('SUPERADMIN_PASSWORD'),
    'max_featured' => 6,
    'max_announcements' => 10,
    // Plan limits (null = unlimited)
    'limits' => ['Free' => ['tables' => 5, 'items' => 30]],
];
