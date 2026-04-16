<?php
require_once '_config.php';

try {
    // Get POST data
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        throw new Exception('Invalid input data');
    }
    
    $fitness_level = $input['fitness_level'] ?? '';
    $goals = $input['goals'] ?? '';
    $equipment = $input['equipment'] ?? '';
    $duration = $input['duration'] ?? '';
    
    // Validate required fields
    if (empty($fitness_level) || empty($goals) || empty($duration)) {
        throw new Exception('Fitness level, goals, and duration are required');
    }
    
    // Create prompt for Gemini AI
    $prompt = "Generate a personalized workout plan with the following details:
    - Fitness Level: $fitness_level
    - Goals: $goals
    - Available Equipment: $equipment
    - Duration: $duration minutes
    
    Please provide a structured workout plan including:
    1. Warm-up exercises
    2. Main workout exercises with sets, reps, and rest periods
    3. Cool-down stretches
    4. Tips for proper form
    
    Format the response as JSON with the following structure:
    {
        \"warmup\": [
            {\"exercise\": \"name\", \"duration\": \"time\", \"instructions\": \"details\"}
        ],
        \"main_workout\": [
            {\"exercise\": \"name\", \"sets\": \"number\", \"reps\": \"range\", \"rest\": \"time\", \"instructions\": \"details\"}
        ],
        \"cooldown\": [
            {\"stretch\": \"name\", \"duration\": \"time\", \"instructions\": \"details\"}
        ],
        \"tips\": [\"tip1\", \"tip2\", \"tip3\"]
    }";
    
    // Call Gemini AI
    $workout_plan = callGeminiAI($prompt);
    
    // Try to parse as JSON, if fails return as text
    $workout_data = json_decode($workout_plan, true);
    if (!$workout_data) {
        $workout_data = ['plan' => $workout_plan];
    }
    
    // Store in Supabase (optional - for user history)
    try {
        $user_workout = [
            'user_id' => 'anonymous', // Replace with actual user ID when authentication is added
            'fitness_level' => $fitness_level,
            'goals' => $goals,
            'equipment' => $equipment,
            'duration' => (int)$duration,
            'workout_plan' => $workout_data,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        callSupabase('POST', 'workout_history', $user_workout);
    } catch (Exception $e) {
        // Log error but don't fail the request
        error_log('Supabase storage error: ' . $e->getMessage());
    }
    
    // Return success response
    echo json_encode([
        'success' => true,
        'data' => $workout_data
    ]);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
