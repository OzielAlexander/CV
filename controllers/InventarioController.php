<?php
// controllers/InventarioController.php

require_once 'models/InventarioModel.php';
require_once 'services/DBService.php';
require_once 'services/SessionManager.php'; 
// Nota: No se requiere AuditLogger aquí, ya que no hay operaciones de escritura.

class InventarioController {

    /**
     * Enruta la petición. Por defecto muestra el inventario.
     */
    public function handleRequest() {
        $action = isset($_GET['action']) ? $_GET['action'] : 'index';

        switch ($action) {
            default: // index
                $this->index();
                break;
        }
    }

    /**
     * Muestra la página principal del inventario.
     */
    public function index() {
        
        // 1. Obtener datos de sesión para filtrar por región
        $user = SessionManager::getUser();
        
        // Convertir a array si es objeto
        if (is_object($user)) { $user = (array)$user; }

        $id_region_usuario = $user['id_region'] ?? 0;
        $rol_usuario = $user['rol_id'] ?? 0;

        // 2. Recoger filtros desde la URL ($_GET)
        $filtros = [
            'nomenclatura'       => $_GET['filtro_nomenclatura'] ?? null,
            'id_estatus_indicio' => $_GET['filtro_id_estatus'] ?? null,
            'id_tipo_ubicacion'  => $_GET['filtro_id_ubicacion'] ?? null,
        ];

        // ⭐️ SEGMENTACIÓN: Si no es Admin (Rol 1), forzamos el filtro de región
        if ($rol_usuario != 1) {
            $filtros['id_region'] = $id_region_usuario;
        }

        $filtros_limpios = array_filter($filtros);

        // 3. Instanciar el modelo
        $inventarioModel = new InventarioModel();

        // 4. Obtener los datos filtrados
        $inventario = $inventarioModel->getInventario($filtros_limpios);
        
        // Cargar listas para los dropdowns de búsqueda
        $lista_estatus = $inventarioModel->getEstatusParaFiltro();
        $lista_ubicaciones = $inventarioModel->getUbicacionesParaFiltro();

        // 5. Cargar la vista
        require 'views/inventario/index.php'; 
    }
}