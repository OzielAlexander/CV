<?php
/*
 * VISTA: views/trazabilidad/index.php
 * VERSIÓN MEJORADA (Diseño limpio, Animaciones, Flujo de Transferencia)
 */
?>

<style>
    /* Colores base de la Fiscalía (para referencia) */
    :root {
        --fiscalia-blue: #202A44;
        --fiscalia-light-blue: #274CBC;
        --fiscalia-gray: #878B8F;
        --proceso: #1E6FD9;
        --finalizado: #28A745;
        --rechazado: #DC3545;
        --proceso-light: #E8F2FF;
        --finalizado-light: #E8F8EC;
        --rechazado-light: #FDE8E8;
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
        opacity: 0; /* Inicia invisible para la animación */
    }

    /* Tarjeta principal y filtros */
    .card-header-fiscalia {
        background: linear-gradient(135deg, var(--fiscalia-blue) 0%, var(--fiscalia-light-blue) 100%);
        border-bottom: 4px solid var(--fiscalia-blue);
    }
    .card-title-fiscalia {
        font-weight: 600;
    }
    .filter-card {
        background-color: #f8f9fa;
        border-radius: 0.5rem;
    }

    /* Estilo de la tabla moderna */
    .table-modern {
        border-collapse: separate;
        border-spacing: 0 8px; /* Espacio vertical entre filas */
    }
    .table-modern thead th {
        background-color: var(--fiscalia-blue);
        color: white;
        border: 0;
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
        transition: all 0.2s ease-out;
    }
    .table-modern tbody tr:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 12px rgba(0,0,0,0.08);
    }
    .table-modern tbody td {
        padding: 0.8rem 1rem; /* Más compacto */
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

    /* --- ¡NUEVO! Estilo para el flujo de transferencia --- */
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

    <div class="card shadow border-0">
        <div class="card-header card-header-fiscalia text-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0 card-title-fiscalia"><i class="bi bi-diagram-3-fill me-2"></i>Bitácora General de Trazabilidad</h5>
            </div>
        <div class="card-body p-3 p-md-4">

            <div class="card filter-card border-0 p-3 mb-4">
                <form method="GET" action="index.php">
                    <input type="hidden" name="controller" value="trazabilidad">
                    <input type="hidden" name="action" value="index">
                    
                    <div class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label for="filtro_nomenclatura" class="form-label small fw-bold">Indicio (Nomenclatura)</label>
                            <input type="text" class="form-control" id="filtro_nomenclatura" name="filtro_nomenclatura" placeholder="Buscar por indicio..." value="<?= htmlspecialchars($filtros['nomenclatura'] ?? '') ?>">
                        </div>
                         <div class="col-md-4">
                            <label for="filtro_servidor_entrega" class="form-label small fw-bold">Servidor Entrega</label>
                            <input type="text" class="form-control" id="filtro_servidor_entrega" name="filtro_servidor_entrega" placeholder="Buscar por nombre..." value="<?= htmlspecialchars($filtros['servidor_entrega'] ?? '') ?>">
                        </div>
                         <div class="col-md-4">
                            <label for="filtro_servidor_recibe" class="form-label small fw-bold">Servidor Recibe</label>
                            <input type="text" class="form-control" id="filtro_servidor_recibe" name="filtro_servidor_recibe" placeholder="Buscar por nombre..." value="<?= htmlspecialchars($filtros['servidor_recibe'] ?? '') ?>">
                        </div>
                         <div class="col-md-3">
                            <label for="filtro_fecha_inicio" class="form-label small fw-bold">Fecha Desde</label>
                            <input type="date" class="form-control" id="filtro_fecha_inicio" name="filtro_fecha_inicio" value="<?= htmlspecialchars($filtros['fecha_inicio'] ?? '') ?>">
                        </div>
                         <div class="col-md-3">
                            <label for="filtro_fecha_fin" class="form-label small fw-bold">Fecha Hasta</label>
                            <input type="date" class="form-control" id="filtro_fecha_fin" name="filtro_fecha_fin" value="<?= htmlspecialchars($filtros['fecha_fin'] ?? '') ?>">
                        </div>
                        <div class="col-md-3">
                            <label for="filtro_actividad" class="form-label small fw-bold">Actividad/Propósito</label>
                            <input type="text" class="form-control" id="filtro_actividad" name="filtro_actividad" placeholder="Buscar actividad..." value="<?= htmlspecialchars($filtros['actividad'] ?? '') ?>">
                        </div>
                         <div class="col-md-3 d-flex gap-2">
                            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel-fill me-1"></i> Filtrar</button>
                            <a href="index.php?controller=trazabilidad" class="btn btn-secondary w-100"><i class="bi bi-arrow-clockwise me-1"></i> Limpiar</a>
                        </div>
                    </div>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table table-modern align-middle">
                    <thead class="text-uppercase small">
                        <tr class="text-center">
                            <th>#</th>
                            <th class="text-start">Indicio</th>
                            <th>Fecha/Hora</th>
                            <th class="text-start" style="width: 30%;">Transferencia (Entrega / Recibe)</th>
                            <th class="text-start">Actividad / Lugar</th>
                            <th>Obs.</th>
                        </tr>
                    </thead>
                    <tbody id="trazabilidadTableBody">
                        
                        <?php if (empty($historial_general)): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5">
                                    <i class="bi bi-archive fs-1 d-block mb-3"></i>
                                    <h5 class="fw-bold">No se encontraron registros</h5>
                                    <?php if (!empty(array_filter($filtros))): ?>
                                        <p class="mb-0">No hay registros que coincidan con los filtros aplicados. <a href="index.php?controller=trazabilidad">Limpiar filtros</a>.</p>
                                    <?php else: ?>
                                        <p class="mb-0">Aún no hay movimientos de trazabilidad registrados en la bitácora.</p>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($historial_general as $i => $t): ?>
                                <tr class="animate-slide-in-up" style="animation-delay: <?= $i * 50 ?>ms;">
                                    <td class="text-center text-muted fw-bold"><?= htmlspecialchars($t['id_trazabilidad']) ?></td>
                                    <td class="text-start">
                                        <a href="index.php?controller=indicios&action=trazabilidad&id=<?= $t['id_indicio'] ?>" class="fw-bold text-primary text-decoration-none" title="Ver historial de este indicio">
                                            <?= htmlspecialchars($t['indicio_nomenclatura']) ?>
                                        </a>
                                    </td>
                                    <td class="text-center text-nowrap small"><?= htmlspecialchars(date('d/m/Y H:i', strtotime($t['fecha_hora_entrega']))) ?></td>
                                    
                                    <td class="text-start">
                                        <div class="transfer-flow">
                                            <span class="transfer-box text-danger-emphasis" title="Entrega: <?= htmlspecialchars($t['servidor_entrega_nombre']) ?>">
                                                <i class="bi bi-box-arrow-up-right me-1"></i>
                                                <?= htmlspecialchars(explode(',', $t['servidor_entrega_nombre'])[0]) // Muestra solo el nombre ?>
                                            </span>
                                            <i class="bi bi-arrow-right-short transfer-icon"></i>
                                            <span class="transfer-box text-success-emphasis" title="Recibe: <?= htmlspecialchars($t['servidor_recibe_nombre']) ?>">
                                                <i class="bi bi-box-arrow-in-down-left me-1"></i>
                                                <?= htmlspecialchars(explode(',', $t['servidor_recibe_nombre'])[0]) // Muestra solo el nombre ?>
                                            </span>
                                        </div>
                                    </td>
                                    
                                    <td class="text-start small">
                                        <strong class="text-dark"><?= htmlspecialchars($t['actividad_proposito']) ?></strong>
                                        <div class="text-muted"><?= htmlspecialchars($t['lugar_permanencia']) ?></div>
                                    </td>
                                    <td class="text-center">
                                        <?php if (!empty($t['observaciones'])): ?>
                                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" data-bs-placement="left" title="<?= htmlspecialchars($t['observaciones']) ?>">
                                                <i class="bi bi-chat-text"></i>
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Inicializar todos los tooltips de Bootstrap en la página
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>