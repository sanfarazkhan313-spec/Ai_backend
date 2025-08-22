<?php
// Load environment variables
$apiKey = getenv("OPENAI_API_KEY");

// JSON input lene ke liye
$input = json_decode(file_get_contents("php://input"), true);
$prompt = $input["prompt"] ?? "Hello!";

// OpenAI API call
$ch = curl_init("https://api.openai.com/v1/chat/completions");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer " . $apiKey
]);

$data = [
    "model" => "gpt-3.5-turbo",
    "messages" => [
        ["role" => "user", "content" => $prompt]
    ]
];

curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

$response = curl_exec($ch);
curl_close($ch);

// Output JSON
header("Content-Type: application/json");
echo $response;
?>
