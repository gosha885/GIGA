<?php
/**
 * Application Settings
 */

return [
    'app_name' => 'GIGA Shop',
    'app_url' => getenv('APP_URL') ?: 'http://localhost',
    'timezone' => 'UTC',
    'session_lifetime' => 604800, // 7 days in seconds
    'upload_max_size' => 5242880, // 5MB
    'allowed_image_types' => ['image/jpeg', 'image/png', 'image/gif', 'image/webp'],
    'items_per_page' => 12,
    'admin_email' => getenv('ADMIN_EMAIL') ?: 'admin@gigashop.local',
];
