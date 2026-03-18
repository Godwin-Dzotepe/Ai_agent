<?php
require_once 'db_connect.php';

// Disable error reporting for JSON output
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json');

// Admin check
if (!isset($_SESSION['user_id']) || !isset($_SESSION['is_admin'])) {
    http_response_code(403);
    echo json_encode(['error' => 'Forbidden: Admin access required']);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);
$prompt = $input['prompt'] ?? '';

if (empty($prompt)) {
    echo json_encode(['error' => 'Prompt is required']);
    exit();
}

// Fetch API Key
$stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = 'gemini_api_key'");
$stmt->execute();
$api_key = trim($stmt->fetchColumn() ?: '');

if (!$api_key) {
    echo json_encode(['error' => 'API Key not found in database settings table.']);
    exit();
}

$system_instruction = <<<EOD
You are a professional web designer creating portfolio templates. Create a complete HTML portfolio template based on the user's request.

Return ONLY a valid JSON object with this EXACT structure:
{
    "title": "Template Name",
    "description": "Brief description",
    "sections": [
        {
            "type": "hero|skills|experience|projects|contact|paragraph|heading|image",
            "content": {
                "text": "text content",
                "title": "heading text",
                "url": "image or link url",
                "skills": ["list", "of", "skills"],
                "experiences": [{"title": "role", "company": "org", "period": "time", "desc": "details"}]
            },
            "styles": {
                "backgroundColor": "#hex",
                "textColor": "#hex"
            }
        }
    ]
}

Ensure all types match the list: hero, skills, experience, projects, contact, paragraph, heading, image.
EOD;

function callGeminiAPI($prompt, $api_key, $system_instruction, $retry_count = 0) {
    $models = [
        'gemini-flash-latest',
        'gemini-2.5-flash',
        'gemini-2.0-flash',
        'gemini-pro-latest'
    ];

    $model_index = min(floor($retry_count / 2), count($models) - 1);
    $current_model = $models[$model_index];
    
    $api_url = "https://generativelanguage.googleapis.com/v1beta/models/{$current_model}:generateContent?key=" . $api_key;
    
    $data = [
        "contents" => [
            [
                "parts" => [
                    ["text" => $system_instruction . "\n\nUser Request: " . $prompt]
                ]
            ]
        ]
    ];

    $ch = curl_init($api_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 
    curl_setopt($ch, CURLOPT_TIMEOUT, 60);

    $response = curl_exec($ch);
    $err = curl_error($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($err) {
        if ($retry_count < 3) {
            sleep(pow(2, $retry_count));
            return callGeminiAPI($prompt, $api_key, $system_instruction, $retry_count + 1);
        }
        return ['error' => 'Connection Error: ' . $err];
    }

    if ($http_code !== 200) {
        $error_data = json_decode($response, true);
        $error_message = $error_data['error']['message'] ?? 'API Error (Code ' . $http_code . ')';
        
        if ($http_code === 429 || strpos($error_message, 'quota') !== false || strpos($error_message, 'limit') !== false) {
            if ($retry_count < 5) {
                $wait_time = pow(2, $retry_count) + rand(1, 3);
                sleep($wait_time);
                return callGeminiAPI($prompt, $api_key, $system_instruction, $retry_count + 1);
            }
        }
        return ['error' => $error_message, 'debug_info' => $response];
    }

    return json_decode($response, true);
}

$result = callGeminiAPI($prompt, $api_key, $system_instruction);

if (isset($result['error'])) {
    echo json_encode($result);
} else {
    echo json_encode($result);
}
?>