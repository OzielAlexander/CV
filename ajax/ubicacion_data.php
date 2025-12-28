<?php
// ajax/ubicacion_data.php
define('AJAX_REQUEST', true);
require_once '../services/DBService.php';
require_once '../services/SessionManager.php';
require_once '../models/UbicacionModel.php';

SessionManager::requireRole([1]);

$model = new UbicacionModel();
$type = $_GET['type'] ?? '';
$page = max(1, (int)($_GET['page'] ?? 1));
$search = trim($_GET['search'] ?? '');
$perPage = 10;

$items = [];
$total = 0;

if ($type === 'municipio') {
    $all = $model->getAllMunicipalidades();
    if ($search) {
        $s = mb_strtolower($search);
        $all = array_filter($all, fn($m) => mb_strpos(mb_strtolower($m->nombre_municipio), $s) !== false);
    }
    $total = count($all);
    $items = array_slice($all, ($page - 1) * $perPage, $perPage);
} 
elseif ($type === 'localidad') {
    $all = $model->getAllLocalidades();
    if ($search) {
        $s = mb_strtolower($search);
        $all = array_filter($all, fn($l) => 
            mb_strpos(mb_strtolower($l->nombre_localidad), $s) !== false ||
            mb_strpos(mb_strtolower($l->abrev_localidad ?? ''), $s) !== false
        );
    }
    $total = count($all);
    $items = array_slice($all, ($page - 1) * $perPage, $perPage);
}

$totalPages = max(1, ceil($total / $perPage));

header('Content-Type: application/json; charset=utf-8');
echo json_encode([
    'success' => true,
    'items' => $items,
    'total' => $total,
    'totalPages' => $totalPages,
    'currentPage' => $page
], JSON_UNESCAPED_UNICODE);