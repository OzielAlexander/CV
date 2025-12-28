<?php
// views/bitacora/index.php

// Valores actuales de los filtros (para mantenerlos en los campos)
$filtro_usuario = $_GET['id_personal'] ?? '';
$filtro_modulo = $_GET['modulo'] ?? '';
$filtro_inicio = $_GET['fecha_inicio'] ?? '';
$filtro_fin = $_GET['fecha_fin'] ?? '';

// ⭐️ CORRECCIÓN 1: Forzar el controlador en los enlaces de paginación
$query_params = $filtros_activos; // $filtros_activos viene del Controller
$query_params['controller'] = 'bitacora'; // <-- ¡ESTA ES LA CORRECCIÓN!
unset($query_params['page']); // Quitamos 'page' para añadirlo limpiamente
$query_string = http_build_query($query_params) . '&';

?>

<style>
    /* (Pego los estilos mejorados de tu solicitud anterior) */
    :root {
        --fiscalia-blue: #202A44;
        --fiscalia-light-blue: #274CBC;
        --fiscalia-gray: #878B8F;
    }
    .card-header-fiscalia {
        background: linear-gradient(135deg, var(--fiscalia-blue) 0%, var(--fiscalia-light-blue) 100%);
        border-bottom: 4px solid var(--fiscalia-blue);
    }
    .card-title-fiscalia {
        font-weight: 600;
    }
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    @keyframes slideInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in { animation: fadeIn 0.4s ease-out; }
    .animate-slide-in-up { animation: slideInUp 0.5s ease-out forwards; opacity: 0; }
    @keyframes pulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.7; transform: scale(1.1); }
    }
    .realtime-indicator-live { animation: pulse 2s infinite ease-in-out; }
    @keyframes newRowFadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .animate-new-row { animation: newRowFadeIn 0.4s ease-out forwards; opacity: 0; }
    .table-modern { border-collapse: separate; border-spacing: 0 8px; }
    .table-modern thead th { background-color: #f8f9fa; color: var(--fiscalia-blue); border: 0; border-bottom: 2px solid #dee2e6; font-weight: 600; text-transform: uppercase; font-size: 0.8rem; }
    .table-modern thead th:first-child { border-radius: 8px 0 0 8px; }
    .table-modern thead th:last-child { border-radius: 0 8px 8px 0; }
    .table-modern tbody tr { background-color: #fff; box-shadow: 0 2px 8px rgba(0,0,0,0.04); border-radius: 8px; }
    .table-modern tbody tr:hover { transform: translateY(-2px); box-shadow: 0 5px 12px rgba(0,0,0,0.08); }
    .table-modern tbody td { padding: 0.8rem 1rem; vertical-align: middle; border: 0; border-top: 1px solid #eee; border-bottom: 1px solid #eee; }
    .table-modern tbody tr td:first-child { border-left: 1px solid #eee; border-radius: 8px 0 0 8px; }
    .table-modern tbody tr td:last-child { border-right: 1px solid #eee; border-radius: 0 8px 8px 0; }
    
    /* ⭐️ Estilos para paginación */
    .pagination .page-item .page-link {
        color: var(--fiscalia-blue);
    }
    .pagination .page-item.active .page-link {
        background-color: var(--fiscalia-blue);
        border-color: var(--fiscalia-blue);
        color: #fff;
    }
    .pagination .page-item.disabled .page-link {
        color: #6c757d;
    }
    .pagination .page-item.disabled span.page-link { /* Estilo para los '...' */
        background-color: transparent;
        border: none;
    }
</style>

<div class="container-fluid px-4 animate-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="mt-4 mb-0 h2">Bitácora de Acciones del Sistema</h1>
        <div class="d-flex align-items-center">
            <i class="bi bi-broadcast fs-4 me-2 text-success realtime-indicator-live" id="realtime-indicator"></i>
            <span class="text-muted" id="realtime-status">Actualizando en tiempo real...</span>
        </div>
    </div>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Bitácora</li>
    </ol>

    <div class="card shadow-sm mb-4 animate-slide-in-up" style="animation-delay: 100ms;">
        <div class="card-header card-header-fiscalia text-white">
            <i class="bi bi-filter me-1"></i>
            Filtros de Búsqueda
        </div>
        <div class="card-body" style="background-color: #f8f9fa;">
            <form id="filter-form" action="index.php" method="GET">
                <input type="hidden" name="controller" value="bitacora">
                
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="id_personal" class="form-label fw-bold">Usuario</label>
                        <select name="id_personal" id="id_personal" class="form-select">
                            <option value="">-- Todos los Usuarios --</option>
                            <?php foreach ($usuarios as $usuario): ?>
                                <option value="<?php echo htmlspecialchars($usuario['id_personal']); ?>" 
                                        <?php echo ($filtro_usuario == $usuario['id_personal']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($usuario['nombre_usuario']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="modulo" class="form-label fw-bold">Módulo</label>
                        <select name="modulo" id="modulo" class="form-select">
                            <option value="">-- Todos los Módulos --</option>
                            <?php foreach ($modulos as $mod): ?>
                                <option value="<?php echo htmlspecialchars($mod['modulo']); ?>"
                                        <?php echo ($filtro_modulo == $mod['modulo']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($mod['modulo']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="fecha_inicio" class="form-label fw-bold">Fecha Inicio</label>
                        <input type="date" name="fecha_inicio" id="fecha_inicio" class="form-control" value="<?php echo htmlspecialchars($filtro_inicio); ?>">
                    </div>
                    <div class="col-md-2">
                        <label for="fecha_fin" class="form-label fw-bold">Fecha Fin</label>
                        <input type="date" name="fecha_fin" id="fecha_fin" class="form-control" value="<?php echo htmlspecialchars($filtro_fin); ?>">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100 me-2"><i class="bi bi-search"></i> Filtrar</button>
                        <a href="index.php?controller=bitacora" class="btn btn-outline-secondary w-100"><i class="bi bi-x-lg"></i></a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm animate-slide-in-up" style="animation-delay: 200ms;">
        <div class="card-header card-header-fiscalia text-white">
            <i class="bi bi-list-ul me-1"></i>
            Mostrando registros <?php echo $offset + 1; ?> a <?php echo min($offset + $registros_por_pagina, $total_registros); ?> de <?php echo $total_registros; ?>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-modern align-middle">
                    <thead class="table-light text-uppercase small">
                        <tr>
                            <th>Fecha y Hora</th>
                            <th>Usuario</th>
                            <th>Módulo</th>
                            <th>Acción</th>
                            <th>Descripción Detallada</th>
                        </tr>
                    </thead>
                    <tbody id="bitacora-table-body">
                        <?php if (empty($logs)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted">No se encontraron registros con los filtros aplicados.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($logs as $log): ?>
                                <tr>
                                    <td class="text-nowrap"><?php echo htmlspecialchars($log['fecha_hora']); ?></td>
                                    <td class="text-nowrap"><?php echo htmlspecialchars($log['nombre_usuario']); ?></td>
                                    <td class="text-nowrap"><?php echo htmlspecialchars($log['modulo']); ?></td>
                                    <td><?php echo htmlspecialchars($log['accion']); ?></td>
                                    <td><?php echo htmlspecialchars($log['descripcion_detalle']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($total_paginas > 1): ?>
            <nav aria-label="Navegación de la bitácora" class="mt-3">
                <ul class="pagination justify-content-end">
                    
                    <li class="page-item <?php echo ($pagina_actual <= 1) ? 'disabled' : ''; ?>">
                        <a class="page-link" href="index.php?<?php echo $query_string; ?>page=<?php echo $pagina_actual - 1; ?>">
                            &laquo; Anterior
                        </a>
                    </li>
                    
                    <?php
                        // Lógica para mostrar solo 5 botones de página
                        $rango = 2; // Botones a cada lado del actual
                        $inicio = max(1, $pagina_actual - $rango);
                        $fin = min($total_paginas, $pagina_actual + $rango);

                        if ($pagina_actual + $rango > $total_paginas) {
                            $inicio = max(1, $total_paginas - ($rango * 2));
                        }
                        if ($pagina_actual - $rango < 1) {
                            $fin = min($total_paginas, 1 + ($rango * 2));
                        }

                        // Elipsis al inicio
                        if ($inicio > 1) {
                            echo '<li class="page-item"><a class="page-link" href="index.php?' . $query_string . 'page=1">1</a></li>';
                            if ($inicio > 2) {
                                echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                            }
                        }

                        // Botones de Página
                        for ($i = $inicio; $i <= $fin; $i++):
                    ?>
                        <li class="page-item <?php echo ($i == $pagina_actual) ? 'active' : ''; ?>">
                            <a class="page-link" href="index.php?<?php echo $query_string; ?>page=<?php echo $i; ?>">
                                <?php echo $i; ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                    
                    <?php
                        // Elipsis al final
                        if ($fin < $total_paginas) {
                            if ($fin < $total_paginas - 1) {
                                echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                            }
                            echo '<li class="page-item"><a class="page-link" href="index.php?' . $query_string . 'page=' . $total_paginas . '">' . $total_paginas . '</a></li>';
                        }
                    ?>

                    <li class="page-item <?php echo ($pagina_actual >= $total_paginas) ? 'disabled' : ''; ?>">
                        <a class="page-link" href="index.php?<?php echo $query_string; ?>page=<?php echo $pagina_actual + 1; ?>">
                            Siguiente &raquo;
                        </a>
                    </li>
                    
                </ul>
            </nav>
            <?php endif; ?>
            </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    
    const tableBody = document.getElementById('bitacora-table-body');
    const statusIndicator = document.getElementById('realtime-indicator');
    const statusText = document.getElementById('realtime-status');
    let updateInterval;

    // Función para actualizar la tabla con nuevos datos
    function renderTable(logs) {
        tableBody.innerHTML = ''; // Limpiar tabla
        
        if (!logs || logs.length === 0) {
            const params = new URLSearchParams(window.location.search);
            if (params.get('page') && params.get('page') > '1') {
                 tableBody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">No hay registros en esta página.</td></tr>';
            } else {
                 tableBody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">No se encontraron registros.</td></tr>';
            }
            return;
        }

        logs.forEach((log, index) => {
            const row = tableBody.insertRow();
            row.className = 'animate-new-row';
            row.style.animationDelay = `${index * 50}ms`; 

            row.innerHTML = `
                <td class="text-nowrap">${escapeHTML(log.fecha_hora)}</td>
                <td class="text-nowrap">${escapeHTML(log.nombre_usuario)}</td>
                <td class="text-nowrap">${escapeHTML(log.modulo)}</td>
                <td>${escapeHTML(log.accion)}</td>
                <td>${escapeHTML(log.descripcion_detalle)}</td>
            `;
        });
    }

    function escapeHTML(str) {
        if (str === null || str === undefined) return '';
        return str.toString()
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function fetchLogs() {
        const currentParams = new URLSearchParams(window.location.search);
        
        const isOnFirstPage = (currentParams.get('page') || '1') === '1';
        const hasDateFilter = currentParams.get('fecha_inicio') || currentParams.get('fecha_fin');
        
        if (!isOnFirstPage || hasDateFilter) {
            statusText.textContent = 'Actualización en pausa (vista paginada o filtrada)';
            statusIndicator.classList.remove('text-success', 'realtime-indicator-live');
            statusIndicator.classList.add('text-muted');
            clearInterval(updateInterval); // Detener el intervalo
            return; // No hacer fetch
        }
        
        currentParams.set('action', 'get_logs_ajax');
        
        statusIndicator.classList.add('bi-broadcast-pin');
        statusIndicator.classList.remove('realtime-indicator-live');
        statusText.textContent = 'Actualizando...';

        fetch('index.php?' + currentParams.toString(), {
            headers: {
                'X-Requested-With': 'xmlhttprequest' // Asegurarse que se marque como AJAX
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Error de red al actualizar la bitácora.');
            }
            // ⭐️ NUEVO: Chequear si la respuesta es JSON
            const contentType = response.headers.get("content-type");
            if (contentType && contentType.indexOf("application/json") !== -1) {
                return response.json();
            } else {
                throw new Error('La respuesta no es JSON. Posiblemente un error de PHP.');
            }
        })
        .then(data => {
            renderTable(data);
            
            statusIndicator.classList.remove('bi-broadcast-pin');
            statusIndicator.classList.add('realtime-indicator-live');
            statusText.textContent = 'Actualizado';
            
            setTimeout(() => {
                statusText.textContent = 'Actualizando en tiempo real...';
            }, 1500);
        })
        .catch(error => {
            console.error('Error en fetchLogs:', error);
            statusText.textContent = 'Error de conexión';
            statusIndicator.classList.remove('text-success', 'bi-broadcast-pin', 'realtime-indicator-live');
            statusIndicator.classList.add('text-danger');
            clearInterval(updateInterval); // Detener si hay un error
        });
    }

    // Iniciar el intervalo de actualización
    updateInterval = setInterval(fetchLogs, 15000); // 15000 ms = 15 segundos
    
    // Detener la actualización si el usuario usa la paginación
    document.querySelectorAll('.pagination .page-link').forEach(link => {
        link.addEventListener('click', function() {
            clearInterval(updateInterval);
        });
    });
});
</script>