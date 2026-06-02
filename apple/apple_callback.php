<?php
$config = require __DIR__ . '/apple_config.php';
require __DIR__ . '/apple_client_secret.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}

// From Apple
$code  = $_POST['code']  ?? null;
$state = $_POST['state'] ?? null;
$idTok = $_POST['id_token'] ?? null;

if (!$code) {
    exit('Missing authorization code');
}

// Build client_secret
$clientSecret = build_apple_client_secret($config);

// Exchange code for tokens
$ch = curl_init('https://appleid.apple.com/auth/token');
curl_setopt_array($ch, [
    CURLOPT_POST       => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
    CURLOPT_POSTFIELDS => http_build_query([
        'grant_type'    => 'authorization_code',
        'code'          => $code,
        'client_id'     => $config['client_id'],
        'client_secret' => $clientSecret,
        'redirect_uri'  => $config['redirect_uri'],
    ]),
]);
$response = curl_exec($ch);
if ($response === false) {
    exit('cURL error: ' . curl_error($ch));
}
curl_close($ch);

$data = json_decode($response, true);
if (empty($data['id_token'])) {
    var_dump($data);
    exit('No id_token from Apple');
}

// Decode id_token (JWT) to get user info (email, sub, etc.)
$parts = explode('.', $data['id_token']);
$payload = json_decode(base64_decode(strtr($parts[1], '-_', '+/')), true);

// Example: create/login user
$appleUserId = $payload['sub'] ?? null;
$email       = $payload['email'] ?? null;

// TODO: verify Apple’s signature using their public keys (JWKS) before trusting payload
// Store user session
session_start();
$_SESSION['user_id']       = $appleUserId;
$_SESSION['user_email']    = $email;
$_SESSION['apple_payload'] = $payload;

// Redirect to dashboard
header('Location: /dashboard.php');
exit;
