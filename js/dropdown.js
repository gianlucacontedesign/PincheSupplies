/**
 * Header Dropdowns - Pinche Supplies
 * Manejo de dropdowns personalizados del header
 */

document.addEventListener('DOMContentLoaded', function() {
    initializeDropdowns();
});

function initializeDropdowns() {
    const dropdowns = document.querySelectorAll('.user-dropdown');
    
    dropdowns.forEach(dropdown => {
        const btn = dropdown.querySelector('.dropdown-btn');
        const content = dropdown.querySelector('.dropdown-content');
        
        if (btn && content) {
            // Click para mostrar/ocultar
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                // Cerrar otros dropdowns
                closeOtherDropdowns(dropdown);
                
                // Toggle del dropdown actual
                toggleDropdown(dropdown, content);
            });
            
            // Hover para mostrar en desktop
            if (window.innerWidth > 768) {
                dropdown.addEventListener('mouseenter', function() {
                    showDropdown(dropdown, content);
                });
                
                dropdown.addEventListener('mouseleave', function() {
                    hideDropdown(dropdown, content);
                });
            }
        }
    });
    
    // Cerrar dropdowns al hacer click fuera
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.user-dropdown')) {
            closeAllDropdowns();
        }
    });
    
    // Cerrar dropdowns al presionar ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeAllDropdowns();
        }
    });
    
    // Prevent dropdown from closing when clicking inside
    document.querySelectorAll('.dropdown-content').forEach(content => {
        content.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    });
}

function showDropdown(dropdown, content) {
    content.style.display = 'block';
    dropdown.classList.add('active');
}

function hideDropdown(dropdown, content) {
    content.style.display = 'none';
    dropdown.classList.remove('active');
}

function toggleDropdown(dropdown, content) {
    const isVisible = content.style.display === 'block' || dropdown.classList.contains('active');
    if (isVisible) {
        hideDropdown(dropdown, content);
    } else {
        showDropdown(dropdown, content);
    }
}

function closeOtherDropdowns(currentDropdown) {
    const allDropdowns = document.querySelectorAll('.user-dropdown');
    allDropdowns.forEach(dropdown => {
        if (dropdown !== currentDropdown) {
            const content = dropdown.querySelector('.dropdown-content');
            if (content) {
                hideDropdown(dropdown, content);
            }
        }
    });
}

function closeAllDropdowns() {
    const dropdowns = document.querySelectorAll('.user-dropdown');
    dropdowns.forEach(dropdown => {
        const content = dropdown.querySelector('.dropdown-content');
        if (content) {
            hideDropdown(dropdown, content);
        }
    });
}

// Exportar funciones para uso en otras partes del código si es necesario
window.PincheDropdowns = {
    show: showDropdown,
    hide: hideDropdown,
    toggle: toggleDropdown,
    closeAll: closeAllDropdowns
};