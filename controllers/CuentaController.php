<?php
// controllers/CuentaController.php
require_once __DIR__ . '/../models/PerfilModel.php';
require_once __DIR__ . '/../services/AuditLogger.php';

class CuentaController
{
    private $model;

    public function __construct()
    {
        $this->model = new PerfilModel(); // ← PERFECTO, así lo querías
    }

    public function index()
    {
        $id_usuario = $_SESSION['user']['id_personal'] ?? 0;
        if ($id_usuario == 0) {
            header('Location: index.php?controller=login');
            exit;
        }

        $datos_usuario = $this->model->getDatosPerfil($id_usuario);

        if (!$datos_usuario) {
            $datos_usuario = $_SESSION['user'];
            $datos_usuario['nombre_rol'] = $_SESSION['user']['rol'] ?? 'Usuario';
        }

        include __DIR__ . '/../views/cuenta/index.php';
    }

    public function handleRequest()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'cambiar_password') {
            $this->cambiarPassword();
            exit;
        }
        $this->index();
    }

    private function cambiarPassword()
    {
        header('Content-Type: application/json; charset=utf-8');

        $id_usuario = $_SESSION['user']['id_personal'] ?? 0;
        $user_nombre = trim($_SESSION['user']['nombres'] . ' ' . ($_SESSION['user']['apellido_paterno'] ?? ''));
        $fue_forzado = isset($_GET['force_password_change']);

        $actual    = $_POST['password_actual']     ?? '';
        $nueva     = $_POST['password_nuevo']      ?? '';
        $confirmar = $_POST['password_confirmar']  ?? '';

        // Validaciones
        if ($nueva !== $confirmar) {
            echo json_encode(['success' => false, 'message' => 'Las nuevas contraseñas no coinciden']);
            exit;
        }
        if (strlen($nueva) < 8) {
            echo json_encode(['success' => false, 'message' => 'Mínimo 8 caracteres']);
            exit;
        }
        if (!$this->model->validarPasswordActual($id_usuario, $actual)) {
            echo json_encode(['success' => false, 'message' => 'Contraseña actual incorrecta']);
            exit;
        }

        // Cambiar contraseña
        $hash = password_hash($nueva, PASSWORD_DEFAULT);
        if (!$this->model->actualizarPassword($id_usuario, $hash)) {
            echo json_encode(['success' => false, 'message' => 'Error al guardar contraseña']);
            exit;
        }

        // QUITAR BLOQUEO SI ESTABA FORZADO
        if (!empty($_SESSION['user']['requiere_cambio_password'] ?? 0)) {
            $this->model->marcarCambioPasswordCompletado($id_usuario);
            $_SESSION['user']['requiere_cambio_password'] = 0;
        }

        AuditLogger::log(
            'Cuenta',
            $fue_forzado ? 'Cambio Contraseña Obligatorio Completado' : 'Cambio Contraseña Voluntario',
            "Admin '{$user_nombre}' (ID: {$id_usuario}) cambió contraseña"
        );

        echo json_encode([
            'success' => true,
            'message' => $fue_forzado
                ? '¡Contraseña actualizada! Ahora tienes acceso completo al sistema.'
                : 'Contraseña cambiada correctamente',
            'force_redirect' => $fue_forzado ? 'index.php' : null
        ]);
        exit;
    }
}