<?php
require_once '_config.php';

try {
    // Get POST data
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['message'])) {
        throw new Exception('Message is required');
    }
    
    $user_message = trim($input['message']);
    
    if (empty($user_message)) {
        throw new Exception('Message cannot be empty');
    }
    
    // Create prompt for Gemini AI
    $prompt = "You are a professional fitness and nutrition assistant. The user is asking: '$user_message'
    
    Please provide a helpful, accurate, and encouraging response. Consider:
    1. Safety and proper form
    2. Evidence-based advice
    3. Personalization when possible
    4. Clear and actionable recommendations
    5. When to consult professionals (doctors, certified trainers)
    
    Keep responses conversational but informative. If the question is about medical conditions, always recommend consulting a healthcare professional.
    
    Format your response as a helpful chat message without JSON formatting.";
    
    // Call Gemini AI
    $ai_response = callGeminiAI($prompt);
    
    // Store conversation in Supabase (optional - for chat history)
    try {
        $chat_message = [
            'user_id' => 'anonymous', // Replace with actual user ID when authentication is added
            'user_message' => $user_message,
            'ai_response' => $ai_response,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        callSupabase('POST', 'chat_history', $chat_message);
    } catch (Exception $e) {
        // Log error but don't fail the request
        error_log('Supabase storage error: ' . $e->getMessage());
    }
    
    // Return success response
    echo json_encode([
        'success' => true,
        'response' => $ai_response
    ]);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
