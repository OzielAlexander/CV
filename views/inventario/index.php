<?php 
/*
 * VISTA: views/inventario/index.php
 * Muestra el reporte de inventario actual.
 * Variables esperadas: $inventario, $lista_estatus, $lista_ubicaciones, $filtros_limpios
 */
?>

<style>
    /* Colores base de la Fiscalía */
    :root {
        --fiscalia-blue: #202A44;
        --fiscalia-light-blue: #274CBC;
        --proceso: #1E6FD9;
        --finalizado: #28A745;
        --pendiente: #ffc107;
        --proceso-light: #E8F2FF;
        --finalizado-light: #E8F8EC;
        --pendiente-light: #FFF8E1;
        --enviado: #6C757D;
        --enviado-light: #F8F9FA;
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
        padding: 0.8rem 1rem;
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

    /* Badges de estatus (Pills) */
    .badge-pill-status {
        padding: 0.5em 0.85em;
        border-radius: 50rem;
        font-size: 0.8rem;
        font-weight: 600;
    }
    /* Clases genéricas para badges (se pueden añadir más) */
    .badge-status-bodega { background-color: var(--proceso-light); color: var(--proceso); }
    .badge-status-analisis { background-color: var(--pendiente-light); color: var(--pendiente); }
    .badge-status-baja { background-color: var(--rechazado-light); color: var(--rechazado); }
    .badge-status-default { background-color: var(--enviado-light); color: var(--enviado); }
</style>

<div class="container-fluid px-4 animate-fade-in">

    <div class="card shadow border-0">
        <div class="card-header card-header-fiscalia text-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0 card-title-fiscalia"><i class="bi bi-clipboard-data me-2"></i>Inventario Físico de Indicios</h5>
            </div>
        <div class="card-body p-3 p-md-4">

            <div class="card filter-card border-0 p-3 mb-4">
                <form method="GET" action="bodegaindex.php">
                    <input type="hidden" name="controller" value="inventario">
                    
                    <div class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label for="filtro_nomenclatura" class="form-label small fw-bold">Nomenclatura</label>
                            <input type="text" class="form-control" id="filtro_nomenclatura" name="filtro_nomenclatura" placeholder="Buscar por indicio..." value="<?= htmlspecialchars($filtros_limpios['nomenclatura'] ?? '') ?>">
                        </div>
                         <div class="col-md-3">
                            <label for="filtro_id_estatus" class="form-label small fw-bold">Estatus</label>
                            <select class="form-select" name="filtro_id_estatus" id="filtro_id_estatus">
                                <option value="">-- Todos los Estatus --</option>
                                <?php foreach ($lista_estatus as $estatus): ?>
                                    <option value="<?= $estatus['id_estatus_indicio'] ?>"
                                        <?= (isset($filtros_limpios['id_estatus_indicio']) && $filtros_limpios['id_estatus_indicio'] == $estatus['id_estatus_indicio']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($estatus['nombre_estatus']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                         <div class="col-md-3">
                            <label for="filtro_id_ubicacion" class="form-label small fw-bold">Ubicación Física</label>
                            <select class="form-select" name="filtro_id_ubicacion" id="filtro_id_ubicacion">
                                <option value="">-- Todas las Ubicaciones --</option>
                                <?php foreach ($lista_ubicaciones as $ubicacion): ?>
                                    <option value="<?= $ubicacion['id_tipo_ubicacion'] ?>"
                                        <?= (isset($filtros_limpios['id_tipo_ubicacion']) && $filtros_limpios['id_tipo_ubicacion'] == $ubicacion['id_tipo_ubicacion']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($ubicacion['nombre_tipo_ubicacion']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                         <div class="col-md-3 d-flex gap-2">
                            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel-fill me-1"></i> Filtrar</button>
                            <a href="bodegaindex.php?controller=inventario" class="btn btn-secondary w-100"><i class="bi bi-arrow-clockwise me-1"></i> Limpiar</a>
                        </div>
                    </div>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table table-modern align-middle">
                    <thead class="text-uppercase small">
                        <tr class="text-center">
                            <th>#</th>
                            <th class="text-start">Nomenclatura</th>
                            <th class="text-start" style="width: 25%;">Descripción</th>
                            <th class="text-start">Custodio Actual</th>
                            <th>Ubicación</th>
                            <th>Estatus</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="inventarioTableBody">
                        
                        <?php if (empty($inventario)): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-5">
                                    <i class="bi bi-archive fs-1 d-block mb-3"></i>
                                    <h5 class="fw-bold">No se encontraron indicios</h5>
                                    <?php if (!empty($filtros_limpios)): ?>
                                        <p class="mb-0">No hay registros que coincidan con los filtros aplicados. <a href="bodegaindex.php?controller=inventario">Limpiar filtros</a>.</p>
                                    <?php else: ?>
                                        <p class="mb-0">Aún no hay indicios registrados en el sistema.</p>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($inventario as $i => $item): ?>
                                <tr class="animate-slide-in-up" style="animation-delay: <?= $i * 50 ?>ms;">
                                    <td class="text-center fw-bold text-primary"><?= htmlspecialchars($item['id_indicio']) ?></td>
                                    <td class="text-start fw-bold text-dark"><?= htmlspecialchars($item['nomenclatura']) ?></td>
                                    <td class="text-start small"><?= htmlspecialchars($item['descripcion']) ?></td>
                                    <td class="text-start small fw-medium"><?= htmlspecialchars($item['custodio_actual'] ?? 'N/A (Recepción Inicial)') ?></td>
                                    <td class="text-center">
                                        <span class="badge-pill-status badge-status-default">
                                            <?= htmlspecialchars($item['ubicacion_actual'] ?? 'N/A') ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <?php 
                                            $clase_estatus = 'badge-status-default';
                                            if (str_contains($item['estatus_actual'], 'Bodega')) $clase_estatus = 'badge-status-bodega';
                                            if (str_contains($item['estatus_actual'], 'Análisis')) $clase_estatus = 'badge-status-analisis';
                                            if (str_contains($item['estatus_actual'], 'Baja')) $clase_estatus = 'badge-status-baja';
                                        ?>
                                        <span class="badge-pill-status <?= $clase_estatus ?>">
                                            <?= htmlspecialchars($item['estatus_actual']) ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="bodegaindex.php?controller=indicios&action=trazabilidad&id=<?= $item['id_indicio'] ?>" class="btn btn-outline-info btn-sm" title="Ver Trazabilidad">
                                            <i class="bi bi-diagram-3-fill"></i>
                                        </a>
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