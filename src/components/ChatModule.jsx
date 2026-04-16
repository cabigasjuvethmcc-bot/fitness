import React, { useState } from 'react';
import { sendChat } from '../services/api';

const ChatModule = () => {
  const [messages, setMessages] = useState([]);
  const [currentMessage, setCurrentMessage] = useState('');
  const [loading, setLoading] = useState(false);

  const handleSubmit = async (e) => {
    e.preventDefault();
    if (!currentMessage.trim()) return;

    const userMessage = { text: currentMessage, sender: 'user' };
    setMessages([...messages, userMessage]);
    
    setLoading(true);
    try {
      const response = await sendChat(currentMessage);
      const botMessage = { text: response.data.response, sender: 'bot' };
      setMessages(prev => [...prev, botMessage]);
    } catch (error) {
      console.error('Error sending chat:', error);
      const errorMessage = { text: 'Sorry, I encountered an error. Please try again.', sender: 'bot' };
      setMessages(prev => [...prev, errorMessage]);
    } finally {
      setLoading(false);
      setCurrentMessage('');
    }
  };

  return (
    <div className="chat-module">
      <h2>Fitness Assistant</h2>
      <div className="chat-messages">
        {messages.map((message, index) => (
          <div key={index} className={`message ${message.sender}`}>
            <div className="message-content">{message.text}</div>
          </div>
        ))}
        {loading && <div className="message bot">Thinking...</div>}
      </div>
      <form onSubmit={handleSubmit} className="chat-input">
        <input
          type="text"
          value={currentMessage}
          onChange={(e) => setCurrentMessage(e.target.value)}
          placeholder="Ask me about fitness, nutrition, or workouts..."
          disabled={loading}
        />
        <button type="submit" disabled={loading || !currentMessage.trim()}>
          Send
        </button>
      </form>
    </div>
  );
};

export default ChatModule;
