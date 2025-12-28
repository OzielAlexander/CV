<?php
// views/autoridad/autoridad_modal.php
$tipos_autoridad = $tipos_autoridad ?? [];
$agencias = $agencias ?? [];
$regiones = $regiones ?? [];
?>
<div class="modal fade" id="autoridadModal" tabindex="-1" aria-labelledby="autoridadModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="formCreateAutoridad" method="POST">
                <input type="hidden" name="action" value="create_autoridad">

                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="autoridadModalLabel">Registrar Nueva Autoridad</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="alert alert-warning small">
                        Seleccione el **Tipo de Autoridad** para determinar los campos de registro.
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="nombres" class="form-label">Nombres</label>
                            <input type="text" class="form-control" id="nombres" name="nombres" required maxlength="100">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="paterno" class="form-label">Apellido Paterno</label>
                            <input type="text" class="form-control" id="paterno" name="apellido_paterno" required maxlength="100">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="materno" class="form-label">Apellido Materno</label>
                            <input type="text" class="form-control" id="materno" name="apellido_materno" maxlength="100">
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="id_tipo_autoridad" class="form-label">Tipo de Autoridad</label>
                            <select class="form-select" id="id_tipo_autoridad" name="id_tipo_autoridad" required>
                                <option value="">Seleccione Tipo</option>
                                <?php foreach ($tipos_autoridad as $ta): ?>
                                    <option value="<?= htmlspecialchars($ta->id_tipo_autoridad) ?>"><?= htmlspecialchars($ta->nombre_tipo_autoridad) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="estatus" class="form-label">Estatus</label>
                            <select class="form-select" id="estatus" name="estatus" required>
                                <option value="1" selected>Activo</option>
                                <option value="0">Inactivo</option>
                            </select>
                        </div>
                    </div>

                    <hr class="my-3">

                    <div id="dynamicFieldsContainer">
                        <p class="text-muted text-center">Seleccione un tipo de autoridad para ver los campos de detalle.</p>
                    </div>

                    <div class="row mt-4 pt-3 border-top">
                        <div class="col-md-6 mb-3">
                            <label for="correo" class="form-label">Correo Electrónico</label>
                            <input type="email" class="form-control" id="correo" name="correo" maxlength="255">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input type="text" class="form-control" id="telefono" name="telefono" maxlength="20">
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" id="btnGuardarAutoridad" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Registrar Autoridad
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<script>
    window.showStatusToast = function(type, message) {
        const toast = document.createElement('div');
        toast.className = `toast align-items-center text-bg-${type === 'success' ? 'success' : 'danger'} border-0 position-fixed bottom-0 end-0 p-3`;
        toast.style.zIndex = '9999';
        toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">${message}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>`;
        document.body.appendChild(toast);
        const bsToast = new bootstrap.Toast(toast, {
            delay: 4000
        });
        bsToast.show();
        setTimeout(() => toast.remove(), 5000);
    };

    document.addEventListener('DOMContentLoaded', function() {
        const tipoAutoridadSelect = document.getElementById('id_tipo_autoridad');
        const dynamicContainer = document.getElementById('dynamicFieldsContainer');
        const REGION_LIST = <?= json_encode($regiones) ?>;
        let isUpdatingAgencias = false; // Bandera para evitar múltiples actualizaciones

        // === RENDERIZAR CAMPOS DINÁMICOS ===
        function renderDynamicFields(tipoId) {
            if (!tipoId || tipoId === "") {
                dynamicContainer.innerHTML = '<p class="text-muted text-center">Seleccione un tipo de autoridad para ver los campos de detalle.</p>';
                return;
            }

            let fieldsHTML = '';

            if (tipoId == 1) {
                let regionOptions = REGION_LIST.map(r => `<option value="${r.id_region}">${r.nombre_region}</option>`).join('');

                fieldsHTML = `
<h6 class="fw-bold">Detalles de Autoridad Interna</h6>
<div class="row">
    <div class="col-md-6 mb-3">
        <label for="filter_id_region" class="form-label">Región de Adscripción</label>
        <select class="form-select" id="filter_id_region" required>
            <option value="">Seleccione Región</option>
            ${regionOptions}
        </select>
        <input type="hidden" name="id_region" id="hidden_region_interna" value="">
    </div>
    <div class="col-md-6 mb-3" id="agenciaContainer">
        <label class="form-label">Agencia de Adscripción</label>
        <select class="form-select" disabled><option>Seleccione una región</option></select>
    </div>
</div>
<div class="row">
    <div class="col-md-12 mb-3">
        <label for="cargo_interno" class="form-label">Cargo</label>
        <input type="text" class="form-control" id="cargo_interno" name="cargo_interno" required maxlength="255">
    </div>
</div>
`;
            } else if (tipoId == 2) {
                let regionOptions = REGION_LIST.map(r => `<option value="${r.id_region}">${r.nombre_region}</option>`).join('');

                fieldsHTML = `
                    <h6 class="fw-bold">Detalles de Autoridad Externa</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="id_region_externa" class="form-label">Región de Adscripción</label>
                            <select class="form-select" id="id_region_externa" name="id_region" required>
                                <option value="">Seleccione Región</option>
                                ${regionOptions}
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="especialidad" class="form-label">Especialidad</label>
                            <input type="text" class="form-control" id="especialidad" name="especialidad" maxlength="100">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="cargo_e_institucion" class="form-label">Cargo e Institución</label>
                        <input type="text" class="form-control" id="cargo_e_institucion" name="cargo_e_institucion" required maxlength="255">
                    </div>
                `;
            }

            dynamicContainer.innerHTML = fieldsHTML;

            if (tipoId == 1) {
                const regionSelect = document.getElementById('filter_id_region');
                const hiddenRegion = document.getElementById('hidden_region_interna');

                const updateRegionAndLoadAgencias = () => {
                    const regionId = regionSelect.value;
                    hiddenRegion.value = regionId;
                    loadAgenciasByRegion();
                };

                regionSelect.removeEventListener('change', updateRegionAndLoadAgencias);
                regionSelect.addEventListener('change', updateRegionAndLoadAgencias);

                if (regionSelect.value) {
                    updateRegionAndLoadAgencias();
                }
            }
        }

        // === CARGAR AGENCIAS POR REGIÓN ===
        async function loadAgenciasByRegion() {
            const regionSelect = document.getElementById('filter_id_region');
            const agenciaContainer = document.getElementById('agenciaContainer');
            const id_region = regionSelect.value;

            if (!id_region) {
                agenciaContainer.innerHTML = `
            <div class="col-md-12">
                <label class="form-label">Agencia de Adscripción</label>
                <select class="form-select" disabled><option>Seleccione una región</option></select>
            </div>`;
                return;
            }

            try {
                const url = `index.php?controller=autoridad&action=get_agencias_by_region&id_region=${id_region}`;
                const response = await fetch(url);
                const agencias = await response.json();

                const regionName = regionSelect.options[regionSelect.selectedIndex].text;

                let selectHTML = `
            <select class="form-select" id="id_agencia" name="id_agencia" required>
                <option value="">Seleccione Agencia</option>
        `;
                agencias.forEach(a => {
                    selectHTML += `<option value="${a.id_agencia}">${a.clave} - ${a.nombre_agencia}</option>`;
                });
                selectHTML += `</select>`;

                // BOTÓN SIEMPRE PRESENTE
                const addButtonHTML = `
    <button type="button" class="btn btn-sm btn-outline-success mt-2 w-100" 
            onclick="abrirModalAgencia(${id_region})">
        <i class="bi bi-plus-circle"></i> Agregar Nueva Agencia
    </button>
`;
                // SI NO HAY AGENCIAS → mostrar mensaje + botón
                if (agencias.length === 0) {
                    agenciaContainer.innerHTML = `
                <div class="col-md-12">
                    <label class="form-label">Agencia de Adscripción</label>
                    <div class="p-3 bg-light border rounded text-center">
                        <p class="text-muted mb-2">No hay agencias registradas en esta región</p>
                        ${addButtonHTML}
                    </div>
                </div>`;
                } else {
                    // SI HAY AGENCIAS → mostrar select + botón debajo
                    agenciaContainer.innerHTML = `
                <div class="col-md-12">
                    <label class="form-label">Agencia de Adscripción</label>
                    ${selectHTML}
                    ${addButtonHTML}
                </div>`;
                }

            } catch (error) {
                console.error('Error:', error);
                agenciaContainer.innerHTML = `<div class="text-danger">Error de conexión</div>`;
            }
        }

        // === PREPARAR MODAL DE AGENCIA ===
        window.prepararModalAgencia = function(id_region, regionName) {
            const modal = document.getElementById('createAgenciaModal');
            if (!modal) return;

            const regionSelect = modal.querySelector('#region_select');
            regionSelect.value = id_region;
            regionSelect.dispatchEvent(new Event('change'));

            modal.querySelector('#agenciaModalTitle').textContent = `Agregar Agencia en ${regionName}`;
            modal.querySelector('#agenciaForm').reset();
            modal.querySelector('#clave').focus();
        };

        // === ABRIR MODAL DE AGENCIA ===
        window.abrirModalAgencia = function(id_region) {
            const regionSelect = document.getElementById('filter_id_region');
            const regionName = regionSelect.options[regionSelect.selectedIndex].text;

            // Preparar el modal de agencia
            prepararModalAgencia(id_region, regionName);

            // Mostrar el modal de agencia MANUALMENTE
            const agenciaModal = new bootstrap.Modal(document.getElementById('createAgenciaModal'), {
                backdrop: 'static',
                keyboard: false
            });
            agenciaModal.show();
        };

        // === EVENTO ASYNC PARA ACTUALIZAR AL PULSAR EL SELECT ===
        async function actualizarAgenciasAlSeleccionar(event) {
            // Prevenir que se abra el dropdown si estamos actualizando
            if (isUpdatingAgencias) {
                event.preventDefault();
                return;
            }

            const agenciaSelect = document.getElementById('id_agencia');

            if (!agenciaSelect) return;

            // Guardar el valor seleccionado actual
            const currentValue = agenciaSelect.value;
            const currentText = agenciaSelect.options[agenciaSelect.selectedIndex]?.text || '';

            // Guardar el estado del dropdown
            const wasOpen = agenciaSelect.matches(':focus');

            // Marcar que estamos actualizando
            isUpdatingAgencias = true;

            // Deshabilitar temporalmente el select
            agenciaSelect.disabled = true;
            agenciaSelect.style.opacity = '0.7';

            const regionSelect = document.getElementById('filter_id_region');
            const id_region = regionSelect.value;

            if (id_region) {
                try {
                    const url = `index.php?controller=autoridad&action=get_agencias_by_region&id_region=${id_region}`;
                    const response = await fetch(url);
                    const agencias = await response.json();

                    // Crear nuevas opciones sin reemplazar todo el HTML
                    const fragment = document.createDocumentFragment();

                    // Agregar opción por defecto
                    const defaultOption = document.createElement('option');
                    defaultOption.value = '';
                    defaultOption.textContent = 'Seleccione Agencia';
                    fragment.appendChild(defaultOption);

                    // Agregar cada agencia
                    agencias.forEach(a => {
                        const option = document.createElement('option');
                        option.value = a.id_agencia;
                        option.textContent = `${a.clave} - ${a.nombre_agencia}`;
                        fragment.appendChild(option);
                    });

                    // Reemplazar opciones manteniendo el select
                    agenciaSelect.innerHTML = '';
                    agenciaSelect.appendChild(fragment);

                    // Restaurar el valor seleccionado si existe en las nuevas opciones
                    if (currentValue && agencias.some(a => a.id_agencia == currentValue)) {
                        agenciaSelect.value = currentValue;
                    } else if (currentText && currentValue) {
                        // Si no existe exactamente, intentar encontrar por texto
                        const optionExists = Array.from(agenciaSelect.options).some(
                            opt => opt.text === currentText || opt.value === currentValue
                        );
                        if (!optionExists) {
                            agenciaSelect.value = '';
                        }
                    }

                    agenciaSelect.disabled = false;
                    agenciaSelect.style.opacity = '';

                    // Reabrir el dropdown si estaba abierto antes
                    if (wasOpen) {
                        setTimeout(() => {
                            agenciaSelect.focus();
                            // Solo abrir el dropdown si no hay eventos pendientes
                            if (!isUpdatingAgencias) {
                                agenciaSelect.click();
                            }
                        }, 50);
                    }

                    // Mostrar mensaje de éxito si hay cambios
                    if (agencias.length > 0) {
                        console.log(`Se cargaron ${agencias.length} agencias para la región ${id_region}`);
                    }

                } catch (error) {
                    console.error('Error actualizando agencias:', error);
                    agenciaSelect.innerHTML = '<option value="">Error al cargar agencias</option>';
                    agenciaSelect.disabled = false;
                    agenciaSelect.style.opacity = '';
                }
            } else {
                agenciaSelect.innerHTML = '<option value="">Seleccione una región primero</option>';
                agenciaSelect.disabled = false;
                agenciaSelect.style.opacity = '';
            }

            // Restablecer bandera después de un breve tiempo
            setTimeout(() => {
                isUpdatingAgencias = false;
            }, 300);
        }

        // === MEJOR MANEJO DE EVENTOS PARA EL SELECT ===
        document.addEventListener('mousedown', function(e) {
            // Solo manejar clic en el select de agencia
            if (e.target && e.target.id === 'id_agencia') {
                const agenciaSelect = e.target;

                // Verificar si necesitamos actualizar
                const lastUpdate = agenciaSelect.dataset.lastUpdate || 0;
                const now = Date.now();

                // Solo actualizar si ha pasado más de 10 segundos desde la última actualización
                // o si no tiene opciones válidas (solo la opción por defecto)
                const needsUpdate = (now - lastUpdate) > 10000 ||
                    agenciaSelect.options.length <= 1 ||
                    (agenciaSelect.options.length === 2 && agenciaSelect.options[1].value === '');

                if (needsUpdate && !isUpdatingAgencias) {
                    // Actualizar en segundo plano sin bloquear la interacción del usuario
                    setTimeout(() => {
                        actualizarAgenciasAlSeleccionar({
                            preventDefault: () => {}
                        });
                    }, 100);

                    // Marcar la última actualización
                    agenciaSelect.dataset.lastUpdate = now;
                }
            }
        });

        // === ACTUALIZAR DESPUÉS DE CREAR UNA AGENCIA ===
        function actualizarAgenciasDespuesDeCrear() {
            const agenciaSelect = document.getElementById('id_agencia');
            if (agenciaSelect && !isUpdatingAgencias) {
                setTimeout(() => {
                    actualizarAgenciasAlSeleccionar({
                        preventDefault: () => {}
                    });
                }, 500);
            }
        }

        // === EVENTOS ===
        tipoAutoridadSelect.addEventListener('change', function() {
            renderDynamicFields(this.value);
        });

        const modalEl = document.getElementById('autoridadModal');
        modalEl.addEventListener('show.bs.modal', function() {
            tipoAutoridadSelect.value = '';
            renderDynamicFields('');
            document.getElementById('formCreateAutoridad').reset();
        });

        async function handleCreateSubmit(e, modal) {
            e.preventDefault();
            const form = e.target;

            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Registrando...';

            try {
                const formData = new FormData(form);
                const response = await fetch('index.php?controller=autoridad', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();

                if (result.success) {
                    modal.hide();
                    Swal.fire({
                        title: '¡Registrado!',
                        text: result.message,
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false
                    });
                    if (typeof fetchAndRenderData === 'function') {
                        fetchAndRenderData(1, '');
                    }
                } else {
                    throw new Error(result.message);
                }
            } catch (error) {
                Swal.fire('Error', `Error: ${error.message}`, 'error');
                console.error('Error en creación:', error);
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        }

        // === EVENTO DE ENVÍO DEL MODAL DE AUTORIDADES ===
        // === ENVÍO DEL FORMULARIO DE AUTORIDAD (CLIC EN BOTÓN) ===
        document.getElementById('btnGuardarAutoridad')?.addEventListener('click', async function() {
            const form = document.getElementById('formCreateAutoridad');
            const modalElement = document.getElementById('autoridadModal');
            const modal = bootstrap.Modal.getInstance(modalElement);

            // Validación nativa del navegador
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            const submitBtn = this;
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Registrando...';

            try {
                const formData = new FormData(form);
                // Forzar que sea AJAX
                formData.append('action', 'create_autoridad');

                const response = await fetch('index.php?controller=autoridad', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const result = await response.json();

                if (result.success) {
                    // Cerrar modal
                    cerrarTodosLosModales();
                    // Mostrar toast de éxito
                    showStatusToast('success', result.message || 'Autoridad registrada con éxito');

                    // Limpiar formulario
                    form.reset();
                    renderDynamicFields(''); // limpia campos dinámicos
                    recargarTablaAutoridades(); // ← AQUÍ
                    // Recargar tabla
                    if (typeof fetchAndRenderData === 'function') {
                        fetchAndRenderData(1, '');
                    }
                } else {
                    throw new Error(result.message || 'Error desconocido');
                }
            } catch (error) {
                console.error('Error:', error);
                showStatusToast('danger', error.message || 'Error al registrar la autoridad');
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        });

        // === MANEJADOR PARA EL FORMULARIO DE AGENCIA (EN ESTE ARCHIVO) ===
        document.addEventListener('submit', function(e) {
            const form = e.target;
            if (form.id !== 'agenciaForm') return;

            e.preventDefault();
            e.stopPropagation(); // IMPORTANTE: Detener propagación

            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="bi bi-arrow-clockwise spinning"></i> Guardando...';

            const formData = new FormData(form);

            fetch('index.php?controller=agencia', {
                    method: 'POST',
                    body: formData,
                    credentials: 'same-origin',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(r => r.json())
                .then(result => {
                    if (result.success) {
                        // CERRAR SOLO EL MODAL DE AGENCIA - MANUALMENTE
                        const agenciaModal = document.getElementById('createAgenciaModal');

                        // Ocultar el modal de agencia
                        agenciaModal.classList.remove('show');
                        agenciaModal.style.display = 'none';
                        agenciaModal.setAttribute('aria-hidden', 'true');

                        // Remover backdrop manualmente
                        const backdrops = document.querySelectorAll('.modal-backdrop');
                        backdrops.forEach(backdrop => {
                            backdrop.remove();
                        });

                        // RESTAURAR EL MODAL DE AUTORIDADES
                        const autoridadesModal = document.getElementById('autoridadModal');
                        if (autoridadesModal) {
                            // Mostrar el backdrop solo para autoridades
                            const newBackdrop = document.createElement('div');
                            newBackdrop.className = 'modal-backdrop fade show';
                            newBackdrop.style.zIndex = '1040';
                            document.body.appendChild(newBackdrop);

                            // Asegurar que el body tenga las clases correctas
                            document.body.classList.add('modal-open');
                            document.body.style.overflow = 'hidden';
                            document.body.style.paddingRight = '17px';

                            // Restaurar el modal de autoridades
                            autoridadesModal.classList.add('show');
                            autoridadesModal.style.display = 'block';
                            autoridadesModal.style.zIndex = '1055';
                            autoridadesModal.removeAttribute('aria-hidden');

                            // Actualizar las agencias después de crear una nueva
                            setTimeout(() => {
                                actualizarAgenciasDespuesDeCrear();
                            }, 800);
                        }

                        // Recargar las agencias
                        loadAgenciasByRegion();

                        // Mostrar toast
                        showStatusToast('success', 'Agencia creada correctamente');
                    } else {
                        throw new Error(result.message || 'Error al crear agencia');
                    }
                })
                .catch(err => {
                    showStatusToast('danger', err.message || 'Error del servidor');
                    console.error(err);
                })
                .finally(() => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                });
        });
    });

    // FUNCIÓN MÁGICA: Cierra TODOS los modales de Bootstrap y limpia TODO el desastre
    function cerrarTodosLosModales() {
        // 1. Ocultar todos los modales visibles
        document.querySelectorAll('.modal.show').forEach(modal => {
            modal.classList.remove('show');
            modal.style.display = 'none';
            modal.setAttribute('aria-hidden', 'true');
            modal.removeAttribute('aria-modal');
        });

        // 2. Eliminar TODOS los backdrops (incluso los que Bootstrap no limpia)
        document.querySelectorAll('.modal-backdrop').forEach(backdrop => {
            backdrop.remove();
        });

        // 3. Restaurar el body al estado normal
        document.body.classList.remove('modal-open');
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';

        // 4. Eliminar cualquier scroll bloqueado residual
        document.documentElement.style.overflow = '';
        document.documentElement.style.paddingRight = '';
    }
</script>