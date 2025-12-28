<?php
/*
 * VISTA: views/dictamenes/index.php
 * VERSIÓN MEJORADA (Diseño limpio, Animaciones, Botón "Ver PDF")
 */
?>

<style>
    /* Colores base de la Fiscalía (para referencia) */
    :root {
        --fiscalia-blue: #202A44;
        --proceso: #1E6FD9;
        --finalizado: #28A745;
        --rechazado: #DC3545;
        --pendiente: #ffc107;
        --proceso-light: #E8F2FF;
        --finalizado-light: #E8F8EC;
        --rechazado-light: #FDE8E8;
        --pendiente-light: #FFF8E1;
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
        /* Se aplica a cada fila de la tabla */
        animation: slideInUp 0.5s ease-out forwards;
        opacity: 0; /* Inicia invisible para la animación */
    }

    /* Tarjeta principal y filtros */
    .card-header-fiscalia {
        background: linear-gradient(135deg, var(--fiscalia-blue) 0%, #274CBC 100%);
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
        padding: 1rem;
        vertical-align: middle;
        border: 0;
        border-top: 1px solid #eee; /* Línea sutil superior */
        border-bottom: 1px solid #eee; /* Línea sutil inferior */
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
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }
    .badge-status-pendiente {
        background-color: var(--pendiente-light);
        color: var(--pendiente);
    }
    .badge-status-finalizado {
        background-color: var(--finalizado-light);
        color: var(--finalizado);
    }
    .badge-status-rechazado {
        background-color: var(--rechazado-light);
        color: var(--rechazado);
    }
    .badge-status-proceso {
        background-color: var(--proceso-light);
        color: var(--proceso);
    }

    /* Botones de acción */
    .btn-action-view {
        background-color: var(--proceso-light);
        color: var(--proceso);
        border: 1px solid var(--proceso-light);
    }
    .btn-action-view:hover {
        background-color: var(--proceso);
        color: white;
    }
</style>

<div class="container-fluid animate-fade-in">

    <div class="mb-3">
        <?php if (isset($_SESSION['mensaje_exito'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?= $_SESSION['mensaje_exito'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['mensaje_exito']); ?>
        <?php endif; ?>
        <?php if (isset($_SESSION['mensaje_error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <?= $_SESSION['mensaje_error'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['mensaje_error']); ?>
        <?php endif; ?>
    </div>

    <div class="card shadow border-0">
        <div class="card-header card-header-fiscalia text-white d-flex justify-content-between align-items: center py-3">
            <h5 class="mb-0 card-title-fiscalia"><i class="bi bi-journal-check me-2"></i>Mis Asignaciones para Dictaminar</h5>
        </div>
        <div class="card-body p-3 p-md-4">

            <div class="card filter-card border-0 p-3 mb-4">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label for="searchFechaAsignacion" class="form-label small fw-bold text-dark">Filtrar por Fecha de Asignación:</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-calendar-date text-dark"></i></span>
                            <input type="date" class="form-control" id="searchFechaAsignacion">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-secondary w-100" id="btnClearDate">
                            <i class="bi bi-arrow-clockwise me-1"></i>Limpiar
                        </button>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-modern align-middle">
                    <thead class="text-center">
                        <tr>
                            <th scope="col" style="width: 10%;"># Asignación</th>
                            <th scope="col" class="text-start">Caso (Nomenclatura)</th>
                            <th scope="col" class="text-start">Materia Solicitada</th>
                            <th scope="col" style="width: 15%;">Fecha de Asignación</th>
                            <th scope="col" style="width: 12%;">Estatus</th>
                            <th scope="col" style="width: 18%;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="asignacionesTableBody">
                        
                        <?php if (empty($asignaciones)): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5">
                                    <i class="bi bi-folder-x fs-2 d-block mb-2"></i>
                                    No tienes asignaciones pendientes o finalizadas.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($asignaciones as $i => $asig): ?>
                                <tr class="text-center animate-slide-in-up" style="animation-delay: <?= $i * 50 ?>ms;">
                                    <td class="fw-bold text-primary">
                                        <?= htmlspecialchars($asig['id_asignacion']) ?>
                                    </td>
                                    <td class="text-start">
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($asig['caso_nomenclatura']) ?></div>
                                    </td>
                                    <td class="text-start">
                                        <div class="small"><?= htmlspecialchars($asig['nombre_materia']) ?></div>
                                    </td>
                                    <td data-fecha-asignacion="<?= htmlspecialchars(date('Y-m-d', strtotime($asig['fecha_asignacion']))) ?>">
                                        <?= htmlspecialchars(date('d/m/Y H:i', strtotime($asig['fecha_asignacion']))) ?>
                                    </td>
                                    <td>
                                        <?php 
                                        $badge_class = 'badge-status-pendiente';
                                        $badge_icon = 'bi-clock-history';
                                        
                                        if ($asig['estatus_perito'] == 'FINALIZADO') {
                                            $badge_class = 'badge-status-finalizado';
                                            $badge_icon = 'bi-check-circle-fill';
                                        } elseif ($asig['estatus_perito'] == 'CANCELADO') {
                                            $badge_class = 'badge-status-rechazado';
                                            $badge_icon = 'bi-x-circle-fill';
                                        } elseif ($asig['estatus_perito'] == 'EN PROCESO') {
                                            $badge_class = 'badge-status-proceso';
                                            $badge_icon = 'bi-arrow-repeat';
                                        }
                                        ?>
                                        <span class="badge-pill-status <?= $badge_class ?>">
                                            <i class="bi <?= $badge_icon ?>"></i>
                                            <span><?= htmlspecialchars($asig['estatus_perito']) ?></span>
                                        </span>
                                    </td>
                                    <td>
                                        
                                        <?php if ($asig['estatus_perito'] == 'PENDIENTE'): ?>
                                            
                                            <a href="peritajesindex.php?controller=dictamenes&action=create&id_asig=<?= $asig['id_asignacion'] ?>" class="btn btn-success btn-sm w-100" title="Elaborar Dictamen">
                                                <i class="bi bi-pencil-square me-1"></i> Elaborar Dictamen
                                            </a>

                                        <?php elseif ($asig['estatus_perito'] == 'FINALIZADO'): ?>
                                            
                                            <?php if (!empty($asig['ruta_documento_pdf'])): ?>
                                                <a href="<?= htmlspecialchars($asig['ruta_documento_pdf']) ?>" target="_blank" class="btn btn-danger btn-sm" title="Ver PDF">
                                                    <i class="bi bi-file-earmark-pdf-fill"></i> PDF
                                                </a>
                                            <?php endif; ?>
                                            
                                            <a href="peritajesindex.php?controller=dictamenes&action=show&id_dictamen=<?= $asig['id_dictamen'] ?>" class="btn btn-action-view btn-sm" title="Ver Detalles del Dictamen">
                                                <i class="bi bi-eye-fill"></i> Detalles
                                            </a>
                                            
                                        <?php else: ?>
                                            
                                            <span class="text-muted small fst-italic">No requiere acción</span>
                                            
                                        <?php endif; ?>
                                        </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        
                        <tr id="no-results-row" style="display: none;">
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="bi bi-search fs-2 d-block mb-2"></i>
                                No se encontraron asignaciones para la fecha seleccionada.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const dateInput = document.getElementById('searchFechaAsignacion');
        const tableBody = document.getElementById('asignacionesTableBody');
        const allRows = tableBody.getElementsByTagName('tr');
        const noResultsRow = document.getElementById('no-results-row');
        const btnClearDate = document.getElementById('btnClearDate');

        function filterTableByDate() {
            const selectedDate = dateInput.value;
            let visibleRows = 0;

            if (!selectedDate) {
                for (let i = 0; i < allRows.length; i++) {
                    if (allRows[i].id !== 'no-results-row') {
                        allRows[i].style.display = "";
                        if (allRows[i].getElementsByTagName('td').length > 1) visibleRows++;
                    }
                }
                noResultsRow.style.display = "none";
                const noAssignmentsRow = tableBody.querySelector('td[colspan="6"]');
                if (noAssignmentsRow) noAssignmentsRow.parentElement.style.display = (visibleRows > 0) ? "" : "none";
                return;
            }

            for (let i = 0; i < allRows.length; i++) {
                const row = allRows[i];
                if (row.id === 'no-results-row' || row.getElementsByTagName('td').length === 1) {
                    continue;
                }
                
                // Corrección: La celda de fecha es la 3ra <td> (índice 3), no la 2da
                const dateCell = row.getElementsByTagName('td')[3]; 
                if (dateCell) {
                    const rowDate = dateCell.getAttribute('data-fecha-asignacion');
                    if (rowDate === selectedDate) {
                        row.style.display = "";
                        visibleRows++;
                    } else {
                        row.style.display = "none";
                    }
                }
            }

            if (visibleRows === 0 && tableBody.getElementsByTagName('td').length > 1) {
                noResultsRow.style.display = "";
            } else {
                noResultsRow.style.display = "none";
            }
        }
        
        function clearDateFilter() {
            dateInput.value = '';
            filterTableByDate();
        }

        dateInput.addEventListener('change', filterTableByDate);
        btnClearDate.addEventListener('click', clearDateFilter);
    });
</script>