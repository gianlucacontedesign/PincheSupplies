/**
 * DROPDOWN FIX JAVASCRIPT - Pinche Supplies
 * Corrige problemas de interactividad del menú desplegable
 */

document.addEventListener('DOMContentLoaded', function() {
    console.log('🔧 Dropdown Fix cargado');
    
    // Inicializar dropdown fix
    initDropdownFix();
    
    // Inicializar user dropdown
    initUserDropdown();
    
    // Inicializar mobile menu si existe
    initMobileMenuFix();
});

function initDropdownFix() {
    const dropdownItems = document.querySelectorAll('.nav-menu .has-dropdown');
    
    if (dropdownItems.length === 0) {
        console.warn('⚠️ No se encontraron dropdowns en .nav-menu');
        return;
    }
    
    console.log(`✅ Encontrados ${dropdownItems.length} dropdowns`);
    
    dropdownItems.forEach(item => {
        const dropdown = item.querySelector('.dropdown-menu');
        
        if (!dropdown) {
            console.warn('⚠️ Dropdown sin .dropdown-menu encontrado');
            return;
        }
        
        // Eventos de mouse para mostrar/ocultar
        item.addEventListener('mouseenter', function() {
            console.log('🖱️ Mouse enter en dropdown');
            dropdown.style.opacity = '1';
            dropdown.style.visibility = 'visible';
            dropdown.style.transform = 'translateX(-50%) translateY(0)';
        });
        
        item.addEventListener('mouseleave', function() {
            console.log('🖱️ Mouse leave en dropdown');
            dropdown.style.opacity = '0';
            dropdown.style.visibility = 'hidden';
            dropdown.style.transform = 'translateX(-50%) translateY(-10px)';
        });
        
        // Eventos táctiles para móviles
        item.addEventListener('touchstart', function(e) {
            console.log('📱 Touch en dropdown');
            const isVisible = dropdown.style.opacity === '1';
            
            if (isVisible) {
                dropdown.style.opacity = '0';
                dropdown.style.visibility = 'hidden';
            } else {
                // Cerrar otros dropdowns primero
                closeAllDropdowns();
                dropdown.style.opacity = '1';
                dropdown.style.visibility = 'visible';
            }
        });
    });
    
    // Cerrar dropdowns al hacer click fuera
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.has-dropdown')) {
            closeAllDropdowns();
        }
    });
}

function initUserDropdown() {
    const userDropdowns = document.querySelectorAll('.user-dropdown');
    
    userDropdowns.forEach(dropdown => {
        const button = dropdown.querySelector('.dropdown-btn');
        const content = dropdown.querySelector('.dropdown-content');
        
        if (!button || !content) return;
        
        button.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const isActive = dropdown.classList.contains('active');
            
            // Cerrar otros user dropdowns
            document.querySelectorAll('.user-dropdown.active').forEach(d => {
                d.classList.remove('active');
            });
            
            if (!isActive) {
                dropdown.classList.add('active');
            }
        });
    });
    
    // Cerrar user dropdown al hacer click fuera
    document.addEventListener('click', function() {
        document.querySelectorAll('.user-dropdown.active').forEach(d => {
            d.classList.remove('active');
        });
    });
}

function initMobileMenuFix() {
    // Crear botón de menú móvil si no existe
    const nav = document.querySelector('.main-navigation');
    const navMenu = document.querySelector('.nav-menu');
    
    if (!nav || !navMenu) return;
    
    let mobileToggle = document.querySelector('.mobile-menu-toggle');
    
    if (!mobileToggle) {
        mobileToggle = document.createElement('button');
        mobileToggle.className = 'mobile-menu-toggle d-md-none btn btn-outline-secondary';
        mobileToggle.innerHTML = '<i class="fas fa-bars"></i>';
        nav.insertBefore(mobileToggle, navMenu);
    }
    
    mobileToggle.addEventListener('click', function() {
        navMenu.classList.toggle('mobile-active');
        this.classList.toggle('active');
        
        const icon = this.querySelector('i');
        if (navMenu.classList.contains('mobile-active')) {
            icon.className = 'fas fa-times';
        } else {
            icon.className = 'fas fa-bars';
        }
    });
}

function closeAllDropdowns() {
    const dropdowns = document.querySelectorAll('.nav-menu .dropdown-menu');
    dropdowns.forEach(dropdown => {
        dropdown.style.opacity = '0';
        dropdown.style.visibility = 'hidden';
        dropdown.style.transform = 'translateX(-50%) translateY(-10px)';
    });
}

// Función de utilidad para debuggear
function debugDropdowns() {
    console.log('🔍 Debug de dropdowns:');
    console.log('Nav menu:', document.querySelector('.nav-menu'));
    console.log('Has dropdown items:', document.querySelectorAll('.has-dropdown').length);
    console.log('Dropdown menus:', document.querySelectorAll('.dropdown-menu').length);
    console.log('User dropdowns:', document.querySelectorAll('.user-dropdown').length);
}

// Exponer función debug globalmente
window.debugDropdowns = debugDropdowns;

// Auto-debug en desarrollo
if (window.location.hostname === 'localhost' || window.location.hostname.includes('127.0.0.1')) {
    setTimeout(debugDropdowns, 1000);
}
