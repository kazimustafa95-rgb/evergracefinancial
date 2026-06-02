<?php

// Set your OpenAI API key here
$apiKey = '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';

// Define the API URL
$url = 'https://api.openai.com/v1/chat/completions';

// Set the headers
$headers = [
    'Content-Type: application/json',
    'Authorization: Bearer ' . $apiKey,
];

// Prepare the data (messages array) to be sent in the request
$data = [
    'model' => 'o1-mini',  // You can use "gpt-4" if you have access to it
    'messages' => [
        ['role' => 'system', 'content' => 'You are a helpful assistant.'],
        ['role' => 'user', 'content' => 'Hello! How can I use the API?']
    ],
    'max_tokens' => 100,  // Optional: limit the length of the response
];

// Initialize cURL
$ch = curl_init($url);

// Set cURL options
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

// Execute the cURL request and get the response
$response = curl_exec($ch);

// Check for errors
if (curl_errno($ch)) {
    echo 'Error:' . curl_error($ch);
} else {
    // Parse the JSON response
    $responseData = json_decode($response, true);
    
    print_r($responseData);
}

// Close the cURL session
curl_close($ch);

?>
