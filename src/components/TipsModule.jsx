import React, { useState, useEffect } from 'react';
import { getTips } from '../services/api';

const TipsModule = () => {
  const [tips, setTips] = useState([]);
  const [category, setCategory] = useState('all');
  const [loading, setLoading] = useState(false);

  const categories = ['all', 'workout', 'nutrition', 'recovery', 'motivation'];

  const fetchTips = async (selectedCategory = category) => {
    setLoading(true);
    try {
      const response = await getTips({ category: selectedCategory });
      setTips(response.data.tips || []);
    } catch (error) {
      console.error('Error fetching tips:', error);
      setTips([]);
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    fetchTips();
  }, []);

  const handleCategoryChange = (newCategory) => {
    setCategory(newCategory);
    fetchTips(newCategory);
  };

  return (
    <div className="tips-module">
      <h2>Fitness Tips</h2>
      <div className="category-filter">
        <label>Filter by category:</label>
        <select value={category} onChange={(e) => handleCategoryChange(e.target.value)}>
          {categories.map(cat => (
            <option key={cat} value={cat}>
              {cat.charAt(0).toUpperCase() + cat.slice(1)}
            </option>
          ))}
        </select>
      </div>
      
      {loading ? (
        <div className="loading">Loading tips...</div>
      ) : (
        <div className="tips-container">
          {tips.length === 0 ? (
            <div className="no-tips">No tips available for this category.</div>
          ) : (
            tips.map((tip, index) => (
              <div key={index} className="tip-card">
                <div className="tip-category">{tip.category}</div>
                <h3 className="tip-title">{tip.title}</h3>
                <p className="tip-content">{tip.content}</p>
                {tip.author && (
                  <div className="tip-author">- {tip.author}</div>
                )}
              </div>
            ))
          )}
        </div>
      )}
    </div>
  );
};

export default TipsModule;
