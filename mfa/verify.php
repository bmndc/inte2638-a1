<?php
// ── verify.php ────────────────────────────────────────────────────────────────
// Renders the OTP entry form (Figure 3.2 / 3.3) and processes the submitted code.
// On a correct, non-expired code the user is redirected to success.php.
// On an incorrect or expired code the failure page is displayed inline.

session_start();
require_once 'config.php';

// Guard: the user must have a pending OTP in the session to reach this page.
if (empty($_SESSION['otp']) || empty($_SESSION['otp_created_at'])) {
    header('Location: login.php');
    exit;
}

$result  = null; // null = not yet submitted; 'success' or 'failure' after submission
$expired = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submitted_code = trim($_POST['code'] ?? '');
    $elapsed        = time() - $_SESSION['otp_created_at'];

    if ($elapsed > OTP_TTL) {
        // OTP has expired — clear it and force re-login.
        $expired = true;
        unset($_SESSION['otp'], $_SESSION['otp_created_at'], $_SESSION['otp_email']);
    } elseif ((int) $submitted_code === (int) $_SESSION['otp']) {
        // Correct code — mark the session as authenticated and clean up OTP data.
        $_SESSION['authenticated'] = true;
        unset($_SESSION['otp'], $_SESSION['otp_created_at'], $_SESSION['otp_email']);
        header('Location: success.php');
        exit;
    } else {
        $result = 'failure';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Two-Factor Authentication</title>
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
            width: 520px;
        }

        /* ── Figure 3.2: OTP prompt ─────────────────────────────────────── */
        .prompt p {
            font-weight: bold;
            margin-bottom: 6px;
        }

        .otp-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 14px;
        }

        .otp-row label { font-weight: bold; white-space: nowrap; }

        .otp-row input[type="text"] {
            padding: 4px 8px;
            border: 1px solid #aaa;
            border-radius: 3px;
            font-size: 13px;
            width: 160px;
        }

        .otp-row button {
            padding: 4px 14px;
            border: 1px solid #888;
            background: #e8e8e8;
            cursor: pointer;
            font-size: 13px;
            border-radius: 3px;
        }

        .otp-row button:hover { background: #d8d8d8; }

        /* ── Figure 3.4 / 3.5: Result messages ─────────────────────────── */
        .result {
            background: #000;
            color: #fff;
            padding: 16px 20px;
            font-weight: bold;
            font-size: 14px;
            margin-top: 20px;
        }

        .expired-notice {
            color: #c0392b;
            font-size: 13px;
            margin-top: 12px;
        }

        .back-link {
            display: inline-block;
            margin-top: 12px;
            font-size: 13px;
            color: #1a3a5c;
        }
    </style>
</head>
<body>
<div class="card">

    <?php if ($expired): ?>
        <!-- OTP has expired — prompt the user to start over -->
        <p class="expired-notice">Your verification code has expired. Please log in again.</p>
        <a class="back-link" href="login.php">← Return to login</a>

    <?php elseif ($result === 'failure'): ?>
        <!-- Figure 3.5: Failure message -->
        <div class="result">You have entered Wrong 2FA secret code. Login Failed!</div>
        <a class="back-link" href="verify.php">← Try again</a>

    <?php else: ?>
        <!-- Figure 3.2 / 3.3: OTP entry form -->
        <div class="prompt">
            <p>We have sent a secret code to your email.</p>
            <p>Please check your email and insert the code in the following input field:</p>
        </div>

        <form method="POST" action="verify.php">
            <div class="otp-row">
                <label for="code">Two Factor Authentication Code:</label>
                <input type="text" id="code" name="code"
                       placeholder="Enter Secret Code Here"
                       maxlength="6" autocomplete="one-time-code" required>
                <button type="submit">Verify Code</button>
            </div>
        </form>
    <?php endif; ?>

</div>
</body>
</html>
