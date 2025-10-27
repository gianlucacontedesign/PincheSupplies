    </div> <!-- End main-content -->
</div> <!-- End container -->

<!-- Footer -->
<footer class="bg-dark text-white text-center py-3 mt-5">
    <div class="container">
        <p class="mb-0">
            &copy; <?php echo date('Y'); ?> <strong>Pinche Supplies</strong> - Panel de Administración | 
            <i class="fas fa-heart text-danger"></i> Hecho con dedicación
        </p>
        <small class="text-muted">
            Versión 2.0 | <?php echo date('d/m/Y H:i'); ?>
        </small>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Common Admin Scripts -->
<script>
// Dropdown functionality (consistent with main site)
document.addEventListener('DOMContentLoaded', function() {
    // Handle dropdown clicks
    document.querySelectorAll('.user-dropdown .dropdown-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const dropdown = this.closest('.user-dropdown');
            dropdown.classList.toggle('active');
        });
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.user-dropdown')) {
            document.querySelectorAll('.user-dropdown').forEach(dropdown => {
                dropdown.classList.remove('active');
            });
        }
    });

    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            if (!alert.classList.contains('alert-permanent')) {
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 300);
            }
        });
    }, 5000);
});

// Confirm delete actions
function confirmDelete(message = '¿Estás seguro de que deseas eliminar este elemento?') {
    return confirm(message);
}

// Show loading state
function showLoading(element) {
    if (element) {
        element.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Procesando...';
        element.disabled = true;
    }
}

// Hide loading state
function hideLoading(element, originalText) {
    if (element) {
        element.innerHTML = originalText;
        element.disabled = false;
    }
}
</script>

<?php if (isset($additional_js)): ?>
    <?php echo $additional_js; ?>
<?php endif; ?>

</body>
</html>