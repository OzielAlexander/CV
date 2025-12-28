<?php
// views/agencia/agencia_modal.php
$regiones = $regiones ?? []; // Se recibe desde el controller
?>
<div class="modal fade" id="createAgenciaModal" tabindex="-1" aria-labelledby="createAgenciaModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="agenciaForm" action="index.php?controller=agencia" method="POST">
                <input type="hidden" name="action" id="agenciaAction" value="create_agencia">
                <input type="hidden" name="id_agencia" id="agenciaId" value="">

                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="agenciaModalTitle">Registrar Nueva Agencia</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="clave" class="form-label">Clave (Ej: MP-NOR-1)</label>
                            <input type="text" class="form-control" id="clave" name="clave" required maxlength="50">
                        </div>
                        <div class="col-md-8 mb-3">
                            <label for="nombre" class="form-label">Nombre de Agencia</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" required maxlength="255">
                        </div>
                    </div>

                    <h6 class="mt-3">Ubicación Geográfica</h6>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="region_select" class="form-label">Región</label>
                            <select class="form-select" id="region_select" required>
                                <option value="">Seleccione Región</option>
                                <?php foreach ($regiones as $r): ?>
                                    <option value="<?= htmlspecialchars($r->id_region) ?>"><?= htmlspecialchars($r->nombre_region) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="municipio_select" class="form-label">Municipio</label>
                            <select class="form-select" id="municipio_select" required disabled>
                                <option value="">Seleccione Municipio</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="localidad_select" class="form-label">Localidad</label>
                            <select class="form-select" id="localidad_select" name="id_localidad" required disabled>
                                <option value="">Seleccione Localidad</option>
                            </select>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary" id="saveButton">Guardar Agencia</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('agenciaForm');
        const saveButton = document.getElementById('saveButton');
        const modalTitle = document.getElementById('agenciaModalTitle');
        const actionInput = document.getElementById('agenciaAction');
        const idInput = document.getElementById('agenciaId');

        const regionSelect = document.getElementById('region_select');
        const municipioSelect = document.getElementById('municipio_select');
        const localidadSelect = document.getElementById('localidad_select');
        const baseUrl = 'index.php?controller=agencia&action=';

        // === CASCADA DE UBICACIÓN (Región → Municipio → Localidad) ===
        function resetSelect(select, placeholder, disabled = true) {
            select.innerHTML = `<option value="">${placeholder}</option>`;
            select.disabled = disabled;
        }

        regionSelect.addEventListener('change', async function () {
            const id_region = this.value;
            resetSelect(municipioSelect, 'Cargando Municipios...', true);
            resetSelect(localidadSelect, 'Seleccione Localidad', true);

            if (!id_region) return;

            try {
                const response = await fetch(`${baseUrl}get_municipios_by_region&id_region=${id_region}`);
                const municipios = await response.json();

                municipioSelect.innerHTML = '<option value="">Seleccione Municipio</option>';
                municipios.forEach(m => {
                    municipioSelect.innerHTML += `<option value="${m.id_municipio}">${m.nombre_municipio}</option>`;
                });
                municipioSelect.disabled = false;
            } catch (err) {
                console.error('Error cargando municipios:', err);
                resetSelect(municipioSelect, 'Error al cargar', false);
            }
        });

        municipioSelect.addEventListener('change', async function () {
            const id_municipio = this.value;
            resetSelect(localidadSelect, 'Cargando Localidades...', true);

            if (!id_municipio) return;

            try {
                const response = await fetch(`${baseUrl}get_localidades_by_municipio&id_municipio=${id_municipio}`);
                const localidades = await response.json();

                localidadSelect.innerHTML = '<option value="">Seleccione Localidad</option>';
                localidades.forEach(l => {
                    localidadSelect.innerHTML += `<option value="${l.id_localidad}">${l.nombre_localidad}</option>`;
                });
                localidadSelect.disabled = false;
            } catch (err) {
                console.error('Error cargando localidades:', err);
                resetSelect(localidadSelect, 'Error al cargar', false);
            }
        });

        // === ENVÍO DEL FORMULARIO CON AJAX (LO QUE SOLUCIONA LA PANTALLA NEGRA) ===
        form.addEventListener('submit', async function (e) {
            e.preventDefault(); // Evita el envío normal (pantalla negra)

            const isEdit = actionInput.value === 'update_agencia';
            const originalText = saveButton.innerHTML;

            saveButton.disabled = true;
            saveButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Guardando...';

            try {
                const formData = new FormData(form);

                const response = await fetch('index.php?controller=agencia', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    // Cerrar modal
                    bootstrap.Modal.getInstance(document.getElementById('createAgenciaModal')).hide();

                    // Toast bonito
                    showStatusToast('success', result.message || (isEdit ? 'Agencia actualizada con éxito' : 'Agencia registrada con éxito'));

                    // Recargar página (o solo la tabla si tienes función de recarga)
                    setTimeout(() => location.reload(), 1200);

                } else {
                    showStatusToast('danger', result.message || 'Error al guardar la agencia');
                }
            } catch (error) {
                console.error('Error:', error);
                showStatusToast('danger', 'Error de conexión con el servidor');
            } finally {
                saveButton.disabled = false;
                saveButton.innerHTML = originalText;
            }
        });

        // === FUNCIÓN PARA EDITAR (cuando abras el modal con datos) ===
        window.editarAgencia = function (agencia) {
            modalTitle.textContent = 'Editar Agencia';
            actionInput.value = 'update_agencia';
            idInput.value = agencia.id_agencia;

            document.getElementById('clave').value = agencia.clave;
            document.getElementById('nombre').value = agencia.nombre_agencia;

            // Aquí deberías cargar región, municipio y localidad si tienes los datos
            // (puedes pasarlos desde PHP o hacer otra llamada)
            saveButton.textContent = 'Actualizar Agencia';
        };

        // === FUNCIÓN PARA NUEVA AGENCIA (resetear modal) ===
        document.getElementById('createAgenciaModal').addEventListener('hidden.bs.modal', function () {
            form.reset();
            modalTitle.textContent = 'Registrar Nueva Agencia';
            actionInput.value = 'create_agencia';
            idInput.value = '';
            saveButton.textContent = 'Guardar Agencia';
            resetSelect(municipioSelect, 'Seleccione Municipio', true);
            resetSelect(localidadSelect, 'Seleccione Localidad', true);
            regionSelect.value = '';
        });
    });

    // === TOAST BONITO (ya lo tenías, lo dejo mejorado) ===
    function showStatusToast(type, message) {
        const bg = type === 'success' ? 'success' : 'danger';
        const icon = type === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill';

        const toast = document.createElement('div');
        toast.className = `toast align-items-center text-white bg-${bg} border-0 position-fixed bottom-0 end-0 p-3`;
        toast.style.zIndex = 9999;
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">
                    <i class="bi bi-${icon} me-2"></i> ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        `;
        document.body.appendChild(toast);
        const bsToast = new bootstrap.Toast(toast, { delay: 4000 });
        bsToast.show();
        setTimeout(() => toast.remove(), 5000);
    }
</script>