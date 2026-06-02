<?php
$config = require __DIR__ . '/apple_config.php';

$params = [
    'response_type' => 'code id_token',
    'response_mode' => 'form_post',
    'client_id'     => $config['client_id'],
    'redirect_uri'  => $config['redirect_uri'],
    'scope'         => 'name email',
    'state'         => bin2hex(random_bytes(16)),
    'nonce'         => bin2hex(random_bytes(16)),
];

$url = 'https://appleid.apple.com/auth/authorize?' . http_build_query($params);
header("Location: $url");
exit;
