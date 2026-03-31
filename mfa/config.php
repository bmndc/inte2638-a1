<?php
// ── Application configuration ────────────────────────────────────────────────
// Place this file outside the web root in production.
// For XAMPP, keep it in the same directory and restrict access via .htaccess.

// Valid credentials. In a real application these would be stored in a database
// as hashed values. For demonstration purposes, plain values are used here.
define('VALID_EMAIL',    'm.nhduc.bui1@gmail.com');   // Replace with your RMIT student email
define('VALID_PASSWORD', '1234');

// SMTP configuration for sending the OTP via PHP's mail() function.
// XAMPP on Windows uses a local sendmail stub (sendmail.exe / fake sendmail).
// To send real email, configure php.ini [mail function] to point to an SMTP relay,
// or use a library such as PHPMailer with an SMTP provider (e.g. Gmail, Mailtrap).
//
// For a Gmail SMTP relay using PHPMailer, set:
//   SMTP_HOST     = 'smtp.gmail.com'
//   SMTP_PORT     = 587
//   SMTP_USER     = your Gmail address
//   SMTP_PASS     = your Gmail App Password (not your account password)
//   SMTP_FROM     = your Gmail address
//
// If you are using Mailtrap for testing, replace the values accordingly.
define('SMTP_HOST', 'sandbox.smtp.mailtrap.io');
define('SMTP_PORT', 2525);
define('SMTP_USER', '3d85b9002ff1be');  // Replace with your email
define('SMTP_PASS', '16b71fa051fd94'); // Replace with your App Password
define('SMTP_FROM', 'buiminhduc1@outlook.com.vn');  // Replace with your email

// OTP lifetime in seconds. After this period the code is invalidated.
define('OTP_TTL', 300); // 5 minutes
