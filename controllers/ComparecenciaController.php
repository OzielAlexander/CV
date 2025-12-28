<?php
// controllers/ComparecenciaController.php

if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__DIR__));
}

require_once ROOT_PATH . '/models/ComparecenciaModel.php';
require_once ROOT_PATH . '/services/SessionManager.php';
// ⭐️ NUEVO: Incluir el AuditLogger
require_once ROOT_PATH . '/services/AuditLogger.php'; 

class ComparecenciaController
{
    private $comparecenciaModel = null; 

    public function __construct()
    {
        // Dejar vacío o solo inicializaciones ligeras
    }

    private function getModel()
    {
        if ($this->comparecenciaModel === null) {
            $this->comparecenciaModel = new ComparecenciaModel();
        }
        return $this->comparecenciaModel;
    }

    /**
     * ⭐️ FUNCIÓN PRINCIPAL: Muestra la vista de tabla de comparecencias del perito.
     */
    public function index()
    {
        // 1. Obtener datos del perito logueado
        $user = SessionManager::getUser();
        $id_perito = $user['id_personal'] ?? 0;
        $nombre_usuario = ($user['nombres'] ?? '') . ' ' . ($user['apellido_paterno'] ?? ''); 

        // 2. Obtener la lista completa de citas asignadas
        $mis_citas = $this->getModel()->getComparecenciasPorPerito($id_perito); 

        // 3. Cargar la vista de la tabla
        require ROOT_PATH . '/views/comparecencia/perito_list.php';
    }


    public function handleRequest()
    {
        $action = $_GET['action'] ?? $_POST['action'] ?? 'index';

        if ($action === 'search_cases_ajax') {
            $this->searchCases();
        } elseif ($action === 'get_peritos_materia_region') {
            $this->getPeritosFiltrados();
        } elseif ($action === 'register_comparecencia') {
            $this->register();
        } elseif ($action === 'list_comparecencias_ajax') {
            $this->listAjax();
        } elseif ($action === 'get_comparecencia_detalle') {
            $this->getDetalle();
        } elseif ($action === 'actualizar_asistencia') {
            $this->actualizarAsistencia();
        } elseif ($action === 'actualizar_estatus_perito') {
            $this->actualizarPerito();
        } elseif ($action === 'index') {
            $this->index(); 
        }
    }
    
    private function searchCases()
    {
        ob_clean();
        header('Content-Type: application/json');
        $term = $_GET['term'] ?? '';

        if (strlen($term) < 3) {
            echo json_encode([]);
            exit;
        }

        $results = $this->getModel()->searchCasos($term);
        echo json_encode($results);
        exit;
    }

    private function getPeritosFiltrados()
    {
        ob_clean();
        header('Content-Type: application/json');

        $id_materia = $_GET['id_materia'] ?? null;
        $user = SessionManager::getUser();
        $id_region = $user['id_region'] ?? 0;

        if (!$id_materia || !$id_region) {
            echo json_encode(['success' => false, 'message' => 'Faltan parámetros']);
            exit;
        }

        $peritos = $this->getModel()->getPeritosByMateriaAndRegion($id_materia, $id_region);
        echo json_encode(['success' => true, 'data' => $peritos]);
        exit;
    }

    private function register()
    {
        ob_clean();
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            exit;
        }

        $required = ['id_caso', 'id_personal_perito', 'tipo_comparecencia', 'fecha_inicio', 'lugar_traslado'];

        foreach ($required as $field) {
            // Lógica de validación
            if ($field === 'id_personal_perito') {
                if (empty($_POST[$field]) || !is_array($_POST[$field])) {
                    echo json_encode(['success' => false, 'message' => "Debe seleccionar al menos un perito."]);
                    exit;
                }
            } else {
                if (empty($_POST[$field])) {
                    echo json_encode(['success' => false, 'message' => "El campo $field es obligatorio."]);
                    exit;
                }
            }
        }

        try {
            $data = $_POST;
            $id = $this->getModel()->createComparecencia($data);

            if ($id) {
                // ⭐️ REGISTRO: Creación Exitosa
                $peritos_nombres = $this->getModel()->getPeritoNamesByIds($data['id_personal_perito']);
                $caso = $this->getModel()->getNomenclaturaById($data['id_caso']);

                AuditLogger::log(
                    'Comparecencias', 
                    'Registro de Comparecencia', 
                    "Se programó la comparecencia (ID: {$id}) para el caso NUC: '{$caso}' en el lugar '{$data['lugar_traslado']}'. Peritos citados: " . implode(', ', $peritos_nombres) . "."
                );
                
                echo json_encode(['success' => true, 'message' => 'Comparecencia registrada con éxito', 'id' => $id]);
            } else {
                // ⭐️ REGISTRO: Fallo en registro
                AuditLogger::log(
                    'Comparecencias', 
                    'Fallo de Registro', 
                    "Fallo al registrar comparecencia para caso ID: {$data['id_caso']}."
                );
                echo json_encode(['success' => false, 'message' => 'No se pudo registrar en la base de datos.']);
            }
        } catch (Exception $e) {
            // ⭐️ REGISTRO: Error de Servidor
            AuditLogger::log(
                'Comparecencias', 
                'Error Crítico', 
                "Excepción al registrar. Error: {$e->getMessage()}"
            );
            error_log("Error en registro: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Error del servidor: ' . $e->getMessage()]);
        }
        exit;
    }
    
    private function listAjax()
    {
        ob_clean();
        header('Content-Type: application/json');

        $user = SessionManager::getUser();
        $id_region = $user['id_region'] ?? null;

        $page = max(1, (int)($_GET['page'] ?? 1));

        $limit = 8;

        $offset = ($page - 1) * $limit;
        $search = trim($_GET['search'] ?? '');

        $data = $this->getModel()->getComparecenciasList($id_region, $limit, $offset, $search);
        $total = $this->getModel()->countComparecencias($id_region, $search);

        echo json_encode([
            'success' => true,
            'data' => $data,
            'pagination' => [
                'current_page' => $page,
                'total_pages' => ceil($total / $limit),
                'total_records' => $total
            ]
        ]);
        exit;
    }

    private function getDetalle()
    {
        ob_clean();
        header('Content-Type: application/json');
        $id = (int)($_GET['id'] ?? 0);
        $detalle = $this->getModel()->getComparecenciaById($id);
        echo json_encode(['success' => !!$detalle, 'data' => $detalle]);
        exit;
    }

    private function actualizarAsistencia()
    {
        ob_clean();
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            exit;
        }

        $id = (int)($_POST['id_comparecencia'] ?? 0);
        $cumplio = (int)($_POST['cumplio'] ?? -1);

        if ($id <= 0 || !in_array($cumplio, [0, 1])) {
            echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
            exit;
        }
        
        // Antes de actualizar, obtener detalles para el log
        $comparecencia_detalle = $this->getModel()->getComparecenciaByIdLog($id);
        $actualizado = $this->getModel()->actualizarAsistencia($id, $cumplio);
        $asistencia_txt = ($cumplio == 1) ? 'ASISTIÓ (Cumplida)' : 'NO ASISTIÓ (Incumplida)';
        
        if ($actualizado) {
            // ⭐️ REGISTRO: Actualización de Asistencia General
            $nuc = $comparecencia_detalle['nomenclatura'] ?? "ID: {$id}";
            AuditLogger::log(
                'Comparecencias', 
                'Asistencia General', 
                "Se marcó la comparecencia NUC '{$nuc}' como: **{$asistencia_txt}**. " . 
                "Fecha: {$comparecencia_detalle['fecha_inicio']}. (Actualizado por Oficialía/Jefe)."
            );
        }
        
        echo json_encode([
            'success' => $actualizado,
            'message' => $actualizado
                ? 'Asistencia confirmada correctamente'
                : 'No se pudo actualizar: ya fue confirmada previamente o no existe'
        ]);
        exit;
    }

    private function actualizarPerito()
    {
        ob_clean();
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método incorrecto']);
            exit;
        }

        $id_comp = $_POST['id_comparecencia'] ?? 0;
        $id_pers = $_POST['id_personal'] ?? 0;
        $estatus = $_POST['estatus'] ?? 0; // 2=Asistió, 3=No Asistió, etc.

        if (!$id_comp || !$id_pers || !$estatus) {
            echo json_encode(['success' => false, 'message' => 'Faltan datos']);
            exit;
        }
        
        $res = $this->getModel()->actualizarEstatusPerito($id_comp, $id_pers, $estatus);

        if ($res) {
            // ⭐️ REGISTRO: Actualización de Estatus Individual de Perito
            $perito = $this->getModel()->getPersonalById($id_pers);
            $comparecencia = $this->getModel()->getComparecenciaByIdLog($id_comp);
            $estatus_nombre = $this->getModel()->getEstatusComparecenciaNombre($estatus); // Asumo que este método existe

            $nuc = $comparecencia['nomenclatura'] ?? "ID: {$id_comp}";
            $perito_nombre = $perito['nombre_completo'] ?? "ID: {$id_pers}";

            AuditLogger::log(
                'Comparecencias', 
                'Estatus Individual', 
                "El perito '{$perito_nombre}' marcó su estatus para la cita NUC '{$nuc}' como: '{$estatus_nombre}'."
            );
        }

        echo json_encode(['success' => $res, 'message' => $res ? 'Estatus actualizado' : 'No se pudo actualizar']);
        exit;
    }
}