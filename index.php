<?php
ob_start();

// === CARGA DE SERVICIOS Y CONTROLADORES ===
require_once 'services/DBService.php';
require_once 'services/SessionManager.php';
require_once 'services/AuditLogger.php';

// ==================================================================
// BLOQUEO FORZADO DE CAMBIO DE CONTRASEÑA PARA ADMIN
// ==================================================================
if (isset($_SESSION['user'])) {
    $user = $_SESSION['user'];
    if (!empty($user['requiere_cambio_password']) && $user['requiere_cambio_password'] == 1) {
        $currentController = $_GET['controller'] ?? 'home';

        // Solo permitir el módulo "cuenta" si viene con el flag forzado
        if ($currentController !== 'cuenta' || !isset($_GET['force_password_change'])) {
            header('Location: index.php?controller=cuenta&force_password_change=1');
            exit;
        }
    }
}

// === PROTECCIÓN DE SESIÓN (excepto login) ===
if (!isset($_GET['controller']) || $_GET['controller'] !== 'login') {
    SessionManager::requireRole([1, 2, 3, 4]);
}

// Carga de Controladores Existentes
require_once 'controllers/UbicacionController.php';
require_once 'controllers/PersonalController.php';
require_once 'controllers/MateriaController.php';
require_once 'controllers/AreaController.php';
require_once 'controllers/AutoridadController.php';
require_once 'controllers/AgenciaController.php';
require_once 'controllers/LoginController.php';
require_once 'controllers/BitacoraController.php';

// ⭐ NUEVO: Carga del controlador de Estadísticas
require_once 'controllers/EstadisticasController.php';


// === DETECCIÓN DE CONTROLADOR Y ACCIÓN ===
$controllerName = $_GET['controller'] ?? 'home';
$action = $_GET['action'] ?? null;
$controller = null;

// === DETECTAR SI LA PETICIÓN ES AJAX ===
$isAjax = (
    !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
    strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
) || (
    isset($_SERVER['CONTENT_TYPE']) &&
    strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false
) || (
    isset($_POST['action']) && in_array($_POST['action'], ['create_agencia', 'update_agencia'])
);

// === MAPEO DE CONTROLADORES ===
switch ($controllerName) {
    case 'ubicacion':
        $controller = new UbicacionController();
        break;
    case 'personal':
        $controller = new PersonalController();
        break;
    case 'materia':
        $controller = new MateriaController();
        break;
    case 'area':
        $controller = new AreaController();
        break;
    case 'autoridad':
        $controller = new AutoridadController();
        break;
    case 'agencia':
        $controller = new AgenciaController();
        break;
    case 'login':
        $controller = new LoginController();
        break;
    case 'bitacora':
        $controller = new BitacoraController();
        break;

    // ⭐ NUEVO: Caso para Estadísticas
    case 'estadisticas':
        $controller = new EstadisticasController();
        break;
    case 'catalogos':
        require_once 'controllers/CatalogosController.php';
        $controller = new CatalogosController();
        break;
    case 'cuenta':
        require_once 'controllers/CuentaController.php';
        $controller = new CuentaController();
        break;
}

// === EJECUCIÓN ===
if ($controller) {
    // Si se detecta acción o envío POST/GET, manejarlo directamente
    if (
        ($_SERVER['REQUEST_METHOD'] === 'POST' && (!empty($_POST['action']) || $action)) ||
        ($_SERVER['REQUEST_METHOD'] === 'GET' && $action)
    ) {
        // Limpia el buffer y configura cabecera JSON si es AJAX o acción de datos
        if ($isAjax || str_contains($action, 'create') || str_contains($action, 'update') || str_contains($action, 'delete') || str_contains($action, 'get_')) {
            ob_clean();
            header('Content-Type: application/json; charset=utf-8');
        }

        try {
            $controller->handleRequest();
        } catch (Throwable $e) {
            // Si hay error, devolver JSON con el mensaje
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error interno: ' . $e->getMessage()
            ], JSON_UNESCAPED_UNICODE);
        }

        exit;
    }

    // Si no hay acción => mostrar la vista normal (HTML completo)
    include 'views/layout/header.php';
    $controller->index();
    include 'views/layout/footer.php';
} else {
    // Dashboard por defecto (HOME)
    include 'views/layout/header.php';
    include 'views/dashboard/index.php';
    include 'views/layout/footer.php';
}