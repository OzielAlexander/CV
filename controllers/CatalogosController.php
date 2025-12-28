<?php
// controllers/CatalogosController.php
require_once __DIR__ . '/../models/CatalogosModel.php';
// ⭐️ NUEVO: Incluir el AuditLogger
require_once __DIR__ . '/../services/AuditLogger.php'; 

class CatalogosController
{
    private $model;

    public function __construct()
    {
        $this->model = new CatalogosModel();
    }

    public function index()
    {
        $tipo = $_GET['tipo'] ?? '';
        $config = $this->model->getConfig($tipo);

        if (!$config) {
            echo "Catálogo no válido o no encontrado.";
            // ⭐️ REGISTRO: Acceso a catálogo inválido
            AuditLogger::log('Catálogos', 'Acceso Fallido', "Intento de acceso a catálogo inválido o inexistente: '{$tipo}'.");
            exit;
        }

        $registros = $this->model->getAll($tipo);
        $titulo = $config['label'];
        $has_status = $config['has_status'];
        
        // Usamos una vista genérica para todos
        include __DIR__ . '/../views/catalogos/index.php';
    }

    public function handleRequest()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            $tipo = $_POST['tipo'] ?? '';
            $id = $_POST['id'] ?? null;
            $nombre = $_POST['nombre'] ?? '';
            $estatus = $_POST['estatus'] ?? null; // Estatus actual para toggle
            
            $success = false;
            $msg = '';
            $config = $this->model->getConfig($tipo);

            if (!$config) {
                 $msg = "Catálogo '{$tipo}' no es válido.";
                 header("Location: index.php?controller=catalogos&status=error&msg=" . urlencode($msg));
                 exit;
            }
            
            $catalogo_label = $config['label'];

            try {
                switch ($action) {
                    case 'create':
                        $id_creado = $this->model->create($tipo, $nombre);
                        $success = $id_creado !== false;
                        
                        if ($success) {
                            // ⭐️ REGISTRO: Creación
                            AuditLogger::log(
                                'Catálogos', 
                                "Creación ({$catalogo_label})", 
                                "Se creó el registro '{$nombre}' (ID: {$id_creado}) en el catálogo {$catalogo_label}."
                            );
                        }
                        $msg = $success ? 'Registro creado.' : 'Error al crear (posible duplicado).';
                        break;
                        
                    case 'update':
                        $registro_anterior = $this->model->getById($tipo, $id); // Obtener el nombre anterior
                        $success = $this->model->update($tipo, $id, $nombre);
                        
                        if ($success) {
                            // ⭐️ REGISTRO: Actualización
                            $nombre_anterior = $registro_anterior['nombre'] ?? 'Desconocido';
                            AuditLogger::log(
                                'Catálogos', 
                                "Actualización ({$catalogo_label})", 
                                "Se actualizó el registro ID: {$id} de '{$nombre_anterior}' a '{$nombre}' en {$catalogo_label}."
                            );
                        }
                        $msg = $success ? 'Registro actualizado.' : 'Error al actualizar.';
                        break;
                        
                    case 'toggle_status':
                        $registro = $this->model->getById($tipo, $id);
                        $success = $this->model->toggleStatus($tipo, $id, $estatus);
                        
                        if ($success) {
                            // ⭐️ REGISTRO: Cambio de Estatus
                            $new_status_txt = ($estatus == 1) ? 'INACTIVO' : 'ACTIVO';
                            AuditLogger::log(
                                'Catálogos', 
                                "Estatus ({$catalogo_label})", 
                                "Se cambió el estatus de '{$registro['nombre']}' (ID: {$id}) a {$new_status_txt} en {$catalogo_label}."
                            );
                        }
                        $msg = $success ? 'Estatus cambiado.' : 'Error al cambiar estatus.';
                        break;
                        
                    case 'delete':
                        $registro = $this->model->getById($tipo, $id);
                        $success = $this->model->delete($tipo, $id);
                        
                        if ($success) {
                             // ⭐️ REGISTRO: Eliminación
                            AuditLogger::log(
                                'Catálogos', 
                                "Eliminación ({$catalogo_label})", 
                                "Se eliminó el registro '{$registro['nombre']}' (ID: {$id}) de {$catalogo_label}."
                            );
                        }
                        $msg = $success ? 'Registro eliminado.' : 'No se puede eliminar (está en uso).';
                        break;
                        
                    default:
                        $msg = 'Acción no válida.';
                }
            } catch (Exception $e) {
                // ⭐️ REGISTRO: Error Crítico
                AuditLogger::log(
                    'Catálogos', 
                    "Error Crítico ({$catalogo_label})", 
                    "Fallo al ejecutar acción '{$action}' sobre ID: {$id}. Error: {$e->getMessage()}"
                );
                $msg = "Error: " . $e->getMessage();
            }

            header("Location: index.php?controller=catalogos&tipo=$tipo&status=" . ($success ? 'success' : 'error') . "&msg=" . urlencode($msg));
            exit;
        }
        
        $this->index();
    }
}