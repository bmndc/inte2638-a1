<?php
// ── reCAPTCHA v3 Configuration ───────────────────────────────────────────────
// Replace these placeholder values with the keys obtained from:
// https://www.google.com/recaptcha/admin/create
// Select "reCAPTCHA v3" when registering your domain.

define('RECAPTCHA_SITE_KEY',   '6Lc7e5ssAAAAAF5qdRp-00egOKHlutztu4avPfU3');
define('RECAPTCHA_SECRET_KEY', '6Lc7e5ssAAAAAJWw6OlERoBBC0ufXMCb8ZI1Rb32');
define('RECAPTCHA_VERIFY_URL', 'https://www.google.com/recaptcha/api/siteverify');

// Score threshold: Google returns a float between 0.0 (likely bot) and 1.0
// (likely human). A threshold of 0.5 is Google's recommended starting point
// for account registration actions. Raise it for stricter enforcement.
define('RECAPTCHA_SCORE_THRESHOLD', 0.5);

// The action name must match the value passed to grecaptcha.execute() in the
// front-end. Verifying it server-side prevents token reuse across actions.
define('RECAPTCHA_ACTION', 'register');
