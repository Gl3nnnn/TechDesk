// // Floating Chat Widget JavaScript

// document.addEventListener('DOMContentLoaded', function() {
//     const chatWidget = document.getElementById('chat-widget');
//     const chatToggle = document.getElementById('chat-toggle');
//     const chatWindow = document.getElementById('chat-window');
//     const chatClose = document.getElementById('chat-close');
//     const chatForm = document.getElementById('chat-form');
//     const chatInput = document.getElementById('chat-input-field');
//     const chatMessages = document.getElementById('chat-messages');
//     const chatSendBtn = document.getElementById('chat-send-btn');

//     let isOpen = false;

//     const CHAT_API_URL = 'chat_api.php';

//     const autoResponses = {
//         'hello': 'Hello! Welcome to our Helpdesk. How can I assist you today?',
//         'hi': 'Hi there! How can I help you with your support needs?',
//         'help': 'I\'m here to help! You can ask me about ticket submission, status updates, or general support questions.',
//         'ticket': 'To submit a ticket, please log in and use the "Submit Ticket" option in the navigation menu.',
//         'status': 'You can check your ticket status by logging in and viewing your tickets.',
//         'password': 'For password issues, please use the "Forgot Password" link on the login page.',
//         'contact': 'You can contact support by submitting a ticket through our system.',
//         'faq': 'Check out our FAQ section for common questions and answers.',
//         'login': 'Please use the login form with your registered email and password.',
//         'register': 'Click the "Register" button to create a new account.',
//         'default': 'I\'m sorry, I didn\'t understand that. Please try rephrasing your question or submit a ticket for detailed assistance.'
//     };

//     function toggleChat() {
//         isOpen = !isOpen;
//         if (isOpen) {
//             chatWindow.style.display = 'flex';
//             chatToggle.style.transform = 'scale(0.9)';
//             setTimeout(() => {
//                 chatWindow.style.opacity = '1';
//                 chatWindow.style.transform = 'translateY(0) scale(1)';
//                 chatToggle.style.transform = 'scale(1)';
//             }, 50);
//             chatInput.focus();
//         } else {
//             chatWindow.style.opacity = '0';
//             chatWindow.style.transform = 'translateY(20px) scale(0.95)';
//             setTimeout(() => {
//                 chatWindow.style.display = 'none';
//             }, 300);
//         }
//     }

//     function addMessage(content, isUser = false) {
//         const messageDiv = document.createElement('div');
//         messageDiv.className = `message ${isUser ? 'user-message' : 'bot-message'}`;

//         const avatarDiv = document.createElement('div');
//         avatarDiv.className = 'message-avatar';
//         avatarDiv.innerHTML = isUser ? '<span>👤</span>' : '<span>🤖</span>';

//         const contentDiv = document.createElement('div');
//         contentDiv.className = 'message-content';
//         contentDiv.innerHTML = `<p>${content}</p><small class="message-time">${new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</small>`;

//         messageDiv.appendChild(avatarDiv);
//         messageDiv.appendChild(contentDiv);
//         chatMessages.appendChild(messageDiv);

//         chatMessages.scrollTop = chatMessages.scrollHeight;
//     }

//     async function getAIResponse(message) {
//         try {
//             const formData = new FormData();
//             formData.append('message', message);

//             const response = await fetch(CHAT_API_URL, {
//                 method: 'POST',
//                 body: formData
//             });

//             if (!response.ok) {
//                 throw new Error(`API request failed: ${response.status}`);
//             }

//             const data = await response.json();
//             if (data.error) {
//                 throw new Error(data.error);
//             }

//             return data.response;
//         } catch (error) {
//             console.error('Chat API error:', error);
//             return getAutoResponse(message);
//         }
//     }

//     function getAutoResponse(message) {
//         const lowerMessage = message.toLowerCase().trim();

//         if (autoResponses[lowerMessage]) {
//             return autoResponses[lowerMessage];
//         }

//         for (const [key, response] of Object.entries(autoResponses)) {
//             if (key !== 'default' && lowerMessage.includes(key)) {
//                 return response;
//             }
//         }

//         return autoResponses['default'];
//     }

//     function handleSubmit(e) {
//         e.preventDefault();
//         const message = chatInput.value.trim();
//         if (!message) return;

//         addMessage(message, true);
//         chatInput.value = '';

//         const typingDiv = document.createElement('div');
//         typingDiv.className = 'message bot-message typing';
//         typingDiv.innerHTML = `
//             <div class="message-avatar">
//                 <span>🤖</span>
//             </div>
//             <div class="message-content">
//                 <div class="typing-indicator">
//                     <span></span>
//                     <span></span>
//                     <span></span>
//                 </div>
//             </div>
//         `;
//         chatMessages.appendChild(typingDiv);
//         chatMessages.scrollTop = chatMessages.scrollHeight;

//         getAIResponse(message).then(response => {
//             typingDiv.remove();
//             addMessage(response);
//         }).catch(error => {
//             console.error('Error getting AI response:', error);
//             typingDiv.remove();
//             addMessage('Sorry, I\'m having trouble connecting right now. Please try again later.');
//         });
//     }

//     chatToggle.addEventListener('click', toggleChat);
//     chatClose.addEventListener('click', toggleChat);
//     chatForm.addEventListener('submit', handleSubmit);

//     document.addEventListener('keydown', function(e) {
//         if (e.key === 'Escape' && isOpen) {
//             toggleChat();
//         }
//     });

//     document.addEventListener('click', function(e) {
//         if (!chatWidget.contains(e.target) && isOpen) {
//             toggleChat();
//         }
//     });

//     window.addEventListener('resize', function() {
//         if (window.innerWidth <= 768 && isOpen) {
//             chatWindow.style.width = '90vw';
//             chatWindow.style.height = '80vh';
//         } else if (isOpen) {
//             chatWindow.style.width = '350px';
//             chatWindow.style.height = '500px';
//         }
//     });
// });
