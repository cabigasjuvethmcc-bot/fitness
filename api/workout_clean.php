<?php
require_once "_config_clean.php";

$data = json_decode(file_get_contents("php://input"), true);

$prompt = "
You are a professional fitness coach.

Create a workout plan:

Age: {$data['age']}
Weight: {$data['weight']} kg
Height: {$data['height']} cm
Goal: {$data['goal']}
Level: {$data['level']}
Days: {$data['days']}

Include:
- Weekly plan
- Sets, reps, rest
- Warm-up and cooldown
";

$requestBody = [
    "contents" => [
        ["parts" => [["text" => $prompt]]]
    ]
];

$response = file_get_contents(
    "https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent?key=$GEMINI_API_KEY",
    false,
    stream_context_create([
        "http" => [
            "method" => "POST",
            "header" => "Content-Type: application/json",
            "content" => json_encode($requestBody)
        ]
    ])
);

echo $response;
?>
