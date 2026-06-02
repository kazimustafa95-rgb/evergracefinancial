<?php
header('Content-Type: application/json');

// --- CONFIGURATION ---
$api_key = 'AIzaSyD7mxflrlI28PYQHPELoYRLMYv2SNMY4io';  // Replace with real API key
$allowed_origin = 'https://evergracefinancial.com'; // Set your actual domain
$model = 'gemini-2.0-flash-lite';

// --- 1. Allow only AJAX requests ---
if (
    !isset($_SERVER['HTTP_X_REQUESTED_WITH']) ||
    strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) !== 'xmlhttprequest'
) {
    http_response_code(403);
    echo json_encode(['error' => 'Forbidden: AJAX requests only']);
    exit;
}

// --- 2. Restrict to your domain only ---
if (!isset($_SERVER['HTTP_ORIGIN']) || $_SERVER['HTTP_ORIGIN'] !== $allowed_origin) {
    http_response_code(403);
    echo json_encode(['error' => 'Forbidden: Invalid origin']);
    exit;
}

// Optional: allow CORS if needed
header('Access-Control-Allow-Origin: ' . $allowed_origin);

// --- 3. Validate input ---
if (!isset($_POST['val']) || empty(trim($_POST['val']))) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing input text']);
    exit;
}

$input = trim($_POST['val']);

// --- 4. Enforce minimum 30 words ---
$wordCount = str_word_count($input);
if ($wordCount < 30) {
    http_response_code(400);
    echo json_encode([
        'error' => 'Input must be at least 30 words. You provided ' . $wordCount . '.'
    ]);
    exit;
}

$prompt = <<<EOD
Rewrite the following text to be more emotional and compelling for donors. Provide only one rewritten version with no explanations or additional text:

$input
EOD;

$url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";

$headers = [
    "Content-Type: application/json",
    "x-goog-api-key: $api_key"
];

$body = json_encode([
    "contents" => [
        [
            "parts" => [
                ["text" => $prompt]
            ]
        ]
    ]
]);

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_POSTFIELDS, $body);

$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);

// --- 4. Return cleaned output ---
if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
    echo json_encode(['rewritten_text' => trim($data['candidates'][0]['content']['parts'][0]['text'])]);
} else {
    http_response_code(500);
    echo json_encode([
        'error' => $data['error']['message'] ?? 'Unknown error',
        'raw_response' => $data
    ]);
}
