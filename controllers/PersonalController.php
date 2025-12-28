<?php
// controllers/PersonalController.php
require_once __DIR__ . '/../models/PersonalModel.php';
require_once __DIR__ . '/../models/UbicacionModel.php'; // Necesario para obtener la lista de Regiones

class PersonalController
{
    private $personalModel;
    private $UbicacionModel;

    public function __construct()
    {
        $this->personalModel = new PersonalModel();
        $this->UbicacionModel = new UbicacionModel();
    }

    public function index()
    {
        $page = $_GET['page'] ?? 1;
        $search = $_GET['search'] ?? '';
        $region = $_GET['region'] ?? '';
        $sort = $_GET['sort'] ?? 'newest';

        // Datos para las tablas y SELECTs
        $personal = $this->personalModel->getPaginatedPersonal($page, $search, $region, $sort);
        $total = $this->personalModel->getTotalPersonal($search, $region);

        $roles = $this->personalModel->getAllRoles();
        $regiones = $this->UbicacionModel->getAllRegiones();
        $materias = $this->personalModel->getActiveMaterias();

        // Incluir la vista
        include __DIR__ . '/../views/personal/index.php';
    }

    public function handleRequest()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
            $action = $_POST['action'];
            $success = false;
            $message = '';

            try {
                switch ($action) {
                    // --- CRUD PERSONAL ---
                    case 'create_personal':
                        $es_perito = ($_POST['rol_id'] == 2); // Ejemplo: Suponiendo que ID 2 es 'Perito'
                        $materias_seleccionadas = $_POST['materias_periciales'] ?? [];
                        $num_empleado = strtoupper(trim($_POST['num_empleado'] ?? ''));
                        $no_adscrito = !empty($_POST['no_adscrito']);

                        // Validación rápida
                        if ($no_adscrito) {
                            if (!preg_match('/^[A-Z0-9]{5,20}$/', $num_empleado)) {
                                $message = "Cédula profesional inválida (5-20 caracteres alfanuméricos)";
                                $success = false;
                                break;
                            }
                        } else {
                            if (!preg_match('/^\d{5}$/', $num_empleado)) {
                                $message = "El número de empleado debe tener exactamente 5 dígitos";
                                $success = false;
                                break;
                            }
                        }

                        // Forzar mayúsculas en nombres
                        $_POST['nombres'] = strtoupper(trim($_POST['nombres'] ?? ''));
                        $_POST['apellido_paterno'] = strtoupper(trim($_POST['apellido_paterno'] ?? ''));
                        $_POST['apellido_materno'] = strtoupper(trim($_POST['apellido_materno'] ?? ''));

                        // Limpiar teléfono
                        $_POST['telefono'] = preg_replace('/\D/', '', $_POST['telefono'] ?? '');
                        if (strlen($_POST['telefono']) > 12) $_POST['telefono'] = substr($_POST['telefono'], 0, 12);

                        try {

                            $id_personal_nuevo = $this->personalModel->createPersonal($_POST);

                            if ($id_personal_nuevo !== false) {
                                $message = 'Personal registrado con éxito.';
                                $success = true;

                                if ($es_perito && !empty($materias_seleccionadas)) {
                                    $asignacion_ok = $this->personalModel->assignMateriasToNewPersonal(
                                        $id_personal_nuevo,
                                        $materias_seleccionadas
                                    );

                                    if (!$asignacion_ok) {
                                        $message .= ' Advertencia: El registro de especialidades falló.';
                                    }
                                }
                            } else {
                                $message = 'Error desconocido al registrar el Personal.';
                                $success = false;
                            }
                        } catch (Exception $e) {
                            $message = "Error en la base de datos (Correo/Matrícula duplicada): " . $e->getMessage();
                            $success = false;
                        }

                        break;

                    case 'update_personal':
                        $success = $this->personalModel->updatePersonal($_POST);
                        $message = $success ? 'Personal actualizado con éxito.' : 'Error al actualizar el Personal.';
                        break;

                    case 'delete_personal':
                        $success = $this->personalModel->deletePersonal($_POST['id']);
                        $message = $success ? 'Personal eliminado.' : 'Error: No se pudo eliminar el personal.';
                        break;

                    // --- RESTABLECER CONTRASEÑA ---
                    case 'reset_password':
                        $id = $_POST['id_personal'];
                        $num_empleado = $_POST['num_empleado']; // Necesitas enviar el num_empleado desde la vista

                        $success = $this->personalModel->resetPassword($id, $num_empleado);
                        $message = $success ? "Contraseña restablecida a N° Empleado: $num_empleado." : 'Error al restablecer la Contraseña.';
                        break;

                    case 'toggle_personal_status':
                        $id = $_POST['id'];
                        $current_status = $_POST['estatus'];

                        $success = $this->personalModel->togglePersonalStatus($id, $current_status);
                        $new_status_text = ($current_status == 1) ? 'Desactivado' : 'Activado';
                        $message = $success ? "Funcionario $id ha sido $new_status_text." : "Error al cambiar el estatus del Funcionario $id.";
                        break;

                    // --- CRUD ROLES ---
                    case 'create_rol':
                        $success = $this->personalModel->createRol($_POST['nombre']);
                        $message = $success ? 'Rol creado con éxito.' : 'Error al crear el Rol.';
                        break;

                    case 'update_rol':
                        $success = $this->personalModel->updateRol($_POST['id_rol'], $_POST['nombre']);
                        $message = $success ? 'Rol actualizado con éxito.' : 'Error al actualizar el Rol.';
                        break;

                    case 'delete_rol':
                        $success = $this->personalModel->deleteRol($_POST['id']);
                        $message = $success ? 'Rol eliminado.' : 'Error: El Rol está en uso o no existe.';
                        break;

                    default:
                        $message = 'Acción no válida.';
                }
            } catch (Exception $e) {
                // Captura errores de unicidad (correo, num_empleado) o FK
                $message = "Error en la base de datos: " . $e->getMessage();
                $success = false;
            }

            header('Location: index.php?controller=personal&status=' . ($success ? 'success' : 'error') . '&msg=' . urlencode($message));
            exit;
        }

        $this->index();
    }
}
