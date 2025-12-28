<?php
// views/layout/header_oficialia.php (CORREGIDO)
require_once 'services/SessionManager.php';

$user = SessionManager::getUser();
$nombre_usuario = $user['nombre'] ?? 'Oficialía';
$rol_usuario = $user['rol'] ?? 'Oficialía de Partes';
$logout_url = 'index.php?controller=login&action=logout';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGEP | Oficialía de Partes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- Agregar SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --fiscalia-blue: #202A44;
            --fiscalia-white: #FFFFFF;
            --fiscalia-gray: #878B8F;
            --fiscalia-dark: #212121;
            --fiscalia-light-blue: #274CBC;

            /* Colores para estados de solicitudes */
            --proceso: #1E6FD9;
            /* Azul para "En proceso" */
            --proceso-light: #E8F2FF;
            /* Azul claro para variante light */
            --finalizado: #28A745;
            /* Verde para "Completado" */
            --finalizado-light: #E8F8EC;
            /* Verde claro para variante light */
            --rechazado: #DC3545;
            /* Rojo para "Rechazado" */
            --rechazado-light: #FDE8E8;
            /* Rojo claro para variante light */
            --enviado: #6C757D;
            /* Gris para "Enviado" */
            --enviado-light: #F8F9FA;
            /* Gris claro para variante light */
        }

        /* Colores de fondo principales */
        .bg-primary {
            background-color: var(--fiscalia-blue) !important;
        }

        .bg-gray {
            background-color: var(--fiscalia-gray) !important;
        }

        .bg-dark {
            background-color: var(--fiscalia-dark) !important;
        }

        .bg-white {
            background-color: var(--fiscalia-white) !important;
        }

        /* Colores de texto principales */
        .text-primary {
            color: var(--fiscalia-blue) !important;
        }

        .text-white {
            color: var(--fiscalia-white) !important;
        }

        .text-dark {
            color: var(--fiscalia-dark) !important;
        }

        .text-gray {
            color: var(--fiscalia-gray) !important;
        }

        /* Colores para estados de solicitudes - Fondo */
        .bg-proceso {
            background-color: var(--proceso) !important;
        }

        .bg-proceso-light {
            background-color: var(--proceso-light) !important;
        }

        .bg-finalizado {
            background-color: var(--finalizado) !important;
        }

        .bg-finalizado-light {
            background-color: var(--finalizado-light) !important;
        }

        .bg-rechazado {
            background-color: var(--rechazado) !important;
        }

        .bg-rechazado-light {
            background-color: var(--rechazado-light) !important;
        }

        .bg-enviado {
            background-color: var(--enviado) !important;
        }

        .bg-enviado-light {
            background-color: var(--enviado-light) !important;
        }

        /* Colores para estados de solicitudes - Texto */
        .text-proceso {
            color: var(--proceso) !important;
        }

        .text-finalizado {
            color: var(--finalizado) !important;
        }

        .text-rechazado {
            color: var(--rechazado) !important;
        }

        .text-enviado {
            color: var(--enviado) !important;
        }

        /* Clases utilitarias para combinaciones comunes */
        .estado-badge {
            padding: 0.35rem 0.75rem;
            border-radius: 0.375rem;
            font-size: 0.875rem;
            font-weight: 500;
            display: inline-block;
        }

        .estado-proceso {
            background-color: var(--proceso);
            color: white;
        }

        .estado-finalizado {
            background-color: var(--finalizado);
            color: white;
        }

        .estado-rechazado {
            background-color: var(--rechazado);
            color: white;
        }

        .estado-enviado {
            background-color: var(--enviado);
            color: white;
        }

        /* Variantes light para los estados */
        .estado-proceso-light {
            background-color: var(--proceso-light);
            color: var(--proceso);
        }

        .estado-finalizado-light {
            background-color: var(--finalizado-light);
            color: var(--finalizado);
        }

        .estado-rechazado-light {
            background-color: var(--rechazado-light);
            color: var(--rechazado);
        }

        .estado-enviado-light {
            background-color: var(--enviado-light);
            color: var(--enviado);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }

        .sidebar-logo {
            background: linear-gradient(135deg, var(--fiscalia-blue) 0%, var(--fiscalia-light-blue) 100%);
            box-shadow: 0 4px 12px rgba(39, 76, 188, 0.2);
        }

        .nav-item.active {
            background-color: rgba(255, 255, 255, 0.15);
            border-left: 4px solid white;
        }

        .card-hover {
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--fiscalia-blue) 0%, var(--fiscalia-light-blue) 100%);
            border: none;
            transition: all 0.3s ease;
            color: white;
        }

        .btn-primary-custom:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(39, 76, 188, 0.3);
            color: white;
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .table-row {
            transition: all 0.2s ease;
        }

        .table-row:hover {
            background-color: rgba(39, 76, 188, 0.03);
        }

        .input-focus:focus {
            box-shadow: 0 0 0 3px rgba(39, 76, 188, 0.1);
            border-color: var(--fiscalia-blue);
        }

        .loading-bar {
            height: 3px;
            background: linear-gradient(90deg, var(--fiscalia-blue) 0%, var(--fiscalia-light-blue) 50%, var(--fiscalia-blue) 100%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite linear;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 9999;
        }

        @keyframes loading {
            0% {
                background-position: 200% 0;
            }

            100% {
                background-position: -200% 0;
            }
        }

        .security-pattern {
            background-image: radial-gradient(circle, rgba(39, 76, 188, 0.05) 1px, transparent 1px);
            background-size: 20px 20px;
        }

        /* Animaciones personalizadas */
        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes slideIn {
            from {
                transform: translateY(10px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes scaleIn {
            from {
                transform: scale(0.95);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        @keyframes pulseSubtle {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.95;
            }
        }

        .animate-fade-in {
            animation: fadeIn 0.3s ease-in-out;
        }

        .animate-slide-in {
            animation: slideIn 0.3s ease-out;
        }

        .animate-scale-in {
            animation: scaleIn 0.2s ease-out;
        }

        .animate-pulse-subtle {
            animation: pulseSubtle 2s infinite;
        }

        /* Sidebar para móviles */
        @media (max-width: 991.98px) {
            #sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease-in-out;
                /* Fondo blanco en móvil para ver el contenido */
                background-color: var(--fiscalia-blue) !important;
                color: var(--fiscalia-white) !important;
                z-index: 1050;
                /* Mayor que el contenido principal */
            }

            #sidebar.show {
                transform: translateX(0);
            }

            /* Estilos para que el texto de la barra lateral se vea en fondo blanco */
            #sidebar .text-white {
                color: var(--fiscalia-white) !important;
            }

            #sidebar .text-white-50 {
                color: var(--fiscalia-gray) !important;
            }

            /* Estilo para el elemento activo en móvil (fondo blanco) */
            .nav-item.active {
                background-color: var(--fiscalia-light-blue) !important;
                color: var(--fiscalia-white) !important;
                border-left: 4px solid var(--fiscalia-white);
            }

            /* Texto de los enlaces activos en móvil */
            .nav-item.active .text-dark,
            .nav-item.active i {
                color: var(--fiscalia-white) !important;
            }

            /* El botón de perfil superior derecho debe quedar sobre el sidebar */
            .main-content .shadow {
                z-index: 1;
            }
        }

        @media (min-width: 992px) {
            .content-wrapper {
                /* Clase que vamos a crear para envolver Header y Main */
                margin-left: 256px;
            }
        }

        /* Estilos para la notificación de éxito */
        #successNotification {
            transform: translateX(100%);
            transition: transform 0.3s ease-in-out;
        }

        #successNotification.show {
            transform: translateX(0);
        }

        /* Estilos mejorados para los campos del formulario */
        .input-focus {
            transition: all 0.3s ease;
            border-radius: 0.375rem;
        }

        .input-focus:focus {
            box-shadow: 0 0 0 0.2rem rgba(32, 42, 68, 0.25);
            border-color: var(--fiscalia-blue);
        }

        /* Estilos para los bordes de los campos */
        .border-primary {
            border-color: var(--fiscalia-blue) !important;
        }

        .border-gray {
            border-color: var(--fiscalia-gray) !important;
        }

        /* Estilos para los dropdowns */
        .form-select {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23202A44' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 16px 12px;
            cursor: pointer;
        }

        .form-select:focus {
            border-color: var(--fiscalia-blue);
            box-shadow: 0 0 0 0.2rem rgba(32, 42, 68, 0.25);
        }

        /* Estilos para los botones */
        .btn {
            border-radius: 0.375rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        /* Estilos para las tarjetas internas */
        .bg-light {
            background-color: #f8f9fa !important;
        }

        /* Estilos para los placeholders */
        ::placeholder {
            color: #6c757d !important;
            opacity: 0.7;
        }

        /* Estilos para los labels */
        .form-label {
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .form-label.small {
            font-size: 0.875rem;
            font-weight: 500;
        }

        /* Estilos para el ícono de hamburguesa animado */
        .burger-icon {
            width: 24px;
            height: 20px;
            transition: transform 0.3s ease-in-out;
            margin: 0 auto;
        }

        /* Este es el bloque que define la transición y el origen */
        .burger-icon .line {
            display: block;
            width: 100%;
            height: 2px;
            border-radius: 2px;
            transition: all 0.3s ease-in-out;
            /* Nuevo: Centrar el origen de la transformación horizontalmente */
            transform-origin: center;
        }

        /* Transformación a 'X' cuando el menú está abierto */
        #menuToggle.is-active .line-1 {
            /* Rotamos y ajustamos la posición con más precisión para compensar la altura */
            transform: translate(1px, 7px) rotate(45deg);
        }

        #menuToggle.is-active .line-2 {
            opacity: 0;
            transform: scaleX(0);
            /* Simplemente reducir a cero */
        }

        #menuToggle.is-active .line-3 {
            /* Rotamos y ajustamos la posición con más precisión para compensar la altura */
            transform: translate(1px, -7px) rotate(-45deg);
        }

        /* Ajuste de posición del botón a la derecha */
        #menuToggle {
            top: 15px;
            /* Ajuste para que no esté tan pegado */
            right: 15px;
            /* Mueve el botón a la derecha */
            left: auto;
            /* Anula el 'start-3' si estaba en el HTML anterior */
            z-index: 1051;
            background-color: var(--fiscalia-blue) !important;
            border: none !important;
        }

        /* Aseguramos que el botón de perfil superior derecho no se vea afectado */
        @media (max-width: 991.98px) {
            #sidebar {
                /* Asegura que está totalmente fuera de vista */
                transform: translateX(-100%);
                transition: transform 0.3s ease-in-out;
                /* ... (otros estilos responsive) ... */
            }

            #sidebar.show {
                transform: translateX(0);
            }
        }

        @keyframes pulseSubtle {

            0%,
            100% {
                /* Opacidad Normal */
                opacity: 1;
            }

            50% {
                /* Reducción muy suave de la opacidad (casi imperceptible) */
                opacity: 0.85;
            }
        }
    </style>

</head>

<body class="security-pattern">
    <div id="loadingBar" class="loading-bar d-none"></div>
    <button id="menuToggle" class="btn btn-primary d-lg-none position-fixed top-3 end-3 z-50 shadow p-2">
        <div class="burger-icon d-flex flex-column justify-content-around">
            <span class="line line-1 bg-white"></span>
            <span class="line line-2 bg-white"></span>
            <span class="line line-3 bg-white"></span>
        </div>
    </button>
    <div id="overlay" class="position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-50 z-30 d-lg-none d-none"></div>

    <div id="sidebar" class="position-fixed top-0 start-0 h-100 bg-primary text-white z-40 shadow d-print-none" style="width: 256px;">
        <div class="p-4 h-100 d-flex flex-column">
            <div class="d-flex justify-content-center mb-4">
                <div class="sidebar-logo rounded-circle d-flex align-items-center justify-content-center shadow" style="width: 80px; height: 80px;">
                    <img src="img/logo.png" alt="Fiscalía General del Estado" class="img-fluid" style="max-width: 100px; max-height: 100px;" onerror="this.style.display='none'; document.querySelector('.logo-fallback').style.display='flex';">
                    <div class="logo-fallback bg-white rounded-circle d-flex align-items-center justify-content-center d-none" style="width: 40px; height: 40px;">
                        <i class="fas fa-balance-scale text-primary"></i>
                    </div>
                </div>
            </div>
            <h2 class="text-center fw-bold mb-1">SIGEP</h2>
            <p class="text-center text-white-50 mb-4 small">Fiscalía General del Estado de Guerrero</p>

            <nav class="flex-grow-1">
                <div class="nav flex-column">
                    <a href="#" class="nav-item nav-link text-white py-3 mb-1 rounded active" onclick="showSection('peritaje', this)">
                        <i class="fas fa-file-medical me-3 fa-fw"></i>
                        <span>Solicitar Peritaje</span>
                    </a>

                    <a href="#" class="nav-item nav-link text-white py-3 mb-1 rounded" onclick="showSection('solicitudes', this)">
                        <i class="fas fa-clipboard-list me-3 fa-fw"></i>
                        <span>Solicitudes</span>
                    </a>

                    <!-- COMPARECENCIAS: Icono de martillo de juez (perfecto) -->
                    <a href="#" class="nav-item nav-link text-white py-3 mb-1 rounded" onclick="showSection('comparecencia', this)">
                        <i class="fas fa-gavel me-3 fa-fw"></i>
                        <span>Comparecencias</span>
                    </a>

                    <!-- ASIGNACIÓN DE CURSOS: Icono de diploma o libro con gorro de graduación -->
                    <a href="#" class="nav-item nav-link text-white py-3 mb-1 rounded" onclick="showSection('cursos', this)">
                        <i class="fas fa-user-graduate me-3 fa-fw"></i>
                        <span>Asignación de Cursos</span>
                    </a>

                    <!-- En el menú lateral (sidebar) agrega este elemento: -->
                    <a href="#" class="nav-item nav-link text-white py-3 mb-1 rounded" onclick="showSection('notificaciones', this)">
                        <i class="fas fa-bell me-3 fa-fw"></i>
                        <span>Notificaciones</span>
                        <!-- Badge para contar notificaciones pendientes -->
                        <span id="notificaciones-count" class="badge bg-danger rounded-pill ms-auto d-none">0</span>
                    </a>

                    <a href="#" class="nav-item nav-link text-white py-3 mb-1 rounded" onclick="showSection('configuracion', this)">
                        <i class="fas fa-cog me-3 fa-fw"></i>
                        <span>Configuración</span>
                    </a>
                </div>
            </nav>
            <div class="pt-3 border-top border-primary">
                <div class="d-flex align-items-center px-2 py-2 text-white">
                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                        <i class="fas fa-user text-white"></i>
                    </div>
                    <div class="flex-grow-1">
                        <p class="mb-0 small fw-medium"><?= htmlspecialchars($nombre_usuario) ?></p>
                        <p class="mb-0 text-white-50 small"><?= htmlspecialchars($rol_usuario) ?></p>
                    </div>
                </div>
                <a href="<?= $logout_url ?>" class="nav-link text-white py-2 mt-2 rounded">
                    <i class="fas fa-sign-out-alt me-3 fa-fw"></i>
                    <span>Cerrar Sesión</span>
                </a>
            </div>
        </div>
    </div>

    <div class="content-wrapper min-vh-100 d-flex flex-column">

        <header class="bg-white shadow-sm border-bottom px-4 py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h2 fw-bold text-primary mb-0">SIGEP Oficialía</h1>
                <div class="d-flex align-items-center">
                    <div class="d-none d-md-flex align-items-center bg-primary bg-opacity-10 px-3 py-1 rounded-pill me-3 animate-pulse-subtle">
                        <i class="fas fa-wifi text-white me-2"></i>
                        <span class="small text-white fw-medium">Sistema en Línea</span>
                    </div>
                    <div class="d-none d-md-block text-end me-3">
                        <span class="text-muted small">Bienvenido,</span>
                        <span class="d-block fw-medium text-dark"><?= htmlspecialchars($nombre_usuario) ?></span>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-grow-1 p-4">