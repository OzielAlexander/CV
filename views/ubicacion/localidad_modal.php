<?php
// views/ubicacion/localidad_modal.php
// DISEÑO PREMIUM - Modal de Registro de Localidad

// Aseguramos que la variable exista
$municipios_list = $municipios_list ?? [];
?>

<div class="modal fade" id="createLocalidadModal" tabindex="-1" aria-labelledby="createLocalidadModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
            
            <div class="modal-header bg-primary text-white" style="background: linear-gradient(135deg, var(--fiscalia-blue) 0%, var(--fiscalia-light-blue) 100%);">
                <h5 class="modal-title fw-bold" id="createLocalidadModalLabel">
                    <i class="bi bi-geo-alt-fill me-2"></i>Registrar Nueva Localidad
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="index.php?controller=ubicacion" method="POST">
                <input type="hidden" name="action" value="create_localidad">
                
                <div class="modal-body p-4">
                    
                    <div class="alert alert-light border border-light-subtle d-flex align-items-start mb-4 rounded-3 shadow-sm" role="alert">
                        <i class="bi bi-info-circle-fill text-info fs-5 me-3 mt-1"></i>
                        <div class="small text-muted">
                            Registre una nueva localidad, colonia o asentamiento. Asegúrese de vincularla al <strong>Municipio</strong> correcto para mantener la integridad de los datos geográficos.
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-8">
                            <label for="localidadNombre" class="form-label fw-bold text-secondary small text-uppercase">Nombre de la Localidad <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-signpost-2"></i></span>
                                <input type="text" class="form-control bg-light border-start-0 ps-2" id="localidadNombre" name="nombre" placeholder="Ej: Chilpancingo Centro" required maxlength="150">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label for="localidadAbrev" class="form-label fw-bold text-secondary small text-uppercase">Abreviatura <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-type"></i></span>
                                <input type="text" class="form-control bg-light border-start-0 ps-2" id="localidadAbrev" name="abrev" placeholder="Ej: CHLP" required maxlength="20" style="text-transform: uppercase;">
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-8">
                            <label for="localidadMunicipio" class="form-label fw-bold text-secondary small text-uppercase">Municipio Perteneciente <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-building"></i></span>
                                <select class="form-select bg-light border-start-0 ps-2" id="localidadMunicipio" name="id_municipio" required>
                                    <option value="">-- Seleccione Municipio --</option>
                                    <?php if (!empty($municipios_list)): ?>
                                        <?php foreach ($municipios_list as $m): ?>
                                            <option value="<?= htmlspecialchars($m->id_municipio) ?>">
                                                <?= htmlspecialchars($m->nombre_municipio) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <option value="" disabled>No hay municipios registrados</option>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <?php if (empty($municipios_list)): ?>
                                <div class="text-danger mt-2 small d-flex align-items-center">
                                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                                    <span>Primero debe registrar Municipios.</span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-4">
                            <label for="localidadCP" class="form-label fw-bold text-secondary small text-uppercase">Código Postal</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope"></i></span>
                                <input type="text" class="form-control bg-light border-start-0 ps-2" id="localidadCP" name="cp" placeholder="Ej: 39000" maxlength="10">
                            </div>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label for="localidadDescripcion" class="form-label fw-bold text-secondary small text-uppercase">Descripción / Referencias</label>
                        <textarea class="form-control bg-light" id="localidadDescripcion" name="descripcion" rows="3" placeholder="Detalles adicionales sobre la ubicación, referencias geográficas, etc."></textarea>
                    </div>

                </div>

                <div class="modal-footer bg-light border-top-0 px-4 py-3">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary-custom px-4 shadow-sm">
                        <i class="bi bi-save2-fill me-2"></i>Guardar Localidad
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>