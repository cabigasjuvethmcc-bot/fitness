<?php
require_once "_config_clean.php";

$data = json_decode(file_get_contents("php://input"), true);

$message = $data["message"];

$prompt = "You are a fitness coach. Answer clearly: $message";

$response = file_get_contents(
    "https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent?key=$GEMINI_API_KEY",
    false,
    stream_context_create([
        "http" => [
            "method" => "POST",
            "header" => "Content-Type: application/json",
            "content" => json_encode([
                "contents" => [
                    ["parts" => [["text" => $prompt]]]
                ]
            ])
        ]
    ])
);

echo $response;
?>
