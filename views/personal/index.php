<?php
// views/personal/index.php
// DISEÑO PREMIUM - Gestión de Personal
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administración de Personal</title>

    <style>
        :root {
            --fiscalia-blue: #202A44;
            --fiscalia-light-blue: #274CBC;
            --fiscalia-bg: #f8f9fa;
        }

        body {
            background-color: var(--fiscalia-bg);
        }

        /* Animaciones */
        .animate-fade-in {
            animation: fadeIn 0.5s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Botones Personalizados */
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--fiscalia-blue) 0%, var(--fiscalia-light-blue) 100%);
            border: none;
            color: white;
            box-shadow: 0 4px 6px rgba(32, 42, 68, 0.2);
            transition: all 0.3s ease;
        }

        .btn-primary-custom:hover {
            opacity: 0.9;
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(32, 42, 68, 0.25);
            color: white;
        }

        /* ⭐️ CORRECCIÓN: Fondo Azul Oscuro con Texto Blanco para el Rol */
        .badge-soft-primary {
            background-color: var(--fiscalia-blue) !important;
            color: white !important;
            border: 1px solid var(--fiscalia-blue);
            padding: 0.5em 0.8em;
            font-weight: 600;
            letter-spacing: 0.5px;
            /* Un poco de espacio para que se vea mejor */
        }

        /* Acordeón Estilizado como Tarjetas */
        .accordion-item {
            border: none;
            border-radius: 12px !important;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 1.5rem;
            overflow: hidden;
            background-color: white;
        }

        .accordion-button {
            font-weight: 700;
            color: var(--fiscalia-blue);
            background-color: white;
            padding: 1.5rem;
            font-size: 1.1rem;
            box-shadow: none !important;
        }

        .accordion-button:not(.collapsed) {
            color: var(--fiscalia-light-blue);
            background-color: #f1f4fc;
            /* Fondo muy suave al abrir */
        }

        .accordion-button::after {
            background-size: 1rem;
            transition: transform 0.3s ease;
        }

        .accordion-body {
            padding: 1.5rem;
            background-color: white;
        }

        /* Buscador y Filtros */
        .search-box {
            position: relative;
        }

        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
        }

        .search-input {
            padding-left: 40px;
            border-radius: 50px;
            border: 1px solid #e2e8f0;
            height: 45px;
        }

        .search-input:focus {
            border-color: var(--fiscalia-light-blue);
            box-shadow: 0 0 0 3px rgba(39, 76, 188, 0.1);
        }

        .form-select-custom {
            border-radius: 50px;
            height: 45px;
            border: 1px solid #e2e8f0;
        }

        /* Tablas */
        .table-card {
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid #e9ecef;
        }

        .table thead th {
            background-color: var(--fiscalia-blue);
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            padding: 1rem;
            border: none;
        }

        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            color: #495057;
            border-bottom: 1px solid #f1f1f1;
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        .table-hover tbody tr:hover {
            background-color: #f8faff;
        }

        /* Badges (Etiquetas) */
        .badge-soft-success {
            background-color: rgba(25, 135, 84, 0.1);
            color: #198754;
            font-weight: 600;
            padding: 0.5em 0.8em;
        }

        .badge-soft-danger {
            background-color: rgba(220, 53, 69, 0.1);
            color: #dc3545;
            font-weight: 600;
            padding: 0.5em 0.8em;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem;
        }

        .empty-state i {
            font-size: 3rem;
            color: #dee2e6;
            margin-bottom: 1rem;
            display: block;
        }

        /* Estilos para los acordeones con fondo degradado fiscalía */
        .accordion-button {
            background: linear-gradient(135deg, var(--fiscalia-blue) 0%, var(--fiscalia-light-blue) 100%);
            color: white;
            border: none;
            font-weight: 600;
        }

        .accordion-button:not(.collapsed) {
            background: linear-gradient(135deg, var(--fiscalia-light-blue) 0%, #3a6bff 100%);
            color: white;
            box-shadow: none;
        }

        .accordion-button:hover {
            background: linear-gradient(135deg, var(--fiscalia-light-blue) 0%, #4a7bff 100%);
            color: white;
        }

        .accordion-button:not(.collapsed):hover {
            background: linear-gradient(135deg, #3a6bff 0%, #5a8bff 100%);
            color: white;
        }

        .accordion-button::after {
            filter: brightness(0) invert(1);
            /* Hace la flecha blanca */
        }

        .accordion-button:focus {
            box-shadow: 0 0 0 0.25rem rgba(32, 42, 68, 0.25);
            border-color: var(--fiscalia-blue);
        }

        .accordion-item {
            border: 1px solid rgba(32, 42, 68, 0.2);
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 1rem;
        }

        .accordion-body {
            background-color: var(--fiscalia-bg);
            border-top: 1px solid rgba(32, 42, 68, 0.1);
        }
    </style>
</head>

<body>
    <?php include __DIR__ . '/../components/status_toast.php'; ?>

    <div class="container-fluid px-4 animate-fade-in">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 mb-4 gap-3">
            <div>
                <h1 class="h3 fw-bold text-primary mb-0">
                    <i class="bi bi-people-fill me-2"></i>Administración de Personal
                </h1>
                <p class="text-muted small mb-0">Gestione usuarios, roles y accesos al sistema.</p>
            </div>
        </div>

        <div class="accordion" id="adminAccordion">

            <div class="accordion-item">
                <h2 class="accordion-header" id="personalHeading">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePersonal" aria-expanded="true" aria-controls="collapsePersonal">
                        <i class="bi bi-person-badge me-2"></i> Listado de Personal
                    </button>
                </h2>
                <div id="collapsePersonal" class="accordion-collapse collapse show" aria-labelledby="personalHeading" data-bs-parent="#adminAccordion">
                    <div class="accordion-body">

                        <div class="row g-3 mb-4 align-items-center">
                            <div class="col-md-5">
                                <div class="search-box">
                                    <i class="bi bi-search"></i>
                                    <input type="text" class="form-control search-input" id="searchPersonal" placeholder="Buscar por nombre, N° empleado..." style="border-color: var(--fiscalia-blue);">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 rounded-start-pill ps-3" style="border-color: var(--fiscalia-blue);"><i class="bi bi-geo-alt text-muted"></i></span>
                                    <select class="form-select form-select-custom border-start-0" id="filterRegion" style="border-color: var(--fiscalia-blue);">
                                        <option value="">Todas las Regiones</option>
                                        <?php foreach ($regiones as $region): ?>
                                            <option value="<?= htmlspecialchars($region->id_region) ?>">
                                                <?= htmlspecialchars($region->clave . ' - ' . $region->nombre_region) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3 text-end">
                                <button type="button" class="btn btn-primary-custom w-100 rounded-pill py-2" data-bs-toggle="modal" data-bs-target="#createPersonalModal">
                                    <i class="bi bi-person-plus-fill me-1"></i> Nuevo Funcionario
                                </button>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <small class="text-muted">Ordenar por:</small>
                                <div class="btn-group btn-group-sm ms-2" role="group">
                                    <button type="button" class="btn btn-outline-primary active" id="sort-newest">
                                        <i class="bi bi-clock-history"></i> Más recientes
                                    </button>
                                    <button type="button" class="btn btn-outline-primary" id="sort-alpha">
                                        <i class="bi bi-sort-alpha-down"></i> Apellido A-Z
                                    </button>
                                </div>
                            </div>
                            <div class="text-muted small">
                                Total: <strong id="total-registros"><?= count($personal) ?></strong> funcionarios
                            </div>
                        </div>

                        <div class="table-responsive table-card" id="personalTableContainer">
                            <?php if (empty($personal)): ?>
                                <div class="empty-state">
                                    <i class="bi bi-people"></i>
                                    <p class="text-muted fw-medium mb-0">No hay personal registrado en el sistema.</p>
                                </div>
                            <?php else: ?>
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Nombre Completo</th>
                                            <th>N° Empleado</th>
                                            <th>Correo</th>
                                            <th>Rol</th>
                                            <th>Región</th>
                                            <th class="text-center">Estatus</th>
                                            <th class="text-end pe-4">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($personal as $p): ?>
                                            <tr>
                                                <td class="fw-bold text-muted small">#<?= htmlspecialchars($p->id_personal) ?></td>
                                                <td class="fw-medium text-dark">
                                                    <?= htmlspecialchars($p->nombres . ' ' . $p->apellido_paterno . ' ' . ($p->apellido_materno ?? '')) ?>
                                                </td>
                                                <td>
                                                    <span class="badge bg-light text-dark border">
                                                        <?= htmlspecialchars($p->num_empleado) ?>
                                                    </span>
                                                </td>
                                                <td class="small text-muted"><?= htmlspecialchars($p->correo) ?></td>
                                                <td>
                                                    <span class="badge badge-soft-primary">
                                                        <?= htmlspecialchars($p->nombre_rol) ?>
                                                    </span>
                                                </td>
                                                <td><?= htmlspecialchars($p->nombre_region ?? 'N/A') ?></td>
                                                <td class="text-center">
                                                    <span class="badge rounded-pill <?= ($p->estatus == 1 ? 'badge-soft-success' : 'badge-soft-danger') ?>">
                                                        <?= ($p->estatus == 1 ? 'Activo' : 'Inactivo') ?>
                                                    </span>
                                                </td>
                                                <td class="text-end pe-4">
                                                    <div class="btn-group">
                                                        <?php
                                                        $estatusActual = $p->estatus;
                                                        $accionClaseBoton = $estatusActual == 1 ? 'btn-outline-danger' : 'btn-outline-success';
                                                        $accionTexto = $estatusActual == 1 ? 'Desactivar' : 'Activar';
                                                        ?>

                                                        <button class="btn btn-sm btn-outline-primary me-1"
                                                            data-bs-toggle="modal" data-bs-target="#editModal"
                                                            data-type="personal"
                                                            data-id="<?= htmlspecialchars($p->id_personal) ?>"
                                                            data-nombres="<?= htmlspecialchars($p->nombres) ?>"
                                                            data-paterno="<?= htmlspecialchars($p->apellido_paterno) ?>"
                                                            data-materno="<?= htmlspecialchars($p->apellido_materno ?? '') ?>"
                                                            data-num_empleado="<?= htmlspecialchars($p->num_empleado) ?>"
                                                            data-correo="<?= htmlspecialchars($p->correo) ?>"
                                                            data-telefono="<?= htmlspecialchars($p->telefono ?? '') ?>"
                                                            data-rol-id="<?= htmlspecialchars($p->rol_id) ?>"
                                                            data-region-id="<?= htmlspecialchars($p->id_region ?? '') ?>"
                                                            data-estatus="<?= htmlspecialchars($p->estatus) ?>">
                                                            <i class="bi bi-pencil-square me-1"></i>Editar
                                                        </button>

                                                        <button class="btn btn-sm <?= $accionClaseBoton ?>"
                                                            onclick="togglePersonalStatus(<?= htmlspecialchars($p->id_personal) ?>, <?= $estatusActual ?>)">
                                                            <i class="bi <?= ($estatusActual == 1 ? 'bi-toggle-off' : 'bi-toggle-on') ?> me-1"></i><?= $accionTexto ?>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="rolesHeading">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseRoles" aria-expanded="false" aria-controls="collapseRoles">
                        <i class="bi bi-shield-lock me-2"></i> Gestión de Roles
                    </button>
                </h2>
                <div id="collapseRoles" class="accordion-collapse collapse" aria-labelledby="rolesHeading" data-bs-parent="#adminAccordion">
                    <div class="accordion-body">

                        <div class="d-flex justify-content-end mb-3">
                            <button type="button" class="btn btn-outline-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#createRolModal">
                                <i class="bi bi-plus-lg me-1"></i> Nuevo Rol
                            </button>
                        </div>

                        <div class="table-responsive table-card" id="rolesTableContainer">
                            <?php if (empty($roles)): ?>
                                <div class="empty-state">
                                    <i class="bi bi-shield-exclamation"></i>
                                    <p class="text-muted fw-medium mb-0">No hay roles registrados.</p>
                                </div>
                            <?php else: ?>
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th style="width: 80px;">ID</th>
                                            <th>Nombre del Rol</th>
                                            <th>Última Actualización</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($roles as $r): ?>
                                            <tr>
                                                <td class="fw-bold text-muted">#<?= htmlspecialchars($r->id_rol) ?></td>
                                                <td class="fw-bold text-primary"><?= htmlspecialchars(strtoupper($r->nombre_rol)) ?></td>
                                                <td class="text-muted small">
                                                    <i class="bi bi-clock me-1"></i><?= htmlspecialchars($r->fua) ?>
                                                </td>

                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <?php
    include 'rol_modal.php';
    include 'personal_modal.php';
    include 'edit_modal.php';
    ?>

    <script>
        // JSON arrays from PHP (Deben estar disponibles en el scope de la vista)
        const rolesList = <?= json_encode($roles) ?>;
        const materiasList = <?= json_encode($materias) ?>;
        const regionesList = <?= json_encode($regiones) ?>;
        let originalPersonalData = <?= json_encode($personal) ?>;
        const ROL_PERITO_ID = 2;

        // === PAGINACIÓN ===
        const REGISTROS_POR_PAGINA = 10;
        let paginaActual = 1;
        let currentSort = 'newest';

        // ----------------------------------------------------
        // --- FUNCIÓN HELPER: CONSTRUIR OPCIONES DE SELECT ---
        // ----------------------------------------------------
        function buildSelectOptions(list, valueKey, labelKey, selectedId) {
            let options = '<option value="">-- Seleccione --</option>';
            const selectedIdStr = String(selectedId);

            list.forEach(item => {
                const itemValueStr = String(item[valueKey]);
                const displayLabel = item.clave ? `${item.clave} - ${item[labelKey]}` : item[labelKey];
                const selected = (itemValueStr === selectedIdStr) ? 'selected' : '';
                options += `<option value="${item[valueKey]}" ${selected}>${displayLabel}</option>`;
            });
            return options;
        }

        // ----------------------------------------------------
        // --- LÓGICA DE ASIGNACIÓN DE MATERIAS (INICIO) ---
        // ----------------------------------------------------

        // Función para generar el HTML de un selector de materia (usando Bootstrap input-group)
        function getMateriaSelectHTML(materias, isFirst = false) {
            let options = '<option value="">-- Seleccione una Especialidad --</option>';
            materias.forEach(m => {
                options += `<option value="${m.id_materia}">${m.nombre_materia}</option>`;
            });

            const removeBtn = isFirst ? '' :
                `<button class="btn btn-outline-danger" type="button" onclick="this.closest('.materia-group').remove()">
                <i class="fas fa-trash-alt"></i>
            </button>`;

            return `
            <div class="materia-group input-group mb-2 animate-fade-in">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-journal-bookmark"></i></span>
                <select class="form-select border-start-0" name="materias_periciales[]" required>
                    ${options}
                </select>
                ${removeBtn}
            </div>
        `;
        }

        // Función para añadir campos adicionales de materia (GLOBAL)
        window.addMateriaField = function() {
            const wrapper = document.getElementById('materias-wrapper');
            if (wrapper) {
                wrapper.insertAdjacentHTML('beforeend', getMateriaSelectHTML(materiasList, false));
            }
        };

        // Función para mostrar/ocultar el contenedor de especialidades (GLOBAL)
        window.toggleEspecialidadContainer = function(rolId) {
            const especialidadDiv = document.getElementById('especialidadContainer');
            const materiasWrapper = document.getElementById('materias-wrapper');

            if (!especialidadDiv) return;

            if (rolId == ROL_PERITO_ID) {
                especialidadDiv.classList.remove('d-none');

                if (!materiasWrapper) {
                    especialidadDiv.innerHTML = `
                        <label class="form-label fw-bold text-primary small text-uppercase">Especialidades Periciales</label>
                        <div id="materias-wrapper"></div>
                        <button type="button" class="btn btn-sm btn-outline-primary mt-2 w-100 border-dashed" onclick="addMateriaField()">
                            <i class="bi bi-plus-circle me-1"></i> Agregar otra especialidad
                        </button>
                    `;
                    let nuevoMateriasWrapper = document.getElementById('materias-wrapper');
                    if (nuevoMateriasWrapper) {
                        nuevoMateriasWrapper.insertAdjacentHTML('beforeend', getMateriaSelectHTML(materiasList, true));
                    }
                } else if (materiasWrapper.children.length === 0) {
                    materiasWrapper.insertAdjacentHTML('beforeend', getMateriaSelectHTML(materiasList, true));
                }

            } else {
                especialidadDiv.classList.add('d-none');
                if (materiasWrapper) materiasWrapper.innerHTML = '';
            }
        }

        // 🛑 Toggle Estatus del Personal
        window.togglePersonalStatus = function(id, currentStatus) {
            const actionText = currentStatus == 1 ? 'desactivar' : 'activar';
            if (confirm(`¿Confirma ${actionText} al funcionario? Su acceso al sistema cambiará.`)) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'index.php?controller=personal';
                form.innerHTML = `
                    <input type="hidden" name="action" value="toggle_personal_status">
                    <input type="hidden" name="id" value="${id}">
                    <input type="hidden" name="estatus" value="${currentStatus}"> 
                `;
                document.body.appendChild(form);
                form.submit();
            }
        };

        // Cargar datos vía AJAX
        function loadPersonal() {
            const search = document.getElementById('searchPersonal')?.value.trim() || '';
            const region = document.getElementById('filterRegion')?.value || '';
            const url = `ajax/personal_data.php?page=${paginaActual}&search=${encodeURIComponent(search)}&region=${region}&sort=${currentSort}`;

            fetch(url, {
                    credentials: 'same-origin'
                })
                .then(response => {
                    if (!response.ok) throw new Error(`HTTP ${response.status}`);
                    return response.json();
                })
                .then(data => {
                    if (!data.success) throw new Error(data.message || 'Error del servidor');
                    renderTable(data.personal);
                    renderPagination(data.totalPages, data.currentPage);
                    document.getElementById('total-registros').textContent = data.total;
                })
                .catch(err => {
                    console.error('Error cargando personal:', err);
                    document.getElementById('personalTableContainer').innerHTML = `
                <div class="alert alert-danger text-center">
                    <i class="bi bi-exclamation-triangle"></i>
                    Error al cargar datos: ${err.message}
                </div>`;
                });
        }

        function renderTable(personal) {
            const container = document.getElementById('personalTableContainer');

            if (!personal || personal.length === 0) {
                container.innerHTML = `
        <div class="empty-state text-center py-5">
            <i class="bi bi-person-x fs-1 text-muted"></i>
            <p class="text-muted fw-medium">No se encontraron resultados.</p>
        </div>`;
                return;
            }

            let html = `<table class="table table-hover mb-0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre Completo</th>
            <th>N° Empleado</th>
            <th>Correo</th>
            <th>Rol</th>
            <th>Región</th>
            <th class="text-center">Estatus</th>
            <th class="text-end pe-4">Acciones</th>
        </tr>
    </thead>
    <tbody>`;

            personal.forEach(p => {
                const nombre = `${p.nombres} ${p.apellido_paterno} ${p.apellido_materno || ''}`.trim();
                const estatusBadge = p.estatus == 1 ?
                    '<span class="badge badge-soft-success">Activo</span>' :
                    '<span class="badge badge-soft-danger">Inactivo</span>';

                // ACTUALIZADO: Botones con texto
                const accionClaseBoton = p.estatus == 1 ? 'btn-outline-danger' : 'btn-outline-success';
                const accionTexto = p.estatus == 1 ? 'Desactivar' : 'Activar';

                html += `
        <tr>
            <td class="small text-muted fw-bold">#${p.id_personal}</td>
            <td class="fw-medium">${nombre}</td>
            <td><span class="badge bg-light text-dark border">${p.num_empleado}</span></td>
            <td class="small text-muted">${p.correo}</td>
            <td><span class="badge badge-soft-primary">${p.nombre_rol}</span></td>
            <td>${p.nombre_region || 'N/A'}</td>
            <td class="text-center">${estatusBadge}</td>
            <td class="text-end pe-4">
                <div class="btn-group">
                    <button class="btn btn-sm btn-outline-primary me-1" 
                            data-bs-toggle="modal" data-bs-target="#editModal"
                            data-type="personal"
                            data-id="${p.id_personal}"
                            data-nombres="${p.nombres}"
                            data-paterno="${p.apellido_paterno}"
                            data-materno="${p.apellido_materno || ''}"
                            data-num_empleado="${p.num_empleado}"
                            data-correo="${p.correo}"
                            data-telefono="${p.telefono || ''}"
                            data-rol-id="${p.rol_id}"
                            data-region-id="${p.id_region || ''}"
                            data-estatus="${p.estatus}">
                        <i class="bi bi-pencil-square me-1"></i>Editar
                    </button>
                    <button class="btn btn-sm ${accionClaseBoton}"
                            onclick="togglePersonalStatus(${p.id_personal}, ${p.estatus})">
                        <i class="bi ${p.estatus == 1 ? 'bi-toggle-off' : 'bi-toggle-on'} me-1"></i>${accionTexto}
                    </button>
                </div>
            </td>
        </tr>`;
            });

            html += '</tbody></table>';
            container.innerHTML = html;
        }

        function renderPagination(totalPages, currentPage) {
            const container = document.querySelector('.pagination-container') ||
                (() => {
                    const div = document.createElement('div');
                    div.className = 'pagination-container mt-4';
                    document.getElementById('personalTableContainer').after(div);
                    return div;
                })();

            if (totalPages <= 1) {
                container.innerHTML = '';
                return;
            }

            let html = `<nav><ul class="pagination justify-content-center mb-0">`;

            html += `<li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
            <a class="page-link" href="#" onclick="cambiarPagina(${currentPage - 1}); return false;">Anterior</a>
        </li>`;

            for (let i = 1; i <= totalPages; i++) {
                if (i === 1 || i === totalPages || Math.abs(i - currentPage) <= 2) {
                    html += `<li class="page-item ${i === currentPage ? 'active' : ''}">
                    <a class="page-link" href="#" onclick="cambiarPagina(${i}); return false;">${i}</a>
                </li>`;
                } else if (Math.abs(i - currentPage) === 3) {
                    html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                }
            }

            html += `<li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
            <a class="page-link" href="#" onclick="cambiarPagina(${currentPage + 1}); return false;">Siguiente</a>
        </li></ul></nav>`;

            container.innerHTML = html;
        }

        window.cambiarPagina = function(pag) {
            if (pag < 1) return;
            paginaActual = pag;
            loadPersonal();
        };

        // === EVENTOS ===
        document.getElementById('sort-newest')?.addEventListener('click', () => {
            currentSort = 'newest';
            document.querySelectorAll('#sort-newest, #sort-alpha').forEach(b => b.classList.remove('active'));
            document.getElementById('sort-newest').classList.add('active');
            paginaActual = 1;
            loadPersonal();
        });

        document.getElementById('sort-alpha')?.addEventListener('click', () => {
            currentSort = 'alpha';
            document.querySelectorAll('#sort-newest, #sort-alpha').forEach(b => b.classList.remove('active'));
            document.getElementById('sort-alpha').classList.add('active');
            paginaActual = 1;
            loadPersonal();
        });

        let searchTimeout;
        document.getElementById('searchPersonal')?.addEventListener('input', () => {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                paginaActual = 1;
                loadPersonal();
            }, 400);
        });

        document.getElementById('filterRegion')?.addEventListener('change', () => {
            paginaActual = 1;
            loadPersonal();
        });

        // Cargar al inicio
        document.addEventListener('DOMContentLoaded', () => {
            loadPersonal();
        });

        // INICIALIZACIÓN
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchPersonal');
            const filterRegion = document.getElementById('filterRegion');
            const createPersonalModal = document.getElementById('createPersonalModal');
            const rolSelect = document.getElementById('rol');
            let debounceTimer;

            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    clearTimeout(debounceTimer);
                    debounceTimer = setTimeout(() => {
                        paginaActual = 1;
                        loadPersonal();
                    }, 300);
                });
            }

            if (filterRegion) {
                filterRegion.addEventListener('change', () => {
                    paginaActual = 1;
                    loadPersonal();
                });
            }

            if (rolSelect) {
                rolSelect.addEventListener('change', function() {
                    window.toggleEspecialidadContainer(this.value);
                });

                if (createPersonalModal) {
                    createPersonalModal.addEventListener('show.bs.modal', function() {
                        window.toggleEspecialidadContainer(rolSelect.value);
                    });

                    createPersonalModal.addEventListener('hidden.bs.modal', function() {
                        const especialidadDiv = document.getElementById('especialidadContainer');
                        const materiasWrapper = document.getElementById('materias-wrapper');
                        if (materiasWrapper) materiasWrapper.innerHTML = '';
                        if (especialidadDiv) especialidadDiv.classList.add('d-none');
                    });
                }
            }

            // Lógica para modal de Edición
            const editModalEl = document.getElementById('editModal');
            if (editModalEl) {
                editModalEl.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    const dataType = button.getAttribute('data-type');
                    const modalBody = editModalEl.querySelector('.modal-body');
                    const form = editModalEl.querySelector('form');
                    const modalTitle = editModalEl.querySelector('.modal-title');

                    modalTitle.innerHTML = `<i class="bi bi-pencil-square me-2"></i>Editar ${dataType.charAt(0).toUpperCase() + dataType.slice(1)}`;
                    form.querySelector('input[name="action"]').value = `update_${dataType}`;
                    modalBody.innerHTML = '';

                    if (dataType === 'personal') {
                        const data = {
                            id: button.getAttribute('data-id'),
                            nombres: button.getAttribute('data-nombres'),
                            paterno: button.getAttribute('data-paterno'),
                            materno: button.getAttribute('data-materno'),
                            num_empleado: button.getAttribute('data-num_empleado'),
                            correo: button.getAttribute('data-correo'),
                            telefono: button.getAttribute('data-telefono'),
                            rolId: button.getAttribute('data-rol-id'),
                            regionId: button.getAttribute('data-region-id'),
                            estatus: button.getAttribute('data-estatus')
                        };

                        const rolOptions = buildSelectOptions(rolesList, 'id_rol', 'nombre_rol', data.rolId);
                        const regionOptions = buildSelectOptions(regionesList, 'id_region', 'nombre_region', data.regionId);
                        const estatusOptions = `<option value="1" ${data.estatus == '1' ? 'selected' : ''}>Activo</option><option value="0" ${data.estatus == '0' ? 'selected' : ''}>Inactivo</option>`;
                        const nombreCompleto = `${data.nombres} ${data.paterno} ${data.materno || ''}`.trim();

                        // HTML del formulario de edición (Compacto y limpio)
                        let htmlContent = `
                    <input type="hidden" name="id_personal" value="${data.id}">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted">Nombres</label>
                            <input type="text" class="form-control" name="nombres" value="${data.nombres}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted">N° Empleado</label>
                            <input type="text" class="form-control bg-light" name="num_empleado" value="${data.num_empleado}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted">Apellido Paterno</label>
                            <input type="text" class="form-control" name="apellido_paterno" value="${data.paterno}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted">Apellido Materno</label>
                            <input type="text" class="form-control" name="apellido_materno" value="${data.materno || ''}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted">Correo</label>
                            <input type="email" class="form-control" name="correo" value="${data.correo}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted">Teléfono</label>
                            <input type="text" class="form-control" name="telefono" value="${data.telefono || ''}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-muted">Rol</label>
                            <select class="form-select" name="rol_id" required>${rolOptions}</select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-muted">Región</label>
                            <select class="form-select" name="id_region">${regionOptions}</select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-muted">Estatus</label>
                            <select class="form-select" name="estatus" required>${estatusOptions}</select>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center bg-light p-3 rounded">
                        <span class="small text-muted"><i class="bi bi-key-fill me-1"></i> Seguridad</span>
                        <button type="button" class="btn btn-outline-danger btn-sm" 
                                onclick="resetPersonalPassword('${data.id}', '${data.num_empleado}', '${nombreCompleto}')">
                            Restablecer Contraseña
                        </button>
                    </div>
                `;
                        modalBody.innerHTML = htmlContent;

                    } else if (dataType === 'rol') {
                        const data = {
                            id: button.getAttribute('data-id'),
                            name: button.getAttribute('data-name'),
                        };

                        modalBody.innerHTML = `
                    <input type="hidden" name="id_rol" value="${data.id}">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Nombre del Rol</label>
                        <input type="text" class="form-control form-control-lg" name="nombre" value="${data.name}" required>
                    </div>
                `;
                    }
                });
            }
        });

        window.resetPersonalPassword = function(id, numEmpleado, nombreCompleto) {
            if (confirm(`ATENCIÓN: Se reestablecerá la contraseña del usuario ${nombreCompleto} al valor por defecto: ${numEmpleado}.\n\n¿Desea continuar?`)) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'index.php?controller=personal';
                form.innerHTML = `
                    <input type="hidden" name="action" value="reset_password">
                    <input type="hidden" name="id_personal" value="${id}">
                    <input type="hidden" name="num_empleado" value="${numEmpleado}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        };
    </script>
</body>

</html>