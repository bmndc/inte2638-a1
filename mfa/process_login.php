<?php
// ── process_login.php ─────────────────────────────────────────────────────────
// Validates the submitted credentials. On success, generates a 6-digit OTP,
// stores it alongside its creation timestamp in the session, and sends it to
// the registered email address via PHPMailer over SMTP.
//
// PHPMailer installation:
//   1. Download the latest release from https://github.com/PHPMailer/PHPMailer
//   2. Place the src/ folder inside your project directory, e.g. lib/PHPMailer/src/
//   3. Adjust the require_once paths below accordingly.
//
// Alternatively, install via Composer:
//   composer require phpmailer/phpmailer
// Then replace the require_once statements with: require 'vendor/autoload.php';

session_start();
require_once 'config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Adjust these paths to match your directory structure.
require_once __DIR__ . '/lib/PHPMailer/src/Exception.php';
require_once __DIR__ . '/lib/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/lib/PHPMailer/src/SMTP.php';

// ── Input handling ────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$submitted_email    = trim($_POST['email']    ?? '');
$submitted_password = trim($_POST['password'] ?? '');
$remember           = !empty($_POST['remember']);

// Persist or clear the remembered email independently of authentication outcome.
if ($remember) {
    $_SESSION['remember_email'] = $submitted_email;
} else {
    unset($_SESSION['remember_email']);
}

// ── Credential validation ─────────────────────────────────────────────────────
// In production, retrieve the hashed password from the database and use
// password_verify($submitted_password, $stored_hash) for comparison.
if ($submitted_email !== VALID_EMAIL || $submitted_password !== VALID_PASSWORD) {
    $_SESSION['login_error'] = 'Invalid email or password.';
    header('Location: login.php');
    exit;
}

// ── OTP generation ────────────────────────────────────────────────────────────
// random_int() is cryptographically secure, unlike rand() or mt_rand().
// The range 100000–999999 guarantees exactly six digits.
$otp = random_int(100000, 999999);

$_SESSION['otp']            = $otp;
$_SESSION['otp_created_at'] = time();
$_SESSION['otp_email']      = $submitted_email;

// ── Email dispatch via PHPMailer ──────────────────────────────────────────────
$mail = new PHPMailer(true); // true enables exceptions

try {
    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = SMTP_USER;
    $mail->Password   = SMTP_PASS;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = SMTP_PORT;

    $mail->setFrom(SMTP_FROM, 'INTE2638 MFA Demo');
    $mail->addAddress($submitted_email);

    $mail->Subject = 'Your Two-Factor Authentication Code';
    $mail->Body    = "Your 2FA secret code is: {$otp}\n\nThis code expires in " . (OTP_TTL / 60) . " minutes.";

    $mail->send();
} catch (Exception $e) {
    // Log the mailer error for diagnostics but do not expose internal detail to the client.
    error_log('Mailer error: ' . $mail->ErrorInfo);
    $_SESSION['login_error'] = 'Failed to send verification email. Please try again.';
    header('Location: login.php');
    exit;
}

header('Location: verify.php');
exit;
