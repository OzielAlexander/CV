<?php
// controllers/MateriaController.php
require_once __DIR__ . '/../models/MateriaModel.php';
// ⭐️ NUEVO: Incluir AuditLogger
require_once __DIR__ . '/../services/AuditLogger.php'; 

class MateriaController
{
    private $model;

    public function __construct()
    {
        $this->model = new MateriaModel();
    }

    public function index()
    {
        $materias = $this->model->getAllMaterias();

        // Cargar campos asociados a la primera materia por defecto (o ninguna si no hay)
        $id_materia_activa = !empty($materias) ? $materias[0]->id_materia : null;
        $campos = $id_materia_activa ? $this->model->getCamposByMateria($id_materia_activa) : [];

        include __DIR__ . '/../views/materia/index.php';
    }

    // Método para obtener los campos de una materia específica (usado por AJAX o por la vista)
    public function getCamposAjax()
    {
        $id_materia = $_GET['id_materia'] ?? null;
        if ($id_materia) {
            $campos = $this->model->getCamposByMateria($id_materia);
            header('Content-Type: application/json');
            echo json_encode($campos);
            exit;
        }
        echo json_encode([]);
        exit;
    }


    // Nuevo método para manejar la paginación y búsqueda (AJAX)
    public function getPaginatedData()
    {
        $page = $_GET['page'] ?? 1;
        $search = $_GET['search'] ?? '';

        // Asegura que la página sea un entero positivo
        $page = max(1, (int)$page);

        $materias = $this->model->getPaginatedMaterias($page, $search);
        $totalMaterias = $this->model->getTotalMaterias($search);
        // Nota: Asumo que MateriaModel::MATERIAS_PER_PAGE está definido en el modelo
        $totalPages = ceil($totalMaterias / MateriaModel::MATERIAS_PER_PAGE); 

        header('Content-Type: application/json');
        echo json_encode([
            'materias' => $materias,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalItems' => $totalMaterias,
            'itemsPerPage' => MateriaModel::MATERIAS_PER_PAGE
        ]);
        exit; 
    }

    public function handleRequest()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
            $action = $_POST['action'];
            $success = false;
            $message = '';
            
            // ⭐️ Variables clave para el log
            $id_materia = $_POST['id_materia'] ?? ($_POST['id'] ?? null);
            $nombre_materia = $_POST['nombre'] ?? 'N/A';
            $id_campo = $_POST['id_campo'] ?? ($_POST['id'] ?? null);
            $etiqueta = $_POST['etiqueta'] ?? 'N/A';

            try {
                switch ($action) {
                    // CRUD MATERIA
                    case 'create_materia':
                        $id_materia_new = $this->model->createMateria($nombre_materia); // Retorna el ID
                        $success = $id_materia_new !== false;
                        
                        if ($success) {
                            // ⭐️ REGISTRO: Creación de Materia
                            AuditLogger::log(
                                'Materias Periciales', 
                                'Creación de Materia', 
                                "Se creó la nueva materia: **{$nombre_materia}** (ID: {$id_materia_new})."
                            );
                        }
                        $message = $success ? 'Materia creada.' : 'Error al crear (posible duplicado).';
                        break;
                        
                    case 'toggle_materia_status':
                        $id = $_POST['id'];
                        $current_status = $_POST['estatus'];
                        $materia = $this->model->getMateriaById($id);
                        
                        $success = $this->model->toggleMateriaStatus($id, $current_status);
                        $new_status_text = ($current_status == 1) ? 'Desactivada' : 'Activada';
                        $status_log = ($current_status == 1) ? 'INACTIVA' : 'ACTIVA';

                        if ($success) {
                            // ⭐️ REGISTRO: Cambio de Estatus de Materia
                            $nombre_m = $materia->nombre_materia ?? 'ID: ' . $id;
                            AuditLogger::log(
                                'Materias Periciales', 
                                'Estatus Materia', 
                                "Se cambió el estatus de la materia **{$nombre_m}** a {$status_log}."
                            );
                        }
                        $message = $success ? "Materia $id ha sido $new_status_text." : "Error al cambiar el estatus de la Materia $id.";
                        break;


                    // CRUD CAMPOS
                    case 'create_campo':
                        $estatus = $_POST['estatus'] ?? 1;
                        $id_campo_new = $this->model->createCampo($id_materia, $_POST['tecnico'], $etiqueta, $_POST['descripcion'], $estatus); // Retorna ID
                        $success = $id_campo_new !== false;

                        if ($success) {
                            // ⭐️ REGISTRO: Creación de Campo
                            $materia = $this->model->getMateriaById($id_materia);
                            $nombre_m = $materia->nombre_materia ?? 'ID: ' . $id_materia;
                            AuditLogger::log(
                                'Materias Periciales', 
                                'Creación de Campo', 
                                "Se creó el campo '{$etiqueta}' (Técnico: {$_POST['tecnico']}) en la materia **{$nombre_m}**."
                            );
                        }
                        $message = $success ? 'Campo creado.' : 'Error al crear el Campo.';
                        break;
                        
                    case 'update_campo':
                        $campo_anterior = $this->model->getCampoById($id_campo); // Obtener datos antes
                        $estatus = $_POST['estatus'] ?? 0;
                        $success = $this->model->updateCampo($id_campo, $_POST['tecnico'], $etiqueta, $_POST['descripcion'], $estatus);

                        if ($success) {
                            // ⭐️ REGISTRO: Actualización de Campo
                            $materia = $this->model->getMateriaById($campo_anterior->id_materia);
                            $nombre_m = $materia->nombre_materia ?? 'N/A';
                            $etiqueta_anterior = $campo_anterior->etiqueta_campo_interfaz ?? 'N/A';

                            AuditLogger::log(
                                'Materias Periciales', 
                                'Actualización de Campo', 
                                "Se actualizó el campo ID {$id_campo} de la materia **{$nombre_m}**. Etiqueta anterior: '{$etiqueta_anterior}', Nueva etiqueta: '{$etiqueta}'."
                            );
                        }
                        $message = $success ? 'Campo actualizado.' : 'Error al actualizar el Campo.';
                        break;
                        
                    case 'toggle_campo_status':
                        $id = $_POST['id'];
                        $current_status = $_POST['estatus'];
                        $campo = $this->model->getCampoById($id); // Obtener datos
                        
                        $success = $this->model->toggleCampoStatus($id, $current_status);
                        $new_status_text = ($current_status == 1) ? 'Desactivado' : 'Activado';
                        $status_log = ($current_status == 1) ? 'INACTIVO' : 'ACTIVO';
                        
                        if ($success && $campo) {
                            // ⭐️ REGISTRO: Estatus de Campo
                            $materia = $this->model->getMateriaById($campo->id_materia);
                            $nombre_m = $materia->nombre_materia ?? 'N/A';
                            AuditLogger::log(
                                'Materias Periciales', 
                                'Estatus Campo', 
                                "Se cambió el estatus del campo '{$campo->etiqueta_campo_interfaz}' a {$status_log} en la materia **{$nombre_m}**."
                            );
                        }
                        $message = $success ? "Campo $id ha sido $new_status_text." : "Error al cambiar el estatus del Campo $id.";
                        break;
                        
                    case 'delete_campo':
                        $id = $_POST['id'];
                        $campo = $this->model->getCampoById($id); // Obtener datos antes
                        $materia = $this->model->getMateriaById($campo->id_materia);
                        
                        $success = $this->model->deleteCampo($id);

                        if ($success) {
                            // ⭐️ REGISTRO: Eliminación de Campo
                            $nombre_m = $materia->nombre_materia ?? 'N/A';
                            AuditLogger::log(
                                'Materias Periciales', 
                                'Eliminación de Campo', 
                                "Se eliminó el campo '{$campo->etiqueta_campo_interfaz}' (ID: {$id}) de la materia **{$nombre_m}**."
                            );
                        }
                        $message = $success ? 'Campo eliminado.' : 'Error: Imposible eliminar Campo (Verifique respuestas).';
                        break;

                    default:
                        $message = 'Acción no válida.';
                }
            } catch (Exception $e) {
                // ⭐️ REGISTRO: Error Crítico
                AuditLogger::log(
                    'Materias Periciales', 
                    'Error Crítico', 
                    "Fallo al ejecutar acción '{$action}'. Error: {$e->getMessage()}"
                );
                $message = "Error en la base de datos: " . $e->getMessage();
                $success = false;
            }

            // Redirigir de vuelta al módulo de Materia
            header('Location: index.php?controller=materia&status=' . ($success ? 'success' : 'error') . '&msg=' . urlencode($message));
            exit;
        }

        // Manejar peticiones GET (para AJAX o carga inicial)
        if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'get_campos') {
            $this->getCamposAjax();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action'])) {
            if ($_GET['action'] === 'get_paginated_data') {
                $this->getPaginatedData();
            }
        }

        $this->index();
    }
}