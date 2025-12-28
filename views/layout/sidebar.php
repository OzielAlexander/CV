<?php
// views/layout/sidebar.php (ACTUALIZADO CON ROL BODEGA Y OFICIALIA)

// === CARGAR SERVICIOS ===
require_once __DIR__ . '/../../services/DBService.php';
require_once __DIR__ . '/../../services/SessionManager.php';

// === OBTENER USUARIO ===
SessionManager::start();
$user = SessionManager::getUser();

if (!$user) {
    header('Location: login.php');
    exit;
}

$nombre_usuario = $user['nombre'] ?? 'Usuario';
$user_rol_id = $user['rol_id'] ?? 0;
$region_nombre = 'Sin región';

// === OBTENER REGIÓN ===
if (!empty($user['id_region'] ?? null)) {
    try {
        $db = DBService::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT nombre_region FROM regiones WHERE id_region = :id");
        $stmt->execute([':id' => $user['id_region']]);
        $region = $stmt->fetch();

        if (is_object($region)) {
            $region = (array) $region;
        }

        $region_nombre = $region['nombre_region'] ?? 'Sin región';
    } catch (Exception $e) {
        error_log("Error región: " . $e->getMessage());
        $region_nombre = 'Sin región';
    }
}

// ⭐️ MODIFICACIÓN: La sección por defecto para Oficialía (rol 3) es 'solicitudes'
if ($user_rol_id == 3) {
    $current_section = $_GET['controller'] ?? 'solicitudes'; // <--- Página principal de Oficialía
} else {
    // Default para Admin, Perito, Bodega
    $current_section = $_GET['controller'] ?? 'dashboard'; 
}

?>

<div id="sidebar" class="position-fixed top-0 start-0 h-100 bg-primary text-white z-40 shadow" style="width: 256px;">
    <div class="p-4 h-100 d-flex flex-column">
        <div class="d-flex justify-content-center mb-4">
            <div class="sidebar-logo rounded-circle d-flex align-items-center justify-content-center shadow" style="width: 80px; height: 80px;">
                <img src="img/logo.png" alt="Fiscalía General del Estado" class="img-fluid" style="max-width: 100px; max-height: 100px;"
                    onerror="this.style.display='none'; document.querySelector('#logo-fallback').style.display='flex';" id="logo-sidebar">
                <div id="logo-fallback" class="logo-fallback bg-white rounded-circle d-flex align-items-center justify-content-center d-none" style="width: 40px; height: 40px;">
                    <i class="fas fa-balance-scale text-primary"></i>
                </div>
            </div>
        </div>

        <h2 class="text-center fw-bold mb-1">SIGEP</h2>
        <p class="text-center text-white-50 mb-4 small">Fiscalía General del Estado</p>

        <nav class="flex-grow-1">
            <div class="nav flex-column">

                <?php
                // =================================================
                // === LÓGICA DE MENÚ BASADA EN ROL ===
                // =================================================
                ?>

                <?php if ($user_rol_id == 1): // 1 = ROL DE ADMINISTRADOR ?>
                    
                    <?php $base_url = 'index.php?controller='; // Enrutador de Admin ?>
                    
                    <a href="<?= $base_url ?>dashboard" class="nav-item nav-link text-white py-3 mb-1 rounded <?= ($current_section == 'dashboard' ? 'active' : '') ?>">
                        <i class="fas fa-home me-3 fa-fw"></i>
                        <span>Inicio (Dashboard)</span>
                    </a>

                    <?php
                    $admin_sections = ['ubicacion', 'personal', 'materia', 'area', 'autoridad', 'agencia'];
                    $is_admin_active = in_array($current_section, $admin_sections);
                    ?>

                    <a href="#" class="nav-item nav-link text-white py-3 mb-1 rounded <?= $is_admin_active ? 'active' : '' ?>"
                        data-bs-toggle="collapse" data-bs-target="#adminSubmenu">
                        <i class="fas fa-cog me-3 fa-fw"></i>
                        <span>Administración</span>
                    </a>

                    <div class="collapse <?= $is_admin_active ? 'show' : '' ?>" id="adminSubmenu">
                        <a href="<?= $base_url ?>ubicacion" class="nav-item nav-link text-white-50 ms-4 py-2 small">
                            <i class="fas fa-map-marker-alt me-2 fa-fw"></i> Ubicaciones
                        </a>
                        <a href="<?= $base_url ?>personal" class="nav-item nav-link text-white-50 ms-4 py-2 small">
                            <i class="fas fa-users me-2 fa-fw"></i> Personal & Roles
                        </a>
                        <a href="<?= $base_url ?>materia" class="nav-item nav-link text-white-50 ms-4 py-2 small">
                            <i class="fas fa-vial me-2 fa-fw"></i> Materias & Campos
                        </a>
                        <a href="<?= $base_url ?>area" class="nav-item nav-link text-white-50 ms-4 py-2 small">
                            <i class="fas fa-building me-2 fa-fw"></i> Áreas Periciales
                        </a>
                        <a href="<?= $base_url ?>autoridad" class="nav-item nav-link text-white-50 ms-4 py-2 small">
                            <i class="fas fa-gavel me-2 fa-fw"></i> Autoridades
                        </a>
                        <a href="<?= $base_url ?>agencia" class="nav-item nav-link text-white-50 ms-4 py-2 small">
                            <i class="fas fa-briefcase me-2 fa-fw"></i> Agencias
                        </a>
                    </div>

                <?php elseif ($user_rol_id == 2): // 2 = ROL DE PERITO ?>

                    <?php $base_url = 'peritajesindex.php?controller='; // Enrutador de Perito ?>

                    <a href="<?= $base_url ?>dashboard" class="nav-item nav-link text-white py-3 mb-1 rounded <?= ($current_section == 'dashboard' ? 'active' : '') ?>">
                        <i class="fas fa-home me-3 fa-fw"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="<?= $base_url ?>dictamenes" class="nav-item nav-link text-white py-3 mb-1 rounded <?= ($current_section == 'dictamenes' ? 'active' : '') ?>">
                        <i class="fas fa-file-alt me-3 fa-fw"></i>
                        <span>Mis Dictámenes</span>
                    </a>
                    <a href="<?= $base_url ?>indicios" class="nav-item nav-link text-white py-3 mb-1 rounded <?= ($current_section == 'indicios' ? 'active' : '') ?>">
                        <i class="fas fa-box-open me-3 fa-fw"></i>
                        <span>Gestión de Indicios</span>
                    </a>
                    <a href="<?= $base_url ?>perfil" class="nav-item nav-link text-white py-3 mb-1 rounded <?= ($current_section == 'perfil' ? 'active' : '') ?>">
                        <i class="fas fa-user-cog me-3 fa-fw"></i>
                        <span>Mi Perfil</span>
                    </a>
                
                <?php elseif ($user_rol_id == 3): // 3 = ROL DE OFICIALÍA ?>

                    <?php $base_url = 'oficialia.php?controller='; // Enrutador de Oficialía ?>

                    <a href="<?= $base_url ?>solicitudes" class="nav-item nav-link text-white py-3 mb-1 rounded <?= ($current_section == 'solicitudes' ? 'active' : '') ?>">
                        <i class="bi bi-file-earmark-plus-fill me-3 fa-fw"></i>
                        <span>Solicitar Peritaje</span>
                    </a>
                    
                    <a href="<?= $base_url ?>indicios" class="nav-item nav-link text-white py-3 mb-1 rounded <?= ($current_section == 'indicios' ? 'active' : '') ?>">
                        <i class="bi bi-box-seam me-3 fa-fw"></i>
                        <span>Gestión de Indicios</span>
                    </a>
                    
                    <a href="<?= $base_url ?>perfil" class="nav-item nav-link text-white py-3 mb-1 rounded <?= ($current_section == 'perfil' ? 'active' : '') ?>">
                        <i class="fas fa-user-cog me-3 fa-fw"></i>
                        <span>Configuración</span>
                    </a>

                <?php elseif ($user_rol_id == 4): // 4 = ROL DE BODEGA ?>

                    <?php $base_url = 'bodegaindex.php?controller='; // Enrutador de Bodega ?>

                    <a href="<?= $base_url ?>dashboard" class="nav-item nav-link text-white py-3 mb-1 rounded <?= ($current_section == 'dashboard' ? 'active' : '') ?>">
                        <i class="fas fa-home me-3 fa-fw"></i>
                        <span>Dashboard</span>
                    </a>
                    
                    <a href="<?= $base_url ?>notificaciones" class="nav-item nav-link text-white py-3 mb-1 rounded <?= ($current_section == 'notificaciones' ? 'active' : '') ?>">
                        <i class="bi bi-bell-fill me-3 fa-fw"></i>
                        <span>Notificaciones</span>
                    </a>
                    
                    <a href="<?= $base_url ?>indicios" class="nav-item nav-link text-white py-3 mb-1 rounded <?= ($current_section == 'indicios' ? 'active' : '') ?>">
                        <i class="bi bi-box-seam me-3 fa-fw"></i>
                        <span>Registro de Indicios</span>
                    </a>
                    <a href="<?= $base_url ?>trazabilidad" class="nav-item nav-link text-white py-3 mb-1 rounded <?= ($current_section == 'trazabilidad' ? 'active' : '') ?>">
                        <i class="bi bi-arrows-exchange me-3 fa-fw"></i>
                        <span>Trazabilidad (Préstamos)</span>
                    </a>
                    <a href="<?= $base_url ?>inventario" class="nav-item nav-link text-white py-3 mb-1 rounded <?= ($current_section == 'inventario' ? 'active' : '') ?>">
                        <i class="bi bi-clipboard-data me-3 fa-fw"></i>
                        <span>Inventario</span>
                    </a>
                    <a href="<?= $base_url ?>perfil" class="nav-item nav-link text-white py-3 mb-1 rounded <?= ($current_section == 'perfil' ? 'active' : '') ?>">
                        <i class="fas fa-user-cog me-3 fa-fw"></i>
                        <span>Configuración</span>
                    </a>
                
                <?php endif; ?>
                <?php
                // =================================================
                // === FIN DE LÓGICA DE MENÚ BASADA EN ROL ===
                // =================================================
                ?>
            </div>
        </nav>

        <div class="pt-3 border-top border-primary mt-auto">
            <div class="d-flex align-items-center px-2 py-2 text-white">
                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                    <i class="fas fa-user text-white"></i>
                </div>
                <div class="flex-grow-1">
                    <p class="mb-0 small fw-medium"><?= htmlspecialchars($nombre_usuario) ?></p>
                    <p class="mb-0 text-white-50 small"><?= htmlspecialchars($region_nombre) ?></p>
                </div>
            </div>

            <a href="index.php?controller=login&action=logout"
                class="nav-link text-white py-2 mt-2 rounded d-flex align-items-center">
                <i class="fas fa-sign-out-alt me-3 fa-fw"></i>
                <span>Cerrar Sesión</span>
            </a>
        </div>
    </div>
</div>
