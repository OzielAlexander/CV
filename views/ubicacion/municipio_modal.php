<?php
// views/ubicacion/municipio_modal.php
// DISEÑO PREMIUM - Modal de Registro de Municipio

// Aseguramos que la variable exista
$regiones = $regiones ?? [];
?>

<div class="modal fade" id="createMunicipioModal" tabindex="-1" aria-labelledby="createMunicipioModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
            
            <div class="modal-header bg-primary text-white" style="background: linear-gradient(135deg, var(--fiscalia-blue) 0%, var(--fiscalia-light-blue) 100%);">
                <h5 class="modal-title fw-bold" id="createMunicipioModalLabel">
                    <i class="bi bi-building-add me-2"></i>Registrar Nuevo Municipio
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="index.php?controller=ubicacion" method="POST">
                <input type="hidden" name="action" value="create_municipio">
                
                <div class="modal-body p-4">
                    
                    <div class="alert alert-light border border-light-subtle d-flex align-items-start mb-4 rounded-3 shadow-sm" role="alert">
                        <i class="bi bi-info-circle-fill text-info fs-5 me-3 mt-1"></i>
                        <div class="small text-muted">
                            Agregue un nuevo municipio al catálogo. Es fundamental asociarlo a la <strong>Región</strong> correcta para la gestión territorial.
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="municipioNombre" class="form-label fw-bold text-secondary small text-uppercase">Nombre del Municipio <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-geo-alt"></i></span>
                            <input type="text" class="form-control bg-light border-start-0 ps-2" id="municipioNombre" name="nombre" placeholder="Ej: Acapulco de Juárez" required maxlength="150" autocomplete="off">
                        </div>
                    </div>

                    <div class="mb-2">
                        <label for="municipioRegion" class="form-label fw-bold text-secondary small text-uppercase">Región Perteneciente <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-map"></i></span>
                            <select class="form-select bg-light border-start-0 ps-2" id="municipioRegion" name="id_region" required>
                                <option value="">-- Seleccione una Región --</option>
                                <?php if (!empty($regiones)): ?>
                                    <?php foreach ($regiones as $r): ?>
                                        <option value="<?= htmlspecialchars($r->id_region) ?>">
                                            <?= htmlspecialchars($r->clave . ' - ' . $r->nombre_region) ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <option value="" disabled>No hay regiones registradas</option>
                                <?php endif; ?>
                            </select>
                        </div>
                        <?php if (empty($regiones)): ?>
                            <div class="text-danger mt-2 small d-flex align-items-center">
                                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                                <span>Primero debe registrar Regiones.</span>
                            </div>
                        <?php endif; ?>
                    </div>

                </div>

                <div class="modal-footer bg-light border-top-0 px-4 py-3">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary-custom px-4 shadow-sm">
                        <i class="bi bi-save2-fill me-2"></i>Guardar Municipio
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>