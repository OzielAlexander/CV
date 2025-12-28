<?php
// views/area/servicio_modal.php
// DISEÑO PREMIUM - Modal para Crear Nueva Oficina

// Aseguramos que la variable exista para evitar errores
$localidades = $localidades ?? []; 
?>

<div class="modal fade" id="createServicioModal" tabindex="-1" aria-labelledby="createServicioModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
            
            <div class="modal-header bg-primary text-white" style="background: linear-gradient(135deg, var(--fiscalia-blue) 0%, var(--fiscalia-light-blue) 100%);">
                <h5 class="modal-title fw-bold" id="createServicioModalLabel">
                    <i class="bi bi-building-add me-2"></i>Nueva Oficina Pericial
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="index.php?controller=area" method="POST">
                <div class="modal-body p-4">
                    <input type="hidden" name="action" value="create_servicio">
                    
                    <div class="alert alert-light border border-light-subtle d-flex align-items-start mb-4 rounded-3 shadow-sm" role="alert">
                        <i class="bi bi-info-circle-fill text-info fs-5 me-3 mt-1"></i>
                        <div class="small text-muted">
                            Registre una nueva área de atención (Oficialía o Bodega). Esta oficina se vinculará a una ubicación física y permitirá la asignación de personal.
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="nombreServicio" class="form-label fw-bold text-secondary text-uppercase small">Nombre de la Oficina <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-building"></i></span>
                            <input type="text" class="form-control border-start-0 ps-2 bg-light" id="nombreServicio" name="nombre" placeholder="Ej: Oficialía de Partes Zona Centro" required maxlength="255">
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="claveServicio" class="form-label fw-bold text-secondary text-uppercase small">Clave Interna <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-upc-scan"></i></span>
                                <input type="text" class="form-control border-start-0 ps-2 bg-light" id="claveServicio" name="clave" placeholder="Ej: SP-CEN" required maxlength="10">
                            </div>
                            <div class="form-text small ms-1">Identificador único corto.</div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="estatusServicio" class="form-label fw-bold text-secondary text-uppercase small">Estatus Operativo</label>
                            <select class="form-select bg-light" id="estatusServicio" name="estatus" required>
                                <option value="1" selected>🟢 Activa</option>
                                <option value="0">🔴 Inactiva</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label for="localidadServicio" class="form-label fw-bold text-secondary text-uppercase small">Ubicación (Localidad) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-geo-alt-fill text-danger"></i></span>
                            <select class="form-select border-start-0 ps-2 bg-light" id="localidadServicio" name="id_localidad" required>
                                <option value="">Seleccione Localidad...</option>
                                <?php if (!empty($localidades)): ?>
                                    <?php foreach ($localidades as $l): ?>
                                        <option value="<?= htmlspecialchars($l->id_localidad) ?>">
                                            <?= htmlspecialchars($l->nombre_localidad . ' (' . $l->nombre_municipio . ')') ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <option value="" disabled>No hay localidades registradas</option>
                                <?php endif; ?>
                            </select>
                        </div>
                        <?php if (empty($localidades)): ?>
                            <div class="text-danger mt-2 small d-flex align-items-center">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                <span>Primero debe registrar Localidades en el módulo de Ubicaciones.</span>
                            </div>
                        <?php endif; ?>
                    </div>

                </div>
                
                <div class="modal-footer bg-light border-top-0 px-4 py-3">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary-custom px-4 shadow-sm">
                        <i class="bi bi-save2-fill me-2"></i>Guardar Oficina
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>