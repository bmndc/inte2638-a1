<?php
// ── logout.php ────────────────────────────────────────────────────────────────
// Destroys the session entirely and redirects to the login page.

session_start();
session_unset();
session_destroy();
header('Location: login.php');
exit;
