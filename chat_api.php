<?php
/**
 * Chat API Endpoint for OpenAI Integration
 * Handles AI chat requests server-side to avoid client-side restrictions
 */

require_once 'config.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Get the message from POST data
$message = $_POST['message'] ?? '';
if (empty($message)) {
    http_response_code(400);
    echo json_encode(['error' => 'Message is required']);
    exit;
}

// OpenAI API configuration
$api_key = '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'; // Move to config.php in production
$api_url = 'https://api.openai.com/v1/chat/completions';

// Prepare the request data
$request_data = [
    'model' => 'gpt-3.5-turbo',
    'messages' => [
        [
            'role' => 'system',
            'content' => 'You are a helpful helpdesk assistant. Provide clear, concise, and friendly responses to user queries about support tickets, account issues, and general help. Keep responses professional and under 200 words.'
        ],
        [
            'role' => 'user',
            'content' => $message
        ]
    ],
    'max_tokens' => 150,
    'temperature' => 0.7
];

// Initialize cURL
$ch = curl_init($api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($request_data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer ' . $api_key
]);
curl_setopt($ch, CURLOPT_TIMEOUT, 30); // 30 second timeout

// Execute the request
$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

// Handle errors
if ($error) {
    error_log("OpenAI API cURL error: " . $error);
    http_response_code(500);
    echo json_encode(['error' => 'Failed to connect to AI service']);
    exit;
}

if ($http_code !== 200) {
    error_log("OpenAI API HTTP error: " . $http_code . " - " . $response);
    http_response_code(500);
    echo json_encode(['error' => 'AI service error']);
    exit;
}

// Parse the response
$data = json_decode($response, true);
if (!$data || !isset($data['choices'][0]['message']['content'])) {
    error_log("OpenAI API invalid response: " . $response);
    http_response_code(500);
    echo json_encode(['error' => 'Invalid AI response']);
    exit;
}

// Return the AI response
echo json_encode([
    'response' => trim($data['choices'][0]['message']['content'])
]);
?>
