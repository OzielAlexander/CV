<?php
// controllers/OficialiaController.php
require_once __DIR__ . '/../models/RegistroCasoModel.php';
require_once __DIR__ . '/../services/SessionManager.php';
require_once __DIR__ . '/../models/AgenciaModel.php';
require_once __DIR__ . '/../models/PersonalModel.php';
require_once __DIR__ . '/../models/MateriaModel.php';
require_once __DIR__ . '/../models/AutoridadModel.php';
require_once __DIR__ . '/../services/DBService.php';
// ⭐️ NUEVO: Importar el AuditLogger
require_once __DIR__ . '/../services/AuditLogger.php';


class OficialiaController
{
    private $casoModel;
    private $agenciaModel;
    private $personalModel;
    private $materiaModel;
    private $autoridadModel;
    private $db;

    public function __construct()
    {
        // Aseguramos la sesión iniciada
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->casoModel = new RegistroCasoModel();
        $this->agenciaModel = new AgenciaModel();
        $this->personalModel = new PersonalModel();
        $this->materiaModel = new MateriaModel();

        $this->autoridadModel = new AutoridadModel();

        $this->db = DBService::getInstance()->getConnection();
    }

    // Muestra la vista principal (Carga catálogos y variables para el HTML inicial)
    public function index()
    {
        $user = SessionManager::getUser();
        $id_region_usuario = $user['id_region'] ?? 0;
        $id_usuario = $user['id_personal'] ?? null;

        // 1. Carga de catálogos para el formulario inicial
        $agencias = $this->agenciaModel->getActiveAgenciasByRegion($id_region_usuario);
        $tipos_expediente = $this->casoModel->getAllTiposExpediente();
        $estatus_solicitud = $this->casoModel->getAllEstatusSolicitud();
        $tipos_atencion = $this->casoModel->getAllTiposAtencion();
        $anexos = $this->casoModel->getAllAnexos();
        $motivos_relevantes = $this->casoModel->getAllMotivosRelevantes();

        // 2. Carga de catálogos para la sección de asignación
        $materias_catalogo = $this->materiaModel->getAllActiveMaterias();
        $peritos = $this->personalModel->getAllActivePeritosByRegion($id_region_usuario);

        // Definimos el nombre de usuario para el header (si es necesario)
        $nombre_usuario = ($user['nombres'] ?? '') . ' ' . ($user['apellido_paterno'] ?? '');

        // La vista principal (Router) ya incluyó el header. Aquí solo incluimos el cuerpo.
        include __DIR__ . '/../views/oficialia/index.php';
    }

    /**
     * Devuelve la lista de solicitudes en formato JSON para la tabla.
     */
    public function getListSolicitudesAjax()
    {
        if (ob_get_length()) {
            ob_clean();
        }
        header('Content-Type: application/json; charset=utf-8');

        if (!SessionManager::isLoggedIn() || (SessionManager::getUser()['rol'] ?? '') !== 'oficialia') {
            $this->sendJsonError('Acceso denegado.', 403);
        }

        $id_usuario = SessionManager::getUser()['id_personal'] ?? null;

        try {
            $solicitudes = $this->casoModel->getSolicitudesByUsuario($id_usuario);

            if (!$solicitudes) {
                $solicitudes = [];
            }

            echo json_encode(['success' => true, 'data' => $solicitudes, 'message' => 'Solicitudes cargadas con éxito.']);
        } catch (Throwable $e) {
            error_log("Error al cargar solicitudes AJAX: " . $e->getMessage());
            $this->sendJsonError('Error al obtener la lista de solicitudes desde el servidor.', 500);
        }
        exit;
    }


    /**
     * Nueva función de utilidad para enviar respuestas JSON de error
     */
    private function sendJsonError(string $message, int $code = 500)
    {
        if (ob_get_length()) {
            ob_clean();
        }
        http_response_code($code);
        echo json_encode(['success' => false, 'message' => $message]);
        exit;
    }

    /**
     * Obtiene autoridades INTERNAS adscritas a una agencia.
     */
    private function getAutoridadesByAgencia()
    {
        if (ob_get_length()) {
            ob_clean();
        }
        $id_agencia = $_GET['id_agencia'] ?? null;
        header('Content-Type: application/json; charset=utf-8');

        if (!$id_agencia || !is_numeric($id_agencia)) {
            echo json_encode(['success' => false, 'data' => [], 'message' => 'ID de Agencia requerido.']);
            exit;
        }

        try {
            // Usamos $this->autoridadModel para obtener autoridades internas
            $autoridades = $this->autoridadModel->getInternalAutoridadesByAgencia($id_agencia);
            echo json_encode(['success' => true, 'data' => $autoridades]);
        } catch (Throwable $e) {
            $this->sendJsonError('Error de servidor: ' . $e->getMessage());
        }
        exit;
    }

    /**
     * ⭐️ FUNCIÓN AGREGADA: Obtiene las autoridades externas para la región del usuario logueado.
     */
    private function getAutoridadesExternasAjax()
    {
        if (ob_get_length()) {
            ob_clean();
        }
        header('Content-Type: application/json; charset=utf-8');

        $user = SessionManager::getUser();
        $id_region = $user['id_region'] ?? 0;

        if ($id_region === 0) {
            $this->sendJsonError('ID de Región inválido. Verifique la sesión.', 400);
        }

        try {
            // Usamos $this->autoridadModel para la consulta de externas
            $autoridades = $this->autoridadModel->getExternalAutoridadesByRegion($id_region);

            echo json_encode(['success' => true, 'data' => $autoridades]);
        } catch (Throwable $e) {
            error_log("Error al cargar autoridades externas: " . $e->getMessage());
            $this->sendJsonError('Error al cargar autoridades externas: ' . $e->getMessage(), 500);
        }
        exit;
    }


    private function getPeritosByMateria()
    {
        if (ob_get_length()) {
            ob_clean();
        }
        header('Content-Type: application/json; charset=utf-8');

        $id_materia = $_GET['id_materia'] ?? null;
        $user = SessionManager::getUser();
        $id_region = $user['id_region'] ?? 0;

        if (!$id_materia || !is_numeric($id_materia) || $id_region === 0) {
            echo json_encode(['success' => false, 'data' => [], 'message' => 'Materia o Región inválida.']);
            exit;
        }

        try {
            $peritos = $this->personalModel->getPeritosByMateriaAndRegion($id_materia, $id_region);
            echo json_encode(['success' => true, 'data' => $peritos]);
        } catch (Throwable $e) {
            error_log("Error al cargar peritos filtrados: " . $e->getMessage());
            $this->sendJsonError('Error al cargar peritos.');
        }
        exit;
    }

    private function getMaterias()
    {
        if (ob_get_length()) {
            ob_clean();
        }
        header('Content-Type: application/json; charset=utf-8');
        try {
            $materias = $this->materiaModel->getAllActiveMaterias();
            echo json_encode(['success' => true, 'data' => $materias]);
        } catch (Throwable $e) {
            $this->sendJsonError('Error al cargar materias: ' . $e->getMessage());
        }
        exit;
    }

    private function findCaseByExpediente()
    {
        if (ob_get_length()) {
            ob_clean();
        }
        header('Content-Type: application/json; charset=utf-8');

        $expediente_num = $_GET['expediente_num'] ?? null;
        $id_agencia = $_GET['id_agencia'] ?? null;

        if (!$expediente_num || !$id_agencia) {
            $this->sendJsonError('Faltan datos de búsqueda (Agencia o Expediente).', 400);
        }

        try {
            $existing_case = $this->casoModel->findCaseByExpediente($id_agencia, $expediente_num);

            if ($existing_case) {
                echo json_encode([
                    'success' => true,
                    'found' => true,
                    'message' => 'Caso encontrado. Proceda a la asignación.',
                    'case_data' => $existing_case
                ]);
            } else {
                echo json_encode([
                    'success' => true,
                    'found' => false,
                    'message' => 'Carpeta no encontrada. Active el formulario para registrar un nuevo caso.'
                ]);
            }
        } catch (\Throwable $e) {
            $this->sendJsonError('Error de servidor durante la búsqueda: ' . $e->getMessage(), 500);
        }
        exit;
    }

    private function registerSolicitudForExistingCase()
    {
        if (ob_get_length()) {
            ob_clean();
        }
        header('Content-Type: application/json; charset=utf-8');

        $id_caso_existente = $_POST['id_caso_existente'] ?? null;
        $user_id = SessionManager::getUser()['id_personal'] ?? 0;

        if (!$id_caso_existente) {
            $this->sendJsonError('ID de caso existente requerido', 400);
        }

        try {
            $caso_existente = $this->casoModel->getCaseById($id_caso_existente);

            if (!$caso_existente) {
                throw new Exception("El caso existente no fue encontrado");
            }

            // Iniciar transacción aquí si es necesario, aunque el model debe manejarla si hace más de una cosa
            $id_solicitud = $this->casoModel->createSolicitud($id_caso_existente);

            // ⭐️ REGISTRO: Creación de Solicitud en caso existente
            $nomenclatura = $caso_existente['nomenclatura'] ?? 'N/A';
            AuditLogger::log(
                'Oficialía',
                'Creación Solicitud Caso Existente',
                "Se creó la Solicitud (ID: {$id_solicitud}) para el caso existente **{$nomenclatura}** (ID: {$id_caso_existente})."
            );

            echo json_encode([
                'success' => true,
                'message' => 'Solicitud asignada a caso existente',
                'id_solicitud' => $id_solicitud,
                'id_caso' => $id_caso_existente
            ]);
        } catch (Throwable $e) {
            // ⭐️ REGISTRO: Fallo
            AuditLogger::log(
                'Oficialía',
                'Fallo Solicitud Caso Existente',
                "Fallo al crear solicitud para caso ID: {$id_caso_existente}. Error: {$e->getMessage()}"
            );
            $this->sendJsonError('Error al asignar solicitud a caso existente: ' . $e->getMessage(), 500);
        }
        exit;
    }

    private function getDetallesSolicitud()
    {
        if (ob_get_length()) {
            ob_clean();
        }
        header('Content-Type: application/json; charset=utf-8');

        $id_solicitud = $_GET['id_solicitud'] ?? null;

        if (!$id_solicitud) {
            echo json_encode(['success' => false, 'message' => 'ID de solicitud requerido']);
            exit;
        }

        try {
            $detalles = $this->casoModel->getDetallesSolicitudById((int)$id_solicitud);

            if ($detalles) {
                echo json_encode(['success' => true, 'data' => $detalles]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Solicitud no encontrada']);
            }
        } catch (Throwable $e) {
            error_log("Error al obtener detalles de solicitud $id_solicitud: " . $e->getMessage());
            $this->sendJsonError('Error de servidor: No se pudieron cargar los detalles.');
        }
        exit;
    }


    /**
     * Maneja el enrutamiento de todas las peticiones del módulo Oficialía.
     */
    public function handleRequest()
    {
        $action = $_GET['action'] ?? $_POST['action'] ?? null;

        switch ($action) {
            case 'get_solicitudes_ajax':
                $this->getListSolicitudesAjax();
                break;
            case 'get_autoridades_externas':
                $this->getAutoridadesExternasAjax();
                break;
            case 'register_case':
                $this->registerCase();
                break;
            case 'register_solicitud':
                $this->registerSolicitud();
                break;
            case 'register_solicitud_for_existing_case':
                $this->registerSolicitudForExistingCase();
                break;
            case 'find_case_by_expediente':
                $this->findCaseByExpediente();
                break;
            case 'get_autoridades_by_agencia':
                $this->getAutoridadesByAgencia();
                break;
            case 'get_materias':
                $this->getMaterias();
                break;
            case 'get_peritos_by_materia':
                $this->getPeritosByMateria();
                break;
            case 'get_detalles_solicitud':
                $this->getDetallesSolicitud();
                break;
            case 'get_proximo_folio':
                $this->getProximoFolioPreview();
                break;
            case 'get_cursos_asignados':
                $this->getCursosAsignados();
                break;
            case 'get_curso_detalle_notif':
                $this->getCursoDetalleNotif();
                break;
            case 'count_cursos_pendientes':
                $this->countCursosPendientes();
                break;
            case 'marcar_curso_visto':
                $this->marcarCursoVisto();
                break;
            case 'register_nueva_autoridad':
                $this->registerNuevaAutoridadExterna();
                break;
            // =============================================
            default:
                $this->index();
                break;
        }
    }

    private function getProximoFolioPreview()
    {
        if (ob_get_length()) {
            ob_clean();
        }
        header('Content-Type: application/json; charset=utf-8');

        $id_region = $_GET['id_region'] ?? null;
        $year = date('Y');

        if (!$id_region) {
            echo json_encode(['success' => false, 'message' => 'ID de región requerido']);
            exit;
        }

        try {
            $proximo_folio = $this->casoModel->getCurrentFolioConsecutivo($id_region, $year);

            echo json_encode([
                'success' => true,
                'proximo_folio' => $proximo_folio,
                'message' => 'Previsualización del próximo folio'
            ]);
        } catch (Throwable $e) {
            $this->sendJsonError('Error al obtener próximo folio: ' . $e->getMessage());
        }
        exit;
    }

    private function getCursosAsignados()
    {
        if (ob_get_length()) ob_clean();
        header('Content-Type: application/json; charset=utf-8');

        $user = SessionManager::getUser();
        $id_usuario = $user['id_personal'] ?? null;
        if (!$id_usuario) {
            $this->sendJsonError('Usuario no autenticado.', 401);
        }

        try {
            $page = $_GET['page'] ?? 1;
            $search = $_GET['search'] ?? '';
            $limit = 10;
            $offset = ($page - 1) * $limit;

            // CONSULTA SIN DEPENDER DE materias_catalogo
            $sql = "SELECT
                    c.id_curso,
                    c.area_solicita,
                    c.ponente,
                    c.descripcion_curso,
                    c.fecha_inicio,
                    c.fecha_fin,
                    c.lugar_link,
                    c.correo_contacto,
                    c.fua,
                    pp.fua as fecha_asignacion
                FROM cursos c
                INNER JOIN participacion_personal pp ON c.id_curso = pp.id_curso
                WHERE pp.id_personal = :user_id";

            $params = [':user_id' => $id_usuario];

            if ($search) {
                $sql .= " AND (c.area_solicita LIKE :search
                     OR c.ponente LIKE :search
                     OR c.descripcion_curso LIKE :search)";
                $params[':search'] = "%$search%";
            }

            $sql .= " ORDER BY 
                    CASE WHEN c.fecha_fin IS NULL OR c.fecha_fin > NOW() THEN 0 ELSE 1 END,
                    c.fecha_inicio DESC
                LIMIT :limit OFFSET :offset";

            // Contar total
            $countSql = "SELECT COUNT(*) as total
                     FROM cursos c
                     INNER JOIN participacion_personal pp ON c.id_curso = pp.id_curso
                     WHERE pp.id_personal = :user_id";
            if ($search) {
                $countSql .= " AND (c.area_solicita LIKE :search
                          OR c.ponente LIKE :search
                          OR c.descripcion_curso LIKE :search)";
            }

            $stmt = $this->db->prepare($countSql);
            $countParams = $search ? [':user_id' => $id_usuario, ':search' => "%$search%"] : [':user_id' => $id_usuario];
            $stmt->execute($countParams);
            $total = $stmt->fetch(PDO::FETCH_OBJ)->total;

            // Ejecutar consulta principal
            $stmt = $this->db->prepare($sql);
            foreach ($params as $key => $value) {
                $type = is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR;
                $stmt->bindValue($key, $value, $type);
            }
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            $cursos = $stmt->fetchAll(PDO::FETCH_OBJ);

            echo json_encode([
                'success' => true,
                'data' => $cursos,
                'total' => (int)$total,
                'pagination' => [
                    'current_page' => (int)$page,
                    'total_pages' => ceil($total / $limit),
                    'total_records' => (int)$total
                ]
            ]);
        } catch (Throwable $e) {
            error_log("Error al cargar cursos asignados: " . $e->getMessage());
            $this->sendJsonError('Error al cargar cursos asignados.', 500);
        }
        exit;
    }

    /**
     * Obtiene detalle de un curso específico para el usuario actual
     */
    private function getCursoDetalleNotif()
    {
        if (ob_get_length()) ob_clean();
        header('Content-Type: application/json; charset=utf-8');

        $cursoId = $_GET['id'] ?? null;
        $user = SessionManager::getUser();
        $id_usuario = $user['id_personal'] ?? null;

        if (!$cursoId || !$id_usuario) {
            $this->sendJsonError('Datos incompletos.', 400);
        }

        try {
            $sql = "SELECT
                    c.*,
                    pp.fua as fecha_asignacion
                FROM cursos c
                INNER JOIN participacion_personal pp ON c.id_curso = pp.id_curso
                WHERE c.id_curso = :curso_id AND pp.id_personal = :user_id";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([':curso_id' => $cursoId, ':user_id' => $id_usuario]);
            $curso = $stmt->fetch(PDO::FETCH_OBJ);

            if ($curso) {
                echo json_encode(['success' => true, 'curso' => $curso]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Curso no encontrado o sin acceso']);
            }
        } catch (Throwable $e) {
            error_log("Error detalle curso: " . $e->getMessage());
            $this->sendJsonError('Error al cargar detalle del curso.', 500);
        }
        exit;
    }

    /**
     * Cuenta cursos pendientes del usuario actual
     */
    private function countCursosPendientes()
    {
        if (ob_get_length()) {
            ob_clean();
        }
        header('Content-Type: application/json; charset=utf-8');

        $user = SessionManager::getUser();
        $id_usuario = $user['id_personal'] ?? null;

        if (!$id_usuario) {
            $this->sendJsonError('Usuario no autenticado.', 401);
        }

        try {
            // Contar cursos pendientes (no finalizados)
            $sql = "SELECT COUNT(*) as count
                FROM cursos c
                INNER JOIN participacion_personal pp ON c.id_curso = pp.id_curso
                WHERE pp.id_personal = :user_id 
                AND (c.fecha_fin IS NULL OR c.fecha_fin > NOW())";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([':user_id' => $id_usuario]);
            $result = $stmt->fetch(PDO::FETCH_OBJ);

            echo json_encode(['success' => true, 'count' => $result->count]);
        } catch (Throwable $e) {
            error_log("Error contando cursos pendientes: " . $e->getMessage());
            echo json_encode(['success' => false, 'count' => 0, 'message' => $e->getMessage()]);
        }
        exit;
    }

    /**
     * Marca un curso como visto por el usuario
     */
    private function marcarCursoVisto()
    {
        if (ob_get_length()) {
            ob_clean();
        }
        header('Content-Type: application/json; charset=utf-8');

        $cursoId = $_POST['id_curso'] ?? null;
        $user = SessionManager::getUser();
        $id_usuario = $user['id_personal'] ?? null;

        if (!$cursoId || !$id_usuario) {
            $this->sendJsonError('Datos incompletos.', 400);
        }

        try {
            // Aquí podrías implementar una tabla para registrar vistas
            // Por ahora solo devolvemos éxito
            echo json_encode([
                'success' => true,
                'message' => 'Curso marcado como visto'
            ]);
        } catch (Throwable $e) {
            error_log("Error marcando curso como visto: " . $e->getMessage());
            $this->sendJsonError('Error al marcar curso como visto: ' . $e->getMessage(), 500);
        }
        exit;
    }

    private function registerCase()
    {
        if (ob_get_length()) {
            ob_clean();
        }
        header('Content-Type: application/json; charset=utf-8');

        $data = $_POST;
        $user = SessionManager::getUser();

        $id_usuario_atendio = $user['id_personal'] ?? null;
        $id_region = $user['id_region'] ?? 0;

        $clave_region = $this->getClaveRegionById($id_region);
        $expediente_num_log = $data['expediente_num'] ?? 'N/A';

        if (!$id_usuario_atendio) {
            $this->sendJsonError('Sesión de usuario inválida.', 401);
        }

        try {
            $validated_data = $this->validateAndMapData($data);

            // ⭐️ LÓGICA DE CORRECCIÓN: Asignar ID de agencia por defecto si falta (Autoridad Externa) ⭐️
            if (empty($validated_data['id_agencia'])) {
                $validated_data['id_agencia'] = 1;
                error_log("ADVERTENCIA: id_agencia faltante, asignando ID: 1 para Autoridad Externa.");
            }

            $year = date('Y');

            if ($id_region == 0) {
                throw new Exception("ID de región no encontrado.");
            }

            $folio_consecutivo = $this->casoModel->getNextFolioConsecutivo($id_region, $year);

            $agencia = $this->agenciaModel->getAgenciaById($validated_data['id_agencia']);

            if (!$agencia) {
                throw new Exception("Agencia no encontrada.");
            }

            $abrev_localidad = $this->getAbrevLocalidadByAgencia($validated_data['id_agencia']);

            $nomenclatura = "SP_{$clave_region}_{$abrev_localidad}_{$folio_consecutivo}_{$validated_data['num_oficio']}_{$year}";
            $validated_data['nomenclatura'] = $nomenclatura;
            $validated_data['folio'] = $folio_consecutivo;

            $id_caso = $this->casoModel->createCase($validated_data, $id_usuario_atendio);

            if (!$id_caso) {
                throw new Exception("El registro del caso principal falló.");
            }

            // ⭐️ REGISTRO: Creación de Caso Exitosa
            AuditLogger::log(
                'Oficialía',
                'Creación de Caso',
                "Se registró el nuevo caso **{$nomenclatura}** (Exp: {$expediente_num_log}, ID: {$id_caso})."
            );

            echo json_encode([
                'success' => true,
                'message' => 'Caso registrado con éxito.',
                'id_caso' => $id_caso,
                'nomenclatura' => $nomenclatura,
                'folio' => $folio_consecutivo
            ]);
        } catch (Throwable $e) {
            $msg = $e->getMessage();
            error_log("ERROR registerCase: " . $e->getMessage() . " en " . $e->getFile() . ":" . $e->getLine());

            if (str_contains($msg, 'Duplicate entry')) {
                $msg = 'Error: El Folio o Número de Oficio ya existe.';
            } else if (str_contains($msg, 'consecutivo')) {
                $msg = 'Error al generar el consecutivo.';
            } else {
                $msg = 'Error al registrar el caso: ' . $msg;
            }

            // ⭐️ REGISTRO: Fallo
            AuditLogger::log(
                'Oficialía',
                'Fallo Creación de Caso',
                "Fallo al registrar caso con Expediente: {$expediente_num_log}. Error: {$e->getMessage()}"
            );

            $this->sendJsonError($msg, 500);
        }
        exit;
    }

    private function registerNuevaAutoridadExterna()
    {
        if (ob_get_length()) ob_clean();
        header('Content-Type: application/json; charset=utf-8');

        $id_region = $_POST['id_region'] ?? null;
        $nombres = trim($_POST['nombre_auth'] ?? '');
        $paterno = trim($_POST['paterno_auth'] ?? '');
        $materno = trim($_POST['materno_auth'] ?? '');
        $cargo = trim($_POST['cargo_auth'] ?? '');
        $telefono = trim($_POST['telefono_auth'] ?? '');
        $correo = trim($_POST['correo_auth'] ?? '');

        if (!$id_region || !$nombres || !$paterno || !$cargo) {
            echo json_encode(['success' => false, 'message' => 'Faltan datos obligatorios']);
            exit;
        }

        try {
            $data = [
                'nombres' => $nombres,
                'apellido_paterno' => $paterno,
                'apellido_materno' => $materno,
                'id_tipo_autoridad' => 2, // Externa
                'estatus' => 1,
                'correo' => $correo,
                'telefono' => $telefono,
                'id_region' => $id_region,
                'especialidad' => '',
                'cargo_e_institucion' => $cargo
            ];

            $id_autoridad = $this->autoridadModel->createAutoridad($data);

            if ($id_autoridad) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Autoridad externa registrada con éxito',
                    'id_autoridad' => $id_autoridad
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al registrar la autoridad']);
            }
        } catch (Throwable $e) {
            error_log("Error registrando autoridad externa: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Error del servidor']);
        }
        exit;
    }

    private function registerSolicitud()
    {
        if (ob_get_length()) {
            ob_clean();
        }
        header('Content-Type: application/json; charset=utf-8');
        $data = $_POST;

        $id_caso = $data['id_caso'] ?? null;
        $materias_json = $data['materias_requeridas'] ?? '[]';
        $materias_requeridas = json_decode($materias_json, true);

        if (!$id_caso || !is_numeric($id_caso) || empty($materias_requeridas)) {
            $this->sendJsonError('Datos de solicitud o materias inválidos.', 400);
        }

        try {
            $caso = $this->casoModel->getCaseById($id_caso);

            // Iniciar transacción en el modelo para crear solicitud y materias/peritos
            $id_solicitud = $this->casoModel->createSolicitud($id_caso);

            $this->casoModel->assignMateriasToSolicitud($id_solicitud, $materias_requeridas);

            // ⭐️ REGISTRO: Creación de Solicitud Exitosa
            $materias_nombres = array_map(fn($m) => $this->casoModel->getMateriaNombreById($m['id_materia']), $materias_requeridas);
            $nomenclatura = $caso['nomenclatura'] ?? 'N/A';

            AuditLogger::log(
                'Oficialía',
                'Registro de Solicitud',
                "Se registró la Solicitud (ID: {$id_solicitud}) para el caso **{$nomenclatura}**. Materias: " . implode(', ', $materias_nombres)
            );

            echo json_encode([
                'success' => true,
                'message' => 'Solicitud de peritaje y materias registradas con éxito.',
                'id_solicitud' => $id_solicitud
            ]);
        } catch (Throwable $e) {
            // ⭐️ REGISTRO: Fallo
            AuditLogger::log(
                'Oficialía',
                'Fallo Registro de Solicitud',
                "Fallo al registrar solicitud para caso ID: {$id_caso}. Error: {$e->getMessage()}"
            );
            $this->sendJsonError('Error al registrar la solicitud: ' . $e->getMessage(), 500);
        }
        exit;
    }

    // --- MÉTODOS AUXILIARES ---

    private function getClaveRegionById($id_region)
    {
        try {
            $sql = "SELECT clave FROM regiones WHERE id_region = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id_region]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            return $result['clave'] ?? 'N_R'; // 'N_R' si no encuentra
        } catch (Exception $e) {
            error_log("Error al obtener clave de región: " . $e->getMessage());
            return 'N_R';
        }
    }

    private function getAbrevLocalidadByAgencia($id_agencia)
    {
        try {
            $sql = "SELECT l.abrev_localidad 
                 FROM agencias a 
                 INNER JOIN localidades l ON a.id_localidad = l.id_localidad 
                 WHERE a.id_agencia = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id_agencia]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$result) {
                error_log("No se encontró localidad para agencia ID: " . $id_agencia);
                return 'N_L';
            }

            return $result['abrev_localidad'] ?? 'N_L';
        } catch (Exception $e) {
            error_log("Error al obtener abreviatura de localidad para agencia $id_agencia: " . $e->getMessage());
            return 'N_L';
        }
    }

    // getProximoFolioPreview se encuentra en handleRequest

    private function validateAndMapData($data)
    {
        $required_fields = [
            'id_tipo_expediente',
            'expediente_num',
            'id_estatus_solicitud',
            'id_autoridad_fk',
            'num_oficio',
            'folio',
            'id_motivo_relevante',
            'id_tipo_atencion'
        ];

        foreach ($required_fields as $field) {
            if (empty($data[$field])) {
                throw new Exception("Falta el campo requerido: " . $field);
            }
        }

        $id_agencia_sent = $data['id_agencia'] ?? null;

        $mapped_data = [
            'id_tipo_expediente' => (int)($data['id_tipo_expediente']),
            'nomenclatura' => $data['nomenclatura'] ?? 'N/A',
            'folio' => trim($data['folio']),
            'num_oficio' => trim($data['num_oficio']),
            'expediente_num' => trim($data['expediente_num']),
            'id_agencia' => (int)$id_agencia_sent,
            'descripcion_anexo' => $data['hallazgo'] ?? null,
            'id_anexo' => (int)($data['id_anexo'] ?? 0),
            'id_estatus_solicitud' => (int)($data['id_estatus_solicitud']),
            'detalle_hallazgo_relevante' => $data['hallazgo'] ?? null,
            'id_motivo_relevante' => (int)($data['id_motivo_relevante']),
            'id_tipo_atencion' => (int)($data['id_tipo_atencion']),
            'id_autoridad_fk' => (int)($data['id_autoridad_fk']),
        ];

        return $mapped_data;
    }
}
