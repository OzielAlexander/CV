<?php 
// views/indicios/trazabilidad.php (DISEÑO MEJORADO)
// El controlador ahora pasa:
// $indicio, $historial, $servidores (lista filtrada de Peritos/Oficialía)
// $id_usuario_logueado, $nombre_usuario_logueado (TU sesión)
// $form_action_url (a dónde enviar el formulario)
// $back_url (a dónde ir al presionar "Volver")
?>

<style>
    /* Colores base de la Fiscalía */
    :root {
        --fiscalia-blue: #202A44;
        --fiscalia-light-blue: #274CBC;
        --fiscalia-gray: #878B8F;
    }

    /* Clases de diseño de la Fiscalía */
    .bg-fiscalia { 
        background-color: var(--fiscalia-blue) !important; 
    }
    .text-fiscalia { 
        color: var(--fiscalia-blue) !important; 
    }
    .card-header-fiscalia {
        background: linear-gradient(135deg, var(--fiscalia-blue) 0%, var(--fiscalia-light-blue) 100%);
        border-bottom: 4px solid var(--fiscalia-blue);
    }
    .card-title-fiscalia {
        font-weight: 600;
    }
    .btn-primary-custom {
        background: linear-gradient(135deg, var(--fiscalia-blue) 0%, var(--fiscalia-light-blue) 100%);
        border: none;
        color: white;
    }
    .btn-primary-custom:hover {
        opacity: 0.9;
        color: white;
    }

    /* Animaciones */
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    @keyframes slideInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in {
        animation: fadeIn 0.4s ease-out;
    }
    .animate-slide-in-up {
        animation: slideInUp 0.5s ease-out forwards;
        opacity: 0;
    }

    /* Estilo de la tabla moderna */
    .table-modern {
        border-collapse: separate;
        border-spacing: 0 8px;
    }
    .table-modern thead th {
        background-color: #f8f9fa;
        color: var(--fiscalia-blue);
        border: 0;
        border-bottom: 2px solid #dee2e6;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.8rem;
    }
    .table-modern thead th:first-child { border-radius: 8px 0 0 8px; }
    .table-modern thead th:last-child { border-radius: 0 8px 8px 0; }
    .table-modern tbody tr {
        background-color: #fff;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        border-radius: 8px;
    }
    .table-modern tbody tr:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 12px rgba(0,0,0,0.08);
    }
    .table-modern tbody td {
        padding: 1rem 1rem;
        vertical-align: middle;
        border: 0;
        border-top: 1px solid #eee;
        border-bottom: 1px solid #eee;
    }
    .table-modern tbody tr td:first-child {
        border-left: 1px solid #eee;
        border-radius: 8px 0 0 8px;
    }
    .table-modern tbody tr td:last-child {
        border-right: 1px solid #eee;
        border-radius: 0 8px 8px 0;
    }

    /* Flujo de transferencia */
    .transfer-flow {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.85rem;
    }
    .transfer-box {
        background-color: #f8f9fa;
        border: 1px solid #eee;
        padding: 0.25rem 0.75rem;
        border-radius: 6px;
        font-weight: 500;
    }
    .transfer-icon {
        color: var(--fiscalia-gray);
        font-size: 1.2rem;
        font-weight: bold;
    }
</style>

<div class="container-fluid animate-fade-in">

    <div class="mb-3">
        <?php if (isset($_SESSION['mensaje_exito'])): ?> <div class="alert alert-success alert-dismissible fade show" role="alert"> <?= htmlspecialchars($_SESSION['mensaje_exito']) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button> </div> <?php unset($_SESSION['mensaje_exito']); ?> <?php endif; ?>
        <?php if (isset($_SESSION['mensaje_error'])): ?> <div class="alert alert-danger alert-dismissible fade show" role="alert"> <?= htmlspecialchars($_SESSION['mensaje_error']) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button> </div> <?php unset($_SESSION['mensaje_error']); ?> <?php endif; ?>
    </div>

    <div class="card shadow-sm border-0 mb-4 animate-slide-in-up" style="animation-delay: 100ms;">
         <div class="card-body p-4">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="card-title text-fiscalia mb-0"><i class="bi bi-info-circle-fill me-2"></i>Detalles del Indicio</h6>
                
                <a href="<?= htmlspecialchars($back_url) ?>" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Volver a Indicios</a>
              </div>
              <div class="row">
                   <div class="col-md-3">
                        <p class="mb-0 small fw-bold">ID Indicio:</p>
                        <p class="text-muted mb-0"><?= htmlspecialchars($indicio['id_indicio'] ?? 'N/A') ?></p>
                   </div>
                   <div class="col-md-9">
                        <p class="mb-0 small fw-bold">Nomenclatura:</p>
                        <p class="text-muted mb-0 fw-bold fs-6"><?= htmlspecialchars($indicio['nomenclatura'] ?? 'N/A') ?></p>
                   </div>
                   <div class="col-12 mt-2">
                         <p class="mb-0 small fw-bold">Descripción:</p>
                        <p class="text-muted mb-0 small"><?= htmlspecialchars($indicio['descripcion'] ?? 'N/A') ?></p>
                   </div>
              </div>
         </div>
    </div>

    <div class="card shadow-sm border-0 animate-slide-in-up" style="animation-delay: 200ms;">
        <div class="card-header card-header-fiscalia text-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0 card-title-fiscalia"><i class="bi bi-diagram-3-fill me-2"></i>Historial de Cadena de Custodia</h5>
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalNuevaTransferencia">
                <i class="bi bi-plus-circle-fill me-1"></i>Registrar Transferencia
            </button>
        </div>
        <div class="card-body p-3 p-md-4">
            <div class="table-responsive">
                <table class="table table-modern align-middle">
                    <thead class="text-uppercase small">
                        <tr class="text-center">
                            <th>Fecha y Hora</th>
                            <th class="text-start" style="width: 35%;">Transferencia (Entrega / Recibe)</th>
                            <th class="text-start">Actividad / Propósito</th>
                            <th class="text-start">Lugar Permanencia</th>
                            <th class="text-start">Observaciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($historial)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted p-5">
                                    <i class="bi bi-archive fa-3x d-block mb-3" style="opacity: 0.5;"></i>
                                    <h5 class="fw-normal">Sin Historial</h5>
                                    <p class="mb-0 small">No hay registros de trazabilidad para este indicio.</p>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($historial as $transfer): ?>
                                <tr>
                                    <td class="text-center text-nowrap small"><?= htmlspecialchars(date('d/m/Y H:i', strtotime($transfer['fecha_hora_entrega']))) ?></td>
                                    
                                    <td class="text-start">
                                        <div class="transfer-flow">
                                            <span class="transfer-box text-danger-emphasis" title="Entrega: <?= htmlspecialchars($transfer['servidor_entrega_nombre']) ?>">
                                                <i class="bi bi-box-arrow-up-right me-1"></i>
                                                <?= htmlspecialchars(explode(',', $transfer['servidor_entrega_nombre'])[0]) ?>
                                            </span>
                                            <i class="bi bi-arrow-right-short transfer-icon"></i>
                                            <span class="transfer-box text-success-emphasis" title="Recibe: <?= htmlspecialchars($transfer['servidor_recibe_nombre']) ?>">
                                                <i class="bi bi-box-arrow-in-down-left me-1"></i>
                                                <?= htmlspecialchars(explode(',', $transfer['servidor_recibe_nombre'])[0]) ?>
                                            </span>
                                        </div>
                                    </td>
                                    
                                    <td class="text-start small"><?= htmlspecialchars($transfer['actividad_proposito']) ?></td>
                                    <td class="text-start small"><?= htmlspecialchars($transfer['lugar_permanencia']) ?></td>
                                    <td class="text-start small"><?= htmlspecialchars($transfer['observaciones']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalNuevaTransferencia" tabindex="-1" aria-labelledby="modalNuevaTransferenciaLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            
            <form action="<?= htmlspecialchars($form_action_url) ?>" method="POST">
                <input type="hidden" name="id_indicio" value="<?= htmlspecialchars($indicio['id_indicio']) ?>">

                <div class="modal-header card-header-fiscalia text-white">
                    <h5 class="modal-title card-title-fiscalia" id="modalNuevaTransferenciaLabel"><i class="bi bi-node-plus-fill me-2"></i>Registrar Transferencia de Custodia</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="fecha_hora_entrega" class="form-label fw-bold">Fecha y Hora Entrega-Recepción <span class="text-danger">*</span></label>
                            <input type="datetime-local" class="form-control" id="fecha_hora_entrega" name="fecha_hora_entrega" required>
                        </div>
                        <div class="col-md-6">
                            <label for="actividad_proposito" class="form-label fw-bold">Actividad / Propósito <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="actividad_proposito" name="actividad_proposito" placeholder="Ej: Entrega para análisis" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="id_servidor_entrega_display" class="form-label fw-bold">Persona que Entrega (Usted) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="id_servidor_entrega_display" value="<?= htmlspecialchars($nombre_usuario_logueado) ?>" disabled readonly style="background-color: #e9ecef;">
                            <input type="hidden" name="id_servidor_entrega" value="<?= htmlspecialchars($id_usuario_logueado) ?>">
                        </div>
                        
                        <div class="col-md-6">
                            <label for="id_servidor_recibe" class="form-label fw-bold">Persona que Recibe (Perito/Oficialía) <span class="text-danger">*</span></label>
                            <select class="form-select" id="id_servidor_recibe" name="id_servidor_recibe" required>
                                <option value="" selected disabled>-- Selecciona quién recibe --</option>
                                <?php foreach($servidores as $servidor): ?>
                                    <?php // Evitar que el usuario se seleccione a sí mismo
                                    if ($servidor['id_servidor'] == $id_usuario_logueado) continue; 
                                    ?>
                                    <option value="<?= $servidor['id_servidor'] ?>">
                                        <?= htmlspecialchars($servidor['nombre_completo']) ?> (<?= htmlspecialchars($servidor['institucion_cargo']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-12">
                            <label for="lugar_permanencia" class="form-label fw-bold">Lugar de Permanencia (Previo)</label>
                            <input type="text" class="form-control" id="lugar_permanencia" name="lugar_permanencia" placeholder="Ej: Bodega de evidencias, Laboratorio...">
                        </div>
                        <div class="col-md-12">
                            <label for="observaciones" class="form-label fw-bold">Observaciones (Opcional)</label>
                            <textarea class="form-control" id="observaciones" name="observaciones" rows="3" placeholder="Añade observaciones relevantes..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary-custom"><i class="bi bi-check-circle-fill me-1"></i>Guardar Transferencia</button>
                </div>
            </form>
        </div>
    </div>
</div>