<?php
// Controller/DictamenesController.php

require_once 'models/DictamenesModel.php';
require_once 'services/DBService.php';
require_once 'services/AuditLogger.php'; 
require_once 'services/SessionManager.php'; 

class DictamenesController {

    private $dictamenesModel;
    
    public function __construct() {
        // Aseguramos que la sesión esté iniciada 
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $dbService = DBService::getInstance();
        $this->dictamenesModel = new DictamenesModel($dbService->getConnection());
    }

    /**
     * Muestra la vista principal del Perito con sus asignaciones.
     */
    public function index() {
        
        $user_data = SessionManager::getUser();
        $id_perito_logueado = $user_data['id_personal'] ?? 0;
        
        if ($id_perito_logueado == 0) {
            $_SESSION['mensaje_error'] = "Error de sesión. No se pudo identificar al perito.";
            $asignaciones = [];
        } else {
            $asignaciones = $this->dictamenesModel->getAsignacionesPerito($id_perito_logueado);
        }
        
        // Definición de variable para el Header ($nombre_usuario)
        $nombre_usuario = ($user_data['nombres'] ?? '') . ' ' . ($user_data['apellido_paterno'] ?? '');
        
        // Incluir la vista
        require 'views/dictamenes/index.php'; 
    }

    /**
     * Enruta la petición a la acción correspondiente del módulo Dictámenes.
     */
    public function handleRequest() {
        $action = $_GET['action'] ?? 'index';
        
        $id_asignacion = isset($_GET['id_asig']) ? filter_var($_GET['id_asig'], FILTER_VALIDATE_INT) : 0;
        $id_dictamen = isset($_GET['id_dictamen']) ? filter_var($_GET['id_dictamen'], FILTER_VALIDATE_INT) : 0;
        
        switch ($action) {
            case 'create':
                $this->showCreateForm($id_asignacion);
                break;
            case 'store':
                $this->saveDictamen();
                break;
            case 'getFormularioDinamico': 
                $this->getFormularioDinamico();
                break;
            case 'show':
                $this->show($id_dictamen);
                break;
            default:
                $this->index();
                break;
        }
    }
    
    // --- P4: FUNCIÓN AJAX PARA OBTENER CAMPOS DINÁMICOS ---

    /**
     * Endpoint para obtener la configuración de los campos dinámicos por ID de materia.
     */
    public function getFormularioDinamico() {
        header('Content-Type: application/json');

        // Se mantiene la validación de seguridad
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !SessionManager::isLoggedIn()) {
            http_response_code(403);
            echo json_encode(['error' => 'Acceso denegado o sesión expirada.']);
            return;
        }

        $idMateria = filter_input(INPUT_POST, 'id_materia', FILTER_VALIDATE_INT);

        if (!$idMateria) {
            http_response_code(400);
            echo json_encode(['error' => 'ID de Materia inválido.']);
            return;
        }

        $campos = $this->dictamenesModel->getCamposDinamicosByMateria($idMateria);

        echo json_encode([
            'success' => true,
            'campos' => $campos
        ]);
    }
    
    // --------------------------------------------------------

    /**
     * Muestra el formulario para crear un nuevo dictamen.
     */
    private function showCreateForm($id_asignacion) {
        if ($id_asignacion <= 0) {
            $_SESSION['mensaje_error'] = "ID de asignación inválido.";
            header("Location: peritajesindex.php?controller=dictamenes"); 
            exit();
        }
        
        $detalle_asignacion = $this->dictamenesModel->getDetalleAsignacion($id_asignacion);
        
        if (!$detalle_asignacion) { 
            $_SESSION['mensaje_error'] = "Asignación no encontrada.";
            header("Location: peritajesindex.php?controller=dictamenes"); 
            exit();
        }
        
        // Necesitamos definir $nombre_usuario aquí también si la vista de creación usa el header
        $user_data = SessionManager::getUser();
        $nombre_usuario = ($user_data['nombres'] ?? '') . ' ' . ($user_data['apellido_paterno'] ?? '');
        
        require 'views/dictamenes/create.php';
    }

    /**
     * Procesa el formulario y guarda el dictamen en la BD, incluyendo campos dinámicos.
     */
    private function saveDictamen() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: peritajesindex.php?controller=dictamenes");
            exit();
        }
        
        // 1. Obtener y validar datos principales
        $datos_dictamen = $_POST;
        $id_asignacion = filter_var($datos_dictamen['id_asignacion'] ?? 0, FILTER_VALIDATE_INT);
        $user_data = SessionManager::getUser();
        $id_perito_logueado = $user_data['id_personal'] ?? 0;
        
        $id_asignacion_valida = $id_asignacion > 0;
        $id_perito_valido = $id_perito_logueado > 0;

        if (!$id_asignacion_valida || !$id_perito_valido) {
            $_SESSION['mensaje_error'] = "Error de datos de asignación o de sesión. Vuelva a la lista.";
            header("Location: peritajesindex.php?controller=dictamenes");
            exit();
        }

        // 2. Obtener y validar campos dinámicos
        $campos_dinamicos = $_POST['campos_dinamicos'] ?? [];

        $datos_dictamen['id_perito_asignado'] = $id_perito_logueado;
        $datos_dictamen['ruta_documento_pdf'] = null;
        
        // Obtener la fecha de asignación y id_solicitud (requerido para el modelo)
        $detalle_asignacion = $this->dictamenesModel->getDetalleAsignacion($id_asignacion);
        if (!$detalle_asignacion) {
            $_SESSION['mensaje_error'] = "Error: La asignación original no fue encontrada. Intente de nuevo.";
            header("Location: peritajesindex.php?controller=dictamenes");
            exit();
        }
        // Aseguramos que los datos requeridos para la inserción estén en $datos_dictamen
        $datos_dictamen['id_solicitud'] = $detalle_asignacion['id_solicitud'];
        $datos_dictamen['fecha_asignacion'] = $detalle_asignacion['fecha_asignacion'];
        
        
        // 3. Manejar la subida del PDF
        if (isset($_FILES['documento_pdf']) && $_FILES['documento_pdf']['error'] === UPLOAD_ERR_OK) {
            $archivo = $_FILES['documento_pdf'];
            $extension = strtolower(pathinfo(basename($archivo['name']), PATHINFO_EXTENSION));

            if ($extension !== 'pdf') {
                $_SESSION['mensaje_error'] = "Error: El archivo adjunto debe ser .pdf";
                header("Location: peritajesindex.php?controller=dictamenes&action=create&id_asig=" . $id_asignacion);
                exit();
            }

            $nombre_unico = uniqid('dictamen_' . $id_asignacion . '_', true) . '.pdf';
            // Usamos __DIR__ para asegurar la ruta relativa desde el controlador
            $carpeta_destino = __DIR__ . '/../views/dictamenes/uploads/dictamenes/'; 
            
            if (!is_dir($carpeta_destino) && !mkdir($carpeta_destino, 0775, true)) {
                error_log("[DictamenesController] Error Crítico: No se pudo crear la carpeta de destino.");
                $_SESSION['mensaje_error'] = "Error interno del servidor al preparar la subida del archivo.";
                header("Location: peritajesindex.php?controller=dictamenes"); 
                exit();
            }
            $ruta_completa_destino = $carpeta_destino . $nombre_unico;

            if (move_uploaded_file($archivo['tmp_name'], $ruta_completa_destino)) {
                // Almacenamos la ruta RELATIVA a la raíz del proyecto para la BD
                $datos_dictamen['ruta_documento_pdf'] = 'views/dictamenes/uploads/dictamenes/' . $nombre_unico; 
            } else {
                error_log("[DictamenesController] Error: No se pudo mover el archivo PDF. Info: " . print_r($archivo, true));
                $_SESSION['mensaje_error'] = "Error interno del servidor al guardar el archivo PDF.";
                header("Location: peritajesindex.php?controller=dictamenes"); 
                exit();
            }
        } else {
            $_SESSION['mensaje_error'] = "Error: Se requiere adjuntar el archivo PDF del dictamen o hubo un error en la subida.";
            header("Location: peritajesindex.php?controller=dictamenes&action=create&id_asig=" . $id_asignacion);
            exit();
        }


        // 4. Llamar al Modelo para Guardar (TRANSACCIÓN)
        $success = $this->dictamenesModel->createDictamen($datos_dictamen, $campos_dinamicos); 
        
        if ($success) {
            $_SESSION['mensaje_exito'] = "¡Dictamen guardado exitosamente!";
            // ⭐️ REGISTRO: Éxito
            AuditLogger::log(
                'Dictámenes', 
                'Creación de Dictamen', 
                "Se generó un nuevo dictamen para la Solicitud (ID: {$datos_dictamen['id_solicitud']}), finalizando la Asignación (ID: $id_asignacion)"
            );
        } else {
            $_SESSION['mensaje_error'] = "Error: No se pudo guardar el dictamen (Error en transacción de BD). Verifique logs.";
            // Limpieza: Si falló la BD, eliminamos el archivo subido para evitar archivos huérfanos
            if ($datos_dictamen['ruta_documento_pdf'] && file_exists(__DIR__ . '/../' . $datos_dictamen['ruta_documento_pdf'])) {
                 unlink(__DIR__ . '/../' . $datos_dictamen['ruta_documento_pdf']); 
            }
            // ⭐️ REGISTRO: Fallo
            AuditLogger::log(
                'Dictámenes', 
                'Fallo Creación', 
                "Fallo al guardar dictamen para Asignación ID: $id_asignacion. Archivo subido: " . ($datos_dictamen['ruta_documento_pdf'] ? 'Sí' : 'No')
            );
        }
        
        header("Location: peritajesindex.php?controller=dictamenes");
        exit();
    }

    /**
     * Muestra la vista de detalles de un dictamen finalizado.
     */
    private function show($id_dictamen) {
        if ($id_dictamen <= 0) {
            $_SESSION['mensaje_error'] = "ID de dictamen inválido.";
            header("Location: peritajesindex.php?controller=dictamenes"); 
            exit();
        }
        
        $dictamen = $this->dictamenesModel->getDictamenDetails($id_dictamen);

        if (!$dictamen) { 
            $_SESSION['mensaje_error'] = "Dictamen no encontrado.";
            header("Location: peritajesindex.php?controller=dictamenes"); 
            exit();
        }
        
        // Definir $nombre_usuario para el header de la vista show
        $user_data = SessionManager::getUser();
        $nombre_usuario = ($user_data['nombres'] ?? '') . ' ' . ($user_data['apellido_paterno'] ?? '');

        require 'views/dictamenes/show.php';
    }

}