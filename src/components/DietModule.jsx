import React, { useState } from 'react';
import { generateDiet } from '../services/api';

const DietModule = () => {
  const [dietData, setDietData] = useState({
    dietary_preferences: '',
    allergies: '',
    goals: '',
    meals_per_day: ''
  });
  const [diet, setDiet] = useState(null);
  const [loading, setLoading] = useState(false);

  const handleChange = (e) => {
    setDietData({
      ...dietData,
      [e.target.name]: e.target.value
    });
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    setLoading(true);
    try {
      const response = await generateDiet(dietData);
      setDiet(response.data);
    } catch (error) {
      console.error('Error generating diet:', error);
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="diet-module">
      <h2>Diet Plan Generator</h2>
      <form onSubmit={handleSubmit}>
        <div>
          <label>Dietary Preferences:</label>
          <select name="dietary_preferences" value={dietData.dietary_preferences} onChange={handleChange}>
            <option value="">Select Preference</option>
            <option value="omnivore">Omnivore</option>
            <option value="vegetarian">Vegetarian</option>
            <option value="vegan">Vegan</option>
            <option value="keto">Keto</option>
            <option value="paleo">Paleo</option>
          </select>
        </div>
        <div>
          <label>Allergies:</label>
          <input type="text" name="allergies" value={dietData.allergies} onChange={handleChange} placeholder="e.g., nuts, dairy, gluten" />
        </div>
        <div>
          <label>Goals:</label>
          <input type="text" name="goals" value={dietData.goals} onChange={handleChange} placeholder="e.g., weight loss, muscle gain, maintenance" />
        </div>
        <div>
          <label>Meals per Day:</label>
          <select name="meals_per_day" value={dietData.meals_per_day} onChange={handleChange}>
            <option value="">Select</option>
            <option value="3">3 meals</option>
            <option value="4">4 meals</option>
            <option value="5">5 meals</option>
            <option value="6">6 meals</option>
          </select>
        </div>
        <button type="submit" disabled={loading}>
          {loading ? 'Generating...' : 'Generate Diet Plan'}
        </button>
      </form>
      
      {diet && (
        <div className="diet-result">
          <h3>Your Diet Plan</h3>
          <pre>{JSON.stringify(diet, null, 2)}</pre>
        </div>
      )}
    </div>
  );
};

export default DietModule;
