<?php
// peritajesindex.php
// Versión corregida con mapeo de Comparecencias y dashboard mejorado

require_once 'services/DBService.php';
require_once 'services/SessionManager.php';
require_once 'services/AuditLogger.php';

// ------------------------------------------------------------------
// 1. INICIAR SESIÓN Y PROTEGER ACCESO (solo Perito - rol 2)
// ------------------------------------------------------------------
SessionManager::start();
SessionManager::requireRole([2]);

// ------------------------------------------------------------------
// BLOQUEO TOTAL SI DEBE CAMBIAR CONTRASEÑA
// ------------------------------------------------------------------
$user = SessionManager::getUser();

if (!empty($user['requiere_cambio_password']) && $user['requiere_cambio_password'] == 1) {
    $currentController = $_GET['controller'] ?? 'dashboard';
    
    // Solo permitir el módulo "perfil" y solo si viene el flag
    if ($currentController !== 'perfil' || !isset($_GET['force_password_change'])) {
        header('Location: peritajesindex.php?controller=perfil&force_password_change=1');
        exit;
    }
}

// ------------------------------------------------------------------
// 2. OBTENER PARÁMETROS DE LA PETICIÓN
// ------------------------------------------------------------------
$controllerName = $_GET['controller'] ?? 'dashboard';
$action         = $_REQUEST['action'] ?? 'index';
$method         = $_SERVER['REQUEST_METHOD'];
$isAjax         = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) 
                  && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

// ------------------------------------------------------------------
// 3. WHITELIST DE CONTROLADORES PERMITIDOS PARA EL PERITO
// ------------------------------------------------------------------
$allowedControllers = [
    'dictamenes'     => ['file' => 'controllers/DictamenesController.php',     'class' => 'DictamenesController'],
    'indicios'       => ['file' => 'controllers/IndiciosController.php',       'class' => 'IndiciosController'],
    'perfil'         => ['file' => 'controllers/PerfilController.php',         'class' => 'PerfilController'],
    'comparecencias' => ['file' => 'controllers/ComparecenciaController.php',  'class' => 'ComparecenciaController'],
    'cursos'         => ['file' => 'controllers/CursosController.php',         'class' => 'CursosController'],
    // 'dashboard' se maneja aparte (no tiene controlador propio)
];

$controllerFile  = $allowedControllers[$controllerName]['file']  ?? null;
$controllerClass = $allowedControllers[$controllerName]['class'] ?? null;

try {
    // ------------------------------------------------------------------
    // 4. PETICIONES POST / AJAX → Sin layout, respuesta directa (JSON o redirect)
    // ------------------------------------------------------------------
    if ($method === 'POST' || $isAjax) {
        if ($controllerFile && $controllerClass && file_exists($controllerFile)) {
            require_once $controllerFile;
            $controller = new $controllerClass();
            $controller->handleRequest();
            exit;
        }

        throw new Exception('Controlador no válido o no encontrado para petición POST/AJAX.');
    }

    // ------------------------------------------------------------------
    // 5. PETICIONES GET → Siempre con layout completo
    // ------------------------------------------------------------------

    // Nombre del usuario para el header
    $userData       = SessionManager::getUser();
    $nombre_usuario = trim(($userData['nombres'] ?? '') . ' ' . ($userData['apellido_paterno'] ?? ''));

    // Header (CSS + menú)
    include 'views/layout/header.php';

    if ($controllerName === 'dashboard') {
        // --------------------------------------------------------------
        // Dashboard especial: muestra cursos + comparecencias pendientes
        // --------------------------------------------------------------
        require_once 'controllers/CursosDashboardController.php';
        $dashboard = new CursosDashboardController();
        $dashboard->index('perito');

    } else {
        // --------------------------------------------------------------
        // Resto de módulos (dictámenes, indicios, perfil, comparecencias, cursos…)
        // --------------------------------------------------------------
        if (!$controllerFile || !file_exists($controllerFile)) {
            throw new Exception("Módulo no encontrado o no permitido: {$controllerName}");
        }

        require_once $controllerFile;
        $controller = new $controllerClass();
        $controller->handleRequest();
    }

    // Footer (JS + cierre de página)
    include 'views/layout/footer.php';

} catch (Throwable $e) {
    // ------------------------------------------------------------------
    // Manejo centralizado de errores
    // ------------------------------------------------------------------
    error_log('Error en peritajesindex.php: ' . $e->getMessage() . ' | Trace: ' . $e->getTraceAsString());

    // En producción puedes mostrar una vista de error amigable
    http_response_code(500);
    echo '<div style="padding:20px; background:#f8d7da; color:#721c24; border:1px solid #f5c6cb; margin:20px; border-radius:5px;">';
    echo '<strong>Error del sistema:</strong> Ha ocurrido un problema inesperado.<br>';
    echo 'Por favor, contacte al administrador.';
    // Solo en desarrollo:
    // echo '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
    echo '</div>';
}