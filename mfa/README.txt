# Simple MFA — Setup Instructions

## Directory structure

Place all files under a single folder inside XAMPP's `htdocs`, for example:

    C:\xampp\htdocs\mfa\
    ├── config.php
    ├── login.php
    ├── process_login.php
    ├── verify.php
    ├── success.php
    ├── logout.php
    └── lib\
        └── PHPMailer\
            └── src\
                ├── Exception.php
                ├── PHPMailer.php
                └── SMTP.php

Then open http://localhost/mfa/login.php in a browser.

## Installing PHPMailer

1. Download the latest release ZIP from https://github.com/PHPMailer/PHPMailer/releases
2. Extract it and copy the `src/` folder to `lib/PHPMailer/src/` within the project.

Alternatively, if Composer is available:

    composer require phpmailer/phpmailer

Then replace the three `require_once` lines in `process_login.php` with:

    require 'vendor/autoload.php';

## Configuring Gmail SMTP

Gmail requires an App Password rather than your account password.

1. Go to https://myaccount.google.com/apppasswords
2. Create a new App Password for "Mail / Windows Computer" (or any label).
3. Copy the generated 16-character password into `config.php` as `SMTP_PASS`.
4. Set `SMTP_USER` and `SMTP_FROM` to your Gmail address.

For RMIT student email (@rmit.edu.vn), the same procedure applies if your
institution permits App Passwords. If not, use Mailtrap (https://mailtrap.io)
as a safe testing SMTP relay — it captures outgoing mail without delivering it,
which is ideal for a controlled demonstration environment.

## Mailtrap configuration (recommended for lab demonstration)

1. Register at https://mailtrap.io and create an inbox.
2. In the inbox settings, select "PHP > PHPMailer" to retrieve SMTP credentials.
3. Update config.php:
   - SMTP_HOST = 'sandbox.smtp.mailtrap.io'
   - SMTP_PORT = 2525
   - SMTP_USER = (Mailtrap username shown in inbox settings)
   - SMTP_PASS = (Mailtrap password shown in inbox settings)
   - SMTP_FROM = any address (Mailtrap accepts anything)

## Security notes for academic write-up

- `random_int()` is used instead of `rand()` or `mt_rand()` because it draws
  from a cryptographically secure pseudorandom number generator (CSPRNG). This
  is the correct choice for any security-sensitive value such as an OTP.

- The OTP is stored server-side in the PHP session, never transmitted back to
  the client except via email. This prevents an attacker from reading it from
  a cookie or page source.

- A 5-minute TTL (OTP_TTL = 300) is enforced server-side. The comparison uses
  time() at the moment of submission, not at page load, so the timer cannot be
  cheated by keeping the tab open.

- The session is invalidated immediately after a successful authentication or
  OTP expiry, preventing replay attacks using a previously valid code.

- Credentials are compared with strict equality. In a production system,
  passwords would be stored as bcrypt hashes and verified with password_verify().
