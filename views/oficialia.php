<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fiscalía General del Estado - Sistema de Peritajes</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
            .main-content {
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
            .main-content .shadow {
                z-index: 1;
            }

            /* Movemos el encabezado principal a la derecha para evitar colisión con el botón de menú */
            header {
                padding-left: 60px !important;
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
    <!-- Loading Bar -->
    <div id="loadingBar" class="loading-bar d-none"></div>

    <!-- Sidebar -->
    <div id="sidebar" class="position-fixed top-0 start-0 h-100 bg-primary text-white z-40 shadow" style="width: 256px;">
        <div class="p-4 h-100 d-flex flex-column">
            <!-- Logo -->
            <div class="d-flex justify-content-center mb-4">
                <div class="sidebar-logo rounded-circle d-flex align-items-center justify-content-center shadow" style="width: 80px; height: 80px;">
                    <img src="img/logo.png" alt="Fiscalía General del Estado" class="img-fluid" style="max-width: 100px; max-height: 100px;" onerror="this.style.display='none'; document.querySelector('.logo-fallback').style.display='flex';">
                    <div class="logo-fallback bg-white rounded-circle d-flex align-items-center justify-content-center d-none" style="width: 40px; height: 40px;">
                        <i class="fas fa-balance-scale text-primary"></i>
                    </div>
                </div>
            </div>
            <h2 class="text-center fw-bold mb-1">Sistema de Gestión Pericial (SIGEP)</h2>
            <p class="text-center text-white-50 mb-4 small">Fiscalía General del Estado de Guerrero</p>

            <!-- Navigation Menu -->
            <nav class="flex-grow-1">
                <div class="nav flex-column">
                    <a href="#" class="nav-item nav-link text-white py-3 mb-1 rounded active" onclick="showSection('peritaje', this)">
                        <i class="fas fa-file-medical me-3 fa-fw"></i>
                        <span>Solicitar Peritaje</span>
                    </a>
                    <a href="#" class="nav-item nav-link text-white py-3 mb-1 rounded" onclick="showSection('solicitudes', this)">
                        <i class="fas fa-list-alt me-3 fa-fw"></i>
                        <span>Solicitudes</span>
                    </a>
                    <a href="#" class="nav-item nav-link text-white py-3 mb-1 rounded" onclick="showSection('configuracion', this)">
                        <i class="fas fa-cog me-3 fa-fw"></i>
                        <span>Configuración</span>
                    </a>
                </div>
            </nav>

            <!-- User Info & Logout -->
            <div class="pt-3 border-top border-primary">
                <div class="d-flex align-items-center px-2 py-2 text-white">
                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                        <i class="fas fa-user text-white"></i>
                    </div>
                    <div class="flex-grow-1">
                        <p class="mb-0 small fw-medium">Usuario Ejemplo</p>
                        <p class="mb-0 text-white-50 small">Fiscal</p>
                    </div>
                </div>
                <a href="#" class="nav-link text-white py-2 mt-2 rounded" onclick="logout()">
                    <i class="fas fa-sign-out-alt me-3 fa-fw"></i>
                    <span>Cerrar Sesión</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Mobile Menu Button -->
    <button id="menuToggle" class="btn btn-primary d-lg-none position-fixed top-3 end-3 z-50 shadow p-2">
        <div class="burger-icon d-flex flex-column justify-content-around">
            <span class="line line-1 bg-white"></span>
            <span class="line line-2 bg-white"></span>
            <span class="line line-3 bg-white"></span>
        </div>
    </button>

    <!-- Main Content -->
    <div class="main-content min-vh-100">
        <!-- Header -->
        <header class="bg-white shadow-sm border-bottom px-4 py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h2 fw-bold text-primary mb-0">SIGEP</h1>
                <div class="d-flex align-items-center">
                    <div class="d-none d-md-flex align-items-center bg-primary bg-opacity-10 px-3 py-1 rounded-pill me-3 animate-pulse-subtle">
                        <i class="fas fa-wifi text-white me-2"></i>
                        <span class="small text-white fw-medium">Sistema en Línea</span>
                    </div>
                    <div class="d-none d-md-block text-end me-3">
                        <span class="text-muted small">Bienvenido,</span>
                        <span class="d-block fw-medium text-dark">Usuario Ejemplo</span>
                    </div>
                </div>
            </div>
        </header>

        <!-- Content Sections -->
        <main class="p-4">
            <div id="peritaje-section" class="section animate-fade-in">
                <div class="card card-hover border-0 shadow-lg">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-4 border-bottom pb-3">
                            <div class="bg-primary rounded p-3 me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-file-alt text-white fs-4"></i>
                            </div>
                            <div>
                                <h1 class="h3 fw-bold text-primary mb-1">Control de Oficio</h1>
                                <p class="text-muted mb-0">Registro y seguimiento de oficios periciales</p>
                            </div>
                        </div>

                        <form id="oficioForm" class="needs-validation" novalidate>
                            <h2 class="h5 fw-bold text-dark mb-3 pt-2 border-bottom pb-2">Datos de Identificación del Oficio</h2>

                            <div class="row mb-3">
                                <div class="col-lg-3 col-md-6 mb-3 animate-slide-in">
                                    <label for="agencia" class="form-label fw-semibold text-dark">AGENCIA *</label>
                                    <select class="form-select input-focus border-primary border-2 is-invalid" id="agencia" required>
                                        <option value="" disabled selected>Seleccionar agencia</option>
                                        <option value="chilapa">Chilapa</option>
                                        <option value="chilpancingo">Chilpancingo</option>
                                        <option value="tierra-colorada">Tierra Colorada</option>
                                        <option value="taxco">Taxco</option>
                                        <option value="acapulco">Acapulco</option>
                                    </select>
                                    <div class="invalid-feedback">Por favor seleccione una agencia.</div>
                                </div>
                                <div class="col-lg-3 col-md-6 mb-3 animate-slide-in">
                                    <label for="carpeta" class="form-label fw-semibold text-dark">CARPETA DE INVESTIGACIÓN *</label>
                                    <input type="text" class="form-control input-focus border-primary border-2 is-invalid" id="carpeta" required placeholder="Ingrese número de carpeta">
                                    <div class="invalid-feedback">Por favor ingrese el número de carpeta.</div>
                                </div>
                                <div class="col-lg-3 col-md-6 mb-3 animate-slide-in">
                                    <label for="status" class="form-label fw-semibold text-dark">STATUS *</label>
                                    <select class="form-select input-focus border-primary border-2 is-invalid" id="status" required>
                                        <option value="" disabled selected>Seleccionar status</option>
                                        <option value="activo">Activo</option>
                                        <option value="pendiente">Pendiente</option>
                                        <option value="concluido">Concluido</option>
                                        <option value="cancelado">Cancelado</option>
                                    </select>
                                    <div class="invalid-feedback">Por favor seleccione el status.</div>
                                </div>
                                <div class="col-lg-3 col-md-6 mb-3 animate-slide-in">
                                    <label for="autoridad" class="form-label fw-semibold text-dark">AUTORIDAD *</label>
                                    <input type="text" class="form-control input-focus border-primary border-2 is-invalid" id="autoridad" required placeholder="Ingrese autoridad">
                                    <div class="invalid-feedback">Por favor ingrese la autoridad.</div>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-lg-3 col-md-6 mb-3 animate-slide-in">
                                    <label for="num-oficio" class="form-label fw-semibold text-dark">NUM OFICIO *</label>
                                    <input type="text" class="form-control input-focus border-primary border-2 is-invalid" id="num-oficio" required placeholder="Ingrese NUM del oficio">
                                    <div class="invalid-feedback">Por favor ingrese el NUM del oficio.</div>
                                </div>
                                <div class="col-lg-3 col-md-6 mb-3 animate-slide-in">
                                    <label for="anexo" class="form-label fw-semibold text-dark">ANEXO</label>
                                    <input type="text" class="form-control input-focus border-secondary border-1" id="anexo" placeholder="Opcional">
                                </div>
                                <div class="col-lg-3 col-md-6 mb-3 animate-slide-in">
                                    <label for="folio" class="form-label fw-semibold text-dark">FOLIO *</label>
                                    <input type="text" class="form-control input-focus border-primary border-2 is-invalid" id="folio" required placeholder="Número de folio">
                                    <div class="invalid-feedback">Por favor ingrese el folio.</div>
                                </div>
                                <div class="col-lg-3 col-md-6 mb-3 animate-slide-in d-flex align-items-end">
                                    <button type="button" class="btn btn-primary w-100 border-0 shadow-sm py-2">
                                        <i class="fas fa-search me-2"></i>BUSCAR
                                    </button>
                                </div>
                            </div>

                            <h2 class="h5 fw-bold text-dark mb-3 pt-2 border-bottom pb-2">Detalles y Designación Pericial</h2>

                            <div class="row mb-3">
                                <div class="col-lg-6 mb-3 animate-slide-in">
                                    <label for="hallazgo" class="form-label fw-semibold text-dark">HALLAZGO RELEVANTE</label>
                                    <textarea class="form-control input-focus border-secondary border-1" id="hallazgo" rows="3" placeholder="Describa el hallazgo relevante..."></textarea>
                                </div>
                                <div class="col-lg-6 mb-3 animate-slide-in">
                                    <label for="control-oficio" class="form-label fw-semibold text-dark">CONTROL DE OFICIO</label>
                                    <input type="text" class="form-control input-focus border-secondary border-1" id="control-oficio" placeholder="Control interno">
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-lg-6 mb-3 animate-slide-in">
                                    <label for="peticion" class="form-label fw-semibold text-dark">PETICIÓN *</label>
                                    <textarea class="form-control input-focus border-primary border-2 is-invalid" id="peticion" rows="3" required placeholder="Describa la petición..."></textarea>
                                    <div class="invalid-feedback">Por favor ingrese la petición.</div>
                                </div>
                                <div class="col-lg-6 mb-3 animate-slide-in">
                                    <label class="form-label fw-semibold text-dark">DATOS DE DESIGNACIÓN DE PERITO</label>
                                    <div class="border border-dark rounded p-3 bg-light">
                                        <div class="row">
                                            <div class="col-md-6 mb-2">
                                                <label for="fecha-recepcion" class="form-label small text-dark">FECHA DE RECEPCIÓN</label>
                                                <input type="text" class="form-control form-control-sm border-secondary border-1" id="fecha-recepcion" placeholder="dd/mm/aaaa" onfocus="(this.type='date')" onblur="if(!this.value) this.type='text'">
                                            </div>

                                            <div class="col-md-6 mb-2">
                                                <label for="materia" class="form-label small text-dark">MATERIA *</label>
                                                <select class="form-select form-control-sm border-primary border-2 is-invalid" id="materia" required>
                                                    <option value="" disabled selected>Seleccionar materia</option>
                                                    <option value="balistica">Balística</option>
                                                    <option value="dactiloscopia">Dactiloscopia</option>
                                                    <option value="grafoscopia">Grafoscopía</option>
                                                    <option value="informatica">Informática Forense</option>
                                                    <option value="medicina">Medicina Legal</option>
                                                    <option value="quimica">Química Forense</option>
                                                    <option value="documentologia">Documentología</option>
                                                    <option value="psicologia">Psicología Forense</option>
                                                    <option value="contabilidad">Contabilidad Forense</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6 mb-0">
                                                <label for="perito" class="form-label small text-dark">PERITO *</label>
                                                <select class="form-select form-control-sm border-primary border-2 is-invalid" id="perito" required>
                                                    <option value="" disabled selected>Seleccionar perito</option>
                                                    <option value="perito1">Dr. Juan Pérez García</option>
                                                    <option value="perito2">Dra. María López Hernández</option>
                                                    <option value="perito3">Lic. Carlos Martínez Ruiz</option>
                                                    <option value="perito4">Mtro. Roberto Sánchez Jiménez</option>
                                                    <option value="perito5">Dra. Ana García Fernández</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-5 justify-content-center">
                                <div class="col-12 col-md-6 d-grid gap-3 d-md-flex justify-content-center">
                                    <button type="submit" class="btn btn-success flex-grow-1 border-0 shadow-sm py-2 px-4">
                                        <i class="fas fa-save me-2"></i>REGISTRAR
                                    </button>
                                    <button type="button" class="btn btn-danger flex-grow-1 border-0 shadow-sm py-2 px-4" onclick="resetOficioForm()">
                                        <i class="fas fa-times me-2"></i>CANCELAR
                                    </button>
                                </div>
                            </div>

                            <h2 class="h5 fw-bold text-dark mb-3 pt-2 border-top border-bottom pb-2">Datos de Entrega de Dictamen</h2>

                            <div class="row mb-4">
                                <div class="col-12 mb-3 animate-slide-in">
                                    <div class="border border-secondary rounded p-3 bg-light">
                                        <div class="row">
                                            <div class="col-lg-3 col-md-6 mb-2">
                                                <label for="fecha-entrega" class="form-label small text-dark">FECHA DE ENTREGA</label>
                                                <input type="text" class="form-control form-control-sm border-secondary border-1" id="fecha-entrega" placeholder="dd/mm/aaaa" onfocus="(this.type='date')" onblur="if(!this.value) this.type='text'">
                                            </div>
                                            <div class="col-lg-3 col-md-6 mb-2">
                                                <label for="documento" class="form-label small text-dark">DOCUMENTO</label>
                                                <input type="text" class="form-control form-control-sm border-secondary border-1" id="documento" placeholder="Número de documento">
                                            </div>
                                            <div class="col-lg-3 col-md-6 mb-2">
                                                <label for="recibe" class="form-label small text-dark">RECIBE</label>
                                                <input type="text" class="form-control form-control-sm border-secondary border-1" id="recibe" placeholder="Persona que recibe">
                                            </div>
                                            <div class="col-lg-3 col-md-6 mb-2">
                                                <label for="observaciones" class="form-label small text-dark">OBSERVACIONES</label>
                                                <input type="text" class="form-control form-control-sm border-secondary border-1" id="observaciones" placeholder="Observaciones adicionales">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Solicitudes Section -->
            <div id="solicitudes-section" class="section d-none">
                <div class="card card-hover border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-opacity-10 bg-primary rounded p-3 me-3">
                                    <i class="fas fa-list-alt text-white bg-primary fs-4"></i>
                                </div>
                                <div>
                                    <h2 class="h3 fw-bold text-primary mb-1">Mis Solicitudes</h2>
                                    <p class="text-muted mb-0">Historial y estado de sus solicitudes de peritaje</p>
                                </div>
                            </div>
                            <div class="d-flex gap-2">
                                <button class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-filter me-2"></i>Filtrar
                                </button>
                                <button class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-download me-2"></i>Exportar
                                </button>
                            </div>
                        </div>

                        <div class="table-responsive rounded border">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0">Expediente</th>
                                        <th class="border-0">Tipo</th>
                                        <th class="border-0">Estado</th>
                                        <th class="border-0">Fecha</th>
                                        <th class="border-0">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="table-row align-middle">
                                        <td class="fw-medium">EXP-2024-001</td>
                                        <td>Balística</td>
                                        <td><span class="estado-badge estado-proceso bg-opacity-10 animate-pulse-subtle">En Proceso</span></td>
                                        <td>15/01/2024</td>
                                        <td>
                                            <button class="btn btn-sm btn-link text-blue p-0 me-3">
                                                <i class="fas fa-eye me-1"></i>Ver
                                            </button>
                                            <button class="btn btn-sm btn-link text-muted p-0">
                                                <i class="fas fa-edit me-1"></i>Editar
                                            </button>
                                        </td>
                                    </tr>
                                    <tr class="table-row align-middle">
                                        <td class="fw-medium">EXP-2024-002</td>
                                        <td>Dactiloscopia</td>
                                        <td><span class="estado-badge estado-finalizado bg-opacity-10">Completado</span></td>
                                        <td>10/01/2024</td>
                                        <td>
                                            <button class="btn btn-sm btn-link text-blue p-0 me-3">
                                                <i class="fas fa-eye me-1"></i>Ver
                                            </button>
                                            <button class="btn btn-sm btn-link text-muted p-0">
                                                <i class="fas fa-download me-1"></i>Descargar
                                            </button>
                                        </td>
                                    </tr>
                                    <tr class="table-row align-middle">
                                        <td class="fw-medium">EXP-2024-003</td>
                                        <td>Informática Forense</td>
                                        <td><span class="estado-badge estado-enviado bg-opacity-10">Enviado</span></td>
                                        <td>05/01/2024</td>
                                        <td>
                                            <button class="btn btn-sm btn-link text-blue p-0 me-3">
                                                <i class="fas fa-eye me-1"></i>Ver
                                            </button>
                                            <button class="btn btn-sm btn-link text-muted p-0">
                                                <i class="fas fa-edit me-1"></i>Editar
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <span class="text-muted small">Mostrando 3 de 12 solicitudes</span>
                            <div class="d-flex gap-2">
                                <button class="btn btn-outline-secondary btn-sm">
                                    <i class="fas fa-chevron-left"></i>
                                </button>
                                <button class="btn btn-primary btn-sm">1</button>
                                <button class="btn btn-outline-secondary btn-sm">2</button>
                                <button class="btn btn-outline-secondary btn-sm">3</button>
                                <button class="btn btn-outline-secondary btn-sm">
                                    <i class="fas fa-chevron-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Configuración Section -->
            <div id="configuracion-section" class="section d-none">
                <div class="card card-hover border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-4">
                            <div class="bg-primary bg-opacity-10 rounded p-3 me-3">
                                <i class="fas fa-cog text-white fs-4"></i>
                            </div>
                            <div>
                                <h2 class="h3 fw-bold text-primary mb-1">Configuración</h2>
                                <p class="text-muted mb-0">Gestione sus preferencias y datos de cuenta</p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-8">
                                <div class="mb-5 animate-scale-in">
                                    <h3 class="h5 fw-semibold mb-3 d-flex align-items-center">
                                        <i class="fas fa-user-circle text-primary me-2"></i>Información Personal
                                    </h3>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">Nombre Completo</label>
                                            <input type="text" class="form-control input-focus" value="Usuario Ejemplo">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">Cargo</label>
                                            <input type="text" class="form-control input-focus" value="Fiscal">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">Correo Electrónico</label>
                                            <input type="email" class="form-control input-focus" value="usuario@fiscalia.guerrero.gob.mx">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">Teléfono</label>
                                            <input type="tel" class="form-control input-focus" value="+52 744 123 4567">
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-5 animate-scale-in">
                                    <h3 class="h5 fw-semibold mb-3 d-flex align-items-center">
                                        <i class="fas fa-bell text-primary me-2"></i>Notificaciones
                                    </h3>
                                    <div class="bg-gray bg-opacity-10 p-3 rounded">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" id="notificacionesEmail" checked>
                                            <label class="form-check-label" for="notificacionesEmail">
                                                Recibir notificaciones por email
                                            </label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" id="notificacionesEstado" checked>
                                            <label class="form-check-label" for="notificacionesEstado">
                                                Notificaciones de estado de peritajes
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="recordatoriosFechas">
                                            <label class="form-check-label" for="recordatoriosFechas">
                                                Recordatorios de fechas límite
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-4 animate-scale-in">
                                    <h3 class="h5 fw-semibold mb-3 d-flex align-items-center">
                                        <i class="fas fa-shield-alt text-primary me-2"></i>Seguridad
                                    </h3>
                                    <div class="row">
                                        <div class="col-12 mb-3">
                                            <label class="form-label fw-semibold">Contraseña Actual</label>
                                            <input type="password" class="form-control input-focus">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">Nueva Contraseña</label>
                                            <input type="password" class="form-control input-focus">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">Confirmar Contraseña</label>
                                            <input type="password" class="form-control input-focus">
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end pt-3 animate-scale-in">
                                    <button type="button" class="btn btn-secondary me-3">Cancelar</button>
                                    <button type="button" class="btn btn-primary-custom">
                                        <i class="fas fa-save me-2"></i>Guardar Cambios
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-dark text-white py-4 px-4 mt-5">
            <div class="text-center">
                <p class="mb-1">&copy; 2024 Fiscalía General del Estado de Guerrero. Todos los derechos reservados.</p>
                <p class="text-white-50 small mb-0">Sistema de Gestión de Peritajes v2.0 | <span id="currentDate"></span></p>
            </div>
        </footer>
    </div>

    <!-- Overlay for mobile -->
    <div id="overlay" class="position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-50 z-30 d-lg-none d-none"></div>

    <!-- Success Notification -->
    <div id="successNotification" class="position-fixed top-3 end-3 bg-success text-white px-4 py-3 rounded shadow z-50">
        <div class="d-flex align-items-center">
            <i class="fas fa-check-circle me-2"></i>
            <span>Solicitud enviada exitosamente</span>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // 1. Set current date in footer (No changes needed, looks good)
        document.getElementById('currentDate').textContent = new Date().toLocaleDateString('es-MX', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });

        // 2. Mobile menu & Overlay handling (No changes needed, works well)
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');

        menuToggle.addEventListener('click', () => {
            // Toggle 'X' animation
            menuToggle.classList.toggle('is-active');

            sidebar.classList.toggle('show');
            overlay.classList.toggle('d-none');
            document.body.classList.toggle('overflow-hidden');
        });

        overlay.addEventListener('click', () => {
            menuToggle.classList.remove('is-active');
            sidebar.classList.remove('show');
            overlay.classList.add('d-none');
            document.body.classList.remove('overflow-hidden');
        });

        // Section navigation - VERSIÓN LIMPIA Y ROBUSTA
        function showSection(sectionName, element) {
            const loadingBar = document.getElementById('loadingBar');

            // Si el elemento de navegación (element) existe, actualiza su estado activo inmediatamente.
            if (element) {
                document.querySelectorAll('.nav-item').forEach(item => {
                    item.classList.remove('active');
                });
                element.classList.add('active');
            }

            loadingBar.classList.remove('d-none');

            // Muestra el contenido inmediatamente
            document.querySelectorAll('.section').forEach(section => {
                section.classList.add('d-none');
            });
            document.getElementById(sectionName + '-section').classList.remove('d-none');

            // Limpia el estado de validación si existe el formulario
            const currentForm = document.getElementById('oficioForm') || document.getElementById('peritajeForm');
            if (currentForm) {
                currentForm.classList.remove('was-validated');
            }

            // El setTimeout solo oculta la barra de carga y cierra el menú móvil
            setTimeout(() => {
                loadingBar.classList.add('d-none');

                if (window.innerWidth < 992) {
                    menuToggle.classList.remove('is-active');
                    sidebar.classList.remove('show');
                    overlay.classList.add('d-none');
                    document.body.classList.remove('overflow-hidden');
                }
            }, 300);
        }

        // 4. Form submission (Uso de getElementById con verificación para robustez)
        const peritajeForm = document.getElementById('peritajeForm') || document.getElementById('oficioForm');

        if (peritajeForm) {
            peritajeForm.addEventListener('submit', function(e) {
                e.preventDefault();

                if (!this.checkValidity()) {
                    e.stopPropagation();
                    this.classList.add('was-validated');
                    return;
                }

                const loadingBar = document.getElementById('loadingBar');
                loadingBar.classList.remove('d-none');

                setTimeout(() => {
                    // Show success notification
                    const successNotification = document.getElementById('successNotification');
                    successNotification.classList.add('show');

                    loadingBar.classList.add('d-none');

                    // Hide success message after 3 seconds
                    setTimeout(() => {
                        successNotification.classList.remove('show');
                    }, 3000);

                    // Reset form
                    this.reset();
                    this.classList.remove('was-validated');
                }, 1000);
            });
        }


        // 5. Reset form function (Alineado con el ID de formulario usado en tu HTML: oficioForm)
        function resetOficioForm() {
            const form = document.getElementById('oficioForm') || document.getElementById('peritajeForm');
            if (form) {
                form.reset();
                form.classList.remove('was-validated');
            }
        }

        // 6. Logout function (No changes needed, looks good)
        function logout() {
            if (confirm('¿Está seguro que desea cerrar sesión?')) {
                const loadingBar = document.getElementById('loadingBar');
                loadingBar.classList.remove('d-none');

                setTimeout(() => {
                    alert('Sesión cerrada exitosamente');
                    // Redirección aquí
                    loadingBar.classList.add('d-none');
                }, 1000);
            }
        }

        // Hacemos las funciones globales para que puedan ser llamadas desde el HTML (onclick)
        window.showSection = showSection;
        window.logout = logout;
        window.resetOficioForm = resetOficioForm; // Renombrado para coincidir con tu HTML

        // 7. Efectos de hover para los campos (No changes needed, looks good)
        document.querySelectorAll('.input-focus').forEach(input => {
            input.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-1px)';
                this.style.boxShadow = '0 2px 4px rgba(0,0,0,0.1)';
            });

            input.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = 'none';
            });
        });

        // 8. Initialize - show peritaje section by default (Usa el mismo patrón)
        document.addEventListener('DOMContentLoaded', function() {
            const activeLink = document.querySelector('.nav-item.active');
            if (activeLink) {
                // Asegurarse de que el target sea 'peritaje' si la clase 'active' está mal colocada inicialmente
                const defaultSection = activeLink.getAttribute('onclick').match(/showSection\(['"](.*?)['"]/)[1];
                showSection(defaultSection, activeLink);
            }
        });
    </script>
</body>

</html>