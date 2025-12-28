<?php
// views/perfil/index.php
// ⭐️ REDISEÑADO: Perfil de Usuario con Estilo Premium
?>

<style>
    :root {
        --fiscalia-blue: #202A44;
        --fiscalia-light-blue: #274CBC;
    }

    .card-header-fiscalia {
        background: linear-gradient(135deg, var(--fiscalia-blue) 0%, var(--fiscalia-light-blue) 100%);
        border-bottom: 4px solid var(--fiscalia-blue);
    }

    .btn-primary-custom {
        background: linear-gradient(135deg, var(--fiscalia-blue) 0%, var(--fiscalia-light-blue) 100%);
        border: none;
        color: white;
        transition: all 0.3s ease;
    }

    .btn-primary-custom:hover {
        opacity: 0.9;
        transform: translateY(-2px);
        color: white;
    }

    /* Animaciones */
    @keyframes fadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fade-in {
        animation: fadeIn 0.5s ease-out;
    }

    .animate-slide-in-up {
        animation: slideInUp 0.5s ease-out forwards;
        opacity: 0;
    }

    /* Icono de perfil */
    .profile-avatar {
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%);
        color: var(--fiscalia-blue);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3.5rem;
        margin: 0 auto;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }
</style>

<div class="container-fluid px-4 animate-fade-in">

    <div class="d-flex align-items-center justify-content-between mt-4 mb-4">
        <h1 class="h2 fw-bold text-primary mb-0">Mi Perfil</h1>
        <span class="text-muted small">Administración de cuenta</span>
    </div>

    <div class="row">
        <div class="col-12">
            <?php
            if (isset($_GET['status'])) {
                $status = $_GET['status'];
                $msg = isset($_GET['msg']) ? urldecode($_GET['msg']) : '';

                if ($status === 'success') {
                    echo '<div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-check-circle-fill fs-4 me-3"></i>
                                <div><strong>¡Éxito!</strong> ' . htmlspecialchars($msg) . '</div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                          </div>';
                } elseif ($status === 'error') {
                    echo '<div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert">
                             <div class="d-flex align-items-center">
                                <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
                                <div><strong>Error:</strong> ' . htmlspecialchars($msg) . '</div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                          </div>';
                }
            }
            ?>
        </div>
    </div>

    <div class="row g-4">

        <div class="col-lg-5 col-md-12 animate-slide-in-up" style="animation-delay: 100ms;">
            <div class="card shadow border-0 h-100">
                <div class="card-header card-header-fiscalia text-white py-3 text-center">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-person-lines-fill me-2"></i>Datos Personales</h5>
                </div>
                <div class="card-body p-4">

                    <div class="text-center mb-4">
                        <div class="profile-avatar mb-3">
                            <i class="bi bi-person"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-1">
                            <?php echo htmlspecialchars(($datos_usuario['nombres'] ?? '') . ' ' . ($datos_usuario['apellido_paterno'] ?? '')); ?>
                        </h5>
                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">
                            <?php
                            // Intentamos obtener el rol de varias formas posibles
                            $rol_mostrar = $datos_usuario['nombre_rol'] ?? $datos_usuario['rol'] ?? 'Sin Rol Asignado';
                            echo htmlspecialchars(ucfirst($rol_mostrar));
                            ?>
                        </span>
                    </div>

                    <hr class="my-4 opacity-10">

                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary small text-uppercase">Nombre Completo</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-person-badge text-muted"></i></span>
                            <input type="text" class="form-control bg-light border-0 fw-medium text-dark"
                                value="<?php echo htmlspecialchars(($datos_usuario['nombres'] ?? '') . ' ' . ($datos_usuario['apellido_paterno'] ?? '') . ' ' . ($datos_usuario['apellido_materno'] ?? '')); ?>" readonly>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary small text-uppercase">Usuario / Correo</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-envelope text-muted"></i></span>
                            <input type="text" class="form-control bg-light border-0 fw-medium text-dark"
                                value="<?php echo htmlspecialchars($datos_usuario['correo'] ?? 'N/A'); ?>" readonly>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary small text-uppercase">ID Personal</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-hash text-muted"></i></span>
                            <input type="text" class="form-control bg-light border-0 fw-medium text-dark"
                                value="<?php echo htmlspecialchars($datos_usuario['id_personal'] ?? 'N/A'); ?>" readonly>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-lg-7 col-md-12 animate-slide-in-up" style="animation-delay: 200ms;">
            <div class="card shadow border-0 h-100">
                <div class="card-header bg-dark text-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-shield-lock-fill me-2"></i> Seguridad de la Cuenta</h5>
                </div>
                <div class="card-body p-4">

                    <div class="alert alert-light border border-light-subtle shadow-sm mb-4 d-flex align-items-start">
                        <i class="bi bi-info-circle-fill text-info fs-4 me-3 mt-1"></i>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">Actualizar Contraseña</h6>
                            <p class="mb-0 small text-muted">
                                Por razones de seguridad, se recomienda cambiar su contraseña periódicamente.
                                Asegúrese de usar una combinación segura.
                            </p>
                        </div>
                    </div>

                    <?php
                    $current_controller = $_GET['controller'] ?? 'perfil';
                    // Si estamos en 'bodega' es bodegaindex.php, etc. 
                    // Asumiremos bodegaindex.php ya que dijiste que estás en bodega, 
                    // pero idealmente esto debería ser dinámico.
                    $action_url = basename($_SERVER['PHP_SELF']) . "?controller=perfil&action=updatePassword";
                    ?>

                    <form action="<?php echo $action_url; ?>" method="POST">

                        <div class="mb-4">
                            <label for="password_actual" class="form-label fw-bold">Contraseña Actual</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-key"></i></span>
                                <input type="password" class="form-control form-control-lg" id="password_actual" name="password_actual" placeholder="Ingrese su contraseña actual" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="password_nuevo" class="form-label fw-bold">Nueva Contraseña</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                    <input type="password" class="form-control" id="password_nuevo" name="password_nuevo" placeholder="Mínimo 6 caracteres" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="password_confirmar" class="form-label fw-bold">Confirmar Nueva</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-check2-circle"></i></span>
                                    <input type="password" class="form-control" id="password_confirmar" name="password_confirmar" placeholder="Repita la nueva contraseña" required>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary-custom px-4 py-2 btn-lg">
                                <i class="bi bi-save2-fill me-2"></i> Actualizar Contraseña
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>