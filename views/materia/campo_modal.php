<?php
// views/materia/campo_modal.php
// DISEÑO PREMIUM - Modal de Registro de Campo Dinámico

// Recibimos variables si es necesario, aunque este modal se llena dinámicamente
$materias = $materias ?? []; 
?>

<div class="modal fade" id="createCampoModal" tabindex="-1" aria-labelledby="createCampoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
            
            <div class="modal-header bg-primary text-white" style="background: linear-gradient(135deg, var(--fiscalia-blue) 0%, var(--fiscalia-light-blue) 100%);">
                <h5 class="modal-title fw-bold" id="createCampoModalLabel">
                    <i class="bi bi-ui-checks-grid me-2"></i>Crear Nuevo Campo de Investigación
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="index.php?controller=materia" method="POST">
                <input type="hidden" name="action" value="create_campo">
                
                <div class="modal-body p-4">
                    
                    <div class="alert alert-light border border-light-subtle d-flex align-items-start mb-4 rounded-3 shadow-sm" role="alert">
                        <i class="bi bi-info-circle-fill text-info fs-5 me-3 mt-1"></i>
                        <div class="small text-muted">
                            Este campo se añadirá al formulario de solicitud de dictámenes para la materia seleccionada. Asegúrese de usar un nombre técnico único y sin espacios.
                        </div>
                    </div>

                    <input type="hidden" id="modal_id_materia_hidden" name="id_materia" required>

                    <div class="mb-4">
                        <label for="campoMateriaDisplay" class="form-label fw-bold text-secondary small text-uppercase">Materia Asociada</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-bookmark-fill text-primary"></i></span>
                            <input type="text" class="form-control bg-light border-start-0 ps-2 fw-bold text-dark" id="campoMateriaDisplay" readonly disabled>
                        </div>
                    </div>

                    <h6 class="text-primary fw-bold text-uppercase mb-3 small border-bottom pb-2">
                        <i class="bi bi-sliders me-2"></i>Configuración del Campo
                    </h6>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="campoEtiqueta" class="form-label fw-bold text-secondary small">Etiqueta (Visible en Interfaz) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-tag"></i></span>
                                <input type="text" class="form-control bg-light border-start-0 ps-2" id="campoEtiqueta" name="etiqueta" placeholder="Ej: Estado del arma" required maxlength="255">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="campoTecnico" class="form-label fw-bold text-secondary small">Nombre Técnico (Base de Datos) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-code-slash"></i></span>
                                <input type="text" class="form-control bg-light border-start-0 ps-2 font-monospace" id="campoTecnico" name="tecnico" placeholder="Ej: estado_arma" required maxlength="100">
                            </div>
                            <div class="form-text small ms-1">Usar guiones bajos, sin espacios ni acentos.</div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="campoDescripcion" class="form-label fw-bold text-secondary small">Descripción / Ayuda</label>
                        <textarea class="form-control bg-light" id="campoDescripcion" name="descripcion" rows="2" placeholder="Instrucciones o notas para el perito que llenará este campo."></textarea>
                    </div>
                    
                    <div class="mb-2">
                        <label for="campoEstatus" class="form-label fw-bold text-secondary small">Estatus Inicial</label>
                        <select class="form-select bg-light w-50" id="campoEstatus" name="estatus" required>
                            <option value="1" selected>Activo</option>
                            <option value="0">Inactivo</option>
                        </select>
                    </div>

                </div>
                
                <div class="modal-footer bg-light border-top-0 px-4 py-3">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary-custom px-4 shadow-sm">
                        <i class="bi bi-save2-fill me-2"></i>Guardar Campo
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>