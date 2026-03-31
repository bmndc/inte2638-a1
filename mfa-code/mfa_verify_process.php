<?php
session_start();
require_once __DIR__ . '/config.php';

if (empty($_SESSION['auth_user_id'])) {
    header('Location: login.php'); exit;
}

$uid  = (int) $_SESSION['auth_user_id'];
$code = preg_replace('/\D/', '', $_POST['code'] ?? '');
$tfa  = totp();

$stmt = db()->prepare(
    'SELECT totp_secret FROM users WHERE id = ? AND totp_enabled = 1 LIMIT 1'
);
$stmt->bind_param('i', $uid);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row || !$tfa->verifyCode($row['totp_secret'], $code)) {
    $_SESSION['login_errors'] = ['Incorrect verification code. Please try again.'];
    header('Location: mfa_verify.php'); exit;
}

$_SESSION['totp_verified'] = true;
header('Location: dashboard.php');
exit;