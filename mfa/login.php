<?php
// ── login.php ─────────────────────────────────────────────────────────────────
// Presents the login form (Figure 3.1). On valid credentials, generates a 6-digit
// OTP, stores it in the session alongside a timestamp, and dispatches it by email.
// The user is then redirected to the verification page (verify.php).

session_start();
require_once 'config.php';

// Redirect already-authenticated users away from the login page.
if (!empty($_SESSION['authenticated'])) {
    header('Location: success.php');
    exit;
}

$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            background: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .card {
            background: #fff;
            border: 2px solid #1a3a5c;
            border-radius: 4px;
            padding: 28px 32px;
            width: 420px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 4px;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 6px 8px;
            border: 1px solid #aaa;
            border-radius: 3px;
            font-size: 14px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 14px;
            font-size: 13px;
        }

        button[type="submit"] {
            padding: 5px 16px;
            border: 1px solid #888;
            background: #e8e8e8;
            cursor: pointer;
            font-size: 13px;
            border-radius: 3px;
        }

        button[type="submit"]:hover { background: #d8d8d8; }

        .error {
            color: #c0392b;
            margin-bottom: 12px;
            font-size: 13px;
        }
    </style>
</head>
<body>
<div class="card">
    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="POST" action="process_login.php" novalidate>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email"
                   value="<?= htmlspecialchars($_SESSION['remember_email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                   required autocomplete="email">
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required autocomplete="current-password">
        </div>

        <div class="remember">
            <input type="checkbox" id="remember" name="remember"
                <?= !empty($_SESSION['remember_email']) ? 'checked' : '' ?>>
            <label for="remember" style="font-weight:normal;">Remember my email</label>
        </div>

        <button type="submit">Login</button>
    </form>
</div>
</body>
</html>
