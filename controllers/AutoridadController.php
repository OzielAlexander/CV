<?php
// controllers/AutoridadController.php
require_once __DIR__ . '/../models/AutoridadModel.php';
require_once __DIR__ . '/../models/AgenciaModel.php';
require_once __DIR__ . '/../models/UbicacionModel.php';
// ⭐️ NUEVO: Incluir el AuditLogger
require_once __DIR__ . '/../services/AuditLogger.php';

class AutoridadController
{
    private $model;
    private $agenciaModel;
    private $ubicacionModel;

    public function __construct()
    {
        $this->model = new AutoridadModel();
        $this->agenciaModel = new AgenciaModel();
        $this->ubicacionModel = new UbicacionModel();
    }

    public function index()
    {
        $tipos_autoridad = $this->model->getAllTiposAutoridad();
        $agencias = $this->agenciaModel->getAllActiveAgencias();
        $regiones = $this->ubicacionModel->getAllRegiones();

        include __DIR__ . '/../views/autoridad/index.php';
    }

    public function getPaginatedData()
    {
        $page = $_GET['page'] ?? 1;
        $search = $_GET['search'] ?? '';

        $page = max(1, (int)$page);

        $autoridades = $this->model->getPaginatedAutoridades($page, $search);
        $totalAutoridades = $this->model->getTotalAutoridades($search);
        // Nota: Asumo que AutoridadModel::AUTORIDADES_PER_PAGE está definido en tu modelo.
        $totalPages = ceil($totalAutoridades / AutoridadModel::AUTORIDADES_PER_PAGE);

        header('Content-Type: application/json');
        echo json_encode([
            'autoridades' => $autoridades,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalItems' => $totalAutoridades
        ]);
        exit;
    }

    public function getAgenciasByRegion()
    {
        $id_region = $_GET['id_region'] ?? null;

        if (!$id_region) {
            header('Content-Type: application/json');
            echo json_encode(['error' => 'ID de región no proporcionado.']);
            exit;
        }

        $agencias = $this->agenciaModel->getActiveAgenciasByRegion($id_region);
        header('Content-Type: application/json');
        echo json_encode($agencias);
        exit;
    }

    public function getAutoridadForEdit()
    {
        header('Content-Type: application/json; charset=utf-8');

        $id_autoridad = $_GET['id_autoridad'] ?? null;

        if (!$id_autoridad) {
            echo json_encode(['error' => 'ID de autoridad requerido']);
            exit;
        }

        try {
            $autoridad = $this->model->getAutoridadById($id_autoridad);

            if (!$autoridad) {
                echo json_encode(['error' => 'Autoridad no encontrada']);
                exit;
            }

            echo json_encode($autoridad);
        } catch (Exception $e) {
            // ⭐️ REGISTRO: Error al cargar datos para edición
            AuditLogger::log(
                'Autoridades',
                'Error Consulta',
                "Fallo al cargar datos de autoridad ID: {$id_autoridad}. Error: {$e->getMessage()}"
            );
            echo json_encode(['error' => 'Error al cargar datos: ' . $e->getMessage()]);
        }
        exit;
    }

    public function createAutoridad()
    {
        header('Content-Type: application/json; charset=utf-8');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            exit;
        }

        $nombre_completo = ''; // Variable para usar en el log en caso de éxito o fallo

        try {
            // Validar datos básicos
            $required_fields = ['nombres', 'apellido_paterno', 'id_tipo_autoridad'];
            foreach ($required_fields as $field) {
                if (empty($_POST[$field])) {
                    throw new Exception("El campo $field es requerido");
                }
            }

            // Preparar datos
            $data = [
                'nombres' => trim($_POST['nombres']),
                'apellido_paterno' => trim($_POST['apellido_paterno']),
                'apellido_materno' => trim($_POST['apellido_materno'] ?? ''),
                'id_tipo_autoridad' => (int)$_POST['id_tipo_autoridad'],
                'estatus' => (int)$_POST['estatus'],
                'correo' => trim($_POST['correo'] ?? ''),
                'telefono' => trim($_POST['telefono'] ?? '')
            ];

            $nombre_completo = trim($data['nombres'] . ' ' . $data['apellido_paterno'] . ' ' . $data['apellido_materno']);

            // Agregar campos específicos según el tipo
            if ($data['id_tipo_autoridad'] == 1) { // Interna
                $data['cargo_interno'] = trim($_POST['cargo_interno'] ?? '');
                $data['id_agencia'] = (int)($_POST['id_agencia'] ?? 0);
            } else if ($data['id_tipo_autoridad'] == 2) { // Externa
                $data['id_region'] = (int)($_POST['id_region'] ?? 0);
                $data['especialidad'] = trim($_POST['especialidad'] ?? '');
                $data['cargo_e_institucion'] = trim($_POST['cargo_e_institucion'] ?? '');
            }

            // Crear en la base de datos
            $id_autoridad_creada = $this->model->createAutoridad($data);

            if ($id_autoridad_creada) {
                // ⭐️ REGISTRO: Creación Exitosa
                $tipo_autoridad_txt = ($data['id_tipo_autoridad'] == 1) ? 'Interna' : 'Externa';
                AuditLogger::log(
                    'Autoridades',
                    'Creación',
                    "Se creó la autoridad '{$nombre_completo}' (ID: {$id_autoridad_creada}). Tipo: {$tipo_autoridad_txt}."
                );

                echo json_encode([
                    'success' => true,
                    'message' => 'Autoridad registrada con éxito'
                ]);
            } else {
                throw new Exception("No se pudo registrar la autoridad (Error de DB o clave duplicada)");
            }
        } catch (Exception $e) {
            // ⭐️ REGISTRO: Fallo en Creación
            AuditLogger::log(
                'Autoridades',
                'Fallo Creación',
                "Intento fallido de crear autoridad '{$nombre_completo}'. Error: {$e->getMessage()}"
            );

            echo json_encode([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
        exit;
    }

    public function updateAutoridad()
    {
        header('Content-Type: application/json; charset=utf-8');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            exit;
        }

        $id_autoridad_raw = $_POST['id_autoridad'] ?? '';
        $id_autoridad_str = trim($id_autoridad_raw);

        if ($id_autoridad_str === '' || !is_numeric($id_autoridad_str) || (int)$id_autoridad_str <= 0) {
            echo json_encode(['success' => false, 'message' => 'ID de autoridad inválido o no proporcionado']);
            exit;
        }

        $id_autoridad = (int)$id_autoridad_str;
        $nombre_completo = '';
        $autoridad_anterior = $this->model->getAutoridadById($id_autoridad); // Obtener datos actuales

        try {
            // Validar datos básicos
            $required_fields = ['nombres', 'apellido_paterno', 'id_tipo_autoridad'];
            foreach ($required_fields as $field) {
                if (empty($_POST[$field])) {
                    throw new Exception("El campo $field es requerido");
                }
            }

            // Preparar datos para actualización
            $data = [
                'nombres' => trim($_POST['nombres']),
                'apellido_paterno' => trim($_POST['apellido_paterno']),
                'apellido_materno' => trim($_POST['apellido_materno'] ?? ''),
                'id_tipo_autoridad' => (int)$_POST['id_tipo_autoridad'],
                'estatus' => (int)$_POST['estatus'],
                'correo' => trim($_POST['correo'] ?? ''),
                'telefono' => trim($_POST['telefono'] ?? '')
            ];

            $nombre_completo = trim($data['nombres'] . ' ' . $data['apellido_paterno'] . ' ' . $data['apellido_materno']);

            // === LÓGICA CORREGIDA PARA id_region ===
            if ($data['id_tipo_autoridad'] == 1) { // Interna
                $data['cargo_interno'] = trim($_POST['cargo_interno'] ?? '');
                $data['id_agencia'] = (int)($_POST['id_agencia'] ?? 0);
                $data['id_region'] = null; // Internas NO tienen región en esta tabla
            } else if ($data['id_tipo_autoridad'] == 2) { // Externa
                $data['id_region'] = (int)($_POST['id_region'] ?? 0);
                $data['especialidad'] = trim($_POST['especialidad'] ?? '');
                $data['cargo_e_institucion'] = trim($_POST['cargo_e_institucion'] ?? '');
                // Limpiar campos internos para evitar errores
                $data['cargo_interno'] = null;
                $data['id_agencia'] = null;
            }

            // Actualizar en la base de datos
            $result = $this->model->updateAutoridad($id_autoridad, $data);

            if ($result) {
                // ⭐️ REGISTRO: Actualización Exitosa
                $autoridad_anterior = $this->model->getAutoridadById($id_autoridad);

                if (!$autoridad_anterior) {
                    echo json_encode(['success' => false, 'message' => 'Autoridad no encontrada']);
                    exit;
                }

                $nombre_anterior = trim($autoridad_anterior->nombres . ' ' . $autoridad_anterior->apellido_paterno . ' ' . ($autoridad_anterior->apellido_materno ?? ''));

                AuditLogger::log(
                    'Autoridades',
                    'Actualización',
                    "Se actualizó la autoridad ID: {$id_autoridad}. Nombre anterior: '{$nombre_anterior}', Nombre nuevo: '{$nombre_completo}'."
                );

                echo json_encode([
                    'success' => true,
                    'message' => 'Autoridad actualizada correctamente'
                ]);
            } else {
                throw new Exception("No se pudo actualizar la autoridad (Sin cambios o error de DB)");
            }
        } catch (Exception $e) {
            // ⭐️ REGISTRO: Fallo en Actualización
            AuditLogger::log(
                'Autoridades',
                'Fallo Actualización',
                "Intento fallido de actualizar autoridad ID: {$id_autoridad}. Error: {$e->getMessage()}"
            );

            echo json_encode([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
        exit;
    }

    public function toggleAutoridadStatus()
    {
        header('Content-Type: application/json; charset=utf-8');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            exit;
        }

        $id_autoridad = $_POST['id_autoridad'] ?? null;
        $current_status = $_POST['estatus'] ?? null;

        if (!$id_autoridad || $current_status === null) {
            echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
            exit;
        }

        try {
            $autoridad = $this->model->getAutoridadById($id_autoridad);

            if (!$autoridad) {
                echo json_encode(['success' => false, 'message' => 'Autoridad no encontrada']);
                exit;
            }
            $new_status = ($current_status == 1) ? 0 : 1;
            $result = $this->model->toggleAutoridadStatus($id_autoridad, $current_status);
            $nombre_completo = trim($autoridad->nombres . ' ' . $autoridad->apellido_paterno . ' ' . ($autoridad->apellido_materno ?? ''));
            if ($result) {
                $status_text_user = ($new_status == 1) ? 'activada' : 'desactivada';
                $status_log = ($new_status == 1) ? 'ACTIVA' : 'INACTIVA';

                // ⭐️ REGISTRO: Cambio de Estatus
                AuditLogger::log(
                    'Autoridades',
                    'Cambio de Estatus',
                    "Se cambió el estatus de la autoridad '{$nombre_completo}' (ID: {$id_autoridad}) a {$status_log}."
                );

                echo json_encode([
                    'success' => true,
                    'message' => "Autoridad $status_text_user correctamente",
                    'new_status' => $new_status
                ]);
            } else {
                throw new Exception("No se pudo cambiar el estatus");
            }
        } catch (Exception $e) {
            // ⭐️ REGISTRO: Fallo en Cambio de Estatus
            AuditLogger::log(
                'Autoridades',
                'Fallo Estatus',
                "Fallo al cambiar estatus de autoridad ID: {$id_autoridad}. Error: {$e->getMessage()}"
            );

            echo json_encode([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
        exit;
    }

    public function createTipoAutoridad()
    {
        header('Content-Type: application/json; charset=utf-8');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            exit;
        }

        $nombre_tipo = $_POST['nombre_tipo'] ?? '';

        if (empty($nombre_tipo)) {
            echo json_encode(['success' => false, 'message' => 'Nombre del tipo es requerido']);
            exit;
        }

        try {
            $id_tipo_creado = $this->model->createTipoAutoridad($nombre_tipo);

            if ($id_tipo_creado) {
                // ⭐️ REGISTRO: Creación de Tipo de Autoridad
                AuditLogger::log(
                    'Autoridades',
                    'Creación Tipo',
                    "Se creó el nuevo tipo de autoridad: '{$nombre_tipo}' (ID: {$id_tipo_creado})."
                );

                echo json_encode([
                    'success' => true,
                    'message' => 'Tipo de autoridad creado correctamente',
                    'id_tipo' => $id_tipo_creado,
                    'nombre_tipo' => $nombre_tipo
                ]);
            } else {
                throw new Exception("No se pudo crear el tipo de autoridad");
            }
        } catch (Exception $e) {
            // ⭐️ REGISTRO: Fallo en Creación de Tipo
            AuditLogger::log(
                'Autoridades',
                'Fallo Creación Tipo',
                "Fallo al crear tipo de autoridad '{$nombre_tipo}'. Error: {$e->getMessage()}"
            );

            echo json_encode([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
        exit;
    }

    // 🎯 HANDLEREQUEST UNIFICADO Y MEJORADO (Se mantiene igual, solo para referencia)
    public function handleRequest()
    {
        $action = $_GET['action'] ?? $_POST['action'] ?? 'index';

        // Detectar si es una petición AJAX (simplificado)
        $isAjax = (
            !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
        );

        // Si es AJAX o una acción específica que debe devolver JSON
        if ($isAjax || in_array($action, [
            'get_paginated_data',
            'get_agencias_by_region',
            'get_autoridad_for_edit',
            'create_autoridad',
            'update_autoridad',
            'toggle_autoridad_status',
            'create_tipo_autoridad'
        ])) {
            switch ($action) {
                case 'get_paginated_data':
                    $this->getPaginatedData();
                    break;
                case 'get_agencias_by_region':
                    $this->getAgenciasByRegion();
                    break;
                case 'get_autoridad_for_edit':
                    $this->getAutoridadForEdit();
                    break;
                case 'create_autoridad':
                    $this->createAutoridad();
                    break;
                case 'update_autoridad':
                    $this->updateAutoridad();
                    break;
                case 'toggle_autoridad_status':
                    $this->toggleAutoridadStatus();
                    break;
                case 'create_tipo_autoridad':
                    $this->createTipoAutoridad();
                    break;
                default:
                    // Para otras acciones AJAX no reconocidas
                    header('Content-Type: application/json');
                    echo json_encode(['success' => false, 'message' => 'Acción no reconocida']);
                    exit;
            }
        } else {
            // Para acciones no-AJAX (redirecciones normales)
            switch ($action) {
                case 'create_autoridad':
                case 'toggle_autoridad_status':
                case 'create_tipo_autoridad':
                    // Estas acciones ahora son AJAX, así que redirigimos al index
                    header('Location: index.php?controller=autoridad');
                    exit;
                default:
                    $this->index();
                    break;
            }
        }
    }
}
