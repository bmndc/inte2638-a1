<?php
// register.php — Account registration form with reCAPTCHA v3
session_start();
require_once 'config.php';

$errors = $_SESSION['form_errors'] ?? [];
unset($_SESSION['form_errors']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>

    <!-- Google reCAPTCHA v3 script. The render parameter accepts the site key
         directly, which initialises the widget without displaying any visible
         UI element. The badge (a small floating icon) is rendered by Google
         automatically and must not be hidden per the Terms of Service. -->
    <script src="https://www.google.com/recaptcha/api.js?render=<?= htmlspecialchars(RECAPTCHA_SITE_KEY, ENT_QUOTES, 'UTF-8') ?>"></script>

    <style>
        /* ── Reset & Base ─────────────────────────────────────────────────── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:         #f4f6f9;
            --surface:    #ffffff;
            --border:     #d1d9e0;
            --text:       #1a202c;
            --muted:      #6b7280;
            --accent:     #2563eb;
            --accent-hov: #1d4ed8;
            --error-bg:   #fef2f2;
            --error-text: #b91c1c;
            --error-bdr:  #fca5a5;
            --radius:     8px;
            --shadow:     0 1px 3px rgba(0,0,0,.08), 0 4px 16px rgba(0,0,0,.06);
        }

        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            font-size: 15px;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        /* ── Card ─────────────────────────────────────────────────────────── */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            width: 100%;
            max-width: 440px;
            padding: 2.25rem 2rem;
        }

        .card__header { margin-bottom: 1.75rem; }

        .card__title {
            font-size: 1.35rem;
            font-weight: 700;
            letter-spacing: -.3px;
        }

        .card__subtitle {
            margin-top: .35rem;
            font-size: .875rem;
            color: var(--muted);
        }

        /* ── Error list ───────────────────────────────────────────────────── */
        .errors {
            background: var(--error-bg);
            border: 1px solid var(--error-bdr);
            border-radius: var(--radius);
            padding: .85rem 1rem;
            margin-bottom: 1.5rem;
        }

        .errors__title {
            font-size: .875rem;
            font-weight: 600;
            color: var(--error-text);
            margin-bottom: .4rem;
        }

        .errors__list {
            list-style: disc;
            padding-left: 1.15rem;
        }

        .errors__list li {
            font-size: .8125rem;
            color: var(--error-text);
            line-height: 1.5;
        }

        /* ── Form ─────────────────────────────────────────────────────────── */
        .form-group { margin-bottom: 1.1rem; }

        label {
            display: block;
            font-size: .8125rem;
            font-weight: 600;
            margin-bottom: .4rem;
            color: var(--text);
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: .6rem .8rem;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            font-size: .9rem;
            color: var(--text);
            background: var(--surface);
            transition: border-color .15s, box-shadow .15s;
            outline: none;
        }

        input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(37,99,235,.12);
        }

        /* ── reCAPTCHA notice ─────────────────────────────────────────────── */
        .recaptcha-notice {
            font-size: .75rem;
            color: var(--muted);
            line-height: 1.55;
            margin-bottom: 1.25rem;
        }

        .recaptcha-notice a { color: var(--accent); text-decoration: none; }
        .recaptcha-notice a:hover { text-decoration: underline; }

        /* ── Submit button ────────────────────────────────────────────────── */
        .btn-submit {
            width: 100%;
            padding: .7rem;
            background: var(--accent);
            color: #fff;
            border: none;
            border-radius: var(--radius);
            font-size: .9375rem;
            font-weight: 600;
            cursor: pointer;
            transition: background .15s, opacity .15s;
        }

        .btn-submit:hover  { background: var(--accent-hov); }
        .btn-submit:active { opacity: .85; }
        .btn-submit:disabled { opacity: .55; cursor: not-allowed; }

        /* ── Sign-in link ─────────────────────────────────────────────────── */
        .signin-link {
            text-align: center;
            font-size: .8125rem;
            color: var(--muted);
            margin-top: 1.25rem;
        }

        .signin-link a { color: var(--accent); text-decoration: none; font-weight: 600; }
        .signin-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="card">
    <div class="card__header">
        <h1 class="card__title">Create an account</h1>
        <p class="card__subtitle">Fill in the details below to register.</p>
    </div>

    <?php if (!empty($errors)): ?>
    <div class="errors" role="alert">
        <p class="errors__title">Please fix the following errors:</p>
        <ul class="errors__list">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <!--
        The form uses a standard POST action. No visible reCAPTCHA widget
        is rendered. Instead, a hidden input carries the token that is
        populated by JavaScript immediately before submission.
    -->
    <form id="register-form" action="process.php" method="POST" novalidate>

        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username"
                   placeholder="e.g. jsmith" required autocomplete="username">
        </div>

        <div class="form-group">
            <label for="email">Email address</label>
            <input type="email" id="email" name="email"
                   placeholder="you@example.com" required autocomplete="email">
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password"
                   placeholder="Minimum 8 characters" required autocomplete="new-password">
        </div>

        <div class="form-group">
            <label for="confirm_password">Confirm password</label>
            <input type="password" id="confirm_password" name="confirm_password"
                   placeholder="Repeat your password" required autocomplete="new-password">
        </div>

        <!--
            Hidden field populated by grecaptcha.execute() before the form
            submits. The server reads this value and forwards it to Google's
            verification endpoint alongside the secret key.
        -->
        <input type="hidden" id="g-recaptcha-response" name="g-recaptcha-response">

        <!--
            Per Google's Terms of Service, when the reCAPTCHA badge is hidden
            or the default badge UI is relied upon, this attribution notice
            must be shown near the submission control.
        -->
        <p class="recaptcha-notice">
            This site is protected by reCAPTCHA and the Google
            <a href="https://policies.google.com/privacy" target="_blank" rel="noopener">Privacy Policy</a> and
            <a href="https://policies.google.com/terms"   target="_blank" rel="noopener">Terms of Service</a> apply.
        </p>

        <button type="submit" id="submit-btn" class="btn-submit">Create account</button>
    </form>

    <p class="signin-link">Already have an account? <a href="login.php">Sign in</a></p>
</div>

<script>
/**
 * reCAPTCHA v3 — front-end integration
 *
 * Unlike v2, there is no user-facing challenge. grecaptcha.execute() runs
 * silently, analyses behavioural signals collected by the v3 library, and
 * returns a short-lived token. That token is placed into the hidden field
 * and submitted with the form. All risk scoring happens server-side via
 * Google's verification API.
 *
 * The token has a two-minute TTL. Executing immediately before submission
 * (rather than on page load) ensures the token is always fresh.
 */
document.getElementById('register-form').addEventListener('submit', function (e) {
    e.preventDefault(); // Halt default submission until the token is ready.

    var form   = this;
    var button = document.getElementById('submit-btn');

    button.disabled    = true;
    button.textContent = 'Verifying…';

    grecaptcha.ready(function () {
        grecaptcha.execute(
            '<?= htmlspecialchars(RECAPTCHA_SITE_KEY, ENT_QUOTES, 'UTF-8') ?>',
            { action: '<?= RECAPTCHA_ACTION ?>' }   // Action label for analytics.
        ).then(function (token) {
            document.getElementById('g-recaptcha-response').value = token;
            form.submit(); // Resume submission now that the token is populated.
        }).catch(function () {
            // If grecaptcha.execute() fails (e.g. network error or blocked
            // script), re-enable the button and surface an alert rather than
            // silently swallowing the error.
            button.disabled    = false;
            button.textContent = 'Create account';
            alert('reCAPTCHA could not be initialised. Please reload the page and try again.');
        });
    });
});
</script>

</body>
</html>
