<?php

echo "<h1>Check OpenAI API</h1>";

// check-openai.php
require __DIR__ . '/api-check-config.php'; // where OPENAI_API_KEY is defined

if (!defined('OPENAI_API_KEY') || !OPENAI_API_KEY) {
    die("OPENAI_API_KEY not set in config.php\n");
}

$ch = curl_init('https://api.openai.com/v1/models');
curl_setopt_array($ch, [
    CURLOPT_HTTPHEADER => [
        'Authorization: Bearer ' . OPENAI_API_KEY,
    ],
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 20,
]);

$response = curl_exec($ch);
$err = curl_error($ch);
$code = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
curl_close($ch);

echo "<pre>";

echo "<h2>Results</h2>";

if ($err) {
    echo "cURL Error: $err\n";
    exit;
}

echo "HTTP Status: $code\n";
echo "Raw Response:\n";
echo $response;

echo "</pre>";
