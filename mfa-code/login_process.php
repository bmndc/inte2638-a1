<?php
session_start();
require_once __DIR__ . '/config.php';

$email    = trim($_POST['email']    ?? '');
$password =      $_POST['password'] ?? '';

// Server-side format validation — never rely on the browser alone.
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['login_errors'] = ['Invalid email address.'];
    header('Location: login.php');
    exit;
}

$stmt = db()->prepare(
    'SELECT id, password_hash, totp_enabled FROM users WHERE username = ? LIMIT 1'
);
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();
$user   = $result->fetch_assoc();
$stmt->close();

// Constant-time comparison prevents timing-based user enumeration.
$dummy_hash = '$2y$12$invalidsaltinvalidsaltinvalidsaltinvalidsa';
$hash = $user ? $user['password_hash'] : $dummy_hash;

if (!$user || !password_verify($password, $hash)) {
    $_SESSION['login_errors'] = ['Incorrect email or password.'];
    header('Location: login.php');
    exit;
}

// Credentials are valid. Store provisional identity in session.
$_SESSION['auth_user_id']       = (int) $user['id'];
$_SESSION['auth_user_email']    = $email; // stored in the username column
$_SESSION['totp_verified']   = false;

if ((int) $user['totp_enabled'] === 1) {
    // Second factor required — redirect to verification screen.
    header('Location: mfa_verify.php');
} else {
    // No TOTP enrolled yet — redirect to setup.
    header('Location: mfa_setup.php');
}
exit;