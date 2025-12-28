<?php
// views/layout/header.php
// Este header ahora incluye la barra de navegación superior
// y el layout principal con los estilos corregidos.

// NOTA DE SEGURIDAD: 
// La variable $nombre_usuario DEBE ser definida por el controlador/router principal 
// ANTES de incluir este archivo para evitar errores "Undefined variable". 
// Ejemplo: $nombre_usuario = SessionManager::getUser()['nombre'] ?? 'Invitado';

// Si este archivo es el que está causando el error "Headers already sent", 
// asegúrate de que NO haya NINGÚN espacio, salto de línea o BOM antes de esta etiqueta <?php
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fiscalía General del Estado - SIGEP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Asegúrate que la ruta a style.css es correcta -->
    <link href="css/style.css" rel="stylesheet"> 
    
    <style>
        /* --- ESTILOS GLOBALES DEL SISTEMA --- */
        :root {
            --fiscalia-blue: #202A44;
            --fiscalia-white: #FFFFFF;
            --fiscalia-gray: #878B8F;
            --fiscalia-dark: #212121;
            --fiscalia-light-blue: #274CBC;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
            overflow-x: hidden; /* Prevenir scroll horizontal */
        }

        /* Utilidades de color */
        .text-primary { color: var(--fiscalia-blue) !important; }
        .bg-primary { background-color: var(--fiscalia-blue) !important; }
        
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--fiscalia-blue) 0%, var(--fiscalia-light-blue) 100%);
            border: none;
            color: white;
            transition: all 0.3s ease;
        }
        .btn-primary-custom:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(39, 76, 188, 0.3);
            color: white;
        }

        /* --- SIDEBAR Y LAYOUT PRINCIPAL --- */
        #sidebar {
            width: 256px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1040; /* Por encima del contenido, bajo modales */
            transition: transform 0.3s ease-in-out;
            background-color: var(--fiscalia-blue) !important;
            color: white;
            overflow-y: auto; /* Scroll si el menú es muy largo */
        }

        .main-content {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s ease-in-out;
        }

        /* En Desktop (pantallas grandes) */
        @media (min-width: 992px) {
            .main-content {
                margin-left: 256px; /* Empujar contenido a la derecha */
            }
            #sidebar {
                transform: translateX(0); /* Sidebar visible */
            }
            #menuToggle {
                display: none; /* Ocultar botón hamburguesa */
            }
        }

        /* En Móvil (pantallas pequeñas) */
        @media (max-width: 991.98px) {
            .main-content {
                margin-left: 0; /* Contenido ocupa todo el ancho */
            }
            #sidebar {
                transform: translateX(-100%); /* Sidebar oculto a la izquierda */
            }
            #sidebar.show {
                transform: translateX(0); /* Sidebar visible al activar */
            }
        }

        /* Overlay para móvil */
        #overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1030; /* Debajo del sidebar, encima del contenido */
            display: none; /* Oculto por defecto */
        }
        #overlay.show {
            display: block;
        }

        /* Animación de pulso para "Sistema en Línea" */
        @keyframes pulseSubtle {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.85; }
        }
        .animate-pulse-subtle {
            animation: pulseSubtle 2s infinite;
        }
        
        /* Barra de carga superior */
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
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
    </style>
</head>

<body>
    <div id="loadingBar" class="loading-bar d-none"></div>

    <?php 
    // Incluimos el Sidebar de navegación aquí
    include 'sidebar.php'; 
    ?>
    
    <div id="overlay"></div>

    <div class="main-content">
    
        <header class="bg-white shadow-sm border-bottom px-4 py-3 sticky-top">
            <div class="d-flex justify-content-between align-items-center">
                
                <div class="d-flex align-items-center">
                    <button id="menuToggle" class="btn btn-light me-3 d-lg-none text-primary border">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1 class="h4 fw-bold text-primary mb-0">SIGEP</h1>
                </div>
                
                <div class="d-flex align-items-center">
                    <div class="d-none d-md-flex align-items-center bg-primary text-white px-3 py-1 rounded-pill me-3 animate-pulse-subtle">
                        <i class="fas fa-wifi me-2"></i>
                        <span class="small fw-medium">En Línea</span>
                    </div>
                    <div class="text-end">
                        <span class="text-muted small d-block">Bienvenido,</span>
                        <!-- CORRECCIÓN: Manejo de variable indefinida con operador ?? -->
                        <span class="fw-bold text-dark small d-block"><?= htmlspecialchars($nombre_usuario ?? 'Usuario') ?></span>
                    </div>
                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center ms-3 text-white" style="width: 40px; height: 40px;">
                        <i class="fas fa-user"></i>
                    </div>
                </div>
            </div>
        </header>

        <main class="p-4 flex-grow-1">
        <!-- El contenido de la vista (dictamenes/index.php) se incluye aquí -->