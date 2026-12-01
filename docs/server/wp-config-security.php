<?php
/**
 * AWIVEST - lines to add to wp-config.php (ABOVE "That's all, stop editing!").
 * Keep real values ONLY on the server. Never commit wp-config.php.
 * Each value can also come from a cPanel environment variable of the same name.
 */

// Force HTTPS for logins and the dashboard.
define( 'FORCE_SSL_ADMIN', true );

// No theme/plugin editor and no plugin installs from the dashboard on production.
define( 'DISALLOW_FILE_EDIT', true );
// define( 'DISALLOW_FILE_MODS', true ); // enable once updates run through Git/deploy.

// Production error handling: log, never display.
define( 'WP_DEBUG', false );
define( 'WP_DEBUG_DISPLAY', false );
@ini_set( 'display_errors', '0' );

// Keep the database lean.
define( 'WP_POST_REVISIONS', 10 );
define( 'EMPTY_TRASH_DAYS', 14 );

// Fresh, unique salts: generate at https://api.wordpress.org/secret-key/1.1/salt/
// and rotate them after this release (this logs everyone out once).

// AWIVEST Investor Portal secrets (override the Settings screen values).
// define( 'AWIVEST_MPESA_ENV', 'production' );
// define( 'AWIVEST_MPESA_CONSUMER_KEY', '...' );
// define( 'AWIVEST_MPESA_CONSUMER_SECRET', '...' );
// define( 'AWIVEST_MPESA_SHORTCODE', '...' );
// define( 'AWIVEST_MPESA_PASSKEY', '...' );
// define( 'AWIVEST_MPESA_CALLBACK_TOKEN', '40+ random characters' );
// define( 'AWIVEST_PANDADOC_API_KEY', '...' );
// define( 'AWIVEST_PANDADOC_WEBHOOK_KEY', '...' );   // same as PandaDoc webhook "shared key"
// define( 'AWIVEST_CAPTCHA_SECRET_KEY', '...' );
