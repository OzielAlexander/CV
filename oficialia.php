<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/error_log.txt');
ob_start();

require_once 'services/DBService.php';
require_once 'services/SessionManager.php';
require_once 'controllers/OficialiaController.php';
require_once 'controllers/AutoridadController.php';
require_once 'controllers/ComparecenciaController.php';
require_once 'controllers/CursosController.php';

try {
    session_start();
    SessionManager::requireRole([3, 1]);

    // ==================================================================
    // BLOQUEO FORZADO DE CAMBIO DE CONTRASEÑA - OFICIALÍA (SPA)
    // ==================================================================
    $user = SessionManager::getUser();
    $forzarCambioPassword = !empty($user['requiere_cambio_password']) && $user['requiere_cambio_password'] == 1;

    // Pasar variable a JavaScript
    echo '<script>window.FORZAR_CAMBIO_PASSWORD = ' . ($forzarCambioPassword ? 'true' : 'false') . ';</script>';

    ob_clean();

    $action = $_GET['action'] ?? $_POST['action'] ?? null;

    if ($action) {
        // DEFINIR CONTROLADORES PARA CADA ACCIÓN
        $controllerMap = [
            // Comparecencias
            'search_cases_ajax' => 'ComparecenciaController',
            'get_peritos_materia_region' => 'ComparecenciaController',
            'register_comparecencia' => 'ComparecenciaController',
            'list_comparecencias_ajax' => 'ComparecenciaController',
            'get_comparecencia_detalle' => 'ComparecenciaController',
            'actualizar_asistencia' => 'ComparecenciaController',
            'actualizar_estatus_perito' => 'ComparecenciaController',

            // Cursos
            'list_cursos_ajax' => 'CursosController',
            'curso_detalle' => 'CursosController',
            'get_personal_filtro' => 'CursosController',
            'asignar_personal_curso' => 'CursosController',
            'eliminar_participante' => 'CursosController',
            'crear_curso' => 'CursosController',
            'eliminar_curso' => 'CursosController',
            'get_user_data' => 'CursosController',
            'cambiar_password' => 'CursosController'
        ];

        // Si es una acción AJAX conocida, usar el controlador específico
        if (isset($controllerMap[$action])) {
            $controllerClass = $controllerMap[$action];
            $controller = new $controllerClass();
            $controller->handleRequest();
            exit;
        }

        // Para otras acciones, usar OficialiaController
        $controller = new OficialiaController();
        $controller->handleRequest();
        exit;
    }

    // === VISTA PRINCIPAL ===
    include 'views/layout/header_oficialia.php';
    $controller = new OficialiaController();
    $controller->index();
    include 'views/layout/footer.php';
} catch (Throwable $e) {
    ob_clean();
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error interno: ' . $e->getMessage()
    ]);
    exit;
}

ob_end_flush();
