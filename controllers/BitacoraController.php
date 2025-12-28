<?php
// controllers/BitacoraController.php
require_once 'models/BitacoraModel.php';
require_once 'services/DBService.php';

class BitacoraController {

    public function handleRequest() {
        $action = $_GET['action'] ?? 'index';

        if ($action === 'get_logs_ajax') {
            $this->getLogsAjax();
        } else {
            $this->index();
        }
    }

    /**
     * Muestra la página principal de la bitácora.
     * ⭐️ MODIFICADO: Cambiado a 5 registros.
     */
    public function index() {
        $dbService = DBService::getInstance();
        $model = new BitacoraModel($dbService->getConnection());
        
        // --- ⭐️ INICIO LÓGICA DE PAGINACIÓN ⭐️ ---
        
        // --- ¡CAMBIO AQUÍ! ---
        $registros_por_pagina = 5; // Define cuántos registros mostrar por página
        // --- ¡CAMBIO AQUÍ! ---
        
        $pagina_actual = (int)($_GET['page'] ?? 1);
        $offset = ($pagina_actual - 1) * $registros_por_pagina;
        // --- FIN LÓGICA DE PAGINACIÓN ---
        
        // Obtenemos los filtros de la URL (si los hay)
        $filtros = [
            'id_personal' => $_GET['id_personal'] ?? null,
            'modulo' => $_GET['modulo'] ?? null,
            'fecha_inicio' => $_GET['fecha_inicio'] ?? null,
            'fecha_fin' => $_GET['fecha_fin'] ?? null,
        ];

        // Limpiamos filtros vacíos para los enlaces de paginación
        $filtros_activos = array_filter($filtros);

        // Obtenemos los datos para la vista
        $logs = $model->getAllLogs($filtros_activos, $registros_por_pagina, $offset);
        $usuarios = $model->getUsuariosParaFiltro();
        $modulos = $model->getModulosParaFiltro();
        
        // Obtenemos el total de registros para calcular las páginas
        $total_registros = $model->countAllLogs($filtros_activos);
        $total_paginas = ceil($total_registros / $registros_por_pagina);

        // Cargar la vista (la vista ahora tendrá acceso a $pagina_actual y $total_paginas)
        require 'views/bitacora/index.php';
    }
    
    /**
     * Devuelve los registros de la bitácora en formato JSON para AJAX.
     * ⭐️ MODIFICADO: Ahora solo devuelve 5.
     */
    public function getLogsAjax() {
        $dbService = DBService::getInstance();
        $model = new BitacoraModel($dbService->getConnection());
        
        // Obtenemos los filtros de la URL
        $filtros = [
            'id_personal' => $_GET['id_personal'] ?? null,
            'modulo' => $_GET['modulo'] ?? null,
            'fecha_inicio' => $_GET['fecha_inicio'] ?? null,
            'fecha_fin' => $_GET['fecha_fin'] ?? null,
        ];
        $filtros_activos = array_filter($filtros);

        // ⭐️ MODIFICADO: Devuelve solo los 5 registros más recientes
        $logs = $model->getAllLogs($filtros_activos, 5, 0); 
        
        header('Content-Type: application/json');
        echo json_encode($logs);
        exit;
    }
}
?>