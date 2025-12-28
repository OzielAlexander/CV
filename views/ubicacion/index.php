<?php
// views/ubicacion/index.php
// DISEÑO PREMIUM - Gestión de Ubicaciones (Regiones, Municipios, Localidades)
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Ubicaciones</title>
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

        /* Acordeón Estilizado */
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
        }

        .accordion-body {
            padding: 1.5rem;
            background-color: white;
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

        .table-hover tbody tr:hover {
            background-color: #f8faff;
        }

        /* Badges */
        .badge-soft-primary {
            background-color: rgba(13, 110, 253, 0.1);
            color: #0d6efd;
            border: 1px solid rgba(13, 110, 253, 0.2);
            padding: 0.5em 0.8em;
            font-weight: 600;
        }

        .badge-soft-dark {
            background-color: #e9ecef;
            color: #212529;
            border: 1px solid #ced4da;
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
    </style>
</head>

<body>
    <?php include __DIR__ . '/../components/status_toast.php'; ?>

    <div class="container-fluid px-4 animate-fade-in">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 mb-4 gap-3">
            <div>
                <h1 class="h3 fw-bold text-primary mb-0">
                    <i class="bi bi-geo-alt-fill me-2"></i>Gestión de Ubicaciones
                </h1>
                <p class="text-muted small mb-0">Administre Regiones, Municipios y Localidades del sistema.</p>
            </div>
        </div>

        <div class="accordion" id="locationAccordion">

            <!-- REGIÓN -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingRegion">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseRegion" aria-expanded="true">
                        <i class="bi bi-map me-2"></i> Regiones (<span class="fw-bold mx-1"><?= count($regiones) ?></span> registradas)
                    </button>
                </h2>
                <div id="collapseRegion" class="accordion-collapse collapse show" data-bs-parent="#locationAccordion">
                    <div class="accordion-body">
                        <div class="d-flex justify-content-end mb-3">
                            <button type="button" class="btn btn-primary-custom rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#createRegionModal">
                                <i class="bi bi-plus-lg me-1"></i> Nueva Región
                            </button>
                        </div>
                        <div class="table-responsive table-card">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Clave</th>
                                        <th>Nombre</th>                                    
                                        <th>Coordinador</th>
                                        <th>Última Actualización</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($regiones as $r): ?>
                                        <tr data-id="<?= $r->id_region ?>">
                                            <td class="text-muted small fw-bold">#<?= $r->id_region ?></td>
                                            <td><span class="badge badge-soft-primary"><?= htmlspecialchars($r->clave) ?></span></td>
                                            <td class="fw-medium"><?= htmlspecialchars($r->nombre_region) ?></td>

                                            <!-- COORDINADOR editable -->
                                            <td class="coordinador-cell">
                                                <?php if (!empty($r->coordinador_region)): ?>
                                                    <span class="coordinador-text"><?= htmlspecialchars($r->coordinador_region) ?></span>
                                                <?php else: ?>
                                                    <span class="text-muted coordinador-text"><em>Sin coordinador</em></span>
                                                <?php endif; ?>

                                                <button type="button" class="btn btn-sm btn-link text-primary edit-coordinador p-0 ms-2" style="font-size:0.8rem;">
                                                    <i class="bi bi-pencil-square"></i>
                                                </button>
                                            </td>

                                            <td class="text-muted small"><i class="bi bi-clock me-1"></i><?= $r->fua ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- MUNICIPIO -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingMunicipio">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseMunicipio">
                        <i class="bi bi-building me-2"></i> Municipios (<span id="total-municipios" class="fw-bold mx-1"><?= count($municipios) ?></span> registrados)
                    </button>
                </h2>
                <div id="collapseMunicipio" class="accordion-collapse collapse" data-bs-parent="#locationAccordion">
                    <div class="accordion-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="search-box w-50">
                                <i class="bi bi-search"></i>
                                <input type="text" class="form-control search-input" id="searchMunicipio" placeholder="Buscar municipio...">
                            </div>
                            <button type="button" class="btn btn-primary-custom rounded-pill" data-bs-toggle="modal" data-bs-target="#createMunicipioModal">
                                <i class="bi bi-plus-lg me-1"></i> Nuevo Municipio
                            </button>
                        </div>

                        <div class="table-responsive table-card">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre</th>
                                        <th>Región</th>
                                        <th>Última Act.</th>
                                        <th class="text-end pe-4">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="municipiosTableBody">
                                    <!-- Cargado por AJAX -->
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div class="text-muted small">
                                Página <span id="municipio-page">1</span> de <span id="municipio-total-pages">1</span>
                            </div>
                            <nav>
                                <ul class="pagination pagination-sm mb-0" id="municipio-pagination"></ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <!-- LOCALIDAD -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingLocalidad">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseLocalidad">
                        <i class="bi bi-geo-alt me-2"></i> Localidades (<span id="total-localidades" class="fw-bold mx-1"><?= count($localidades) ?></span> registradas)
                    </button>
                </h2>
                <div id="collapseLocalidad" class="accordion-collapse collapse" data-bs-parent="#locationAccordion">
                    <div class="accordion-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="search-box w-50">
                                <i class="bi bi-search"></i>
                                <input type="text" class="form-control search-input" id="searchLocalidad" placeholder="Buscar localidad...">
                            </div>
                            <button type="button" class="btn btn-primary-custom rounded-pill" data-bs-toggle="modal" data-bs-target="#createLocalidadModal">
                                <i class="bi bi-plus-lg me-1"></i> Nueva Localidad
                            </button>
                        </div>

                        <div class="table-responsive table-card">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre</th>
                                        <th>Abrev.</th>
                                        <th>Municipio</th>
                                        <th>C.P.</th>
                                        <th>Descripción</th>
                                        <th>Última Act.</th>
                                        <th class="text-end pe-4">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="localidadesTableBody">
                                    <!-- Cargado por AJAX -->
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div class="text-muted small">
                                Página <span id="localidad-page">1</span> de <span id="localidad-total-pages">1</span>
                            </div>
                            <nav>
                                <ul class="pagination pagination-sm mb-0" id="localidad-pagination"></ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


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

        /* Badges */
        .badge-soft-primary {
            background-color: var(--fiscalia-blue) !important;
            color: white !important;
            border: 1px solid var(--fiscalia-blue);
            padding: 0.5em 0.8em;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .badge-soft-dark {
            background-color: #343a40 !important;
            color: white !important;
            border: 1px solid #343a40;
            padding: 0.5em 0.8em;
            font-weight: 600;
        }

        .badge-soft-success {
            background-color: rgba(25, 135, 84, 0.1);
            color: #198754;
            font-weight: 600;
            padding: 0.5em 0.8em;
            border: 1px solid rgba(25, 135, 84, 0.2);
        }

        .badge-soft-danger {
            background-color: rgba(220, 53, 69, 0.1);
            color: #dc3545;
            font-weight: 600;
            padding: 0.5em 0.8em;
            border: 1px solid rgba(220, 53, 69, 0.2);
        }

        /* ACORDEONES CON DEGRADADO AZUL FISCALÍA */
        .accordion-item {
            border: 1px solid rgba(32, 42, 68, 0.15);
            border-radius: 10px !important;
            overflow: hidden;
            margin-bottom: 1.2rem;
            box-shadow: 0 4px 12px rgba(32, 42, 68, 0.08);
            background-color: white;
        }

        .accordion-button {
            background: linear-gradient(135deg, var(--fiscalia-blue) 0%, var(--fiscalia-light-blue) 100%);
            color: white;
            border: none;
            font-weight: 600;
            padding: 1.3rem 1.5rem;
            font-size: 1.05rem;
            transition: all 0.3s ease;
        }

        .accordion-button:not(.collapsed) {
            background: linear-gradient(135deg, var(--fiscalia-light-blue) 0%, #3a6bff 100%);
            color: white;
            box-shadow: none;
        }

        .accordion-button:hover {
            background: linear-gradient(135deg, var(--fiscalia-light-blue) 0%, #4a7bff 100%);
            color: white;
            transform: translateY(-1px);
        }

        .accordion-button:not(.collapsed):hover {
            background: linear-gradient(135deg, #3a6bff 0%, #5a8bff 100%);
            color: white;
        }

        .accordion-button::after {
            filter: brightness(0) invert(1);
            /* Flecha blanca */
            background-size: 1.1rem;
            transition: transform 0.3s ease;
        }

        .accordion-button:focus {
            box-shadow: 0 0 0 0.25rem rgba(32, 42, 68, 0.25);
            border-color: var(--fiscalia-blue);
        }

        .accordion-body {
            padding: 1.8rem;
            background-color: var(--fiscalia-bg);
            border-top: 1px solid rgba(32, 42, 68, 0.1);
        }

        /* Tablas */
        .table-card {
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            background-color: white;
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
            border-bottom: 2px solid var(--fiscalia-light-blue);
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
            background-color: rgba(32, 42, 68, 0.04);
        }

        /* Botones de acción */
        .btn-group .btn {
            border-radius: 6px;
            transition: all 0.2s ease;
        }

        .btn-group .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        /* Iconos dentro de los acordeones */
        .accordion-button i {
            font-size: 1.1rem;
            opacity: 0.95;
        }

        /* Contador dentro del título del acordeón */
        .accordion-button .fw-bold {
            font-size: 1em;
            background-color: rgba(255, 255, 255, 0.2);
            padding: 2px 8px;
            border-radius: 12px;
            margin-left: 4px;
        }
    </style>

    <?php include 'region_modal.php'; ?>
    <?php include 'municipio_modal.php'; ?>
    <?php include 'localidad_modal.php'; ?>
    <?php include 'edit_modal.php'; ?>


    <script>
        document.querySelectorAll('.edit-coordinador').forEach(btn => {
            btn.addEventListener('click', function() {
                const tr = this.closest('tr');
                const id = tr.dataset.id;
                const cell = tr.querySelector('.coordinador-cell');
                const currentText = cell.querySelector('.coordinador-text').textContent.trim();

                // Crear input temporal
                const input = document.createElement('input');
                input.type = 'text';
                input.value = currentText === 'Sin coordinador' ? '' : currentText;
                input.className = 'form-control form-control-sm d-inline-block';
                input.style.width = '220px';

                const saveBtn = document.createElement('button');
                saveBtn.className = 'btn btn-sm btn-success ms-2';
                saveBtn.innerHTML = '<i class="bi bi-check"></i>';

                const cancelBtn = document.createElement('button');
                cancelBtn.className = 'btn btn-sm btn-secondary ms-1';
                cancelBtn.innerHTML = '<i class="bi bi-x"></i>';

                // Reemplazar contenido
                cell.innerHTML = '';
                cell.appendChild(input);
                cell.appendChild(saveBtn);
                cell.appendChild(cancelBtn);
                input.focus();

                const finish = (success = true) => {
                    location.reload(); // más simple, o puedes volver a pintar el <span> sin reload
                };

                saveBtn.onclick = () => {
                    const nuevo = input.value.trim();
                    fetch('index.php?controller=ubicacion', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded'
                            },
                            body: new URLSearchParams({
                                action: 'update_coordinador',
                                id_region: id,
                                coordinador: nuevo
                            })
                        })
                        .then(r => r.json())
                        .then(data => {
                            if (data.success) {
                                finish();
                            } else {
                                alert('Error: ' + data.msg);
                            }
                        });
                };

                cancelBtn.onclick = () => finish(false);
            });
        });
    </script>

    <script>
        // Datos PHP a JS
        const regionesList = <?= json_encode($regiones) ?>;
        const municipiosList = <?= json_encode($municipios) ?>;

        function buildSelectOptions(list, valueKey, labelKey, selectedId) {
            let options = '<option value="">-- Seleccione --</option>';
            list.forEach(item => {
                const selected = (item[valueKey] == selectedId) ? 'selected' : '';
                options += `<option value="${item[valueKey]}" ${selected}>${item[labelKey]}</option>`;
            });
            return options;
        }

        document.addEventListener('DOMContentLoaded', function() {
            const editModal = document.getElementById('editModal');
            if (editModal) {
                editModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    const dataType = button.getAttribute('data-type');
                    const data = {
                        id: button.getAttribute('data-id'),
                        name: button.getAttribute('data-name'),
                        clave: button.getAttribute('data-clave'),
                        regionId: button.getAttribute('data-region-id'),
                        municipioId: button.getAttribute('data-municipio-id'),
                        cp: button.getAttribute('data-cp'),
                        desc: button.getAttribute('data-desc'),
                        abrev: button.getAttribute('data-abrev'), // <-- Dato clave
                    };

                    const modalTitle = editModal.querySelector('.modal-title');
                    const modalBody = editModal.querySelector('.modal-body');
                    const form = editModal.querySelector('form');

                    modalTitle.innerHTML = `<i class="bi bi-pencil-square me-2"></i>Editar ${dataType.charAt(0).toUpperCase() + dataType.slice(1)}`;
                    form.querySelector('input[name="action"]').value = `update_${dataType}`;

                    let htmlContent = `<input type="hidden" name="id_${dataType}" value="${data.id}">
                                       <div class="mb-3"><label class="form-label fw-bold small text-muted">Nombre</label>
                                       <input type="text" class="form-control" name="nombre" value="${data.name}" required></div>`;

                    if (dataType === 'region') {
                        htmlContent += `<div class="mb-3"><label class="form-label fw-bold small text-muted">Clave</label><input type="text" class="form-control" name="clave" value="${data.clave}" required></div>`;
                    } else if (dataType === 'municipio') {
                        htmlContent += `<div class="mb-3"><label class="form-label fw-bold small text-muted">Región</label><select class="form-select" name="id_region" required>${buildSelectOptions(regionesList, 'id_region', 'nombre_region', data.regionId)}</select></div>`;
                    } else if (dataType === 'localidad') {
                        // ⭐️ FORMULARIO DE EDICIÓN LOCALIDAD CORREGIDO
                        htmlContent += `
                            <div class="mb-3"><label class="form-label fw-bold small text-muted">Abreviatura</label>
                            <input type="text" class="form-control" name="abrev" value="${data.abrev || ''}" required maxlength="20"></div>
                            
                            <div class="mb-3"><label class="form-label fw-bold small text-muted">Código Postal</label>
                            <input type="text" class="form-control" name="cp" value="${data.cp || ''}"></div>
                            
                            <div class="mb-3"><label class="form-label fw-bold small text-muted">Descripción / Dirección</label>
                            <textarea class="form-control" name="descripcion" rows="2">${data.desc || ''}</textarea></div>
                            
                            <div class="mb-3"><label class="form-label fw-bold small text-muted">Municipio</label>
                            <select class="form-select" name="id_municipio" required>${buildSelectOptions(municipiosList, 'id_municipio', 'nombre_municipio', data.municipioId)}</select></div>`;
                    }
                    modalBody.innerHTML = htmlContent;
                });
            }
        });

        window.prepareDeleteForm = function(id, type) {
            if (confirm(`¿Está seguro de eliminar ${type} con ID ${id}?`)) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'index.php?controller=ubicacion';
                form.innerHTML = `<input type="hidden" name="action" value="delete_${type}"><input type="hidden" name="id" value="${id}">`;
                document.body.appendChild(form);
                form.submit();
            }
        };
    </script>
    <script>
        let municipioPage = 1;
        let localidadPage = 1;
        let municipioSearch = '';
        let localidadSearch = '';

        document.addEventListener('DOMContentLoaded', () => {
            loadMunicipios();
            loadLocalidades();

            // Búsqueda Municipios
            document.getElementById('searchMunicipio')?.addEventListener('input', function() {
                clearTimeout(this.timeout);
                this.timeout = setTimeout(() => {
                    municipioSearch = this.value.trim();
                    municipioPage = 1;
                    loadMunicipios();
                }, 400);
            });

            // Búsqueda Localidades
            document.getElementById('searchLocalidad')?.addEventListener('input', function() {
                clearTimeout(this.timeout);
                this.timeout = setTimeout(() => {
                    localidadSearch = this.value.trim();
                    localidadPage = 1;
                    loadLocalidades();
                }, 400);
            });
        });

        // === MUNICIPIOS ===
        async function loadMunicipios() {
            const tbody = document.getElementById('municipiosTableBody');
            tbody.innerHTML = '<tr><td colspan="5" class="text-center py-4"><div class="spinner-border text-primary"></div></td></tr>';

            const params = new URLSearchParams({
                page: municipioPage,
                search: municipioSearch,
                type: 'municipio'
            });

            try {
                const res = await fetch(`ajax/ubicacion_data.php?${params}`);
                const data = await res.json();

                renderMunicipios(data.items);
                renderPagination('municipio', data.totalPages, data.currentPage);
                document.getElementById('total-municipios').textContent = data.total;
            } catch (e) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-danger text-center">Error al cargar</td></tr>';
            }
        }

        function renderMunicipios(items) {
            const tbody = document.getElementById('municipiosTableBody');
            if (!items.length) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">No se encontraron municipios</td></tr>';
                return;
            }

            tbody.innerHTML = items.map(m => `
        <tr>
            <td class="text-muted small fw-bold">#${m.id_municipio}</td>
            <td class="fw-medium">${m.nombre_municipio}</td>
            <td><span class="badge badge-soft-dark">${m.nombre_region}</span></td>
            <td class="text-muted small"><i class="bi bi-clock me-1"></i>${m.fua}</td>
            <td class="text-end pe-4">
                <button class="btn btn-sm btn-light text-primary me-1" data-bs-toggle="modal" data-bs-target="#editModal"
                    data-type="municipio" data-id="${m.id_municipio}" data-name="${m.nombre_municipio}" data-region-id="${m.id_region}">
                    <i class="bi bi-pencil-square"></i>
                </button>
            </td>
        </tr>
    `).join('');
        }

        // === LOCALIDADES ===
        async function loadLocalidades() {
            const tbody = document.getElementById('localidadesTableBody');
            tbody.innerHTML = '<tr><td colspan="8" class="text-center py-4"><div class="spinner-border text-primary"></div></td></tr>';

            const params = new URLSearchParams({
                page: localidadPage,
                search: localidadSearch,
                type: 'localidad'
            });

            try {
                const res = await fetch(`ajax/ubicacion_data.php?${params}`);
                const data = await res.json();

                renderLocalidades(data.items);
                renderPagination('localidad', data.totalPages, data.currentPage);
                document.getElementById('total-localidades').textContent = data.total;
            } catch (e) {
                tbody.innerHTML = '<tr><td colspan="8" class="text-danger text-center">Error al cargar</td></tr>';
            }
        }

        function renderLocalidades(items) {
            const tbody = document.getElementById('localidadesTableBody');
            if (!items.length) {
                tbody.innerHTML = '<tr><td colspan="8" class="text-center text-muted py-4">No se encontraron localidades</td></tr>';
                return;
            }

            tbody.innerHTML = items.map(l => `
        <tr>
            <td class="text-muted small fw-bold">#${l.id_localidad}</td>
            <td class="fw-bold text-dark">${l.nombre_localidad}</td>
            <td><span class="badge bg-light text-dark border">${l.abrev_localidad || 'N/A'}</span></td>
            <td>${l.nombre_municipio}</td>
            <td class="small">${l.codigo_postal || 'N/A'}</td>
            <td class="small text-muted text-truncate" style="max-width:150px;">${l.descripcion || '-'}</td>
            <td class="text-muted small">${new Date(l.fua).toLocaleDateString('es-MX')}</td>
            <td class="text-end pe-4">
                <button class="btn btn-sm btn-light text-primary me-1" data-bs-toggle="modal" data-bs-target="#editModal"
                    data-type="localidad" data-id="${l.id_localidad}" data-name="${l.nombre_localidad}"
                    data-abrev="${l.abrev_localidad || ''}" data-municipio-id="${l.id_municipio}"
                    data-cp="${l.codigo_postal || ''}" data-desc="${l.descripcion || ''}">
                    <i class="bi bi-pencil-square"></i>
                </button>
                
            </td>
        </tr>
    `).join('');
        }

        // === PAGINACIÓN GENÉRICA ===
        function renderPagination(type, totalPages, currentPage) {
            const container = document.getElementById(type + '-pagination');
            const pageSpan = document.getElementById(type + '-page');
            const totalPagesSpan = document.getElementById(type + '-total-pages');

            pageSpan.textContent = currentPage;
            totalPagesSpan.textContent = totalPages;

            if (totalPages <= 1) {
                container.innerHTML = '';
                return;
            }

            let html = `
        <li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
            <a class="page-link" href="#" onclick="changePage('${type}', ${currentPage - 1}); return false;">Anterior</a>
        </li>`;

            for (let i = 1; i <= totalPages; i++) {
                if (i === 1 || i === totalPages || Math.abs(i - currentPage) <= 2) {
                    html += `<li class="page-item ${i === currentPage ? 'active' : ''}">
                <a class="page-link" href="#" onclick="changePage('${type}', ${i}); return false;">${i}</a>
            </li>`;
                } else if (Math.abs(i - currentPage) === 3) {
                    html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                }
            }

            html += `<li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
        <a class="page-link" href="#" onclick="changePage('${type}', ${currentPage + 1}); return false;">Siguiente</a>
    </li>`;

            container.innerHTML = html;
        }

        function changePage(type, page) {
            if (page < 1) return;
            if (type === 'municipio') {
                municipioPage = page;
                loadMunicipios();
            } else {
                localidadPage = page;
                loadLocalidades();
            }
        }
    </script>
</body>

</html>