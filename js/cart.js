// Carrito de compras - JavaScript para Pinche Supplies
class TattooCart {
    constructor() {
        this.updateCartCounter();
        this.initEventListeners();
    }

    initEventListeners() {
        // Actualizar contador al cargar la página
        document.addEventListener('DOMContentLoaded', () => {
            this.updateCartCounter();
        });
    }

    addItem(productId, quantity = 1) {
        return fetch('api/cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                action: 'add',
                product_id: productId,
                quantity: quantity
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                this.updateCartCounter();
                this.showNotification('Producto agregado al carrito 🎨', 'success');
                return true;
            } else {
                throw new Error(data.error || 'Error agregando producto');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            this.showNotification(error.message, 'error');
            return false;
        });
    }

    removeItem(productId) {
        return fetch('api/cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                action: 'remove',
                product_id: productId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                this.updateCartCounter();
                this.showNotification('Producto eliminado del carrito', 'info');
                // Recargar la página del carrito si estamos en ella
                if (window.location.pathname.includes('carrito.php')) {
                    window.location.reload();
                }
                return true;
            } else {
                throw new Error(data.error);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            this.showNotification(error.message, 'error');
            return false;
        });
    }

    updateQuantity(productId, newQuantity) {
        return fetch('api/cart.php', {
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
                this.updateCartCounter();
                // Recargar la página del carrito para ver los cambios
                if (window.location.pathname.includes('carrito.php')) {
                    window.location.reload();
                }
                return true;
            } else {
                throw new Error(data.error);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            this.showNotification(error.message, 'error');
            return false;
        });
    }

    clear() {
        return fetch('api/cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                action: 'clear'
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                this.updateCartCounter();
                this.showNotification('Carrito vaciado', 'info');
                // Recargar la página del carrito
                if (window.location.pathname.includes('carrito.php')) {
                    window.location.reload();
                }
                return true;
            } else {
                throw new Error(data.error);
            }
        });
    }

    updateCartCounter() {
        fetch('api/cart.php')
            .then(response => response.json())
            .then(data => {
                const counter = document.getElementById('cart-count');
                if (counter) {
                    const totalItems = data.summary.items_count || 0;
                    counter.textContent = totalItems;
                    counter.style.display = totalItems > 0 ? 'inline' : 'none';
                }
            })
            .catch(error => {
                console.error('Error updating cart counter:', error);
            });
    }

    showNotification(message, type = 'info') {
        // Crear notificación toast
        const toastContainer = this.getOrCreateToastContainer();
        
        const toast = document.createElement('div');
        toast.className = `toast align-items-center text-white bg-${this.getBootstrapColor(type)} border-0`;
        toast.setAttribute('role', 'alert');
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas ${this.getIcon(type)}"></i> ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        `;
        
        toastContainer.appendChild(toast);
        
        // Mostrar toast
        const bsToast = new bootstrap.Toast(toast, {
            autohide: true,
            delay: 3000
        });
        bsToast.show();
        
        // Limpiar después de ocultar
        toast.addEventListener('hidden.bs.toast', () => {
            toast.remove();
        });
    }

    getOrCreateToastContainer() {
        let container = document.getElementById('toast-container');
        if (!container) {
            container = document.createElement('div');
            container.id = 'toast-container';
            container.className = 'toast-container position-fixed top-0 end-0 p-3';
            container.style.zIndex = '1055';
            document.body.appendChild(container);
        }
        return container;
    }

    getBootstrapColor(type) {
        const colors = {
            success: 'success',
            error: 'danger',
            warning: 'warning',
            info: 'info'
        };
        return colors[type] || 'info';
    }

    getIcon(type) {
        const icons = {
            success: 'fa-check-circle',
            error: 'fa-exclamation-circle',
            warning: 'fa-exclamation-triangle',
            info: 'fa-info-circle'
        };
        return icons[type] || 'fa-info-circle';
    }
}

// Instancia global del carrito
const tattooCart = new TattooCart();

// Funciones globales para usar en HTML
function addToCart(productId, quantity = 1) {
    tattooCart.addItem(productId, quantity);
}

function removeFromCart(productId) {
    tattooCart.removeItem(productId);
}

function updateQuantity(productId, quantity) {
    tattooCart.updateQuantity(productId, quantity);
}

function clearCart() {
    if (confirm('¿Estás seguro de que quieres vaciar el carrito?')) {
        tattooCart.clear();
    }
}

function updateCartCounter() {
    tattooCart.updateCartCounter();
}

// FUNCIONES DE CHECKOUT
function processCheckout() {
    // Validar que hay items en el carrito
    fetch('api/cart.php')
        .then(response => response.json())
        .then(data => {
            if (data.summary.items_count === 0) {
                tattooCart.showNotification('Tu carrito está vacío', 'warning');
                return;
            }
            
            // Redirigir al checkout
            window.location.href = 'checkout.php';
        })
        .catch(error => {
            console.error('Error:', error);
            tattooCart.showNotification('Error al procesar checkout', 'error');
        });
}

function sendWhatsAppOrder() {
    // Obtener datos del carrito
    fetch('api/cart.php')
        .then(response => response.json())
        .then(data => {
            if (data.summary.items_count === 0) {
                tattooCart.showNotification('Tu carrito está vacío', 'warning');
                return;
            }
            
            // Crear mensaje para WhatsApp
            let message = `¡Hola! Quiero hacer un pedido:\n\n`;
            
            data.items.forEach(item => {
                message += `• ${item.name} - Cantidad: ${item.cantidad} - $${parseFloat(item.price).toFixed(2)}\n`;
            });
            
            message += `\nSubtotal: $${data.summary.subtotal.toFixed(2)}`;
            message += `\nEnvío: $${data.summary.shipping.toFixed(2)}`;
            message += `\nTotal: $${data.summary.total.toFixed(2)}`;
            message += `\n\n¿Pueden confirmar disponibilidad y forma de pago?`;
            
            // Número de WhatsApp (cambiar por el real)
            const phoneNumber = '5491160007903';
            const whatsappUrl = `https://wa.me/${phoneNumber}?text=${encodeURIComponent(message)}`;
            
            window.open(whatsappUrl, '_blank');
        })
        .catch(error => {
            console.error('Error:', error);
            tattooCart.showNotification('Error al generar pedido de WhatsApp', 'error');
        });
}

// Función para procesar el formulario de checkout
function submitCheckoutForm() {
    const form = document.getElementById('checkout-form');
    if (!form) return;
    
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());
    
    // Validar campos requeridos
    const requiredFields = ['nombre', 'apellido', 'email', 'telefono', 'direccion', 'ciudad', 'provincia'];
    for (let field of requiredFields) {
        if (!data[field] || data[field].trim() === '') {
            tattooCart.showNotification(`El campo ${field} es requerido`, 'error');
            return;
        }
    }
    
    // Añadir método de pago
    data.metodo_pago = 'mercadopago';
    
    // Mostrar loading
    const submitBtn = document.getElementById('submit-checkout');
    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Procesando...';
    }
    
    // Enviar datos al backend
    fetch('api/checkout.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            // Redirigir a página de éxito
            window.location.href = `pago-exitoso.php?pedido=${result.codigo_pedido}`;
        } else {
            throw new Error(result.error || 'Error procesando el pedido');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        tattooCart.showNotification(error.message, 'error');
        
        // Restaurar botón
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-credit-card"></i> Completar Pedido';
        }
    });
}

// Inicialización cuando se carga la página
document.addEventListener('DOMContentLoaded', function() {
    tattooCart.updateCartCounter();
});