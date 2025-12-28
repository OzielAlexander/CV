<?php
// views/indicios/edit.php
// EDICIÓN RESTRINGIDA: Solo permite cambiar el Estatus.

function formatDateTimeLocal($dateTimeString) {
    if (empty($dateTimeString)) return ''; 
    try {
        $date = new DateTime($dateTimeString);
        return $date->format('Y-m-d\TH:i');
    } catch (Exception $e) {
        return ''; 
    }
}
?>

<style>
    :root { --fiscalia-blue: #202A44; --fiscalia-light-blue: #274CBC; }
    .bg-fiscalia { background-color: var(--fiscalia-blue) !important; }
    .text-fiscalia { color: var(--fiscalia-blue) !important; }
    .card-header-fiscalia { background: linear-gradient(135deg, var(--fiscalia-blue) 0%, var(--fiscalia-light-blue) 100%); border-bottom: 4px solid var(--fiscalia-blue); }
    .card-title-fiscalia { font-weight: 600; }
    .btn-primary-custom { background: linear-gradient(135deg, var(--fiscalia-blue) 0%, var(--fiscalia-light-blue) 100%); border: none; color: white; }
    .btn-primary-custom:hover { opacity: 0.9; }
    .animate-fade-in { animation: fadeIn 0.4s ease-out; }
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    .form-card-title { color: var(--fiscalia-blue); font-weight: 600; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 2px solid var(--fiscalia-blue); }
    
    /* Clase para bloquear visualmente los selects sin usar 'disabled' (para que envíen datos) */
    .readonly-select {
        pointer-events: none;
        background-color: #e9ecef; /* Color gris de readonly */
        opacity: 1;
    }
</style>

<div class="container-fluid px-4 animate-fade-in">

    <form id="formEditIndicio" action="bodegaindex.php?controller=indicios&action=update" method="POST">
        <input type="hidden" name="id_indicio" value="<?= htmlspecialchars($indicio_data['id_indicio']) ?>">
        
        <input type="hidden" name="id_caso" value="<?= htmlspecialchars($indicio_data['id_caso'] ?? '') ?>">

        <div class="card shadow border-0 mb-4">
            
            <div class="card-header card-header-fiscalia text-white d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 card-title-fiscalia">
                    <i class="bi bi-pencil-square me-2"></i>Actualizar Estatus (Folio: <?= htmlspecialchars($indicio_data['nomenclatura']) ?>)
                </h5>
                <div>
                    <a href="bodegaindex.php?controller=indicios" class="btn btn-light btn-sm me-2"><i class="bi bi-x-lg me-1"></i>Cancelar</a>
                    <button type="submit" class="btn btn-success btn-sm"><i class="bi bi-check-circle-fill me-1"></i>Guardar Cambios</button>
                </div>
            </div>
            
            <div class="card-body p-4" style="background-color: #f8f9fa;">
                
                <div class="card mb-4 border-light shadow-sm">
                    <div class="card-body p-3 p-md-4">
                        <h6 class="form-card-title"><i class="bi bi-info-circle-fill me-2"></i>Información General</h6>
                        <div class="row g-3">
                            
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Carpeta Investigación</label>
                                <input type="text" class="form-control bg-light" name="carpeta_investigacion" value="<?= htmlspecialchars($indicio_data['carpeta_investigacion'] ?? '') ?>" readonly>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-bold">Región</label>
                                <select class="form-select readonly-select" name="id_region" tabindex="-1" aria-disabled="true">
                                    <option value="">Selecciona...</option>
                                    <?php foreach ($regiones as $region): ?> 
                                        <option value="<?= htmlspecialchars($region['id_region']) ?>" <?= ($indicio_data['id_region'] == $region['id_region']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($region['nombre_region']) ?>
                                        </option> 
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Folio Indicio</label>
                                <input type="text" class="form-control bg-light" name="nomenclatura" value="<?= htmlspecialchars($indicio_data['nomenclatura'] ?? '') ?>" readonly>
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Folio Oficialía</label>
                                <input type="text" class="form-control bg-light" name="folio_oficialia" value="<?= htmlspecialchars($indicio_data['folio_oficialia'] ?? '') ?>" readonly>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Clasificación Indicio</label>
                                <select class="form-select readonly-select" name="id_tipo_indicio" tabindex="-1">
                                    <option value="" disabled>Selecciona...</option>
                                    <?php foreach ($tipos_indicio as $tipo): ?> 
                                        <option value="<?= htmlspecialchars($tipo['id_tipo_indicio']) ?>" <?= ($indicio_data['id_tipo_indicio'] == $tipo['id_tipo_indicio']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($tipo['nombre_tipo_indicio']) ?>
                                        </option> 
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label for="id_estatus_indicio" class="form-label fw-bold text-primary">Status Indicio (Editable) <span class="text-danger">*</span></label>
                                <select class="form-select border-primary" name="id_estatus_indicio" required>
                                    <?php foreach ($estatus_indicio as $estatus): ?> 
                                        <option value="<?= htmlspecialchars($estatus['id_estatus_indicio']) ?>" <?= ($indicio_data['id_estatus_indicio'] == $estatus['id_estatus_indicio']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($estatus['nombre_estatus']) ?>
                                        </option> 
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4 border-light shadow-sm">
                    <div class="card-body p-3 p-md-4">
                        <h6 class="form-card-title"><i class="bi bi-archive-fill me-2"></i>Datos de Recepción</h6>
                         <div class="row g-3">
                            <div class="col-md-9">
                                <label class="form-label fw-bold">Descripción Indicio</label>
                                <textarea class="form-control bg-light" name="descripcion" rows="2" readonly><?= htmlspecialchars($indicio_data['descripcion'] ?? '') ?></textarea>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Cantidad</label>
                                <input type="number" class="form-control bg-light" name="cantidad" value="<?= htmlspecialchars($indicio_data['cantidad'] ?? '1') ?>" readonly>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Fecha Recepción</label>
                                <input type="datetime-local" class="form-control bg-light" name="fecha_hora_registro" value="<?= formatDateTimeLocal($indicio_data['fecha_hora_registro']) ?>" readonly>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label fw-bold">Condiciones Embalaje</label>
                                <textarea class="form-control bg-light" name="condiciones_embalaje" rows="1" readonly><?= htmlspecialchars($indicio_data['condiciones_embalaje'] ?? '') ?></textarea>
                            </div>
                         </div>
                    </div>
                </div>
                
                <div class="card mb-4 border-light shadow-sm">
                     <div class="card-body p-3 p-md-4">
                         <h6 class="form-card-title"><i class="bi bi-geo-alt-fill me-2"></i>Ubicación y Asunto</h6>
                         <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Tipo Ubicación</label>
                                <select class="form-select readonly-select" name="id_tipo_ubicacion" tabindex="-1">
                                    <option value="">Selecciona...</option>
                                    <?php foreach ($tipos_ubicacion as $tu): ?> 
                                        <option value="<?= htmlspecialchars($tu['id_tipo_ubicacion']) ?>" <?= ($indicio_data['id_tipo_ubicacion'] == $tu['id_tipo_ubicacion']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($tu['nombre_tipo_ubicacion']) ?>
                                        </option> 
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Clasif. Ubicación</label>
                                <select class="form-select readonly-select" name="id_clasificacion_ubicacion" tabindex="-1">
                                    <option value="">Selecciona...</option>
                                    <?php foreach ($clasificaciones_ubicacion as $cu): ?> 
                                        <option value="<?= htmlspecialchars($cu['id_clasificacion_ubicacion']) ?>" <?= ($indicio_data['id_clasificacion_ubicacion'] == $cu['id_clasificacion_ubicacion']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($cu['nombre_clasificacion']) ?>
                                        </option> 
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Asunto</label>
                                <input type="text" class="form-control bg-light" name="asunto" value="<?= htmlspecialchars($indicio_data['asunto'] ?? '') ?>" readonly>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Descrip. Ubicación Indicio</label>
                                <textarea class="form-control bg-light" name="ubicacion_lugar" rows="2" readonly><?= htmlspecialchars($indicio_data['ubicacion_lugar'] ?? '') ?></textarea>
                            </div>
                        </div>
                     </div>
                </div>

                <div class="card mb-4 border-light shadow-sm">
                    <div class="card-body p-3 p-md-4">
                        <h6 class="form-card-title"><i class="bi bi-people-fill me-2"></i>Materia y Entrega Inicial</h6>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Materia</label>
                                <select class="form-select readonly-select" name="id_materia" tabindex="-1">
                                    <option value="">Selecciona...</option>
                                    <?php foreach ($materias as $materia): ?> 
                                        <option value="<?= htmlspecialchars($materia['id_materia']) ?>" <?= ($indicio_data['id_materia'] == $materia['id_materia']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($materia['nombre_materia']) ?>
                                        </option> 
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <?php 
                                // Lógica mejorada para obtener nombres
                                $nombre_entrega = 'ID: ' . ($indicio_data['id_servidor_entrega_inicial'] ?? '?');
                                $nombre_recibe  = 'ID: ' . ($indicio_data['id_servidor_recibe_inicial'] ?? '?');
                                
                                // Intentar encontrar el nombre en la lista cargada
                                foreach($servidores as $s) {
                                    if ($s['id_servidor'] == $indicio_data['id_servidor_entrega_inicial']) $nombre_entrega = $s['nombre_completo'];
                                    if ($s['id_servidor'] == $indicio_data['id_servidor_recibe_inicial']) $nombre_recibe = $s['nombre_completo'];
                                }

                                // Si el usuario logueado es quien recibió (y no está en la lista filtrada), mostrar "Usted"
                                if (isset($_SESSION['user']) && $_SESSION['user']['id_personal'] == $indicio_data['id_servidor_recibe_inicial']) {
                                    $n = $_SESSION['user']['nombres'] ?? '';
                                    $ap = $_SESSION['user']['apellido_paterno'] ?? '';
                                    $nombre_recibe = trim("$n $ap") . " (Usted)";
                                }
                            ?>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Nombre Quien Entrega</label>
                                <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($nombre_entrega) ?>" readonly>
                                <input type="hidden" name="id_servidor_entrega_inicial" value="<?= htmlspecialchars($indicio_data['id_servidor_entrega_inicial'] ?? '') ?>">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Nombre Quien Recibe</label>
                                <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($nombre_recibe) ?>" readonly>
                                <input type="hidden" name="id_servidor_recibe_inicial" value="<?= htmlspecialchars($indicio_data['id_servidor_recibe_inicial'] ?? '') ?>">
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card border-light shadow-sm">
                    <div class="card-body p-3 p-md-4">
                        <h6 class="form-card-title"><i class="bi bi-chat-left-text me-2"></i>Observaciones y Salida</h6>
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label fw-bold">Observaciones</label>
                                <textarea class="form-control bg-light" name="observaciones" rows="2" readonly><?= htmlspecialchars($indicio_data['observaciones'] ?? '') ?></textarea>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Fecha de Salida</label>
                                <input type="datetime-local" class="form-control bg-light" name="fecha_salida" value="<?= formatDateTimeLocal($indicio_data['fecha_salida']) ?>" readonly>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="bodegaindex.php?controller=indicios" class="btn btn-secondary btn-lg"><i class="bi bi-x-circle me-1"></i>Cancelar</a>
                    <button type="submit" class="btn btn-primary-custom btn-lg"><i class="bi bi-check-circle-fill me-1"></i>Guardar Cambios</button>
                </div>
            </div>
        </div>
    </form>
</div>