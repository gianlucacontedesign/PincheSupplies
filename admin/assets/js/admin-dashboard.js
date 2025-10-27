/**
 * JAVASCRIPT PARA DASHBOARD - PANEL ADMIN NUEVO
 * Funcionalidades interactivas y gráficos
 */

// Variables globales
let salesChart = null;
let categoryChart = null;

/**
 * Inicializar dashboard
 */
function initializeDashboard() {
    console.log('🚀 Inicializando dashboard...');
    
    // Event listeners
    setupEventListeners();
    
    // Cargar datos iniciales
    loadDashboardData();
}

/**
 * Configurar event listeners
 */
function setupEventListeners() {
    // Click fuera del user menu para cerrarlo
    document.addEventListener('click', function(e) {
        const userMenu = document.getElementById('userMenuDropdown');
        const userMenuBtn = document.querySelector('.user-menu-btn');
        
        if (userMenu && !userMenuBtn.contains(e.target)) {
            userMenu.classList.remove('show');
        }
    });
    
    // Responsive sidebar
    window.addEventListener('resize', function() {
        if (window.innerWidth > 991) {
            document.getElementById('sidebar').classList.remove('show');
        }
    });
}

/**
 * Toggle sidebar (móvil)
 */
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    sidebar.classList.toggle('show');
}

/**
 * Toggle user menu
 */
function toggleUserMenu() {
    const dropdown = document.getElementById('userMenuDropdown');
    dropdown.classList.toggle('show');
}

/**
 * Actualizar fecha y hora
 */
function updateDateTime() {
    const now = new Date();
    const options = {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    };
    
    const dateTimeElement = document.getElementById('currentDateTime');
    if (dateTimeElement) {
        dateTimeElement.textContent = now.toLocaleDateString('es-ES', options);
    }
}

/**
 * Cargar datos del dashboard
 */
async function loadDashboardData() {
    try {
        console.log('📊 Cargando datos del dashboard...');
        
        // Aquí podrías hacer llamadas AJAX para datos en tiempo real
        // Por ahora usamos datos simulados
        
        // Simular carga
        await new Promise(resolve => setTimeout(resolve, 500));
        
        console.log('✅ Datos del dashboard cargados');
        
    } catch (error) {
        console.error('❌ Error cargando datos del dashboard:', error);
        showNotification('Error al cargar datos del dashboard', 'error');
    }
}

/**
 * Inicializar gráficos
 */
function initializeCharts() {
    initSalesChart();
    initCategoryChart();
}

/**
 * Gráfico de ventas mensuales
 */
function initSalesChart() {
    const ctx = document.getElementById('salesChart');
    if (!ctx) return;
    
    // Datos simulados - en producción vendrían de la API
    const salesData = {
        labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun'],
        datasets: [{
            label: 'Ventas',
            data: [12000, 19000, 15000, 25000, 22000, 30000],
            borderColor: '#8B5CF6',
            backgroundColor: 'rgba(139, 92, 246, 0.1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointBackgroundColor: '#8B5CF6',
            pointBorderColor: '#ffffff',
            pointBorderWidth: 2,
            pointRadius: 6,
            pointHoverRadius: 8
        }]
    };
    
    const config = {
        type: 'line',
        data: salesData,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: '#1a1a1a',
                    titleColor: '#ffffff',
                    bodyColor: '#ffffff',
                    borderColor: '#8B5CF6',
                    borderWidth: 1,
                    cornerRadius: 8,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return `Ventas: $${context.parsed.y.toLocaleString()}`;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: '#f0f0f0',
                        drawBorder: false
                    },
                    ticks: {
                        color: '#6B7280',
                        callback: function(value) {
                            return '$' + value.toLocaleString();
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: '#6B7280'
                    }
                }
            },
            interaction: {
                intersect: false,
                mode: 'index'
            }
        }
    };
    
    salesChart = new Chart(ctx, config);
}

/**
 * Gráfico de productos por categoría
 */
function initCategoryChart() {
    const ctx = document.getElementById('categoryChart');
    if (!ctx) return;
    
    // Datos simulados - en producción vendrían de la API
    const categoryData = {
        labels: ['Agujas', 'Tintas', 'Máquinas', 'Accesorios', 'Cuidado'],
        datasets: [{
            data: [35, 25, 20, 15, 5],
            backgroundColor: [
                '#8B5CF6',
                '#06B6D4',
                '#10B981',
                '#F59E0B',
                '#EF4444'
            ],
            borderWidth: 0,
            hoverBorderWidth: 2,
            hoverBorderColor: '#ffffff'
        }]
    };
    
    const config = {
        type: 'doughnut',
        data: categoryData,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: '#6B7280',
                        padding: 20,
                        usePointStyle: true,
                        pointStyle: 'circle'
                    }
                },
                tooltip: {
                    backgroundColor: '#1a1a1a',
                    titleColor: '#ffffff',
                    bodyColor: '#ffffff',
                    borderColor: '#8B5CF6',
                    borderWidth: 1,
                    cornerRadius: 8,
                    displayColors: true,
                    callbacks: {
                        label: function(context) {
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = Math.round((context.parsed / total) * 100);
                            return `${context.label}: ${percentage}%`;
                        }
                    }
                }
            },
            cutout: '60%'
        }
    };
    
    categoryChart = new Chart(ctx, config);
}

/**
 * Cargar sección específica
 */
async function loadSection(section) {
    console.log(`📄 Cargando sección: ${section}`);
    
    // Mostrar indicador de carga
    showLoadingState();
    
    try {
        // Aquí implementarías la carga dinámica de contenido
        // Por ahora simulamos la carga
        await new Promise(resolve => setTimeout(resolve, 800));
        
        // Actualizar navegación activa
        updateActiveNavigation(section);
        
        switch (section) {
            case 'productos':
                await loadProductsSection();
                break;
            case 'categorias':
                await loadCategoriesSection();
                break;
            case 'pedidos':
                await loadOrdersSection();
                break;
            case 'reportes':
                await loadReportsSection();
                break;
            case 'configuracion':
                await loadSettingsSection();
                break;
            case 'perfil':
                await loadProfileSection();
                break;
            default:
                console.warn(`Sección no reconocida: ${section}`);
        }
        
        hideLoadingState();
        
    } catch (error) {
        console.error(`❌ Error cargando sección ${section}:`, error);
        hideLoadingState();
        showNotification(`Error al cargar ${section}`, 'error');
    }
}

/**
 * Actualizar navegación activa
 */
function updateActiveNavigation(section) {
    // Remover clase active de todos los nav-items
    document.querySelectorAll('.nav-item').forEach(item => {
        item.classList.remove('active');
    });
    
    // Agregar clase active al item correspondiente
    const navLink = document.querySelector(`[onclick="loadSection('${section}')"]`);
    if (navLink && navLink.closest('.nav-item')) {
        navLink.closest('.nav-item').classList.add('active');
    }
    
    // Actualizar título de página
    const pageTitle = document.querySelector('.page-title');
    if (pageTitle) {
        pageTitle.textContent = capitalizeFirst(section);
    }
}

/**
 * Mostrar estado de carga
 */
function showLoadingState() {
    const contentArea = document.getElementById('contentArea');
    if (contentArea) {
        contentArea.style.opacity = '0.5';
        contentArea.style.pointerEvents = 'none';
    }
}

/**
 * Ocultar estado de carga
 */
function hideLoadingState() {
    const contentArea = document.getElementById('contentArea');
    if (contentArea) {
        contentArea.style.opacity = '1';
        contentArea.style.pointerEvents = 'auto';
    }
}

/**
 * Mostrar notificación
 */
function showNotification(message, type = 'info', duration = 5000) {
    // Crear elemento de notificación
    const notification = document.createElement('div');
    notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    notification.style.cssText = `
        top: 20px;
        right: 20px;
        z-index: 9999;
        min-width: 300px;
        max-width: 400px;
    `;
    
    const icon = getNotificationIcon(type);
    
    notification.innerHTML = `
        <i class="${icon} me-2"></i>
        ${message}
        <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
    `;
    
    document.body.appendChild(notification);
    
    // Auto-remove después del duration
    setTimeout(() => {
        if (notification.parentElement) {
            notification.remove();
        }
    }, duration);
}

/**
 * Obtener icono para notificación
 */
function getNotificationIcon(type) {
    switch (type) {
        case 'success': return 'fas fa-check-circle';
        case 'error': 
        case 'danger': return 'fas fa-exclamation-triangle';
        case 'warning': return 'fas fa-exclamation-circle';
        case 'info': 
        default: return 'fas fa-info-circle';
    }
}

/**
 * Capitalizar primera letra
 */
function capitalizeFirst(str) {
    return str.charAt(0).toUpperCase() + str.slice(1);
}

/**
 * Cargar sección de productos (placeholder)
 */
async function loadProductsSection() {
    console.log('📦 Cargando sección de productos...');
    showNotification('Función de productos en desarrollo', 'info');
}

/**
 * Cargar sección de categorías (placeholder)
 */
async function loadCategoriesSection() {
    console.log('🏷️ Cargando sección de categorías...');
    showNotification('Función de categorías en desarrollo', 'info');
}

/**
 * Cargar sección de pedidos (placeholder)
 */
async function loadOrdersSection() {
    console.log('🛒 Cargando sección de pedidos...');
    showNotification('Función de pedidos en desarrollo', 'info');
}

/**
 * Cargar sección de reportes (placeholder)
 */
async function loadReportsSection() {
    console.log('📊 Cargando sección de reportes...');
    showNotification('Función de reportes en desarrollo', 'info');
}

/**
 * Cargar sección de configuración (placeholder)
 */
async function loadSettingsSection() {
    console.log('⚙️ Cargando sección de configuración...');
    showNotification('Función de configuración en desarrollo', 'info');
}

/**
 * Cargar sección de perfil (placeholder)
 */
async function loadProfileSection() {
    console.log('👤 Cargando sección de perfil...');
    showNotification('Función de perfil en desarrollo', 'info');
}

/**
 * Actualizar gráficos con nuevos datos
 */
function updateCharts(salesData, categoryData) {
    if (salesChart && salesData) {
        salesChart.data.datasets[0].data = salesData;
        salesChart.update('active');
    }
    
    if (categoryChart && categoryData) {
        categoryChart.data.datasets[0].data = categoryData.values;
        categoryChart.data.labels = categoryData.labels;
        categoryChart.update('active');
    }
}

/**
 * Refrescar dashboard
 */
async function refreshDashboard() {
    console.log('🔄 Refrescando dashboard...');
    showLoadingState();
    
    try {
        await loadDashboardData();
        showNotification('Dashboard actualizado', 'success');
    } catch (error) {
        console.error('❌ Error al refrescar dashboard:', error);
        showNotification('Error al refrescar dashboard', 'error');
    } finally {
        hideLoadingState();
    }
}

/**
 * Formato de números para mostrar
 */
function formatNumber(num) {
    if (num >= 1000000) {
        return (num / 1000000).toFixed(1) + 'M';
    }
    if (num >= 1000) {
        return (num / 1000).toFixed(1) + 'K';
    }
    return num.toString();
}

/**
 * Formato de moneda
 */
function formatCurrency(amount) {
    return new Intl.NumberFormat('es-AR', {
        style: 'currency',
        currency: 'ARS',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(amount);
}

/**
 * Debounce para optimizar eventos
 */
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

/**
 * Throttle para optimizar eventos
 */
function throttle(func, limit) {
    let inThrottle;
    return function() {
        const args = arguments;
        const context = this;
        if (!inThrottle) {
            func.apply(context, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    };
}

// Export functions para uso global
window.adminDashboard = {
    initializeDashboard,
    toggleSidebar,
    toggleUserMenu,
    loadSection,
    refreshDashboard,
    showNotification,
    updateCharts,
    formatNumber,
    formatCurrency
};

console.log('📋 Admin Dashboard JS cargado correctamente');