<?php
define('AJAX_REQUEST', true);
require_once '../services/DBService.php';
require_once '../services/SessionManager.php';
require_once '../models/AgenciaModel.php';

SessionManager::requireRole([1]);

$model = new AgenciaModel();

$page = max(1, (int)($_GET['page'] ?? 1));
$search = trim($_GET['search'] ?? '');
$region = $_GET['region'] ?? '';
$sort = $_GET['sort'] === 'recientes' ? 'recientes' : 'nombre';

$agencias = $model->getAllAgencias();
$lista = array_map(fn($a) => [
    'id_agencia' => (int)$a->id_agencia,
    'clave' => $a->clave,
    'nombre_agencia' => $a->nombre_agencia ?? '',
    'id_localidad' => $a->id_localidad ? (int)$a->id_localidad : null,
    'estatus' => (int)$a->estatus,
    'fua' => $a->fua,
    'nombre_localidad' => $a->nombre_localidad ?? '',
    'nombre_municipio' => $a->nombre_municipio ?? '',
    'nombre_region' => $a->nombre_region ?? '',
    'id_region' => $a->id_region ? (int)$a->id_region : null,
], $agencias);

// Filtros
if ($search) {
    $s = mb_strtolower($search);
    $lista = array_filter($lista, fn($a) =>
        mb_strpos(mb_strtolower($a['nombre_agencia']), $s) !== false ||
        mb_strpos(mb_strtolower($a['clave']), $s) !== false
    );
}

if ($region !== '') {
    $region = (int)$region;
    $lista = array_filter($lista, fn($a) => $a['id_region'] === $region);
}

// Orden
usort($lista, $sort === 'recientes'
    ? fn($a, $b) => ($b['fua'] ?? '') <=> ($a['fua'] ?? '')
    : fn($a, $b) => strcasecmp($a['nombre_agencia'], $b['nombre_agencia'])
);

// Paginación
$total = count($lista);
$perPage = 10;
$totalPages = max(1, ceil($total / $perPage));
$offset = ($page - 1) * $perPage;
$current = array_slice($lista, $offset, $perPage);

header('Content-Type: application/json; charset=utf-8');
echo json_encode([
    'success' => true,
    'agencias' => $current,
    'total' => $total,
    'totalPages' => $totalPages,
    'currentPage' => $page
], JSON_UNESCAPED_UNICODE);