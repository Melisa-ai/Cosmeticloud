<!-- chatbot_widget.php -->
<!-- Incluir este archivo en el footer.php o header.php -->

<?php
// Asegurarse de que la sesión esté iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Inicializar historial del chat si no existe
if (!isset($_SESSION['chat_history'])) {
    $_SESSION['chat_history'] = [];
}
?>

<!-- Botón flotante del chatbot -->
<div id="chatbot-toggle" class="chatbot-toggle">
    <i class="bi bi-chat-dots-fill"></i>
    <span class="notification-badge" id="chatbot-badge">1</span>
</div>

<!-- Widget del chatbot -->
<div id="chatbot-widget" class="chatbot-widget">
    <div class="chatbot-header">
        <div class="d-flex align-items-center">
            <div class="chatbot-avatar me-2">
                <i class="bi bi-robot"></i>
            </div>
            <div>
                <h6 class="mb-0">Asistente Virtual</h6>
                <small class="text-white-50">● En línea</small>
            </div>
        </div>
        <button class="chatbot-close" id="chatbot-close">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="chatbot-messages" id="chatbot-messages">
        <?php if (empty($_SESSION['chat_history'])): ?>
            <div class="chatbot-message bot">
                <div class="message-content">
                    ¡Hola! 👋 Soy tu asistente virtual. ¿En qué puedo ayudarte hoy?
                    <div class="message-time"><?= date('H:i') ?></div>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($_SESSION['chat_history'] as $msg): ?>
                <div class="chatbot-message <?= $msg['type'] ?>">
                    <div class="message-content">
                        <?= nl2br(htmlspecialchars($msg['message'])) ?>
                        <div class="message-time"><?= $msg['time'] ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="chatbot-quick-questions">
        <button class="quick-btn" onclick="sendQuickMessage('¿Cuáles son los horarios?')">
            <i class="bi bi-clock"></i> Horarios
        </button>
        <button class="quick-btn" onclick="sendQuickMessage('¿Información sobre envíos?')">
            <i class="bi bi-truck"></i> Envíos
        </button>
        <button class="quick-btn" onclick="sendQuickMessage('¿Métodos de pago?')">
            <i class="bi bi-credit-card"></i> Pagos
        </button>
    </div>

    <div class="chatbot-input-area">
        <form id="chatbot-form">
            <div class="input-group">
                <input type="text" class="form-control" id="chatbot-input" placeholder="Escribe tu mensaje..."
                    autocomplete="off" required>
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-send-fill"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    /* Estilos del chatbot flotante */
    .chatbot-toggle {
        position: fixed;
        bottom: 25px;
        right: 25px;
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #e91e63 0%, #c2185b 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 4px 15px rgba(233, 30, 99, 0.4);
        z-index: 999;
        transition: all 0.3s ease;
    }

    .chatbot-toggle:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 20px rgba(233, 30, 99, 0.5);
    }

    .chatbot-toggle i {
        color: white;
        font-size: 28px;
    }

    .notification-badge {
        position: absolute;
        top: -5px;
        right: -5px;
        background: #ff4444;
        color: white;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: bold;
        border: 2px solid white;
    }

    .chatbot-widget {
        position: fixed;
        bottom: 100px;
        right: 25px;
        width: 380px;
        height: 550px;
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        display: none;
        flex-direction: column;
        z-index: 998;
        animation: slideUp 0.3s ease;
    }

    .chatbot-widget.active {
        display: flex;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .chatbot-header {
        background: linear-gradient(135deg, #e91e63 0%, #c2185b 100%);
        color: white;
        padding: 18px 20px;
        border-radius: 20px 20px 0 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .chatbot-avatar {
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .chatbot-close {
        background: none;
        border: none;
        color: white;
        font-size: 20px;
        cursor: pointer;
        padding: 5px;
        transition: all 0.2s;
    }

    .chatbot-close:hover {
        transform: rotate(90deg);
    }

    .chatbot-messages {
        flex: 1;
        padding: 20px;
        overflow-y: auto;
        background: #f8f9fa;
    }

    .chatbot-message {
        margin-bottom: 15px;
        display: flex;
        animation: messageSlide 0.3s ease;
    }

    @keyframes messageSlide {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .chatbot-message.user {
        justify-content: flex-end;
    }

    .chatbot-message .message-content {
        max-width: 75%;
        padding: 12px 16px;
        border-radius: 18px;
        font-size: 14px;
        line-height: 1.4;
    }

    .chatbot-message.bot .message-content {
        background: white;
        color: #333;
        border-bottom-left-radius: 4px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .chatbot-message.user .message-content {
        background: linear-gradient(135deg, #e91e63 0%, #c2185b 100%);
        color: white;
        border-bottom-right-radius: 4px;
    }

    .message-time {
        font-size: 10px;
        opacity: 0.6;
        margin-top: 4px;
        text-align: right;
    }

    .chatbot-quick-questions {
        padding: 10px 20px;
        background: white;
        border-top: 1px solid #e0e0e0;
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .quick-btn {
        background: #f1f3f4;
        border: none;
        padding: 8px 12px;
        border-radius: 20px;
        font-size: 12px;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .quick-btn:hover {
        background: #ffe4ef;
        color: #e91e63;
    }

    .quick-btn i {
        font-size: 14px;
    }

    .chatbot-input-area {
        padding: 15px 20px;
        background: white;
        border-radius: 0 0 20px 20px;
    }

    .chatbot-input-area .input-group {
        display: flex;
        gap: 8px;
    }

    .chatbot-input-area .form-control {
        border: 2px solid #e0e0e0;
        border-radius: 25px;
        padding: 10px 16px;
        font-size: 14px;
    }

    .chatbot-input-area .form-control:focus {
        border-color: #e91e63;
        box-shadow: none;
    }

    .chatbot-input-area .btn {
        border-radius: 50%;
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #e91e63 0%, #c2185b 100%);
        border: none;
    }

    .chatbot-input-area .btn:hover {
        transform: scale(1.05);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .chatbot-widget {
            width: calc(100vw - 30px);
            height: calc(100vh - 120px);
            right: 15px;
            bottom: 90px;
        }
    }
</style>

<script>
    // JavaScript del chatbot
    document.addEventListener('DOMContentLoaded', function () {
        const toggle = document.getElementById('chatbot-toggle');
        const widget = document.getElementById('chatbot-widget');
        const closeBtn = document.getElementById('chatbot-close');
        const form = document.getElementById('chatbot-form');
        const input = document.getElementById('chatbot-input');
        const messages = document.getElementById('chatbot-messages');
        const badge = document.getElementById('chatbot-badge');

        // Abrir/cerrar chatbot
        toggle.addEventListener('click', function () {
            widget.classList.toggle('active');
            if (widget.classList.contains('active')) {
                input.focus();
                badge.style.display = 'none';
                scrollToBottom();
            }
        });

        closeBtn.addEventListener('click', function () {
            widget.classList.remove('active');
        });

        // Enviar mensaje
        form.addEventListener('submit', async function (e) {
            e.preventDefault();

            const message = input.value.trim();
            if (!message) return;

            // Agregar mensaje del usuario
            addMessage(message, 'user');
            input.value = '';

            try {
                const formData = new FormData();
                formData.append('message', message);

                // Obtener la ruta base del proyecto
                const baseUrl = window.location.origin + '/CosmetiCloud/';
                const response = await fetch(baseUrl + 'controllers/usuarios/chatbot/chatbot.php', {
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
                addMessage('Lo siento, hubo un error. Por favor intenta de nuevo.', 'bot');
            }
        });

        // Función para agregar mensajes
        function addMessage(text, type, time) {
            const messageDiv = document.createElement('div');
            messageDiv.className = `chatbot-message ${type}`;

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

        // Scroll automático
        function scrollToBottom() {
            messages.scrollTop = messages.scrollHeight;
        }

        // Mensajes rápidos
        window.sendQuickMessage = function (message) {
            input.value = message;
            form.dispatchEvent(new Event('submit'));
        };

        // Mostrar badge si hay mensajes sin leer
        <?php if (empty($_SESSION['chat_history'])): ?>
            badge.style.display = 'flex';
        <?php endif; ?>
    });
</script>