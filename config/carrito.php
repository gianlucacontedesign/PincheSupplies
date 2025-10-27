<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Inicializar base de datos
$database = new Database();
$db = $database->getConnection();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras - Pinche Supplies</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="css/main-rosamonkey.css" rel="stylesheet">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container my-5">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="fas fa-shopping-cart"></i> Tu Carrito de Compras</h4>
                    </div>
                    <div class="card-body" id="cart-items">
                        <div class="text-center py-5">
                            <div class="spinner-border text-danger" role="status">
                                <span class="visually-hidden">Cargando carrito...</span>
                            </div>
                            <p class="mt-2">Cargando tu carrito...</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <!-- Resumen del pedido -->
                <div class="card sticky-top" style="top: 20px;">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-calculator"></i> Resumen del Pedido</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span id="subtotal">$0.00</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Envío:</span>
                            <span id="shipping">$15.00</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>IVA (19%):</span>
                            <span id="tax">$0.00</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fw-bold h5">
                            <span>Total:</span>
                            <span id="total" class="text-danger">$0.00</span>
                        </div>
                        
                        <button class="btn btn-pinche w-100 mt-3" id="checkout-btn" disabled>
                            <i class="fas fa-credit-card"></i> Proceder al Pago
                        </button>
                        
                        <div class="mt-3 text-center">
                            <small class="text-muted">
                                <i class="fas fa-shield-alt"></i> Pago seguro y protegido
                            </small>
                        </div>
                    </div>
                </div>

                <!-- Métodos de pago -->
                <div class="card mt-3">
                    <div class="card-header">
                        <h6 class="mb-0"><i class="fas fa-payment"></i> Métodos de Pago</h6>
                    </div>
                    <div class="card-body">
                        <div class="payment-methods">
                            <i class="fab fa-cc-visa fa-2x text-muted me-2"></i>
                            <i class="fab fa-cc-mastercard fa-2x text-muted me-2"></i>
                            <span class="text-muted me-3">Próximamente</span>
                            <i class="fab fa-cc-mercadopago fa-2x text-primary me-2"></i>
                            <i class="fas fa-credit-card fa-2x text-success"></i>
                        </div>
                        <small class="text-muted d-block mt-2">
                            💳 MercadoPago y tarjetas de débito disponibles<br>
                            <span class="text-warning">⚠️ Tarjetas de crédito próximamente</span>
                        </small>
                    </div>
                </div>

                <!-- MercadoPago Checkout -->
                <div class="card mt-3">
                    <div class="card-body text-center">
                        <h6><i class="fab fa-cc-mercadopago text-primary"></i> Pagar con MercadoPago</h6>
                        <button class="btn btn-primary btn-sm" onclick="processCheckout()">
                            <i class="fas fa-credit-card"></i> Pagar con MercadoPago
                        </button>
                        <small class="text-muted d-block mt-1">
                            Tarjetas de débito y transferencias
                        </small>
                    </div>
                </div>

                <!-- WhatsApp Checkout -->
                <div class="card mt-3">
                    <div class="card-body text-center">
                        <h6><i class="fab fa-whatsapp text-success"></i> ¿Prefieres WhatsApp?</h6>
                        <button class="btn btn-success btn-sm" id="whatsapp-checkout">
                            <i class="fab fa-whatsapp"></i> Finalizar por WhatsApp
                        </button>
                        <small class="text-muted d-block mt-1">
                            Enviaremos tu pedido por mensaje
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/dropdown.js"></script>
    <script src="js/cart.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        loadCart();
        
        // Event listeners
        document.getElementById('checkout-btn').addEventListener('click', processCheckout);
        document.getElementById('whatsapp-checkout').addEventListener('click', sendWhatsAppOrder);
    });

    function loadCart() {
        fetch('api/cart.php')
            .then(response => response.json())
            .then(data => {
                displayCartItems(data.items);
                updateOrderSummary(data.summary);
            })
            .catch(error => {
                console.error('Error loading cart:', error);
                document.getElementById('cart-items').innerHTML = `
                    <div class="alert alert-warning text-center">
                        <i class="fas fa-exclamation-triangle"></i>
                        Error cargando el carrito. Recarga la página.
                    </div>
                `;
            });
    }

    function displayCartItems(items) {
        const container = document.getElementById('cart-items');
        
        if (items.length === 0) {
            container.innerHTML = `
                <div class="text-center py-5">
                    <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                    <h4>Tu carrito está vacío</h4>
                    <p class="text-muted">Agrega algunos productos para comenzar</p>
                    <a href="productos.php" class="btn btn-pinche">
                        <i class="fas fa-arrow-left"></i> Seguir Comprando
                    </a>
                </div>
            `;
            return;
        }

        container.innerHTML = items.map(item => `
            <div class="cart-item border-bottom py-3" data-product-id="${item.producto_id}">
                <div class="row align-items-center">
                    <div class="col-md-2">
                        <img src="${item.image_url || 'images/default-product.jpg'}" 
                             class="img-fluid rounded" alt="${item.name}" 
                             style="height: 80px; object-fit: cover;">
                    </div>
                    <div class="col-md-4">
                        <h6 class="mb-1">${item.name}</h6>
                        <small class="text-muted">${item.description}</small>
                    </div>
                    <div class="col-md-2 text-center">
                        <span class="fw-bold text-danger">$${parseFloat(item.price).toFixed(2)}</span>
                    </div>
                    <div class="col-md-3">
                        <div class="input-group input-group-sm">
                            <button class="btn btn-outline-secondary" type="button" 
                                    onclick="updateQuantity(${item.producto_id}, ${item.cantidad - 1})">
                                <i class="fas fa-minus"></i>
                            </button>
                            <input type="number" class="form-control text-center" 
                                   value="${item.cantidad}" min="1" max="${item.stock || 999}"
                                   onchange="updateQuantity(${item.producto_id}, parseInt(this.value))">
                            <button class="btn btn-outline-secondary" type="button" 
                                    onclick="updateQuantity(${item.producto_id}, ${parseInt(item.cantidad) + 1})">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        <small class="text-muted">Stock: ${item.stock || 'N/A'}</small>
                    </div>
                    <div class="col-md-1 text-center">
                        <button class="btn btn-sm btn-outline-danger" 
                                onclick="removeFromCart(${item.producto_id})" title="Eliminar">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `).join('');
    }

    function updateOrderSummary(summary) {
        document.getElementById('subtotal').textContent = `$${summary.subtotal.toFixed(2)}`;
        document.getElementById('tax').textContent = `$${summary.tax.toFixed(2)}`;
        document.getElementById('total').textContent = `$${summary.total.toFixed(2)}`;
        
        // Habilitar botón de checkout si hay items
        const checkoutBtn = document.getElementById('checkout-btn');
        checkoutBtn.disabled = summary.items_count === 0;
    }

    function updateQuantity(productId, newQuantity) {
        // Convertir a número entero y validar
        newQuantity = parseInt(newQuantity);
        
        if (isNaN(newQuantity) || newQuantity < 1) {
            removeFromCart(productId);
            return;
        }
        
        fetch('api/cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                action: 'update',
                product_id: productId,
                quantity: newQuantity
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                loadCart();
                updateCartCounter();
            } else {
                alert('Error actualizando cantidad: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error actualizando el carrito');
        });
    }

    function processCheckout() {
        // Verificar que hay items en el carrito
        fetch('api/cart.php')
            .then(response => response.json())
            .then(data => {
                if (data.items.length === 0) {
                    alert('Tu carrito está vacío');
                    return;
                }
                
                // Redirigir al checkout
                window.location.href = 'checkout.php';
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al verificar el carrito');
            });
    }

    function sendWhatsAppOrder() {
        fetch('api/cart.php')
            .then(response => response.json())
            .then(data => {
                if (data.items.length === 0) {
                    alert('Tu carrito está vacío');
                    return;
                }
                
                let message = "🛠️ *Pedido - Pinche Supplies*\n\n";
                message += "📦 *Productos:*\n";
                
                data.items.forEach(item => {
                    message += `• ${item.name} - Cantidad: ${item.cantidad} - $${(item.price * item.cantidad).toFixed(2)}\n`;
                });
                
                message += `\n💰 *Total: $${data.summary.total.toFixed(2)}*\n\n`;
                message += "¡Gracias por tu pedido! 🙏";
                
                const whatsappUrl = `https://wa.me/1234567890?text=${encodeURIComponent(message)}`;
                window.open(whatsappUrl, '_blank');
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error generando el pedido para WhatsApp');
            });
    }
    </script>
</body>
</html>