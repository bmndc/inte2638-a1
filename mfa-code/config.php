<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'inte2638');
define('TOTP_ISSUER', "Alice's E-Commerce");

require_once __DIR__ . '/vendor/autoload.php';

// Import necessary classes for the SVG provider
use RobThree\Auth\Providers\Qr\BaconQrCodeProvider;

function db(): mysqli {
    static $conn = null;
    if ($conn === null) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($conn->connect_error) {
            throw new RuntimeException('DB connection failed: ' . $conn->connect_error);
        }
    }
    return $conn;
}

function totp(): RobThree\Auth\TwoFactorAuth {
    // Force the use of SVG to avoid the Imagick extension requirement
    $qrProvider = new BaconQrCodeProvider(
        borderWidth: 4,
        backgroundColour: '#ffffff',
        foregroundColour: '#000000',
        format: 'svg' 
    );

    return new RobThree\Auth\TwoFactorAuth(
        issuer: TOTP_ISSUER,
        qrcodeprovider: $qrProvider
    );
}