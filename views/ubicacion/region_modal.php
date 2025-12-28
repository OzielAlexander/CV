<?php
// views/ubicacion/region_modal.php
// DISEÑO PREMIUM - Modal de Registro de Región
?>

<div class="modal fade" id="createRegionModal" tabindex="-1" aria-labelledby="createRegionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">

            <div class="modal-header bg-primary text-white" style="background: linear-gradient(135deg, var(--fiscalia-blue) 0%, var(--fiscalia-light-blue) 100%);">
                <h5 class="modal-title fw-bold" id="createRegionModalLabel">
                    <i class="bi bi-map-fill me-2"></i>Crear Nueva Región
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="index.php?controller=ubicacion" method="POST">
                <input type="hidden" name="action" value="create_region">

                <div class="modal-body p-4">

                    <div class="alert alert-light border border-light-subtle d-flex align-items-start mb-4 rounded-3 shadow-sm" role="alert">
                        <i class="bi bi-info-circle-fill text-info fs-5 me-3 mt-1"></i>
                        <div class="small text-muted">
                            Defina una nueva región geográfica operativa. Esta clave servirá para agrupar municipios y generar folios automáticos.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="regionClave" class="form-label fw-bold text-secondary small text-uppercase">Clave Interna <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-key"></i></span>
                            <input type="text" class="form-control bg-light border-start-0 ps-2" id="regionClave" name="clave" placeholder="Ej: CTR" required maxlength="10" style="text-transform: uppercase;">
                        </div>
                        <div class="form-text small ms-1">Código corto único (Ej: ACAP, CENTRO, NORTE).</div>
                    </div>

                    <div class="mb-2">
                        <label for="regionNombre" class="form-label fw-bold text-secondary small text-uppercase">Nombre de la Región <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-geo-alt"></i></span>
                            <input type="text" class="form-control bg-light border-start-0 ps-2" id="regionNombre" name="nombre" placeholder="Ej: Región Centro" required maxlength="100">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="regionCoordinador" class="form-label fw-bold text-secondary small text-uppercase">
                            Coordinador de Región
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-person-badge"></i></span>
                            <input type="text"
                                class="form-control"
                                id="regionCoordinador"
                                name="coordinador"
                                placeholder="Nombre completo del coordinador"
                                maxlength="200"
                                required
                                oninput="this.value = this.value.replace(/[^A-ZÁÉÍÓÚÑÜ\s]/g, '').toUpperCase()"
                                onkeypress="return /[A-ZÁÉÍÓÚÑÜ\s]/i.test(event.key)">
                        </div>
                        <div class="form-text small ms-1">Requerido – solo letras y espacios.</div>
                    </div>
                </div>

                <div class="modal-footer bg-light border-top-0 px-4 py-3">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary-custom px-4 shadow-sm">
                        <i class="bi bi-save2-fill me-2"></i>Guardar Región
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>