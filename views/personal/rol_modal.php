<?php
// views/personal/rol_modal.php
?>
<div class="modal fade" id="createRolModal" tabindex="-1" aria-labelledby="createRolModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
            
            <div class="modal-header bg-primary text-white" style="background: linear-gradient(135deg, var(--fiscalia-blue) 0%, var(--fiscalia-light-blue) 100%);">
                <h5 class="modal-title fw-bold" id="createRolModalLabel">
                    <i class="bi bi-shield-plus me-2"></i>Crear Nuevo Rol
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="index.php?controller=personal" method="POST">
                <input type="hidden" name="action" value="create_rol">
                
                <div class="modal-body p-4">
                    
                    <div class="alert alert-light border border-light-subtle d-flex align-items-start mb-4 rounded-3 shadow-sm" role="alert">
                        <i class="bi bi-info-circle-fill text-info fs-5 me-3 mt-1"></i>
                        <div class="small text-muted">
                            Defina un nuevo rol para clasificar al personal. Los roles determinan los permisos y módulos visibles en el sistema.
                        </div>
                    </div>

                    <div class="mb-2">
                        <label for="rolNombre" class="form-label fw-bold text-secondary small text-uppercase">Nombre del Rol <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-person-badge"></i></span>
                            <input type="text" class="form-control bg-light border-start-0 ps-2" id="rolNombre" name="nombre" placeholder="Ej. Supervisor, Analista..." required maxlength="100" autocomplete="off">
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-light border-top-0 px-4 py-3">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary-custom px-4 shadow-sm">
                        <i class="bi bi-save2-fill me-2"></i>Guardar Rol
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>