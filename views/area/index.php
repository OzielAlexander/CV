<?php
// views/area/index.php
// DISEÑO PREMIUM - Gestión de Áreas
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Áreas Periciales</title>
    <style>
        :root {
            --fiscalia-blue: #202A44;
            --fiscalia-light-blue: #274CBC;
        }

        /* Estilos del Acordeón Premium */
        .accordion-item {
            border: none;
            border-radius: 12px !important;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
            margin-bottom: 1rem;
            overflow: hidden;
            transition: box-shadow 0.3s ease;
        }

        .accordion-item:hover {
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .accordion-button {
            font-weight: 600;
            color: var(--fiscalia-blue);
            background-color: #fff;
            padding: 1.25rem;
            border-radius: 12px !important;
        }

        .accordion-button:not(.collapsed) {
            color: var(--fiscalia-light-blue);
            background-color: #f8f9fa;
            box-shadow: none;
            border-bottom-left-radius: 0 !important;
            border-bottom-right-radius: 0 !important;
        }

        .accordion-button:focus {
            box-shadow: none;
            border-color: rgba(0, 0, 0, .125);
        }

        /* Badges Modernos */
        .badge-soft-success {
            background-color: rgba(25, 135, 84, 0.1);
            color: #198754;
            border: 1px solid rgba(25, 135, 84, 0.2);
        }

        .badge-soft-danger {
            background-color: rgba(220, 53, 69, 0.1);
            color: #dc3545;
            border: 1px solid rgba(220, 53, 69, 0.2);
        }

        /* Tablas internas */
        .table-card-header {
            background-color: var(--fiscalia-blue);
            color: white;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 0.75rem 1rem;
        }

        /* Animaciones */
        .animate-fade-in {
            animation: fadeIn 0.5s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        /* ESTILOS FORZADOS PARA ACORDEÓN DE ÁREAS/SERVICIOS */
        #serviciosAccordion .accordion-button {
            background: linear-gradient(135deg, var(--fiscalia-blue, #202A44) 0%, var(--fiscalia-light-blue, #274CBC) 100%) !important;
            color: white !important;
            font-weight: 600 !important;
            border: 1px solid var(--fiscalia-blue, #202A44) !important;
            border-radius: 8px !important;
            margin-bottom: 5px !important;
            transition: all 0.3s ease !important;
        }

        /* FORZAR TODO EL TEXTO A BLANCO */
        #serviciosAccordion .accordion-button,
        #serviciosAccordion .accordion-button *,
        #serviciosAccordion .accordion-button span,
        #serviciosAccordion .accordion-button div,
        #serviciosAccordion .accordion-button .text-dark,
        #serviciosAccordion .accordion-button .fw-medium,
        #serviciosAccordion .accordion-button .badge,
        #serviciosAccordion .accordion-button .text-muted,
        #serviciosAccordion .accordion-button .small {
            color: white !important;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2) !important;
        }

        /* Badges dentro del acordeón - versión clara */
        #serviciosAccordion .accordion-button .badge.bg-secondary {
            background-color: rgba(255, 255, 255, 0.25) !important;
            border: 1px solid rgba(255, 255, 255, 0.4) !important;
            color: white !important;
            backdrop-filter: blur(5px) !important;
        }

        #serviciosAccordion .accordion-button .badge.badge-soft-success {
            background-color: rgba(25, 135, 84, 0.3) !important;
            border: 1px solid rgba(25, 135, 84, 0.5) !important;
            color: white !important;
        }

        #serviciosAccordion .accordion-button .badge.badge-soft-danger {
            background-color: rgba(220, 53, 69, 0.3) !important;
            border: 1px solid rgba(220, 53, 69, 0.5) !important;
            color: white !important;
        }

        /* Cuando está expandido */
        #serviciosAccordion .accordion-button:not(.collapsed) {
            background: var(--fiscalia-light-blue, #274CBC) !important;
            color: white !important;
            border-color: var(--fiscalia-light-blue, #274CBC) !important;
            box-shadow: 0 2px 8px rgba(39, 76, 188, 0.2) !important;
        }

        #serviciosAccordion .accordion-button:not(.collapsed),
        #serviciosAccordion .accordion-button:not(.collapsed) *,
        #serviciosAccordion .accordion-button:not(.collapsed) span,
        #serviciosAccordion .accordion-button:not(.collapsed) div,
        #serviciosAccordion .accordion-button:not(.collapsed) .text-dark,
        #serviciosAccordion .accordion-button:not(.collapsed) .fw-medium,
        #serviciosAccordion .accordion-button:not(.collapsed) .badge,
        #serviciosAccordion .accordion-button:not(.collapsed) .text-muted,
        #serviciosAccordion .accordion-button:not(.collapsed) .small {
            color: white !important;
        }

        /* Hover states */
        #serviciosAccordion .accordion-button:hover:not(.collapsed) {
            background: #2a5bd7 !important;
            border-color: #2a5bd7 !important;
        }

        #serviciosAccordion .accordion-button:hover {
            background: linear-gradient(135deg, var(--fiscalia-light-blue, #274CBC) 0%, #2a5bd7 100%) !important;
            color: white !important;
            border-color: var(--fiscalia-light-blue, #274CBC) !important;
        }

        #serviciosAccordion .accordion-button:hover * {
            color: white !important;
        }

        /* Focus state */
        #serviciosAccordion .accordion-button:focus {
            box-shadow: 0 0 0 0.25rem rgba(39, 76, 188, 0.25) !important;
            border-color: var(--fiscalia-light-blue, #274CBC) !important;
        }

        /* Body del acordeón */
        #serviciosAccordion .accordion-body {
            background-color: white !important;
            border-left: 3px solid var(--fiscalia-light-blue, #274CBC) !important;
            border-right: 1px solid #dee2e6 !important;
            border-bottom: 1px solid #dee2e6 !important;
            border-radius: 0 0 8px 8px !important;
            margin-top: -5px !important;
        }

        #serviciosAccordion .accordion-item {
            border: none !important;
            margin-bottom: 10px !important;
        }

        /* Icono del acordeón - FORZAR BLANCO */
        #serviciosAccordion .accordion-button::after {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='white'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e") !important;
            filter: drop-shadow(0 1px 1px rgba(0, 0, 0, 0.2)) !important;
        }

        #serviciosAccordion .accordion-button:not(.collapsed)::after {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='white'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e") !important;
        }
    </style>
</head>

<body>
    <div class="container-fluid px-4 animate-fade-in">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 mb-4 gap-3">
            <div>
                <h1 class="h3 fw-bold text-primary mb-0">
                    <i class="bi bi-building-fill me-2"></i>Gestión de Áreas de Atención
                </h1>
                <p class="text-muted small mb-0">Administración de oficinas, recepciones y bodegas periciales.</p>
            </div>

            <div class="d-flex gap-2">
                <a href="index.php?controller=home" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Volver
                </a>
                <button type="button" class="btn btn-success shadow-sm" data-bs-toggle="modal" data-bs-target="#createServicioModal">
                    <i class="bi bi-plus-circle me-1"></i> Nueva Oficina
                </button>
            </div>
        </div>

        <div class="accordion" id="serviciosAccordion">
            <?php if (empty($servicios)): ?>
                <div class="card border-0 shadow-sm py-5">
                    <div class="card-body text-center text-muted">
                        <i class="bi bi-building-exclamation fs-1 d-block mb-3 opacity-50"></i>
                        <h5>No hay oficinas registradas</h5>
                        <p class="small">Utiliza el botón "Nueva Oficina" para comenzar.</p>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($servicios as $s):
                    $servicioId = $s['id_servicio'];  // ← Corregido
                    $recepcionistas_asignados = $this->areaModel->getRecepcionistasByServicio($servicioId);
                    $bodegueros_asignados = $this->areaModel->getBodeguerosByServicio($servicioId);

                    $isActive = ($s['estatus'] ?? 0) == 1;  // ← Corregido
                    $estatusClase = $isActive ? 'badge-soft-success' : 'badge-soft-danger';
                    $estatusTexto = $isActive ? 'Activa' : 'Inactiva';

                    $accionClaseBoton = $isActive ? 'btn-outline-danger' : 'btn-outline-success';
                    $accionTexto = $isActive ? 'Desactivar' : 'Activar';
                    $iconoAccion = $isActive ? 'bi-slash-circle' : 'bi-check-circle';
                ?>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading-<?= $servicioId ?>">
                            <button class="accordion-button collapsed d-flex align-items-center gap-3" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-<?= $servicioId ?>" aria-expanded="false">
                                <div class="d-flex align-items-center gap-2 flex-grow-1">
                                    <span class="badge bg-secondary bg-opacity-10 text-dark border"><?= htmlspecialchars($s['clave']) ?></span>
                                    <span class="text-dark"><?= htmlspecialchars($s['nombre_servicio']) ?></span>
                                </div>
                                <span class="badge <?= $estatusClase ?> rounded-pill px-3"><?= $estatusTexto ?></span>
                            </button>
                        </h2>

                        <div id="collapse-<?= $servicioId ?>" class="accordion-collapse collapse" aria-labelledby="heading-<?= $servicioId ?>" data-bs-parent="#serviciosAccordion">
                            <div class="accordion-body bg-white">

                                <div class="row align-items-center mb-4 border-bottom pb-3">
                                    <div class="col-md-8">
                                        <div class="d-flex gap-4 text-muted small">
                                            <div><i class="bi bi-geo-alt me-1"></i><strong>Ubicación:</strong> <?= htmlspecialchars($s['nombre_localidad'] . ', ' . $s['nombre_municipio']) ?></div>
                                            <div><i class="bi bi-map me-1"></i><strong>Región:</strong> <?= htmlspecialchars($s['nombre_region']) ?></div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-end">
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-pencil me-1"></i> Editar
                                            </button>

                                            <button type="button" class="btn btn-sm <?= $accionClaseBoton ?>" onclick="toggleServicioStatus(<?= $servicioId ?>, <?= $s['estatus'] ?>)">
                                                <i class="bi <?= $iconoAccion ?> me-1"></i> <?= $accionTexto ?>
                                            </button>

                                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#assignPersonalModal"
                                                data-servicio-id="<?= $servicioId ?>"
                                                data-servicio-nombre="<?= htmlspecialchars($s['nombre_servicio']) ?>">
                                                <i class="bi bi-person-plus-fill me-1"></i> Asignar Personal
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="card border shadow-none">
                                    <div class="card-header bg-light border-bottom-0 p-2">
                                        <ul class="nav nav-pills card-header-pills" role="tablist">
                                            <li class="nav-item">
                                                <button class="nav-link active btn-sm" data-bs-toggle="tab" data-bs-target="#tab-recep-<?= $servicioId ?>">
                                                    <i class="bi bi-headset me-1"></i> Recepcionistas <span class="badge bg-white text-primary ms-1 border"><?= count($recepcionistas_asignados) ?></span>
                                                </button>
                                            </li>
                                            <li class="nav-item">
                                                <button class="nav-link btn-sm" data-bs-toggle="tab" data-bs-target="#tab-bodega-<?= $servicioId ?>">
                                                    <i class="bi bi-box-seam me-1"></i> Bodega <span class="badge bg-white text-primary ms-1 border"><?= count($bodegueros_asignados) ?></span>
                                                </button>
                                            </li>
                                        </ul>
                                    </div>

                                    <div class="card-body p-0">
                                        <div class="tab-content">

                                            <!-- PESTAÑA RECEPCIONISTAS -->
                                            <div class="tab-pane fade show active" id="tab-recep-<?= $servicioId ?>" role="tabpanel">
                                                <?php if (!empty($recepcionistas_asignados)): ?>
                                                    <div class="table-responsive">
                                                        <table class="table table-hover align-middle mb-0">
                                                            <thead class="bg-light text-uppercase small text-muted">
                                                                <tr>
                                                                    <th class="ps-4">N° Empleado</th>
                                                                    <th>Nombre</th>
                                                                    <th class="text-center">Estatus</th>
                                                                    <th class="text-end pe-4">Acciones</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php foreach ($recepcionistas_asignados as $ra):
                                                                    $r_isActive = ($ra['estatus'] ?? 0) == 1;
                                                                    $r_badge = $r_isActive ? 'badge-soft-success' : 'badge-soft-danger';
                                                                    $r_text = $r_isActive ? 'ACTIVO' : 'INACTIVO';
                                                                    $r_btnClass = $r_isActive ? 'text-danger' : 'text-success';
                                                                    $r_btnIcon = $r_isActive ? 'bi-toggle-on fs-5' : 'bi-toggle-off fs-5 opacity-50';
                                                                    $r_title = $r_isActive ? 'Desactivar' : 'Activar';
                                                                ?>
                                                                    <tr>
                                                                        <td class="ps-4 fw-medium"><?= htmlspecialchars($ra['num_empleado']) ?></td>
                                                                        <td><?= htmlspecialchars($ra['nombre_completo']) ?></td>
                                                                        <td class="text-center">
                                                                            <span class="badge <?= $r_badge ?> rounded-pill"><?= $r_text ?></span>
                                                                        </td>
                                                                        <td class="text-end pe-4">
                                                                            <button class="btn btn-link p-0 <?= $r_btnClass ?>"
                                                                                onclick="toggleRecepcionistaStatus(<?= $ra['id_conexion'] ?>, <?= $ra['estatus'] ?>)"
                                                                                title="<?= $r_title ?> Acceso">
                                                                                <i class="bi <?= $r_btnIcon ?>"></i>
                                                                            </button>
                                                                        </td>
                                                                    </tr>
                                                                <?php endforeach; ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                <?php else: ?>
                                                    <div class="text-center py-4 text-muted small">
                                                        <i class="bi bi-people opacity-50 d-block fs-4 mb-1"></i>
                                                        No hay recepcionistas asignados.
                                                    </div>
                                                <?php endif; ?>
                                            </div>

                                            <!-- PESTAÑA BODEGUEROS (lo mismo, corregido) -->
                                            <div class="tab-pane fade" id="tab-bodega-<?= $servicioId ?>" role="tabpanel">
                                                <?php if (!empty($bodegueros_asignados)): ?>
                                                    <div class="table-responsive">
                                                        <table class="table table-hover align-middle mb-0">
                                                            <thead class="bg-light text-uppercase small text-muted">
                                                                <tr>
                                                                    <th class="ps-4">N° Empleado</th>
                                                                    <th>Nombre</th>
                                                                    <th class="text-center">Estatus</th>
                                                                    <th class="text-end pe-4">Acciones</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php foreach ($bodegueros_asignados as $ba):
                                                                    $b_isActive = ($ba['estatus'] ?? 0) == 1;
                                                                    $b_badge = $b_isActive ? 'badge-soft-success' : 'badge-soft-danger';
                                                                    $b_text = $b_isActive ? 'ACTIVO' : 'INACTIVO';
                                                                    $b_btnClass = $b_isActive ? 'text-danger' : 'text-success';
                                                                    $b_btnIcon = $b_isActive ? 'bi-toggle-on fs-5' : 'bi-toggle-off fs-5 opacity-50';
                                                                    $b_title = $b_isActive ? 'Desactivar' : 'Activar';
                                                                ?>
                                                                    <tr>
                                                                        <td class="ps-4 fw-medium"><?= htmlspecialchars($ba['num_empleado']) ?></td>
                                                                        <td><?= htmlspecialchars($ba['nombre_completo']) ?></td>
                                                                        <td class="text-center">
                                                                            <span class="badge <?= $b_badge ?> rounded-pill"><?= $b_text ?></span>
                                                                        </td>
                                                                        <td class="text-end pe-4">
                                                                            <button class="btn btn-link p-0 <?= $b_btnClass ?>"
                                                                                onclick="toggleBodegueroStatus(<?= $ba['id_bodega_conexion'] ?>, <?= $ba['estatus'] ?>)"
                                                                                title="<?= $b_title ?> Acceso">
                                                                                <i class="bi <?= $b_btnIcon ?>"></i>
                                                                            </button>
                                                                        </td>
                                                                    </tr>
                                                                <?php endforeach; ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                <?php else: ?>
                                                    <div class="text-center py-4 text-muted small">
                                                        <i class="bi bi-box-seam opacity-50 d-block fs-4 mb-1"></i>
                                                        No hay personal de bodega asignado.
                                                    </div>
                                                <?php endif; ?>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <?php include 'area_modal.php'; ?>
    <?php include 'asignacion_modal.php'; ?>

    <script>
        // Función auxiliar para construir el HTML de la tabla de asignados (para AJAX)
        function buildAssignmentTableHTML(personalList, isRecepcion) {
            if (personalList.length === 0) {
                const icon = isRecepcion ? 'bi-people' : 'bi-box-seam';
                const text = isRecepcion ? 'recepcionistas' : 'personal de bodega';
                return `
                    <div class="text-center py-4 text-muted small">
                        <i class="bi ${icon} opacity-50 d-block fs-4 mb-1"></i>
                        No hay ${text} asignados.
                    </div>`;
            }

            let tableHTML = `
                <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-uppercase small text-muted">
                        <tr>
                            <th class="ps-4">N° Empleado</th>
                            <th>Nombre</th>
                            <th class="text-center">Estatus</th>
                            <th class="text-end pe-4">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
            `;

            personalList.forEach(ra => {
                const isActive = ra.estatus == 1;
                const badgeClass = isActive ? 'badge-soft-success' : 'badge-soft-danger';
                const statusText = isActive ? 'ACTIVO' : 'INACTIVO';
                const btnClass = isActive ? 'text-danger' : 'text-success';
                const btnIcon = isActive ? 'bi-toggle-on fs-5' : 'bi-toggle-off fs-5 opacity-50';
                const title = isActive ? 'Desactivar' : 'Activar';

                // Detectar si es conexión de recepción o bodega
                const id_conexion = ra.id_conexion || ra.id_bodega_conexion;
                const toggleFunc = isRecepcion ? 'toggleRecepcionistaStatus' : 'toggleBodegueroStatus';

                tableHTML += `
                    <tr>
                        <td class="ps-4 fw-medium">${ra.num_empleado}</td>
                        <td>${ra.nombre_completo}</td>
                        <td class="text-center"><span class="badge ${badgeClass} rounded-pill">${statusText}</span></td>
                        <td class="text-end pe-4">
                            <button class="btn btn-link p-0 ${btnClass}" 
                                onclick="${toggleFunc}(${id_conexion}, ${ra.estatus})"
                                title="${title} Acceso">
                                <i class="bi ${btnIcon}"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });

            tableHTML += `</tbody></table></div>`;
            return tableHTML;
        }

        // Función para cargar datos dinámicos
        function loadAssignmentData(servicioId) {
            const url = `index.php?controller=area&action=get_assignment_data&id_servicio=${servicioId}`;

            // Mostrar estado de carga
            document.getElementById('recepcionistas-asignados-table').innerHTML = '<div class="text-center py-3"><span class="spinner-border spinner-border-sm text-primary"></span></div>';
            document.getElementById('bodegueros-asignados-table').innerHTML = '<div class="text-center py-3"><span class="spinner-border spinner-border-sm text-primary"></span></div>';

            fetch(url)
                .then(response => {
                    if (!response.ok) throw new Error('Error: ' + response.status);
                    return response.json();
                })
                .then(data => {
                    const selectR = document.querySelector('#formRecepcion select[name="id_personal"]');
                    const selectB = document.querySelector('#formBodega select[name="id_personal"]');

                    const fillSelect = (select, list) => {
                        let options = '<option value="">Seleccione Personal Activo</option>';
                        list.forEach(p => {
                            options += `<option value="${p.id_personal}">${p.nombre_completo}</option>`;
                        });
                        select.innerHTML = options;
                    };

                    if (selectR) fillSelect(selectR, data.recepcionistas_disp);
                    if (selectB) fillSelect(selectB, data.bodegueros_disp);

                    document.getElementById('recepcionistas-asignados-table').innerHTML = buildAssignmentTableHTML(data.recepcionistas_asignados, true);
                    document.getElementById('bodegueros-asignados-table').innerHTML = buildAssignmentTableHTML(data.bodegueros_asignados, false);
                })
                .catch(error => {
                    console.error(error);
                    const errMsg = '<p class="text-danger small text-center py-3"><i class="bi bi-exclamation-circle me-1"></i> Error al cargar datos.</p>';
                    document.getElementById('recepcionistas-asignados-table').innerHTML = errMsg;
                    document.getElementById('bodegueros-asignados-table').innerHTML = errMsg;
                });
        }

        // Funciones de Toggle (POST)
        function toggleRecepcionistaStatus(id_conexion, currentStatus) {
            if (confirm(`¿Confirma ${currentStatus == 1 ? 'desactivar' : 'activar'} el acceso?`)) {
                postAction('index.php?controller=area', {
                    action: 'toggle_recepcionista_status',
                    id_conexion: id_conexion,
                    estatus: currentStatus
                });
            }
        }

        function toggleBodegueroStatus(id_bodega_conexion, currentStatus) {
            if (confirm(`¿Confirma ${currentStatus == 1 ? 'desactivar' : 'activar'} el acceso?`)) {
                postAction('index.php?controller=area', {
                    action: 'toggle_bodeguero_status',
                    id_bodega_conexion: id_bodega_conexion,
                    estatus: currentStatus
                });
            }
        }

        function toggleServicioStatus(id_servicio, currentStatus) {
            if (confirm(`¿Confirma ${currentStatus == 1 ? 'desactivar' : 'activar'} esta oficina?`)) {
                postAction('index.php?controller=area', {
                    action: 'toggle_servicio_status',
                    id: id_servicio,
                    estatus: currentStatus
                });
            }
        }

        // Helper para enviar forms ocultos
        function postAction(url, data) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = url;
            for (const key in data) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = key;
                input.value = data[key];
                form.appendChild(input);
            }
            document.body.appendChild(form);
            form.submit();
        }

        document.addEventListener('DOMContentLoaded', function() {
            const modalEl = document.getElementById('assignPersonalModal');
            if (modalEl) {
                modalEl.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    const servicioId = button.getAttribute('data-servicio-id');
                    const servicioNombre = button.getAttribute('data-servicio-nombre');

                    document.getElementById('servicio-nombre-display').textContent = servicioNombre;

                    // Si existen los inputs ocultos en el modal (depende de asignacion_modal.php)
                    const inputR = document.getElementById('recepcion-id-servicio-hidden');
                    const inputB = document.getElementById('bodega-id-servicio-hidden');
                    if (inputR) inputR.value = servicioId;
                    if (inputB) inputB.value = servicioId;

                    loadAssignmentData(servicioId);
                });
            }
        });
    </script>
</body>

</html>