<?php
/**
 * config.php
 * Central configuration for the application.
 */

// ── reCAPTCHA v2 Credentials ────────────────────────────────────────────────
define('RECAPTCHA_SITE_KEY',   '6Leva5ssAAAAAN-id-8nwh8aN_0t3_J7maEqLP8x');
define('RECAPTCHA_SECRET_KEY', '6Leva5ssAAAAAC3xumbSUlKlOkf0XHOKlS1IPjn-');

// Google's server-side verification endpoint (do not change).
define('RECAPTCHA_VERIFY_URL', 'https://www.google.com/recaptcha/api/siteverify');

// ── Database Credentials ─────────────────────────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_NAME', 'inte2638');
define('DB_USER', 'root');   // XAMPP default
define('DB_PASS', '');        // XAMPP default (empty)
define('DB_CHARSET', 'utf8mb4');

// ── Password Policy ──────────────────────────────────────────────────────────
define('PASSWORD_MIN_LENGTH', 10);
