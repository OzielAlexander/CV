<?php
// controllers/TrazabilidadController.php (CORREGIDO PARA FILTRO REGIONAL)

require_once 'models/TrazabilidadModel.php';
require_once 'services/DBService.php';
require_once 'services/AuditLogger.php'; 
require_once 'services/SessionManager.php'; // Asegurado para obtener la sesión

class TrazabilidadController {

    public function handleRequest() {
        $action = $_GET['action'] ?? 'index';

        switch ($action) {
            default: // index
                $this->showBitacoraGeneral();
                break;
        }
    }

    /**
     * Muestra la tabla con TODOS los registros de trazabilidad, aplicando filtros.
     * ⭐️ CORRECCIÓN: Filtra por región del Indicio.
     */
    private function showBitacoraGeneral() {
        $dbService = DBService::getInstance();
        $trazabilidadModel = new TrazabilidadModel($dbService->getConnection());

        // ⭐️ 1. Obtener ID de región del usuario logueado ⭐️
        $user_data = SessionManager::getUser();
        $id_region_usuario = $user_data['id_region'] ?? null; 
        
        // Los filtros normales se obtienen de la URL
        $filtros = [
            'nomenclatura'     => $_GET['filtro_nomenclatura'] ?? null,
            'servidor_entrega' => $_GET['filtro_servidor_entrega'] ?? null,
            'servidor_recibe'  => $_GET['filtro_servidor_recibe'] ?? null,
            'fecha_inicio'     => $_GET['filtro_fecha_inicio'] ?? null,
            'fecha_fin'        => $_GET['filtro_fecha_fin'] ?? null,
            'actividad'        => $_GET['filtro_actividad'] ?? null,
        ];
        
        // ⭐️ 2. Agregar el filtro de región a la lista de filtros a pasar al modelo
        if ($id_region_usuario) {
            $filtros['id_region_indicio'] = $id_region_usuario;
        }
        
        $filtros_limpios = array_filter($filtros); 

        // --- Registro en Bitácora ---
        $filtro_desc = empty($filtros_limpios) ? "sin filtros." : "con los filtros: " . http_build_query($filtros_limpios);
        AuditLogger::log('Trazabilidad (Global)', 'Consulta de Bitácora', "Se consultó la bitácora global de trazabilidad $filtro_desc");
        // --- Fin Bitácora ---

        // ⭐️ 3. Pasar los filtros (que ahora incluyen la región) al modelo ⭐️
        $historial_general = $trazabilidadModel->getAllTrazabilidad($filtros_limpios);
        
        // Pasa la URL base correcta a la vista
        $base_url = 'bodegaindex.php?controller=trazabilidad';
        $indicio_base_url = 'bodegaindex.php?controller=indicios';

        require 'views/trazabilidad/index.php'; 
    }
}
?>