<?php
// controllers/NotificacionesController.php

require_once 'models/NotificacionesModel.php';
require_once 'services/DBService.php';
// ⭐️ Asumiendo que AuditLogger ya fue requerido en el archivo principal
require_once 'services/AuditLogger.php'; 

class NotificacionesController {

    private $model;

    public function __construct() {
        $dbService = DBService::getInstance();
        $this->model = new NotificacionesModel($dbService->getConnection());
    }

    /**
     * Enrutador principal para este controlador
     */
    public function handleRequest() {
        $action = $_GET['action'] ?? 'index';

        switch ($action) {
            case 'confirmar':
                $this->confirmarDevolucion();
                break;
            case 'index':
            default:
                $this->index();
                break;
        }
    }

    /**
     * Muestra la lista de indicios pendientes de devolución.
     */
    public function index() {
        // ID 8 = "Pendiente de Devolución"
        $pendientes = $this->model->getPendientesDeDevolucion(8); 
        
        require 'views/notificaciones/index.php';
    }

    /**
     * Confirma la recepción de un indicio y finaliza la transferencia.
     */
    private function confirmarDevolucion() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: bodegaindex.php?controller=notificaciones");
            exit;
        }

        $id_indicio = $_POST['id_indicio'] ?? 0;
        $id_bodeguero = $_SESSION['user']['id_personal'] ?? 0; // El bodeguero que confirma
        $id_estatus_final = 1; // ID 1 = "Registrado en Bodega" (el estatus final)
        
        // 1. Obtener detalles del indicio ANTES de la confirmación (para el log)
        $detalle_log = $this->model->getDetalleIndicioParaLog($id_indicio);
        $nomenclatura = $detalle_log['nomenclatura'] ?? "ID: {$id_indicio}";
        $perito_entrega = $detalle_log['nombre_perito_entrega'] ?? 'Desconocido';

        // 2. Ejecutar la confirmación (transacción)
        $success = $this->model->confirmarRecepcion($id_indicio, $id_bodeguero, $id_estatus_final); 

        if ($success) {
            $_SESSION['mensaje_exito'] = "Indicio (**$nomenclatura**) recibido y registrado en bodega exitosamente.";
            
            // ⭐️ REGISTRO: Confirmación Exitosa
            AuditLogger::log(
                'Notificaciones', 
                'Confirmación Recepción', 
                "El Bodeguero (ID: $id_bodeguero) CONFIRMÓ la recepción del indicio **$nomenclatura**. Entregado por: {$perito_entrega}."
            );
        } else {
            $_SESSION['mensaje_error'] = "Error: No se pudo confirmar la recepción del indicio (**$nomenclatura**).";
            
            // ⭐️ REGISTRO: Fallo en Confirmación
            AuditLogger::log(
                'Notificaciones', 
                'Fallo Confirmación', 
                "Fallo en la confirmación de recepción para el indicio **$nomenclatura**. Error en transacción."
            );
        }
        
        header("Location: bodegaindex.php?controller=notificaciones");
        exit;
    }
}