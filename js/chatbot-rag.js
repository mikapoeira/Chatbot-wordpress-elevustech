/*
 * Lógica principal do Chatbot RAG (v5.1 - Sem WooCommerce)
 */
document.addEventListener('DOMContentLoaded', function () {
    // --- Elementos da Interface ---
    const launcher = document.getElementById('chat-launcher');
    const chatWindow = document.getElementById('meu-chat');
    const closeBtn = document.getElementById('chat-close-btn');
    const form = document.getElementById('chat-form');
    const input = document.getElementById('chat-input');
    const chatBody = document.getElementById('chat-body');

    // --- Funções de Controle da Janela ---
    function openChat() {
        chatWindow.classList.add('chat-visible');
        chatWindow.classList.remove('chat-hidden');
        launcher.classList.add('launcher-hidden');
    }

    function closeChat() {
        chatWindow.classList.add('chat-hidden');
        chatWindow.classList.remove('chat-visible');
        launcher.classList.remove('launcher-hidden');
    }

    // --- LÓGICA DE AUTO-ABERTURA ---
    if (window.innerWidth > 768) { // Só em Desktop
        setTimeout(() => {
            if (sessionStorage.getItem('chatClosedByUser') !== 'true') {
                openChat();
            }
        }, 10000); // 10 segundos
    }

    // --- Lógica para Abrir e Fechar o Chat (com cliques) ---
    if (launcher && chatWindow && closeBtn) {
        launcher.addEventListener('click', openChat);

        closeBtn.addEventListener('click', function() {
            closeChat();
            sessionStorage.setItem('chatClosedByUser', 'true');
        });
    }

    // --- Lógica de Envio de Mensagem (Fetch API) ---
    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const userMessage = input.value.trim();

            if (userMessage === '') return;

            addMessage(userMessage, 'user');
            input.value = '';
            showTypingIndicator(); // Mostra "digitando..." inicial

            // Usando o objeto 'chatbot_ajax_object' passado pelo PHP
            fetch(chatbot_ajax_object.ajax_url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
                body: new URLSearchParams({
                    action: 'handle_chatbot_query',
                    nonce: chatbot_ajax_object.nonce,
                    message: userMessage
                })
            })
            .then(response => response.json())
            .then(data => {
                removeTypingIndicator(); // Remove o "digitando..." inicial
                
                if (data.success) {
                    const fullReply = data.data.reply;
                    const messages = fullReply.split('\n').filter(msg => msg.trim() !== '');
                    
                    sendMessagesSequentially(messages);
                } else {
                    addMessage('Opa, tive um problema aqui. Tente de novo mais tarde.', 'bot');
                    console.error('Erro na API:', data.data.message);
                }
            })
            .catch(error => {
                removeTypingIndicator();
                addMessage('Erro de conexão. Parece que estou offline.', 'bot');
                console.error('Erro no Fetch:', error);
            });
        });
    }

    // --- Funções Auxiliares de Mensagem (com pausas) ---

    function sendMessagesSequentially(messagesArray) {
        if (messagesArray.length === 0) return; 

        setTimeout(() => {
            const messageToSend = messagesArray.shift(); // Pega a primeira mensagem da fila
            addMessage(messageToSend, 'bot');

            if (messagesArray.length > 0) {
                showTypingIndicator();
                
                setTimeout(() => {
                    removeTypingIndicator();
                    sendMessagesSequentially(messagesArray); // Recursão
                }, 3000); // Pausa de 3 segundos entre as mensagens
            }
        }, 2000); // Pausa de 2 segundos antes da primeira resposta
    }
    
    function addMessage(text, type) {
        const messageContainer = document.createElement('div');
        messageContainer.classList.add('chat-message', type);

        if (type === 'bot') {
            messageContainer.innerHTML = `
                <div class="avatar">
                    <img src="${chatbot_ajax_object.bia_avatar_url}" alt="IA">
                </div>
                <div class="message-content">
                    <span></span>
                </div>
            `;
            messageContainer.querySelector('.message-content span').innerText = text;
        } else {
            messageContainer.innerHTML = `<div class="message-content"><span></span></div>`;
            messageContainer.querySelector('.message-content span').innerText = text;
        }

        chatBody.appendChild(messageContainer);
        chatBody.scrollTop = chatBody.scrollHeight;
    }
    
    function showTypingIndicator() {
        if (document.getElementById('typing-indicator')) return;

        const typingElement = document.createElement('div');
        typingElement.id = 'typing-indicator';
        typingElement.classList.add('chat-message', 'bot');
        typingElement.innerHTML = `
            <div class="avatar">
                <img src="${chatbot_ajax_object.bia_avatar_url}" alt="IA">
            </div>
            <div class="message-content">
                <span class="typing-dots"><span>.</span><span>.</span><span>.</span></span>
            </div>
        `;
        chatBody.appendChild(typingElement);
        chatBody.scrollTop = chatBody.scrollHeight;
    }

    function removeTypingIndicator() {
        const indicator = document.getElementById('typing-indicator');
        if (indicator) {
            indicator.remove();
        }
    }
});

// A parte bônus do WooCommerce foi REMOVIDA.