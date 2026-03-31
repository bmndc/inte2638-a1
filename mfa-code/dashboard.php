<?php
session_start();

if (empty($_SESSION['auth_user_id']) || empty($_SESSION['totp_verified'])) {
    header('Location: login.php'); exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Dashboard</title></head>
<body>
    <h1>Welcome, <?= htmlspecialchars($_SESSION['auth_user_email'],
                                       ENT_QUOTES, 'UTF-8') ?></h1>
    <p>You are fully authenticated.</p>
    <a href="logout.php">Sign out</a>
</body>
</html>