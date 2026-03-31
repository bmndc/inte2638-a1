<?php
// ── success.php ───────────────────────────────────────────────────────────────
// Protected page shown only after successful 2FA. Redirects unauthenticated
// requests back to the login page.

session_start();

if (empty($_SESSION['authenticated'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Successful</title>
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

        /* Figure 3.4: Success message */
        .result {
            background: #000;
            color: #fff;
            padding: 16px 20px;
            font-weight: bold;
            font-size: 14px;
        }

        .logout-link {
            display: inline-block;
            margin-top: 14px;
            font-size: 13px;
            color: #1a3a5c;
        }
    </style>
</head>
<body>
<div class="card">
    <div class="result">You have entered 2FA secret code correctly. Login Successful!</div>
    <a class="logout-link" href="logout.php">Log out</a>
</div>
</body>
</html>
