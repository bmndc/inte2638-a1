<?php
/**
 * process.php
 * Handles POST submission from register.php.
 *
 * Execution flow:
 *   1. Reject any non-POST requests immediately.
 *   2. Sanitise and validate all user-supplied fields.
 *   3. Verify the reCAPTCHA token with Google's API.
 *   4. Hash the password and insert the new account into the database.
 *   5. Redirect back to register.php with a success or error message.
 *
 * All redirects follow the Post/Redirect/Get pattern to prevent duplicate
 * form submissions on browser refresh.
 */

session_start();
require_once 'config.php';

// ── 1. Method guard ──────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}

$errors = [];

// ── 2. Field validation ──────────────────────────────────────────────────────
$username         = trim($_POST['username']         ?? '');
$password         = $_POST['password']              ?? '';
$confirm_password = $_POST['confirm_password']      ?? '';

// Persist the username across the redirect so the field is re-populated.
$_SESSION['form_username'] = $username;

if ($username === '') {
    $errors[] = 'Username is required.';
} elseif (strlen($username) < 3 || strlen($username) > 30) {
    $errors[] = 'Username must be between 3 and 30 characters.';
} elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
    $errors[] = 'Username may only contain letters, digits, and underscores.';
}

if ($password === '') {
    $errors[] = 'Password is required.';
} elseif (strlen($password) < PASSWORD_MIN_LENGTH) {
    $errors[] = 'Password must be at least ' . PASSWORD_MIN_LENGTH . ' characters.';
} elseif (!preg_match('/[A-Z]/', $password)) {
    $errors[] = 'Password must contain at least one uppercase letter.';
} elseif (!preg_match('/[a-z]/', $password)) {
    $errors[] = 'Password must contain at least one lowercase letter.';
} elseif (!preg_match('/[0-9]/', $password)) {
    $errors[] = 'Password must contain at least one number.';
}

if ($password !== $confirm_password) {
    $errors[] = 'Passwords do not match.';
}

// ── 3. reCAPTCHA v2 verification ─────────────────────────────────────────────
//
// When the user completes the reCAPTCHA challenge, the widget writes a
// one-time token into the hidden field `g-recaptcha-response`. This token
// must be validated server-side; client-side inspection alone is trivially
// bypassed. The verification call is made from the server to Google's API
// (server-to-server), so it cannot be intercepted or forged by the client.
//
// The response is a JSON object with:
//   { "success": true|false, "challenge_ts": "...", "hostname": "..." }
// On failure, an "error-codes" array is also present.

$recaptcha_token = $_POST['g-recaptcha-response'] ?? '';

if ($recaptcha_token === '') {
    $errors[] = 'Please complete the reCAPTCHA challenge.';
} else {
    // Build the POST body for the verification request.
    $verify_payload = http_build_query([
        'secret'   => RECAPTCHA_SECRET_KEY,
        'response' => $recaptcha_token,
        'remoteip' => $_SERVER['REMOTE_ADDR'],  // Optional; helps Google detect abuse.
    ]);

    // Use PHP's HTTP stream context rather than cURL so that no additional
    // PHP extensions are required beyond the standard XAMPP installation.
    $context = stream_context_create([
        'http' => [
            'method'  => 'POST',
            'header'  => "Content-Type: application/x-www-form-urlencoded\r\n",
            'content' => $verify_payload,
            'timeout' => 5,
        ],
    ]);

    $response_raw = @file_get_contents(RECAPTCHA_VERIFY_URL, false, $context);

    if ($response_raw === false) {
        // Network failure — fail closed to prevent bypassing the challenge.
        $errors[] = 'Could not contact the reCAPTCHA service. Please try again.';
    } else {
        $response_data = json_decode($response_raw, true);

        if (empty($response_data['success'])) {
            // Capture Google's error codes for diagnostic logging.
            $error_codes = implode(', ', $response_data['error-codes'] ?? ['unknown']);
            error_log('reCAPTCHA verification failed: ' . $error_codes);
            $errors[] = 'reCAPTCHA verification failed. Please try again.';
        }
        // On success, $response_data['hostname'] should equal your domain.
        // In production, add: if ($response_data['hostname'] !== $_SERVER['HTTP_HOST']) ...
    }
}

// ── Abort here if any validation or CAPTCHA check failed ────────────────────
if (!empty($errors)) {
    $_SESSION['form_errors'] = $errors;
    header('Location: register.php');
    exit;
}

// ── 4. Database insertion ────────────────────────────────────────────────────
//
// Passwords are hashed with PASSWORD_BCRYPT (cost factor 12) before storage.
// The plain-text password is never written to disk or logged.
// A parameterised query (prepared statement) is used to prevent SQL injection.

$password_hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

try {
    $dsn = sprintf(
        'mysql:host=%s;dbname=%s;charset=%s',
        DB_HOST, DB_NAME, DB_CHARSET
    );
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    $pdo  = new PDO($dsn, DB_USER, DB_PASS, $options);
    $stmt = $pdo->prepare(
        'INSERT INTO users (username, password_hash, created_at)
         VALUES (:username, :password_hash, NOW())'
    );
    $stmt->execute([
        ':username'      => $username,
        ':password_hash' => $password_hash,
    ]);

    // Clear the persisted username now that registration succeeded.
    unset($_SESSION['form_username']);
    $_SESSION['success'] = 'Account created successfully. You may now log in.';

} catch (PDOException $e) {
    // MySQL error code 1062 = Duplicate entry (unique constraint violation).
    if ($e->getCode() === '23000') {
        $_SESSION['form_errors'] = ['That username is already taken.'];
    } else {
        error_log('Database error: ' . $e->getMessage());
        $_SESSION['form_errors'] = ['A server error occurred. Please try again later.'];
    }
}

// ── 5. Redirect (Post/Redirect/Get) ──────────────────────────────────────────
header('Location: register.php');
exit;
