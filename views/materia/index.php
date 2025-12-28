<?php
// views/materia/index.php
// DISEÑO PREMIUM - Gestión de Materias y Campos
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Materias Periciales</title>

    <style>
        :root {
            --fiscalia-blue: #202A44;
            --fiscalia-light-blue: #274CBC;
            --fiscalia-bg: #f8f9fa;
        }

        body {
            background-color: var(--fiscalia-bg);
            font-family: 'Inter', sans-serif;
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

        /* Botones Premium */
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

        /* Acordeón Premium (Tarjetas) */
        .accordion-item {
            border: none;
            border-radius: 12px !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
            margin-bottom: 1.2rem;
            overflow: hidden;
            background-color: white;
            border-left: 5px solid transparent;
            transition: all 0.2s ease;
        }

        /* Borde izquierdo de color según estatus */
        .accordion-item.status-active {
            border-left-color: #198754;
        }

        .accordion-item.status-inactive {
            border-left-color: #dc3545;
        }

        .accordion-button {
            font-weight: 700;
            color: var(--fiscalia-blue);
            background-color: white;
            padding: 1.25rem 1.5rem;
            font-size: 1.05rem;
            box-shadow: none !important;
        }

        .accordion-button:not(.collapsed) {
            color: var(--fiscalia-light-blue);
            background-color: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
        }

        .accordion-body {
            padding: 1.5rem;
            background-color: #fff;
        }

        /* Buscador */
        .search-box {
            position: relative;
        }

        .search-box i {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
        }

        .search-input {
            padding-left: 45px;
            border-radius: 50px;
            border: 1px solid #dee2e6;
            height: 50px;
            font-size: 1rem;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.02);
            transition: all 0.3s;
        }

        .search-input:focus {
            border-color: var(--fiscalia-light-blue);
            box-shadow: 0 0 0 4px rgba(39, 76, 188, 0.1);
        }

        /* Tablas Internas */
        .table-custom thead th {
            background-color: #f1f5f9;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            padding: 1rem;
            border: none;
        }

        .table-custom tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f1f1;
            font-size: 0.9rem;
        }

        .table-custom tbody tr:last-child td {
            border-bottom: none;
        }

        .table-custom tbody tr:hover {
            background-color: #f8faff;
        }

        /* Badges Suaves */
        .badge-soft-success {
            background-color: #d1e7dd;
            color: #0f5132;
            border: 1px solid #badbcc;
            padding: 0.5em 0.8em;
            font-weight: 600;
            border-radius: 30px;
        }

        .badge-soft-danger {
            background-color: #f8d7da;
            color: #842029;
            border: 1px solid #f5c2c7;
            padding: 0.5em 0.8em;
            font-weight: 600;
            border-radius: 30px;
        }

        /* Highlight para búsqueda */
        .highlight-row {
            background-color: #fff3cd !important;
            transition: background-color 1s ease;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #adb5bd;
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            display: block;
        }

        /* ESTILOS FORZADOS PARA TEXTO BLANCO EN ACORDEÓN */
        .accordion-button {
            background: linear-gradient(135deg, var(--fiscalia-blue, #202A44) 0%, var(--fiscalia-light-blue, #274CBC) 100%) !important;
            color: white !important;
            font-weight: 600 !important;
            border: 1px solid var(--fiscalia-blue, #202A44) !important;
            border-radius: 8px !important;
            margin-bottom: 5px !important;
            transition: all 0.3s ease !important;
        }

        /* FORZAR TODOS LOS ELEMENTOS DE TEXTO DENTRO DEL BOTÓN A BLANCO */
        .accordion-button,
        .accordion-button *,
        .accordion-button span,
        .accordion-button div,
        .accordion-button .text-dark,
        .accordion-button .fw-bold,
        .accordion-button .badge,
        .accordion-button .text-muted,
        .accordion-button .small {
            color: white !important;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2) !important;
        }

        /* Badges dentro del acordeón */
        .accordion-button .badge {
            background-color: rgba(255, 255, 255, 0.2) !important;
            border: 1px solid rgba(255, 255, 255, 0.3) !important;
            color: white !important;
            backdrop-filter: blur(5px) !important;
        }

        /* Cuando está expandido (también blanco) */
        .accordion-button:not(.collapsed),
        .accordion-button:not(.collapsed) *,
        .accordion-button:not(.collapsed) span,
        .accordion-button:not(.collapsed) div,
        .accordion-button:not(.collapsed) .text-dark,
        .accordion-button:not(.collapsed) .fw-bold,
        .accordion-button:not(.collapsed) .badge,
        .accordion-button:not(.collapsed) .text-muted,
        .accordion-button:not(.collapsed) .small {
            color: white !important;
            background: var(--fiscalia-light-blue, #274CBC) !important;
        }

        .accordion-button:not(.collapsed) {
            background: var(--fiscalia-light-blue, #274CBC) !important;
            color: white !important;
            border-color: var(--fiscalia-light-blue, #274CBC) !important;
            box-shadow: 0 2px 8px rgba(39, 76, 188, 0.2) !important;
        }

        /* Hover states */
        .accordion-button:hover:not(.collapsed) {
            background: #2a5bd7 !important;
            border-color: #2a5bd7 !important;
        }

        .accordion-button:hover {
            background: linear-gradient(135deg, var(--fiscalia-light-blue, #274CBC) 0%, #2a5bd7 100%) !important;
            color: white !important;
            border-color: var(--fiscalia-light-blue, #274CBC) !important;
        }

        .accordion-button:hover * {
            color: white !important;
        }

        /* Focus state */
        .accordion-button:focus {
            box-shadow: 0 0 0 0.25rem rgba(39, 76, 188, 0.25) !important;
            border-color: var(--fiscalia-light-blue, #274CBC) !important;
        }

        /* Resto del acordeón */
        .accordion-body {
            background-color: white !important;
            border-left: 3px solid var(--fiscalia-light-blue, #274CBC) !important;
            border-right: 1px solid #dee2e6 !important;
            border-bottom: 1px solid #dee2e6 !important;
            border-radius: 0 0 8px 8px !important;
            margin-top: -5px !important;
        }

        .accordion-item {
            border: none !important;
            margin-bottom: 10px !important;
        }

        /* Icono del acordeón - FORZAR BLANCO */
        .accordion-button::after {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='white'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e") !important;
            filter: drop-shadow(0 1px 1px rgba(0, 0, 0, 0.2)) !important;
        }

        .accordion-button:not(.collapsed)::after {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='white'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e") !important;
        }

        /* Corregir también los estatus de borde izquierdo */
        .accordion-item.status-active {
            border-left-color: #198754 !important;
        }

        .accordion-item.status-inactive {
            border-left-color: #dc3545 !important;
        }
    </style>
</head>

<body>
    <?php include __DIR__ . '/../components/status_toast.php'; ?>

    <div class="container-fluid px-4 animate-fade-in">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 mb-5 gap-3">
            <div>
                <h1 class="h3 fw-bold text-primary mb-0">
                    <i class="bi bi-collection-fill me-2"></i>Materias y Campos
                </h1>
                <p class="text-muted small mb-0">Gestión del catálogo de especialidades periciales y sus formularios dinámicos.</p>
            </div>
            <button type="button" class="btn btn-primary-custom rounded-pill px-4 py-2" data-bs-toggle="modal" data-bs-target="#createMateriaModal">
                <i class="bi bi-plus-lg me-2"></i>Nueva Materia
            </button>
        </div>

        <div class="row justify-content-center mb-5">
            <div class="col-lg-8">
                <div class="search-box">
                    <i class="bi bi-search fs-5"></i>
                    <input type="text" class="form-control search-input" id="searchInput"
                        placeholder="Buscar por nombre de materia, campo técnico o descripción..."
                        style="border: 2px solid var(--fiscalia-blue, #202A44) !important;">
                </div>
            </div>
        </div>

        <div id="materiaAccordion" class="accordion">
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status"></div>
                <p class="text-muted mt-2">Cargando catálogo...</p>
            </div>
        </div>

        <nav aria-label="Navegación de materias" class="mt-4 mb-5">
            <ul class="pagination justify-content-center" id="paginationContainer">
            </ul>
        </nav>

    </div>

    <?php
    include 'materia_modal.php';
    include 'campo_modal.php';
    include 'edit_modal.php'; // El modal genérico que mejoramos antes
    ?>

    <script>
        let currentPage = 1;
        let currentSearchTerm = '';

        // --- 1. CARGA DE DATOS (AJAX) ---
        function fetchAndRenderData(page = 1, searchTerm = '') {
            const accordionContainer = document.getElementById('materiaAccordion');
            const url = `index.php?controller=materia&action=get_paginated_data&page=${page}&search=${encodeURIComponent(searchTerm)}`;

            // Spinner suave si ya hay contenido, o fuerte si está vacío
            if (!accordionContainer.innerHTML.trim()) {
                accordionContainer.innerHTML = '<div class="text-center py-5"><div class="spinner-border text-primary"></div></div>';
            }

            fetch(url)
                .then(response => response.json())
                .then(data => {
                    currentPage = data.currentPage;
                    currentSearchTerm = searchTerm;
                    renderAccordionDisplay(data.materias, searchTerm);
                    renderPagination(data.totalPages, data.currentPage);
                })
                .catch(error => {
                    console.error('Error:', error);
                    accordionContainer.innerHTML = `
                        <div class="alert alert-danger border-0 shadow-sm d-flex align-items-center" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-3 fs-4"></i>
                            <div>Ocurrió un error al cargar los datos. Por favor, recargue la página.</div>
                        </div>`;
                });
        }

        // --- 2. RENDERIZADO DEL ACORDEÓN ---
        function renderAccordionDisplay(materias, searchTerm) {
            const container = document.getElementById('materiaAccordion');
            const lowerTerm = searchTerm.toLowerCase();
            container.innerHTML = '';

            if (materias.length === 0) {
                container.innerHTML = `
                    <div class="empty-state">
                        <i class="bi bi-inbox-fill"></i>
                        <h5 class="fw-bold text-dark">No se encontraron materias</h5>
                        <p>Intenta con otro término de búsqueda o crea una nueva materia.</p>
                    </div>`;
                return;
            }

            materias.forEach(materia => {
                const mId = materia.id_materia;
                const mStatus = materia.estatus;
                const statusClass = mStatus == 1 ? 'status-active' : 'status-inactive';
                const badgeClass = mStatus == 1 ? 'badge-soft-success' : 'badge-soft-danger';
                const statusText = mStatus == 1 ? 'Activa' : 'Inactiva';

                // Botón Toggle Materia
                const toggleBtnClass = mStatus == 1 ? 'btn-outline-danger' : 'btn-outline-success';
                const toggleIcon = mStatus == 1 ? 'bi-toggle-on' : 'bi-toggle-off';
                const toggleText = mStatus == 1 ? 'Desactivar' : 'Activar';

                // Renderizado de campos internos
                let camposHTML = '';
                if (materia.campos && materia.campos.length > 0) {
                    const rows = materia.campos.map(campo => {
                        // Resaltar fila si coincide con la búsqueda
                        const match = searchTerm && (
                            campo.etiqueta_campo_interfaz.toLowerCase().includes(lowerTerm) ||
                            campo.nombre_campo_tecnico.toLowerCase().includes(lowerTerm)
                        );
                        const rowClass = match ? 'highlight-row' : '';

                        const cStatus = campo.estatus;
                        const cBadge = cStatus == 1 ? 'badge-soft-success' : 'badge-soft-danger';
                        const cText = cStatus == 1 ? 'Activo' : 'Inactivo';
                        const cToggleIcon = cStatus == 1 ? 'bi-toggle-on' : 'bi-toggle-off';
                        const cToggleClass = cStatus == 1 ? 'text-danger' : 'text-success';

                        return `
                            <tr class="${rowClass}">
                                <td class="fw-bold text-muted small">#${campo.id_campo}</td>
                                <td class="fw-bold text-dark">${campo.etiqueta_campo_interfaz}</td>
                                <td class="font-monospace text-secondary small">${campo.nombre_campo_tecnico}</td>
                                <td class="text-muted small text-truncate" style="max-width: 200px;">${campo.descripcion_campo || '-'}</td>
                                <td><span class="badge ${cBadge}">${cText}</span></td>
                                <td class="text-end">
                                    <div class="btn-group">
                                        <button class="btn btn-sm btn-light text-primary border"
                                            onclick="openEditModal('campo', {
                                                id: ${campo.id_campo},
                                                etiqueta: '${campo.etiqueta_campo_interfaz}',
                                                tecnico: '${campo.nombre_campo_tecnico}',
                                                desc: '${campo.descripcion_campo || ''}',
                                                estatus: ${campo.estatus}
                                            })" title="Editar Campo">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <button class="btn btn-sm btn-light border ${cToggleClass}"
                                            onclick="toggleCampoStatus(${campo.id_campo}, ${campo.estatus})" title="Cambiar Estatus">
                                            <i class="bi ${cToggleIcon} fs-6"></i>
                                        </button>
                                        <button class="btn btn-sm btn-light text-danger border"
                                            onclick="deleteCampo(${campo.id_campo})" title="Eliminar Campo">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        `;
                    }).join('');

                    camposHTML = `
                        <div class="table-responsive rounded-3 border">
                            <table class="table table-custom mb-0">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Etiqueta (Formulario)</th>
                                        <th>Nombre Técnico</th>
                                        <th>Descripción</th>
                                        <th>Estatus</th>
                                        <th class="text-end">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>${rows}</tbody>
                            </table>
                        </div>`;
                } else {
                    camposHTML = `
                        <div class="text-center py-4 bg-light rounded-3 border border-dashed">
                            <i class="bi bi-ui-checks-grid fs-3 text-muted mb-2"></i>
                            <p class="text-muted mb-0 small">Esta materia no tiene campos dinámicos configurados.</p>
                            <button class="btn btn-sm btn-link text-decoration-none mt-1" 
                                onclick="openCreateCampoModal(${mId}, '${materia.nombre_materia}')">
                                + Agregar el primer campo
                            </button>
                        </div>`;
                }

                // Construcción del item del acordeón
                const itemHTML = `
                    <div class="accordion-item ${statusClass}">
                        <h2 class="accordion-header" id="heading-${mId}">
                            <button class="accordion-button collapsed d-flex align-items-center gap-3" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-${mId}">
                                <div class="d-flex align-items-center gap-3 flex-grow-1">
                                    <span class="fw-bold text-dark">${materia.nombre_materia}</span>
                                    <span class="badge ${badgeClass} small">${statusText}</span>
                                </div>
                                <div class="text-muted small fw-normal me-3 d-none d-md-block">
                                    ${materia.campos ? materia.campos.length : 0} campos
                                </div>
                            </button>
                        </h2>
                        <div id="collapse-${mId}" class="accordion-collapse collapse" aria-labelledby="heading-${mId}" data-bs-parent="#materiaAccordion">
                            <div class="accordion-body">
                                <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                                    <h6 class="fw-bold text-primary mb-0 text-uppercase small"><i class="bi bi-list-task me-2"></i>Configuración de Campos</h6>
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-sm ${toggleBtnClass}" onclick="toggleMateriaStatus(${mId}, ${mStatus})">
                                            <i class="bi ${toggleIcon} me-1"></i> ${toggleText}
                                        </button>
                                        <button class="btn btn-sm btn-primary" onclick="openCreateCampoModal(${mId}, '${materia.nombre_materia}')">
                                            <i class="bi bi-plus-circle me-1"></i> Nuevo Campo
                                        </button>
                                    </div>
                                </div>
                                ${camposHTML}
                            </div>
                        </div>
                    </div>
                `;
                container.insertAdjacentHTML('beforeend', itemHTML);
            });
        }

        // --- 3. PAGINACIÓN ---
        function renderPagination(totalPages, current) {
            const container = document.getElementById('paginationContainer');
            container.innerHTML = '';
            if (totalPages <= 1) return;

            let html = '';
            html += `<li class="page-item ${current === 1 ? 'disabled' : ''}"><button class="page-link" onclick="fetchAndRenderData(${current - 1}, currentSearchTerm)">&laquo;</button></li>`;

            for (let i = 1; i <= totalPages; i++) {
                html += `<li class="page-item ${i === current ? 'active' : ''}"><button class="page-link" onclick="fetchAndRenderData(${i}, currentSearchTerm)">${i}</button></li>`;
            }

            html += `<li class="page-item ${current === totalPages ? 'disabled' : ''}"><button class="page-link" onclick="fetchAndRenderData(${current + 1}, currentSearchTerm)">&raquo;</button></li>`;
            container.innerHTML = html;
        }

        // --- 4. MANEJO DE MODALES Y ACCIONES ---

        // Abrir modal de crear campo (pasando ID materia)
        function openCreateCampoModal(idMateria, nombreMateria) {
            const modalEl = document.getElementById('createCampoModal');
            const modal = new bootstrap.Modal(modalEl);

            // Inyectar valores en el modal
            modalEl.querySelector('#modal_id_materia_hidden').value = idMateria;
            const displayInput = modalEl.querySelector('#campoMateriaDisplay');
            if (displayInput) displayInput.value = nombreMateria;

            modal.show();
        }

        // Abrir modal de edición (Genérico para Materia o Campo)
        // Nota: No hay edición de nombre de materia en el modelo, solo estatus, así que esto es para Campos principalmente
        function openEditModal(type, data) {
            const modalEl = document.getElementById('editModal');
            const modal = new bootstrap.Modal(modalEl);
            const modalBody = modalEl.querySelector('.modal-body');
            const form = modalEl.querySelector('form');
            const title = modalEl.querySelector('.modal-title');

            title.innerHTML = `<i class="bi bi-pencil-square me-2"></i>Editar ${type.charAt(0).toUpperCase() + type.slice(1)}`;
            form.querySelector('input[name="action"]').value = `update_${type}`;

            if (type === 'campo') {
                modalBody.innerHTML = `
                    <input type="hidden" name="id_campo" value="${data.id}">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary small">Etiqueta (Visible en Formulario)</label>
                        <input type="text" class="form-control" name="etiqueta" value="${data.etiqueta}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary small">Nombre Técnico (Base de Datos)</label>
                        <input type="text" class="form-control font-monospace bg-light" name="tecnico" value="${data.tecnico}" readonly>
                        <div class="form-text small">El nombre técnico no se debe cambiar para mantener la integridad de los datos.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary small">Descripción / Ayuda</label>
                        <textarea class="form-control" name="descripcion" rows="3">${data.desc}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary small">Estatus</label>
                        <select class="form-select" name="estatus">
                            <option value="1" ${data.estatus == 1 ? 'selected' : ''}>Activo</option>
                            <option value="0" ${data.estatus == 0 ? 'selected' : ''}>Inactivo</option>
                        </select>
                    </div>
                `;
            }
            modal.show();
        }

        // Toggle Status Materia
        function toggleMateriaStatus(id, currentStatus) {
            const action = currentStatus == 1 ? 'desactivar' : 'activar';
            if (confirm(`¿Confirma que desea ${action} esta materia?`)) {
                submitHiddenForm('index.php?controller=materia', {
                    action: 'toggle_materia_status',
                    id: id,
                    estatus: currentStatus
                });
            }
        }

        // Toggle Status Campo
        function toggleCampoStatus(id, currentStatus) {
            const action = currentStatus == 1 ? 'desactivar' : 'activar';
            if (confirm(`¿Confirma que desea ${action} este campo?`)) {
                submitHiddenForm('index.php?controller=materia', {
                    action: 'toggle_campo_status',
                    id: id,
                    estatus: currentStatus
                });
            }
        }

        // Eliminar Campo
        function deleteCampo(id) {
            if (confirm('ADVERTENCIA: Eliminar un campo borrará todas las respuestas asociadas en los casos existentes.\n\n¿Está seguro de continuar?')) {
                submitHiddenForm('index.php?controller=materia', {
                    action: 'delete_campo',
                    id: id
                });
            }
        }

        // Helper para enviar POST
        function submitHiddenForm(url, data) {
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

        // Listeners iniciales
        document.addEventListener('DOMContentLoaded', function() {
            // Carga inicial
            fetchAndRenderData(1, '');

            // Buscador con Debounce
            let debounceTimer;
            document.getElementById('searchInput').addEventListener('input', function() {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => {
                    fetchAndRenderData(1, this.value.trim());
                }, 300);
            });
        });
    </script>
</body>

</html>