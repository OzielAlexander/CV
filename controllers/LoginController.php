<?php
// controllers/LoginController.php

require_once __DIR__ . '/../models/PersonalModel.php';
require_once __DIR__ . '/../services/SessionManager.php';
require_once __DIR__ . '/../services/EmailService.php';
// ⭐️ NUEVO: Importar el AuditLogger
require_once __DIR__ . '/../services/AuditLogger.php';

class LoginController
{
    private $model;
    private $emailService;

    public function __construct()
    {
        $this->model = new PersonalModel();
        $this->emailService = new EmailService();
    }

    public function handleRequest()
    {
        $action = $_GET['action'] ?? 'show';
        switch ($action) {
            case 'authenticate':
                $this->authenticate();
                break;

            case 'recover_password':
                $this->recoverPassword();
                break;

            case 'logout':
                $this->logout();
                break;
            default:
                include __DIR__ . '/../views/login.php';
                break;
        }
    }

    /**
     * Autenticación de usuarios con validaciones de rol y asignación.
     */
    private function authenticate()
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            exit;
        }

        $correo = trim($_POST['correo'] ?? '');
        $password = $_POST['contrasena'] ?? '';
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

        if (empty($correo) || empty($password)) {
            echo json_encode(['success' => false, 'message' => 'Faltan datos obligatorios.']);

            // ⭐️ REGISTRO: Intento fallido por datos incompletos
            AuditLogger::log(
                'Login',
                'Fallo de Login',
                "Intento de login fallido: Datos incompletos. Correo: {$correo}, IP: {$ip}"
            );
            exit;
        }

        // Buscar usuario por correo
        $user = $this->model->findByCorreo($correo);
        $user_id = $user->id_personal ?? 0;
        $user_nombre = $user->nombres . ' ' . $user->apellido_paterno ?? $correo;

        // 1. Validar existencia y estatus
        if (!$user || $user->estatus != 1) {
            // ⭐️ REGISTRO: Fallo por usuario/estatus
            AuditLogger::log(
                'Login',
                'Fallo de Login',
                "Intento de login fallido: Usuario no encontrado o inactivo. Correo: {$correo}, IP: {$ip}"
            );

            echo json_encode(['success' => false, 'message' => 'Usuario no encontrado o inactivo.']);
            exit;
        }

        // 2. Validar contraseña
        if (!password_verify($password, $user->contrasena_hash)) {
            // ⭐️ REGISTRO: Fallo por contraseña
            AuditLogger::log(
                'Login',
                'Fallo de Login',
                "Intento de login fallido: Contraseña incorrecta. Usuario: {$user_nombre} (ID: {$user_id}), IP: {$ip}"
            );

            echo json_encode(['success' => false, 'message' => 'Contraseña incorrecta.']);
            exit;
        }

        // 3. === VALIDACIÓN ESPECIAL PARA OFICIALÍA Y BODEGA (Mantenida) ===
        $is_role_allowed = true;
        $error_message = '';

        if ($user->rol_id == 3) { // Oficialía
            if (method_exists($this->model, 'estaAsignadoAOficialia')) {
                $asignado = $this->model->estaAsignadoAOficialia($user->id_personal);
                if (!$asignado) {
                    $is_role_allowed = false;
                    $error_message = 'No estás asignado a ninguna Oficialía de Servicios Periciales activa.';
                }
            }
        }

        if ($user->rol_id == 4) { // Bodega
            if (method_exists($this->model, 'estaAsignadoABodega')) {
                $asignado = $this->model->estaAsignadoABodega($user->id_personal);
                if (!$asignado) {
                    $is_role_allowed = false;
                    $error_message = 'No estás asignado a ninguna Bodega Pericial activa.';
                }
            }
        }

        if (!$is_role_allowed) {
            // ⭐️ REGISTRO: Fallo por restricción de rol
            AuditLogger::log(
                'Login',
                'Fallo de Login',
                "Login bloqueado por restricción de rol/asignación. Usuario: {$user_nombre} (ID: {$user_id}), Rol: {$user->rol_id}, IP: {$ip}"
            );
            echo json_encode(['success' => false, 'message' => $error_message]);
            exit;
        }

        // 4. Login Exitoso
        SessionManager::login($user);

        if (!empty($user->requiere_cambio_password) && $user->requiere_cambio_password == 1) {

            $redirect = match ((int)$user->rol_id) {
                1 => 'index.php?controller=cuenta&force_password_change=1',
                2 => 'peritajesindex.php?controller=perfil&force_password_change=1',
                3 => 'oficialia.php?controller=perfil&force_password_change=1',
                4 => 'bodegaindex.php?controller=perfil&force_password_change=1',
                default => 'index.php?controller=cuenta&force_password_change=1'
            };

            echo json_encode([
                'success' => true,
                'force_password_change' => true,
                'redirect' => $redirect,
                'message' => 'Debes cambiar tu contraseña por seguridad.',
                'user_data' => [  // ← ¡AQUÍ ESTÁ LA CLAVE!
                    'nombres' => $user->nombres,
                    'apellido_paterno' => $user->apellido_paterno,
                    'apellido_materno' => $user->apellido_materno ?? '',
                    'num_empleado' => $user->num_empleado,
                    'rol' => $user->nombre_rol
                ]
            ]);
            exit;
        }

        // ⭐️ REGISTRO: Éxito de Login
        AuditLogger::log(
            'Login',
            'Login Exitoso',
            "Inicio de sesión exitoso. Usuario: {$user_nombre} (ID: {$user_id}, Rol: {$user->nombre_rol}), IP: {$ip}"
        );

        $redirect = match ((int)$user->rol_id) {
            1 => 'index.php',                                           // Admin → página principal
            2 => 'peritajesindex.php?controller=dashboard',             // Perito
            3 => 'oficialia.php?controller=solicitudes#',               // Oficialía (con hash)
            4 => 'bodegaindex.php?controller=dashboard',               // Bodega
            default => 'index.php'
        };

        // Devolver los datos del usuario para el SweetAlert
        echo json_encode([
            'success' => true,
            'redirect' => $redirect,
            'user_data' => [
                'nombres' => $user->nombres,
                'apellido_paterno' => $user->apellido_paterno,
                'apellido_materno' => $user->apellido_materno ?? '',
                'num_empleado' => $user->num_empleado,
                'rol' => $user->nombre_rol
            ]
        ]);
        exit;
    }

    /**
     * Procesa la solicitud de recuperación de contraseña.
     */
    private function recoverPassword()
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            exit;
        }

        $correo = trim($_POST['email_recuperacion'] ?? '');
        $user = $this->model->findByCorreo($correo);

        if (!$user) {
            AuditLogger::log('Login', 'Fallo Recuperación', "Correo no encontrado: {$correo}");
            echo json_encode(['success' => false, 'message' => 'El correo no está registrado.']);
            exit;
        }

        // MÉTODO NUEVO: Todo en uno, atómico
        $tempPassword = $this->model->generarContrasenaTemporalParaRecuperacion($user->id_personal);

        if (!$tempPassword) {
            AuditLogger::log('Login', 'Fallo Recuperación', "Error al actualizar contraseña temporal para ID: {$user->id_personal}");
            echo json_encode(['success' => false, 'message' => 'Error interno. Intenta más tarde.']);
            exit;
        }

        $mensajeHTML = "
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: auto; padding: 20px;'>
            <h2>Hola, {$user->nombres}</h2>
            <p>Se ha generado una nueva contraseña temporal para tu cuenta en <strong>SIGEP</strong>.</p>
            <div style='background:#f0f8ff; padding:20px; font-size:22px; font-weight:bold; text-align:center; border-left:6px solid #274CBC; margin:25px 0;'>
                {$tempPassword}
            </div>
            <p><strong>Ingresa ahora y cámbiala de inmediato.</strong></p>
            <p><small>Si no solicitaste esto, contacta al administrador urgentemente.</small></p>
        </div>
    ";

        $enviado = $this->emailService->sendEmail($correo, $user->nombres, "Recuperación de Contraseña - SIGEP", $mensajeHTML);

        if ($enviado) {
            AuditLogger::log('Login', 'Recuperación Exitosa', "Contraseña temporal enviada a {$user->nombres} {$user->apellido_paterno} (ID: {$user->id_personal})");
            echo json_encode(['success' => true, 'message' => 'Contraseña temporal enviada a tu correo.']);
        } else {
            // Aunque no se envíe el correo, la contraseña ya está cambiada y el flag activado
            AuditLogger::log('Login', 'Recuperación Parcial', "Contraseña generada pero correo falló - Usuario ID: {$user->id_personal}");
            echo json_encode(['success' => true, 'message' => 'Contraseña generada. Contacta al administrador para obtenerla.']);
        }
        exit;
    }

    /**
     * Cierra la sesión del usuario.
     */
    private function logout()
    {
        // ⭐️ REGISTRO: Logout
        $user_data = SessionManager::getUser();
        $user_nombre = $user_data['nombres'] . ' ' . $user_data['apellido_paterno'] ?? 'Sesión Desconocida';
        $user_id = $user_data['id_personal'] ?? 0;

        AuditLogger::log(
            'Login',
            'Logout',
            "Cierre de sesión manual. Usuario: {$user_nombre} (ID: {$user_id})"
        );

        SessionManager::logout();
        header('Location: login.php');
        exit;
    }
}
