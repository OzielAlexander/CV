<?php
// controllers/IndiciosController.php (VERSIÓN COMPLETA PARA AMBOS ROLES)

// 🚨 CORRECCIÓN: RegistroCasoModel ya no es necesario aquí si movemos la lógica de búsqueda
// Si necesitas otras funciones de RegistroCasoModel, mantén la línea.
// require_once 'models/RegistroCasoModel.php'; 
require_once 'models/IndiciosModel.php';
require_once 'services/DBService.php';
require_once 'services/AuditLogger.php';
require_once 'services/SessionManager.php'; // Asegurado

class IndiciosController
{
    private $dbService;

    public function __construct()
    {
        // Inicializar el servicio de DB una sola vez
        $this->dbService = DBService::getInstance();
    }

    /**
     * Enrutador principal.
     */
    public function handleRequest()
    {
        // Nota: Asumo que SessionManager::start() o similar ya se llamó en el index principal.
        $rol_usuario = $_SESSION['user']['rol_id'] ?? null;
        $id_usuario_logueado = $_SESSION['user']['id_personal'] ?? null;
        $action = $_GET['action'] ?? 'index';

        switch ($rol_usuario) {
            case 2: // Rol 2 = Perito
                $this->handlePeritoRequest($action, $id_usuario_logueado);
                break;
            case 3: // Rol 3 = Oficialía
                $this->handleOficialiaRequest($action, $id_usuario_logueado);
                break;
            case 4: // Rol 4 = Bodega
                $this->handleBodegaRequest($action);
                break;

            default:
                // Puedes redirigir a login o mostrar un error
                header("Location: login.php");
                exit;
        }
    }

    // =================================================================
    // === DEFINICIÓN DE MANEJADORES DE ROL ===
    // =================================================================

    // === SECCIÓN BODEGA (Rol 4) ===
    private function handleBodegaRequest($action)
    {
        $id_indicio = isset($_GET['id']) ? intval($_GET['id']) : 0;

        switch ($action) {
            case 'create':
                $this->showCreateForm();
                break;
            case 'store':
                $this->saveIndicio();
                break;
            case 'edit':
                $this->showEditForm($id_indicio);
                break;
            case 'update':
                $this->updateIndicio();
                break;
            case 'trazabilidad':
                $this->showTrazabilidad_Bodega($id_indicio);
                break;
            case 'store_transfer':
                $this->saveTransferencia_Bodega();
                break;
            case 'check_nomenclatura':
                $this->checkNomenclatura();
                break;
            case 'find_case_by_expediente':
                // ⭐️ CORRECCIÓN: Usaremos la nueva función del IndiciosModel ⭐️
                $this->findCaseByExpediente();
                break;
            case 'get_all_casos': // ⭐️ NUEVA ACCIÓN ⭐️
                $this->getAllCasosAjax();
                break;
            case 'get_folio_preview':
                $this->getFolioPreviewAjax();
                break;
            case 'index':
            default:
                $this->showIndiciosList();
                break;
        }
    }

    // === SECCIÓN PERITO (Rol 2) ===
    private function handlePeritoRequest($action, $id_usuario_logueado)
    {
        $id_indicio = isset($_GET['id']) ? intval($_GET['id']) : 0;

        switch ($action) {
            case 'trazabilidad':
                $this->showTrazabilidad_Perito($id_indicio);
                break;
            case 'store_transfer':
                $this->saveTransferencia_Perito();
                break;
            case 'solicitar_devolucion':
                $this->solicitarDevolucion();
                break;
            case 'check_nomenclatura':
                $this->checkNomenclatura();
                break;
            case 'index':
            default:
                $this->showPeritoIndiciosList($id_usuario_logueado);
                break;
        }
    }

    // === SECCIÓN OFICIALÍA (Rol 3) ===
    private function handleOficialiaRequest($action, $id_usuario_logueado)
    {
        $id_indicio = isset($_GET['id']) ? intval($_GET['id']) : 0;

        switch ($action) {
            case 'trazabilidad':
                $this->showTrazabilidad_Oficialia($id_indicio);
                break;
            case 'store_transfer':
                $this->saveTransferencia_Oficialia();
                break;
            case 'index':
            default:
                $this->showOficialiaIndiciosList($id_usuario_logueado);
                break;
        }
    }

    // =================================================================
    // === LÓGICA DE VISTAS Y POST (Con Auditoría) ===
    // =================================================================

    // --- VISTAS LISTADO ---
    private function showIndiciosList()
    {
        $indiciosModel = new IndiciosModel($this->dbService->getConnection());

        $id_region_usuario = $_SESSION['user']['id_region'] ?? null;
        $rol_usuario = $_SESSION['user']['rol_id'] ?? 0;

        if ($rol_usuario == 1) { // Si es Admin (Rol 1)
            $id_region_filtro = null;
        } else {
            // Se filtra por la región del usuario logueado (Bodega/Oficialía)
            $id_region_filtro = $id_region_usuario;
        }

        $indicios = $indiciosModel->getAllIndicios($id_region_filtro);

        require 'views/indicios/bodega_index.php';
    }

    private function showPeritoIndiciosList($id_perito)
    {
        $indiciosModel = new IndiciosModel($this->dbService->getConnection());
        $indicios_perito = $indiciosModel->getIndiciosPorPerito($id_perito);

        if (isset($_SESSION['mensaje_exito'])) {
            $mensaje_exito = $_SESSION['mensaje_exito'];
            unset($_SESSION['mensaje_exito']);
        }
        if (isset($_SESSION['mensaje_error'])) {
            $mensaje_error = $_SESSION['mensaje_error'];
            unset($_SESSION['mensaje_error']);
        }

        require 'views/indicios/perito_index.php';
    }

    private function showOficialiaIndiciosList($id_oficialia)
    {
        $indiciosModel = new IndiciosModel($this->dbService->getConnection());
        // Nota: Asumo que getIndiciosPorPerito también funciona para Oficialía (rol 3) si está en trazabilidad
        $indicios_oficialia = $indiciosModel->getIndiciosPorPerito($id_oficialia);

        if (isset($_SESSION['mensaje_exito'])) {
            $mensaje_exito = $_SESSION['mensaje_exito'];
            unset($_SESSION['mensaje_exito']);
        }
        if (isset($_SESSION['mensaje_error'])) {
            $mensaje_error = $_SESSION['mensaje_error'];
            unset($_SESSION['mensaje_error']);
        }

        require 'views/indicios/oficialia_index.php';
    }

    // --- VISTAS Y LÓGICA CRUD ---

    private function showCreateForm()
    {
        $indiciosModel = new IndiciosModel($this->dbService->getConnection());

        $user = SessionManager::getUser();
        if (is_object($user)) {
            $user = (array)$user;
        }

        $id_usuario_actual = $user['id_personal'] ?? 0;
        $nombres = $user['nombres'] ?? '';
        $apellidos = $user['apellido_paterno'] ?? '';
        $id_region_usuario = $user['id_region'] ?? 0;

        $nombre_usuario_actual = trim("$nombres $apellidos");
        if (empty($nombre_usuario_actual)) {
            $nombre_usuario_actual = "Usuario (ID: $id_usuario_actual)";
        }

        $nuevo_folio = $indiciosModel->getProximoFolioPreview($id_region_usuario);

        // Carga de catálogos
        $estatus_indicio = $indiciosModel->getEstatusIndicio();
        $tipos_indicio = $indiciosModel->getTiposIndicio();
        $regiones = $indiciosModel->getRegiones();
        $tipos_ubicacion = $indiciosModel->getTiposUbicacion();
        $clasificaciones_ubicacion = $indiciosModel->getClasificacionesUbicacion();
        $materias = $indiciosModel->getMaterias();
        $servidores = $indiciosModel->getServidoresPublicos();
        $embalajes = $indiciosModel->getEmbalajes();

        require 'views/indicios/create.php';
    }

    private function saveIndicio()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $indiciosModel = new IndiciosModel($this->dbService->getConnection());

            $id_region = $_POST['id_region'] ?? 0;
            $clave_region = $indiciosModel->getClaveRegion($id_region);

            // 💡 Forzar el estatus a "Registrado en Bodega" (ID 1)
            $_POST['id_estatus_indicio'] = 1;

            // Manejo de la excepción InvalidArgumentException si falta el ID_CASO
            try {
                $resultado = $indiciosModel->createIndicio($_POST);
            } catch (InvalidArgumentException $e) {
                $_SESSION['mensaje_error'] = "Error de Validación: " . $e->getMessage();
                header("Location: bodegaindex.php?controller=indicios&action=create");
                exit();
            }

            if ($resultado === true) {
                $_SESSION['mensaje_exito'] = "¡Indicio registrado exitosamente!";

                // ⭐️ LÓGICA DE AUDITORÍA: Creación
                $nomenclatura_final = $indiciosModel->getUltimaNomenclaturaByRegion($id_region);

                AuditLogger::log(
                    'Indicios (Bodega)',
                    'Creación de Indicio',
                    "Se registró el nuevo indicio con Folio: **$nomenclatura_final**"
                );
            } else {
                $_SESSION['mensaje_error'] = $resultado;
                // ⭐️ LÓGICA DE AUDITORÍA: Fallo
                AuditLogger::log(
                    'Indicios (Bodega)',
                    'Fallo Creación',
                    "Fallo al registrar indicio en región {$clave_region}. Error: {$resultado}"
                );
            }
            header("Location: bodegaindex.php?controller=indicios&action=index");
            exit();
        }
    }

    private function showEditForm($id_indicio)
    {
        if ($id_indicio <= 0) {
            $_SESSION['mensaje_error'] = "ID de indicio inválido.";
            header("Location: bodegaindex.php?controller=indicios");
            exit();
        }
        $indiciosModel = new IndiciosModel($this->dbService->getConnection());
        $indicio_data = $indiciosModel->getIndicioFullById($id_indicio);

        if (!$indicio_data) {
            $_SESSION['mensaje_error'] = "Indicio no encontrado (ID: $id_indicio).";
            header("Location: bodegaindex.php?controller=indicios");
            exit();
        }

        // Carga de catálogos
        $estatus_indicio = $indiciosModel->getEstatusIndicio();
        $tipos_indicio = $indiciosModel->getTiposIndicio();
        $regiones = $indiciosModel->getRegiones();
        $tipos_ubicacion = $indiciosModel->getTiposUbicacion();
        $clasificaciones_ubicacion = $indiciosModel->getClasificacionesUbicacion();
        $materias = $indiciosModel->getMaterias();
        $servidores = $indiciosModel->getServidoresPublicos();
        require 'views/indicios/edit.php';
    }

    private function updateIndicio()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_indicio = isset($_POST['id_indicio']) ? intval($_POST['id_indicio']) : 0;

            if ($id_indicio <= 0) {
                $_SESSION['mensaje_error'] = "Error: ID de indicio faltante.";
                header("Location: bodegaindex.php?controller=indicios");
                exit();
            }

            $indiciosModel = new IndiciosModel($this->dbService->getConnection());

            $nomenclatura = $_POST['nomenclatura'] ?? "ID: $id_indicio";

            $success = $indiciosModel->updateIndicio($_POST);

            if ($success) {
                $_SESSION['mensaje_exito'] = "¡Indicio actualizado correctamente!";

                // ⭐️ LÓGICA DE AUDITORÍA: Actualización
                AuditLogger::log(
                    'Indicios (Bodega)',
                    'Actualización de Indicio',
                    "Se actualizaron los datos del indicio: **$nomenclatura**"
                );
            } else {
                $_SESSION['mensaje_error'] = "No se pudo actualizar el indicio. Verifique que la nomenclatura no esté duplicada.";
                // ⭐️ LÓGICA DE AUDITORÍA: Fallo
                AuditLogger::log(
                    'Indicios (Bodega)',
                    'Fallo Actualización',
                    "Fallo al actualizar el indicio: $nomenclatura"
                );
            }

            header("Location: bodegaindex.php?controller=indicios&action=index");
            exit();
        }
        header("Location: bodegaindex.php?controller=indicios&action=index");
        exit();
    }

    // --- LÓGICA DE TRAZABILIDAD (BODEGA, PERITO, OFICIALÍA) y DEVOLUCIÓN ---

    // showTrazabilidad_Bodega, saveTransferencia_Bodega, showTrazabilidad_Perito, saveTransferencia_Perito, 
    // showTrazabilidad_Oficialia, saveTransferencia_Oficialia, solicitarDevolucion (Mantenidos sin cambios)

    private function showTrazabilidad_Bodega($id_indicio)
    {
        $indiciosModel = new IndiciosModel($this->dbService->getConnection());

        $id_usuario_logueado = $_SESSION['user']['id_personal'] ?? 0;
        $nombre_usuario_logueado = $_SESSION['user']['nombre'] ?? 'Usuario Desconocido';
        $form_action_url = 'bodegaindex.php?controller=indicios&action=store_transfer';
        $back_url = 'bodegaindex.php?controller=indicios';

        if ($id_indicio <= 0) {
            $_SESSION['mensaje_error'] = "ID de indicio inválido.";
            header("Location: $back_url");
            exit();
        }

        $indicio = $indiciosModel->getIndicioById($id_indicio);
        $historial = $indiciosModel->getTrazabilidadPorIndicio($id_indicio);
        $servidores = $indiciosModel->getServidoresPublicos();

        if (!$indicio) {
            $_SESSION['mensaje_error'] = "Indicio no encontrado (ID: $id_indicio).";
            header("Location: $back_url");
            exit();
        }
        require 'views/indicios/trazabilidad.php';
    }

    private function saveTransferencia_Bodega()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $indiciosModel = new IndiciosModel($this->dbService->getConnection());

            $id_indicio = $_POST['id_indicio'] ?? 0;
            $id_servidor_recibe = $_POST['id_servidor_recibe'] ?? 0;

            if (empty($id_indicio) || empty($_POST['id_servidor_entrega']) || empty($id_servidor_recibe)) {
                $_SESSION['mensaje_error'] = "Error: Faltan datos obligatorios (Entrega/Recibe).";
                header("Location: bodegaindex.php?controller=indicios&action=trazabilidad&id=" . $id_indicio);
                exit();
            }

            $success = $indiciosModel->addTransferenciaCustodia($_POST);

            if ($success) {
                $_SESSION['mensaje_exito'] = "Transferencia registrada exitosamente.";

                // ⭐️ LÓGICA DE AUDITORÍA: Transferencia (Bodega)
                $indicio_detalle = $indiciosModel->getIndicioById($id_indicio);
                $nomenclatura = $indicio_detalle['nomenclatura'] ?? "ID: $id_indicio";
                $recibe_nombre = $indiciosModel->getServidorNombreCompleto($id_servidor_recibe);

                AuditLogger::log(
                    'Trazabilidad (Bodega)',
                    'Transferencia de Custodia',
                    "El indicio **$nomenclatura** fue entregado a: **$recibe_nombre**"
                );
            } else {
                $_SESSION['mensaje_error'] = "Error: No se pudo registrar la transferencia.";
            }

            header("Location: bodegaindex.php?controller=indicios&action=trazabilidad&id=" . $id_indicio);
            exit();
        }
        header("Location: bodegaindex.php?controller=indicios");
        exit();
    }

    private function showTrazabilidad_Perito($id_indicio)
    {
        $indiciosModel = new IndiciosModel($this->dbService->getConnection());

        $id_usuario_logueado = $_SESSION['user']['id_personal'] ?? 0;
        $nombre_usuario_logueado = $_SESSION['user']['nombre'] ?? 'Usuario Desconocido';
        $form_action_url = 'peritajesindex.php?controller=indicios&action=store_transfer';
        $back_url = 'peritajesindex.php?controller=indicios';

        if ($id_indicio <= 0) {
            $_SESSION['mensaje_error'] = "ID de indicio inválido.";
            header("Location: $back_url");
            exit();
        }

        $indicio = $indiciosModel->getIndicioById($id_indicio);
        $historial = $indiciosModel->getTrazabilidadPorIndicio($id_indicio);
        $servidores = $indiciosModel->getServidoresPublicos();

        if (!$indicio) {
            $_SESSION['mensaje_error'] = "Indicio no encontrado (ID: $id_indicio).";
            header("Location: $back_url");
            exit();
        }
        require 'views/indicios/trazabilidad.php';
    }

    private function getAllCasosAjax()
    {
        ob_clean();
        header('Content-Type: application/json; charset=utf-8');

        $filtros = [
            'fecha_inicio' => $_GET['fecha_inicio'] ?? null,
            'fecha_fin' => $_GET['fecha_fin'] ?? null,
            'expediente_num' => $_GET['search']['value'] ?? null // Filtro de búsqueda DataTables
        ];

        try {
            $indiciosModel = new IndiciosModel($this->dbService->getConnection());

            // DataTables requiere una respuesta con la estructura sEcho/iTotalRecords.
            // Asumo que tu DataTables está configurado para un JSON simple (data: [..])
            $casos = $indiciosModel->getAllCasosForSelection($filtros);

            // Si usas server-side processing, necesitarías adaptar esto
            echo json_encode([
                "data" => $casos // Devolvemos el array de datos
            ]);
        } catch (\Throwable $e) {
            error_log("Error en getAllCasosAjax: " . $e->getMessage());
            // Devolvemos una respuesta de error válida para DataTables
            echo json_encode(['data' => [], 'error' => 'Error al cargar casos.']);
        }
        exit;
    }

    private function saveTransferencia_Perito()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $indiciosModel = new IndiciosModel($this->dbService->getConnection());

            $id_indicio = $_POST['id_indicio'] ?? 0;
            $id_servidor_recibe = $_POST['id_servidor_recibe'] ?? 0;

            if (empty($id_indicio) || empty($_POST['id_servidor_entrega']) || empty($id_servidor_recibe)) {
                $_SESSION['mensaje_error'] = "Error: Faltan datos obligatorios (Entrega/Recibe).";
                header("Location: peritajesindex.php?controller=indicios&action=trazabilidad&id=" . $id_indicio);
                exit();
            }

            $success = $indiciosModel->addTransferenciaCustodia($_POST);

            if ($success) {
                $_SESSION['mensaje_exito'] = "Transferencia registrada correctamente.";

                // ⭐️ LÓGICA DE AUDITORÍA: Transferencia (Perito)
                $indicio_detalle = $indiciosModel->getIndicioById($id_indicio);
                $nomenclatura = $indicio_detalle['nomenclatura'] ?? "ID: $id_indicio";
                $recibe_nombre = $indiciosModel->getServidorNombreCompleto($id_servidor_recibe);

                AuditLogger::log(
                    'Trazabilidad (Perito)',
                    'Transferencia de Custodia',
                    "El indicio **$nomenclatura** fue transferido a: **$recibe_nombre**"
                );
            } else {
                $_SESSION['mensaje_error'] = "Error: No se pudo registrar la transferencia.";
            }

            header("Location: peritajesindex.php?controller=indicios&action=trazabilidad&id=" . $id_indicio);
            exit();
        }
        header("Location: peritajesindex.php?controller=indicios");
        exit();
    }

    private function showTrazabilidad_Oficialia($id_indicio)
    {
        $indiciosModel = new IndiciosModel($this->dbService->getConnection());

        $id_usuario_logueado = $_SESSION['user']['id_personal'] ?? 0;
        $nombre_usuario_logueado = $_SESSION['user']['nombre'] ?? 'Usuario Desconocido';
        $form_action_url = 'oficialia.php?controller=indicios&action=store_transfer';
        $back_url = 'oficialia.php?controller=indicios';

        if ($id_indicio <= 0) {
            $_SESSION['mensaje_error'] = "ID de indicio inválido.";
            header("Location: $back_url");
            exit();
        }

        $indicio = $indiciosModel->getIndicioById($id_indicio);
        $historial = $indiciosModel->getTrazabilidadPorIndicio($id_indicio);
        $servidores = $indiciosModel->getServidoresPublicos();

        if (!$indicio) {
            $_SESSION['mensaje_error'] = "Indicio no encontrado (ID: $id_indicio).";
            header("Location: $back_url");
            exit();
        }
        require 'views/indicios/trazabilidad.php';
    }

    private function saveTransferencia_Oficialia()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $indiciosModel = new IndiciosModel($this->dbService->getConnection());
            $id_indicio = $_POST['id_indicio'] ?? 0;
            $id_servidor_recibe = $_POST['id_servidor_recibe'] ?? 0;


            if (empty($id_indicio) || empty($_POST['id_servidor_entrega']) || empty($id_servidor_recibe)) {
                $_SESSION['mensaje_error'] = "Error: Faltan datos obligatorios (Entrega/Recibe).";
                header("Location: oficialia.php?controller=indicios&action=trazabilidad&id=" . $id_indicio);
                exit();
            }

            $success = $indiciosModel->addTransferenciaCustodia($_POST);

            if ($success) {
                $_SESSION['mensaje_exito'] = "Transferencia registrada.";
                // ⭐️ LÓGICA DE AUDITORÍA: Transferencia (Oficialía)
                $indicio_detalle = $indiciosModel->getIndicioById($id_indicio);
                $nomenclatura = $indicio_detalle['nomenclatura'] ?? "ID: $id_indicio";
                $recibe_nombre = $indiciosModel->getServidorNombreCompleto($id_servidor_recibe);

                AuditLogger::log(
                    'Trazabilidad (Oficialía)',
                    'Transferencia de Custodia',
                    "El indicio **$nomenclatura** fue entregado a: **$recibe_nombre**"
                );
            } else {
                $_SESSION['mensaje_error'] = "Error: No se pudo registrar la transferencia.";
            }
            header("Location: oficialia.php?controller=indicios&action=trazabilidad&id=" . $id_indicio);
            exit();
        }
        header("Location: oficialia.php?controller=indicios");
        exit();
    }


    // --- LÓGICA DE DEVOLUCIÓN Y AJAX ---

    private function solicitarDevolucion()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: peritajesindex.php?controller=indicios");
            exit;
        }

        $id_indicio = $_POST['id_indicio'] ?? 0;
        $id_perito = $_SESSION['user']['id_personal'] ?? 0;
        $id_estatus_pendiente = 8; // ID 8 = "Pendiente de Devolución"

        if (empty($id_indicio) || empty($id_perito)) {
            $_SESSION['mensaje_error'] = "Error: Faltan datos para la solicitud.";
            header("Location: peritajesindex.php?controller=indicios");
            exit;
        }

        $indiciosModel = new IndiciosModel($this->dbService->getConnection());

        $success = $indiciosModel->solicitarDevolucion($id_indicio, $id_perito, $id_estatus_pendiente);

        if ($success) {
            $_SESSION['mensaje_exito'] = "Solicitud de devolución para el indicio (ID: $id_indicio) enviada a Bodega.";

            // ⭐️ LÓGICA DE AUDITORÍA: Solicitud de Devolución
            $indicio_detalle = $indiciosModel->getIndicioById($id_indicio);
            $nomenclatura = $indicio_detalle['nomenclatura'] ?? "ID: $id_indicio";

            AuditLogger::log(
                'Indicios (Perito)',
                'Solicitud Devolución',
                "Perito (ID: $id_perito) solicitó la devolución del indicio: **$nomenclatura**"
            );
        } else {
            $_SESSION['mensaje_error'] = "Error: No se pudo procesar la solicitud. Verifique que usted tiene la custodia del indicio.";
            // ⭐️ LÓGICA DE AUDITORÍA: Fallo
            AuditLogger::log(
                'Indicios (Perito)',
                'Fallo Solicitud Devolución',
                "Intento fallido de devolución por el perito (ID: $id_perito) del indicio (ID: $id_indicio). No es custodio."
            );
        }

        header("Location: peritajesindex.php?controller=indicios");
        exit;
    }

    private function checkNomenclatura()
    {
        $nomenclatura = $_GET['nomenclatura'] ?? '';
        if (empty($nomenclatura)) {
            echo json_encode(['exists' => false]);
            exit;
        }
        $indiciosModel = new IndiciosModel($this->dbService->getConnection());
        $existe = $indiciosModel->checkNomenclaturaExists($nomenclatura);

        header('Content-Type: application/json');
        echo json_encode(['exists' => $existe]);
        exit;
    }

    // ⭐️ MÉTODO AJAX CORREGIDO PARA USAR IndiciosModel ⭐️
    private function findCaseByExpediente()
    {
        ob_clean();
        header('Content-Type: application/json; charset=utf-8');

        $expediente_num = $_GET['expediente_num'] ?? null;

        if (!$expediente_num) {
            echo json_encode(['success' => false, 'message' => 'Debe ingresar un N° de Carpeta/Oficio.']);
            exit;
        }

        try {
            // 🚨 CORRECCIÓN CLAVE: Usar la nueva función del IndiciosModel
            $indiciosModel = new IndiciosModel($this->dbService->getConnection());
            $existing_cases = $indiciosModel->buscarCasoPorNomenclatura($expediente_num);

            if (!empty($existing_cases)) {
                // Devolvemos el array de posibles casos
                echo json_encode([
                    'success' => true,
                    'found' => true,
                    'case_data' => $existing_cases
                ]);
            } else {
                echo json_encode([
                    'success' => true,
                    'found' => false,
                    'message' => 'No se encontró el Expediente o Carpeta de Investigación en el sistema.'
                ]);
            }
        } catch (\Throwable $e) {
            error_log("Error en findCaseByExpediente (IndiciosController): " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Error de servidor al buscar caso: ' . $e->getMessage()]);
        }
        exit;
    }

    private function getFolioPreviewAjax()
    {
        ob_clean();
        header('Content-Type: application/json');

        $id_region = $_GET['id_region'] ?? null;

        if (!$id_region) {
            echo json_encode(['success' => false, 'folio' => 'Seleccione región']);
            exit;
        }

        $indiciosModel = new IndiciosModel($this->dbService->getConnection());

        $folio = $indiciosModel->getProximoFolioPreview($id_region);

        echo json_encode(['success' => true, 'folio' => $folio]);
        exit;
    }
}
