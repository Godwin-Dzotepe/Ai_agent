<?php
require_once 'db_connect.php';

// Fetch API Key
$stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = 'gemini_api_key'");
$stmt->execute();
$api_key = trim($stmt->fetchColumn() ?: '');

if (!$api_key) {
    die("API Key not found in database.");
}

$models_to_test = [
    "gemini-flash-latest",
    "gemini-2.0-flash",
    "gemini-pro-latest",
    "gemini-2.5-flash"
];

echo "<h1>Gemini API Diagnostic</h1>";

foreach ($models_to_test as $model) {
    echo "<h2>Testing model: $model</h2>";
    
    $api_url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key=" . $api_key;
    
    $data = [
        "contents" => [
            ["parts" => [["text" => "Say 'Ready'"]]]
        ]
    ];
    
    $ch = curl_init($api_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($http_code === 200) {
        $data = json_decode($response, true);
        $text = $data['candidates'][0]['content']['parts'][0]['text'] ?? 'No text returned';
        echo "<p style='color:green'>Success! Response: $text</p>";
    } else {
        $err_data = json_decode($response, true);
        $msg = $err_data['error']['message'] ?? 'Unknown error';
        echo "<p style='color:red'>Failed with code $http_code. Error: $msg</p>";
        echo "<pre>Raw response: " . htmlspecialchars($response) . "</pre>";
    }
}

// Also list all models
echo "<h2>All Available Models</h2>";
$url = "https://generativelanguage.googleapis.com/v1beta/models?key=" . $api_key;
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($http_code === 200) {
    $data = json_decode($response, true);
    echo "<ul>";
    if (isset($data['models'])) {
        foreach ($data['models'] as $model) {
            echo "<li>" . $model['name'] . "</li>";
        }
    }
    echo "</ul>";
}
?>