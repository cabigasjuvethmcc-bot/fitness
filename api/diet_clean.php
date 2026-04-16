<?php
require_once "_config_clean.php";

$data = json_decode(file_get_contents("php://input"), true);

$prompt = "
Create a daily meal plan:

Weight: {$data['weight']} kg
Goal: {$data['goal']}

Include:
- Breakfast, lunch, dinner, snacks
- Affordable foods
- Nutrition tips
";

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
