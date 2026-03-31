<?php
session_start();
$errors = $_SESSION['login_errors'] ?? [];
unset($_SESSION['login_errors']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login — Alice's E-Commerce</title>
</head>
<body>
    <h1>Sign in</h1>

    <?php foreach ($errors as $e): ?>
        <p style="color:red;"><?= htmlspecialchars($e, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endforeach; ?>

    <form action="login_process.php" method="POST">
        <label for="email">Email</label><br>
        <input type="email" id="email" name="email"
               required autocomplete="username"><br><br>

        <label for="password">Password</label><br>
        <input type="password" id="password" name="password"
               required autocomplete="current-password"><br><br>

        <button type="submit">Sign in</button>
    </form>
</body>
</html>