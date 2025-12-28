<?php
// views/layout/footer.php
?>
        </main> <footer class="bg-dark text-white py-3 px-4 mt-auto">
            <div class="container-fluid text-center">
                <p class="mb-1 small">&copy; <?= date('Y') ?> Fiscalía General del Estado de Guerrero. Todos los derechos reservados.</p>
                <p class="text-white-50 small mb-0" style="font-size: 0.75rem;">Sistema de Gestión de Peritajes v2.0</p>
            </div>
        </footer>
        
    </div> <div id="overlay" class="position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-50 z-30 d-lg-none d-none"></div>

    <div class="modal fade" id="logoutModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-body p-4 text-center">
                    <div class="mb-3">
                        <div class="bg-danger bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <i class="fas fa-sign-out-alt text-danger" style="font-size: 2.5rem;"></i>
                        </div>
                    </div>
                    <h4 class="fw-bold text-dark mb-2">¿Cerrar Sesión?</h4>
                    <p class="text-muted mb-4">¿Estás seguro de que deseas salir del sistema?</p>
                    
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-light px-4 py-2 fw-medium" data-bs-dismiss="modal">Cancelar</button>
                        <a href="index.php?controller=login&action=logout" class="btn btn-danger px-4 py-2 fw-medium" id="confirmLogoutBtn">
                            Sí, Salir
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // 1. Lógica del Menú Móvil
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');

        function toggleMenu() {
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
            document.body.style.overflow = sidebar.classList.contains('show') ? 'hidden' : '';
        }

        if (menuToggle) {
            menuToggle.addEventListener('click', function(e) {
                e.stopPropagation();
                toggleMenu();
            });
        }

        if (overlay) {
            overlay.addEventListener('click', toggleMenu);
        }
        
        // 2. Inicializar Tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // 3. Lógica del Modal de Cerrar Sesión
        const logoutLinks = document.querySelectorAll('a[href*="action=logout"]');
        const logoutModal = new bootstrap.Modal(document.getElementById('logoutModal'));

        logoutLinks.forEach(link => {
            if (link.id === 'confirmLogoutBtn') return;

            link.addEventListener('click', function(e) {
                e.preventDefault(); 
                logoutModal.show(); 
            });
        });
    });
    </script>
    
    <style>
        #logoutModal .modal-content {
            border-radius: 16px;
            transform: scale(0.9);
            opacity: 0;
            transition: all 0.3s ease-out;
        }
        #logoutModal.show .modal-content {
            transform: scale(1);
            opacity: 1;
        }
    </style>
</body>
</html>