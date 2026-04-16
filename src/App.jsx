import React, { useState } from 'react';
import WorkoutModule from './components/WorkoutModule';
import DietModule from './components/DietModule';
import ChatModule from './components/ChatModule';
import TipsModule from './components/TipsModule';
import './App.css';

function App() {
  const [activeModule, setActiveModule] = useState('workout');

  const renderModule = () => {
    switch (activeModule) {
      case 'workout':
        return <WorkoutModule />;
      case 'diet':
        return <DietModule />;
      case 'chat':
        return <ChatModule />;
      case 'tips':
        return <TipsModule />;
      default:
        return <WorkoutModule />;
    }
  };

  return (
    <div className="App">
      <header className="app-header">
        <h1>Fitness Pro App</h1>
        <nav className="module-nav">
          <button
            className={activeModule === 'workout' ? 'active' : ''}
            onClick={() => setActiveModule('workout')}
          >
            Workout
          </button>
          <button
            className={activeModule === 'diet' ? 'active' : ''}
            onClick={() => setActiveModule('diet')}
          >
            Diet
          </button>
          <button
            className={activeModule === 'chat' ? 'active' : ''}
            onClick={() => setActiveModule('chat')}
          >
            Chat
          </button>
          <button
            className={activeModule === 'tips' ? 'active' : ''}
            onClick={() => setActiveModule('tips')}
          >
            Tips
          </button>
        </nav>
      </header>
      
      <main className="app-main">
        {renderModule()}
      </main>
    </div>
  );
}

export default App;
