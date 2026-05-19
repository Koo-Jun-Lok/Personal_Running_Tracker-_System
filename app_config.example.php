<?php
// Example application configuration.
// Copy this file to app_config.php and fill in your own credentials.

if (!defined('APP_CONFIG_LOADED')) {
    define('APP_CONFIG_LOADED', true);

    define('APP_TIMEZONE', 'Asia/Kuala_Lumpur');

    define('DB_HOST', 'localhost');
    define('DB_USER', 'your_database_user');
    define('DB_PASS', 'your_database_password');
    define('DB_NAME', 'your_database_name');

    define('GOOGLE_CLIENT_ID', 'your_google_client_id');
    define('GOOGLE_CLIENT_SECRET', 'your_google_client_secret');

    define('STRIPE_SECRET_KEY', 'your_stripe_secret_key');
    define('STRIPE_EVENT_FEE_AMOUNT', 5000);
    define('STRIPE_CURRENCY', 'myr');

    define('IMGBB_API_KEY', 'your_imgbb_api_key');
}
?>
