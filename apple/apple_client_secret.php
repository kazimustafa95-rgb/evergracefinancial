<?php
function build_apple_client_secret(array $config): string
{
    $header = [
        'alg' => 'ES256',
        'kid' => $config['key_id'],
    ];

    $time = time();

    $claims = [
        'iss' => $config['team_id'],
        'iat' => $time,
        'exp' => $time + 3600 * 6, // 6 hours
        'aud' => 'https://appleid.apple.com',
        'sub' => $config['client_id'],
    ];

    $base64UrlHeader  = rtrim(strtr(base64_encode(json_encode($header)), '+/', '-_'), '=');
    $base64UrlPayload = rtrim(strtr(base64_encode(json_encode($claims)), '+/', '-_'), '=');

    $data = $base64UrlHeader . '.' . $base64UrlPayload;

    $signature = '';
    openssl_sign($data, $signature, $config['private_key'], 'sha256');

    $base64UrlSignature = rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');

    return $data . '.' . $base64UrlSignature;
}
