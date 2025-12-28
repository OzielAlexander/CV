<?php
// controllers/AreaController.php
require_once __DIR__ . '/../models/AreaModel.php';
require_once __DIR__ . '/../models/UbicacionModel.php'; 
// ⭐️ NUEVO: Incluir el AuditLogger
require_once __DIR__ . '/../services/AuditLogger.php'; 

class AreaController {
    private $areaModel;
    private $ubicacionModel;

    public function __construct() {
        $this->areaModel = new AreaModel();
        $this->ubicacionModel = new UbicacionModel();
    }

    public function index() {
        // Datos para las tablas
        $servicios = $this->areaModel->getAllServicios();
        $localidades = $this->ubicacionModel->getAllLocalidades(); 
        $areaModel = $this->areaModel;

        include __DIR__ . '/../views/area/index.php';
    }

    public function getAssignmentModalData($id_servicio) {
        header('Content-Type: application/json');
        if (!$id_servicio) {
            echo json_encode(['error' => 'ID de servicio no proporcionado.']);
            exit;
        }

        $id_region = $this->areaModel->getRegionIdByServicio($id_servicio);
        if (!$id_region) {
            // ⭐️ REGISTRO: Error al obtener región
            AuditLogger::log(
                'Areas de Atención', 
                'Error Consulta', 
                "Fallo al obtener la región para el servicio ID: {$id_servicio}."
            );
            echo json_encode(['error' => 'No se pudo obtener la región.']);
            exit;
        }

        $recepcionistas_disponibles = $this->areaModel->getActiveRecepcionistas($id_region);
        $bodegueros_disponibles = $this->areaModel->getActiveBodegueros($id_region);
        $recepcionistas_asignados = $this->areaModel->getRecepcionistasByServicio($id_servicio);
        $bodegueros_asignados = $this->areaModel->getBodeguerosByServicio($id_servicio);

        echo json_encode([
            'recepcionistas_disp' => $recepcionistas_disponibles,
            'bodegueros_disp' => $bodegueros_disponibles,
            'recepcionistas_asignados' => $recepcionistas_asignados,
            'bodegueros_asignados' => $bodegueros_asignados
        ]);
        exit;
    }

    public function handleRequest() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
            $action = $_POST['action'];
            $success = false;
            $message = '';
            
            // ⭐️ Variables útiles para el log
            $id = $_POST['id'] ?? $_POST['id_servicio'] ?? null;
            $nombre = $_POST['nombre'] ?? '';
            $clave = $_POST['clave'] ?? '';
            $id_personal = $_POST['id_personal'] ?? null;
            $id_conexion = $_POST['id_conexion'] ?? $_POST['id_bodega_conexion'] ?? null;
            $estatus_post = $_POST['estatus'] ?? null;

            try {
                switch ($action) {
                    case 'create_servicio':
                        $id_servicio_nuevo = $this->areaModel->createServicio($nombre, $clave, $_POST['id_localidad']);
                        $success = $id_servicio_nuevo !== false;
                        
                        if ($success) {
                            // ⭐️ REGISTRO: Creación de Oficina
                            AuditLogger::log(
                                'Areas de Atención', 
                                'Creación de Oficina', 
                                "Se creó la Oficina Pericial [{$clave}] {$nombre} con ID: {$id_servicio_nuevo}."
                            );
                        }
                        $message = $success ? 'Oficina Pericial creada.' : 'Error al crear la Oficina (Clave duplicada o error DB).';
                        break;
                        
                    case 'toggle_servicio_status':
                        $servicio = $this->areaModel->getServicioById($id);
                        $success = $this->areaModel->toggleServicioStatus($id, $estatus_post);
                        $new_status_text = ($estatus_post == 1) ? 'Desactivada' : 'Activada';
                        $status_log = ($estatus_post == 1) ? 'INACTIVA' : 'ACTIVA';
                        
                        if ($success) {
                            // ⭐️ REGISTRO: Cambio de Estatus de Oficina
                            AuditLogger::log(
                                'Areas de Atención', 
                                'Cambio de Estatus', 
                                "La Oficina [{$servicio['clave']}] {$servicio['nombre_servicio']} (ID: {$id}) ha cambiado a estatus {$status_log}."
                            );
                        }
                        $message = $success ? "Oficina {$servicio['nombre_servicio']} ha sido $new_status_text." : "Error al cambiar el estatus de la Oficina.";
                        break;

                    // --- Asignaciones de Personal ---
                    
                    case 'assign_recepcionista':
                        $servicio = $this->areaModel->getServicioById($id);
                        $personal_asignado = $this->areaModel->getPersonalById($id_personal);

                        $success = $this->areaModel->assignRecepcionista($id, $id_personal);
                        
                        if ($success) {
                            // ⭐️ REGISTRO: Asignación de Recepcionista
                            $nombre_personal = $personal_asignado['nombre_completo'] ?? 'Personal Desconocido';
                            AuditLogger::log(
                                'Areas de Atención', 
                                'Asignación Recepcionista', 
                                "Se asignó al recepcionista '{$nombre_personal}' (ID: {$id_personal}) a la Oficina [{$servicio['clave']}]."
                            );
                        }
                        $message = $success ? 'Recepcionista asignado.' : 'Error: Ya está asignado o datos inválidos.';
                        break;
                        
                    case 'toggle_recepcionista_status':
                        $conexion = $this->areaModel->getRecepcionistaConexionById($id_conexion);
                        $success = $this->areaModel->toggleRecepcionistaStatus($id_conexion, $estatus_post);
                        $new_status_text = ($estatus_post == 1) ? 'Desactivado' : 'Activado';
                        $status_log = ($estatus_post == 1) ? 'INACTIVO' : 'ACTIVO';

                        if ($success && $conexion) {
                            // ⭐️ REGISTRO: Cambio de Estatus de Acceso (Recepcionista)
                            $log_detalle = "Se cambió el acceso del Recepcionista ID {$conexion['id_personal']} a {$status_log} para la Oficina ID {$conexion['id_servicio']}.";
                            AuditLogger::log('Areas de Atención', 'Acceso Recepcionista', $log_detalle);
                        }
                        $message = $success ? "Acceso de Recepcionista $new_status_text." : "Error al cambiar el estatus de acceso.";
                        break;
                        
                    case 'assign_bodeguero':
                        $servicio = $this->areaModel->getServicioById($id);
                        $personal_asignado = $this->areaModel->getPersonalById($id_personal);

                        $success = $this->areaModel->assignBodeguero($id, $id_personal);
                        
                        if ($success) {
                            // ⭐️ REGISTRO: Asignación de Bodeguero
                            $nombre_personal = $personal_asignado['nombre_completo'] ?? 'Personal Desconocido';
                            AuditLogger::log(
                                'Areas de Atención', 
                                'Asignación Bodeguero', 
                                "Se asignó al bodeguero '{$nombre_personal}' (ID: {$id_personal}) a la Oficina [{$servicio['clave']}]."
                            );
                        }
                        $message = $success ? 'Bodeguero asignado.' : 'Error: Ya está asignado o datos inválidos.';
                        break;
                        
                    case 'toggle_bodeguero_status':
                        $conexion = $this->areaModel->getBodegueroConexionById($id_conexion);
                        $success = $this->areaModel->toggleBodegueroStatus($id_conexion, $estatus_post);
                        $new_status_text = ($estatus_post == 1) ? 'Desactivado' : 'Activado';
                        $status_log = ($estatus_post == 1) ? 'INACTIVO' : 'ACTIVO';
                        
                        if ($success && $conexion) {
                            // ⭐️ REGISTRO: Cambio de Estatus de Acceso (Bodeguero)
                            $log_detalle = "Se cambió el acceso del Bodeguero ID {$conexion['id_personal']} a {$status_log} para la Oficina ID {$conexion['id_servicio']}.";
                            AuditLogger::log('Areas de Atención', 'Acceso Bodeguero', $log_detalle);
                        }
                        $message = $success ? "Acceso de Bodeguero $new_status_text." : "Error al cambiar el estatus de acceso.";
                        break;

                    default: 
                        $message = 'Acción no válida.';
                }
            } catch (Exception $e) {
                // ⭐️ REGISTRO: Error Crítico de POST
                AuditLogger::log(
                    'Areas de Atención', 
                    'Error Crítico', 
                    "Fallo al ejecutar la acción '{$action}' (ID: {$id}). Error: {$e->getMessage()}"
                );
                $message = "Error en la base de datos: " . $e->getMessage();
                $success = false;
            }

            header('Location: index.php?controller=area&status=' . ($success ? 'success' : 'error') . '&msg=' . urlencode($message));
            exit;
        }

        // Si es una petición GET para obtener datos del modal, la procesa aquí
        if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'get_assignment_data' && isset($_GET['id_servicio'])) {
            $this->getAssignmentModalData($_GET['id_servicio']);
            exit; 
        }

        $this->index();
    }
}