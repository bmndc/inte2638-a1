<?php
session_start();
require_once __DIR__ . '/config.php';

if (empty($_SESSION['auth_user_id'])) {
    header('Location: login.php'); exit;
}
if (!empty($_SESSION['totp_verified'])) {
    header('Location: dashboard.php'); exit;
}

$errors = $_SESSION['login_errors'] ?? [];
unset($_SESSION['login_errors']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Two-factor verification</title>
</head>
<body>
    <h1>Two-step verification</h1>
    <p>Open Google Authenticator and enter the six-digit code
       for <strong>Alice's E-Commerce</strong>.</p>

    <?php foreach ($errors as $e): ?>
        <p style="color:red;"><?= htmlspecialchars($e, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endforeach; ?>

    <form action="mfa_verify_process.php" method="POST">
        <label for="code">Verification code</label><br>
        <input type="text" id="code" name="code"
               inputmode="numeric" pattern="\d{6}"
               maxlength="6" required autocomplete="one-time-code"
               autofocus><br><br>
        <button type="submit">Verify</button>
    </form>
</body>
</html>