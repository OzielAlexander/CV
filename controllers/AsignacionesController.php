<?php
require_once 'models/AsignacionesModel.php';
require_once 'services/DBService.php';
require_once 'services/AuditLogger.php'; // ⭐️ Ya incluido

class AsignacionesController {

    /**
     * Muestra la página principal (lista de solicitudes pendientes).
     * index.php llama a esta función cuando NO hay un parámetro 'action' en la URL.
     */
    public function peritajesindex() {
        $dbService = DBService::getInstance();
        $asignacionesModel = new AsignacionesModel($dbService->getConnection());
        
        // Obtiene la lista de solicitudes de materia sin asignación
        $pendientes = $asignacionesModel->getSolicitudesMateriasPendientes();

        // Carga la vista (el header y footer los pone index.php)
        require 'views/asignaciones/index.php';
    }

    /**
     * Enruta la petición a la acción correspondiente (create, store, etc.).
     */
    public function handleRequest() {
        // $_GET['action'] está garantizado que existe por la lógica de index.php
        $action = $_GET['action']; 
        
        $id_sol_materia = isset($_GET['id_sol_materia']) ? intval($_GET['id_sol_materia']) : 0;

        switch ($action) {
            case 'create': // Mostrar formulario para asignar UNA solicitud específica
                $this->showAssignForm($id_sol_materia);
                break;
            case 'store': // Guardar la asignación hecha en el formulario
                $this->saveAsignacion();
                break;
            
            // Si llega una acción desconocida, redirigimos al inicio.
            default: 
                header("Location: index.php?controller=asignaciones");
                exit();
        }
    }

    /**
     * Muestra el formulario para asignar un perito a una solicitud de materia específica.
     * @param int $id_sol_materia El ID de la solicitud_materia_requerida a asignar.
     */
    public function showAssignForm($id_sol_materia) {
        // Validar que se recibió un ID válido
        if ($id_sol_materia <= 0) {
              $_SESSION['mensaje_error'] = "ID de solicitud de materia inválido.";
              header("Location: index.php?controller=asignaciones"); 
              exit();
        }

        $dbService = DBService::getInstance();
        $asignacionesModel = new AsignacionesModel($dbService->getConnection());

        // Obtener detalles de la solicitud a asignar
        $solicitud_materia = $asignacionesModel->getDetalleSolicitudMateria($id_sol_materia);

        // Si la solicitud no existe o ya fue asignada
        if (!$solicitud_materia) { 
              $_SESSION['mensaje_error'] = "Solicitud de materia no encontrada o ya asignada.";
              header("Location: index.php?controller=asignaciones"); 
              exit();
        }

        // Obtener la lista de peritos DISPONIBLES para ESA materia específica
        $peritos_disponibles = $asignacionesModel->getPeritosPorMateria($solicitud_materia['id_materia']);

        require 'views/asignaciones/create.php'; 
    }

    /**
     * Guarda la nueva asignación (vínculo entre solicitud_materia y perito) en la base de datos.
     */
    public function saveAsignacion() {
        // No es necesario llamar session_start() aquí si ya se maneja globalmente al inicio.
        // Lo mantengo comentado si la estructura general lo requiere.
        // session_start(); 

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dbService = DBService::getInstance();
            $asignacionesModel = new AsignacionesModel($dbService->getConnection());

            $id_sol = $_POST['id_sol_materia'] ?? null;
            $id_per = $_POST['id_personal'] ?? null;
            
            // Validar que se recibió id_sol_materia y id_personal del formulario
            if (empty($id_sol) || empty($id_per)) {
                 $_SESSION['mensaje_error'] = "Error: Faltan datos (Solicitud o Perito) para realizar la asignación.";
                 
                 // ⭐️ REGISTRO: Intento de asignación fallido por datos incompletos
                 AuditLogger::log(
                    'Asignaciones', 
                    'Fallo de Asignación', 
                    "Intento fallido de asignación. Datos incompletos: id_sol_materia: {$id_sol}, id_personal: {$id_per}."
                 );

                 header("Location: index.php?controller=asignaciones"); 
                 exit();
            }

            $success = $asignacionesModel->createAsignacion($_POST);

            if ($success) {
                $_SESSION['mensaje_exito'] = "¡Perito asignado exitosamente a la solicitud!";

                // --- ⭐️ INICIO DE REGISTRO DETALLADO EN BITÁCORA ⭐️ ---
                
                // 1. Obtener detalles de la Solicitud de Materia (para saber la materia)
                $sol_materia = $asignacionesModel->getDetalleSolicitudMateriaLog($id_sol); 
                
                // 2. Obtener detalles del Perito (para obtener su nombre)
                $perito = $asignacionesModel->getPersonalById($id_per); 

                $nuc = $sol_materia['nuc'] ?? 'N/A';
                $materia = $sol_materia['materia'] ?? 'Materia Desconocida';
                $nombre_perito = $perito['nombre_completo'] ?? "Perito ID: {$id_per}";

                AuditLogger::log(
                    'Asignaciones', 
                    'Asignación Exitosa', 
                    "Asignación de peritaje exitosa. Perito: '{$nombre_perito}'. Materia: '{$materia}'. NUC: '{$nuc}' (ID Sol Mat: {$id_sol})."
                );
                // --- FIN DE BITÁCORA ---

            } else {
                $_SESSION['mensaje_error'] = "Error: No se pudo asignar el perito. Es posible que ya estuviera asignado.";
                
                // ⭐️ REGISTRO: Fallo de asignación por error de DB o lógica de negocio
                 AuditLogger::log(
                    'Asignaciones', 
                    'Fallo de Asignación', 
                    "Fallo de asignación. El modelo retornó error para ID Sol Mat: {$id_sol} y ID Perito: {$id_per}. Posible duplicado."
                 );
            }

            // Siempre redirige a la lista de pendientes después de intentar guardar
            header("Location: index.php?controller=asignaciones"); 
            exit();
        }
        
        // Si no es POST, redirigir por seguridad
        header("Location: index.php?controller=asignaciones");
        exit();
    }
}