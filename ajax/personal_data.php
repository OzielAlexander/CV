<?php
// ajax/personal_data.php
define('AJAX_REQUEST', true);

require_once '../services/DBService.php';
require_once '../services/SessionManager.php';
require_once '../models/PersonalModel.php';
require_once '../models/UbicacionModel.php';

// === PROTECCIÓN DE SESIÓN (OBLIGATORIO) ===
SessionManager::requireRole([1]); // Solo admin puede ver personal

// === INSTANCIAS ===
$personalModel = new PersonalModel();

$page = max(1, (int)($_GET['page'] ?? 1));
$search = trim($_GET['search'] ?? '');
$region = $_GET['region'] ?? '';
$sort = $_GET['sort'] ?? 'newest'; // newest | alpha

$personal = $personalModel->getPaginatedPersonal($page, $search, $region, $sort);
$total = $personalModel->getTotalPersonal($search, $region);
$totalPages = ceil($total / PersonalModel::PERSONAL_PER_PAGE);

header('Content-Type: application/json; charset=utf-8');
echo json_encode([
    'success' => true,
    'personal' => $personal,
    'total' => $total,
    'totalPages' => $totalPages,
    'currentPage' => $page,
    'sort' => $sort
], JSON_UNESCAPED_UNICODE);
exit;