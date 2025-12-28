<?php
define('AJAX_REQUEST', true);
require_once '../vendor/autoload.php';
require_once '../services/DBService.php';
require_once '../services/SessionManager.php';
require_once '../services/AuditLogger.php';

SessionManager::requireRole([3]);

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

$id_sol_materia = $_POST['id_sol_materia'] ?? 0;
$entregado_a = trim($_POST['entregado_a'] ?? '');
$observaciones = trim($_POST['observaciones'] ?? '');

if ($id_sol_materia <= 0 || empty($entregado_a)) {
    echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
    exit;
}

$db = DBService::getInstance()->getConnection();
$user = SessionManager::getUser();
$entregado_por = $user['id_personal'];

try {
    $db->beginTransaction();

    // CONSULTA CORREGIDA (ESTABA ROTA)
    $sql = "SELECT 
                ap.id_estatus_perito, 
                ap.id_asignacion, 
                rc.nomenclatura, 
                cm.nombre_materia,
                smr.id_solicitud
            FROM asignacion_peritos ap
            JOIN solicitud_materia_requerida smr ON ap.id_sol_materia = smr.id_sol_materia
            JOIN solicitudes s ON smr.id_solicitud = s.id_solicitud
            JOIN registro_casos rc ON s.id_caso = rc.id_caso
            JOIN cat_materias cm ON smr.id_materia = cm.id_materia
            WHERE ap.id_sol_materia = ? 
            LIMIT 1";

    $stmt = $db->prepare($sql);
    $stmt->execute([$id_sol_materia]);
    $asignacion = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$asignacion) {
        throw new Exception("Materia no encontrada o no asignada");
    }

    $estatus = (int)$asignacion['id_estatus_perito'];
    if (!in_array($estatus, [3, 5])) {
        throw new Exception("Solo se puede registrar entrega si está FINALIZADO o ENTREGADO A OFICIALÍA");
    }

    // Verificar duplicado
    $sql = "SELECT 1 FROM entrega_dictamen_fisico 
            WHERE id_sol_materia = ? AND estatus_entrega = 1";
    $stmt = $db->prepare($sql);
    $stmt->execute([$id_sol_materia]);
    if ($stmt->fetchColumn()) {
        throw new Exception("Ya se registró la entrega física de este dictamen");
    }

    // Registrar entrega
    $sql = "INSERT INTO entrega_dictamen_fisico 
            (id_sol_materia, entregado_a, entregado_por, observaciones) 
            VALUES (?, ?, ?, ?)";
    $stmt = $db->prepare($sql);
    $stmt->execute([$id_sol_materia, $entregado_a, $entregado_por, $observaciones]);

    // Cambiar estatus
    $sql = "UPDATE asignacion_peritos SET id_estatus_perito = 6 WHERE id_sol_materia = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$id_sol_materia]);

    $db->commit();

    AuditLogger::log(
        'Oficialía',
        'Entrega Física Dictamen',
        "Entrega física registrada - Materia: {$asignacion['nombre_materia']} - Caso: {$asignacion['nomenclatura']} - Recibió: $entregado_a"
    );

    echo json_encode([
        'success' => true,
        'message' => 'Entrega física registrada correctamente'
    ]);

} catch (Exception $e) {
    if ($db->inTransaction()) $db->rollBack();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}