<?php
session_start();
require_once __DIR__ . '/config.php';

if (empty($_SESSION['auth_user_id'])) {
    header('Location: login.php'); exit;
}

$tfa    = totp();
$secret = $tfa->createSecret();

// Store the secret temporarily in the session, not the database, until
// the user confirms it with a valid code. This prevents a half-enrolled
// state in which the secret exists but has never been verified.
$_SESSION['pending_totp_secret'] = $secret;

$email  = $_SESSION['auth_user_email'];
$qrUri  = $tfa->getQRCodeImageAsDataUri($email, $secret);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Set up two-factor authentication</title>
</head>
<body>
    <h1>Set up Google Authenticator</h1>
    <p>Scan the QR code below with Google Authenticator, then enter
       the six-digit code to confirm enrolment.</p>

    <img src="<?= htmlspecialchars($qrUri, ENT_QUOTES, 'UTF-8') ?>"
         alt="TOTP QR Code" width="200" height="200">

    <p>Manual entry key: <code><?= chunk_split($secret, 4, ' ') ?></code></p>

    <form action="mfa_setup_process.php" method="POST">
        <label for="code">Verification code</label><br>
        <input type="text" id="code" name="code"
               inputmode="numeric" pattern="\d{6}"
               maxlength="6" required autocomplete="one-time-code"><br><br>
        <button type="submit">Confirm and enable</button>
    </form>
</body>
</html>