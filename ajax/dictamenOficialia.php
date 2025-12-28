<?php
// ajax/dictamenOficialia.php
define('AJAX_REQUEST', true);
require_once '../vendor/autoload.php';
require_once '../services/DBService.php';
require_once '../services/SessionManager.php';
require_once '../services/AuditLogger.php';

use TCPDF;

SessionManager::requireRole([3]); // Solo Oficialía (ajusta el rol según tu sistema)

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

$id_sol_materia = $_POST['id_sol_materia'] ?? 0;
$tipo_dictamen  = trim($_POST['tipo_dictamen'] ?? '');
$observaciones  = trim($_POST['observaciones'] ?? '');

if ($id_sol_materia <= 0 || empty($tipo_dictamen)) {
    echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
    exit;
}

if (!isset($_FILES['dictamen_file']) || $_FILES['dictamen_file']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['success' => false, 'message' => 'Debe subir un archivo PDF o Word']);
    exit;
}

$db = DBService::getInstance()->getConnection();

try {
    $db->beginTransaction();

    // 1. Obtener datos de la asignación
    // NUEVA LÓGICA: Oficialía puede registrar SIN importar el estatus del perito
    $sql = "SELECT 
            ap.id_asignacion, 
            ap.id_personal, 
            smr.id_solicitud,
            s.id_caso
        FROM asignacion_peritos ap
        JOIN solicitud_materia_requerida smr ON ap.id_sol_materia = smr.id_sol_materia
        JOIN solicitudes s ON smr.id_solicitud = s.id_solicitud
        WHERE smr.id_sol_materia = ? 
        LIMIT 1";

    $stmt = $db->prepare($sql);
    $stmt->execute([$id_sol_materia]);
    $asignacion = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$asignacion) {
        throw new Exception("No se encontró la solicitud materia con ID: $id_sol_materia");
    }

    // 2. Verificar que no exista ya dictamen de oficialía
    $sql = "SELECT id_dictamen FROM dictamenes 
            WHERE id_solicitud = ? AND id_perito_asignado = ? AND registrado_por_oficialia = 1";
    $stmt = $db->prepare($sql);
    $stmt->execute([$asignacion['id_solicitud'], $asignacion['id_personal']]);
    if ($stmt->fetch()) {
        throw new Exception("Ya existe un dictamen registrado por Oficialía");
    }

    // 3. Subir archivo
    $file = $_FILES['dictamen_file'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['pdf', 'doc', 'docx'])) {
        throw new Exception("Solo se permiten PDF, DOC o DOCX");
    }

    $nombre_unico = 'dictamen_oficialia_' . $asignacion['id_asignacion'] . '_' . time() . '.' . $ext;
    $ruta_destino = __DIR__ . '/../views/dictamenes/uploads/oficialia/' . $nombre_unico;

    if (!is_dir(dirname($ruta_destino))) {
        mkdir(dirname($ruta_destino), 0755, true);
    }

    if (!move_uploaded_file($file['tmp_name'], $ruta_destino)) {
        throw new Exception("Error al guardar el archivo");
    }

    $ruta_db = 'views/dictamenes/uploads/oficialia/' . $nombre_unico;

    // 4. Insertar dictamen de Oficialía
    $sql = "INSERT INTO dictamenes (
                id_solicitud, id_perito_asignado, fecha_asignacion,
                fecha_elaboracion, metodologia_usada, conclusiones,
                ruta_documento_pdf, tipo_dictamen,
                registrado_por_oficialia, fecha_registro_oficialia, observaciones_oficialia
            ) VALUES (
                ?, ?, NOW(), CURDATE(),
                'CONCLUIDO POR OFICIALÍA', 'Dictamen recibido y registrado en Oficialía de Partes',
                ?, ?,
                1, NOW(), ?
            )";

    $stmt = $db->prepare($sql);
    $stmt->execute([
        $asignacion['id_solicitud'],
        $asignacion['id_personal'],
        $ruta_db,
        $tipo_dictamen,
        $observaciones
    ]);

    // 5. Actualizar estatus de la asignación (opcional: nuevo estatus "ENTREGADO A OFICIALÍA")
    $sql = "UPDATE asignacion_peritos SET id_estatus_perito = 5 WHERE id_asignacion = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$asignacion['id_asignacion']]);

    $db->commit();

    AuditLogger::log(
        'Oficialía de Partes',
        'Registro de Dictamen',
        "Oficialía registró dictamen para solicitud materia ID: $id_sol_materia | Tipo: $tipo_dictamen"
    );

    echo json_encode([
        'success' => true,
        'message' => 'Dictamen registrado correctamente por Oficialía'
    ]);
} catch (Exception $e) {
    if ($db->inTransaction()) $db->rollBack();
    if (isset($ruta_destino) && file_exists($ruta_destino)) unlink($ruta_destino);

    error_log("Error dictamenOficialia.php: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
