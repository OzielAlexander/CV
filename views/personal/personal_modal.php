<?php
// views/personal/personal_modal.php
// DISEÑO PREMIUM - Modal de Registro de Personal

$roles = $roles ?? [];
$regiones = $regiones ?? [];
$materias = $materias ?? [];
?>

<div class="modal fade" id="createPersonalModal" tabindex="-1" aria-labelledby="createPersonalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">

            <div class="modal-header bg-primary text-white" style="background: linear-gradient(135deg, var(--fiscalia-blue) 0%, var(--fiscalia-light-blue) 100%);">
                <h5 class="modal-title fw-bold" id="createPersonalModalLabel">
                    <i class="bi bi-person-plus-fill me-2"></i>Registrar Nuevo Funcionario
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="index.php?controller=personal" method="POST">
                <input type="hidden" name="action" value="create_personal">

                <div class="modal-body p-4">

                    <h6 class="text-primary fw-bold text-uppercase mb-3 small border-bottom pb-2">
                        <i class="bi bi-person-vcard-fill me-2"></i>Datos de Identificación
                    </h6>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary small">
                                Identificador <span class="text-danger">*</span>
                            </label>

                            <!-- Checkbox para cambiar comportamiento -->
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="no_adscrito" onchange="cambiarTipoIdentificador()">
                                <label class="form-check-label small text-muted" for="no_adscrito">
                                    Empleado no adscrito → usar Cédula Profesional
                                </label>
                            </div>

                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0" id="iconoIdentificador">
                                    <i class="bi bi-card-heading"></i>
                                </span>
                                <input
                                    type="text"
                                    class="form-control bg-light border-start-0 ps-2"
                                    id="num_empleado"
                                    name="num_empleado"
                                    placeholder="12345"
                                    required
                                    maxlength="5"
                                    oninput="validarIdentificador(this)"
                                    style="text-transform: uppercase;">
                                <div class="invalid-feedback" id="errorMsg"></div>
                            </div>
                            <small class="text-muted mt-1" id="ayudaTexto">Debe contener exactamente 5 dígitos</small>
                        </div>
                        <div class="col-md-6">
                            <label for="nombres" class="form-label fw-bold text-secondary small">Nombres <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-person"></i></span>
                                <input type="text" class="form-control bg-light border-start-0 ps-2" id="nombres" name="nombres" required maxlength="100">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="paterno" class="form-label fw-bold text-secondary small">Apellido Paterno <span class="text-danger">*</span></label>
                            <input type="text" class="form-control bg-light" id="paterno" name="apellido_paterno" required maxlength="100">
                        </div>
                        <div class="col-md-6">
                            <label for="materno" class="form-label fw-bold text-secondary small">Apellido Materno</label>
                            <input type="text" class="form-control bg-light" id="materno" name="apellido_materno" maxlength="100">
                        </div>
                    </div>

                    <h6 class="text-primary fw-bold text-uppercase mb-3 small border-bottom pb-2">
                        <i class="bi bi-envelope-at-fill me-2"></i>Información de Contacto
                    </h6>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="correo" class="form-label fw-bold text-secondary small">Correo Institucional <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope"></i></span>
                                <input type="email" class="form-control bg-light border-start-0 ps-2" id="correo" name="correo" placeholder="usuario@fiscalia.gob.mx" required maxlength="255">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="telefono" class="form-label fw-bold text-secondary small">Teléfono / Ext.</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-telephone"></i></span>
                                <input type="text" class="form-control bg-light border-start-0 ps-2" id="telefono" name="telefono" maxlength="20">
                            </div>
                        </div>
                    </div>

                    <h6 class="text-primary fw-bold text-uppercase mb-3 small border-bottom pb-2">
                        <i class="bi bi-shield-lock-fill me-2"></i>Configuración de Acceso
                    </h6>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="rol" class="form-label fw-bold text-secondary small">Rol de Sistema <span class="text-danger">*</span></label>
                            <select class="form-select bg-light border-primary" id="rol" name="rol_id" required>
                                <option value="">Seleccione...</option>
                                <?php foreach ($roles as $r): ?>
                                    <option value="<?= htmlspecialchars($r->id_rol) ?>">
                                        <?= htmlspecialchars($r->nombre_rol) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="region" class="form-label fw-bold text-secondary small">Región Asignada</label>
                            <select class="form-select bg-light" id="region" name="id_region">
                                <option value="">Seleccione...</option>
                                <?php foreach ($regiones as $r): ?>
                                    <option value="<?= htmlspecialchars($r->id_region) ?>">
                                        <?= htmlspecialchars($r->clave . ' - ' . $r->nombre_region) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="estatus" class="form-label fw-bold text-secondary small">Estatus Inicial</label>
                            <select class="form-select bg-light" id="estatus" name="estatus" required>
                                <option value="1" selected>Activo</option>
                                <option value="0">Inactivo</option>
                            </select>
                        </div>
                    </div>

                    <div id="especialidadContainer" class="mt-4 pt-3 border-top border-dashed d-none bg-opacity-10 bg-primary p-3 rounded">
                    </div>

                    <div class="alert alert-light border border-light-subtle d-flex align-items-start mt-4 mb-0 rounded-3" role="alert">
                        <i class="bi bi-key-fill text-warning fs-5 me-3 mt-1"></i>
                        <div class="small text-muted">
                            <strong>Nota de Seguridad:</strong> La contraseña temporal se establecerá automáticamente igual al <u>Número de Empleado</u>. El usuario deberá cambiarla al iniciar sesión.
                        </div>
                    </div>

                </div>

                <div class="modal-footer bg-light border-top-0 px-4 py-3">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary-custom px-4 shadow-sm">
                        <i class="bi bi-save2-fill me-2"></i>Guardar Funcionario
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function cambiarTipoIdentificador() {
    const check = document.getElementById('no_adscrito');
    const input = document.getElementById('num_empleado');
    const ayuda = document.getElementById('ayudaTexto');
    const icono = document.getElementById('iconoIdentificador');
    const error = document.getElementById('errorMsg');

    if (check.checked) {
        // Cédula profesional
        input.placeholder = "Ej. ABC1234567";
        input.maxLength = 20;
        input.value = input.value.replace(/\D/g, '').substring(0,5); // limpia si venía número
        ayuda.textContent = "Cédula Profesional (letras y números, máx. 20)";
        icono.innerHTML = '<i class="bi bi-award"></i>';
    } else {
        // Número de empleado
        input.placeholder = "12345";
        input.maxLength = 5;
        input.value = input.value.replace(/\D/g, '').substring(0,5);
        ayuda.textContent = "Debe contener exactamente 5 dígitos";
        icono.innerHTML = '<i class="bi bi-card-heading"></i>';
    }
    input.classList.remove('is-invalid');
    error.textContent = '';
}

function validarIdentificador(input) {
    const check = document.getElementById('no_adscrito').checked;
    const valor = input.value.trim();
    const error = document.getElementById('errorMsg');

    input.classList.remove('is-invalid');
    error.textContent = '';

    if (valor === '') return;

    if (!check) {
        // Solo números + exactamente 5
        if (!/^\d{5}$/.test(valor)) {
            input.classList.add('is-invalid');
            error.textContent = 'Debe ser exactamente 5 dígitos';
        }
    } else {
        // Cédula: solo letras mayúsculas y números, 5-20
        input.value = valor.toUpperCase().replace(/[^A-Z0-9]/g, '');
        if (!/^[A-Z0-9]{5,20}$/.test(input.value)) {
            input.classList.add('is-invalid');
            error.textContent = 'Cédula inválida (5-20 caracteres alfanuméricos)';
        }
    }
}

// Convertir nombres a mayúsculas automáticamente
document.querySelectorAll('#nombres, #paterno, #materno').forEach(campo => {
    campo.addEventListener('input', function() {
        this.value = this.value.toUpperCase();
    });
});

// Teléfono solo números, máximo 12
document.getElementById('telefono')?.addEventListener('input', function() {
    this.value = this.value.replace(/\D/g, '').substring(0,12);
});
</script>