<?php
// bodegaindex.php
// ENRUTADOR PRINCIPAL PARA EL ROL DE BODEGA (rol_id = 4)

// Cargar los servicios principales
require_once 'services/DBService.php';
require_once 'services/SessionManager.php';
require_once 'services/AuditLogger.php';

// 1. INICIAR Y PROTEGER LA SESIÓN
SessionManager::start();
SessionManager::requireRole([4]); // <-- Solo permite el rol de Bodega (ID 4)

// ==================================================================
// BLOQUEO TOTAL: Si debe cambiar contraseña → SOLO puede ver Perfil
// ==================================================================
$user = SessionManager::getUser();

if (!empty($user['requiere_cambio_password']) && $user['requiere_cambio_password'] == 1) {
    $currentController = $_GET['controller'] ?? 'dashboard';

    // Solo permitir el módulo "perfil" y solo si viene el flag forzado
    if ($currentController !== 'perfil' || !isset($_GET['force_password_change'])) {
        header('Location: bodegaindex.php?controller=perfil&force_password_change=1');
        exit;
    }
}

// 2. OBTENER DETALLES DE LA PETICIÓN
$controllerName = $_GET['controller'] ?? 'dashboard';
$action = $_REQUEST['action'] ?? 'index'; // 'index' es la acción por defecto
$method = $_SERVER['REQUEST_METHOD'];
$isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest');

// 3. ENRUTAMIENTO (Whitelist de controladores para Bodega)
$controllerFile = null;
$controllerClass = null;

switch ($controllerName) {
    case 'indicios':
        $controllerFile = 'controllers/IndiciosController.php';
        $controllerClass = 'IndiciosController';
        break;

    case 'trazabilidad':
        $controllerFile = 'controllers/TrazabilidadController.php';
        $controllerClass = 'TrazabilidadController';
        break;

    case 'notificaciones':
        $controllerFile = 'controllers/NotificacionesController.php';
        $controllerClass = 'NotificacionesController';
        break;

    case 'inventario':
        $controllerFile = 'controllers/InventarioController.php';
        $controllerClass = 'InventarioController';
        break;
        
    case 'perfil':
        $controllerFile = 'controllers/PerfilController.php';
        $controllerClass = 'PerfilController';
        break;

    // ⭐️ CORRECCIÓN CLAVE: Mapear 'cursos' al CursosController principal ⭐️
    case 'cursos':
        $controllerFile = 'controllers/CursosController.php';
        $controllerClass = 'CursosController';
        break;

    case 'dashboard':
    default:
        $controllerName = 'dashboard';
        break;
}

try {
    // 4. MANEJAR SOLICITUDES POST Y AJAX (No necesitan layout)
    if ($method === 'POST' || $isAjax) {

        if ($controllerFile && $controllerClass) {
            require_once $controllerFile;
            $controller = new $controllerClass();
            $controller->handleRequest(); 
            exit;
        } else {
             // Manejar check_nomenclatura si IndiciosController no está en la lista principal
             if ($controllerName == 'indicios' && $action == 'check_nomenclatura') {
                 require_once 'controllers/IndiciosController.php';
                 $controller = new IndiciosController();
                 $controller->handleRequest();
                 exit;
             }
            throw new Exception("Controlador no válido para la solicitud POST/AJAX.");
        }
    }

    // 5. MANEJAR TODAS LAS SOLICITUDES GET (Siempre necesitan layout)

    // 5a. Definir $nombre_usuario para el header
    $user_data = SessionManager::getUser();
    $nombre_usuario = ($user_data['nombres'] ?? '') . ' ' . ($user_data['apellido_paterno'] ?? '');

    include 'views/layout/header.php'; // <-- Se carga el layout
    
    // 5b. Ejecutar Lógica
    if ($controllerName == 'dashboard') {
        
        // ⭐️ DASHBOARD: Usamos el controlador ESPECIAL para inyectar data ⭐️
        require_once 'controllers/CursosDashboardController.php';
        $controller = new CursosDashboardController();
        
        // La función index('bodega') definirá $cursos_asignados y cargará la vista bodega_dashboard.php
        $controller->index('bodega');
        
    } else {
        // ACCIÓN ESPECÍFICA (cursos, trazabilidad, etc.)
        if (!$controllerFile) {
            // Esto solo se ejecuta si se intenta acceder a un controller no mapeado
            throw new Exception("Controlador de módulo no encontrado o no válido.");
        }

        // Carga el controlador que maneja la vista de tabla
        require_once $controllerFile;
        $controller = new $controllerClass();
        $controller->handleRequest(); // Esto llamará a CursosController::listCursosFull()
    }

    include 'views/layout/footer.php';
    
} catch (Exception $e) {
    // Manejo de errores
    error_log("Error en bodegaindex.php: " . $e->getMessage());
    echo "Ha ocurrido un error inesperado. Contacte a soporte: " . htmlspecialchars($e->getMessage());
}