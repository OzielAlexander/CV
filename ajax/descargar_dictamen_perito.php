<?php
// ajax/descargar_dictamen_perito.php
require_once '../services/DBService.php';

$id_sol_materia = $_GET['id_sol_materia'] ?? 0;
if ($id_sol_materia <= 0) die('ID inválido');

$db = DBService::getInstance()->getConnection();

$sql = "SELECT d.ruta_documento_pdf 
        FROM dictamenes d
        JOIN solicitud_materia_requerida smr ON d.id_solicitud = smr.id_solicitud
        JOIN asignacion_peritos ap ON d.id_perito_asignado = ap.id_personal AND smr.id_sol_materia = ap.id_sol_materia
        WHERE smr.id_sol_materia = ? AND ap.id_estatus_perito = 3
        LIMIT 1";

$stmt = $db->prepare($sql);
$stmt->execute([$id_sol_materia]);
$ruta = $stmt->fetchColumn();

if ($ruta && file_exists("../$ruta")) {
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="Dictamen_Perito_' . $id_sol_materia . '.pdf"');
    readfile("../$ruta");
    exit;
} else {
    die('Dictamen no encontrado o perito aún no lo ha entregado');
}