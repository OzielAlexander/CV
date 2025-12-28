<?php
// views/cuenta/index.php
$title = "Mi Cuenta - Cambio de Contraseña";
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">

            <div class="card shadow border-0 rounded-4 overflow-hidden">
                <div class="card-header bg-primary text-white text-center py-4">
                    <h3 class="mb-0 fw-bold">
                        <i class="bi bi-person-lock me-3"></i> Mi Cuenta
                    </h3>
                    <p class="mb-0 mt-2 opacity-90">Cambia tu contraseña de forma segura</p>
                </div>

                <?php if (isset($_GET['force_password_change'])): ?>
                    <div class="alert alert-warning alert-dismissible fade show">
                        <strong>¡Cambio de contraseña obligatorio!</strong><br>
                        Por seguridad, debes cambiar tu contraseña ahora. No podrás usar el sistema hasta hacerlo.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="card-body p-5">

                    <div class="text-center mb-5">
                        <div class="bg-primary-subtle rounded-circle d-inline-flex p-4">
                            <i class="bi bi-person-circle text-primary fs-1"></i>
                        </div>
                        <h4 class="mt-3 fw-bold"><?php echo htmlspecialchars($_SESSION['user']['nombres'] . ' ' . $_SESSION['user']['apellido_paterno']); ?></h4>
                        <span class="badge bg-primary bg-opacity-20 text-primary px-3 py-2">
                            <?php echo htmlspecialchars($_SESSION['user']['rol'] ?? 'Usuario'); ?>
                        </span>
                    </div>

                    <form id="formCambiarPassword" class="needs-validation" novalidate>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Contraseña Actual</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-key"></i></span>
                                <input type="password" class="form-control form-control-lg" name="password_actual" required placeholder="Ingresa tu contraseña actual">
                                <div class="invalid-feedback">Obligatorio</div>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-bold">Nueva Contraseña</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                    <input type="password" class="form-control" name="password_nuevo" required minlength="6" placeholder="Mínimo 6 caracteres">
                                    <div class="invalid-feedback">Mínimo 6 caracteres</div>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-bold">Confirmar Nueva</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-check-circle"></i></span>
                                    <input type="password" class="form-control" name="password_confirmar" required placeholder="Repite la contraseña">
                                    <div class="invalid-feedback">Las contraseñas no coinciden</div>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" id="btnGuardar" class="btn btn-primary btn-lg rounded-pill shadow">
                                <i class="bi bi-shield-check me-2"></i>
                                Actualizar Contraseña
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.getElementById('formCambiarPassword').addEventListener('submit', async function(e) {
        e.preventDefault();

        const form = this;
        const btn = document.getElementById('btnGuardar');
        const original = btn.innerHTML;

        if (!form.checkValidity()) {
            form.classList.add('was-validated');
            return;
        }

        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Guardando...';

        const formData = new FormData(form);
        formData.append('action', 'cambiar_password');

        try {
            const res = await fetch('index.php?controller=cuenta', {
                method: 'POST',
                body: formData
            });

            const data = await res.json();

            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: '¡Listo!',
                    text: data.message,
                    timer: 2500,
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-end'
                });
                form.reset();
                form.classList.remove('was-validated');
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: data.message,
                    confirmButtonText: 'Entendido'
                });
            }
        } catch (err) {
            Swal.fire('Error', 'Error de conexión', 'error');
        } finally {
            btn.disabled = false;
            btn.innerHTML = original;
        }
    });

    // Validación en tiempo real
    document.querySelector('[name="password_confirmar"]').addEventListener('input', function() {
        if (this.value !== document.querySelector('[name="password_nuevo"]').value) {
            this.setCustomValidity('Las contraseñas no coinciden');
        } else {
            this.setCustomValidity('');
        }
    });
</script>