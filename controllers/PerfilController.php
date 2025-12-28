<?php
// controllers/PerfilController.php
require_once __DIR__ . '/../models/PerfilModel.php';
// ⭐️ NUEVO: Incluir AuditLogger
require_once __DIR__ . '/../services/AuditLogger.php';

class PerfilController
{
    private $perfilModel;

    public function __construct()
    {
        $this->perfilModel = new PerfilModel();
        // El enrutador (bodegaindex.php) ya se encarga de la sesión.
    }

    /**
     * Esta función SÓLO muestra la vista con los datos.
     */
    public function index()
    {
        // El ID de sesión ESTÁ GARANTIZADO por bodegaindex.php
        $id_usuario_logueado = $_SESSION['user']['id_personal'];

        // 1. Buscamos al usuario en el modelo
        $datos_usuario = $this->perfilModel->getDatosPerfil($id_usuario_logueado);

        // 2. Si no se encuentra en BD, usar datos de sesión como respaldo (Failsafe)
        if (!$datos_usuario) {
            $datos_usuario = $_SESSION['user'];
            // Asegurar compatibilidad de claves
            $datos_usuario['nombre_rol'] = $_SESSION['user']['rol'] ?? 'Desconocido';
        }

        // 3. Cargar la vista
        include __DIR__ . '/../views/perfil/index.php';
    }

    /**
     * Esta es la función principal que llama el enrutador (bodegaindex.php).
     */
    public function handleRequest()
    {
        // bodegaindex.php (el enrutador) ya validó la sesión

        $action = $_REQUEST['action'] ?? null;
        $method = $_SERVER['REQUEST_METHOD'];

        // Verificar si es una solicitud POST para actualizar contraseña
        if ($method === 'POST' && $action === 'updatePassword') {
            $this->updatePassword();
            exit;
        } else {
            // Cualquier otra solicitud (GET, o sin acción) muestra el perfil
            $this->index();
        }
    }

    /**
     * Función privada para actualizar la contraseña.
     */
    private function updatePassword()
    {
        // ID garantizado por SessionManager
        $id_usuario = $_SESSION['user']['id_personal'];
        $user_nombre = trim($_SESSION['user']['nombres'] . ' ' . $_SESSION['user']['apellido_paterno']);
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

        $pass_actual    = $_POST['password_actual']     ?? '';
        $pass_nueva     = $_POST['password_nuevo']      ?? '';
        $pass_confirmar = $_POST['password_confirmar']  ?? '';

        // Determinar URL base según el módulo actual (para que funcione en todos: perito, bodega, oficialía, admin)
        $script_name = basename($_SERVER['SCRIPT_NAME']);
        $base_urls = [
            'index.php'         => 'index.php',                    // Admin
            'peritajesindex.php' => 'peritajesindex.php',           // Perito
            'oficialia.php'     => 'oficialia.php',                // Oficialía
            'bodegaindex.php'   => 'bodegaindex.php'               // Bodega
        ];
        $base_url = $base_urls[$script_name] ?? 'peritajesindex.php';
        $redirect_url = $base_url . '?controller=perfil';

        // Validaciones básicas
        if ($pass_nueva !== $pass_confirmar) {
            AuditLogger::log('Perfil', 'Fallo Cambio Contraseña', "Las nuevas contraseñas no coinciden. Usuario: {$user_nombre} (ID: {$id_usuario}). IP: {$ip}");
            header('Location: ' . $redirect_url . '&status=error&msg=' . urlencode('Las nuevas contraseñas no coinciden'));
            exit;
        }

        if (empty($pass_actual) || empty($pass_nueva)) {
            AuditLogger::log('Perfil', 'Fallo Cambio Contraseña', "Campos vacíos al intentar cambiar contraseña. Usuario: {$user_nombre} (ID: {$id_usuario}). IP: {$ip}");
            header('Location: ' . $redirect_url . '&status=error&msg=' . urlencode('Todos los campos son obligatorios'));
            exit;
        }

        // Validar contraseña actual
        if (!$this->perfilModel->validarPasswordActual($id_usuario, $pass_actual)) {
            AuditLogger::log('Perfil', 'Fallo Cambio Contraseña', "Contraseña actual incorrecta. Usuario: {$user_nombre} (ID: {$id_usuario}). IP: {$ip}");
            header('Location: ' . $redirect_url . '&status=error&msg=' . urlencode('La contraseña actual es incorrecta'));
            exit;
        }

        // Hashear nueva contraseña
        $hash_nuevo = password_hash($pass_nueva, PASSWORD_DEFAULT);
        $update_db_success = $this->perfilModel->actualizarPassword($id_usuario, $hash_nuevo);

        if (!$update_db_success) {
            AuditLogger::log('Perfil', 'Fallo Cambio Contraseña', "Error al guardar nueva contraseña en BD. Usuario: {$user_nombre} (ID: {$id_usuario}). IP: {$ip}");
            header('Location: ' . $redirect_url . '&status=error&msg=' . urlencode('Error interno al guardar la contraseña'));
            exit;
        }

        // === ÉXITO: Cambio de contraseña completado ===
        $es_cambio_forzado = isset($_GET['force_password_change']) && $_GET['force_password_change'] == '1';

        // Si tenía el flag de cambio obligatorio → quitarlo
        if (!empty($_SESSION['user']['requiere_cambio_password']) && $_SESSION['user']['requiere_cambio_password'] == 1) {
            $this->perfilModel->marcarCambioPasswordCompletado($id_usuario);
            $_SESSION['user']['requiere_cambio_password'] = 0; // actualizar sesión inmediatamente
        }

        // Log específico según si fue forzado o voluntario
        $tipo_log = $es_cambio_forzado ? 'Cambio de Contraseña Obligatorio Completado' : 'Cambio de Contraseña Voluntario';
        AuditLogger::log('Perfil', $tipo_log, "Usuario '{$user_nombre}' (ID: {$id_usuario}) cambió su contraseña exitosamente. Forzado: " . ($es_cambio_forzado ? 'SÍ' : 'NO') . ". IP: {$ip}");

        // Redirección inteligente
        if ($es_cambio_forzado) {
            // Si venía forzado → mandarlo al dashboard principal (o módulo por defecto)
            $dashboard_urls = [
                'index.php'         => 'index.php',
                'peritajesindex.php' => 'peritajesindex.php?controller=dashboard',
                'oficialia.php'     => 'oficialia.php?controller=solicitudes',
                'bodegaindex.php'   => 'bodegaindex.php?controller=dashboard'
            ];
            $redirect_final = $dashboard_urls[$script_name] ?? $redirect_url;

            header('Location: ' . $redirect_final . '&status=success&msg=' . urlencode('¡Contraseña actualizada con éxito! Bienvenido al sistema.'));
        } else {
            header('Location: ' . $redirect_url . '&status=success&msg=' . urlencode('Contraseña actualizada correctamente'));
        }
        exit;
    }
}
