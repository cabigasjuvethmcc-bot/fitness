<?php
require_once '_config.php';

try {
    // Get POST data
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        throw new Exception('Invalid input data');
    }
    
    $dietary_preferences = $input['dietary_preferences'] ?? '';
    $allergies = $input['allergies'] ?? '';
    $goals = $input['goals'] ?? '';
    $meals_per_day = $input['meals_per_day'] ?? '';
    
    // Validate required fields
    if (empty($dietary_preferences) || empty($goals) || empty($meals_per_day)) {
        throw new Exception('Dietary preferences, goals, and meals per day are required');
    }
    
    // Create prompt for Gemini AI
    $prompt = "Generate a personalized diet plan with the following details:
    - Dietary Preferences: $dietary_preferences
    - Allergies/Restrictions: $allergies
    - Goals: $goals
    - Meals per Day: $meals_per_day
    
    Please provide a structured diet plan including:
    1. Daily calorie and macronutrient targets
    2. Meal plans for each meal with specific foods and portions
    3. Snack options
    4. Hydration recommendations
    5. Supplement suggestions (if applicable)
    
    Format the response as JSON with the following structure:
    {
        \"daily_targets\": {
            \"calories\": \"number\",
            \"protein\": \"grams\",
            \"carbs\": \"grams\",
            \"fat\": \"grams\"
        },
        \"meals\": [
            {
                \"meal\": \"Breakfast/Lunch/Dinner/Snack\",
                \"foods\": [
                    {\"food\": \"name\", \"portion\": \"amount\", \"calories\": \"number\"}
                ],
                \"total_calories\": \"number\"
            }
        ],
        \"hydration\": {
            \"daily_water\": \"ounces\",
            \"tips\": [\"tip1\", \"tip2\"]
        },
        \"supplements\": [
            {\"supplement\": \"name\", \"dosage\": \"amount\", \"timing\": \"when\"}
        ]
    }";
    
    // Call Gemini AI
    $diet_plan = callGeminiAI($prompt);
    
    // Try to parse as JSON, if fails return as text
    $diet_data = json_decode($diet_plan, true);
    if (!$diet_data) {
        $diet_data = ['plan' => $diet_plan];
    }
    
    // Store in Supabase (optional - for user history)
    try {
        $user_diet = [
            'user_id' => 'anonymous', // Replace with actual user ID when authentication is added
            'dietary_preferences' => $dietary_preferences,
            'allergies' => $allergies,
            'goals' => $goals,
            'meals_per_day' => (int)$meals_per_day,
            'diet_plan' => $diet_data,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        callSupabase('POST', 'diet_history', $user_diet);
    } catch (Exception $e) {
        // Log error but don't fail the request
        error_log('Supabase storage error: ' . $e->getMessage());
    }
    
    // Return success response
    echo json_encode([
        'success' => true,
        'data' => $diet_data
    ]);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
