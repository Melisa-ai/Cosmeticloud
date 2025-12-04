<?php



// Limpiar historial
if (isset($_GET['clear'])) {
    $_SESSION['chat_history'] = [];
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chatbot - Soporte E-commerce</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .chat-container {
            width: 100%;
            max-width: 600px;
            height: 700px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .chat-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            text-align: center;
        }

        .chat-header h2 {
            margin-bottom: 5px;
        }

        .status {
            font-size: 14px;
            opacity: 0.9;
        }

        .chat-messages {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            background: #f5f5f5;
        }

        .message {
            margin-bottom: 15px;
            display: flex;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .message.user {
            justify-content: flex-end;
        }

        .message-content {
            max-width: 70%;
            padding: 12px 16px;
            border-radius: 18px;
            position: relative;
        }

        .message.bot .message-content {
            background: white;
            color: #333;
            border-bottom-left-radius: 4px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .message.user .message-content {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-bottom-right-radius: 4px;
        }

        .message-time {
            font-size: 11px;
            opacity: 0.6;
            margin-top: 4px;
        }

        .chat-input-area {
            padding: 20px;
            background: white;
            border-top: 1px solid #e0e0e0;
        }

        .input-wrapper {
            display: flex;
            gap: 10px;
        }

        #messageInput {
            flex: 1;
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 25px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.3s;
        }

        #messageInput:focus {
            border-color: #667eea;
        }

        button {
            padding: 12px 24px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 600;
            transition: transform 0.2s;
        }

        button:hover {
            transform: scale(1.05);
        }

        button:active {
            transform: scale(0.95);
        }

        .clear-btn {
            padding: 8px 16px;
            font-size: 12px;
            background: #e74c3c;
            margin-top: 10px;
        }

        .quick-questions {
            display: flex;
            gap: 8px;
            margin-top: 10px;
            flex-wrap: wrap;
        }

        .quick-btn {
            padding: 6px 12px;
            font-size: 12px;
            background: #ecf0f1;
            color: #333;
            border-radius: 15px;
        }
    </style>
</head>

<body>
    <div class="chat-container">
        <div class="chat-header">
            <h2>🛍️ Soporte E-commerce</h2>
            <div class="status">● En línea - Respuesta inmediata</div>
        </div>

        <div class="chat-messages" id="chatMessages">
            <?php if (empty($_SESSION['chat_history'])): ?>
                <div class="message bot">
                    <div class="message-content">
                        ¡Hola! 👋 Soy tu asistente virtual. ¿En qué puedo ayudarte hoy?
                        <div class="message-time"><?= date('H:i') ?></div>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($_SESSION['chat_history'] as $msg): ?>
                    <div class="message <?= $msg['type'] ?>">
                        <div class="message-content">
                            <?= nl2br($msg['message']) ?>
                            <div class="message-time"><?= $msg['time'] ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="chat-input-area">
            <form id="chatForm" method="POST">
                <div class="input-wrapper">
                    <input type="text" id="messageInput" name="message" placeholder="Escribe tu mensaje..."
                        autocomplete="off" required>
                    <button type="submit">Enviar</button>
                </div>
                <div class="quick-questions">
                    <button type="button" class="quick-btn" onclick="sendQuick('horarios')">Horarios</button>
                    <button type="button" class="quick-btn" onclick="sendQuick('envíos')">Envíos</button>
                    <button type="button" class="quick-btn" onclick="sendQuick('pagos')">Pagos</button>
                    <button type="button" class="quick-btn" onclick="sendQuick('devoluciones')">Devoluciones</button>
                </div>
            </form>
            <a href="?clear=1">
                <button class="clear-btn">Limpiar Chat</button>
            </a>
        </div>
    </div>

    <script>
        const form = document.getElementById('chatForm');
        const input = document.getElementById('messageInput');
        const messages = document.getElementById('chatMessages');

        // Auto-scroll al final
        function scrollToBottom() {
            messages.scrollTop = messages.scrollHeight;
        }

        scrollToBottom();

        // Enviar mensaje con AJAX
        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const message = input.value.trim();
            if (!message) return;

            // Agregar mensaje del usuario al DOM
            addMessage(message, 'user');
            input.value = '';

            try {
                const formData = new FormData();
                formData.append('message', message);

                const response = await fetch('', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const data = await response.json();

                if (data.success) {
                    setTimeout(() => {
                        addMessage(data.response, 'bot', data.time);
                    }, 500);
                }
            } catch (error) {
                console.error('Error:', error);
            }
        });

        function addMessage(text, type, time) {
            const messageDiv = document.createElement('div');
            messageDiv.className = `message ${type}`;

            const currentTime = time || new Date().toLocaleTimeString('es-MX', {
                hour: '2-digit',
                minute: '2-digit'
            });

            messageDiv.innerHTML = `
                <div class="message-content">
                    ${text.replace(/\n/g, '<br>')}
                    <div class="message-time">${currentTime}</div>
                </div>
            `;

            messages.appendChild(messageDiv);
            scrollToBottom();
        }

        function sendQuick(question) {
            input.value = question;
            form.dispatchEvent(new Event('submit'));
        }

        // Focus en input
        input.focus();
    </script>
</body>

</html>