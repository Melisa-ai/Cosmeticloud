<?php include('includes/header.php'); ?>

<style>
    .help-header {
        text-align: center;
        padding: 60px 0 40px;
        background: linear-gradient(135deg, #f8f9fa 0%, #fff 100%);
    }

    .help-icon {
        width: 64px;
        height: 64px;
        margin: 0 auto 20px;
        background: linear-gradient(135deg, #e91e63 0%, #c2185b 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 32px;
    }

    .help-title {
        font-size: 2.5rem;
        font-weight: bold;
        color: #333;
        margin-bottom: 15px;
    }

    .help-subtitle {
        font-size: 1.125rem;
        color: #6c757d;
    }

    .category-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        padding: 30px;
        margin-bottom: 30px;
    }

    .category-title {
        font-size: 1.5rem;
        font-weight: bold;
        color: #333;
        margin-bottom: 20px;
    }

    .accordion-button:not(.collapsed) {
        background-color: #fff;
        color: #e91e63;
        border-bottom: 2px solid #e91e63;
    }

    .accordion-button:focus {
        box-shadow: none;
        border-color: #dee2e6;
    }

    .accordion-button {
        font-weight: 500;
        padding: 1.25rem;
    }

    .accordion-body {
        color: #6c757d;
        line-height: 1.6;
    }

    .contact-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        padding: 30px;
        margin-bottom: 30px;
    }

    .contact-form .form-control,
    .contact-form .form-control:focus {
        border-radius: 8px;
        padding: 12px 16px;
        border: 1px solid #dee2e6;
    }

    .contact-form .form-control:focus {
        border-color: #e91e63;
        box-shadow: 0 0 0 0.2rem rgba(233, 30, 99, 0.15);
    }

    .contact-form textarea {
        resize: vertical;
        min-height: 120px;
    }

    .btn-contact {
        background: linear-gradient(135deg, #e91e63 0%, #c2185b 100%);
        border: none;
        padding: 12px 30px;
        border-radius: 8px;
        color: white;
        font-weight: 600;
        width: 100%;
        transition: transform 0.2s;
    }

    .btn-contact:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(233, 30, 99, 0.3);
        color: white;
    }

    .contact-info-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        padding: 30px;
        text-align: center;
        height: 100%;
    }

    .contact-info-icon {
        width: 48px;
        height: 48px;
        margin: 0 auto 15px;
        background: linear-gradient(135deg, #e91e63 0%, #c2185b 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 24px;
    }

    .contact-info-title {
        font-weight: bold;
        color: #333;
        margin-bottom: 10px;
    }

    .contact-info-text {
        color: #6c757d;
        font-size: 0.9rem;
    }
</style>

<div class="help-header">
    <div class="container">
        <div class="help-icon">
            <i class="bi bi-question-circle"></i>
        </div>
        <h1 class="help-title">Centro de Ayuda</h1>
        <p class="help-subtitle">Encuentra respuestas a las preguntas más frecuentes</p>
    </div>
</div>

<main class="container">
    <!-- Pedidos y Envíos -->
    <div class="category-card">
        <h2 class="category-title">Pedidos y Envíos</h2>
        <div class="accordion" id="accordionPedidos">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#pedido1"
                        aria-expanded="true" aria-controls="pedido1">
                        ¿Cuánto tiempo tarda en llegar mi pedido?
                    </button>
                </h2>
                <div id="pedido1" class="accordion-collapse collapse show" data-bs-parent="#accordionPedidos">
                    <div class="accordion-body">
                        Los tiempos de envío varían según el método seleccionado: Estándar (5-7 días), Express (2-3
                        días), Nacional (3-5 días), Internacional (10-15 días).
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#pedido2" aria-expanded="false" aria-controls="pedido2">
                        ¿Cómo puedo rastrear mi pedido?
                    </button>
                </h2>
                <div id="pedido2" class="accordion-collapse collapse" data-bs-parent="#accordionPedidos">
                    <div class="accordion-body">
                        Una vez que tu pedido sea enviado, recibirás un correo con el número de rastreo. También puedes
                        verlo en la sección "Mis Pedidos" de tu cuenta.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#pedido3" aria-expanded="false" aria-controls="pedido3">
                        ¿Ofrecen envío gratis?
                    </button>
                </h2>
                <div id="pedido3" class="accordion-collapse collapse" data-bs-parent="#accordionPedidos">
                    <div class="accordion-body">
                        Sí, ofrecemos envío gratis en compras mayores a $500 con el método de envío estándar.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Devoluciones y Reembolsos -->
    <div class="category-card">
        <h2 class="category-title">Devoluciones y Reembolsos</h2>
        <div class="accordion" id="accordionDevoluciones">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#devolucion1" aria-expanded="false" aria-controls="devolucion1">
                        ¿Cuál es la política de devoluciones?
                    </button>
                </h2>
                <div id="devolucion1" class="accordion-collapse collapse" data-bs-parent="#accordionDevoluciones">
                    <div class="accordion-body">
                        Aceptamos devoluciones dentro de los 30 días posteriores a la entrega, siempre que el producto
                        no haya sido usado y conserve su empaque original.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#devolucion2" aria-expanded="false" aria-controls="devolucion2">
                        ¿Cómo solicito una devolución?
                    </button>
                </h2>
                <div id="devolucion2" class="accordion-collapse collapse" data-bs-parent="#accordionDevoluciones">
                    <div class="accordion-body">
                        Puedes solicitar una devolución desde la sección "Mis Pedidos". Una vez aprobada, recibirás
                        instrucciones para el envío del producto.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#devolucion3" aria-expanded="false" aria-controls="devolucion3">
                        ¿Cuánto tarda el reembolso?
                    </button>
                </h2>
                <div id="devolucion3" class="accordion-collapse collapse" data-bs-parent="#accordionDevoluciones">
                    <div class="accordion-body">
                        Una vez recibido y verificado el producto, el reembolso se procesa en 5-7 días hábiles y
                        aparecerá en tu método de pago original.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Productos -->
    <div class="category-card">
        <h2 class="category-title">Productos</h2>
        <div class="accordion" id="accordionProductos">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#producto1" aria-expanded="false" aria-controls="producto1">
                        ¿Los productos son originales?
                    </button>
                </h2>
                <div id="producto1" class="accordion-collapse collapse" data-bs-parent="#accordionProductos">
                    <div class="accordion-body">
                        Sí, todos nuestros productos son 100% originales y adquiridos directamente de las marcas o
                        distribuidores autorizados.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#producto2" aria-expanded="false" aria-controls="producto2">
                        ¿Cómo sé qué tono es el adecuado para mí?
                    </button>
                </h2>
                <div id="producto2" class="accordion-collapse collapse" data-bs-parent="#accordionProductos">
                    <div class="accordion-body">
                        En la descripción de cada producto encontrarás una guía de tonos. Si tienes dudas, nuestro
                        equipo de atención al cliente puede ayudarte.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#producto3" aria-expanded="false" aria-controls="producto3">
                        ¿Verifican las fechas de caducidad?
                    </button>
                </h2>
                <div id="producto3" class="accordion-collapse collapse" data-bs-parent="#accordionProductos">
                    <div class="accordion-body">
                        Sí, todos nuestros productos tienen al menos 12 meses antes de su fecha de caducidad al momento
                        de la venta.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Cuenta y Pagos -->
    <div class="category-card">
        <h2 class="category-title">Cuenta y Pagos</h2>
        <div class="accordion" id="accordionCuenta">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#cuenta1" aria-expanded="false" aria-controls="cuenta1">
                        ¿Qué métodos de pago aceptan?
                    </button>
                </h2>
                <div id="cuenta1" class="accordion-collapse collapse" data-bs-parent="#accordionCuenta">
                    <div class="accordion-body">
                        Aceptamos tarjetas de crédito (Mastercard), tarjetas de débito y pagos en efectivo a través de
                        OXXO.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#cuenta2" aria-expanded="false" aria-controls="cuenta2">
                        ¿Mis datos están seguros?
                    </button>
                </h2>
                <div id="cuenta2" class="accordion-collapse collapse" data-bs-parent="#accordionCuenta">
                    <div class="accordion-body">
                        Sí, utilizamos encriptación SSL y cumplimos con los más altos estándares de seguridad para
                        proteger tu información.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#cuenta3" aria-expanded="false" aria-controls="cuenta3">
                        ¿Puedo cambiar mi correo electrónico?
                    </button>
                </h2>
                <div id="cuenta3" class="accordion-collapse collapse" data-bs-parent="#accordionCuenta">
                    <div class="accordion-body">
                        Por seguridad, el correo electrónico no puede ser modificado. Si necesitas cambiarlo, contacta a
                        nuestro servicio al cliente.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Formulario de Contacto -->
    <div class="contact-card">
        <h2 class="category-title">Contacto</h2>
        <form id="contactForm" class="contact-form">
            <div class="row mb-3">
                <div class="col-md-6 mb-3 mb-md-0">
                    <input type="text" class="form-control" id="nombre" placeholder="Nombre" required>
                </div>
                <div class="col-md-6">
                    <input type="email" class="form-control" id="email" placeholder="Correo electrónico" required>
                </div>
            </div>
            <div class="mb-3">
                <input type="text" class="form-control" id="asunto" placeholder="Asunto" required>
            </div>
            <div class="mb-3">
                <textarea class="form-control" id="mensaje" placeholder="Mensaje" required></textarea>
            </div>
            <button type="submit" class="btn btn-contact">Enviar Mensaje</button>
        </form>
    </div>

    <!-- Información de Contacto -->
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="contact-info-card">
                <div class="contact-info-icon">
                    <i class="bi bi-envelope"></i>
                </div>
                <h3 class="contact-info-title">Email</h3>
                <p class="contact-info-text">soporte@cosmeticloud.com</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="contact-info-card">
                <div class="contact-info-icon">
                    <i class="bi bi-telephone"></i>
                </div>
                <h3 class="contact-info-title">Teléfono</h3>
                <p class="contact-info-text">52 914 102 7729</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="contact-info-card">
                <div class="contact-info-icon">
                    <i class="bi bi-geo-alt"></i>
                </div>
                <h3 class="contact-info-title">Dirección</h3>
                <p class="contact-info-text">Cunduacán Tabasco, México</p>
            </div>
        </div>
    </div>
</main>

<script>
    // Manejar envío del formulario de contacto
    document.getElementById('contactForm').addEventListener('submit', function (e) {
        e.preventDefault();

        // Obtener valores
        const nombre = document.getElementById('nombre').value;
        const email = document.getElementById('email').value;
        const asunto = document.getElementById('asunto').value;
        const mensaje = document.getElementById('mensaje').value;

        // Aquí podrías enviar los datos a un servidor con AJAX
        // Por ahora solo mostramos un mensaje de confirmación
        alert('Mensaje enviado correctamente. Te responderemos pronto.');

        // Limpiar formulario
        this.reset();
    });
</script>