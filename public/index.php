<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fitness Pro App</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 0; 
            padding: 20px; 
            background: #f5f5f5;
        }
        .app {
            text-align: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .app-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        .app-header h1 {
            margin: 0 0 20px 0;
            font-size: 2.5rem;
        }
        .module-nav {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .module-nav button {
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1rem;
        }
        .module-nav button:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }
        .module-nav button.active {
            background: white;
            color: #667eea;
            border-color: white;
        }
        .app-main {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .workout-form {
            max-width: 500px;
            margin: 0 auto;
            text-align: left;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }
        .form-group button {
            background: #667eea;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            width: 100%;
        }
        .form-group button:hover {
            background: #5a6fd8;
        }
        .workout-result {
            margin-top: 20px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 5px;
            text-align: left;
        }
        .workout-result h3 {
            color: #667eea;
            margin-top: 0;
        }
        .workout-result ul {
            margin: 10px 0;
            padding-left: 20px;
        }
    </style>
</head>
<body>
    <div class="app">
        <header class="app-header">
            <h1>Fitness Pro App</h1>
            <nav class="module-nav">
                <button class="active" onclick="showModule('workout')">Workout</button>
                <button onclick="showModule('diet')">Diet</button>
                <button onclick="showModule('chat')">Chat</button>
                <button onclick="showModule('tips')">Tips</button>
            </nav>
        </header>
        
        <main class="app-main">
            <div id="workout-module" class="module-content">
                <h2>Workout Generator</h2>
                <div class="workout-form">
                    <div class="form-group">
                        <label>Fitness Level:</label>
                        <select id="fitness-level">
                            <option value="">Select Level</option>
                            <option value="beginner">Beginner</option>
                            <option value="intermediate">Intermediate</option>
                            <option value="advanced">Advanced</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Goals:</label>
                        <input type="text" id="goals" placeholder="e.g., weight loss, muscle gain">
                    </div>
                    <div class="form-group">
                        <label>Equipment:</label>
                        <input type="text" id="equipment" placeholder="e.g., dumbbells, resistance bands">
                    </div>
                    <div class="form-group">
                        <label>Duration (minutes):</label>
                        <input type="number" id="duration" placeholder="30">
                    </div>
                    <div class="form-group">
                        <button onclick="generateWorkout()">Generate Workout</button>
                    </div>
                </div>
                <div id="workout-result"></div>
            </div>
            
            <div id="diet-module" class="module-content" style="display: none;">
                <h2>Diet Plan Generator</h2>
                <div class="workout-form">
                    <div class="form-group">
                        <label>Dietary Preferences:</label>
                        <input type="text" id="dietary-preferences" placeholder="e.g., vegetarian, keto, paleo">
                    </div>
                    <div class="form-group">
                        <label>Allergies:</label>
                        <input type="text" id="allergies" placeholder="e.g., nuts, dairy, gluten">
                    </div>
                    <div class="form-group">
                        <label>Goals:</label>
                        <input type="text" id="diet-goals" placeholder="e.g., weight loss, muscle gain">
                    </div>
                    <div class="form-group">
                        <label>Meals per day:</label>
                        <select id="meals-per-day">
                            <option value="">Select</option>
                            <option value="3">3 meals</option>
                            <option value="4">4 meals</option>
                            <option value="5">5 meals</option>
                            <option value="6">6 meals</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <button onclick="generateDiet()">Generate Diet Plan</button>
                    </div>
                </div>
                <div id="diet-result"></div>
            </div>
            
            <div id="chat-module" class="module-content" style="display: none;">
                <h2>Fitness Chat Assistant</h2>
                <div style="max-width: 600px; margin: 0 auto;">
                    <div id="chat-messages" style="height: 300px; overflow-y: auto; border: 1px solid #ddd; padding: 10px; margin-bottom: 10px; background: #f8f9fa;">
                        <div style="text-align: center; color: #666; padding: 20px;">Start a conversation about fitness!</div>
                    </div>
                    <div style="display: flex; gap: 10px;">
                        <input type="text" id="chat-input" placeholder="Ask about fitness, nutrition, or workouts..." style="flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                        <button onclick="sendMessage()" style="padding: 10px 20px; background: #667eea; color: white; border: none; border-radius: 5px; cursor: pointer;">Send</button>
                    </div>
                </div>
            </div>
            
            <div id="tips-module" class="module-content" style="display: none;">
                <h2>Fitness Tips & Advice</h2>
                <div class="workout-form">
                    <div class="form-group">
                        <label>Category:</label>
                        <select id="tips-category">
                            <option value="">Select Category</option>
                            <option value="nutrition">Nutrition</option>
                            <option value="exercise">Exercise</option>
                            <option value="recovery">Recovery</option>
                            <option value="motivation">Motivation</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <button onclick="getTips()">Get Tips</button>
                    </div>
                </div>
                <div id="tips-result"></div>
            </div>
        </main>
    </div>

    <script>
        function showModule(moduleName) {
            // Hide all modules
            document.querySelectorAll('.module-content').forEach(module => {
                module.style.display = 'none';
            });
            
            // Remove active class from all buttons
            document.querySelectorAll('.module-nav button').forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Show selected module
            document.getElementById(moduleName + '-module').style.display = 'block';
            
            // Add active class to clicked button
            event.target.classList.add('active');
        }
        
        function generateWorkout() {
            const fitnessLevel = document.getElementById('fitness-level').value;
            const goals = document.getElementById('goals').value;
            const equipment = document.getElementById('equipment').value;
            const duration = document.getElementById('duration').value;
            
            if (!fitnessLevel || !goals || !duration) {
                alert('Please fill in all required fields');
                return;
            }
            
            // Show loading
            document.getElementById('workout-result').innerHTML = '<p>Generating workout...</p>';
            
            // Call API
            fetch('/api/workout.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    fitness_level: fitnessLevel,
                    goals: goals,
                    equipment: equipment,
                    duration: duration
                })
            })
            .then(response => response.json())
            .then(data => {
                displayWorkoutResult(data);
            })
            .catch(error => {
                console.error('Error:', error);
                // Fallback to demo workout
                const demoWorkout = {
                    level: fitnessLevel,
                    goals: goals,
                    equipment: equipment || 'bodyweight',
                    duration: duration,
                    exercises: [
                        { name: 'Push-ups', sets: 3, reps: '10-15' },
                        { name: 'Squats', sets: 3, reps: '15-20' },
                        { name: 'Plank', sets: 3, reps: '30-60 seconds' },
                        { name: 'Jumping Jacks', sets: 3, reps: '30 seconds' }
                    ]
                };
                displayWorkoutResult(demoWorkout);
            });
        }
        
        function displayWorkoutResult(workout) {
            document.getElementById('workout-result').innerHTML = `
                <h3>Your Workout Plan</h3>
                <p><strong>Level:</strong> ${workout.level || 'N/A'}</p>
                <p><strong>Goals:</strong> ${workout.goals || 'N/A'}</p>
                <p><strong>Equipment:</strong> ${workout.equipment || 'N/A'}</p>
                <p><strong>Duration:</strong> ${workout.duration || 'N/A'} minutes</p>
                <h4>Exercises:</h4>
                <ul>
                    ${(workout.exercises || []).map(ex => `<li><strong>${ex.name}:</strong> ${ex.sets} sets of ${ex.reps}</li>`).join('')}
                </ul>
            `;
        }
        
        function generateDiet() {
            const preferences = document.getElementById('dietary-preferences').value;
            const allergies = document.getElementById('allergies').value;
            const goals = document.getElementById('diet-goals').value;
            const mealsPerDay = document.getElementById('meals-per-day').value;
            
            if (!preferences || !goals || !mealsPerDay) {
                alert('Please fill in all required fields');
                return;
            }
            
            document.getElementById('diet-result').innerHTML = '<p>Generating diet plan...</p>';
            
            // Call API
            fetch('/api/diet.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    dietary_preferences: preferences,
                    allergies: allergies,
                    goals: goals,
                    meals_per_day: mealsPerDay
                })
            })
            .then(response => response.json())
            .then(data => {
                displayDietResult(data);
            })
            .catch(error => {
                console.error('Error:', error);
                // Fallback demo
                const demoDiet = {
                    preferences: preferences,
                    goals: goals,
                    meals_per_day: mealsPerDay,
                    meal_plan: [
                        'Breakfast: Oatmeal with berries and nuts',
                        'Lunch: Grilled chicken salad with vegetables',
                        'Dinner: Baked fish with quinoa and steamed broccoli',
                        'Snack: Greek yogurt with honey'
                    ]
                };
                displayDietResult(demoDiet);
            });
        }
        
        function displayDietResult(diet) {
            document.getElementById('diet-result').innerHTML = `
                <h3>Your Diet Plan</h3>
                <p><strong>Preferences:</strong> ${diet.preferences || 'N/A'}</p>
                <p><strong>Goals:</strong> ${diet.goals || 'N/A'}</p>
                <p><strong>Meals per day:</strong> ${diet.meals_per_day || 'N/A'}</p>
                <h4>Meal Plan:</h4>
                <ul>
                    ${(diet.meal_plan || []).map(meal => `<li>${meal}</li>`).join('')}
                </ul>
            `;
        }
        
        function sendMessage() {
            const input = document.getElementById('chat-input');
            const message = input.value.trim();
            
            if (!message) return;
            
            const messagesDiv = document.getElementById('chat-messages');
            
            // Add user message
            messagesDiv.innerHTML += `<div style="margin: 10px 0;"><strong>You:</strong> ${message}</div>`;
            
            input.value = '';
            
            // Add bot loading message
            messagesDiv.innerHTML += `<div style="margin: 10px 0; color: #666;">Assistant is typing...</div>`;
            messagesDiv.scrollTop = messagesDiv.scrollHeight;
            
            // Call API
            fetch('/api/chat.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ message: message })
            })
            .then(response => response.json())
            .then(data => {
                // Remove loading message
                messagesDiv.removeChild(messagesDiv.lastChild);
                
                // Add bot response
                messagesDiv.innerHTML += `<div style="margin: 10px 0;"><strong>Assistant:</strong> ${data.response || 'I can help you with fitness questions!'}</div>`;
                messagesDiv.scrollTop = messagesDiv.scrollHeight;
            })
            .catch(error => {
                console.error('Error:', error);
                // Remove loading message
                messagesDiv.removeChild(messagesDiv.lastChild);
                
                // Add fallback response
                messagesDiv.innerHTML += `<div style="margin: 10px 0;"><strong>Assistant:</strong> I can help you with workout plans, nutrition advice, and fitness tips. What would you like to know?</div>`;
                messagesDiv.scrollTop = messagesDiv.scrollHeight;
            });
        }
        
        function getTips() {
            const category = document.getElementById('tips-category').value;
            
            if (!category) {
                alert('Please select a category');
                return;
            }
            
            document.getElementById('tips-result').innerHTML = '<p>Getting tips...</p>';
            
            // Call API
            fetch('/api/tips.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ category: category })
            })
            .then(response => response.json())
            .then(data => {
                displayTipsResult(data);
            })
            .catch(error => {
                console.error('Error:', error);
                // Fallback demo tips
                const demoTips = {
                    category: category,
                    tips: [
                        'Stay consistent with your routine',
                        'Listen to your body and rest when needed',
                        'Stay hydrated throughout the day',
                        'Focus on proper form over heavy weights'
                    ]
                };
                displayTipsResult(demoTips);
            });
        }
        
        function displayTipsResult(tips) {
            document.getElementById('tips-result').innerHTML = `
                <h3>${tips.category || 'Fitness'} Tips</h3>
                <ul>
                    ${(tips.tips || []).map(tip => `<li>${tip}</li>`).join('')}
                </ul>
            `;
        }
        
        // Allow Enter key to send chat message
        document.getElementById('chat-input').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                sendMessage();
            }
        });
    </script>
</body>
</html>
