<?php
session_start();
require_once __DIR__ . '/config.php';

if (empty($_SESSION['auth_user_id']) || empty($_SESSION['pending_totp_secret'])) {
    header('Location: login.php'); exit;
}

$code   = preg_replace('/\D/', '', $_POST['code'] ?? '');
$secret = $_SESSION['pending_totp_secret'];
$tfa    = totp();

if (!$tfa->verifyCode($secret, $code)) {
    $_SESSION['login_errors'] = ['Incorrect code. Please try again.'];
    header('Location: mfa_setup.php'); exit;
}

// Code is valid — persist the secret and mark TOTP as active.
$uid  = (int) $_SESSION['auth_user_id'];
$stmt = db()->prepare(
    'UPDATE users SET totp_secret = ?, totp_enabled = 1 WHERE id = ?'
);
$stmt->bind_param('si', $secret, $uid);
$stmt->execute();
$stmt->close();

unset($_SESSION['pending_totp_secret']);
$_SESSION['totp_verified'] = true;

header('Location: dashboard.php');
exit;