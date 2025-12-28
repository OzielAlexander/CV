<?php 
// views/indicios/index.php (DISEÑO MEJORADO)
// La sesión ya está iniciada por el enrutador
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
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }
    .badge-status-pendiente { background-color: var(--pendiente-light); color: var(--pendiente); }
    .badge-status-finalizado { background-color: var(--finalizado-light); color: var(--finalizado); }
    .badge-status-proceso { background-color: var(--proceso-light); color: var(--proceso); }
    .badge-status-enviado { background-color: var(--enviado-light); color: var(--enviado); }
</style>

<div class="container-fluid px-4 animate-fade-in">

    <div class="mb-3">
         <?php if (isset($_SESSION['mensaje_exito'])): ?> 
             <div class="alert alert-success alert-dismissible fade show" role="alert"> 
                 <i class="bi bi-check-circle-fill me-2"></i> 
                 <?= htmlspecialchars($_SESSION['mensaje_exito']) ?> 
                 <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button> 
             </div> 
             <?php unset($_SESSION['mensaje_exito']); ?> 
         <?php endif; ?>
         <?php if (isset($_SESSION['mensaje_error'])): ?> 
             <div class="alert alert-danger alert-dismissible fade show" role="alert"> 
                 <i class="bi bi-exclamation-triangle-fill me-2"></i> 
                 <?= htmlspecialchars($_SESSION['mensaje_error']) ?> 
                 <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button> 
             </div> 
             <?php unset($_SESSION['mensaje_error']); ?> 
         <?php endif; ?>
    </div>

    <div class="card shadow border-0">
        <div class="card-header card-header-fiscalia text-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0 card-title-fiscalia"><i class="bi bi-box-seam me-2"></i>Listado de Indicios en Bodega</h5>
            <a href="bodegaindex.php?controller=indicios&action=create" class="btn btn-success">
                <i class="bi bi-plus-circle-fill me-1"></i>Registrar Nuevo Indicio
            </a>
        </div>
        <div class="card-body p-3 p-md-4">

            <div class="card filter-card border-0 p-3 mb-3">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4"> 
                        <label for="searchNomenclatura" class="form-label small fw-bold">Buscar por Nomenclatura:</label> 
                        <div class="input-group"> 
                            <span class="input-group-text bg-light border-0"><i class="bi bi-search"></i></span> 
                            <input type="text" class="form-control" id="searchNomenclatura" placeholder="Filtrar por folio..."> 
                        </div> 
                    </div>
                    <div class="col-md-3"> 
                        <label for="searchCarpeta" class="form-label small fw-bold">Buscar por Carpeta Inv.:</label> 
                        <div class="input-group"> 
                            <span class="input-group-text bg-light border-0"><i class="bi bi-folder2-open"></i></span> 
                            <input type="text" class="form-control" id="searchCarpeta" placeholder="Filtrar por carpeta..."> 
                        </div> 
                    </div>
                    <div class="col-md-3"> 
                        <label for="searchFechaRegistro" class="form-label small fw-bold">Buscar por Fecha Reg.:</label> 
                        <div class="input-group"> 
                            <span class="input-group-text bg-light border-0"><i class="bi bi-calendar-date"></i></span> 
                            <input type="date" class="form-control" id="searchFechaRegistro"> 
                        </div> 
                    </div>
                    <div class="col-md-2"> 
                        <button type="button" class="btn btn-secondary w-100" id="btnClearFilters">
                            <i class="bi bi-arrow-clockwise me-1"></i> Limpiar
                        </button> 
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-modern align-middle">
                    <thead class="text-uppercase small">
                        <tr class="text-center">
                            <th>#</th>
                            <th class="text-start">Nomenclatura</th>
                            <th class="text-start">Carpeta Inv.</th> 
                            <th class="text-start">Clasificación</th>
                            <th>Estatus</th>
                            <th>Fecha Reg.</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="indiciosTableBody">
                        <?php if (empty($indicios)): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-5">
                                    <i class="bi bi-archive fs-1 d-block mb-3"></i>
                                    <h5 class="fw-bold">No hay indicios registrados</h5>
                                    <p class="mb-0">Aún no se ha registrado ningún indicio en la bodega.</p>
                                </td>
                            </tr> 
                        <?php else: ?>
                            <?php foreach ($indicios as $i => $indicio): ?>
                                <tr class="animate-slide-in-up" style="animation-delay: <?= $i * 50 ?>ms;">
                                    <td class="text-center fw-bold text-primary"><?= htmlspecialchars($indicio['id_indicio']) ?></td>
                                    <td class="text-start">
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($indicio['nomenclatura']) ?></div>
                                        <div class="small text-muted">Folio Of: <?= htmlspecialchars($indicio['folio_oficialia'] ?? '-') ?></div>
                                    </td>
                                    <td class="text-start"><?= htmlspecialchars($indicio['carpeta_investigacion']) ?></td> 
                                    <td class="text-start"><?= htmlspecialchars($indicio['nombre_tipo_indicio']) ?></td>
                                    <td class="text-center">
                                        <span class="badge-pill-status badge-status-proceso">
                                            <?= htmlspecialchars($indicio['nombre_estatus']) ?>
                                        </span>
                                    </td>
                                    <td class="text-center small" data-fecha-registro="<?= htmlspecialchars(date('Y-m-d', strtotime($indicio['fecha_hora_registro']))) ?>">
                                        <?= htmlspecialchars(date('d/m/Y H:i', strtotime($indicio['fecha_hora_registro']))) ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group" aria-label="Acciones Indicio">
                                             <a href="bodegaindex.php?controller=indicios&action=trazabilidad&id=<?= $indicio['id_indicio'] ?>" class="btn btn-outline-info" title="Ver Trazabilidad">
                                                <i class="bi bi-diagram-3-fill"></i>
                                            </a>
                                            <a href="bodegaindex.php?controller=indicios&action=edit&id=<?= $indicio['id_indicio'] ?>" class="btn btn-outline-primary" title="Editar Indicio">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <a href="bodegaindex.php?controller=indicios&action=delete&id=<?= $indicio['id_indicio'] ?>" class="btn btn-outline-danger" title="Eliminar Indicio" onclick="return confirm('¿Estás seguro de que deseas eliminar este indicio? Esta acción no se puede deshacer.');">
                                                <i class="bi bi-trash-fill"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        <tr id="no-results-row" style="display: none;">
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="bi bi-search fs-1 d-block mb-3"></i>
                                <h5 class="fw-bold">Sin resultados</h5>
                                <p class="mb-0">No se encontraron indicios que coincidan con los filtros.</p>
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
    const searchNomen = document.getElementById('searchNomenclatura'); 
    const searchCarpeta = document.getElementById('searchCarpeta'); 
    const searchDate = document.getElementById('searchFechaRegistro');
    const tableBody = document.getElementById('indiciosTableBody');
    const allRows = tableBody.getElementsByTagName('tr');
    const noResultsRow = document.getElementById('no-results-row');
    const btnClear = document.getElementById('btnClearFilters');

    function filterTable() {
        const filterNomen = searchNomen.value.toUpperCase(); 
        const filterCarpeta = searchCarpeta.value.toUpperCase(); 
        const selectedDate = searchDate.value;
        let visibleRows = 0;

        for (let i = 0; i < allRows.length; i++) {
            const row = allRows[i];
            if (row.id === 'no-results-row' || (row.getElementsByTagName('td').length === 1 && row.getAttribute('colspan') === '7')) {
                 continue;
            }

            const nomenCell = row.cells[1];   // Celda Nomenclatura
            const carpetaCell = row.cells[2]; // Celda Carpeta Inv.
            const dateCell = row.cells[5];    // Celda Fecha Reg.

            if (nomenCell && carpetaCell && dateCell) {
                const textNomen = (nomenCell.textContent || nomenCell.innerText).toUpperCase();
                const textCarpeta = (carpetaCell.textContent || carpetaCell.innerText).toUpperCase(); 
                const rowDate = dateCell.getAttribute('data-fecha-registro');
                const matchesNomen = textNomen.includes(filterNomen);
                const matchesCarpeta = textCarpeta.includes(filterCarpeta); 
                const matchesDate = (!selectedDate || rowDate === selectedDate); 

                if (matchesNomen && matchesCarpeta && matchesDate) { 
                    row.style.display = "";
                    visibleRows++;
                } else {
                    row.style.display = "none";
                }
            }
        }
        
        const tablaEstabaVacia = tableBody.querySelector('td[colspan="7"]') !== null && visibleRows === 0;
        noResultsRow.style.display = (visibleRows === 0 && !tablaEstabaVacia) ? "" : "none";
    }
    
    function clearFilters() {
        searchNomen.value = ''; 
        searchCarpeta.value = ''; 
        searchDate.value = '';
        filterTable();
    }

    searchNomen.addEventListener('keyup', filterTable); 
    searchCarpeta.addEventListener('keyup', filterTable); 
    searchDate.addEventListener('change', filterTable);
    btnClear.addEventListener('click', clearFilters);
});
</script>