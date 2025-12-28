<!--<?php
// views/layout/navbar.php
// Define the current controller/page for active state highlighting
$current_controller = isset($_GET['controller']) ? $_GET['controller'] : 'home';
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">
            <img src="img/logo.png" alt="Logo" width="30" height="24" class="d-inline-block align-text-top">
            Sistema Periciales
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                
                <li class="nav-item">
                    <a class="nav-link <?= ($current_controller == 'home' ? 'active' : '') ?>" aria-current="page" href="index.php">
                        <i class="bi bi-house-door-fill"></i> Inicio
                    </a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?= ($current_controller == 'ubicacion' || $current_controller == 'catalogos' ? 'active' : '') ?>" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-gear-fill"></i> Administración
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="adminDropdown">
                        <li><a class="dropdown-item <?= ($current_controller == 'ubicacion' ? 'active' : '') ?>" href="index.php?controller=ubicacion">Ubicaciones (Región, Municipio)</a></li>
                        <li><a class="dropdown-item <?= ($current_controller == 'personal' ? 'active' : '') ?>" href="index.php?controller=personal">Personal (Peritos, Recepción)</a></li>
                        <li><a class="dropdown-item <?= ($current_controller == 'materia' ? 'active' : '') ?>" href="index.php?controller=materia">Materias Periciales (Catalogo, Campos Requeridos)</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="index.php?controller=catalogos">Catálogos Generales</a></li>
                    </ul>
                </li>
            </ul>
            
            <ul class="navbar-nav">
                 <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="bi bi-person-circle"></i> Perfil: [Usuario Actual]
                    </a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-outline-light ms-2" href="index.php?action=logout">
                        <i class="bi bi-box-arrow-right"></i> Salir
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>