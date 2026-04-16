import React, { useState } from 'react';
import { generateWorkout } from '../services/api';

const WorkoutModule = () => {
  const [workoutData, setWorkoutData] = useState({
    fitness_level: '',
    goals: '',
    equipment: '',
    duration: ''
  });
  const [workout, setWorkout] = useState(null);
  const [loading, setLoading] = useState(false);

  const handleChange = (e) => {
    setWorkoutData({
      ...workoutData,
      [e.target.name]: e.target.value
    });
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    setLoading(true);
    try {
      const response = await generateWorkout(workoutData);
      setWorkout(response.data);
    } catch (error) {
      console.error('Error generating workout:', error);
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="workout-module">
      <h2>Workout Generator</h2>
      <form onSubmit={handleSubmit}>
        <div>
          <label>Fitness Level:</label>
          <select name="fitness_level" value={workoutData.fitness_level} onChange={handleChange}>
            <option value="">Select Level</option>
            <option value="beginner">Beginner</option>
            <option value="intermediate">Intermediate</option>
            <option value="advanced">Advanced</option>
          </select>
        </div>
        <div>
          <label>Goals:</label>
          <input type="text" name="goals" value={workoutData.goals} onChange={handleChange} placeholder="e.g., weight loss, muscle gain" />
        </div>
        <div>
          <label>Equipment:</label>
          <input type="text" name="equipment" value={workoutData.equipment} onChange={handleChange} placeholder="e.g., dumbbells, resistance bands" />
        </div>
        <div>
          <label>Duration (minutes):</label>
          <input type="number" name="duration" value={workoutData.duration} onChange={handleChange} placeholder="30" />
        </div>
        <button type="submit" disabled={loading}>
          {loading ? 'Generating...' : 'Generate Workout'}
        </button>
      </form>
      
      {workout && (
        <div className="workout-result">
          <h3>Your Workout Plan</h3>
          <pre>{JSON.stringify(workout, null, 2)}</pre>
        </div>
      )}
    </div>
  );
};

export default WorkoutModule;
