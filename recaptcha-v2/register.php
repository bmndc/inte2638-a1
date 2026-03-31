<?php
/**
 * register.php
 * User registration form with Google reCAPTCHA v2 ("I'm not a robot" checkbox).
 *
 * Prerequisites:
 *   - PHP 7.4+ with PDO and PDO_MySQL extensions enabled in php.ini
 *   - XAMPP Apache + MySQL running
 *   - Database and table created via db/schema.sql
 *   - config.php updated with your reCAPTCHA site key and database credentials
 */

session_start();
require_once 'config.php';

// Re-populate form fields on validation failure so the user does not have
// to retype everything from scratch.
$username = $_SESSION['form_username'] ?? '';
$errors   = $_SESSION['form_errors']   ?? [];
unset($_SESSION['form_username'], $_SESSION['form_errors']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>
    <link rel="stylesheet" href="css/style.css">
    <!--
        Load the reCAPTCHA v2 JavaScript library from Google.
        The script must be loaded BEFORE the widget <div> is rendered.
        The `async defer` attributes prevent it from blocking page rendering.
    -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body>

<div class="card">
    <h1>Create Account</h1>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $error): ?>
                <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <p><?= htmlspecialchars($_SESSION['success'], ENT_QUOTES, 'UTF-8') ?></p>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <!--
        The form uses POST to avoid exposing credentials in the URL.
        All validation and reCAPTCHA verification happen server-side in process.php.
    -->
    <form action="process.php" method="POST" novalidate>

        <div class="form-group">
            <label for="username">Username</label>
            <input
                type="text"
                id="username"
                name="username"
                value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>"
                autocomplete="username"
                required
            >
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                autocomplete="new-password"
                required
            >
            <small class="hint">
                Minimum 10 characters. Must include uppercase, lowercase, and number(s).
            </small>
        </div>

        <div class="form-group">
            <label for="confirm_password">Confirm Password</label>
            <input
                type="password"
                id="confirm_password"
                name="confirm_password"
                autocomplete="new-password"
                required
            >
        </div>

        <!--
            reCAPTCHA v2 widget.
            The `data-sitekey` attribute must match the PUBLIC site key registered
            at https://www.google.com/recaptcha/admin. This key is safe to embed
            in HTML — the corresponding SECRET key must never leave the server.

            When the user ticks the checkbox and solves any image challenge, the
            widget injects a hidden field named `g-recaptcha-response` into this
            form. process.php reads that token and verifies it with Google's API.
        -->
        <div class="form-group recaptcha-wrapper">
            <div
                class="g-recaptcha"
                data-sitekey="<?= htmlspecialchars(RECAPTCHA_SITE_KEY, ENT_QUOTES, 'UTF-8') ?>"
            ></div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Create Account</button>
            <button type="reset"  class="btn-secondary">Reset</button>
        </div>

    </form>
</div>

</body>
</html>
