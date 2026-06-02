<?php
// apple_config.php
return [
    'team_id'      => 'YOUR_TEAM_ID',
    'client_id'    => 'com.your.app.web', // Service ID
    'key_id'       => 'YOUR_KEY_ID',
    'redirect_uri' => 'https://your-domain.com/apple_callback.php',
    'private_key'  => <<<EOD
-----BEGIN PRIVATE KEY-----
YOUR_P8_KEY_CONTENT_HERE
-----END PRIVATE KEY-----
EOD
];
