<?php
// controllers/CursosController.php (Versión Completa)
require_once __DIR__ . '/../models/CursosModel.php';
require_once __DIR__ . '/../services/SessionManager.php';
// ⭐️ Incluir el AuditLogger
require_once __DIR__ . '/../services/AuditLogger.php';

class CursosController
{
    private $model;

    public function __construct()
    {
        // Aseguramos que la sesión esté iniciada
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->model = new CursosModel();
    }

    public function handleRequest()
    {
        $action = $_GET['action'] ?? $_POST['action'] ?? 'index';

        // Si es 'index' o 'list_cursos_full' (llamado desde el router GET)
        if ($action === 'index' || $action === 'list_cursos_full') {
            $this->listCursosFull();
            return;
        }

        // Manejo de acciones AJAX y POST
        switch ($action) {
            case 'list_cursos_ajax':
                $this->listAjax();
                break;
            case 'curso_detalle':
                $this->detalle();
                break;
            case 'get_personal_filtro':
                $this->getPersonalPorFiltro();
                break;
            case 'asignar_personal_curso':
                $this->asignarPersonal();
                break;
            case 'eliminar_participante':
                $this->eliminarParticipante();
                break;
            case 'crear_curso':
                $this->crearCurso();
                break;
            case 'eliminar_curso':
                $this->eliminarCurso();
                break;
            case 'exportar_pdf':
                $this->exportarPDF();
                break;
            case 'get_user_data':
                $this->getUserData();
                break;
            case 'cambiar_password':
                $this->cambiarPassword();
                break;
            default:
                $this->listAjax();
        }
    }

    /**
     * Prepara los datos y carga la vista de tabla completa para el usuario.
     */
    private function listCursosFull()
    {
        $user = SessionManager::getUser();
        $id_personal = $user['id_personal'] ?? 0;

        if ($id_personal == 0) {
            $_SESSION['mensaje_error'] = "Usuario no identificado.";
            header('Location: login.php');
            exit;
        }

        $cursos = $this->model->getCursosByPersonalId($id_personal);

        // Definimos $nombre_usuario para el header/layout
        $nombre_usuario = ($user['nombres'] ?? '') . ' ' . ($user['apellido_paterno'] ?? '');

        // Incluimos la nueva vista de tabla (views/cursos/index.php)
        require __DIR__ . '/../views/cursos/index.php';
    }


    private function listAjax()
    {
        ob_clean();
        header('Content-Type: application/json');
        $page = max(1, (int)($_GET['page'] ?? 1));
        $search = trim($_GET['search'] ?? '');
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $data = $this->model->getCursos($limit, $offset, $search);
        $total = $this->model->countCursos($search);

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

    private function detalle()
    {
        ob_clean();
        header('Content-Type: application/json');
        $id = (int)($_GET['id'] ?? 0);

        $curso = $this->model->getCursoById($id);
        $asignados = $this->model->getPersonalAsignado($id);

        $user = SessionManager::getUser();
        $disponibles = $this->model->getPersonalDisponible($user['id_region'] ?? 0);

        echo json_encode([
            'success' => !!$curso,
            'curso' => $curso,
            'asignados' => $asignados,
            'disponibles' => $disponibles
        ]);
        exit;
    }

    private function getPersonalPorFiltro()
    {
        ob_clean();
        header('Content-Type: application/json');

        $rol_filtro = !empty($_GET['rol_id']) ? (int)$_GET['rol_id'] : null;
        $user = SessionManager::getUser();

        $disponibles = $this->model->getPersonalDisponible($user['id_region'] ?? 0, $rol_filtro);

        echo json_encode(['success' => true, 'data' => $disponibles]);
        exit;
    }

    private function asignarPersonal()
    {
        ob_clean();
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            exit;
        }

        $id_curso = (int)($_POST['id_curso'] ?? 0);
        $id_personal = (int)($_POST['id_personal'] ?? 0);

        if ($id_curso <= 0 || $id_personal <= 0) {
            echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
            exit;
        }

        $exito = $this->model->asignarPersonal($id_curso, $id_personal);

        if ($exito) {
            // ⭐️ REGISTRO: Asignación de Personal
            $curso = $this->model->getCursoById($id_curso);
            $personal = $this->model->getPersonalSimpleById($id_personal);

            $nombre_curso = $curso['descripcion_curso'] ?? "ID {$id_curso}";
            $nombre_personal = $personal['nombre_completo'] ?? "ID {$id_personal}";

            AuditLogger::log(
                'Cursos',
                'Asignación Participante',
                "Se asignó al participante '{$nombre_personal}' al curso '{$nombre_curso}'."
            );
        }

        echo json_encode([
            'success' => $exito,
            'message' => $exito ? 'Personal agregado correctamente' : 'Error: Tal vez ya está asignado.'
        ]);
        exit;
    }

    private function eliminarParticipante()
    {
        ob_clean();
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            exit;
        }

        $id_participacion = (int)($_POST['id_participacion'] ?? 0);

        if ($id_participacion <= 0) {
            echo json_encode(['success' => false, 'message' => 'ID inválido']);
            exit;
        }

        // Obtener detalles ANTES de eliminar
        $participacion_detalle = $this->model->getParticipacionDetalle($id_participacion);

        $exito = $this->model->eliminarParticipacion($id_participacion);

        if ($exito && $participacion_detalle) {
            // ⭐️ REGISTRO: Eliminación de Participante
            $nombre_curso = $participacion_detalle['descripcion_curso'] ?? "ID {$participacion_detalle['id_curso']}";
            $nombre_personal = $participacion_detalle['nombre_completo'] ?? "ID {$participacion_detalle['id_personal']}";

            AuditLogger::log(
                'Cursos',
                'Eliminación Participante',
                "Se eliminó al participante '{$nombre_personal}' del curso '{$nombre_curso}' (ID Part: {$id_participacion})."
            );
        }

        echo json_encode([
            'success' => $exito,
            'message' => $exito ? 'Participante eliminado' : 'Error al eliminar'
        ]);
        exit;
    }

    private function crearCurso()
    {
        ob_clean();
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            exit;
        }

        $data = [
            'area_solicita' => trim($_POST['area_solicita'] ?? ''),
            'ponente' => trim($_POST['ponente'] ?? ''),
            'descripcion_curso' => trim($_POST['descripcion_curso'] ?? ''),
            'fecha_inicio' => $_POST['fecha_inicio'] ?? null,
            'fecha_fin' => !empty($_POST['fecha_fin']) ? $_POST['fecha_fin'] : null,
            'id_materia' => !empty($_POST['id_materia']) ? (int)$_POST['id_materia'] : null,
            'id_via_curso' => (int)($_POST['id_via_curso'] ?? 1),
            'lugar_link' => trim($_POST['lugar_link'] ?? ''),
            'correo_contacto' => trim($_POST['correo_contacto'] ?? '')
        ];

        if (empty($data['area_solicita']) || empty($data['ponente']) || empty($data['descripcion_curso']) || empty($data['fecha_inicio'])) {
            echo json_encode(['success' => false, 'message' => 'Faltan datos obligatorios']);
            exit;
        }

        try {
            $id = $this->model->crearCurso($data);

            if ($id) {
                // ⭐️ REGISTRO: Creación de Curso
                AuditLogger::log(
                    'Cursos',
                    'Creación de Curso',
                    "Se creó el curso '{$data['descripcion_curso']}' (ID: {$id}). Ponente: {$data['ponente']}."
                );

                echo json_encode([
                    'success' => true,
                    'id' => $id,
                    'message' => 'Curso creado con éxito'
                ]);
            } else {
                throw new Exception("No se pudo obtener el ID del curso creado.");
            }
        } catch (Exception $e) {
            // ⭐️ REGISTRO: Fallo en Creación
            AuditLogger::log(
                'Cursos',
                'Fallo Creación',
                "Fallo al crear curso '{$data['descripcion_curso']}'. Error: {$e->getMessage()}"
            );
            error_log("Error creando curso: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Error al guardar en base de datos']);
        }
        exit;
    }

    private function eliminarCurso()
    {
        ob_clean();
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            exit;
        }

        $id_curso = (int)($_POST['id_curso'] ?? 0);

        if ($id_curso <= 0) {
            echo json_encode(['success' => false, 'message' => 'ID inválido']);
            exit;
        }

        // Obtener nombre ANTES de la eliminación
        $curso_detalle = $this->model->getCursoById($id_curso);

        try {
            // 1. Eliminar las participaciones
            $this->model->eliminarParticipacionesPorCurso($id_curso);

            // 2. Luego eliminar el curso
            $exito = $this->model->eliminarCursoDefinitivo($id_curso);

            if ($exito) {
                // ⭐️ REGISTRO: Eliminación de Curso
                $nombre_curso = $curso_detalle['descripcion_curso'] ?? "ID {$id_curso}";
                AuditLogger::log(
                    'Cursos',
                    'Eliminación Definitiva',
                    "Se eliminó el curso '{$nombre_curso}' (ID: {$id_curso}). Participaciones asociadas eliminadas."
                );
            }

            echo json_encode([
                'success' => $exito,
                'message' => $exito ? 'Curso eliminado correctamente' : 'Error al eliminar el curso'
            ]);
        } catch (Exception $e) {
            // ⭐️ REGISTRO: Fallo en Eliminación
            AuditLogger::log(
                'Cursos',
                'Fallo Eliminación',
                "Fallo al eliminar curso ID: {$id_curso}. Error: {$e->getMessage()}"
            );
            error_log("Error eliminando curso: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Error en la base de datos']);
        }
        exit;
    }

    private function exportarPDF()
    {
        // 1. Obtener datos del usuario y los cursos
        $user = SessionManager::getUser();
        $nombre_usuario_completo = ($user['nombres'] ?? '') . ' ' . ($user['apellido_paterno'] ?? '');
        $id_personal = $user['id_personal'] ?? 0;

        $cursos = $this->model->getCursosByPersonalId($id_personal);

        // 2. Generar la tabla HTML para el PDF/Impresión
        $tabla_html = '<table style="width: 100%; border-collapse: collapse; margin-top: 20px;">';
        $tabla_html .= '
            <thead>
                <tr style="background-color: #f4f6f8;">
                    <th style="border: 1px solid #ddd; padding: 10px; text-align: left;">Título</th>
                    <th style="border: 1px solid #ddd; padding: 10px; text-align: left;">Materia</th>
                    <th style="border: 1px solid #ddd; padding: 10px; text-align: left;">Fecha Inicio</th>
                    <th style="border: 1px solid #ddd; padding: 10px; text-align: left;">Hora Inicio</th>
                    <th style="border: 1px solid #ddd; padding: 10px; text-align: left;">Fecha Fin</th>
                    <th style="border: 1px solid #ddd; padding: 10px; text-align: left;">Ponente</th>
                    <th style="border: 1px solid #ddd; padding: 10px; text-align: center;">Estatus</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($cursos as $curso) {
            $estado_color = $curso['estado_visual'] == 'Finalizado' ? '#198754' : '#0dcaf0';

            $tabla_html .= '
                <tr>
                    <td style="border: 1px solid #ddd; padding: 10px; font-weight: bold;">' . htmlspecialchars($curso['area_solicita']) . '</td>
                    <td style="border: 1px solid #ddd; padding: 10px;">' . htmlspecialchars($curso['nombre_materia'] ?? 'General') . '</td>
                    <td style="border: 1px solid #ddd; padding: 10px;">' . htmlspecialchars($curso['fecha_inicio_fmt_date']) . '</td>
                    <td style="border: 1px solid #ddd; padding: 10px;">' . htmlspecialchars($curso['fecha_inicio_fmt_time']) . '</td>
                    <td style="border: 1px solid #ddd; padding: 10px;">' . htmlspecialchars($curso['fecha_fin_fmt_date'] ?? 'N/A') . '</td>
                    <td style="border: 1px solid #ddd; padding: 10px;">' . htmlspecialchars($curso['ponente']) . '</td>
                    <td style="border: 1px solid #ddd; padding: 10px; text-align: center; color: ' . $estado_color . '; font-weight: bold;">' . htmlspecialchars($curso['estado_visual']) . '</td>
                </tr>';
        }

        $tabla_html .= '</tbody></table>';

        // 3. Generar el Documento Completo
        $html_content = '
        <!DOCTYPE html>
        <html>
        <head>
            <title>Reporte de Cursos Asignados</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 30px; }
                h1 { color: #202A44; border-bottom: 2px solid #274CBC; padding-bottom: 10px; }
                .meta { font-size: 0.9em; color: #555; margin-bottom: 20px; }
            </style>
        </head>
        <body>
            <h1>Reporte de Cursos Asignados - SIGEP</h1>
            <div class="meta">
                <p><strong>Usuario:</strong> ' . htmlspecialchars($nombre_usuario_completo) . '</p>
                <p><strong>Fecha de Generación:</strong> ' . date('d/m/Y H:i:s') . '</p>
            </div>
            ' . $tabla_html . '
            <p style="margin-top: 30px; font-size: 0.8em; color: #777;">Reporte generado automáticamente por el Sistema Integral de Gestión Pericial (SIGEP).</p>
        </body>
        </html>';

        // 4. Enviar los encabezados para forzar la descarga o impresión (depende del navegador)
        ob_clean();
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="Reporte_Cursos_Asignados_' . date('Ymd_His') . '.xls"');
        echo $html_content;
        exit;
    }


    private function getUserData()
    {
        ob_clean();
        header('Content-Type: application/json');

        $user = SessionManager::getUser();

        if ($user) {
            echo json_encode([
                'success' => true,
                'data' => $user
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'No se pudo obtener la información del usuario'
            ]);
        }
        exit;
    }


    private function cambiarPassword()
    {
        ob_clean();
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            exit;
        }

        $password_actual    = $_POST['password_actual']     ?? '';
        $password_nuevo     = $_POST['password_nuevo']      ?? '';
        $password_confirmar = $_POST['password_confirmar']  ?? '';

        if (empty($password_actual) || empty($password_nuevo) || empty($password_confirmar)) {
            echo json_encode(['success' => false, 'message' => 'Todos los campos son obligatorios']);
            exit;
        }

        if ($password_nuevo !== $password_confirmar) {
            echo json_encode(['success' => false, 'message' => 'Las nuevas contraseñas no coinciden']);
            exit;
        }

        if (strlen($password_nuevo) < 8) {
            echo json_encode(['success' => false, 'message' => 'La contraseña debe tener al menos 8 caracteres']);
            exit;
        }

        $user = SessionManager::getUser();
        $id_personal = $user['id_personal'];

        // Validar contraseña actual
        if (!$this->model->verificarPasswordActual($id_personal, $password_actual)) {
            AuditLogger::log('Oficialía/Perfil', 'Fallo Cambio Contraseña', "Contraseña actual incorrecta. Usuario ID: {$id_personal}");
            echo json_encode(['success' => false, 'message' => 'La contraseña actual es incorrecta']);
            exit;
        }

        // Actualizar contraseña
        $exito = $this->model->actualizarPassword($id_personal, $password_nuevo);

        if (!$exito) {
            echo json_encode(['success' => false, 'message' => 'Error al guardar la nueva contraseña']);
            exit;
        }

        // QUITAR BLOQUEO SI ESTABA ACTIVADO
        $fue_forzado = !empty($user['requiere_cambio_password']) && $user['requiere_cambio_password'] == 1;

        if ($fue_forzado) {
            $this->model->marcarCambioPasswordCompletado($id_personal); // ← método que ya tienes
            $_SESSION['user']['requiere_cambio_password'] = 0;
        }

        // Registrar en bitácora + auditoría
        $this->model->registrarCambioPasswordBitacora($id_personal);
        $nombre = trim($user['nombres'] . ' ' . $user['apellido_paterno']);

        AuditLogger::log(
            'Oficialía/Seguridad',
            $fue_forzado ? 'Cambio Contraseña OBLIGATORIO Completado' : 'Cambio Contraseña Voluntario',
            "Usuario '{$nombre}' (ID: {$id_personal}) cambió su contraseña. " . ($fue_forzado ? 'FORZADO por recuperación.' : 'Voluntario.')
        );

        echo json_encode([
            'success' => true,
            'message' => $fue_forzado
                ? '¡Contraseña actualizada! Ya puedes usar todo el sistema.'
                : 'Contraseña cambiada correctamente',
            'force_reload' => $fue_forzado // para que JS recargue la página y quite el bloqueo
        ]);
        exit;
    }
}
