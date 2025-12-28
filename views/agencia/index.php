<div class="container py-4">
    <h1 class="h3 mb-4">Gestión de Agencias del Ministerio Público</h1>

    <!-- Barra de búsqueda y filtro por REGIÓN -->
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" class="form-control search-input" id="searchAgencia"
                    placeholder="Buscar agencia o clave..." style="border-color: var(--fiscalia-blue);">
            </div>
        </div>
        <div class="col-md-4">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 rounded-start-pill ps-3"
                    style="border-color: var(--fiscalia-blue);">
                    <i class="bi bi-geo-alt text-muted"></i>
                </span>
                <select class="form-select form-select-custom border-start-0" id="filterRegion"
                    style="border-color: var(--fiscalia-blue);">
                    <option value="">Todas las Regiones</option>
                    <?php foreach ($regiones as $r): ?>
                        <option value="<?= $r->id_region ?>"><?= htmlspecialchars($r->nombre_region) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="col-md-2 text-end">
            <button type="button" class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#createAgenciaModal">
                <i class="bi bi-plus-circle me-1"></i> Nueva Agencia
            </button>
        </div>
    </div>

    <!-- Información de resultados -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <small class="text-muted">Ordenar por:</small>
            <div class="btn-group btn-group-sm ms-2" role="group">
                <button type="button" class="btn btn-outline-primary active" id="sort-nombre">
                    <i class="bi bi-sort-alpha-down"></i> Nombre A-Z
                </button>
                <button type="button" class="btn btn-outline-primary" id="sort-recientes">
                    <i class="bi bi-clock-history"></i> Más recientes
                </button>
            </div>
        </div>
        <div class="text-muted small">
            Total: <strong id="total-agencias"><?= count($agencias) ?></strong> agencias
        </div>
    </div>

    <!-- Tabla -->
    <div class="table-responsive table-card">
        <table class="table table-striped table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Clave</th>
                    <th>Nombre de Agencia</th>
                    <th>Localidad</th>
                    <th>Municipio</th>
                    <th>Región</th>
                    <th class="text-center">Estatus</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody id="agenciasTableBody">
                <!-- Cargado por AJAX -->
            </tbody>
        </table>
    </div>

    <!-- Paginación -->
    <div class="d-flex justify-content-between align-items-center mt-3">
        <div class="text-muted small">
            Página <span id="current-page">1</span> de <span id="total-pages">1</span>
        </div>
        <nav>
            <ul class="pagination pagination-sm mb-0" id="paginationContainer"></ul>
        </nav>
    </div>
</div>

<?php include 'agencia_modal.php'; ?>

<script>
    let paginaActual = 1;
    let currentSort = 'nombre';
    let currentSearch = '';
    let currentRegion = '';

    // Elementos
    const searchInput = document.getElementById('searchAgencia');
    const filterRegion = document.getElementById('filterRegion');
    const tableBody = document.getElementById('agenciasTableBody');
    const totalSpan = document.getElementById('total-agencias');
    const currentPageSpan = document.getElementById('current-page');
    const totalPagesSpan = document.getElementById('total-pages');
    const paginationContainer = document.getElementById('paginationContainer');

    document.addEventListener('DOMContentLoaded', () => {
        loadAgencias();
        setupEvents();
    });

    function setupEvents() {
        // Búsqueda
        let timeout;
        searchInput?.addEventListener('input', () => {
            clearTimeout(timeout);
            timeout = setTimeout(() => {
                currentSearch = searchInput.value.trim();
                paginaActual = 1;
                loadAgencias();
            }, 400);
        });

        // Filtro por región
        filterRegion?.addEventListener('change', () => {
            currentRegion = filterRegion.value;
            paginaActual = 1;
            loadAgencias();
        });

        // Orden
        document.getElementById('sort-nombre')?.addEventListener('click', () => {
            currentSort = 'nombre';
            updateSortButtons();
            paginaActual = 1;
            loadAgencias();
        });

        document.getElementById('sort-recientes')?.addEventListener('click', () => {
            currentSort = 'recientes';
            updateSortButtons();
            paginaActual = 1;
            loadAgencias();
        });
    }

    function updateSortButtons() {
        document.querySelectorAll('#sort-nombre, #sort-recientes')
            .forEach(b => b.classList.remove('active'));
        document.getElementById(`sort-${currentSort}`).classList.add('active');
    }

    async function loadAgencias() {
        tableBody.innerHTML = `
        <tr><td colspan="7" class="text-center py-5">
            <div class="spinner-border text-primary"></div>
            <p class="mt-2 text-muted">Cargando...</p>
        </td></tr>`;

        const params = new URLSearchParams({
            page: paginaActual,
            search: currentSearch,
            region: currentRegion,
            sort: currentSort
        });

        try {
            const res = await fetch(`ajax/agencias_data.php?${params}`, {
                credentials: 'same-origin'
            });
            const data = await res.json();

            if (!data.success) throw new Error('Error del servidor');

            renderTable(data.agencias);
            renderPagination(data.totalPages, data.currentPage);
            updateCounters(data.total, data.currentPage, data.totalPages);

        } catch (err) {
            tableBody.innerHTML = `<tr><td colspan="7" class="text-center py-5 text-danger">
            Error al cargar agencias
        </td></tr>`;
            console.error(err);
        }
    }

    function renderTable(agencias) {
        if (!agencias?.length) {
            tableBody.innerHTML = `<tr><td colspan="7" class="text-center py-5 text-muted">
            No se encontraron agencias
        </td></tr>`;
            return;
        }

        tableBody.innerHTML = agencias.map(a => `
        <tr>
            <td class="fw-bold">${a.clave}</td>
            <td class="fw-medium">${a.nombre_agencia}</td>
            <td>${a.nombre_localidad || '-'}</td>
            <td>${a.nombre_municipio || '-'}</td>
            <td><span class="badge bg-light text-dark">${a.nombre_region || 'N/A'}</span></td>
            <td class="text-center">
                <span class="badge ${a.estatus == 1 ? 'bg-success' : 'bg-danger'}">
    ${a.estatus == 1 ? 'Activa' : 'Inactiva'}
</span>
            </td>
            <td class="text-end">
                <button class="btn btn-sm ${a.estatus == 1 ? 'btn-outline-danger' : 'btn-outline-success'}"
                        onclick="toggleAgenciaStatus(${a.id_agencia}, ${a.estatus})">
                    <i class="bi ${a.estatus == 1 ? 'bi-toggle-off' : 'bi-toggle-on'} me-1"></i>
                    ${a.estatus == 1 ? 'Desactivar' : 'Activar'}
                </button>
            </td>
        </tr>
    `).join('');
    }

    function renderPagination(totalPages, currentPage) {
        if (totalPages <= 1) return paginationContainer.innerHTML = '';

        let html = '';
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
    </li>`;

        paginationContainer.innerHTML = html;
    }

    function updateCounters(total, page, pages) {
        totalSpan.textContent = total;
        currentPageSpan.textContent = page;
        totalPagesSpan.textContent = pages;
    }

    window.cambiarPagina = (p) => {
        if (p < 1) return;
        paginaActual = p;
        loadAgencias();
    };

    function toggleAgenciaStatus(id, estatus) {
        if (!confirm(`¿${estatus == 1 ? 'Desactivar' : 'Activar'} esta agencia?`)) return;

        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'index.php?controller=agencia';
        form.innerHTML = `
        <input type="hidden" name="action" value="toggle_agencia_status">
        <input type="hidden" name="id" value="${id}">
        <input type="hidden" name="estatus" value="${estatus}">
    `;
        document.body.appendChild(form);
        form.submit();
    }
</script>