<?php
// controllers/usuarios/chatbot/chatbot.php
session_start();

// Inicializar historial del chat
if (!isset($_SESSION['chat_history'])) {
    $_SESSION['chat_history'] = [];
}

// Configuración del chatbot mejorada para e-commerce de maquillaje
class EcommerceChatbot
{
    private $responses = [
        // Saludos
        'hola' => 'hola|hey|buenos dias|buenas tardes|buenas noches|hi|hello',
        'respuesta_hola' => '¡Hola! 💄 Bienvenido a CosmetiCloud. ¿En qué puedo ayudarte hoy?',

        // Horarios
        'horario' => 'horario|hora|cuando abren|cuando cierran|abierto',
        'respuesta_horario' => 'Nuestro horario de atención es de Lunes a Viernes de 9:00 AM a 6:00 PM, y Sábados de 10:00 AM a 2:00 PM. 🕐',

        // Envíos
        'envio' => 'envio|envios|entrega|shipping|delivery|entregar',
        'respuesta_envio' => 'Realizamos envíos a todo el país. El tiempo de entrega es de 3-5 días hábiles. ¡El envío es GRATIS en compras mayores a $1000! 📦✨',

        // Métodos de pago
        'pago' => 'pago|pagar|metodo de pago|formas de pago|tarjeta|efectivo',
        'respuesta_pago' => 'Aceptamos:\n💳 Tarjetas de crédito/débito (Visa, Mastercard, American Express)\n💰 PayPal\n🏦 Transferencias bancarias\n📮 Pago contra entrega',

        // Devoluciones
        'devolucion' => 'devolucion|devolver|reembolso|garantia|cambio',
        'respuesta_devolucion' => 'Tienes 30 días para devolver cualquier producto. El artículo debe estar sin usar y en su empaque original. Procesamos reembolsos en 5-7 días hábiles. 🔄',

        // Seguimiento
        'seguimiento' => 'rastreo|rastrear|seguimiento|track|donde esta mi pedido|mi orden',
        'respuesta_seguimiento' => 'Puedes rastrear tu pedido en la sección "Mis Pedidos" de tu cuenta. También recibirás un email con el link de seguimiento. 📍',

        // Contacto
        'contacto' => 'contacto|telefono|email|correo|hablar con alguien|llamar',
        'respuesta_contacto' => 'Contáctanos por:\n📧 Email: soporte@cosmeticloud.com\n📞 Teléfono: (993) 123-4567\n💬 WhatsApp: (993) 987-6543',

        // Productos
        'producto' => 'producto|catalogo|que venden|articulos|tienen',
        'respuesta_producto' => 'Vendemos maquillaje de alta calidad: labiales, sombras, bases, máscaras, rubores y más. Visita nuestro catálogo completo. 💋✨',

        // Categorías específicas
        'labial' => 'labial|lipstick|labios',
        'respuesta_labial' => 'Contamos con labiales de larga duración, mates, brillosos y en diversos tonos. Visita nuestra sección de labiales. 💄',

        'sombra' => 'sombra|eyeshadow|ojos',
        'respuesta_sombra' => 'Tenemos paletas de sombras con tonos nude, ahumados, vibrantes y más. Perfectas para cualquier look. 👁️✨',

        'base' => 'base|foundation|maquillaje base',
        'respuesta_base' => 'Nuestras bases de maquillaje están disponibles en múltiples tonos y acabados: mate, natural y luminoso. 🎨',

        'mascara' => 'mascara|rimel|pestañas',
        'respuesta_mascara' => 'Nuestras máscaras de pestañas ofrecen volumen, longitud y definición. ¡Consigue una mirada impactante! 👁️',

        'rubor' => 'rubor|blush|colorete',
        'respuesta_rubor' => 'Tenemos rubores en polvo, crema y líquido. Diversos tonos para lograr el look perfecto. 🌸',

        // Marcas
        'marca' => 'marca|marcas|que marcas',
        'respuesta_marca' => 'Manejamos marcas reconocidas de alta calidad. Puedes filtrar por marca en nuestra página de productos. ⭐',

        // Precios y ofertas
        'precio' => 'precio|costo|cuanto|barato|caro|oferta|descuento|promocion',
        'respuesta_precio' => 'Nuestros precios van desde $50 hasta $900. Tenemos productos para todos los presupuestos. ¡Revisa nuestras ofertas especiales! 💰',

        // Registro y cuenta
        'cuenta' => 'cuenta|registro|registrarme|crear cuenta|perfil',
        'respuesta_cuenta' => 'Puedes crear una cuenta en "Registrarse" en el menú superior. Con tu cuenta podrás hacer seguimiento de pedidos y guardar tus favoritos. 👤',

        // Favoritos
        'favorito' => 'favorito|favoritos|lista de deseos|me gusta',
        'respuesta_favorito' => 'Para guardar productos como favoritos, haz clic en el ícono de corazón ❤️ en cada producto. Debes tener una cuenta activa.',

        // Carrito
        'carrito' => 'carrito|compra|comprar|agregar',
        'respuesta_carrito' => 'Haz clic en "Agregar al carrito" en cualquier producto. Puedes ver tu carrito haciendo clic en el ícono 🛒 en el menú.',

        // Stock
        'stock' => 'stock|disponible|hay|tienen en stock|agotado',
        'respuesta_stock' => 'Puedes ver la disponibilidad de cada producto en su página de detalle. Si dice "En stock", está disponible para compra inmediata. ✅',

        // Tonos
        'tono' => 'tono|tonos|color|colores|tonalidad',
        'respuesta_tono' => 'Cada producto muestra los tonos disponibles. Puedes filtrar por tono en la página de productos. 🎨',

        // Filtros y búsqueda
        'buscar' => 'buscar|encontrar|filtro|filtrar',
        'respuesta_buscar' => 'Usa la barra de búsqueda en la parte superior para encontrar productos. También puedes filtrar por categoría, marca y precio. 🔍',

        // Ayuda general
        'ayuda' => 'ayuda|ayudame|necesito ayuda|auxilio',
        'respuesta_ayuda' => 'Estoy aquí para ayudarte. Puedo responder preguntas sobre productos, envíos, pagos, devoluciones y más. ¿Qué necesitas saber? 😊',

        // Despedida
        'adios' => 'adios|chao|gracias|bye|hasta luego',
        'respuesta_adios' => 'Gracias por contactarnos. ¡Que tengas un día hermoso! 💕✨',

        // Default
        'default' => 'Lo siento, no entiendo tu pregunta. 😊 Puedo ayudarte con:\n• Horarios\n• Envíos y entregas\n• Métodos de pago\n• Devoluciones\n• Productos y categorías\n• Seguimiento de pedidos\n• Contacto'
    ];

    public function processMessage($message)
    {
        $message = strtolower(trim($message));
        $message = $this->removeAccents($message);

        // Buscar coincidencias en los patrones
        foreach ($this->responses as $key => $pattern) {
            if (strpos($key, 'respuesta_') === false && $key !== 'default') {
                $patterns = explode('|', $pattern);
                foreach ($patterns as $p) {
                    if (strpos($message, trim($p)) !== false) {
                        return $this->responses['respuesta_' . $key];
                    }
                }
            }
        }

        return $this->responses['default'];
    }

    // Función para remover acentos y normalizar texto
    private function removeAccents($string)
    {
        $unwanted = [
            'á' => 'a',
            'é' => 'e',
            'í' => 'i',
            'ó' => 'o',
            'ú' => 'u',
            'Á' => 'a',
            'É' => 'e',
            'Í' => 'i',
            'Ó' => 'o',
            'Ú' => 'u',
            'ñ' => 'n',
            'Ñ' => 'n',
            'ü' => 'u',
            'Ü' => 'u'
        ];
        return strtr($string, $unwanted);
    }
}

// Procesar mensaje
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');

    $userMessage = $_POST['message'] ?? '';

    if (!empty($userMessage)) {
        try {
            $chatbot = new EcommerceChatbot();
            $botResponse = $chatbot->processMessage($userMessage);

            // Guardar en historial
            $_SESSION['chat_history'][] = [
                'type' => 'user',
                'message' => htmlspecialchars($userMessage),
                'time' => date('H:i')
            ];

            $_SESSION['chat_history'][] = [
                'type' => 'bot',
                'message' => $botResponse,
                'time' => date('H:i')
            ];

            // Retornar respuesta exitosa
            echo json_encode([
                'success' => true,
                'response' => $botResponse,
                'time' => date('H:i')
            ]);

        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Error al procesar el mensaje: ' . $e->getMessage()
            ]);
        }
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'El mensaje no puede estar vacío'
        ]);
    }
    exit;
}

// Si se accede directamente sin POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => 'Método no permitido. Use POST.'
    ]);
    exit;
}
?>