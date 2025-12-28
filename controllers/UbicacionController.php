<?php
// controllers/UbicacionController.php
require_once __DIR__ . '/../models/UbicacionModel.php';
// ⭐️ NUEVO: Importar AuditLogger
require_once __DIR__ . '/../services/AuditLogger.php';

class UbicacionController
{
    private $model;

    public function __construct()
    {
        $this->model = new UbicacionModel();
    }

    public function index()
    {
        // Fetch all data necessary for the main view
        $regiones = $this->model->getAllRegiones();
        $municipios_list = $this->model->getAllMunicipalidades();
        $localidades_list = $this->model->getAllLocalidades();

        $localidades = $localidades_list;
        $municipios = $municipios_list;

        // Include the main view
        include __DIR__ . '/../views/ubicacion/index.php';
    }

    public function handleRequest()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
            $action = $_POST['action'];
            $success = false;
            $message = '';

            // Variables comunes para el log
            $id_general = $_POST['id'] ?? $_POST['id_region'] ?? $_POST['id_municipio'] ?? $_POST['id_localidad'] ?? 0;
            $nombre_post = $_POST['nombre'] ?? 'N/A';

            try {
                switch ($action) {
                    // --- CREATE REGION ---
                    case 'create_region':
                        $coordinador = $_POST['coordinador'] ?? null;
                        $id_new = $this->model->createRegion($_POST['clave'], $nombre_post, $coordinador);
                        $success = $id_new !== false;
                        if ($success) {
                            AuditLogger::log(
                                'Ubicación (Región)',
                                'Creación',
                                "Se creó la Región **{$nombre_post}** (Clave: {$_POST['clave']})" .
                                    ($coordinador ? ". Coordinador: {$coordinador}" : "")
                            );
                        }
                        $message = $success ? 'Región creada con éxito.' : 'Error al crear la Región.';
                        break;

                    // --- UPDATE REGION ---
                    case 'update_region':
                        $region_anterior = $this->model->getRegionById($id_general);
                        $success = $this->model->updateRegion($id_general, $_POST['clave'], $nombre_post);
                        if ($success) {
                            AuditLogger::log('Ubicación (Región)', 'Actualización', "Se actualizó la Región ID {$id_general}. De '{$region_anterior->nombre_region}' a '{$nombre_post}'.");
                        }
                        $message = $success ? 'Región actualizada con éxito.' : 'Error al actualizar la Región.';
                        break;

                    case 'update_coordinador':
                        header('Content-Type: application/json');
                        $id_region    = (int)($_POST['id_region'] ?? 0);
                        $coordinador  = trim($_POST['coordinador'] ?? '');

                        if ($id_region <= 0) {
                            echo json_encode(['success' => false, 'msg' => 'ID inválido']);
                            exit;
                        }

                        $regionAntes = $this->model->getRegionById($id_region);

                        $success = $this->model->updateCoordinadorRegion($id_region, $coordinador);

                        if ($success) {
                            AuditLogger::log(
                                'Ubicación (Región)',
                                'Actualización Coordinador',
                                "Región ID {$id_region} ({$regionAntes->nombre_region}): Coordinador cambiado de '{$regionAntes->coordinador_region}' → '{$coordinador}'"
                            );
                            echo json_encode(['success' => true, 'msg' => 'Coordinador actualizado']);
                        } else {
                            echo json_encode(['success' => false, 'msg' => 'Error al actualizar']);
                        }
                        exit;

                        // --- DELETE REGION ---
                    case 'delete_region':
                        $region = $this->model->getRegionById($id_general);
                        $success = $this->model->deleteRegion($id_general);
                        if ($success) {
                            AuditLogger::log('Ubicación (Región)', 'Eliminación', "Se eliminó la Región: **{$region->nombre_region}** (ID: {$id_general}).");
                        }
                        $message = $success ? 'Región eliminada con éxito.' : 'Error: Imposible eliminar Región. Verifique dependencias (Municipios).';
                        break;

                    // --- CREATE MUNICIPIO ---      
                    case 'create_municipio':
                        $id_new = $this->model->createMunicipio($nombre_post, $_POST['id_region']);
                        $success = $id_new !== false;
                        if ($success) {
                            $region = $this->model->getRegionById($_POST['id_region']);
                            AuditLogger::log('Ubicación (Municipio)', 'Creación', "Se creó el Municipio **{$nombre_post}** en la Región: {$region->nombre_region}.");
                        }
                        $message = $success ? 'Municipio creado con éxito.' : 'Error al crear el Municipio.';
                        break;

                    // --- UPDATE MUNICIPIO ---
                    case 'update_municipio':
                        $municipio_anterior = $this->model->getMunicipioById($id_general);
                        $success = $this->model->updateMunicipio($id_general, $nombre_post, $_POST['id_region']);
                        if ($success) {
                            $region = $this->model->getRegionById($_POST['id_region']);
                            AuditLogger::log('Ubicación (Municipio)', 'Actualización', "Se actualizó el Municipio ID {$id_general}. Nombre a '{$nombre_post}' en Región: {$region->nombre_region}.");
                        }
                        $message = $success ? 'Municipio actualizado con éxito.' : 'Error al actualizar el Municipio.';
                        break;

                    // --- DELETE MUNICIPIO ---
                    case 'delete_municipio':
                        $municipio = $this->model->getMunicipioById($id_general);
                        $success = $this->model->deleteMunicipio($id_general);
                        if ($success) {
                            AuditLogger::log('Ubicación (Municipio)', 'Eliminación', "Se eliminó el Municipio: **{$municipio->nombre_municipio}** (ID: {$id_general}).");
                        }
                        $message = $success ? 'Municipio eliminado con éxito.' : 'Error: Imposible eliminar Municipio. Verifique dependencias (Localidades).';
                        break;

                    // --- CREATE LOCALIDAD ---   
                    case 'create_localidad':
                        $id_new = $this->model->createLocalidad($nombre_post, $_POST['abrev'], $_POST['id_municipio'], $_POST['cp']);
                        $success = $id_new !== false;
                        if ($success) {
                            $municipio = $this->model->getMunicipioById($_POST['id_municipio']);
                            AuditLogger::log('Ubicación (Localidad)', 'Creación', "Se creó la Localidad **{$nombre_post}** (Abrev: {$_POST['abrev']}) en el Municipio: {$municipio->nombre_municipio}.");
                        }
                        $message = $success ? 'Localidad creada con éxito.' : 'Error al crear la Localidad.';
                        break;

                    // --- UPDATE LOCALIDAD ---
                    case 'update_localidad':
                        $localidad_anterior = $this->model->getLocalidadById($id_general);
                        $success = $this->model->updateLocalidad($id_general, $nombre_post, $_POST['abrev'], $_POST['id_municipio'], $_POST['cp'], $_POST['descripcion']);
                        if ($success) {
                            $municipio = $this->model->getMunicipioById($_POST['id_municipio']);
                            AuditLogger::log('Ubicación (Localidad)', 'Actualización', "Se actualizó la Localidad ID {$id_general}. Nombre a '{$nombre_post}' en Municipio: {$municipio->nombre_municipio}.");
                        }
                        $message = $success ? 'Localidad actualizada con éxito.' : 'Error al actualizar la Localidad.';
                        break;

                    // --- DELETE LOCALIDAD ---
                    case 'delete_localidad':
                        $localidad = $this->model->getLocalidadById($id_general);
                        $success = $this->model->deleteLocalidad($id_general);
                        if ($success) {
                            AuditLogger::log('Ubicación (Localidad)', 'Eliminación', "Se eliminó la Localidad: **{$localidad->nombre_localidad}** (ID: {$id_general}).");
                        }
                        $message = $success ? 'Localidad eliminada con éxito.' : 'Error: Imposible eliminar Localidad. Verifique dependencias (Agencias).';
                        break;

                    default:
                        $message = 'Acción no válida.';
                }
            } catch (Exception $e) {
                // ⭐️ Registro de Error Crítico
                AuditLogger::log(
                    'Ubicación (Sistema)',
                    'Error Crítico',
                    "Fallo al ejecutar acción '{$action}' sobre ID: {$id_general}. Error: {$e->getMessage()}"
                );
                $message = "Error en la base de datos: " . $e->getMessage();
                $success = false;
            }

            // Redirect back to index with a status message (using session flash messages is best)
            header('Location: index.php?controller=ubicacion&status=' . ($success ? 'success' : 'error') . '&msg=' . urlencode($message));
            exit;
        }

        $this->index();
    }
}
