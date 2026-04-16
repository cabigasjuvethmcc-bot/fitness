<?php
require_once '_config.php';

try {
    // Get POST data
    $input = json_decode(file_get_contents('php://input'), true);
    
    $category = $input['category'] ?? 'all';
    
    // Validate category
    $valid_categories = ['all', 'workout', 'nutrition', 'recovery', 'motivation'];
    if (!in_array($category, $valid_categories)) {
        throw new Exception('Invalid category');
    }
    
    // Create prompt for Gemini AI
    $category_filter = $category === 'all' ? 'all fitness-related areas' : $category;
    $prompt = "Generate 5-7 professional fitness tips specifically for $category_filter. 
    
    Please provide tips that are:
    1. Actionable and practical
    2. Evidence-based
    3. Suitable for various fitness levels
    4. Engaging and motivational
    
    Format the response as JSON with the following structure:
    [
        {
            \"title\": \"Catchy tip title\",
            \"content\": \"Detailed explanation of the tip (2-3 sentences)\",
            \"category\": \"$category\",
            \"author\": \"Fitness Pro App AI\"
        }
    ]";
    
    // Call Gemini AI
    $tips_response = callGeminiAI($prompt);
    
    // Parse JSON response
    $tips_data = json_decode($tips_response, true);
    
    if (!$tips_data || !is_array($tips_data)) {
        // Fallback to default tips if AI fails
        $tips_data = getDefaultTips($category);
    }
    
    // Return success response
    echo json_encode([
        'success' => true,
        'tips' => $tips_data
    ]);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}

function getDefaultTips($category) {
    $default_tips = [
        'workout' => [
            ['title' => 'Warm-Up Properly', 'content' => 'Always spend 5-10 minutes warming up before exercise to prevent injury and improve performance.', 'category' => 'workout', 'author' => 'Fitness Pro App'],
            ['title' => 'Progressive Overload', 'content' => 'Gradually increase weight, reps, or intensity to continue making progress and avoid plateaus.', 'category' => 'workout', 'author' => 'Fitness Pro App'],
            ['title' => 'Form Over Weight', 'content' => 'Prioritize proper form over lifting heavy weights. Good form prevents injuries and maximizes results.', 'category' => 'workout', 'author' => 'Fitness Pro App']
        ],
        'nutrition' => [
            ['title' => 'Stay Hydrated', 'content' => 'Drink at least 8 glasses of water daily. Proper hydration is essential for optimal performance and recovery.', 'category' => 'nutrition', 'author' => 'Fitness Pro App'],
            ['title' => 'Protein Timing', 'content' => 'Consume protein within 30 minutes after workout to support muscle recovery and growth.', 'category' => 'nutrition', 'author' => 'Fitness Pro App'],
            ['title' => 'Balanced Meals', 'content' => 'Include protein, complex carbs, and healthy fats in each meal for sustained energy and nutrition.', 'category' => 'nutrition', 'author' => 'Fitness Pro App']
        ],
        'recovery' => [
            ['title' => 'Get Enough Sleep', 'content' => 'Aim for 7-9 hours of quality sleep nightly. Sleep is crucial for muscle repair and hormone regulation.', 'category' => 'recovery', 'author' => 'Fitness Pro App'],
            ['title' => 'Active Recovery', 'content' => 'On rest days, engage in light activities like walking or stretching to promote blood flow and reduce soreness.', 'category' => 'recovery', 'author' => 'Fitness Pro App'],
            ['title' => 'Listen to Your Body', 'content' => 'Pay attention to signs of overtraining like fatigue, irritability, and decreased performance.', 'category' => 'recovery', 'author' => 'Fitness Pro App']
        ],
        'motivation' => [
            ['title' => 'Set Realistic Goals', 'content' => 'Create achievable short-term goals that lead to your long-term objectives for consistent motivation.', 'category' => 'motivation', 'author' => 'Fitness Pro App'],
            ['title' => 'Track Progress', 'content' => 'Keep a workout log or take progress photos to visualize your improvements and stay motivated.', 'category' => 'motivation', 'author' => 'Fitness Pro App'],
            ['title' => 'Find Your Why', 'content' => 'Connect with your deeper motivation for fitness to push through challenging days and maintain consistency.', 'category' => 'motivation', 'author' => 'Fitness Pro App']
        ],
        'all' => [
            ['title' => 'Consistency is Key', 'content' => 'Regular exercise and nutrition habits yield better results than occasional intense efforts.', 'category' => 'workout', 'author' => 'Fitness Pro App'],
            ['title' => 'Listen to Your Body', 'content' => 'Pay attention to pain, fatigue, and hunger signals to optimize your fitness journey.', 'category' => 'recovery', 'author' => 'Fitness Pro App'],
            ['title' => 'Stay Hydrated', 'content' => 'Proper hydration is essential for performance, recovery, and overall health.', 'category' => 'nutrition', 'author' => 'Fitness Pro App'],
            ['title' => 'Set SMART Goals', 'content' => 'Make goals Specific, Measurable, Achievable, Relevant, and Time-bound for success.', 'category' => 'motivation', 'author' => 'Fitness Pro App'],
            ['title' => 'Form First', 'content' => 'Master proper exercise form before increasing weight or intensity to prevent injuries.', 'category' => 'workout', 'author' => 'Fitness Pro App']
        ]
    ];
    
    return $default_tips[$category] ?? $default_tips['all'];
}
?>
