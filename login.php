<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso - Fiscalía General del Estado</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --fiscalia-blue: #202A44;
            --fiscalia-light-blue: #274CBC;
            --fiscalia-gold: #D4AF37;
            --fiscalia-success: #198754;
            --modal-recovery-bg: #f5f8ff;
            --accent-gold: #FFD700;
            /* Oro para el nuevo efecto */
        }

        body,
        html {
            height: 100%;
            font-family: 'Inter', sans-serif;
            overflow: hidden;
            background-color: #f8f9fa;
        }

        .login-wrapper {
            height: 100vh;
            display: flex;
            width: 100%;
        }

        /* Lado Izquierdo: Branding e Imagen */
        .brand-side {
            flex: 1;
            background: linear-gradient(135deg, var(--fiscalia-blue) 0%, #1a2238 100%);
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            text-align: center;
            padding: 40px;
            overflow: hidden;
        }

        .brand-pattern {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: radial-gradient(rgba(255, 255, 255, 0.1) 1px, transparent 1px);
            background-size: 20px 20px;
            opacity: 0.5;
        }

        /* Círculos decorativos animados */
        .circle-decor {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.03);
            animation: float 10s infinite ease-in-out;
            /* Añadido pulso para más vida */
            box-shadow: 0 0 50px rgba(39, 76, 188, 0.5);
        }

        .c1 {
            width: 300px;
            height: 300px;
            top: -50px;
            left: -50px;
        }

        .c2 {
            width: 500px;
            height: 500px;
            bottom: -100px;
            right: -100px;
            animation-delay: 2s;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        /* ⭐️ Nuevo: Animación de Brillo para el Logo ⭐️ */
        @keyframes shine {
            0% {
                box-shadow: 0 0 10px rgba(255, 255, 255, 0.5), 0 0 20px var(--accent-gold);
            }

            50% {
                box-shadow: 0 0 20px rgba(255, 255, 255, 0.8), 0 0 30px var(--accent-gold);
            }

            100% {
                box-shadow: 0 0 10px rgba(255, 255, 255, 0.5), 0 0 20px var(--accent-gold);
            }
        }

        .brand-logo {
            width: 120px;
            height: 120px;
            background: white;
            border-radius: 50%;
            padding: 15px;
            margin-bottom: 30px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.4);
            z-index: 2;
            animation: fadeInDown 1s ease-out, shine 3s infinite ease-in-out 1s;
            /* Agregamos brillo */
        }

        .brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .brand-title {
            font-size: 2.8rem;
            /* Tamaño más grande */
            font-weight: 800;
            /* Más audaz */
            margin-bottom: 10px;
            z-index: 2;
            /* Mantenemos las animaciones y forzamos opacidad para visibilidad */
            animation: fadeInUp 1s ease-out 0.3s forwards;
            opacity: 1;
            /* Forzar visible */
            letter-spacing: 2px;
            /* Espaciado extra */
            text-shadow: 0 0 10px var(--fiscalia-light-blue);
            /* Sombra de texto sutil */
        }

        .brand-subtitle {
            font-size: 1.1rem;
            opacity: 0.8;
            z-index: 2;
            max-width: 80%;
            animation: fadeInUp 1s ease-out 0.6s forwards;
            opacity: 0.8;
            /* Forzar visible */
        }

        /* ⭐️ Nuevo: Separador Decorativo de Oro/Gradiente ⭐️ */
        .brand-divider {
            width: 50%;
            height: 3px;
            background: linear-gradient(90deg, transparent 0%, var(--fiscalia-gold) 50%, transparent 100%);
            margin: 15px 0;
            animation: slideInFromRight 1s ease-out 0.8s forwards;
            opacity: 0;
        }

        /* Lado Derecho: Formulario */
        .form-side {
            width: 500px;
            background: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 60px;
            position: relative;
            box-shadow: -10px 0 30px rgba(0, 0, 0, 0.15);
            animation: slideInFromRight 1s ease-out;
        }

        @keyframes slideInFromRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }


        .login-header {
            margin-bottom: 40px;
        }

        .login-header h3 {
            font-weight: 700;
            color: var(--fiscalia-blue);
            margin-bottom: 10px;
        }

        .login-header p {
            color: #6c757d;
        }

        /* Campos de formulario animados */
        .form-floating>.form-control {
            border: none;
            border-bottom: 2px solid #e9ecef;
            border-radius: 0;
            padding-left: 0;
            padding-right: 0;
            box-shadow: none !important;
            background: transparent;
        }

        .form-floating>.form-control:focus {
            border-bottom-color: var(--fiscalia-light-blue);
            box-shadow: 0 1px 0 0 var(--fiscalia-light-blue);
        }

        .form-floating>label {
            padding-left: 0;
            color: #adb5bd;
        }

        .form-floating>.form-control:focus~label,
        .form-floating>.form-control:not(:placeholder-shown)~label {
            color: var(--fiscalia-light-blue);
            transform: scale(0.85) translateY(-0.5rem) translateX(0);
        }

        .btn-login {
            background: var(--fiscalia-blue);
            color: white;
            padding: 15px;
            border-radius: 8px;
            font-weight: 600;
            width: 100%;
            margin-top: 30px;
            transition: all 0.2s ease-in-out;
            border: none;
        }

        .btn-login:hover {
            background: linear-gradient(135deg, var(--fiscalia-light-blue) 0%, var(--fiscalia-blue) 100%);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(39, 76, 188, 0.4);
        }

        .forgot-password {
            text-align: right;
            margin-top: 10px;
        }

        .forgot-password a {
            color: var(--fiscalia-light-blue);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .forgot-password a:hover {
            text-decoration: underline;
        }

        .footer-copy {
            position: absolute;
            bottom: 20px;
            left: 0;
            width: 100%;
            text-align: center;
            font-size: 0.8rem;
            color: #adb5bd;
        }

        /* Estilos del Modal de Recuperación */
        #forgotPasswordModal .modal-header {
            background: linear-gradient(90deg, var(--fiscalia-light-blue), var(--fiscalia-blue));
            color: white;
            border-bottom: none;
            border-radius: 12px 12px 0 0;
        }

        #forgotPasswordModal .modal-content {
            border-radius: 12px;
            overflow: hidden;
            background-color: var(--modal-recovery-bg);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        #forgotPasswordModal .btn-primary {
            background: var(--fiscalia-blue);
            border: none;
            transition: all 0.2s;
        }

        #forgotPasswordModal .btn-primary:hover {
            background: var(--fiscalia-light-blue);
            box-shadow: 0 4px 8px rgba(39, 76, 188, 0.3);
            transform: translateY(-1px);
        }

        /* Responsive */
        @media (max-width: 992px) {
            .login-wrapper {
                flex-direction: column;
            }

            .brand-side {
                flex: 0 0 30%;
                padding: 20px;
            }

            .brand-logo {
                width: 80px;
                height: 80px;
                margin-bottom: 10px;
            }

            .brand-title {
                font-size: 1.5rem;
            }

            .brand-subtitle {
                font-size: 0.9rem;
                display: none;
            }

            .form-side {
                width: 100%;
                flex: 1;
                padding: 40px 20px;
                border-radius: 30px 30px 0 0;
                margin-top: -20px;
            }
        }
    </style>
</head>

<body>

    <div class="login-wrapper">

        <div class="brand-side">
            <div class="brand-pattern"></div>
            <div class="circle-decor c1"></div>
            <div class="circle-decor c2"></div>

            <div class="brand-logo">
                <img src="img/logo.png" alt="FGE Logo" onerror="this.style.display='none'; this.parentElement.innerHTML='<i class=\'fas fa-balance-scale fa-3x text-primary\'></i>'">
            </div>

            <div class="brand-title" style="opacity: 1;">SIGEP</div>

            <div class="brand-divider"></div>
            <div class="brand-subtitle" style="opacity: 0.8;">
                Sistema Integral de Gestión Pericial<br>
                Fiscalía General del Estado de Guerrero
            </div>

            <div class="mt-5 small" style="opacity: 0.9; font-style: italic;">
                "La justicia es la base de la confianza pública."
            </div>
        </div>

        <div class="form-side">
            <div class="login-header">
                <h3>Bienvenido de nuevo</h3>
                <p>Ingresa tus credenciales para acceder a la plataforma.</p>
            </div>

            <form id="loginForm" method="POST" action="index.php?controller=login&action=authenticate">

                <div class="form-floating mb-4">
                    <input type="text" class="form-control" id="correo" name="correo" placeholder="name@example.com" required>
                    <label for="correo"><i class="far fa-envelope me-2"></i>Correo Electrónico o Usuario</label>
                </div>

                <div class="form-floating mb-2">
                    <input type="password" class="form-control" id="contrasena" name="contrasena" placeholder="Contraseña" required>
                    <label for="contrasena"><i class="fas fa-lock me-2"></i>Contraseña</label>
                </div>

                <div class="forgot-password">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#forgotPasswordModal">¿Olvidaste tu contraseña?</a>
                </div>

                <button type="submit" class="btn-login">
                    <span id="btnText">Ingresar al Sistema</span>
                    <span id="btnSpinner" class="spinner-border spinner-border-sm ms-2 d-none" role="status" aria-hidden="true"></span>
                </button>

            </form>

            <div class="mt-4 text-center">
                <small class="text-muted">
                    <i class="fas fa-info-circle me-1"></i>
                    Tu contraseña inicial es tu <strong>número de empleado</strong>.
                </small>
            </div>

            <div class="footer-copy">
                &copy; <?php echo date('Y'); ?> FGE Guerrero. Todos los derechos reservados.
            </div>
        </div>

    </div>

    <div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">
                        <i class="fas fa-question-circle me-2"></i> Recuperación de Acceso
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4" style="background-color: var(--modal-recovery-bg);">
                    <p class="text-muted mb-4">
                        Ingresa tu correo electrónico institucional. Si el correo está registrado, recibirás una nueva contraseña temporal.
                    </p>
                    <form id="forgotPasswordForm">
                        <div class="form-floating mb-3">
                            <input type="email" class="form-control" id="recoveryEmail" name="recoveryEmail" placeholder="name@example.com" required>
                            <label for="recoveryEmail"><i class="far fa-envelope me-2"></i> Correo Electrónico</label>
                        </div>
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                                Enviar Contraseña Temporal
                            </button>
                        </div>
                    </form>
                    <div id="recoveryMessage" class="mt-3 d-none"></div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Función para resetear el estado del botón de login
        function resetButton() {
            const btn = document.querySelector('.btn-login');
            const btnText = document.getElementById('btnText');
            const btnSpinner = document.getElementById('btnSpinner');

            if (btn) btn.disabled = false;
            if (btnText) btnText.textContent = 'Ingresar al Sistema';
            if (btnSpinner) btnSpinner.classList.add('d-none');
            if (btn) {
                // Restaurar el estilo original
                btn.classList.remove('btn-success');
                btn.style.background = 'var(--fiscalia-blue)';
            }
        }

        // Lógica de Login (CORREGIDA para usar data.user_data)
        // Lógica de Login COMPLETA + FORZADO DE CAMBIO DE CONTRASEÑA
        document.getElementById('loginForm').addEventListener('submit', async (e) => {
            e.preventDefault();

            const btn = document.querySelector('.btn-login');
            const btnText = document.getElementById('btnText');
            const btnSpinner = document.getElementById('btnSpinner');
            const formData = new FormData(e.target);

            // Estado: Cargando
            btn.disabled = true;
            btnText.textContent = 'Verificando credenciales...';
            btnSpinner.classList.remove('d-none');

            // Función para resetear botón en caso de error
            const resetButton = () => {
                btn.disabled = false;
                btnText.textContent = 'Iniciar Sesión';
                btnSpinner.classList.add('d-none');
                btn.style.background = ''; // vuelve al color original
            };

            try {
                const res = await fetch('index.php?controller=login&action=authenticate', {
                    method: 'POST',
                    body: formData
                });

                // Si el servidor devuelve error 500 o HTML, esto fallará → catch
                const data = await res.json();

                if (data.success) {
                    const user = data.user_data;
                    const nombreCompleto = `${user.nombres} ${user.apellido_paterno} ${user.apellido_materno || ''}`.trim();
                    const numEmpleado = user.num_empleado || 'No asignado';

                    // === CASO 1: DEBE CAMBIAR CONTRASEÑA OBLIGATORIAMENTE ===
                    if (data.force_password_change) {
                        // Cambiar botón a "advertencia"
                        btn.style.background = '#ffc107'; // amarillo de Bootstrap
                        btnText.textContent = 'Cambio requerido';

                        Swal.fire({
                            icon: 'warning',
                            title: 'Cambio de contraseña obligatorio',
                            html: `
                        <p>Hola <strong>${nombreCompleto}</strong>,</p>
                        <p>Por políticas de seguridad, <strong>debes cambiar tu contraseña ahora</strong>.</p>
                        <small class="text-muted">No podrás usar el sistema hasta que lo hagas.</small>
                    `,
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            allowEnterKey: false,
                            showConfirmButton: true,
                            confirmButtonText: 'Cambiar contraseña ahora',
                            confirmButtonColor: '#dc3545',
                            timer: null // sin auto-cerrar
                        }).then(() => {
                            // Redirigir directamente al perfil con flag
                            window.location.href = data.redirect;
                        });

                        return; // importante: salir para no mostrar el "bienvenido normal"
                    }

                    // === CASO 2: LOGIN NORMAL (sin cambio forzado) ===
                    btn.style.background = 'var(--fiscalia-success)';
                    btnText.textContent = '¡Acceso concedido!';
                    btnSpinner.classList.add('d-none');

                    Swal.fire({
                        icon: 'success',
                        title: `¡Bienvenido, ${nombreCompleto}!`,
                        html: `
                <div class="text-start mt-3">
                    <p class="mb-2"><strong>Rol:</strong> <span style="color: var(--fiscalia-light-blue);">${user.rol || 'Usuario'}</span></p>
                    <p class="mb-0"><strong>Núm. Empleado:</strong> <span class="text-success fw-bold">#${numEmpleado}</span></p>
                </div>
                `,
                        timer: 3000,
                        timerProgressBar: true,
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        customClass: {
                            popup: 'animated fadeIn faster'
                        }
                    }).then(() => {
                        window.location.href = data.redirect;
                    });

                } else {
                    // === ERROR DE CREDENCIALES ===
                    Swal.fire({
                        icon: 'error',
                        title: 'Acceso Denegado',
                        text: data.message || 'Credenciales incorrectas o usuario inactivo.',
                        confirmButtonText: 'Intentar de nuevo',
                        confirmButtonColor: '#dc3545'
                    });
                    resetButton();
                }

            } catch (err) {
                console.error('Error en login:', err);
                Swal.fire({
                    icon: 'error',
                    title: 'Error del servidor',
                    text: 'No se pudo conectar con el sistema. Intenta más tarde.',
                    confirmButtonText: 'OK'
                });
                resetButton();
            }
        });

        // Lógica de Recuperación de Contraseña
        document.getElementById('forgotPasswordForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const email = document.getElementById('recoveryEmail').value;
            const msgDiv = document.getElementById('recoveryMessage');
            const btn = this.querySelector('button');

            // Preparar datos para enviar al controlador
            const formData = new FormData();
            formData.append('email_recuperacion', email);

            // UI: Mostrar "Enviando..."
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Enviando...';

            // Resetear la clase del mensaje antes de usar
            if (msgDiv) {
                msgDiv.classList.add('d-none');
                msgDiv.className = 'mt-3 alert';
            }

            try {
                // AQUÍ SE HACE EL ENVÍO REAL
                const response = await fetch('index.php?controller=login&action=recover_password', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    msgDiv.classList.add('alert-success');
                    msgDiv.innerHTML = '<i class="fas fa-check-circle me-1"></i> ' + data.message;
                    this.reset();
                } else {
                    msgDiv.classList.add('alert-danger');
                    msgDiv.innerHTML = '<i class="fas fa-exclamation-circle me-1"></i> ' + data.message;
                }
            } catch (error) {
                console.error(error);
                msgDiv.classList.add('alert-danger');
                msgDiv.innerHTML = 'Error de conexión con el servidor.';
            } finally {
                msgDiv.classList.remove('d-none');
                btn.disabled = false;
                btn.textContent = 'Enviar Contraseña Temporal';
            }
        });
    </script>
</body>

</html>