<?php
// views/autoridad/tipo_autoridad_modal.php
// DISEÑO PREMIUM - Gestión de Catálogo (Tipos de Autoridad)

$tipos_autoridad = $tipos_autoridad ?? [];
?>

<div class="modal fade" id="tipoAutoridadModal" tabindex="-1" aria-labelledby="tipoAutoridadModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
            
            <div class="modal-header bg-primary text-white" style="background: linear-gradient(135deg, var(--fiscalia-blue) 0%, var(--fiscalia-light-blue) 100%);">
                <h5 class="modal-title fw-bold" id="tipoAutoridadModalLabel">
                    <i class="bi bi-list-check me-2"></i>Tipos de Autoridad
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4">
                
                <div class="alert alert-light border border-light-subtle d-flex align-items-center mb-4 rounded-3 shadow-sm p-3" role="alert">
                    <i class="bi bi-info-circle-fill text-info fs-4 me-3"></i>
                    <div class="small text-muted lh-sm">
                        Gestione las categorías de autoridades (ej. Interna, Externa). Esto afecta qué campos se solicitan en el registro.
                    </div>
                </div>

                <div class="card border-0 shadow-sm bg-light mb-4">
                    <div class="card-body p-3">
                        <label class="form-label fw-bold text-secondary small text-uppercase mb-2">Nuevo Tipo</label>
                        <form id="formCreateTipoAutoridad" action="index.php?controller=autoridad" method="POST" class="d-flex gap-2">
                            <input type="hidden" name="action" value="create_tipo_autoridad">
                            
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0"><i class="bi bi-tag"></i></span>
                                <input type="text" class="form-control border-start-0 ps-2" name="nombre_tipo" placeholder="Ej: Federal" required maxlength="50" autocomplete="off">
                            </div>
                            
                            <button class="btn btn-primary-custom shadow-sm px-3" type="submit">
                                <i class="bi bi-plus-lg"></i>
                            </button>
                        </form>
                    </div>
                </div>

                <h6 class="fw-bold text-primary mb-3 border-bottom pb-2">
                    <i class="bi bi-database me-2"></i>Catálogo Actual
                </h6>
                
                <div class="table-responsive border rounded-3" style="max-height: 250px; overflow-y: auto;">
                    <table class="table table-hover mb-0 align-middle small">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th class="ps-3 text-muted">ID</th>
                                <th class="w-100 text-muted">Descripción</th>
                                <th class="text-center text-muted">Estatus</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($tipos_autoridad)): ?>
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">
                                        <i class="bi bi-inbox fs-4 d-block mb-1 opacity-50"></i>
                                        Sin registros.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($tipos_autoridad as $ta): ?>
                                    <tr>
                                        <td class="ps-3 fw-bold text-secondary">#<?= htmlspecialchars($ta->id_tipo_autoridad) ?></td>
                                        <td class="fw-medium text-dark"><?= htmlspecialchars($ta->nombre_tipo_autoridad) ?></td>
                                        <td class="text-center">
                                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill border border-success border-opacity-25">Activo</span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>

            <div class="modal-footer bg-light border-top-0 px-4 py-3">
                <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<script>
// Script para manejar el envío vía AJAX y evitar que la página muestre el JSON crudo
document.addEventListener('DOMContentLoaded', function() {
    const formTipo = document.getElementById('formCreateTipoAutoridad');
    
    if (formTipo) {
        formTipo.addEventListener('submit', async function(e) {
            e.preventDefault();
            const btn = formTipo.querySelector('button[type="submit"]');
            const originalHTML = btn.innerHTML;
            
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

            try {
                const formData = new FormData(formTipo);
                const response = await fetch(formTipo.action, {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();

                if (result.success) {
                    // Cerrar modal y recargar para ver el nuevo tipo
                    const modalEl = document.getElementById('tipoAutoridadModal');
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    modal.hide();
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Guardado',
                        text: result.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload(); // Recargar para actualizar la lista y los selects
                    });
                } else {
                    throw new Error(result.message || 'Error desconocido');
                }
            } catch (error) {
                Swal.fire('Error', error.message, 'error');
            } finally {
                btn.disabled = false;
                btn.innerHTML = originalHTML;
            }
        });
    }
});
</script>