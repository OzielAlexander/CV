<?php
// controllers/AgenciaController.php
require_once __DIR__ . '/../models/AgenciaModel.php';
require_once __DIR__ . '/../models/UbicacionModel.php';
// ⭐️ IMPORTANTE: Incluir el AuditLogger
require_once __DIR__ . '/../services/AuditLogger.php';

class AgenciaController
{
    private $model;
    private $ubicacionModel;

    public function __construct()
    {
        $this->model = new AgenciaModel();
        $this->ubicacionModel = new UbicacionModel();
    }

    public function index()
    {
        $agencias = $this->model->getAllAgencias();
        $regiones = $this->ubicacionModel->getAllRegiones();
        $municipios = $this->ubicacionModel->getAllMunicipalidades();
        $localidades = $this->ubicacionModel->getAllLocalidades();

        include __DIR__ . '/../views/agencia/index.php';
    }

    public function handleRequest()
    {
        $action = $_REQUEST['action'] ?? null;
        $method = $_SERVER['REQUEST_METHOD'];
        $success = false;
        $message = '';

        // ⭐️ Valores de POST para reutilizar en el log y evitar redundancia
        $id_agencia = $_POST['id_agencia'] ?? null;
        $clave = $_POST['clave'] ?? '';
        $nombre = $_POST['nombre'] ?? '';

        // --- Lógica AJAX (GET) para cargar dropdowns ---
        if ($method === 'GET' && $action) {
            if ($action === 'get_municipios_by_region') {
                $id_region = $_GET['id_region'] ?? 0;
                $data = $this->ubicacionModel->getMunicipalitiesByRegion($id_region);
                header('Content-Type: application/json');
                echo json_encode($data);
                exit;
            }
            if ($action === 'get_localidades_by_municipio') {
                $id_municipio = $_GET['id_municipio'] ?? 0;
                $data = $this->ubicacionModel->getLocalidadesByMunicipio($id_municipio);
                header('Content-Type: application/json');
                echo json_encode($data);
                exit;
            }
        }

        // --- Lógica POST (CRUD) ---
        if ($method === 'POST') {

            // === Acciones AJAX (create_agencia o update_agencia) ===
            if ($action === 'create_agencia' || $action === 'update_agencia') {
                try {
                    if ($action === 'create_agencia') {
                        $success = $this->model->createAgencia($clave, $nombre, $_POST['id_localidad']);

                        if ($success) {
                            // ⭐️ REGISTRO: Creación de Agencia
                            $agencia_creada = $this->model->getUltimaAgenciaCreada();
                            $id_agencia_nueva = $agencia_creada->id_agencia ?? 'N/A';

                            AuditLogger::log(
                                'Agencias',
                                'Creación',
                                "Se registró la nueva agencia: [{$clave}] {$nombre}. (ID: {$id_agencia_nueva})."
                            );
                        }
                        $message = $success ? 'Agencia registrada correctamente.' : 'Error: Clave o nombre duplicados.';
                    } else { // update_agencia
                        // Obtener datos anteriores para el log (si es necesario)
                        $agencia_anterior = $this->model->getAgenciaById($id_agencia);
                        if (!$agencia_anterior) {
                            echo json_encode(['success' => false, 'message' => 'Agencia no encontrada']);
                            exit;
                        }

                        // CORRECTO: antes tenías $agencia_anterior['nombre_agencia']
                        $nombre_anterior = $agencia_anterior->nombre_agencia ?? 'Desconocido';

                        $success = $this->model->updateAgencia($id_agencia, $clave, $nombre, $_POST['id_localidad']);

                        if ($success) {
                            // CORRECTO: aquí ya lo tenías bien con -> (lo dejaste duplicado antes)
                            AuditLogger::log(
                                'Agencias',
                                'Actualización',
                                "Se actualizó la agencia ID: {$id_agencia}. Clave: '{$clave}'. Nombre anterior: '{$nombre_anterior}', Nombre nuevo: '{$nombre}'."
                            );
                        }
                        $message = $success ? 'Agencia actualizada.' : 'Error al actualizar.';
                    }

                    // Responder JSON para AJAX
                    header('Content-Type: application/json; charset=utf-8');
                    echo json_encode([
                        'success' => $success,
                        'message' => $message
                    ]);
                    exit;
                } catch (Exception $e) {
                    // ⭐️ REGISTRO: Error en Creación/Actualización AJAX
                    AuditLogger::log(
                        'Agencias',
                        'Error Crítico',
                        "Fallo al procesar {$action} por AJAX. Datos: Clave={$clave}. Error: {$e->getMessage()}"
                    );

                    header('Content-Type: application/json; charset=utf-8');
                    echo json_encode([
                        'success' => false,
                        'message' => 'Error de servidor: ' . $e->getMessage()
                    ]);
                    exit;
                }
            }

            // === EL RESTO DE ACCIONES (toggle, etc.) siguen con redirección ===
            try {
                switch ($action) {
                    case 'toggle_agencia_status':
                        $id_toggle = $_POST['id'];
                        $current_status = $_POST['estatus'];
                        $new_status = ($current_status == 1) ? 0 : 1;
                        $agencia = $this->model->getAgenciaById($id_toggle);

                        if (!$agencia) {
                            echo json_encode(['success' => false, 'message' => 'Agencia no encontrada']);
                            exit;
                        }

                        $mensaje_log = "La agencia [{$agencia->clave}] {$agencia->nombre_agencia} cambió de estatus...";
                        $success = $this->model->toggleAgenciaStatus($id_toggle, $current_status);

                        if ($success) {
                            $estado_txt = ($new_status == 1) ? 'Activación' : 'Desactivación';
                            $mensaje_log = "La agencia [{$agencia->clave}] {$agencia->nombre_agencia} cambió de estatus a " .
                                (($new_status == 1) ? 'ACTIVA' : 'INACTIVA');

                            // ⭐️ REGISTRO: Cambio de estatus
                            AuditLogger::log(
                                'Agencias',
                                $estado_txt,
                                $mensaje_log
                            );
                        }

                        $message = $success ? "Agencia " . (($new_status == 0) ? 'desactivada' : 'activada') : "Error al cambiar estatus.";
                        break;
                    default:
                        $message = 'Acción no válida.';
                }
            } catch (Exception $e) {
                // ⭐️ REGISTRO: Error General de POST
                AuditLogger::log(
                    'Agencias',
                    'Error General',
                    "Fallo al ejecutar acción '{$action}'. Error: {$e->getMessage()}"
                );
                $message = "Error: " . $e->getMessage();
                $success = false;
            }

            header('Location: index.php?controller=agencia&status=' . ($success ? 'success' : 'error') . '&msg=' . urlencode($message));
            exit;
        }

        $this->index();
    }
}
