<?php
// views/autoridad/index.php
// DISEÑO PREMIUM - GESTIÓN DE AUTORIDADES
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Autoridades</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.0/dist/sweetalert2.all.min.js"></script>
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

        /* --- TARJETA DE TABLA --- */
        .table-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
            overflow: hidden;
            border: 1px solid #eef2f7;
        }

        .table thead th {
            background-color: var(--fiscalia-blue);
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            padding: 1rem;
            border: none;
        }

        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            color: #495057;
            border-bottom: 1px solid #f1f1f1;
            font-size: 0.9rem;
        }

        .table-hover tbody tr:hover {
            background-color: #f8faff;
            transition: background-color 0.2s ease;
        }

        /* --- BADGES (ETIQUETAS) --- */
        .badge-soft-success {
            background-color: #d1e7dd;
            color: #0f5132;
            border: 1px solid #badbcc;
            padding: 0.5em 0.8em;
            border-radius: 50px;
            font-weight: 600;
        }

        .badge-soft-danger {
            background-color: #f8d7da;
            color: #842029;
            border: 1px solid #f5c2c7;
            padding: 0.5em 0.8em;
            border-radius: 50px;
            font-weight: 600;
        }

        .badge-soft-info {
            background-color: #cff4fc;
            color: #055160;
            border: 1px solid #b6effb;
            padding: 0.5em 0.8em;
            border-radius: 50px;
            font-weight: 600;
        }

        .badge-soft-primary {
            background-color: #cfe2ff;
            color: #084298;
            border: 1px solid #b6d4fe;
            padding: 0.5em 0.8em;
            border-radius: 50px;
            font-weight: 600;
        }

        .badge-soft-warning {
            background-color: #fff3cd;
            color: #664d03;
            border: 1px solid #ffecb5;
            padding: 0.5em 0.8em;
            border-radius: 50px;
            font-weight: 600;
        }

        /* --- BUSCADOR --- */
        .search-input {
            padding-left: 45px;
            border-radius: 50px;
            border: 1px solid #e2e8f0;
            height: 48px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.02);
            transition: all 0.3s ease;
        }

        .search-input:focus {
            border-color: var(--fiscalia-light-blue);
            box-shadow: 0 0 0 4px rgba(39, 76, 188, 0.1);
        }

        .search-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #adb5bd;
            font-size: 1.1rem;
        }

        /* --- BOTONES --- */
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--fiscalia-blue) 0%, var(--fiscalia-light-blue) 100%);
            border: none;
            color: white;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(32, 42, 68, 0.2);
        }

        .btn-primary-custom:hover {
            opacity: 0.95;
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(32, 42, 68, 0.25);
            color: white;
        }

        /* --- PAGINACIÓN --- */
        .pagination .page-link {
            color: var(--fiscalia-blue);
            border: none;
            margin: 0 2px;
            border-radius: 5px;
            transition: all 0.2s;
        }

        .pagination .page-item.active .page-link {
            background-color: var(--fiscalia-blue);
            color: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .pagination .page-link:hover {
            background-color: #e9ecef;
        }
    </style>
</head>

<body>
    <?php include __DIR__ . '/../components/status_toast.php'; ?>

    <div class="container py-4 animate-fade-in">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-5 gap-3">
            <div>
                <h1 class="h3 fw-bold text-primary mb-1">
                    <i class="bi bi-shield-check me-2"></i>Gestión de Autoridades
                </h1>
                <p class="text-muted small mb-0">Administre las autoridades internas y externas autorizadas para solicitar peritajes.</p>
            </div>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-medium" data-bs-toggle="modal" data-bs-target="#tipoAutoridadModal">
                    <i class="bi bi-list-ul me-2"></i> Tipos de Autoridad
                </button>
                <button type="button" class="btn btn-primary-custom rounded-pill px-4 py-2 fw-medium" data-bs-toggle="modal" data-bs-target="#autoridadModal">
                    <i class="bi bi-person-plus-fill me-2"></i> Nueva Autoridad
                </button>
            </div>
        </div>

        <div class="row justify-content-center mb-4">
            <div class="col-lg-8">
                <div class="position-relative">
                    <i class="bi bi-search search-icon"></i>
                    <input type="text" class="form-control search-input" id="searchInput" placeholder="Buscar por nombre, cargo, especialidad o institución...">
                </div>
            </div>
        </div>

        <div class="table-responsive table-card mb-4">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;" class="text-center">ID</th>
                        <th>Nombre Completo</th>
                        <th>Tipo de Autoridad</th>
                        <th>Detalles / Adscripción</th>
                        <th class="text-center">Estatus</th>
                        <th class="text-end pe-4">Acciones</th>
                    </tr>
                </thead>
                <tbody id="autoridadTableBody">
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <div class="spinner-border text-primary spinner-border-sm mb-2" role="status"></div>
                            <p class="small mb-0">Cargando catálogo de autoridades...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <nav aria-label="Navegación">
            <ul class="pagination justify-content-center" id="paginationContainer"></ul>
        </nav>
    </div>

    <?php
    // Inclusión de Modales
    include 'tipo_autoridad_modal.php';
    include 'autoridad_modal.php';
    include 'autoridad_edit_modal.php';
    include __DIR__ . '/../agencia/agencia_modal.php';
    ?>

    <script>
        // Variables Globales
        let currentPage = 1;
        let currentSearchTerm = '';
        const tableBody = document.getElementById('autoridadTableBody');

        // Lista de regiones inyectada desde PHP para uso en selects dinámicos
        const REGION_LIST = <?= json_encode($regiones ?? []) ?>;

        // ==========================================================================
        // 1. RENDERIZADO DE TABLA
        // ==========================================================================
        function renderTableRow(autoridad) {
            const isActive = autoridad.estatus == 1;
            const estatusClase = isActive ? 'badge-soft-success' : 'badge-soft-danger';
            const estatusTexto = isActive ? 'ACTIVO' : 'INACTIVO';

            const accionClase = isActive ? 'text-danger' : 'text-success';
            const accionIcono = isActive ? 'bi-toggle-on' : 'bi-toggle-off';
            const accionTexto = isActive ? 'Desactivar' : 'Activar';
            const accionTitulo = isActive ? 'Desactivar Autoridad' : 'Activar Autoridad';

            let tipo = autoridad.nombre_tipo_autoridad;
            let tipoBadge = 'badge-soft-primary';
            let detalle = '';

            // Lógica de visualización según tipo
            if (tipo === 'Autoridad Interna' || tipo === 'Interna') {
                tipoBadge = 'badge-soft-info';
                detalle = `<div class="d-flex flex-column">
                                <span class="fw-bold text-dark small"><i class="bi bi-building me-1 text-muted"></i>${autoridad.cargo_interno || 'Sin cargo'}</span>
                                <span class="text-muted small" style="font-size:0.75rem;">Agencia ID: ${autoridad.id_agencia || 'N/A'}</span>
                           </div>`;
            } else if (tipo === 'Externa') {
                tipoBadge = 'badge-soft-warning';
                detalle = `<div class="d-flex flex-column">
                                <span class="fw-bold text-dark small"><i class="bi bi-briefcase me-1 text-muted"></i>${autoridad.cargo_e_institucion || 'N/A'}</span>
                                <span class="text-muted small" style="font-size:0.75rem;">${autoridad.especialidad ? 'Esp: ' + autoridad.especialidad : ''}</span>
                           </div>`;
            } else {
                detalle = '<span class="text-muted fst-italic small">Detalle no disponible</span>';
            }

            const nombreCompleto = `${autoridad.nombres} ${autoridad.apellido_paterno} ${autoridad.apellido_materno || ''}`.trim();

            return `
            <tr>
                <td class="text-center text-muted fw-bold small">#${autoridad.id_autoridad}</td>
                <td class="fw-medium text-dark">${nombreCompleto}</td>
                <td><span class="badge ${tipoBadge}">${tipo}</span></td>
                <td>${detalle}</td>
                <td class="text-center"><span class="badge ${estatusClase}">${estatusTexto}</span></td>
                <td class="text-end pe-4">
                    <div class="btn-group">
                        <button class="btn btn-sm btn-light text-primary border me-1" 
                                onclick="loadAutoridadForEdit(${autoridad.id_autoridad})" 
                                data-bs-toggle="tooltip" title="Editar Información">
                            <i class="bi bi-pencil-square fs-6"></i>
                        </button>
                        <button class="btn btn-sm btn-light ${accionClase} border" 
                                onclick="toggleAutoridadStatus(${autoridad.id_autoridad}, ${autoridad.estatus})" 
                                data-bs-toggle="tooltip" title="${accionTitulo}">
                            <i class="bi ${accionIcono} fs-5"></i>
                        </button>
                    </div>
                </td>
            </tr>
            `;
        }

        function renderTableDisplay(data) {
            if (!tableBody) return;
            if (!data.autoridades || data.autoridades.length === 0) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <div class="d-flex flex-column align-items-center">
                                <i class="bi bi-inbox-fill fs-1 mb-2 opacity-25"></i>
                                <h6 class="fw-bold">No se encontraron resultados</h6>
                                <p class="small mb-0">Intente con otros términos de búsqueda.</p>
                            </div>
                        </td>
                    </tr>`;
            } else {
                const rows = data.autoridades.map(renderTableRow).join('');
                tableBody.innerHTML = rows;
                // Reinicializar tooltips
                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
                var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl)
                })
            }
            renderPagination(data.totalPages);
        }

        function renderPagination(totalPages) {
            const container = document.getElementById('paginationContainer');
            if (!container) return;

            if (totalPages <= 1) {
                container.innerHTML = '';
                return;
            }

            let paginationHTML = '';
            // Botón Anterior
            paginationHTML += `<li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
                                <a class="page-link" href="#" data-page="${currentPage - 1}">&laquo;</a>
                               </li>`;

            for (let i = 1; i <= totalPages; i++) {
                const isActive = i === currentPage ? 'active' : '';
                paginationHTML += `
                    <li class="page-item ${isActive}">
                        <a class="page-link" href="#" data-page="${i}">${i}</a>
                    </li>
                `;
            }

            // Botón Siguiente
            paginationHTML += `<li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
                                <a class="page-link" href="#" data-page="${currentPage + 1}">&raquo;</a>
                               </li>`;

            container.innerHTML = paginationHTML;

            container.querySelectorAll('.page-link').forEach(link => {
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    const newPage = parseInt(e.target.getAttribute('data-page'));
                    if (!isNaN(newPage) && newPage !== currentPage && newPage > 0 && newPage <= totalPages) {
                        fetchAndRenderData(newPage, currentSearchTerm);
                    }
                });
            });
        }

        // ==========================================================================
        // 2. CARGA DE DATOS (AJAX)
        // ==========================================================================
        async function fetchAndRenderData(page = 1, searchTerm = '') {
            const url = `index.php?controller=autoridad&action=get_paginated_data&page=${page}&search=${encodeURIComponent(searchTerm)}`;
            currentPage = page;
            currentSearchTerm = searchTerm;

            try {
                const response = await fetch(url);
                const data = await response.json();
                if (data.error) throw new Error(data.error);
                renderTableDisplay(data);
            } catch (error) {
                console.error('Error al cargar la tabla de autoridades:', error);
                tableBody.innerHTML = `<tr><td colspan="6" class="text-center text-danger py-4"><i class="bi bi-wifi-off me-2"></i>Error de conexión. Intente recargar.</td></tr>`;
            }
        }

        let searchTimer;
        document.getElementById('searchInput').addEventListener('input', function() {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => {
                fetchAndRenderData(1, this.value.trim());
            }, 300);
        });

        // ==========================================================================
        // 3. ACCIONES (TOGGLE STATUS)
        // ==========================================================================
        window.toggleAutoridadStatus = function(id_autoridad, currentStatus) {
            const accion = currentStatus == 1 ? 'desactivar' : 'activar';
            const titulo = currentStatus == 1 ? 'Desactivar autoridad' : 'Activar autoridad';
            const texto = `¿Estás seguro de que deseas <strong>${accion}</strong> esta autoridad?`;
            const icono = currentStatus == 1 ? 'warning' : 'question';
            const colorConfirm = currentStatus == 1 ? '#d33' : '#28a745';

            Swal.fire({
                title: titulo,
                html: texto,
                icon: icono,
                showCancelButton: true,
                confirmButtonColor: colorConfirm,
                cancelButtonColor: '#6c757d',
                confirmButtonText: `Sí, ${accion}`,
                cancelButtonText: 'Cancelar',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    executeToggleStatus(id_autoridad, currentStatus);
                }
            });
        };

        async function executeToggleStatus(id_autoridad, currentStatus) {
            try {
                const formData = new FormData();
                formData.append('action', 'toggle_autoridad_status');
                formData.append('id_autoridad', id_autoridad);
                formData.append('estatus', currentStatus);

                const response = await fetch('index.php?controller=autoridad', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();

                if (result.success) {
                    // CERRAR CUALQUIER MODAL ABIERTO (sin usar modalInstance)
                    cerrarTodosLosModales();

                    // Mensaje bonito con SweetAlert2
                    Swal.fire({
                        icon: 'success',
                        title: result.new_status == 1 ? '¡Activada!' : '¡Desactivada!',
                        text: result.message,
                        timer: 1800,
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-end',
                        background: result.new_status == 1 ? '#ffffffff' : '#ffffffff',
                        color: result.new_status == 1 ? '#155724' : '#721c24'
                    });

                    // RECARGAR TABLA (lo más importante)
                    recargarTabla();

                } else {
                    throw new Error(result.message || 'Error al cambiar el estatus');
                }
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: error.message,
                    timer: 3000
                });
            }
        }

        // ==========================================================================
        // 4. LÓGICA DE EDICIÓN
        // ==========================================================================

        window.loadAutoridadForEdit = async function(id_autoridad) {
            try {
                const response = await fetch(`index.php?controller=autoridad&action=get_autoridad_for_edit&id_autoridad=${id_autoridad}`);
                const data = await response.json();

                if (data.error) throw new Error(data.error);

                const nombreCompleto = `${data.nombres} ${data.apellido_paterno} ${data.apellido_materno || ''}`.trim();
                document.getElementById('edit_nombre_display').textContent = nombreCompleto;

                const dynamicContent = document.getElementById('edit_dynamic_content');
                dynamicContent.innerHTML = renderEditForm(data);

                const editModal = new bootstrap.Modal(document.getElementById('editAutoridadModal'));
                editModal.show();

            } catch (error) {
                console.error('Error:', error);
                Swal.fire('Error', 'No se pudieron cargar los datos de la autoridad.', 'error');
            }
        };

        function renderEditForm(autoridad) {
            // 1. Campos Comunes
            const commonFields = `
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted text-uppercase">Nombres</label>
                        <input type="text" class="form-control bg-light" name="nombres" value="${autoridad.nombres}" required maxlength="100">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted text-uppercase">Apellido Paterno</label>
                        <input type="text" class="form-control bg-light" name="apellido_paterno" value="${autoridad.apellido_paterno}" required maxlength="100">
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted text-uppercase">Apellido Materno</label>
                        <input type="text" class="form-control bg-light" name="apellido_materno" value="${autoridad.apellido_materno || ''}" maxlength="100">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted text-uppercase">Estatus</label>
                        <select class="form-select" name="estatus" required>
                            <option value="1" ${autoridad.estatus == 1 ? 'selected' : ''}>Activo</option>
                            <option value="0" ${autoridad.estatus == 0 ? 'selected' : ''}>Inactivo</option>
                        </select>
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted text-uppercase">Correo Electrónico</label>
                        <input type="email" class="form-control" name="correo" value="${autoridad.correo || ''}" maxlength="255">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted text-uppercase">Teléfono</label>
                        <input type="text" class="form-control" name="telefono" value="${autoridad.telefono || ''}" maxlength="20">
                    </div>
                </div>
                <hr class="my-4 border-secondary-subtle">
                <div class="mb-3">
                     <span class="badge badge-soft-primary px-3 py-2"><i class="bi bi-tag-fill me-1"></i> ${autoridad.nombre_tipo_autoridad}</span>
                </div>
            `;

            // 2. Campos Específicos
            let specificFields = '';

            if (autoridad.id_tipo_autoridad == 1) { // Interna
                specificFields = `
                    <input type="hidden" name="id_region" value="${autoridad.id_region || ''}">
                    <input type="hidden" name="id_agencia" value="${autoridad.id_agencia || ''}">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted text-uppercase">Cargo Interno</label>
                        <input type="text" class="form-control" name="cargo_interno" value="${autoridad.cargo_interno || ''}" required maxlength="255">
                    </div>
                `;
            } else if (autoridad.id_tipo_autoridad == 2) { // Externa
                specificFields = `
                    <input type="hidden" name="id_region" value="${autoridad.id_region || ''}">
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted text-uppercase">Especialidad</label>
                            <input type="text" class="form-control" name="especialidad" value="${autoridad.especialidad || ''}" maxlength="100">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted text-uppercase">Cargo / Institución</label>
                            <input type="text" class="form-control" name="cargo_e_institucion" value="${autoridad.cargo_e_institucion || ''}" required maxlength="255">
                        </div>
                    </div>
                `;
            }

            return `
                <input type="hidden" name="action" value="update_autoridad">
                <input type="hidden" name="id_autoridad" value="${autoridad.id_autoridad}">
                <input type="hidden" name="id_tipo_autoridad" value="${autoridad.id_tipo_autoridad}">
                
                ${commonFields}
                ${specificFields}
            `;
        }

        async function handleEditSubmit(e, modalInstance) {
            e.preventDefault();
            const form = e.target;
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Guardando...';

            try {
                const formData = new FormData(form);
                const response = await fetch('index.php?controller=autoridad', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();

                if (result.success) {
                    modalInstance.hide();
                    cerrarTodosLosModales();

                    Swal.fire({
                        icon: 'success',
                        title: '¡Actualizada!',
                        text: result.message,
                        timer: 1800,
                        showConfirmButton: false
                    });

                    recargarTabla(); // ← Actualiza tabla
                } else {
                    throw new Error(result.message);
                }
            } catch (error) {
                Swal.fire('Error', error.message, 'error');
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        }

        // Inicialización
        document.addEventListener('DOMContentLoaded', function() {
            fetchAndRenderData(1, '');

            const editForm = document.getElementById('formEditAutoridad');
            if (editForm) {
                editForm.addEventListener('submit', function(e) {
                    const modalEl = document.getElementById('editAutoridadModal');
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    handleEditSubmit(e, modal);
                });
            }

            // Listener para el formulario de creación
            const createForm = document.getElementById('formCreateAutoridad');
            if (createForm) {
                createForm.addEventListener('submit', async function(e) {
                    e.preventDefault();
                    const btn = this.querySelector('button[type="submit"]');
                    const originalText = btn.innerHTML;
                    btn.disabled = true;
                    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

                    try {
                        const formData = new FormData(this);
                        const response = await fetch('index.php?controller=autoridad', {
                            method: 'POST',
                            body: formData
                        });
                        const result = await response.json();

                        if (result.success) {
                            bootstrap.Modal.getInstance(document.getElementById('autoridadModal')).hide();
                            cerrarTodosLosModales(); // ← Evita congelamiento

                            Swal.fire({
                                icon: 'success',
                                title: '¡Registrada!',
                                text: result.message,
                                timer: 1800,
                                showConfirmButton: false
                            });

                            this.reset();
                            renderDynamicFields('');
                            recargarTabla(); // ← Actualiza tabla

                        } else {
                            throw new Error(result.message);
                        }
                    } catch (error) {
                        Swal.fire('Error', error.message, 'error');
                    } finally {
                        btn.disabled = false;
                        btn.innerHTML = originalText;
                    }
                });
            }
        });

        // Lógica para campos dinámicos en el modal CREAR
        function renderDynamicFields(tipoId, data = null) {
            const container = document.getElementById('dynamicFieldsContainer');
            if (!container) return;

            if (!tipoId || tipoId === "") {
                container.innerHTML = '<div class="text-center py-4 bg-light border rounded-3"><p class="text-muted small mb-0">Seleccione un tipo de autoridad para desplegar el formulario correspondiente.</p></div>';
                return;
            }

            let fieldsHTML = '';
            const regionOptions = REGION_LIST.map(r => `<option value="${r.id_region}">${r.nombre_region}</option>`).join('');

            if (tipoId == 1) { // Interna
                fieldsHTML = `
                <h6 class="fw-bold text-primary small text-uppercase mb-3 border-bottom pb-2">Detalles Internos</h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted">Región de Adscripción <span class="text-danger">*</span></label>
                        <select class="form-select" id="filter_id_region" required>
                            <option value="">Seleccione Región</option>
                            ${regionOptions}
                        </select>
                        <input type="hidden" name="id_region" id="hidden_region_interna" value="">
                    </div>
                    <div class="col-md-6" id="agenciaContainer">
                        <label class="form-label fw-bold small text-muted">Agencia</label>
                        <select class="form-select" disabled><option>Seleccione primero una región</option></select>
                    </div>
                </div>
                <div class="mb-3 mt-3">
                    <label class="form-label fw-bold small text-muted">Cargo / Puesto <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="cargo_interno" required maxlength="255" placeholder="Ej. Ministerio Público Titular">
                </div>`;
            } else { // Externa
                fieldsHTML = `
                <h6 class="fw-bold text-primary small text-uppercase mb-3 border-bottom pb-2">Detalles Externos</h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted">Región (Ubicación) <span class="text-danger">*</span></label>
                        <select class="form-select" name="id_region" required>
                            <option value="">Seleccione Región</option>
                            ${regionOptions}
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted">Especialidad</label>
                        <input type="text" class="form-control" name="especialidad" maxlength="100" placeholder="Ej. Juez de Control">
                    </div>
                </div>
                <div class="mb-3 mt-3">
                    <label class="form-label fw-bold small text-muted">Cargo e Institución <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="cargo_e_institucion" required maxlength="255" placeholder="Ej. Juez de Primera Instancia - TSJ">
                </div>`;
            }

            container.innerHTML = fieldsHTML;

            if (tipoId == 1) {
                const regionSelect = document.getElementById('filter_id_region');
                const hiddenRegion = document.getElementById('hidden_region_interna');

                regionSelect.addEventListener('change', function() {
                    hiddenRegion.value = this.value;
                    loadAgenciasByRegion();
                });
            }
        }

        // Carga de agencias (para modal CREAR)
        async function loadAgenciasByRegion() {
            const regionSelect = document.getElementById('filter_id_region');
            const container = document.getElementById('agenciaContainer');
            if (!regionSelect || !container) return;

            const idRegion = regionSelect.value;
            if (!idRegion) return;

            container.innerHTML = '<label class="form-label fw-bold small text-muted">Agencia</label><div class="spinner-border spinner-border-sm text-primary ms-2"></div>';

            try {
                const res = await fetch(`index.php?controller=autoridad&action=get_agencias_by_region&id_region=${idRegion}`);
                const agencias = await res.json();

                let html = `<label class="form-label fw-bold small text-muted">Agencia de Adscripción <span class="text-danger">*</span></label>
                            <select class="form-select" name="id_agencia" required>
                                <option value="">Seleccione Agencia</option>`;

                agencias.forEach(a => {
                    html += `<option value="${a.id_agencia}">${a.clave} - ${a.nombre_agencia}</option>`;
                });
                html += `</select>`;

                if (agencias.length === 0) {
                    html = `<label class="form-label fw-bold small text-muted">Agencia</label><div class="alert alert-warning py-2 small mb-0"><i class="bi bi-exclamation-triangle me-1"></i> No hay agencias en esta región.</div>`;
                }
                container.innerHTML = html;
            } catch (e) {
                console.error(e);
                container.innerHTML = '<span class="text-danger small">Error de conexión</span>';
            }
        }

        // RECARGAR TABLA DESPUÉS DE CUALQUIER ACCIÓN
        function recargarTablaAutoridades() {
            if (typeof fetchAndRenderData === 'function') {
                fetchAndRenderData(1, document.getElementById('searchInput')?.value || '');
            }
        }

        // RECARGAR TABLA DESPUÉS DE CUALQUIER ACCIÓN
        function recargarTabla() {
            fetchAndRenderData(currentPage, currentSearchTerm);
        }
    </script>
</body>

</html>