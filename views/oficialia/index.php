<!--views/oficialia/index.php-->

<style>
    .estado-badge {
        padding: 0.25rem 0.5rem;
        border-radius: 0.375rem;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .estado-pendiente {
        background-color: rgba(255, 193, 7, 0.1) !important;
        color: #856404 !important;
        border: 1px solid rgba(255, 193, 7, 0.3) !important;
    }

    .estado-proceso {
        background-color: rgba(0, 123, 255, 0.1) !important;
        color: #004085 !important;
        border: 1px solid rgba(0, 123, 255, 0.3) !important;
    }

    .estado-finalizado {
        background-color: rgba(40, 167, 69, 0.1) !important;
        color: #155724 !important;
        border: 1px solid rgba(40, 167, 69, 0.3) !important;
    }

    .estado-cancelado {
        background-color: rgba(220, 53, 69, 0.1) !important;
        color: #721c24 !important;
        border: 1px solid rgba(220, 53, 69, 0.3) !important;
    }

    .animate-pulse-subtle {
        animation: pulse-subtle 2s infinite;
    }

    /* ===== ESTILOS EXCLUSIVOS PARA OFICIALÍA ===== */

    /* Variables de colores para Oficialía */
    :root {
        --oficialia-blue-primary: #202A44;
        --oficialia-blue-secondary: #274CBC;
        --oficialia-blue-light: #1E6FD9;
        --oficialia-blue-very-light: #E8F2FF;
        --oficialia-blue-light-secondary: #4A7BDE;
        --oficialia-white: #FFFFFF;
        --oficialia-gray: #878B8F;
        --oficialia-gray-light: #F8F9FA;
        --oficialia-dark: #212121;
        --oficialia-success: #28A745;
        --oficialia-warning: #FFC107;
        --oficialia-danger: #DC3545;
        --oficialia-info: #17A2B8;
    }

    /* ===== ESTRUCTURA PRINCIPAL ===== */
    #peritaje-section {
        background: linear-gradient(135deg, var(--oficialia-blue-very-light) 0%, var(--oficialia-white) 100%);
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 4px 20px rgba(32, 42, 68, 0.1);
        margin-bottom: 2rem;
    }

    #registro-form-container {
        background-color: var(--oficialia-white);
        border-radius: 10px;
        padding: 2rem;
        box-shadow: 0 2px 15px rgba(32, 42, 68, 0.08);
    }

    /* ===== ENCABEZADOS DE SECCIÓN ===== */
    #peritaje-section h2,
    #asignacion-peritos-container h2 {
        color: var(--oficialia-blue-primary);
        font-weight: 700;
        font-size: 1.4rem;
        padding-bottom: 0.75rem;
        border-bottom: 3px solid var(--oficialia-blue-secondary);
        position: relative;
        margin-bottom: 1.5rem;
    }

    #peritaje-section h2::after,
    #asignacion-peritos-container h2::after {
        content: '';
        position: absolute;
        bottom: -3px;
        left: 0;
        width: 80px;
        height: 3px;
        background: linear-gradient(90deg, var(--oficialia-blue-secondary), var(--oficialia-blue-light));
    }

    /* ===== ETIQUETAS DE FORMULARIO ===== */
    #peritaje-section .form-label,
    #asignacion-peritos-container .form-label {
        font-weight: 700 !important;
        color: var(--oficialia-blue-primary);
        margin-bottom: 0.5rem;
        font-size: 0.95rem;
    }

    /* ===== CAMPOS DE FORMULARIO ===== */
    #peritaje-section .form-control,
    #peritaje-section .form-select,
    #asignacion-peritos-container .form-control,
    #asignacion-peritos-container .form-select {
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        padding: 0.75rem 1rem;
        font-weight: 500;
        transition: all 0.3s ease;
        background-color: var(--oficialia-white);
    }

    #peritaje-section .form-control:focus,
    #peritaje-section .form-select:focus,
    #asignacion-peritos-container .form-control:focus,
    #asignacion-peritos-container .form-select:focus {
        border-color: var(--oficialia-blue-secondary);
        box-shadow: 0 0 0 0.25rem rgba(39, 76, 188, 0.25);
        background-color: var(--oficialia-blue-very-light);
    }

    /* Campos obligatorios con indicador visual */
    #peritaje-section .form-control:required,
    #peritaje-section .form-select:required {
        background-image: linear-gradient(45deg, transparent 50%, var(--oficialia-blue-light) 50%);
        background-position: right 15px center;
        background-repeat: no-repeat;
        background-size: 8px 8px;
    }

    /* ===== BOTONES PRINCIPALES CON DEGRADADO AZUL ===== */
    #peritaje-section .btn-primary,
    #asignacion-peritos-container .btn-primary,
    #peritaje-section .btn-info,
    #asignacion-peritos-container .btn-info {
        background: linear-gradient(135deg, var(--oficialia-blue-primary) 0%, var(--oficialia-blue-secondary) 100%);
        border: none;
        border-radius: 8px;
        color: white;
        font-weight: 700;
        padding: 0.75rem 1.5rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(32, 42, 68, 0.2);
    }

    #peritaje-section .btn-primary:hover,
    #asignacion-peritos-container .btn-primary:hover,
    #peritaje-section .btn-info:hover,
    #asignacion-peritos-container .btn-info:hover {
        background: linear-gradient(135deg, var(--oficialia-blue-secondary) 0%, var(--oficialia-blue-light) 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(32, 42, 68, 0.3);
    }

    /* ===== BOTONES SECUNDARIOS EN AZUL FISCALÍA ===== */
    #peritaje-section .btn-secondary,
    #asignacion-peritos-container .btn-secondary {
        background: linear-gradient(135deg, var(--oficialia-blue-light) 0%, var(--oficialia-blue-light-secondary) 100%);
        border: none;
        border-radius: 8px;
        color: white;
        font-weight: 700;
        padding: 0.75rem 1.5rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(30, 111, 217, 0.2);
    }

    #peritaje-section .btn-secondary:hover,
    #asignacion-peritos-container .btn-secondary:hover {
        background: linear-gradient(135deg, var(--oficialia-blue-light-secondary) 0%, var(--oficialia-blue-light) 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(30, 111, 217, 0.3);
        color: white;
    }

    /* Botón de búsqueda específico */
    #btn-buscar-carpeta {
        background: linear-gradient(135deg, var(--oficialia-blue-light) 0%, var(--oficialia-blue-secondary) 100%);
        border: none;
        border-radius: 8px;
        color: white;
        font-weight: 700;
        padding: 0.75rem 1.5rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(30, 111, 217, 0.2);
    }

    #btn-buscar-carpeta:hover {
        background: linear-gradient(135deg, var(--oficialia-blue-secondary) 0%, var(--oficialia-blue-light) 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(30, 111, 217, 0.3);
        color: white;
    }

    #btn-buscar-carpeta:disabled {
        background: linear-gradient(135deg, var(--oficialia-gray) 0%, #a0a4a8 100%);
        transform: none;
        box-shadow: none;
        opacity: 0.6;
        cursor: not-allowed;
    }

    /* ===== BOTONES DE ACCIÓN ESPECÍFICOS ===== */
    #btn-add-materia {
        background: linear-gradient(135deg, var(--oficialia-info) 0%, #2aa0b8 100%);
        border: none;
        border-radius: 8px;
        color: white;
        font-weight: 700;
        padding: 0.75rem 1.5rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(23, 162, 184, 0.2);
    }

    #btn-add-materia:hover {
        background: linear-gradient(135deg, #2aa0b8 0%, var(--oficialia-info) 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(23, 162, 184, 0.3);
        color: white;
    }

    /* Botones de éxito */
    #peritaje-section .btn-success {
        background: linear-gradient(135deg, var(--oficialia-success) 0%, #34ce57 100%);
        border: none;
        border-radius: 8px;
        color: white;
        font-weight: 700;
        padding: 0.75rem 1.5rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
    }

    #peritaje-section .btn-success:hover {
        background: linear-gradient(135deg, #34ce57 0%, var(--oficialia-success) 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(40, 167, 69, 0.4);
    }

    /* Botones de peligro */
    #peritaje-section .btn-danger {
        background: linear-gradient(135deg, var(--oficialia-danger) 0%, #e4606d 100%);
        border: none;
        border-radius: 8px;
        color: white;
        font-weight: 700;
        padding: 0.75rem 1.5rem;
        transition: all 0.3s ease;
    }

    #peritaje-section .btn-danger:hover {
        background: linear-gradient(135deg, #e4606d 0%, var(--oficialia-danger) 100%);
        transform: translateY(-2px);
    }

    /* Botón de guardar solicitud */
    #btn-guardar-solicitud {
        background: linear-gradient(135deg, var(--oficialia-warning) 0%, #ffce3a 100%);
        border: none;
        border-radius: 8px;
        color: var(--oficialia-dark);
        font-weight: 700;
        padding: 0.75rem 1.5rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(255, 193, 7, 0.3);
    }

    #btn-guardar-solicitud:hover {
        background: linear-gradient(135deg, #ffce3a 0%, var(--oficialia-warning) 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(255, 193, 7, 0.4);
        color: var(--oficialia-dark);
    }

    /* ===== TARJETAS Y CONTENEDORES ===== */
    #asignacion-peritos-container {
        background: linear-gradient(135deg, var(--oficialia-blue-very-light) 0%, var(--oficialia-white) 100%);
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 4px 20px rgba(32, 42, 68, 0.1);
        border-left: 5px solid var(--oficialia-blue-secondary);
    }

    .card-hover {
        transition: all 0.3s ease;
    }

    .card-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(32, 42, 68, 0.15);
    }

    /* ===== BADGES Y ESTADOS ===== */
    .estado-badge {
        padding: 0.35rem 0.75rem;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 700;
        display: inline-block;
    }

    .estado-pendiente {
        background: linear-gradient(135deg, var(--oficialia-warning) 0%, #ffce3a 100%);
        color: var(--oficialia-dark);
    }

    .estado-proceso {
        background: linear-gradient(135deg, var(--oficialia-blue-light) 0%, #4a8fea 100%);
        color: white;
    }

    .estado-finalizado {
        background: linear-gradient(135deg, var(--oficialia-success) 0%, #34ce57 100%);
        color: white;
    }

    .estado-cancelado {
        background: linear-gradient(135deg, var(--oficialia-danger) 0%, #e4606d 100%);
        color: white;
    }

    /* ===== TABLAS ===== */
    #solicitudes-section .table {
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(32, 42, 68, 0.1);
    }

    #solicitudes-section .table thead {
        background: linear-gradient(135deg, var(--oficialia-blue-primary) 0%, var(--oficialia-blue-secondary) 100%);
        color: white;
    }

    #solicitudes-section .table th {
        font-weight: 700;
        padding: 1rem;
        border: none;
    }

    #solicitudes-section .table td {
        padding: 1rem;
        vertical-align: middle;
        border-bottom: 1px solid #e9ecef;
    }

    #solicitudes-section .table tbody tr:hover {
        background-color: var(--oficialia-blue-very-light);
    }

    /* ===== ANIMACIONES Y EFECTOS ===== */
    .animate-fade-in {
        animation: fadeIn 0.5s ease-in-out;
    }

    .animate-slide-in {
        animation: slideIn 0.5s ease-in-out;
    }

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
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {

        #peritaje-section,
        #asignacion-peritos-container {
            padding: 1rem;
        }

        #registro-form-container {
            padding: 1.5rem;
        }

        #peritaje-section h2,
        #asignacion-peritos-container h2 {
            font-size: 1.2rem;
        }
    }

    /* ===== ELEMENTOS ESPECIALES ===== */
    #info-carpeta-existente .alert {
        border-radius: 8px;
        border-left: 4px solid var(--oficialia-info);
        background-color: var(--oficialia-blue-very-light);
    }

    #materias-wrapper .border {
        border-radius: 8px;
        border-left: 4px solid var(--oficialia-blue-secondary) !important;
        background: linear-gradient(135deg, var(--oficialia-white) 0%, var(--oficialia-blue-very-light) 100%);
    }

    /* Campo de folio con estilo especial */
    #folio {
        background: linear-gradient(135deg, var(--oficialia-blue-very-light) 0%, var(--oficialia-white) 100%);
        font-weight: 700;
        color: var(--oficialia-blue-primary);
    }

    /* Modal personalizado */
    #msgModal .modal-content {
        border-radius: 12px;
        border: none;
        box-shadow: 0 10px 30px rgba(32, 42, 68, 0.2);
    }

    #msgModal .modal-header {
        background: linear-gradient(135deg, var(--oficialia-blue-primary) 0%, var(--oficialia-blue-secondary) 100%);
        color: white;
        border-radius: 12px 12px 0 0;
    }

    #msgModal .modal-title {
        font-weight: 700;
    }

    /* Estados deshabilitados */
    .btn:disabled {
        background: linear-gradient(135deg, var(--oficialia-gray) 0%, #a0a4a8 100%) !important;
        transform: none !important;
        box-shadow: none !important;
        opacity: 0.6;
        cursor: not-allowed;
    }

    @keyframes pulse-subtle {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: 0.7;
        }
    }

    /* ===== ESTILOS PARA LA SECCIÓN DE CURSOS ===== */
    #cursos-section {
        background: linear-gradient(135deg, var(--oficialia-blue-very-light) 0%, var(--oficialia-white) 100%);
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 4px 20px rgba(32, 42, 68, 0.1);
        margin-bottom: 2rem;
    }

    #cursos-section .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(32, 42, 68, 0.08);
    }

    #cursos-section .card-body {
        padding: 2rem;
    }

    /* Encabezado de la sección */
    #cursos-section h2 {
        color: var(--oficialia-blue-primary);
        font-weight: 700;
        font-size: 1.4rem;
        padding-bottom: 0.75rem;
        border-bottom: 3px solid var(--oficialia-blue-secondary);
        position: relative;
        margin-bottom: 1.5rem;
    }

    #cursos-section h2::after {
        content: '';
        position: absolute;
        bottom: -3px;
        left: 0;
        width: 80px;
        height: 3px;
        background: linear-gradient(90deg, var(--oficialia-blue-secondary), var(--oficialia-blue-light));
    }

    /* Icono del encabezado */
    #cursos-section .bg-primary {
        background: linear-gradient(135deg, var(--oficialia-blue-primary) 0%, var(--oficialia-blue-secondary) 100%) !important;
    }

    #cursos-section .text-primary {
        color: var(--oficialia-blue-primary) !important;
    }

    /* Botón Crear Curso */
    #cursos-section .btn-success {
        background: linear-gradient(135deg, var(--oficialia-success) 0%, #34ce57 100%);
        border: none;
        border-radius: 8px;
        color: white;
        font-weight: 700;
        padding: 0.75rem 1.5rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
    }

    #cursos-section .btn-success:hover {
        background: linear-gradient(135deg, #34ce57 0%, var(--oficialia-success) 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(40, 167, 69, 0.4);
    }

    /* Botón Actualizar */
    #btn-refresh-cursos {
        background: linear-gradient(135deg, var(--oficialia-blue-light) 0%, var(--oficialia-blue-light-secondary) 100%);
        border: 2px solid var(--oficialia-blue-light);
        border-radius: 8px;
        color: white !important;
        font-weight: 700;
        padding: 0.75rem 1.5rem;
        transition: all 0.3s ease;
    }

    #btn-refresh-cursos:hover {
        background: linear-gradient(135deg, var(--oficialia-blue-light-secondary) 0%, var(--oficialia-blue-light) 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(30, 111, 217, 0.3);
        color: white;
    }

    /* Campo de búsqueda */
    #cursos-section .input-group {
        border-radius: 8px;
        overflow: hidden;
    }

    #cursos-section .input-group-text {
        background: linear-gradient(135deg, var(--oficialia-blue-primary) 0%, var(--oficialia-blue-secondary) 100%);
        border: none;
        color: white;
        font-weight: 600;
    }

    #search-cursos {
        border: 2px solid #e0e0e0;
        border-left: none;
        border-radius: 0 8px 8px 0;
        padding: 0.75rem 1rem;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    #search-cursos:focus {
        border-color: var(--oficialia-blue-secondary);
        box-shadow: 0 0 0 0.25rem rgba(39, 76, 188, 0.25);
        background-color: var(--oficialia-blue-very-light);
    }

    /* Tabla de cursos */
    #cursos-section .table {
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(32, 42, 68, 0.1);
        border: 2px solid #e0e0e0;
    }

    #cursos-section .table thead {
        background: linear-gradient(135deg, var(--oficialia-blue-primary) 0%, var(--oficialia-blue-secondary) 100%);
        color: white;
    }

    #cursos-section .table th {
        font-weight: 700;
        padding: 1rem;
        border: none;
        text-align: left;
    }

    #cursos-section .table td {
        padding: 1rem;
        vertical-align: middle;
        border-bottom: 1px solid #e9ecef;
        font-weight: 500;
    }

    #cursos-section .table tbody tr:hover {
        background-color: var(--oficialia-blue-very-light);
        transition: all 0.3s ease;
    }

    /* Badges en la tabla */
    #cursos-section .badge {
        font-weight: 600;
        padding: 0.35rem 0.75rem;
        border-radius: 6px;
    }

    #cursos-section .bg-light {
        background: linear-gradient(135deg, var(--oficialia-blue-very-light) 0%, #e8f2ff 100%) !important;
        color: var(--oficialia-blue-primary) !important;
        border: 1px solid var(--oficialia-blue-light) !important;
    }

    #cursos-section .bg-info {
        background: linear-gradient(135deg, var(--oficialia-info) 0%, #2aa0b8 100%) !important;
        color: white !important;
        border: none !important;
    }

    /* Botones de acción en tabla */
    #cursos-section .btn-outline-primary {
        border: 2px solid var(--oficialia-blue-secondary);
        color: var(--oficialia-blue-secondary);
        font-weight: 600;
        border-radius: 6px;
        transition: all 0.3s ease;
    }

    #cursos-section .btn-outline-primary:hover {
        background: linear-gradient(135deg, var(--oficialia-blue-secondary) 0%, var(--oficialia-blue-light) 100%);
        border-color: var(--oficialia-blue-secondary);
        color: white;
        transform: translateY(-1px);
    }

    #cursos-section .btn-outline-danger {
        border: 2px solid var(--oficialia-danger);
        color: var(--oficialia-danger);
        font-weight: 600;
        border-radius: 6px;
        transition: all 0.3s ease;
    }

    #cursos-section .btn-outline-danger:hover {
        background: linear-gradient(135deg, var(--oficialia-danger) 0%, #e4606d 100%);
        border-color: var(--oficialia-danger);
        color: white;
        transform: translateY(-1px);
    }

    /* Paginación */
    #cursos-section .pagination {
        margin-bottom: 0;
    }

    #cursos-section .page-link {
        border: 2px solid #e0e0e0;
        color: var(--oficialia-blue-primary);
        font-weight: 600;
        padding: 0.5rem 0.75rem;
        transition: all 0.3s ease;
    }

    #cursos-section .page-link:hover {
        background: linear-gradient(135deg, var(--oficialia-blue-light) 0%, var(--oficialia-blue-light-secondary) 100%);
        border-color: var(--oficialia-blue-light);
        color: white;
    }

    #cursos-section .page-item.active .page-link {
        background: linear-gradient(135deg, var(--oficialia-blue-primary) 0%, var(--oficialia-blue-secondary) 100%);
        border-color: var(--oficialia-blue-primary);
        color: white;
    }

    /* ===== ESTILOS PARA EL MODAL DE CURSOS ===== */
    #modalGestionCurso .modal-content {
        border-radius: 12px;
        border: none;
        box-shadow: 0 10px 30px rgba(32, 42, 68, 0.2);
    }

    #modalGestionCurso .modal-header {
        background: linear-gradient(135deg, var(--oficialia-blue-primary) 0%, var(--oficialia-blue-secondary) 100%);
        color: white;
        border-radius: 12px 12px 0 0;
        padding: 1.5rem;
    }

    #modalGestionCurso .nav-tabs {
        border-bottom: none;
    }

    #modalGestionCurso .nav-link {
        color: rgba(255, 255, 255, 0.8);
        font-weight: 600;
        border: none;
        padding: 0.75rem 1.5rem;
        margin-right: 0.5rem;
        border-radius: 8px 8px 0 0;
        transition: all 0.3s ease;
    }

    #modalGestionCurso .nav-link.active {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        border: none;
    }

    #modalGestionCurso .nav-link:not(.active):hover {
        color: white;
        background: rgba(255, 255, 255, 0.1);
    }

    #modalGestionCurso .nav-link.disabled {
        color: rgba(255, 255, 255, 0.4) !important;
        cursor: not-allowed;
    }

    /* Contenido del modal */
    #modalGestionCurso .modal-body {
        padding: 0;
    }

    #modalGestionCurso .card {
        border: none;
        border-radius: 0 0 12px 12px;
    }

    #modalGestionCurso .card-body {
        padding: 2rem;
    }

    /* Formularios en el modal */
    #modalGestionCurso .form-label {
        font-weight: 700 !important;
        color: var(--oficialia-blue-primary);
        margin-bottom: 0.5rem;
        font-size: 0.95rem;
    }

    #modalGestionCurso .form-control,
    #modalGestionCurso .form-select {
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        padding: 0.75rem 1rem;
        font-weight: 500;
        transition: all 0.3s ease;
        background-color: var(--oficialia-white);
    }

    #modalGestionCurso .form-control:focus,
    #modalGestionCurso .form-select:focus {
        border-color: var(--oficialia-blue-secondary);
        box-shadow: 0 0 0 0.25rem rgba(39, 76, 188, 0.25);
        background-color: var(--oficialia-blue-very-light);
    }

    /* Botones del modal */
    #modalGestionCurso .btn-primary {
        background: linear-gradient(135deg, var(--oficialia-blue-primary) 0%, var(--oficialia-blue-secondary) 100%);
        border: none;
        border-radius: 8px;
        color: white;
        font-weight: 700;
        padding: 0.75rem 1.5rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(32, 42, 68, 0.2);
    }

    #modalGestionCurso .btn-primary:hover {
        background: linear-gradient(135deg, var(--oficialia-blue-secondary) 0%, var(--oficialia-blue-light) 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(32, 42, 68, 0.3);
    }

    #modalGestionCurso .btn-outline-secondary {
        border: 2px solid var(--oficialia-gray);
        color: var(--oficialia-gray);
        font-weight: 600;
        border-radius: 8px;
        padding: 0.75rem 1.5rem;
        transition: all 0.3s ease;
    }

    #modalGestionCurso .btn-outline-secondary:hover {
        background: var(--oficialia-gray);
        color: white;
        transform: translateY(-1px);
    }

    /* Tarjetas de participantes */
    #modalGestionCurso .card-header {
        background: linear-gradient(135deg, var(--oficialia-white) 0%, var(--oficialia-blue-very-light) 100%);
        border-bottom: 2px solid var(--oficialia-blue-light);
        font-weight: 700;
        color: var(--oficialia-blue-primary);
    }

    #modalGestionCurso .bg-success {
        background: linear-gradient(135deg, var(--oficialia-success) 0%, #34ce57 100%) !important;
    }

    /* Listas de participantes */
    #lista-disponibles .list-group-item,
    #lista-asignados-curso .list-group-item {
        border: 1px solid #e0e0e0;
        border-radius: 6px;
        margin-bottom: 0.5rem;
        transition: all 0.3s ease;
        font-weight: 500;
    }

    #lista-disponibles .list-group-item:hover {
        background: var(--oficialia-blue-very-light);
        border-color: var(--oficialia-blue-light);
        transform: translateX(5px);
    }

    #lista-asignados-curso .list-group-item {
        background: linear-gradient(135deg, var(--oficialia-blue-very-light) 0%, #e8f2ff 100%);
        border-left: 4px solid var(--oficialia-success);
    }

    /* Botones en listas */
    #lista-disponibles .fa-plus-circle {
        color: var(--oficialia-success);
        transition: all 0.3s ease;
    }

    #lista-disponibles .list-group-item:hover .fa-plus-circle {
        transform: scale(1.2);
    }

    #lista-asignados-curso .btn-outline-danger {
        border: 1px solid var(--oficialia-danger);
        color: var(--oficialia-danger);
        border-radius: 4px;
        padding: 0.25rem 0.5rem;
        transition: all 0.3s ease;
    }

    #lista-asignados-curso .btn-outline-danger:hover {
        background: var(--oficialia-danger);
        color: white;
    }

    /* Contador de inscritos */
    #contador-inscritos {
        font-weight: 700;
        font-size: 0.9rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
        #cursos-section {
            padding: 1rem;
        }

        #cursos-section .card-body {
            padding: 1.5rem;
        }

        #cursos-section h2 {
            font-size: 1.2rem;
        }

        #modalGestionCurso .modal-dialog {
            margin: 0.5rem;
        }

        #modalGestionCurso .card-body {
            padding: 1.5rem;
        }
    }

    /* ===== ESTILOS ESPECÍFICOS PARA TABLA Y BÚSQUEDA DE CURSOS ===== */
    #cursos-section .input-group {
        border-radius: 8px;
        overflow: hidden;
        border: 2px solid var(--oficialia-blue-secondary);
    }

    #cursos-section .input-group-text {
        background: linear-gradient(135deg, var(--oficialia-blue-primary) 0%, var(--oficialia-blue-secondary) 100%);
        border: none;
        color: white;
        font-weight: 700;
        font-size: 1rem;
    }

    #search-cursos {
        border: 2px solid var(--oficialia-blue-secondary);
        border-left: none;
        border-radius: 0 8px 8px 0;
        padding: 0.75rem 1rem;
        font-weight: 700;
        font-size: 1rem;
        transition: all 0.3s ease;
        background-color: var(--oficialia-white);
    }

    #search-cursos:focus {
        border-color: var(--oficialia-blue-light);
        box-shadow: 0 0 0 0.25rem rgba(39, 76, 188, 0.25);
        background-color: var(--oficialia-blue-very-light);
        outline: none;
    }

    #cursos-section .table {
        border: 3px solid var(--oficialia-blue-primary);
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(32, 42, 68, 0.15);
    }

    #cursos-section .table thead {
        background: linear-gradient(135deg, var(--oficialia-blue-primary) 0%, var(--oficialia-blue-secondary) 100%);
        color: white;
    }

    #cursos-section .table th {
        font-weight: 800;
        padding: 1rem;
        border: 2px solid var(--oficialia-blue-light);
        text-align: left;
        font-size: 1rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    #cursos-section .table td {
        padding: 1rem;
        vertical-align: middle;
        border: 2px solid #e9ecef;
        font-weight: 600;
        font-size: 0.95rem;
    }

    #cursos-section .table tbody tr {
        border-bottom: 2px solid #e9ecef;
    }

    #cursos-section .table tbody tr:hover {
        background-color: var(--oficialia-blue-very-light);
        transition: all 0.3s ease;
        border-color: var(--oficialia-blue-light);
    }

    /* Bordes más definidos para la tabla */
    #cursos-section .table tbody tr:last-child {
        border-bottom: none;
    }

    #cursos-section .table tbody tr td:first-child {
        border-left: 2px solid #e9ecef;
    }

    #cursos-section .table tbody tr td:last-child {
        border-right: 2px solid #e9ecef;
    }

    /* ===== ESTILOS PARA LA SECCIÓN DE CONFIGURACIÓN ===== */
    #configuracion-section {
        background: linear-gradient(135deg, var(--oficialia-blue-very-light) 0%, var(--oficialia-white) 100%);
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 4px 20px rgba(32, 42, 68, 0.1);
        margin-bottom: 2rem;
    }

    #configuracion-section .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(32, 42, 68, 0.08);
    }

    .card-header-fiscalia {
        background: linear-gradient(135deg, var(--oficialia-blue-primary) 0%, var(--oficialia-blue-secondary) 100%);
        border-bottom: 4px solid var(--oficialia-blue-primary);
    }

    /* Icono de perfil */
    .profile-avatar {
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, var(--oficialia-blue-very-light) 0%, #dee2e6 100%);
        color: var(--oficialia-blue-primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3.5rem;
        margin: 0 auto;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        border: 4px solid white;
    }

    /* Campos de formulario */
    #configuracion-section .form-control {
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        padding: 0.75rem 1rem;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    #configuracion-section .form-control:focus {
        border-color: var(--oficialia-blue-secondary);
        box-shadow: 0 0 0 0.25rem rgba(39, 76, 188, 0.25);
        background-color: var(--oficialia-blue-very-light);
    }

    #configuracion-section .input-group-text {
        background: linear-gradient(135deg, var(--oficialia-blue-primary) 0%, var(--oficialia-blue-secondary) 100%);
        border: 2px solid #e0e0e0;
        border-right: none;
        color: white;
        font-weight: 600;
    }

    /* Botón para mostrar/ocultar contraseña */
    .toggle-password {
        border: 2px solid #e0e0e0;
        border-left: none;
        border-radius: 0 8px 8px 0;
        transition: all 0.3s ease;
    }

    .toggle-password:hover {
        background-color: var(--oficialia-blue-very-light);
        border-color: var(--oficialia-blue-light);
    }

    /* Alertas personalizadas */
    .alert-success-custom {
        background: linear-gradient(135deg, rgba(40, 167, 69, 0.1) 0%, rgba(40, 167, 69, 0.05) 100%);
        border: 1px solid rgba(40, 167, 69, 0.3);
        color: #155724;
    }

    .alert-danger-custom {
        background: linear-gradient(135deg, rgba(220, 53, 69, 0.1) 0%, rgba(220, 53, 69, 0.05) 100%);
        border: 1px solid rgba(220, 53, 69, 0.3);
        color: #721c24;
    }

    /* Botones */
    #configuracion-section .btn-primary {
        background: linear-gradient(135deg, var(--oficialia-blue-primary) 0%, var(--oficialia-blue-secondary) 100%);
        border: none;
        border-radius: 8px;
        color: white;
        font-weight: 700;
        padding: 0.75rem 1.5rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(32, 42, 68, 0.2);
    }

    #configuracion-section .btn-primary:hover {
        background: linear-gradient(135deg, var(--oficialia-blue-secondary) 0%, var(--oficialia-blue-light) 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(32, 42, 68, 0.3);
    }

    #configuracion-section .btn-outline-secondary {
        border: 2px solid var(--oficialia-gray);
        color: var(--oficialia-gray);
        font-weight: 600;
        border-radius: 8px;
        padding: 0.75rem 1.5rem;
        transition: all 0.3s ease;
    }

    #configuracion-section .btn-outline-secondary:hover {
        background: var(--oficialia-gray);
        color: white;
        transform: translateY(-1px);
    }

    /* Responsive */
    @media (max-width: 768px) {
        #configuracion-section {
            padding: 1rem;
        }

        .profile-avatar {
            width: 80px;
            height: 80px;
            font-size: 2.5rem;
        }
    }

    /* ===== ESTILOS PARA LA SECCIÓN DE NOTIFICACIONES ===== */
    #notificaciones-section {
        background: linear-gradient(135deg, var(--oficialia-blue-very-light) 0%, var(--oficialia-white) 100%);
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 4px 20px rgba(32, 42, 68, 0.1);
        margin-bottom: 2rem;
    }

    #notificaciones-section .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(32, 42, 68, 0.08);
    }

    #notificaciones-section .card-body {
        padding: 2rem;
    }

    #notificaciones-section h2 {
        color: var(--oficialia-blue-primary);
        font-weight: 700;
        font-size: 1.4rem;
        padding-bottom: 0.75rem;
        border-bottom: 3px solid var(--oficialia-blue-secondary);
        position: relative;
        margin-bottom: 1.5rem;
    }

    #notificaciones-section h2::after {
        content: '';
        position: absolute;
        bottom: -3px;
        left: 0;
        width: 80px;
        height: 3px;
        background: linear-gradient(90deg, var(--oficialia-blue-secondary), var(--oficialia-blue-light));
    }

    /* Contadores */
    #notificaciones-section .card.bg-primary {
        background: linear-gradient(135deg, var(--oficialia-blue-primary) 0%, var(--oficialia-blue-secondary) 100%) !important;
    }

    #notificaciones-section .card.bg-success {
        background: linear-gradient(135deg, var(--oficialia-success) 0%, #34ce57 100%) !important;
    }

    #notificaciones-section .card.bg-info {
        background: linear-gradient(135deg, var(--oficialia-info) 0%, #2aa0b8 100%) !important;
    }
</style>
<style>
    /* BRILLO ROJO Y AZUL AL PASAR EL MOUSE */
    .btn:hover>div {
        left: 100% !important;
    }

    .btn {
        transform: translateY(0);
        transition: all 0.3s ease !important;
    }

    .btn:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4) !important;
    }

    /* EFECTO EXTRA PARA EL ROJO (más fuego) */
    .btn[style*="background: linear-gradient(135deg, #c82333"] {
        box-shadow: 0 10px 25px rgba(220, 53, 69, 0.4);
    }

    .btn[style*="background: linear-gradient(135deg, #c82333"]:hover {
        box-shadow: 0 25px 50px rgba(220, 53, 69, 0.6) !important;
    }
</style>

<!-- MODAL DE MENSAJES (Sustituye a Swal.fire para errores de validación local) -->

<div class="modal fade" id="msgModal" tabindex="-1" aria-labelledby="msgModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="msgModalLabel">Atención</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="msgModalBody"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalNuevaAutoridad" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="fas fa-user-plus me-2"></i>Nueva Autoridad Externa</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formNuevaAutoridad">
                    <input type="hidden" name="action" value="register_nueva_autoridad">
                    <input type="hidden" name="id_region" id="modal_id_region">

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nombre(s) *</label>
                        <input type="text" class="form-control" name="nombre_auth" required placeholder="Ej: Juan Carlos">
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label fw-bold">Apellido Paterno *</label>
                            <input type="text" class="form-control" name="paterno_auth" required placeholder="Ej: Pérez">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label fw-bold">Apellido Materno</label>
                            <input type="text" class="form-control" name="materno_auth" placeholder="Ej: López">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Cargo e Institución *</label>
                        <input type="text" class="form-control" name="cargo_auth" required placeholder="Ej: Policía Estatal, Juez Cívico, SEDENA">
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Teléfono</label>
                            <input type="tel" class="form-control" name="telefono_auth">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">Correo (Opcional)</label>
                            <input type="email" class="form-control" name="correo_auth">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btn-save-new-auth">
                    <i class="fas fa-save me-2"></i>Guardar
                </button>
            </div>
        </div>
    </div>
</div>

<!--PERITAJES SECTION-->
<div id="peritaje-section" class="section animate-fade-in">
    <div id="registro-form-container">
        <form id="oficioForm" class="needs-validation" novalidate method="POST" action="oficialia.php">
            <input type="hidden" name="action" value="register_case">
            <input type="hidden" name="nomenclatura" id="nomenclatura-input" value="">
            <h2 class="h5 fw-bold text-dark mb-3 pt-2 border-bottom pb-2">Datos de Identificación del Oficio</h2>

            <div class="row mb-3">
                <div class="col-lg-6 col-md-12 mb-3 animate-slide-in">
                    <label class="form-label fw-semibold text-dark">TIPO DE EXPEDIENTE *</label>
                    <select class="form-select input-focus border-primary border-2" id="tipo-expediente" name="id_tipo_expediente" required>
                        <option value="" disabled selected>Seleccionar tipo</option>
                        <?php if (isset($tipos_expediente)): ?>
                            <?php foreach ($tipos_expediente as $tipo): ?>
                                <option value="<?= htmlspecialchars($tipo->id_tipo_expediente) ?>">
                                    <?= htmlspecialchars($tipo->nombre_expediente) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <div class="invalid-feedback">Por favor seleccione un tipo de expediente.</div>
                </div>
            </div>

            <div class="row mb-3">

                <div class="col-lg-3 col-md-6 mb-3 animate-slide-in">
                    <label class="form-label fw-semibold text-dark">TIPO DE AUTORIDAD *</label>
                    <div class="btn-group w-100 shadow-sm" role="group">
                        <input type="radio" class="btn-check" name="tipo_autoridad_radio" id="auth_interna" value="1" checked autocomplete="off">
                        <label class="btn btn-outline-primary" for="auth_interna"><i class="fas fa-building me-1"></i>Interna</label>

                        <input type="radio" class="btn-check" name="tipo_autoridad_radio" id="auth_externa" value="2" autocomplete="off">
                        <label class="btn btn-outline-primary" for="auth_externa"><i class="fas fa-globe me-1"></i>Externa</label>
                    </div>
                    <input type="hidden" name="id_tipo_autoridad" id="id_tipo_autoridad_input" value="1">
                </div>

                <div class="col-lg-3 col-md-6 mb-3 animate-slide-in" id="agencia-container">
                    <label for="agencia" class="form-label fw-semibold text-dark">AGENCIA *</label>
                    <select class="form-select input-focus border-primary border-2 shadow-sm" id="agencia" name="id_agencia">
                        <option value="" disabled selected data-clave="">Seleccionar agencia</option>
                        <?php if (isset($agencias) && !empty($agencias)): ?>
                            <?php foreach ($agencias as $agencia): ?>
                                <option value="<?= htmlspecialchars($agencia->id_agencia) ?>" data-clave="<?= htmlspecialchars($agencia->clave) ?>">
                                    <?= htmlspecialchars($agencia->nombre_agencia) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <div class="invalid-feedback">Seleccione la agencia.</div>
                </div>

                <div class="col-lg-3 col-md-6 mb-3 animate-slide-in">
                    <label for="autoridad" class="form-label fw-semibold text-dark">NOMBRE AUTORIDAD *</label>
                    <div class="input-group shadow-sm">
                        <select class="form-select input-focus border-primary border-2" id="autoridad" name="id_autoridad_fk" required disabled>
                            <option value="" disabled selected>Seleccione Agencia primero</option>
                        </select>
                        <button class="btn btn-success d-none" type="button" id="btn-add-auth-externa" title="Registrar Nueva Autoridad">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    <div class="invalid-feedback">Seleccione la autoridad.</div>
                </div>

                <div class="col-lg-3 col-md-6 mb-3 animate-slide-in">
                    <label for="carpeta" class="form-label fw-semibold text-dark" id="label-expediente">CARPETA DE INV. *</label>
                    <input type="text" class="form-control input-focus border-primary border-2 shadow-sm" id="carpeta" name="expediente_num" required placeholder="[CLAVE]/1234/2025">
                    <div class="invalid-feedback">Ingrese carpeta.</div>
                </div>

            </div>

            <div class="row mb-3">
                <div class="col-lg-3 col-md-6 mb-3 animate-slide-in">
                    <label for="estatus_solicitud" class="form-label fw-semibold text-dark">MOTIVO RELEVANTE *</label>
                    <select class="form-select input-focus border-primary border-2" id="estatus_solicitud" name="id_estatus_solicitud" required>
                        <option value="" disabled selected>Seleccionar motivo</option>
                        <?php if (isset($estatus_solicitud)): ?>
                            <?php foreach ($estatus_solicitud as $estatus): ?>
                                <option value="<?= htmlspecialchars($estatus->id_estatus_solicitud) ?>">
                                    <?= htmlspecialchars($estatus->tipo_solicitud) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <div class="invalid-feedback">Por favor seleccione el estatus.</div>
                </div>
            </div>

            <!-- BOTÓN DE BÚSQUEDA -->
            <div class="row mb-3">
                <div class="col-lg-3 col-md-6 mb-3 animate-slide-in">
                    <button type="button" class="btn btn-secondary w-100 border-0 shadow-sm py-2" id="btn-buscar-carpeta">
                        <i class="fas fa-search me-2"></i>BUSCAR CARPETA EXISTENTE
                    </button>
                </div>
                <div class="col-lg-9 col-md-6 mb-3 animate-slide-in d-flex align-items-end">
                    <div id="info-carpeta-existente" class="text-muted small" style="display: none;">
                        <!-- Aquí se mostrará la información de la carpeta encontrada -->
                    </div>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-lg-3 col-md-6 mb-3 animate-slide-in">
                    <label for="tipo_atencion" class="form-label fw-semibold text-dark">TIPO DE ATENCIÓN *</label>
                    <select class="form-select input-focus border-primary border-2" id="tipo_atencion" name="id_tipo_atencion" required>
                        <option value="" disabled selected>Seleccionar tipo</option>
                        <?php if (isset($tipos_atencion)): ?>
                            <?php foreach ($tipos_atencion as $atencion): ?>
                                <option value="<?= htmlspecialchars($atencion->id_atencion) ?>">
                                    <?= htmlspecialchars($atencion->tipo_atencion) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <div class="invalid-feedback">Por favor seleccione el tipo de atención.</div>
                </div>

                <div class="col-lg-3 col-md-6 mb-3 animate-slide-in">
                    <label for="num-oficio" class="form-label fw-semibold text-dark">NUM OFICIO *</label>
                    <input type="text" class="form-control input-focus border-primary border-2" id="num-oficio" name="num_oficio" required placeholder="Ingrese NUM del oficio">
                    <div class="invalid-feedback">Por favor ingrese el NUM del oficio.</div>
                </div>

                <div class="col-lg-3 col-md-6 mb-3 animate-slide-in">
                    <label for="anexo-select" class="form-label fw-semibold text-dark">ANEXO (TIPO)</label>
                    <select class="form-select input-focus border-secondary border-1" id="anexo-select" name="id_anexo">
                        <option value="0" selected>Sin especificar</option>
                        <?php if (isset($anexos)): ?>
                            <?php foreach ($anexos as $anexo): ?>
                                <option value="<?= htmlspecialchars($anexo->id_anexo) ?>">
                                    <?= htmlspecialchars($anexo->titulo_anexo) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <!-- En tu vista HTML - campo folio modificado -->
                <div class="col-lg-3 col-md-6 mb-3 animate-slide-in">
                    <label for="folio" class="form-label fw-semibold text-dark">FOLIO *</label>
                    <input type="text" class="form-control input-focus border-primary border-2 bg-light text-dark"
                        id="folio" name="folio" required
                        placeholder="Cargando previsualización..." readonly
                        title="Previsualización del folio automático - Se confirmará al registrar">
                    <div class="form-text text-info">
                        <i class="fas fa-eye me-1"></i>
                        Previsualización - Folio se confirmará al registrar el caso
                    </div>
                    <div class="invalid-feedback">El folio es requerido.</div>
                </div>

                <!-- Agregar un campo hidden para la región del usuario -->
                <input type="hidden" id="user-region" value="<?php echo $user['id_region'] ?? '1'; ?>">
            </div>

            <h2 class="h5 fw-bold text-dark mb-3 pt-2 border-bottom pb-2">Detalles y Hallazgos</h2>

            <div class="row mb-3">
                <div class="col-lg-6 mb-3 animate-slide-in">
                    <label for="hallazgo" class="form-label fw-semibold text-dark">DETALLE HALLAZGO RELEVANTE</label>
                    <textarea class="form-control input-focus border-secondary border-1" id="hallazgo" name="descripcion_anexo" rows="3" placeholder="Describa los anexos..."></textarea>
                </div>
                <div class="col-lg-6 mb-3 animate-slide-in">
                    <label for="motivo_relevante" class="form-label fw-semibold text-dark">HALLAZGO RELEVANTE*</label>
                    <select class="form-select input-focus border-primary border-2" id="motivo_relevante" name="id_motivo_relevante" required>
                        <option value="" disabled selected>Seleccionar hallazgo</option>
                        <?php if (isset($motivos_relevantes)): ?>
                            <?php foreach ($motivos_relevantes as $motivo): ?>
                                <option value="<?= htmlspecialchars($motivo->id_hallazgo) ?>">
                                    <?= htmlspecialchars($motivo->motivo_relevante) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <div class="invalid-feedback">Por favor seleccione un motivo relevante.</div>
                </div>
            </div>

            <div class="row mb-5 justify-content-center">
                <div class="col-12 col-md-6 d-grid gap-3 d-md-flex justify-content-center">
                    <button type="submit" class="btn btn-success flex-grow-1 border-0 shadow-lg py-2 px-4" id="btn-registrar">
                        <i class="fas fa-save me-2"></i>REGISTRAR NUEVO CASO
                    </button>
                    <button type="button" class="btn btn-danger flex-grow-1 border-0 shadow-sm py-2 px-4" onclick="resetOficioForm()">
                        <i class="fas fa-times me-2"></i>CANCELAR
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- 1.2. SECCIÓN DE ASIGNACIÓN (Aparece después del registro exitoso) -->
<div id="asignacion-peritos-container" class="card card-hover border-0 shadow-lg mt-5 p-4 d-none animate-slide-in">
    <h2 class="h5 fw-bold text-dark mb-3 pt-2 border-bottom pb-2">Asignación de Peritajes</h2>
    <p class="text-muted">Nomenclatura del Caso: <span id="caso-nomenclatura-display" class="fw-bold text-primary"></span></p>

    <form id="solicitudForm">
        <input type="hidden" name="action" value="register_solicitud">
        <input type="hidden" name="id_caso" id="solicitud-id-caso-input">

        <div id="materias-wrapper">
            <!-- Materias requeridas se agregarán aquí dinámicamente -->
        </div>

        <div class="row">
            <div class="col-lg-6 mb-3">
                <label for="materia-select" class="form-label fw-semibold text-dark">MATERIA PERICIAL *</label>
                <select class="form-select input-focus border-primary border-2" id="materia-select">
                    <option value="" disabled selected>Seleccionar materia</option>
                    <?php if (isset($materias_catalogo)): ?>
                        <?php foreach ($materias_catalogo as $materia): ?>
                            <option value="<?= htmlspecialchars($materia->id_materia) ?>">
                                <?= htmlspecialchars($materia->nombre_materia) ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <div class="col-lg-6 mb-3">
                <label for="perito-select" class="form-label fw-semibold text-dark">PERITO ASIGNADO (Opcional)</label>
                <select class="form-select input-focus border-secondary border-1" id="perito-select" disabled>
                    <option value="" selected>Primero seleccione una materia</option>
                    <!-- Los peritos se cargarán dinámicamente aquí -->
                </select>
            </div>

            <div class="col-lg-6 mb-3 d-flex align-items-end">
                <button type="button" class="btn btn-info w-100 shadow-sm py-2" id="btn-add-materia">
                    <i class="fas fa-plus me-2"></i>AÑADIR MATERIA
                </button>
            </div>
        </div>

        <div class="row mt-4 mb-3">
            <div class="col-12 text-center">
                <button type="submit" class="btn btn-warning flex-grow-1 border-0 shadow-sm py-2 px-4" id="btn-guardar-solicitud">
                    <i class="fas fa-paper-plane me-2"></i>REGISTRAR SOLICITUD DE PERITAJE
                </button>
            </div>
        </div>
    </form>

    <button type="button" class="btn btn-link text-muted mt-3" onclick="resetPage()">
        <i class="fas fa-chevron-left me-2"></i>Volver al registro principal
    </button>
</div>

<!-- SOLICITUDES SECTION -->
<div id="solicitudes-section" class="section d-none">
    <div class="card card-hover border-0 shadow-sm">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                <div class="d-flex align-items-center">
                    <div class="bg-opacity-10 bg-primary rounded p-3 me-3">
                        <i class="fas fa-list-alt text-white bg-primary fs-4"></i>
                    </div>
                    <div>
                        <h2 class="h3 fw-bold text-primary mb-1">Mis Solicitudes</h2>
                        <p class="text-muted mb-0">Historial y estado de sus solicitudes</p>
                    </div>
                </div>

                <div class="d-flex gap-2 align-items-center">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" id="search-solicitudes" class="form-control border-start-0 ps-0" placeholder="Buscar expediente, folio...">
                    </div>
                    <button class="btn btn-outline-primary" id="btn-refresh-solicitudes" title="Actualizar tabla">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                </div>
            </div>

            <div class="table-responsive rounded border position-relative">
                <div id="table-loader" class="position-absolute top-0 start-0 w-100 h-100 bg-white bg-opacity-75 d-none justify-content-center align-items-center" style="z-index: 5;">
                    <div class="spinner-border text-primary" role="status"></div>
                </div>

                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0">Nomenclatura</th>
                            <th class="border-0">Expediente</th>
                            <th class="border-0">Materias</th>
                            <th class="border-0">Peritos</th>
                            <th class="border-0">Motivo</th>
                            <th class="border-0">Fecha</th>
                            <th class="border-0">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="solicitudes-tbody">
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4" id="pagination-container">
                <span class="text-muted small" id="pagination-info">Cargando...</span>
                <nav>
                    <ul class="pagination pagination-sm mb-0 justify-content-end" id="pagination-pages">
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>


<!-- MODAL REGISTRO DICTAMEN OFICIALÍA -->
<div class="modal fade" id="modalRegistroOficialia" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold">
                    Registrar Dictamen - Oficialía de Partes
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formDictamenOficialia">
                    <input type="hidden" id="id_sol_materia_oculto" name="id_sol_materia">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tipo de Dictamen *</label>
                        <input type="text" class="form-control form-control-lg" name="tipo_dictamen" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Archivo (PDF o Word) *</label>
                        <input type="file" class="form-control form-control-lg" name="dictamen_file" accept=".pdf,.doc,.docx" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Observaciones</label>
                        <textarea class="form-control" name="observaciones" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success px-4" id="btnGuardarDictamenOficialia">
                    Guardar Dictamen
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL DE ENTREGA FÍSICA (FUNCIONA PERFECTO) -->
<div class="modal fade" id="modalEntregaFisica" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header" style="background: linear-gradient(135deg, #202A44, #274CBC); color: white;">
                <h5 class="modal-title fw-bold">
                    Registrar Entrega Física del Dictamen
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEntregaFisica">
                <div class="modal-body">
                    <input type="hidden" id="id_sol_materia_entrega" name="id_sol_materia">

                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark">Nombre de quien recibe *</label>
                        <input type="text" name="entregado_a" class="form-control form-control-lg" required
                            placeholder="Ej: C. Juan Pérez López">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark">Observaciones</label>
                        <textarea name="observaciones" class="form-control" rows="3" placeholder="Opcional..."></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn text-white px-5"
                        style="background: linear-gradient(135deg, #202A44, #1E6FD9); border: none; font-weight: 700;">
                        Registrar Entrega
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- FIX PARA QUE EL BACKDROP NO SE ROMPA -->
<style>
    .modal-backdrop.show:nth-of-type(2) {
        z-index: 1055 !important;
        opacity: 0.4 !important;
    }

    #modalEntregaFisica {
        z-index: 3000 !important;
    }

    #modalEntregaFisica~.modal-backdrop {
        z-index: 2999 !important;
    }
</style>


<!-- COMPARECENCIAS SECTION -->
<div id="comparecencia-section" class="section d-none animate-fade-in">
    <div class="card card-hover border-0 shadow-sm">
        <div class="card-body p-4">

            <!-- Título como en Solicitar Peritaje -->
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                <div class="d-flex align-items-center">
                    <div class="bg-warning bg-opacity-10 rounded p-3 me-3">
                        <i class="fas fa-gavel text-warning fs-4"></i>
                    </div>
                    <div>
                        <h2 class="h3 fw-bold text-primary mb-1">Comparecencias</h2>
                        <p class="text-muted mb-0">Registro y control de asistencias a audiencias y juzgados</p>
                    </div>
                </div>
            </div>

            <!-- Pestañas estilo oficial -->
            <ul class="nav nav-tabs mb-4" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#tab-lista-comp">
                        Mis Comparecencias
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#tab-registro-comp">
                        Registrar Comparecencia
                    </a>
                </li>
            </ul>

            <div class="tab-content">
                <!-- === LISTA (igual que Mis Solicitudes) === -->
                <div class="tab-pane fade show active" id="tab-lista-comp">
                    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-opacity-10 bg-primary rounded p-3 me-3">
                                <i class="fas fa-list-alt text-white bg-primary fs-4"></i>
                            </div>
                            <div>
                                <h2 class="h3 fw-bold text-primary mb-1">Mis Comparecencias</h2>
                                <p class="text-muted mb-0">Historial de comparecencias registradas</p>
                            </div>
                        </div>

                        <div class="d-flex gap-2 align-items-center">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" id="search-comparecencias" class="form-control border-start-0 ps-0"
                                    placeholder="Buscar comparecencia...">
                            </div>
                            <button class="btn btn-outline-primary" id="btn-refresh-comparecencias">
                                <i class="fas fa-sync-alt"></i>
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive rounded border position-relative">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Nomenclatura</th>
                                    <th>Perito</th>
                                    <th>Tipo</th>
                                    <th>Fecha/Hora</th>
                                    <th>Lugar</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="comparecencias-tbody"></tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <span class="text-muted small" id="comparecencias-info">Cargando...</span>
                        <nav>
                            <ul class="pagination pagination-sm mb-0 justify-content-end" id="comparecencias-pagination"></ul>
                        </nav>
                    </div>
                </div>

                <!-- === REGISTRO === -->
                <div class="tab-pane fade" id="tab-registro-comp">
                    <form id="comparecenciaForm"
                        class="needs-validation"
                        novalidate
                        method="POST"
                        enctype="multipart/form-data">
                        <input type="hidden" name="action" value="register_comparecencia">

                        <!-- Paso 1: Buscar caso -->
                        <h2 class="h5 fw-bold text-dark mb-3 pt-2 border-bottom pb-2">1. Buscar Caso Relacionado</h2>
                        <div class="mb-4 bg-light p-4 rounded border shadow-sm">
                            <label class="form-label fw-semibold text-dark">
                                <i class="fas fa-search me-2"></i>Caso (Nomenclatura, Carpeta o Folio) *
                            </label>
                            <div class="position-relative">
                                <input type="text" class="form-control input-focus border-primary border-2 shadow-sm"
                                    id="buscar-caso-input" placeholder="Escriba para buscar..." autocomplete="off">
                                <input type="hidden" name="id_caso" id="selected_id_caso" required>
                                <div id="lista-sugerencias-casos" class="list-group position-absolute w-100 shadow-lg d-none"
                                    style="z-index: 1000; max-height: 300px; overflow-y: auto;"></div>
                            </div>

                            <div id="caso-seleccionado-info" class="mt-3 d-none">
                                <div class="alert alert-info border-0 shadow-sm d-flex align-items-center">
                                    <i class="fas fa-check-circle fs-3 me-3"></i>
                                    <div>
                                        <strong id="preview-nomenclatura"></strong><br>
                                        <small id="preview-detalle" class="text-muted"></small>
                                    </div>
                                    <button type="button" class="btn-close ms-auto" onclick="limpiarSeleccionCaso()"></button>
                                </div>
                            </div>
                            <div class="invalid-feedback d-block" id="error-caso">Debe seleccionar un caso válido.</div>
                        </div>

                        <!-- Paso 2: Datos del oficio -->
                        <h2 class="h5 fw-bold text-dark mb-3 pt-2 border-bottom pb-2">2. Datos del Oficio Solicitante</h2>
                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-dark">NUM OFICIO *</label>
                                <input type="text" class="form-control input-focus border-primary border-2 shadow-sm"
                                    name="num_oficio_solicitante" required placeholder="Ej: 12345/2025">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-dark">AUTORIDAD SOLICITANTE *</label>
                                <input type="text" class="form-control input-focus border-primary border-2 shadow-sm"
                                    name="autoridad_solicitante" required placeholder="Ej: Juez de Control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-dark">FECHA RECEPCIÓN</label>
                                <input type="date" class="form-control input-focus border-secondary border-1 shadow-sm"
                                    name="fecha_recepcion_oficio">
                            </div>
                        </div>

                        <!-- Paso 3: Asignación -->
                        <h2 class="h5 fw-bold text-dark mb-3 pt-2 border-bottom pb-2">3. Asignación de Perito</h2>
                        <div class="row g-3 mb-4">
                            <div class="col-md-5">
                                <label class="form-label fw-semibold text-dark">TIPO DE COMPARECENCIA *</label>
                                <input type="text" class="form-control input-focus border-primary border-2 shadow-sm text-uppercase fw-bold"
                                    name="tipo_comparecencia" id="tipo_comparecencia_input" required
                                    placeholder="Ej: JUICIO ORAL, RATIFICACIÓN..." maxlength="100">
                                <div class="form-text text-muted">Se guardará en MAYÚSCULAS automáticamente</div>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold text-dark">FILTRAR POR MATERIA</label>

                                <select class="form-select input-focus border-primary border-2 shadow-sm"
                                    id="select_materia_comp">

                                    <option value="" disabled selected>Seleccionar para buscar...</option>

                                    <?php if (isset($materias_catalogo)): ?>
                                        <?php foreach ($materias_catalogo as $m): ?>
                                            <option value="<?= $m->id_materia ?>"><?= htmlspecialchars($m->nombre_materia) ?></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-dark">PERITOS ASIGNADOS *</label>

                                <div class="card p-2 bg-white border-secondary border-1 shadow-sm position-relative" style="height: 150px; overflow-y: auto;">

                                    <div id="container_peritos_comp">
                                        <div class="text-muted small fst-italic p-1 text-center mt-4">
                                            <i class="fas fa-arrow-left"></i> Primero seleccione materia
                                        </div>
                                    </div>

                                    <div id="loading_peritos" class="position-absolute top-50 start-50 translate-middle d-none">
                                        <div class="spinner-border text-primary spinner-border-sm" role="status"></div>
                                    </div>
                                </div>

                                <div class="form-text text-muted small">
                                    <i class="fas fa-check-square"></i> Haz clic en las casillas para seleccionar uno o varios.
                                </div>
                            </div>
                        </div>

                        <!-- Paso 4: Logística -->
                        <h2 class="h5 fw-bold text-dark mb-3 pt-2 border-bottom pb-2">4. Fecha y Lugar</h2>
                        <div class="row g-3 mb-5">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark text-danger">FECHA Y HORA DE SALIDA *</label>
                                <input type="datetime-local" class="form-control input-focus border-danger border-2 shadow-sm"
                                    name="fecha_inicio" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark text-danger">LUGAR DE TRASLADO *</label>
                                <input type="text" class="form-control input-focus border-danger border-2 shadow-sm"
                                    name="lugar_traslado" required placeholder="Ej: Juzgado Penal de Chilpancingo">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark">INSTITUCIÓN</label>
                                <input type="text" class="form-control input-focus border-secondary border-1 shadow-sm"
                                    name="institucion_comparecer" placeholder="Ej: Tribunal Superior de Justicia">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark">OBSERVACIONES</label>
                                <textarea class="form-control input-focus border-secondary border-1 shadow-sm"
                                    name="observaciones" rows="3" placeholder="Notas adicionales..."></textarea>
                            </div>
                        </div>

                        <!-- Botones finales -->
                        <div class="row justify-content-center">
                            <div class="col-12 col-md-6 d-grid gap-3 d-md-flex justify-content-center">
                                <button type="button" class="btn btn-danger flex-grow-1 border-0 shadow-sm py-2 px-4"
                                    onclick="resetComparecenciaForm()">
                                    <i class="fas fa-times me-2"></i>LIMPIAR
                                </button>
                                <button type="submit" class="btn btn-success flex-grow-1 border-0 shadow-lg py-2 px-4"
                                    id="btn-save-comparecencia">
                                    <i class="fas fa-save me-2"></i>REGISTRAR COMPARECENCIA
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Detalle (estilo oficial) -->
    <div class="modal fade" id="modalDetalleComparecencia" tabindex="-1" data-bs-focus="false" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold"><i class="fas fa-gavel me-2"></i>Detalle de Comparecencia</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="detalle-body"></div>
                <div class="modal-footer bg-light" id="detalle-footer"></div>
            </div>
        </div>
    </div>
</div>





<!-- CURSOS Y CAPACITACIONES SECTION -->
<div id="cursos-section" class="section d-none">
    <div class="card card-hover border-0">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                <div class="d-flex align-items-center">
                    <div class="bg-primary rounded p-3 me-3">
                        <i class="fas fa-chalkboard-teacher text-white fs-4"></i>
                    </div>
                    <div>
                        <h2 class="h3 fw-bold mb-1">Cursos y Capacitaciones</h2>
                        <p class="mb-0">Asignación y seguimiento de cursos para peritos</p>
                    </div>
                </div>
                <button type="button"
                    class="btn btn-success"
                    data-bs-toggle="modal"
                    data-bs-target="#modalGestionCurso"
                    onclick="abrirModalCrearCurso()">
                    <i class="fas fa-plus me-2"></i>Crear curso
                </button>
            </div>

            <div class="d-flex justify-content-between mb-3">
                <div class="input-group w-50">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                    <input type="text" id="search-cursos" class="form-control" placeholder="Buscar curso, ponente, materia...">
                </div>
                <button class="btn btn-outline-primary" id="btn-refresh-cursos">
                    <i class="fas fa-sync-alt me-2"></i>Actualizar
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Área / Curso</th>
                            <th>Ponente</th>
                            <th>Fechas</th>
                            <th>Lugar / Enlace</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="cursos-tbody">
                        <!-- JS llenará aquí -->
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4">
                <span class="small" id="cursos-info">Cargando cursos...</span>
                <nav>
                    <ul class="pagination pagination-sm mb-0" id="cursos-pagination"></ul>
                </nav>
            </div>
        </div>
    </div>

    <!-- MODAL DE CREACIÓN -->
    <div class="modal fade" id="modalGestionCurso" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <ul class="nav nav-tabs w-100" id="cursoTabs" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active fw-bold" id="tab-datos-btn" data-bs-toggle="tab" data-bs-target="#tab-datos" type="button">
                                <i class="fas fa-info-circle me-2"></i>1. Datos del Curso
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link fw-bold disabled" id="tab-participantes-btn" data-bs-toggle="tab" data-bs-target="#tab-participantes" type="button">
                                <i class="fas fa-users me-2"></i>2. Participantes
                            </button>
                        </li>
                    </ul>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" onclick="cerrarModalCurso()"></button>
                </div>

                <div class="modal-body">
                    <div class="tab-content" id="cursoTabsContent">
                        <div class="tab-pane fade show active" id="tab-datos" role="tabpanel">
                            <div class="card border-0">
                                <div class="card-body">
                                    <form id="formDatosCurso" class="needs-validation" novalidate>
                                        <input type="hidden" name="id_curso" id="hidden_id_curso" value="0">

                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold">Área que Solicita *</label>
                                                <input type="text" class="form-control" name="area_solicita" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold">Ponente *</label>
                                                <input type="text" class="form-control" name="ponente" required>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label fw-bold">Descripción *</label>
                                                <textarea class="form-control" name="descripcion_curso" rows="2" required></textarea>
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label fw-bold">Inicia *</label>
                                                <input type="datetime-local" class="form-control" name="fecha_inicio" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold">Termina</label>
                                                <input type="datetime-local" class="form-control" name="fecha_fin">
                                            </div>

                                            <div class="col-md-4">
                                                <label class="form-label fw-bold">Materia</label>
                                                <select class="form-select" name="id_materia">
                                                    <option value="">General</option>
                                                    <?php if (isset($materias_catalogo)): foreach ($materias_catalogo as $m): ?>
                                                            <option value="<?= $m->id_materia ?>"><?= $m->nombre_materia ?></option>
                                                    <?php endforeach;
                                                    endif; ?>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label fw-bold">Modalidad</label>
                                                <select class="form-select" name="id_via_curso">
                                                    <option value="1">Presencial</option>
                                                    <option value="2">Virtual</option>
                                                    <option value="3">Híbrido</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label fw-bold">Lugar/Link</label>
                                                <input type="text" class="form-control" name="lugar_link">
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                                            <button type="submit" class="btn btn-primary px-4">
                                                Siguiente <i class="fas fa-arrow-right ms-2"></i>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="tab-participantes" role="tabpanel">
                            <div class="row h-100">
                                <div class="col-md-5">
                                    <div class="card h-100 border-0">
                                        <div class="card-header py-3">
                                            <h6 class="fw-bold mb-2">Agregar Personal</h6>
                                            <select id="filtro-rol-asignar" class="form-select form-select-sm mb-2">
                                                <option value="">Todos (Peritos, Bodega, etc.)</option>
                                                <option value="2">Solo Peritos</option>
                                                <option value="3">Solo Oficialía</option>
                                                <option value="4">Solo Bodega</option>
                                            </select>
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                                <input type="text" id="buscar-personal-asignar" class="form-control" placeholder="Nombre...">
                                            </div>
                                        </div>
                                        <div class="card-body p-0 overflow-auto" style="max-height: 400px;">
                                            <div id="lista-disponibles" class="list-group list-group-flush">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-1 d-flex align-items-center justify-content-center">
                                    <i class="fas fa-chevron-right fa-2x d-none d-md-block"></i>
                                </div>

                                <div class="col-md-6">
                                    <div class="card h-100 border-0">
                                        <div class="card-header bg-success text-white py-3 d-flex justify-content-between align-items-center">
                                            <h6 class="mb-0"><i class="fas fa-check-circle me-2"></i>Inscritos</h6>
                                            <span class="badge bg-white text-success" id="contador-inscritos">0</span>
                                        </div>
                                        <div class="card-body p-0 overflow-auto" style="max-height: 400px;">
                                            <div id="lista-asignados-curso" class="list-group list-group-flush">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between mt-3">
                                <button class="btn btn-outline-secondary" onclick="irPestanaDatos()">
                                    <i class="fas fa-arrow-left me-2"></i>Volver a Datos
                                </button>
                                <button class="btn btn-success px-4" onclick="cerrarModalCurso()">
                                    <i class="fas fa-check me-2"></i>Finalizar y Cerrar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // ==========================================
    // MÓDULO: CURSOS Y CAPACITACIONES - CORREGIDO
    // ==========================================

    // Variables globales del módulo
    let cursoActualId = 0;
    let listaPersonalCache = [];
    let cursosPage = 1;
    let cursosSearch = '';
    let cursosLoaded = false;

    // Instancia del modal
    let modalGestionCurso = null;

    // 1. INICIALIZACIÓN DEL MÓDULO
    function inicializarModuloCursos() {
        console.log('🔧 Inicializando módulo de cursos...');

        // Inicializar modal de Bootstrap
        const modalEl = document.getElementById('modalGestionCurso');
        if (modalEl) {
            modalGestionCurso = new bootstrap.Modal(modalEl, {
                backdrop: 'static',
                keyboard: false
            });
        }

        // Agregar event listeners
        document.getElementById('btn-refresh-cursos')?.addEventListener('click', () => {
            cargarCursos(1, document.getElementById('search-cursos')?.value || '');
        });

        // Búsqueda de cursos
        document.getElementById('search-cursos')?.addEventListener('input', function(e) {
            clearTimeout(window.cursosSearchTimeout);
            window.cursosSearchTimeout = setTimeout(() => {
                cargarCursos(1, e.target.value.trim());
            }, 500);
        });

        // Event listener para el formulario de datos del curso
        const formDatosCurso = document.getElementById('formDatosCurso');
        if (formDatosCurso) {
            formDatosCurso.addEventListener('submit', function(e) {
                e.preventDefault();
                guardarCurso();
            });
        }

        console.log('✅ Módulo de cursos inicializado');
    }

    // 2. CARGAR LISTA DE CURSOS
    async function cargarCursos(page = 1, search = '') {
        console.log('📚 Cargando cursos...');

        const tbody = document.getElementById('cursos-tbody');
        const info = document.getElementById('cursos-info');
        const pagination = document.getElementById('cursos-pagination');

        if (!tbody) {
            console.error('❌ No se encontró el tbody de cursos');
            return;
        }

        tbody.innerHTML = '<tr><td colspan="5" class="text-center"><i class="fas fa-spinner fa-spin"></i> Cargando cursos...</td></tr>';

        try {
            const response = await fetch(`oficialia.php?action=list_cursos_ajax&page=${page}&search=${encodeURIComponent(search)}`);
            const result = await response.json();

            if (result.success && result.data.length > 0) {
                tbody.innerHTML = '';
                result.data.forEach(curso => {
                    // Formatear fechas
                    const fechaInicio = curso.fecha_inicio ? new Date(curso.fecha_inicio).toLocaleDateString('es-MX') : 'N/A';
                    const fechaFin = curso.fecha_fin ? new Date(curso.fecha_fin).toLocaleDateString('es-MX') : 'N/A';

                    const row = `
                <tr>
                    <td>
                        <div class="fw-bold text-primary">${curso.area_solicita}</div>
                        <small class="text-muted">${curso.descripcion_curso}</small>
                        <div class="mt-1">
                            <span class="badge bg-light text-dark border">${curso.nombre_materia}</span>
                            ${curso.total_asistentes > 0 ? 
                                `<span class="badge bg-info">${curso.total_asistentes} participantes</span>` : 
                                ''}
                        </div>
                    </td>
                    <td class="align-middle">
                        <i class="fas fa-chalkboard-teacher text-secondary me-1"></i>
                        ${curso.ponente}
                    </td>
                    <td class="align-middle">
                        <small class="d-block"><strong>Inicio:</strong> ${fechaInicio}</small>
                        <small class="d-block"><strong>Fin:</strong> ${fechaFin}</small>
                    </td>
                    <td class="align-middle">
                        ${curso.lugar_link || '<span class="text-muted">No especificado</span>'}
                    </td>
                    <td class="align-middle">
                        <div class="btn-group btn-group-sm">
                            <button class="btn btn-outline-primary" onclick="abrirModalEditarCurso(${curso.id_curso})" title="Editar">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-outline-danger" onclick="eliminarCurso(${curso.id_curso})" title="Eliminar">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>`;
                    tbody.insertAdjacentHTML('beforeend', row);
                });

                if (info) {
                    info.textContent = `Página ${result.pagination.current_page} de ${result.pagination.total_pages} (${result.pagination.total_records} registros)`;
                }

                // Renderizar paginación
                if (result.pagination && pagination) {
                    renderPaginationCursos(result.pagination, search);
                }

            } else {
                tbody.innerHTML = `
                <tr>
                    <td colspan="5" class="text-center text-muted py-5">
                        <i class="fas fa-chalkboard-teacher fa-2x mb-3 d-block"></i>
                        No hay cursos registrados
                        ${search ? '<br><small class="text-info">Intenta con otros términos de búsqueda</small>' : ''}
                    </td>
                </tr>`;
                if (info) info.textContent = 'No se encontraron cursos';
                if (pagination) pagination.innerHTML = '';
            }

        } catch (error) {
            console.error('Error cargando cursos:', error);
            tbody.innerHTML = `
            <tr>
                <td colspan="5" class="text-danger text-center py-4">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Error al cargar los cursos
                </td>
            </tr>`;
        }
    }

    // 3. PAGINACIÓN DE CURSOS
    function renderPaginationCursos(meta, search) {
        const ul = document.getElementById('cursos-pagination');
        if (!ul) return;

        ul.innerHTML = '';

        // Botón anterior
        if (meta.current_page > 1) {
            ul.innerHTML += `<li class="page-item">
            <button class="page-link" onclick="cargarCursos(${meta.current_page - 1}, '${search}')">«</button>
        </li>`;
        }

        // Páginas
        const startPage = Math.max(1, meta.current_page - 2);
        const endPage = Math.min(meta.total_pages, meta.current_page + 2);

        for (let i = startPage; i <= endPage; i++) {
            const active = i === meta.current_page ? 'active' : '';
            ul.innerHTML += `<li class="page-item ${active}">
            <button class="page-link" onclick="cargarCursos(${i}, '${search}')">${i}</button>
        </li>`;
        }

        // Botón siguiente
        if (meta.current_page < meta.total_pages) {
            ul.innerHTML += `<li class="page-item">
            <button class="page-link" onclick="cargarCursos(${meta.current_page + 1}, '${search}')">»</button>
        </li>`;
        }
    }

    // 4. ABRIR MODAL PARA CREAR CURSO
    function abrirModalCrearCurso() {
        console.log('➕ Abriendo modal para crear curso');
        cursoActualId = 0;

        // Resetear formulario
        const form = document.getElementById('formDatosCurso');
        if (form) {
            form.reset();
            form.classList.remove('was-validated');
        }

        // Resetear valores
        document.getElementById('hidden_id_curso').value = '0';
        document.getElementById('tab-participantes-btn').classList.add('disabled');

        // Ir a pestaña de datos
        const tabDatosBtn = document.getElementById('tab-datos-btn');
        if (tabDatosBtn) {
            const bsTab = new bootstrap.Tab(tabDatosBtn);
            bsTab.show();
        }

        // Limpiar listas
        listaPersonalCache = [];
        renderListaDisponibles([]);
        renderListaAsignados([]);

        // Mostrar modal
        if (modalGestionCurso) {
            modalGestionCurso.show();
        }
    }

    // 5. ABRIR MODAL PARA EDITAR CURSO
    async function abrirModalEditarCurso(id) {
        console.log('✏️ Abriendo modal para editar curso:', id);
        cursoActualId = id;

        try {
            const response = await fetch(`oficialia.php?action=curso_detalle&id=${id}`);
            const result = await response.json();

            if (result.success) {
                const curso = result.curso;
                console.log('📊 CURSO COMPLETO:', curso);

                // Llenar formulario
                document.getElementById('hidden_id_curso').value = curso.id_curso;
                document.querySelector('[name="area_solicita"]').value = curso.area_solicita || '';
                document.querySelector('[name="ponente"]').value = curso.ponente || '';
                document.querySelector('[name="descripcion_curso"]').value = curso.descripcion_curso || '';

                // FECHA INICIO - FORZAR CARGA
                const fechaInicioInput = document.querySelector('[name="fecha_inicio"]');
                if (curso.fecha_inicio) {
                    console.log('🕐 FECHA INICIO RAW:', curso.fecha_inicio);

                    // Método directo - reemplazar espacio por T
                    let fechaInicioValue = curso.fecha_inicio.replace(' ', 'T').substring(0, 16);
                    console.log('🕐 FECHA INICIO PROCESADA:', fechaInicioValue);

                    // Asignar directamente al input
                    fechaInicioInput.value = fechaInicioValue;

                    // Verificar si se asignó
                    console.log('🕐 FECHA INICIO EN INPUT:', fechaInicioInput.value);
                }

                // FECHA FIN
                const fechaFinInput = document.querySelector('[name="fecha_fin"]');
                if (curso.fecha_fin) {
                    console.log('🕐 FECHA FIN RAW:', curso.fecha_fin);
                    let fechaFinValue = curso.fecha_fin.replace(' ', 'T').substring(0, 16);
                    console.log('🕐 FECHA FIN PROCESADA:', fechaFinValue);
                    fechaFinInput.value = fechaFinValue;
                    console.log('🕐 FECHA FIN EN INPUT:', fechaFinInput.value);
                }

                document.querySelector('[name="id_materia"]').value = curso.id_materia || '';
                document.querySelector('[name="id_via_curso"]').value = curso.id_via_curso || '1';
                document.querySelector('[name="lugar_link"]').value = curso.lugar_link || '';

                // Habilitar pestaña de participantes
                document.getElementById('tab-participantes-btn').classList.remove('disabled');

                // Cargar listas
                listaPersonalCache = result.disponibles || [];
                renderListaDisponibles(listaPersonalCache);
                renderListaAsignados(result.asignados || []);

                // Mostrar modal en pestaña de datos
                const tabDatosBtn = document.getElementById('tab-datos-btn');
                if (tabDatosBtn) {
                    const bsTab = new bootstrap.Tab(tabDatosBtn);
                    bsTab.show();
                }

                if (modalGestionCurso) {
                    modalGestionCurso.show();
                }

                // FORZAR ACTUALIZACIÓN VISUAL
                setTimeout(() => {
                    console.log('🔄 Actualizando visualmente...');
                    console.log('🕐 FECHA INICIO FINAL:', fechaInicioInput.value);
                    console.log('🕐 FECHA FIN FINAL:', fechaFinInput.value);
                }, 100);

            } else {
                throw new Error('No se pudo cargar el curso');
            }
        } catch (error) {
            console.error('Error cargando curso:', error);
            Swal.fire('Error', 'No se pudo cargar la información del curso', 'error');
        }
    }

    // FUNCIÓN MEJORADA PARA FORMATEAR FECHA MYSQL PARA datetime-local
    function formatMySQLDateTimeForInput(mysqlDateTime) {
        if (!mysqlDateTime) return '';

        console.log('Formateando MySQL datetime:', mysqlDateTime); // DEBUG

        // MySQL format: "YYYY-MM-DD HH:MM:SS"
        // datetime-local format: "YYYY-MM-DDTHH:MM"

        // Reemplazar espacio por 'T' y remover segundos
        let formatted = mysqlDateTime.replace(' ', 'T').slice(0, 16);

        console.log('Después de reemplazo básico:', formatted); // DEBUG

        // Si la hora es 00:00, establecer una hora por defecto (ej: 09:00)
        if (formatted.endsWith('T00:00')) {
            formatted = formatted.replace('T00:00', 'T09:00');
            console.log('Hora ajustada (era 00:00):', formatted); // DEBUG
        }

        return formatted;
    }

    // FUNCIÓN ALTERNATIVA SI LA ANTERIOR NO FUNCIONA
    function formatMySQLDateTimeForInputAlternative(mysqlDateTime) {
        if (!mysqlDateTime) return '';

        console.log('Formateando alternativa:', mysqlDateTime);

        try {
            // Separar fecha y hora
            const [datePart, timePart] = mysqlDateTime.split(' ');
            const [year, month, day] = datePart.split('-');
            const [hours, minutes] = timePart.split(':');

            // Si la hora es 00:00:00, usar 09:00 como default
            const finalHours = (hours === '00' && minutes === '00') ? '09' : hours;
            const finalMinutes = (hours === '00' && minutes === '00') ? '00' : minutes;

            const formatted = `${year}-${month}-${day}T${finalHours.padStart(2, '0')}:${finalMinutes.padStart(2, '0')}`;

            console.log('Formateado alternativo:', formatted);
            return formatted;

        } catch (error) {
            console.error('Error formateando fecha:', error);
            return '';
        }
    }

    // 6. GUARDAR CURSO (CREAR O ACTUALIZAR)
    async function guardarCurso() {
        const form = document.getElementById('formDatosCurso');
        if (!form.checkValidity()) {
            form.classList.add('was-validated');
            return;
        }

        const formData = new FormData(form);
        formData.append('action', 'crear_curso');

        // Mostrar loading
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Guardando...';

        try {
            const response = await fetch('oficialia.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                cursoActualId = result.id; // Guardar el ID del curso creado

                // Habilitar pestaña de participantes
                document.getElementById('tab-participantes-btn').classList.remove('disabled');

                // Cargar personal disponible si es necesario
                if (listaPersonalCache.length === 0) {
                    await cargarPersonalDisponible();
                }

                // Mostrar mensaje y cambiar a pestaña de participantes
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'Curso guardado correctamente',
                    showConfirmButton: false,
                    timer: 2000
                });

                // Cambiar a pestaña de participantes después de un breve delay
                setTimeout(() => {
                    const tabParticipantesBtn = document.getElementById('tab-participantes-btn');
                    if (tabParticipantesBtn) {
                        const bsTab = new bootstrap.Tab(tabParticipantesBtn);
                        bsTab.show();
                    }
                }, 500);

                // Actualizar lista de cursos
                cargarCursos(1, '');

            } else {
                throw new Error(result.message || 'Error al guardar el curso');
            }

        } catch (error) {
            console.error('Error guardando curso:', error);
            Swal.fire('Error', error.message || 'No se pudo guardar el curso', 'error');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    }

    // 7. CARGAR PERSONAL DISPONIBLE
    async function cargarPersonalDisponible() {
        try {
            const response = await fetch('oficialia.php?action=get_personal_filtro');
            const result = await response.json();

            if (result.success) {
                listaPersonalCache = result.data || [];
                renderListaDisponibles(listaPersonalCache);
            } else {
                throw new Error('No se pudo cargar el personal disponible');
            }
        } catch (error) {
            console.error('Error cargando personal:', error);
            Swal.fire('Error', 'No se pudo cargar la lista de personal', 'error');
        }
    }

    // 8. RENDERIZADO DE LISTAS
    function renderListaDisponibles(lista) {
        const container = document.getElementById('lista-disponibles');
        if (!container) return;

        const filtroTexto = (document.getElementById('buscar-personal-asignar')?.value || '').toLowerCase();
        const filtroRol = document.getElementById('filtro-rol-asignar')?.value || '';

        container.innerHTML = '';

        const filtrados = lista.filter(p => {
            const textoOk = p.nombre_completo.toLowerCase().includes(filtroTexto);
            const rolOk = filtroRol === '' || p.rol_id == filtroRol;
            return textoOk && rolOk;
        });

        if (filtrados.length === 0) {
            container.innerHTML = '<div class="p-3 text-center text-muted">No hay personal disponible</div>';
            return;
        }

        filtrados.forEach(p => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'list-group-item list-group-item-action d-flex justify-content-between align-items-center p-3 border-bottom';
            btn.innerHTML = `
            <div class="text-truncate">
                <i class="fas fa-user me-2 text-secondary"></i>
                <strong>${p.nombre_completo}</strong>
                <br>
                <small class="text-muted ms-4">${p.nombre_rol || p.rol_sistema}</small>
            </div>
            <i class="fas fa-plus-circle text-primary"></i>
        `;
            btn.onclick = () => asignarParticipante(p.id_personal);
            container.appendChild(btn);
        });
    }

    function renderListaAsignados(lista) {
        const container = document.getElementById('lista-asignados-curso');
        const contador = document.getElementById('contador-inscritos');

        if (!container) return;

        if (contador) {
            contador.textContent = lista.length;
        }

        container.innerHTML = '';

        if (lista.length === 0) {
            container.innerHTML = '<div class="p-3 text-center text-muted">Ningún participante inscrito</div>';
            return;
        }

        lista.forEach(p => {
            const div = document.createElement('div');
            div.className = 'list-group-item d-flex justify-content-between align-items-center bg-light p-3 border-bottom';
            div.innerHTML = `
            <div>
                <strong>${p.nombre_completo}</strong>
                <br>
                <small class="text-muted">${p.rol_sistema}</small>
            </div>
            <button class="btn btn-sm btn-outline-danger" onclick="eliminarParticipante(${p.id_participacion})">
                <i class="fas fa-trash"></i>
            </button>
        `;
            container.appendChild(div);
        });
    }

    // 9. ASIGNAR Y ELIMINAR PARTICIPANTES
    async function asignarParticipante(idPersonal) {
        if (!cursoActualId) {
            Swal.fire('Error', 'Primero debe guardar los datos del curso', 'warning');
            return;
        }

        try {
            const formData = new FormData();
            formData.append('action', 'asignar_personal_curso');
            formData.append('id_curso', cursoActualId);
            formData.append('id_personal', idPersonal);

            const response = await fetch('oficialia.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                // Recargar la lista de asignados
                await recargarAsignados();

                // Mostrar toast de confirmación
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2000
                });
                Toast.fire({
                    icon: 'success',
                    title: 'Participante agregado'
                });
            } else {
                throw new Error(result.message || 'Error al agregar participante');
            }
        } catch (error) {
            console.error('Error asignando participante:', error);
            Swal.fire('Error', error.message || 'No se pudo agregar el participante', 'error');
        }
    }

    async function eliminarParticipante(idParticipacion) {
        const confirm = await Swal.fire({
            title: '¿Eliminar participante?',
            text: 'Esta acción no se puede deshacer',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        });

        if (confirm.isConfirmed) {
            try {
                const formData = new FormData();
                formData.append('action', 'eliminar_participante');
                formData.append('id_participacion', idParticipacion);

                const response = await fetch('oficialia.php', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    // Recargar la lista de asignados
                    await recargarAsignados();

                    Swal.fire('Eliminado', 'Participante eliminado correctamente', 'success');
                } else {
                    throw new Error(result.message || 'Error al eliminar participante');
                }
            } catch (error) {
                console.error('Error eliminando participante:', error);
                Swal.fire('Error', error.message || 'No se pudo eliminar el participante', 'error');
            }
        }
    }

    async function recargarAsignados() {
        if (!cursoActualId) return;

        try {
            const response = await fetch(`oficialia.php?action=curso_detalle&id=${cursoActualId}`);
            const result = await response.json();

            if (result.success) {
                renderListaAsignados(result.asignados || []);
            }
        } catch (error) {
            console.error('Error recargando asignados:', error);
        }
    }

    // 10. ELIMINAR CURSO
    async function eliminarCurso(id) {
        const confirm = await Swal.fire({
            title: '¿Eliminar curso?',
            text: 'Esta acción no se puede deshacer',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        });

        if (confirm.isConfirmed) {
            try {
                const response = await fetch('oficialia.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `action=eliminar_curso&id_curso=${id}`
                });

                const result = await response.json();

                if (result.success) {
                    Swal.fire('Eliminado', 'El curso ha sido eliminado', 'success');
                    cargarCursos(1, '');
                } else {
                    throw new Error(result.message || 'No se pudo eliminar el curso');
                }
            } catch (error) {
                console.error('Error eliminando curso:', error);
                Swal.fire('Error', error.message || 'Error al eliminar el curso', 'error');
            }
        }
    }

    // 11. FUNCIONES DEL MODAL
    function irPestanaDatos() {
        const tabDatosBtn = document.getElementById('tab-datos-btn');
        if (tabDatosBtn) {
            const bsTab = new bootstrap.Tab(tabDatosBtn);
            bsTab.show();
        }
    }

    function cerrarModalCurso() {
        if (modalGestionCurso) {
            modalGestionCurso.hide();
        }
        cargarCursos(1, '');
    }

    // 12. FILTROS EN TIEMPO REAL
    document.addEventListener('DOMContentLoaded', function() {
        // Filtro de búsqueda en participantes
        const buscarPersonalInput = document.getElementById('buscar-personal-asignar');
        if (buscarPersonalInput) {
            buscarPersonalInput.addEventListener('input', () => {
                renderListaDisponibles(listaPersonalCache);
            });
        }

        // Filtro por rol
        const filtroRol = document.getElementById('filtro-rol-asignar');
        if (filtroRol) {
            filtroRol.addEventListener('change', () => {
                renderListaDisponibles(listaPersonalCache);
            });
        }
    });

    // 13. MOSTRAR SECCIÓN DE CURSOS
    function mostrarSeccionCursos() {
        console.log('🎯 Mostrando sección de cursos');

        // Inicializar si no se ha hecho
        if (!modalGestionCurso) {
            inicializarModuloCursos();
        }

        // Cargar cursos si no están cargados
        if (!cursosLoaded) {
            cargarCursos(1, '');
            cursosLoaded = true;
        }
    }

    // Hacer funciones globales
    window.abrirModalCrearCurso = abrirModalCrearCurso;
    window.abrirModalEditarCurso = abrirModalEditarCurso;
    window.irPestanaDatos = irPestanaDatos;
    window.cerrarModalCurso = cerrarModalCurso;
    window.eliminarParticipante = eliminarParticipante;
    window.mostrarSeccionCursos = mostrarSeccionCursos;
    window.cargarCursos = cargarCursos;
    window.eliminarCurso = eliminarCurso;

    // Inicializar cuando el DOM esté listo
    document.addEventListener('DOMContentLoaded', function() {
        console.log('📖 Módulo de cursos listo');
        inicializarModuloCursos();
    });
</script>

<!-- NOTIFICACIONES SECTION -->
<div id="notificaciones-section" class="section d-none">
    <div class="card card-hover border-0 shadow-sm">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                <div class="d-flex align-items-center">
                    <div class="bg-warning rounded p-3 me-3">
                        <i class="fas fa-bell text-white fs-4"></i>
                    </div>
                    <div>
                        <h2 class="h3 fw-bold text-primary mb-1">Mis Notificaciones</h2>
                        <p class="mb-0">Cursos asignados y pendientes de atención</p>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <div class="input-group w-auto">
                        <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" id="search-notificaciones" class="form-control border-start-0 ps-0" placeholder="Buscar curso...">
                    </div>
                    <button class="btn btn-outline-primary" id="btn-refresh-notificaciones" title="Actualizar notificaciones">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                </div>
            </div>

            <!-- Contador de estado -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card bg-primary bg-opacity-10 border-primary border-1">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary rounded-circle p-2 me-3">
                                    <i class="fas fa-clock text-white"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 text-white" id="count-pendientes">0</h5>
                                    <small class="text-white">Pendientes</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-success bg-opacity-10 border-success border-1">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-success rounded-circle p-2 me-3">
                                    <i class="fas fa-check-circle text-white"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0" id="count-finalizados">0</h5>
                                    <small class="text-muted">Finalizados</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-info bg-opacity-10 border-info border-1">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-info rounded-circle p-2 me-3">
                                    <i class="fas fa-book-open text-white"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0" id="count-total">0</h5>
                                    <small class="text-muted">Total Cursos</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lista de notificaciones -->
            <div class="table-responsive rounded border">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Curso / Capacitación</th>
                            <th>Área / Ponente</th>
                            <th>Fechas</th>
                            <th>Lugar / Modalidad</th>
                            <th class="text-center">Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="notificaciones-tbody">
                        <!-- JS llenará aquí -->
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4">
                <span class="text-muted small" id="notificaciones-info">Cargando notificaciones...</span>
                <nav>
                    <ul class="pagination pagination-sm mb-0" id="notificaciones-pagination"></ul>
                </nav>
            </div>
        </div>
    </div>
</div>

<!-- MODAL DETALLE CURSO -->
<div class="modal fade" id="modalDetalleCursoNotif" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold"><i class="fas fa-chalkboard-teacher me-2"></i>Detalles del Curso</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detalle-curso-body">
                <!-- JS llenará aquí -->
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary" onclick="marcarComoVisto()">
                    <i class="fas fa-check-circle me-2"></i>Marcar como visto
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // ==========================================
    // MÓDULO: NOTIFICACIONES DE CURSOS
    // ==========================================

    // Variables globales
    let notificacionesLoaded = false;
    let notificacionesPage = 1;
    let notificacionesSearch = '';
    let cursoDetalleActual = null;

    // 1. INICIALIZAR MÓDULO DE NOTIFICACIONES
    function inicializarModuloNotificaciones() {
        console.log('🔔 Inicializando módulo de notificaciones...');

        // Event listeners
        document.getElementById('btn-refresh-notificaciones')?.addEventListener('click', () => {
            cargarNotificaciones(1, document.getElementById('search-notificaciones')?.value || '');
        });

        // Búsqueda con debounce
        document.getElementById('search-notificaciones')?.addEventListener('input', function(e) {
            clearTimeout(window.notifSearchTimeout);
            window.notifSearchTimeout = setTimeout(() => {
                cargarNotificaciones(1, e.target.value.trim());
            }, 500);
        });

        console.log('✅ Módulo de notificaciones inicializado');
    }

    // 2. CARGAR NOTIFICACIONES
    async function cargarNotificaciones(page = 1, search = '') {
        console.log('📋 Cargando notificaciones...');

        const tbody = document.getElementById('notificaciones-tbody');
        const info = document.getElementById('notificaciones-info');
        const pagination = document.getElementById('notificaciones-pagination');

        if (!tbody) {
            console.error('❌ No se encontró el tbody de notificaciones');
            return;
        }

        tbody.innerHTML = '<tr><td colspan="6" class="text-center"><i class="fas fa-spinner fa-spin"></i> Cargando notificaciones...</td></tr>';

        try {
            const response = await fetch(`oficialia.php?action=get_cursos_asignados&page=${page}&search=${encodeURIComponent(search)}`);
            const result = await response.json();

            if (result.success && result.data.length > 0) {
                tbody.innerHTML = '';
                let pendientesCount = 0;
                let finalizadosCount = 0;

                result.data.forEach(curso => {
                    // Determinar estado
                    const fechaFin = new Date(curso.fecha_fin || curso.fecha_inicio);
                    const hoy = new Date();
                    const esFinalizado = fechaFin < hoy;
                    const estado = esFinalizado ? 'FINALIZADO' : 'PENDIENTE';

                    if (esFinalizado) {
                        finalizadosCount++;
                    } else {
                        pendientesCount++;
                    }

                    // Formatear fechas
                    const fechaInicio = curso.fecha_inicio ? new Date(curso.fecha_inicio).toLocaleDateString('es-MX', {
                        day: '2-digit',
                        month: 'short',
                        year: 'numeric'
                    }) : 'N/A';

                    const fechaFinStr = curso.fecha_fin ? new Date(curso.fecha_fin).toLocaleDateString('es-MX', {
                        day: '2-digit',
                        month: 'short',
                        year: 'numeric'
                    }) : 'N/A';

                    // Badge según estado
                    let badgeClass = esFinalizado ? 'estado-finalizado' : 'estado-pendiente';
                    if (!esFinalizado && fechaFin < new Date(Date.now() + 3 * 24 * 60 * 60 * 1000)) {
                        badgeClass = 'estado-pendiente animate-pulse-subtle'; // Próximo a vencer (3 días)
                    }

                    const row = `
                <tr class="align-middle ${esFinalizado ? 'opacity-75' : ''}">
                    <td>
                        <div class="fw-bold text-primary">${curso.area_solicita || 'Curso sin nombre'}</div>
                        <small class="text-muted">${curso.descripcion_curso || 'Sin descripción'}</small>
                    </td>
                    <td>
                        <div><strong>${curso.ponente || 'Sin ponente'}</strong></div>
                        <small class="text-muted">${curso.nombre_materia || 'General'}</small>
                    </td>
                    <td>
                        <small class="d-block"><i class="fas fa-calendar-alt me-1"></i> ${fechaInicio}</small>
                        <small class="d-block"><i class="fas fa-calendar-check me-1"></i> ${fechaFinStr}</small>
                    </td>
                    <td>
                        <div>${curso.lugar_link || 'No especificado'}</div>
                        <small class="text-muted">
                            ${curso.id_via_curso == 1 ? '<i class="fas fa-building"></i> Presencial' : 
                              curso.id_via_curso == 2 ? '<i class="fas fa-video"></i> Virtual' : 
                              '<i class="fas fa-blender"></i> Híbrido'}
                        </small>
                    </td>
                    <td class="text-center">
                        <span class="estado-badge ${badgeClass}">
                            ${estado}
                            ${!esFinalizado && fechaFin < new Date(Date.now() + 3 * 24 * 60 * 60 * 1000) ? 
                              ' <i class="fas fa-exclamation-triangle"></i>' : ''}
                        </span>
                    </td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-outline-primary btn-ver-curso" 
                                data-id="${curso.id_curso}" 
                                data-estado="${esFinalizado ? 'finalizado' : 'pendiente'}">
                            <i class="fas fa-eye me-1"></i> Ver
                        </button>
                    </td>
                </tr>`;
                    tbody.insertAdjacentHTML('beforeend', row);
                });

                // Actualizar contadores
                document.getElementById('count-pendientes').textContent = pendientesCount;
                document.getElementById('count-finalizados').textContent = finalizadosCount;
                document.getElementById('count-total').textContent = result.data.length;

                // Actualizar badge en el menú
                const badgeMenu = document.getElementById('notificaciones-count');
                if (badgeMenu) {
                    if (pendientesCount > 0) {
                        badgeMenu.textContent = pendientesCount;
                        badgeMenu.classList.remove('d-none');
                    } else {
                        badgeMenu.classList.add('d-none');
                    }
                }

                // Actualizar información de paginación
                if (info) {
                    info.textContent = `Mostrando ${result.data.length} de ${result.total || result.data.length} cursos`;
                }

                // Renderizar paginación si existe
                if (result.pagination && pagination) {
                    renderPaginationNotificaciones(result.pagination, search);
                }

                // Agregar event listeners a los botones
                agregarEventListenersNotificaciones();

            } else {
                tbody.innerHTML = `
            <tr>
                <td colspan="6" class="text-center text-muted py-5">
                    <i class="fas fa-bell-slash fa-2x mb-3 d-block"></i>
                    No tienes cursos asignados
                    ${search ? '<br><small class="text-info">Intenta con otros términos de búsqueda</small>' : ''}
                </td>
            </tr>`;

                // Resetear contadores
                document.getElementById('count-pendientes').textContent = '0';
                document.getElementById('count-finalizados').textContent = '0';
                document.getElementById('count-total').textContent = '0';

                // Ocultar badge del menú
                const badgeMenu = document.getElementById('notificaciones-count');
                if (badgeMenu) badgeMenu.classList.add('d-none');

                if (info) info.textContent = 'No se encontraron cursos';
                if (pagination) pagination.innerHTML = '';
            }

        } catch (error) {
            console.error('Error cargando notificaciones:', error);
            tbody.innerHTML = `
        <tr>
            <td colspan="6" class="text-danger text-center py-4">
                <i class="fas fa-exclamation-triangle me-2"></i>
                Error al cargar las notificaciones
            </td>
        </tr>`;
        }
    }

    // 3. PAGINACIÓN
    function renderPaginationNotificaciones(meta, search) {
        const ul = document.getElementById('notificaciones-pagination');
        if (!ul) return;

        ul.innerHTML = '';

        // Botón anterior
        if (meta.current_page > 1) {
            ul.innerHTML += `<li class="page-item">
            <button class="page-link" onclick="cambiarPaginaNotif(${meta.current_page - 1}, '${search}')">«</button>
        </li>`;
        }

        // Páginas
        const startPage = Math.max(1, meta.current_page - 2);
        const endPage = Math.min(meta.total_pages, meta.current_page + 2);

        for (let i = startPage; i <= endPage; i++) {
            const active = i === meta.current_page ? 'active' : '';
            ul.innerHTML += `<li class="page-item ${active}">
            <button class="page-link" onclick="cambiarPaginaNotif(${i}, '${search}')">${i}</button>
        </li>`;
        }

        // Botón siguiente
        if (meta.current_page < meta.total_pages) {
            ul.innerHTML += `<li class="page-item">
            <button class="page-link" onclick="cambiarPaginaNotif(${meta.current_page + 1}, '${search}')">»</button>
        </li>`;
        }
    }

    // 4. CAMBIAR PÁGINA
    function cambiarPaginaNotif(page, search) {
        notificacionesPage = page;
        cargarNotificaciones(page, search);
    }

    // 5. AGREGAR EVENT LISTENERS A BOTONES
    function agregarEventListenersNotificaciones() {
        document.querySelectorAll('.btn-ver-curso').forEach(btn => {
            btn.addEventListener('click', function() {
                const cursoId = this.dataset.id;
                const estado = this.dataset.estado;
                verDetalleCurso(cursoId, estado);
            });
        });
    }

    // 6. VER DETALLE DEL CURSO
    async function verDetalleCurso(idCurso, estado) {
        try {
            const response = await fetch(`oficialia.php?action=get_curso_detalle_notif&id=${idCurso}`);
            const result = await response.json();

            if (result.success) {
                const curso = result.curso;
                cursoDetalleActual = curso;

                // Formatear fechas
                const fechaInicio = curso.fecha_inicio ?
                    new Date(curso.fecha_inicio).toLocaleString('es-MX', {
                        weekday: 'long',
                        day: 'numeric',
                        month: 'long',
                        year: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    }) : 'No especificada';

                const fechaFin = curso.fecha_fin ?
                    new Date(curso.fecha_fin).toLocaleString('es-MX', {
                        weekday: 'long',
                        day: 'numeric',
                        month: 'long',
                        year: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    }) : 'No especificada';

                // Determinar si está vencido
                const hoy = new Date();
                const fin = new Date(curso.fecha_fin || curso.fecha_inicio);
                const esFinalizado = fin < hoy;

                let estadoHTML = '';
                if (esFinalizado) {
                    estadoHTML = `<span class="badge bg-success">Finalizado</span>`;
                } else if (fin < new Date(Date.now() + 3 * 24 * 60 * 60 * 1000)) {
                    estadoHTML = `<span class="badge bg-warning animate-pulse-subtle">Próximo a finalizar</span>`;
                } else {
                    estadoHTML = `<span class="badge bg-primary">En curso</span>`;
                }

                // Modalidad
                let modalidad = 'Presencial';
                if (curso.id_via_curso == 2) modalidad = 'Virtual';
                if (curso.id_via_curso == 3) modalidad = 'Híbrido';

                const modalBody = document.getElementById('detalle-curso-body');
                modalBody.innerHTML = `
            <div class="row">
                <div class="col-md-8">
                    <h5 class="fw-bold text-primary">${curso.area_solicita}</h5>
                    <p class="text-muted">${curso.descripcion_curso || 'Sin descripción detallada'}</p>
                </div>
                <div class="col-md-4 text-end">
                    ${estadoHTML}
                </div>
            </div>
            
            <hr>
            
            <div class="row g-3">
                <div class="col-md-6">
                    <h6 class="fw-bold"><i class="fas fa-chalkboard-teacher me-2 text-primary"></i>Ponente</h6>
                    <p class="mb-0">${curso.ponente || 'No especificado'}</p>
                </div>
                <div class="col-md-6">
                    <h6 class="fw-bold"><i class="fas fa-book me-2 text-primary"></i>Materia</h6>
                    <p class="mb-0">${curso.nombre_materia || 'General'}</p>
                </div>
                
                <div class="col-md-6">
                    <h6 class="fw-bold"><i class="fas fa-calendar-day me-2 text-primary"></i>Fecha de inicio</h6>
                    <p class="mb-0">${fechaInicio}</p>
                </div>
                <div class="col-md-6">
                    <h6 class="fw-bold"><i class="fas fa-calendar-check me-2 text-primary"></i>Fecha de término</h6>
                    <p class="mb-0">${fechaFin}</p>
                </div>
                
                <div class="col-md-6">
                    <h6 class="fw-bold"><i class="fas fa-map-marker-alt me-2 text-primary"></i>Lugar / Enlace</h6>
                    <p class="mb-0">${curso.lugar_link || 'No especificado'}</p>
                </div>
                <div class="col-md-6">
                    <h6 class="fw-bold"><i class="fas fa-laptop-house me-2 text-primary"></i>Modalidad</h6>
                    <p class="mb-0">${modalidad}</p>
                </div>
                
                <div class="col-12">
                    <h6 class="fw-bold"><i class="fas fa-info-circle me-2 text-primary"></i>Información adicional</h6>
                    <div class="alert alert-light border">
                        <small>
                            <i class="fas fa-user-check me-1"></i> <strong>Fecha de asignación:</strong> 
                            ${curso.fecha_asignacion ? new Date(curso.fecha_asignacion).toLocaleDateString('es-MX') : 'No registrada'}<br>
                            <i class="fas fa-envelope me-1"></i> <strong>Contacto:</strong> 
                            ${curso.correo_contacto || 'No especificado'}
                        </small>
                    </div>
                </div>
            </div>
            
            ${!esFinalizado ? `
            <div class="alert alert-warning mt-3">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>¡Atención!</strong> Este curso está activo. 
                ${fin < new Date(Date.now() + 3 * 24 * 60 * 60 * 1000) ? 
                  'Finaliza pronto, asegúrate de completarlo.' : 
                  'Recuerda asistir o completarlo según la modalidad.'}
            </div>` : ''}
            `;

                // Mostrar modal
                const modal = new bootstrap.Modal(document.getElementById('modalDetalleCursoNotif'));
                modal.show();

            } else {
                throw new Error(result.message || 'No se pudo cargar el detalle del curso');
            }
        } catch (error) {
            console.error('Error cargando detalle del curso:', error);
            Swal.fire('Error', 'No se pudo cargar la información del curso', 'error');
        }
    }

    // 7. MARCAR COMO VISTO (opcional - si quieres funcionalidad de "marcar como leído")
    async function marcarComoVisto() {
        if (!cursoDetalleActual) return;

        try {
            const response = await fetch('oficialia.php?action=marcar_curso_visto', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `id_curso=${cursoDetalleActual.id_curso}`
            });

            const result = await response.json();

            if (result.success) {
                // Cerrar modal y actualizar lista
                bootstrap.Modal.getInstance(document.getElementById('modalDetalleCursoNotif')).hide();
                cargarNotificaciones(notificacionesPage, notificacionesSearch);

                // Toast de confirmación
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2000
                });
                Toast.fire({
                    icon: 'success',
                    title: 'Marcado como visto'
                });
            } else {
                Swal.fire('Error', result.message || 'No se pudo marcar como visto', 'error');
            }
        } catch (error) {
            console.error('Error marcando como visto:', error);
            Swal.fire('Error', 'Error de conexión', 'error');
        }
    }

    // 8. MOSTRAR SECCIÓN DE NOTIFICACIONES
    function mostrarSeccionNotificaciones() {
        console.log('🎯 Mostrando sección de notificaciones');

        // Inicializar si no se ha hecho
        if (!notificacionesLoaded) {
            inicializarModuloNotificaciones();
        }

        // Cargar notificaciones si no están cargadas
        if (!notificacionesLoaded) {
            cargarNotificaciones(1, '');
            notificacionesLoaded = true;
        }
    }

    // 9. FUNCIÓN PARA VERIFICAR NOTIFICACIONES PENDIENTES (se puede llamar periódicamente)
    async function verificarNotificacionesPendientes() {
        try {
            const response = await fetch('oficialia.php?action=count_cursos_pendientes');
            const result = await response.json();

            if (result.success) {
                const badgeMenu = document.getElementById('notificaciones-count');
                if (badgeMenu) {
                    if (result.count > 0) {
                        badgeMenu.textContent = result.count;
                        badgeMenu.classList.remove('d-none');
                    } else {
                        badgeMenu.classList.add('d-none');
                    }
                }
            }
        } catch (error) {
            console.error('Error verificando notificaciones:', error);
        }
    }

    // Hacer funciones globales
    window.mostrarSeccionNotificaciones = mostrarSeccionNotificaciones;
    window.cambiarPaginaNotif = cambiarPaginaNotif;
    window.verDetalleCurso = verDetalleCurso;
    window.marcarComoVisto = marcarComoVisto;

    // Inicializar cuando el DOM esté listo
    document.addEventListener('DOMContentLoaded', function() {
        console.log('🔔 Módulo de notificaciones listo');
        inicializarModuloNotificaciones();

        // Verificar notificaciones pendientes cada 5 minutos
        setInterval(verificarNotificacionesPendientes, 300000);

        // Verificar al cargar la página
        setTimeout(verificarNotificacionesPendientes, 1000);
    });
</script>







<!-- CONFIGURACIÓN SECTION - CAMBIO DE CONTRASEÑA -->
<div id="configuracion-section" class="section d-none">
    <div class="card card-hover border-0 shadow-sm">
        <div class="card-body p-4">
            <div class="d-flex align-items-center mb-4">
                <div class="bg-primary rounded p-3 me-3">
                    <i class="fas fa-user-cog text-white fs-4"></i>
                </div>
                <div>
                    <h2 class="h3 fw-bold mb-1">Mi Cuenta</h2>
                    <p class="mb-0">Gestione su información personal y seguridad</p>
                </div>
            </div>

            <div class="row g-4">
                <!-- Columna izquierda - Información Personal -->
                <div class="col-lg-5 col-md-12">
                    <div class="card shadow border-0 h-100">
                        <div class="card-header card-header-fiscalia text-white py-3 text-center">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-id-card me-2"></i>Datos Personales</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="text-center mb-4">
                                <div class="profile-avatar mb-3">
                                    <i class="fas fa-user"></i>
                                </div>
                                <h5 class="fw-bold text-dark mb-1" id="user-fullname">
                                    <!-- JS llenará aquí -->
                                </h5>
                                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill" id="user-role">
                                    <!-- JS llenará aquí -->
                                </span>
                            </div>

                            <hr class="my-4 opacity-10">

                            <div class="mb-3">
                                <label class="form-label fw-bold text-secondary small text-uppercase">Nombre Completo</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-user text-white"></i></span>
                                    <input type="text" class="form-control bg-light border-0 fw-medium text-dark" id="user-complete-name" readonly>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-secondary small text-uppercase">Usuario / Correo</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-envelope text-white"></i></span>
                                    <input type="text" class="form-control bg-light border-0 fw-medium text-dark" id="user-email" readonly>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-secondary small text-uppercase">Número de Empleado</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-id-badge text-white"></i></span>
                                    <input type="text" class="form-control bg-light border-0 fw-medium text-dark" id="user-employee-number" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Columna derecha - Cambio de Contraseña -->
                <div class="col-lg-7 col-md-12">
                    <div class="card shadow border-0 h-100">
                        <div class="card-header bg-dark text-white py-3">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-shield-alt me-2"></i> Seguridad de la Cuenta</h5>
                        </div>
                        <div class="card-body p-4">
                            <!-- Alertas -->
                            <div id="password-alert" class="alert d-none">
                                <!-- JS mostrará mensajes aquí -->
                            </div>

                            <div class="alert alert-light border border-light-subtle shadow-sm mb-4 d-flex align-items-start">
                                <i class="fas fa-info-circle text-info fs-4 me-3 mt-1"></i>
                                <div>
                                    <h6 class="fw-bold text-dark mb-1">Actualizar Contraseña</h6>
                                    <p class="mb-0 small text-muted">
                                        Por razones de seguridad, se recomienda cambiar su contraseña periódicamente.
                                        Asegúrese de usar una combinación segura de letras, números y caracteres especiales.
                                    </p>
                                </div>
                            </div>

                            <form id="form-cambio-password" method="POST">
                                <div class="mb-4">
                                    <label for="password_actual" class="form-label fw-bold">Contraseña Actual</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-key"></i></span>
                                        <input type="password" class="form-control" id="password_actual" name="password_actual"
                                            placeholder="Ingrese su contraseña actual" required>
                                        <button type="button" class="btn btn-outline-secondary toggle-password" data-target="password_actual">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label for="password_nuevo" class="form-label fw-bold">Nueva Contraseña</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                            <input type="password" class="form-control" id="password_nuevo" name="password_nuevo"
                                                placeholder="Mínimo 8 caracteres" required minlength="8">
                                            <button type="button" class="btn btn-outline-secondary toggle-password" data-target="password_nuevo">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                        <div class="form-text">
                                            <small>Incluya mayúsculas, minúsculas, números y símbolos</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="password_confirmar" class="form-label fw-bold">Confirmar Nueva</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-check-circle"></i></span>
                                            <input type="password" class="form-control" id="password_confirmar" name="password_confirmar"
                                                placeholder="Repita la nueva contraseña" required>
                                            <button type="button" class="btn btn-outline-secondary toggle-password" data-target="password_confirmar">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                        <div class="form-text">
                                            <small>Las contraseñas deben coincidir</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <button type="button" class="btn btn-outline-secondary me-3" onclick="limpiarFormularioPassword()">
                                        <i class="fas fa-times me-2"></i> Cancelar
                                    </button>
                                    <button type="submit" class="btn btn-primary px-4 py-2">
                                        <i class="fas fa-save me-2"></i> Actualizar Contraseña
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // ==========================================
    // MÓDULO: CONFIGURACIÓN - CAMBIO DE CONTRASEÑA
    // ==========================================

    // 1. INICIALIZAR MÓDULO DE CONFIGURACIÓN
    function inicializarModuloConfiguracion() {
        console.log('🔧 Inicializando módulo de configuración...');

        // Cargar datos del usuario
        cargarDatosUsuario();

        // Event listeners
        const formPassword = document.getElementById('form-cambio-password');
        if (formPassword) {
            formPassword.addEventListener('submit', manejarCambioPassword);

            // Validación en tiempo real para coincidencia de contraseñas
            const passwordNuevo = document.getElementById('password_nuevo');
            const passwordConfirmar = document.getElementById('password_confirmar');

            if (passwordNuevo && passwordConfirmar) {
                passwordConfirmar.addEventListener('input', validarCoincidenciaPasswords);
            }
        }

        // Botones para mostrar/ocultar contraseña
        document.querySelectorAll('.toggle-password').forEach(btn => {
            btn.addEventListener('click', function() {
                const targetId = this.getAttribute('data-target');
                const input = document.getElementById(targetId);
                if (input) {
                    const type = input.type === 'password' ? 'text' : 'password';
                    input.type = type;
                    this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
                }
            });
        });

        console.log('✅ Módulo de configuración inicializado');
    }

    // 2. CARGAR DATOS DEL USUARIO
    // 2. CARGAR DATOS DEL USUARIO (VERSIÓN ACTUALIZADA)
    async function cargarDatosUsuario() {
        try {
            console.log('🔍 Iniciando carga de datos del usuario...');

            const response = await fetch('oficialia.php?action=get_user_data');
            console.log('📡 Respuesta recibida:', response);

            const result = await response.json();
            console.log('📊 Datos del usuario:', result);

            if (result.success) {
                const user = result.data;
                console.log('👤 Usuario encontrado:', user);

                // Actualizar interfaz
                const fullName = `${user.nombres} ${user.apellido_paterno}`;
                console.log('🔄 Actualizando nombre:', fullName);

                document.getElementById('user-fullname').textContent = fullName;
                document.getElementById('user-complete-name').value = `${user.nombres} ${user.apellido_paterno} ${user.apellido_materno || ''}`.trim();
                document.getElementById('user-email').value = user.correo || 'N/A';

                // ⭐️ ACTUALIZADO: Usar num_empleado en lugar de id_personal
                document.getElementById('user-employee-number').value = user.num_empleado || 'N/A';

                // Rol del usuario
                let rolTexto = 'Usuario';
                if (user.rol_id === 3) rolTexto = 'Oficialía';
                else if (user.rol_id === 2) rolTexto = 'Perito';
                else if (user.rol_id === 4) rolTexto = 'Bodega';
                else if (user.rol_id === 1) rolTexto = 'Administrador';

                console.log('🎭 Rol detectado:', rolTexto);
                document.getElementById('user-role').textContent = rolTexto;

                console.log('✅ Datos del usuario cargados correctamente');

            } else {
                console.error('❌ Error cargando datos del usuario:', result.message);
                mostrarAlerta('Error al cargar datos del usuario: ' + result.message, 'error');
            }
        } catch (error) {
            console.error('❌ Error cargando datos del usuario:', error);
            mostrarAlerta('Error de conexión al cargar datos: ' + error.message, 'error');
        }
    }

    // Función auxiliar para cargar datos del usuario directamente
    function cargarDatosUsuarioDirecto() {
        console.log('🔄 Cargando datos de usuario de forma directa...');

        // Intentar cargar datos via AJAX
        fetch('oficialia.php?action=get_user_data')
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    const user = result.data;
                    console.log('👤 Usuario cargado:', user);

                    // Actualizar interfaz
                    if (document.getElementById('user-fullname')) {
                        document.getElementById('user-fullname').textContent = `${user.nombres} ${user.apellido_paterno}`;
                    }
                    if (document.getElementById('user-complete-name')) {
                        document.getElementById('user-complete-name').value = `${user.nombres} ${user.apellido_paterno} ${user.apellido_materno || ''}`.trim();
                    }
                    if (document.getElementById('user-email')) {
                        document.getElementById('user-email').value = user.correo || 'N/A';
                    }
                    if (document.getElementById('user-employee-number')) {
                        document.getElementById('user-employee-number').value = user.num_empleado || 'N/A';
                    }

                    // Rol del usuario
                    if (document.getElementById('user-role')) {
                        let rolTexto = 'Usuario';
                        if (user.rol_id === 3) rolTexto = 'Oficialía';
                        else if (user.rol_id === 2) rolTexto = 'Perito';
                        else if (user.rol_id === 4) rolTexto = 'Bodega';
                        else if (user.rol_id === 1) rolTexto = 'Administrador';

                        document.getElementById('user-role').textContent = rolTexto;
                    }

                    console.log('✅ Datos de usuario cargados correctamente');
                } else {
                    console.error('❌ Error en respuesta:', result.message);
                }
            })
            .catch(error => {
                console.error('❌ Error cargando datos:', error);
            });
    }

    // 3. VALIDAR COINCIDENCIA DE CONTRASEÑAS EN TIEMPO REAL
    function validarCoincidenciaPasswords() {
        const nuevaPassword = document.getElementById('password_nuevo').value;
        const confirmarPassword = document.getElementById('password_confirmar').value;
        const confirmarInput = document.getElementById('password_confirmar');

        if (confirmarPassword && nuevaPassword !== confirmarPassword) {
            confirmarInput.classList.add('is-invalid');
            confirmarInput.classList.remove('is-valid');
        } else if (confirmarPassword && nuevaPassword === confirmarPassword) {
            confirmarInput.classList.remove('is-invalid');
            confirmarInput.classList.add('is-valid');
        } else {
            confirmarInput.classList.remove('is-invalid', 'is-valid');
        }
    }

    // 4. MANEJAR CAMBIO DE CONTRASEÑA - VERSIÓN FINAL (CON FORZADO)
    async function manejarCambioPassword(e) {
        e.preventDefault();

        const form = e.target;
        const formData = new FormData(form);

        // Obtener valores
        const passwordActual = document.getElementById('password_actual').value.trim();
        const nuevaPassword = document.getElementById('password_nuevo').value;
        const confirmarPassword = document.getElementById('password_confirmar').value;

        // Validaciones rápidas en cliente
        if (!passwordActual || !nuevaPassword || !confirmarPassword) {
            mostrarAlerta('Todos los campos son obligatorios', 'error');
            return;
        }

        if (nuevaPassword !== confirmarPassword) {
            mostrarAlerta('Las contraseñas nuevas no coinciden', 'error');
            return;
        }

        if (nuevaPassword.length < 8) {
            mostrarAlerta('La nueva contraseña debe tener al menos 8 caracteres', 'error');
            return;
        }

        if (passwordActual === nuevaPassword) {
            mostrarAlerta('La nueva contraseña debe ser diferente a la actual', 'error');
            return;
        }

        // Botón loading
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Actualizando contraseña...';

        try {
            formData.append('action', 'cambiar_password');

            const response = await fetch('oficialia.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                // ÉXITO
                form.reset();
                document.getElementById('password_confirmar').classList.remove('is-valid');

                // ¿Fue un cambio forzado por recuperación?
                const fueForzado = window.FORZAR_CAMBIO_PASSWORD === true;

                if (fueForzado) {
                    // NO cerrar sesión → solo recargar para desbloquear todo
                    Swal.fire({
                        icon: 'success',
                        title: '¡Contraseña actualizada!',
                        html: `
                        <p>Tu contraseña ha sido cambiada correctamente.</p>
                        <strong>El sistema se recargará para darte acceso completo.</strong>
                    `,
                        timer: 4000,
                        timerProgressBar: true,
                        allowOutsideClick: false,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload(); // ← Quita bloqueo visual y permite usar todo
                    });

                    mostrarAlerta('Acceso completo activado', 'success');
                } else {
                    // Cambio voluntario → cerrar sesión por seguridad (opcional, pero recomendado)
                    Swal.fire({
                        icon: 'success',
                        title: '¡Perfecto!',
                        text: 'Tu contraseña ha sido actualizada. Por seguridad, cierra sesión en todos los dispositivos.',
                        timer: 5000,
                        timerProgressBar: true,
                        allowOutsideClick: false,
                        showConfirmButton: true,
                        confirmButtonText: 'Cerrar sesión ahora'
                    }).then(() => {
                        window.location.href = 'index.php?controller=login&action=logout';
                    });

                    mostrarAlerta('Contraseña cambiada correctamente', 'success');
                }

            } else {
                throw new Error(result.message || 'Error desconocido del servidor');
            }

        } catch (error) {
            console.error('Error:', error);
            mostrarAlerta(error.message || 'Error al conectar con el servidor', 'error');
        } finally {
            // Restaurar botón
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    }

    // 5. MOSTRAR ALERTAS
    function mostrarAlerta(mensaje, tipo) {
        const alertDiv = document.getElementById('password-alert');

        // Remover clases anteriores
        alertDiv.className = 'alert alert-dismissible fade show';

        if (tipo === 'success') {
            alertDiv.classList.add('alert-success-custom');
        } else {
            alertDiv.classList.add('alert-danger-custom');
        }

        alertDiv.innerHTML = `
        <div class="d-flex align-items-center">
            <i class="fas ${tipo === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'} me-3 fs-4"></i>
            <div class="flex-grow-1">${mensaje}</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;

        alertDiv.classList.remove('d-none');

        // Auto-ocultar después de 5 segundos para éxito
        if (tipo === 'success') {
            setTimeout(() => {
                if (!alertDiv.classList.contains('d-none')) {
                    alertDiv.classList.add('d-none');
                }
            }, 5000);
        }
    }

    // 6. LIMPIAR FORMULARIO
    function limpiarFormularioPassword() {
        const form = document.getElementById('form-cambio-password');
        if (form) {
            form.reset();
            // Limpiar clases de validación
            document.getElementById('password_confirmar').classList.remove('is-invalid', 'is-valid');
        }
        document.getElementById('password-alert').classList.add('d-none');
    }

    // 7. MOSTRAR SECCIÓN DE CONFIGURACIÓN
    function mostrarSeccionConfiguracion() {
        console.log('🎯 Mostrando sección de configuración');
        inicializarModuloConfiguracion();
    }

    // Hacer funciones globales
    window.mostrarSeccionConfiguracion = mostrarSeccionConfiguracion;
    window.limpiarFormularioPassword = limpiarFormularioPassword;

    // Inicializar cuando el DOM esté listo
    document.addEventListener('DOMContentLoaded', function() {
        console.log('🔐 Módulo de configuración listo');
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        console.log('SIGEP Oficialía - Sistema inicializado');

        // Inicialización de Bootstrap 5 Modal
        if (typeof bootstrap === 'undefined') {
            console.error("Bootstrap 5 no está cargado.");
        }

        // ============================================================
        // 1. MAPEO DE ELEMENTOS DOM
        // ============================================================
        const ELEMENTS = {
            tipoExpediente: document.getElementById('tipo-expediente'),
            agenciaSelect: document.getElementById('agencia'),
            autoridadSelect: document.getElementById('autoridad'),
            labelExpediente: document.getElementById('label-expediente'),
            inputCarpeta: document.getElementById('carpeta'),
            nomenclaturaDisplay: document.getElementById('nomenclatura-display'),
            form: document.getElementById('oficioForm'),
            btnRegistrar: document.getElementById('btn-registrar'),
            btnBuscarCarpeta: document.getElementById('btn-buscar-carpeta'),
            infoCarpetaExistente: document.getElementById('info-carpeta-existente'),
            asignacionContainer: document.getElementById('asignacion-peritos-container'),
            registroFormContainer: document.getElementById('registro-form-container'),
            solicitudIdCasoInput: document.getElementById('solicitud-id-caso-input'),
            casoNomenclaturaDisplay: document.getElementById('caso-nomenclatura-display'),
            materiasWrapper: document.getElementById('materias-wrapper'),
            materiaSelect: document.getElementById('materia-select'),
            btnAddMateria: document.getElementById('btn-add-materia'),
            solicitudForm: document.getElementById('solicitudForm'),
            // Nuevos elementos (Autoridad Externa)
            radioInterna: document.getElementById('auth_interna'),
            radioExterna: document.getElementById('auth_externa'),
            inputTipoAuth: document.getElementById('id_tipo_autoridad_input'),
            btnAddExterna: document.getElementById('btn-add-auth-externa'),
            userRegionInput: document.getElementById('user-region'),
            // Modal y Formulario Modal
            modalNuevaAuth: document.getElementById('modalNuevaAutoridad'),
            formNuevaAuth: document.getElementById('formNuevaAutoridad'),
            btnSaveNewAuth: document.getElementById('btn-save-new-auth'),
            modalIdRegion: document.getElementById('modal_id_region')
        };

        // Validar formulario principal
        if (!ELEMENTS.form) {
            console.error("Error crítico: No se encontró el formulario principal 'oficioForm'.");
            return;
        }

        // Inicializar instancia del modal de Bootstrap si el elemento existe
        const bsModalNuevaAuth = ELEMENTS.modalNuevaAuth ? new bootstrap.Modal(ELEMENTS.modalNuevaAuth) : null;

        // Variables de Estado
        let MODO_AUTORIDAD = 1; // 1 = Interna, 2 = Externa
        let materiasRequeridas = [];
        let idCasoGlobal = null;
        let esCasoExistente = false;
        const userRegionVal = ELEMENTS.userRegionInput ? ELEMENTS.userRegionInput.value : '1';

        // ============================================================
        // 2. FUNCIONES DE LÓGICA (Definidas antes de usarse)
        // ============================================================

        /**
         * Carga Autoridades INTERNAS (Por Agencia)
         */
        async function loadAutoridades(agenciaId) {
            // Si estamos en modo externa, NO tocar el select
            if (MODO_AUTORIDAD === 2) return;

            if (!ELEMENTS.autoridadSelect) return;

            ELEMENTS.autoridadSelect.innerHTML = '<option value="" disabled selected>Cargando internas...</option>';
            ELEMENTS.autoridadSelect.disabled = true;

            if (!agenciaId) {
                ELEMENTS.autoridadSelect.innerHTML = '<option value="" disabled selected>Seleccione Agencia primero</option>';
                return;
            }

            try {
                const response = await fetch(`oficialia.php?action=get_autoridades_by_agencia&id_agencia=${agenciaId}`);
                const result = await response.json();

                ELEMENTS.autoridadSelect.innerHTML = '<option value="" disabled selected>Seleccionar autoridad</option>';
                ELEMENTS.autoridadSelect.disabled = false;

                if (result.success && result.data.length > 0) {
                    result.data.forEach(autoridad => {
                        let fullName = `${autoridad.nombres} ${autoridad.apellido_paterno || ''} ${autoridad.apellido_materno || ''}`.trim();
                        if (autoridad.cargo) fullName += ` (${autoridad.cargo})`;

                        const option = document.createElement('option');
                        option.value = autoridad.id_autoridad;
                        option.textContent = fullName.toUpperCase();
                        ELEMENTS.autoridadSelect.appendChild(option);
                    });
                } else {
                    ELEMENTS.autoridadSelect.innerHTML = '<option value="" disabled selected>No hay autoridades internas activas</option>';
                }
            } catch (error) {
                console.error('Error cargando internas:', error);
                ELEMENTS.autoridadSelect.innerHTML = '<option value="" disabled selected>Error al cargar</option>';
            }
        }

        /**
         * Carga Autoridades EXTERNAS (Por Región)
         */

        async function loadAutoridadesExternas(regionId) {
            if (!ELEMENTS.autoridadSelect) return;

            ELEMENTS.autoridadSelect.innerHTML = '<option value="" disabled selected>Cargando externas...</option>';
            ELEMENTS.autoridadSelect.disabled = true;

            try {
                const response = await fetch(`oficialia.php?action=get_autoridades_externas&id_region=${regionId}`);
                const result = await response.json();

                ELEMENTS.autoridadSelect.innerHTML = '<option value="" disabled selected>Seleccionar Autoridad Externa</option>';

                if (result.success && result.data && result.data.length > 0) {
                    ELEMENTS.autoridadSelect.disabled = false;

                    result.data.forEach(auth => {
                        // Usar nombre_completo que ya viene armado
                        const nombre = auth.nombre_completo || 'Sin nombre';
                        const cargo = auth.cargo_e_institucion ? ` (${auth.cargo_e_institucion})` : '';

                        const option = document.createElement('option');
                        option.value = auth.id_autoridad;
                        option.textContent = (nombre + cargo).trim().toUpperCase();
                        ELEMENTS.autoridadSelect.appendChild(option);
                    });
                } else {
                    ELEMENTS.autoridadSelect.innerHTML = '<option value="" disabled selected>No hay autoridades externas registradas</option>';
                    ELEMENTS.autoridadSelect.disabled = false;
                }
            } catch (error) {
                console.error('Error cargando externas:', error);
                ELEMENTS.autoridadSelect.innerHTML = '<option value="" disabled selected>Error al cargar</option>';
            }
        }

        /**
         * Lógica del Switch Interna/Externa (MEJORADA VISUALMENTE)
         */
        function toggleTipoAutoridad() {
            // Referencia al contenedor visual de la agencia
            const agenciaContainer = document.getElementById('agencia-container');

            // 1. Detectar modo
            if (ELEMENTS.radioInterna && ELEMENTS.radioInterna.checked) MODO_AUTORIDAD = 1;
            if (ELEMENTS.radioExterna && ELEMENTS.radioExterna.checked) MODO_AUTORIDAD = 2;

            // 2. Actualizar input hidden
            if (ELEMENTS.inputTipoAuth) ELEMENTS.inputTipoAuth.value = MODO_AUTORIDAD;

            // 3. Resetear Select de Autoridades
            if (ELEMENTS.autoridadSelect) {
                ELEMENTS.autoridadSelect.innerHTML = '<option value="" disabled selected>Cargando...</option>';
                ELEMENTS.autoridadSelect.disabled = true;
            }

            if (MODO_AUTORIDAD === 1) {
                // === MODO INTERNA ===

                // A. Mostrar visualmente el campo Agencia
                if (agenciaContainer) agenciaContainer.classList.remove('d-none');

                // B. Habilitar lógica del select (Agencia OBLIGATORIA)
                if (ELEMENTS.agenciaSelect) {
                    ELEMENTS.agenciaSelect.disabled = false;
                    ELEMENTS.agenciaSelect.required = true;
                }

                // C. Ocultar botón de agregar externa
                if (ELEMENTS.btnAddExterna) ELEMENTS.btnAddExterna.classList.add('d-none');

                // D. Cargar autoridades internas si hay agencia seleccionada
                const agenciaId = ELEMENTS.agenciaSelect ? ELEMENTS.agenciaSelect.value : null;
                if (agenciaId) {
                    loadAutoridades(agenciaId);
                } else {
                    if (ELEMENTS.autoridadSelect) {
                        ELEMENTS.autoridadSelect.innerHTML = '<option value="" disabled selected>Seleccione Agencia primero</option>';
                    }
                }

            } else {
                // === MODO EXTERNA ===

                // A. Ocultar visualmente el campo Agencia
                if (agenciaContainer) agenciaContainer.classList.add('d-none');

                // B. Deshabilitar select (Agencia NO OBLIGATORIA) y limpiar valor
                if (ELEMENTS.agenciaSelect) {
                    ELEMENTS.agenciaSelect.disabled = true;
                    ELEMENTS.agenciaSelect.required = false;
                    ELEMENTS.agenciaSelect.value = ""; // Limpiar selección para evitar envíos erróneos
                }

                // C. Mostrar botón de agregar externa
                if (ELEMENTS.btnAddExterna) ELEMENTS.btnAddExterna.classList.remove('d-none');

                // D. Cargar lista de autoridades externas
                loadAutoridadesExternas(userRegionVal);
            }
        }

        /**
         * Lógica de Folio Dinámico
         */
        async function cargarProximoFolio() {
            try {
                const response = await fetch(`oficialia.php?action=get_proximo_folio&id_region=${userRegionVal}`);
                const result = await response.json();

                if (result.success) {
                    const folioInput = document.getElementById('folio');
                    if (folioInput) {
                        folioInput.value = result.proximo_folio;
                        folioInput.classList.add('bg-light');
                        console.log(`Folio cargado: ${result.proximo_folio}`);
                    }
                }
            } catch (error) {
                console.error('Error al cargar próximo folio:', error);
            }
        }

        function resetFolioField() {
            const folioInput = document.getElementById('folio');
            if (folioInput) {
                folioInput.value = '';
                folioInput.readOnly = true;
                folioInput.placeholder = 'Cargando...';
                cargarProximoFolio();
            }
        }

        // Lógica de UI del Expediente
        window.updateExpediente = function() {
            if (!ELEMENTS.tipoExpediente || !ELEMENTS.agenciaSelect) return;

            const tipoOption = ELEMENTS.tipoExpediente.options[ELEMENTS.tipoExpediente.selectedIndex];
            const agenciaOption = ELEMENTS.agenciaSelect.options[ELEMENTS.agenciaSelect.selectedIndex];
            const clave = agenciaOption?.dataset.clave || '';
            const tipoTexto = (tipoOption?.textContent || '').trim().toUpperCase();

            let labelText = 'CARPETA DE INVESTIGACIÓN';
            if (tipoTexto.includes('AVERIGUACIÓN') || tipoTexto.includes('AV. PREVIA')) labelText = 'AV. PREVIA';
            if (ELEMENTS.labelExpediente) ELEMENTS.labelExpediente.textContent = `${labelText} *`;

            if (clave && tipoOption?.value && ELEMENTS.inputCarpeta) {
                const current = ELEMENTS.inputCarpeta.value.trim();
                if (current === '' || !current.startsWith(clave)) {
                    ELEMENTS.inputCarpeta.value = clave;
                }
                ELEMENTS.inputCarpeta.placeholder = `${clave}/[NÚMERO]/${new Date().getFullYear()}`;
            }
        };

        // Lógica de Reset
        window.resetOficioForm = function() {
            Swal.fire({
                title: '¿Limpiar?',
                text: 'Se perderán los datos.',
                icon: 'warning',
                showCancelButton: true
            }).then(result => {
                if (result.isConfirmed && ELEMENTS.form) {
                    ELEMENTS.form.reset();
                    ELEMENTS.form.classList.remove('was-validated');

                    if (ELEMENTS.radioInterna) {
                        ELEMENTS.radioInterna.checked = true;
                        toggleTipoAutoridad();
                    }
                    esCasoExistente = false;
                    if (ELEMENTS.infoCarpetaExistente) ELEMENTS.infoCarpetaExistente.style.display = 'none';
                    if (ELEMENTS.btnRegistrar) ELEMENTS.btnRegistrar.innerHTML = '<i class="fas fa-save me-2"></i>REGISTRAR NUEVO CASO';

                    resetFolioField();
                    window.updateExpediente();
                }
            });
        };

        // Funciones Auxiliares
        function showMessage(title, msg, icon = 'info') {
            const body = document.getElementById('msgModalBody');
            if (body) body.innerHTML = msg;
            const modalEl = document.getElementById('msgModal');
            if (modalEl) {
                const m = new bootstrap.Modal(modalEl);
                m.show();
            }
        }

        // ============================================================
        // 3. EVENT LISTENERS (AQUÍ ESTABA EL ERROR, AHORA CORREGIDO)
        // ============================================================

        // Usamos ELEMENTS.radioInterna en vez de radioInterna
        ELEMENTS.radioInterna?.addEventListener('change', toggleTipoAutoridad);
        ELEMENTS.radioExterna?.addEventListener('change', toggleTipoAutoridad);

        ELEMENTS.agenciaSelect?.addEventListener('change', function() {
            window.updateExpediente();
            if (MODO_AUTORIDAD === 1) {
                loadAutoridades(this.value);
            }
        });

        ELEMENTS.tipoExpediente?.addEventListener('change', window.updateExpediente);

        // Modal Nueva Autoridad
        ELEMENTS.btnAddExterna?.addEventListener('click', () => {
            if (ELEMENTS.modalIdRegion) ELEMENTS.modalIdRegion.value = userRegionVal;
            if (ELEMENTS.formNuevaAuth) ELEMENTS.formNuevaAuth.reset();
            bsModalNuevaAuth?.show();
        });

        ELEMENTS.btnSaveNewAuth?.addEventListener('click', async () => {
            const form = ELEMENTS.formNuevaAuth;
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            const btn = ELEMENTS.btnSaveNewAuth;
            const originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';

            try {
                const formData = new FormData(form);
                const response = await fetch('oficialia.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();

                if (result.success) {
                    bsModalNuevaAuth?.hide();
                    Swal.fire({
                        icon: 'success',
                        title: 'Registrado',
                        showConfirmButton: false,
                        timer: 1500
                    });

                    await loadAutoridadesExternas(userRegionVal);
                    if (ELEMENTS.autoridadSelect) ELEMENTS.autoridadSelect.value = result.id_autoridad;
                } else {
                    Swal.fire('Error', result.message, 'error');
                }
            } catch (e) {
                console.error(e);
                Swal.fire('Error', 'Error de conexión', 'error');
            } finally {
                btn.disabled = false;
                btn.innerHTML = originalText;
            }
        });

        // BÚSQUEDA DE CARPETA - 100% CORRECTO PARA INTERNA Y EXTERNA
        ELEMENTS.btnBuscarCarpeta?.addEventListener('click', async function() {
            const expedienteNum = ELEMENTS.inputCarpeta.value.trim();

            // Siempre debe tener número de carpeta
            if (!expedienteNum) {
                showMessage('Faltan Datos', 'Por favor ingrese el número de carpeta de investigación.', 'warning');
                return;
            }

            let idAgencia = null;
            let usarAgenciaEnBusqueda = false;

            if (MODO_AUTORIDAD === 1) {
                // === AUTORIDAD INTERNA → SÍ requiere agencia seleccionada
                idAgencia = ELEMENTS.agenciaSelect?.value;
                if (!idAgencia) {
                    showMessage('Faltan Datos', 'Debe seleccionar una Agencia para buscar la carpeta.', 'warning');
                    return;
                }
                usarAgenciaEnBusqueda = true;
            } else {
                // === AUTORIDAD EXTERNA → NO usa agencia NUNCA
                // No tocamos idAgencia, queda en null
                // No validamos agencia
                // No la enviamos en la URL
                usarAgenciaEnBusqueda = false;
                console.log('Autoridad externa: búsqueda sin filtro de agencia');
            }

            ELEMENTS.btnBuscarCarpeta.disabled = true;
            ELEMENTS.btnBuscarCarpeta.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Buscando...';

            try {
                // Construir URL dinámicamente según el tipo de autoridad
                let url = `oficialia.php?action=find_case_by_expediente&expediente_num=${encodeURIComponent(expedienteNum)}`;
                if (usarAgenciaEnBusqueda) {
                    url += `&id_agencia=${idAgencia}`;
                }

                const response = await fetch(url);
                const result = await response.json();

                if (result.success && result.found) {
                    const caso = result.case_data;
                    esCasoExistente = true;
                    idCasoGlobal = caso.id_caso;

                    ELEMENTS.infoCarpetaExistente.style.display = 'block';
                    ELEMENTS.infoCarpetaExistente.innerHTML = `
                <div class="alert alert-info p-2 mb-0">
                    <strong>Carpeta encontrada:</strong> ${caso.nomenclatura}
                    <br><small class="text-muted">Registrada el ${new Date(caso.fecha_registro).toLocaleDateString()}</small>
                </div>`;

                    ELEMENTS.btnRegistrar.innerHTML = '<i class="fas fa-link me-2"></i>ASIGNAR A CARPETA EXISTENTE';

                    Swal.fire({
                        icon: 'success',
                        title: '¡Carpeta encontrada!',
                        text: 'Puedes asignar esta solicitud a la carpeta existente.',
                        timer: 2000,
                        showConfirmButton: false
                    });
                } else {
                    esCasoExistente = false;
                    ELEMENTS.infoCarpetaExistente.style.display = 'none';
                    ELEMENTS.btnRegistrar.innerHTML = '<i class="fas fa-save me-2"></i>REGISTRAR NUEVO CASO';

                    Swal.fire({
                        icon: 'info',
                        title: 'Carpeta no encontrada',
                        text: 'Se creará un nuevo caso con esta carpeta de investigación.',
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            } catch (error) {
                console.error('Error en búsqueda:', error);
                Swal.fire('Error', 'No se pudo conectar al servidor.', 'error');
            } finally {
                ELEMENTS.btnBuscarCarpeta.disabled = false;
                ELEMENTS.btnBuscarCarpeta.innerHTML = '<i class="fas fa-search me-2"></i>BUSCAR CARPETA EXISTENTE';
            }
        });

        // NUEVA FUNCIÓN PARA CARGAR EL FOLIO AL INICIO
        async function cargarProximoFolioInicial() {
            try {
                const userRegion = document.getElementById('user-region')?.value || '1';
                const response = await fetch(`oficialia.php?action=get_proximo_folio&id_region=${userRegion}`);
                const result = await response.json();

                if (result.success) {
                    // Auto-rellenar el campo folio inmediatamente - SOLO PREVISUALIZACIÓN
                    const folioInput = document.getElementById('folio');
                    if (folioInput) {
                        folioInput.value = result.proximo_folio;
                        folioInput.readOnly = true;
                        folioInput.classList.add('bg-light', 'text-dark');

                        // Cambiar placeholder para indicar que es previsualización
                        folioInput.placeholder = `Previsualización: ${result.proximo_folio}`;

                        // Mostrar mensaje informativo
                        console.log(`Folio previsualizado: ${result.proximo_folio}`);
                    }
                } else {
                    console.error('Error al cargar próximo folio:', result.message);
                    // Si falla, permitir ingreso manual como fallback
                    const folioInput = document.getElementById('folio');
                    if (folioInput) {
                        folioInput.readOnly = false;
                        folioInput.placeholder = 'Ingrese folio manualmente';
                        folioInput.classList.remove('bg-light');
                        showMessage('Advertencia', 'No se pudo cargar la previsualización del folio. Ingrese manualmente.', 'warning');
                    }
                }
            } catch (error) {
                console.error('Error al cargar próximo folio:', error);
                // Fallback: permitir ingreso manual
                const folioInput = document.getElementById('folio');
                if (folioInput) {
                    folioInput.readOnly = false;
                    folioInput.placeholder = 'Ingrese folio manualmente';
                    folioInput.classList.remove('bg-light');
                }
            }
        }

        // Agregar esta función al JavaScript
        function resetFolioField() {
            const folioInput = document.getElementById('folio');
            if (folioInput) {
                folioInput.value = '';
                folioInput.readOnly = true;
                folioInput.classList.add('bg-light', 'text-dark');
                folioInput.placeholder = 'Cargando previsualización...';

                // Recargar la previsualización al resetear
                cargarProximoFolioInicial();
            }
        }

        // Modificar la función resetPage
        window.resetPage = function() {
            idCasoGlobal = null;
            materiasRequeridas = [];
            esCasoExistente = false;
            renderMateriasRequeridas();

            if (ELEMENTS.form) {
                ELEMENTS.form.reset();
                ELEMENTS.form.classList.remove('was-validated');
            }

            ELEMENTS.infoCarpetaExistente.style.display = 'none';
            ELEMENTS.btnRegistrar.innerHTML = '<i class="fas fa-save me-2"></i>REGISTRAR NUEVO CASO';

            // Resetear y recargar el campo folio
            resetFolioField();

            updateExpediente();

            ELEMENTS.asignacionContainer.classList.add('d-none');
            ELEMENTS.registroFormContainer.classList.remove('d-none');

            if (ELEMENTS.nomenclaturaDisplay) {
                ELEMENTS.nomenclaturaDisplay.textContent = '[PENDIENTE]';
            }

            if (ELEMENTS.casoNomenclaturaDisplay) {
                ELEMENTS.casoNomenclaturaDisplay.textContent = '';
            }
        }


        // === MANEJO DE FORMULARIO OFICIO (MODIFICADO PARA CASOS EXISTENTES) ===
        if (ELEMENTS.form) {
            ELEMENTS.form.addEventListener('submit', async (e) => {
                e.preventDefault();

                if (!ELEMENTS.form.checkValidity()) {
                    ELEMENTS.form.classList.add('was-validated');
                    showMessage('Faltan Datos', 'Por favor complete todos los campos obligatorios.', 'warning');
                    return;
                }

                await handleFormSubmission();
            });
        }



        async function handleFormSubmission() {
            const originalHTML = ELEMENTS.btnRegistrar.innerHTML;

            ELEMENTS.btnRegistrar.disabled = true;
            ELEMENTS.btnRegistrar.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Procesando...';

            try {
                const formData = new FormData(ELEMENTS.form);

                // Si es caso existente, cambiamos la acción
                if (esCasoExistente) {
                    formData.set('action', 'register_solicitud_for_existing_case');
                    formData.append('id_caso_existente', idCasoGlobal);
                }

                const response = await fetch('oficialia.php', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    await handleSuccessResponse(result, esCasoExistente);
                } else {
                    Swal.fire('Error', result.message, 'error');
                }
            } catch (error) {
                console.error('Error al enviar el formulario:', error);
                Swal.fire('Error Crítico', 'Ocurrió un error de red o servidor.', 'error');
            } finally {
                ELEMENTS.btnRegistrar.disabled = false;
                ELEMENTS.btnRegistrar.innerHTML = originalHTML;
            }
        }

        // === MANEJO DE RESPUESTA EXITOSA (PARA AMBOS CASOS) ===
        async function handleSuccessResponse(result, esExistente = false) {
            if (esExistente) {
                await Swal.fire('¡Solicitud Asignada!', `Se asignó nueva solicitud a la carpeta existente. ID Solicitud: ${result.id_solicitud}`, 'success');
                idCasoGlobal = result.id_caso;
            } else {
                await Swal.fire('¡Caso Registrado!', `Nomenclatura: ${result.nomenclatura}<br>Folio: ${result.folio}`, 'success');
                idCasoGlobal = result.id_caso;
            }

            ELEMENTS.solicitudIdCasoInput.value = idCasoGlobal;
            ELEMENTS.casoNomenclaturaDisplay.textContent = result.nomenclatura || 'Caso Existente';

            ELEMENTS.registroFormContainer.classList.add('d-none');
            ELEMENTS.asignacionContainer.classList.remove('d-none');
        }

        // === FILTRADO DE PERITOS POR MATERIA ===
        ELEMENTS.materiaSelect?.addEventListener('change', async function() {
            const idMateria = this.value;
            const peritoSelect = document.getElementById('perito-select');

            // Limpiar y deshabilitar temporalmente
            peritoSelect.innerHTML = '<option value="" selected>Cargando peritos...</option>';
            peritoSelect.disabled = true;

            if (!idMateria) {
                peritoSelect.innerHTML = '<option value="" selected>Primero seleccione una materia</option>';
                peritoSelect.disabled = true;
                return;
            }

            try {
                const response = await fetch(`oficialia.php?action=get_peritos_by_materia&id_materia=${idMateria}`);
                const result = await response.json();

                peritoSelect.innerHTML = '<option value="" selected>Seleccionar perito (Opcional)</option>';

                if (result.success && result.data && result.data.length > 0) {
                    result.data.forEach(perito => {
                        const fullName = `${perito.nombres} ${perito.apellido_paterno || ''} ${perito.apellido_materno || ''}`.trim();
                        const option = document.createElement('option');
                        option.value = perito.id_personal;
                        option.textContent = fullName;
                        peritoSelect.appendChild(option);
                    });
                    peritoSelect.disabled = false;
                } else {
                    peritoSelect.innerHTML = '<option value="" selected>No hay peritos para esta materia</option>';
                    peritoSelect.disabled = false;
                }

            } catch (error) {
                console.error('Error al cargar peritos filtrados:', error);
                peritoSelect.innerHTML = '<option value="" selected>Error al cargar peritos</option>';
                peritoSelect.disabled = true;
            }
        });

        // === GESTIÓN DE MATERIAS (MANTENIDA) ===
        function renderMateriasRequeridas() {
            ELEMENTS.materiasWrapper.innerHTML = '';

            materiasRequeridas.forEach((materia, index) => {
                const materiaDiv = document.createElement('div');
                materiaDiv.classList.add('d-flex', 'align-items-start', 'mb-3', 'p-3', 'border', 'rounded', 'shadow-sm', 'bg-light');

                const peritoInfo = materia.id_perito_asignado ?
                    `<small class="text-success">Perito asignado: ${materia.nombre_perito_asignado}</small>` :
                    `<small class="text-muted">Sin perito asignado</small>`;

                materiaDiv.innerHTML = `
            <div class="flex-grow-1 me-3">
                <label class="form-label fw-semibold text-primary mb-1">
                    ${materia.nombre_materia} (<small>ID: ${materia.id_materia}</small>)
                </label>
                ${peritoInfo}
                <textarea class="form-control mt-2" rows="2" 
                    placeholder="Describa los requerimientos específicos para esta materia..."
                    data-id-materia="${materia.id_materia}">${materia.descripcion_requerida}</textarea>
            </div>
            <button type="button" class="btn btn-sm btn-danger mt-1 btn-remove-materia" data-index="${index}">
                <i class="fas fa-trash"></i>
            </button>
        `;

                ELEMENTS.materiasWrapper.appendChild(materiaDiv);
            });

            // Los event listeners se mantienen igual...
            document.querySelectorAll('.btn-remove-materia').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const index = parseInt(e.currentTarget.dataset.index);
                    materiasRequeridas.splice(index, 1);
                    renderMateriasRequeridas();
                });
            });

            document.querySelectorAll('#materias-wrapper textarea').forEach(textarea => {
                textarea.addEventListener('input', (e) => {
                    const idMateria = parseInt(e.target.dataset.idMateria);
                    const materia = materiasRequeridas.find(m => m.id_materia === idMateria);
                    if (materia) {
                        materia.descripcion_requerida = e.target.value.trim();
                    }
                });
            });
        }

        function addMateria() {
            const selectedOption = ELEMENTS.materiaSelect.options[ELEMENTS.materiaSelect.selectedIndex];
            const idMateria = selectedOption.value;
            const nombreMateria = selectedOption.textContent;

            const selectedPeritoOption = document.getElementById('perito-select').options[document.getElementById('perito-select').selectedIndex];
            const idPerito = selectedPeritoOption.value;
            const nombrePerito = selectedPeritoOption.textContent;

            if (!idMateria) {
                showMessage('Atención', 'Debe seleccionar una materia para añadir.', 'warning');
                return;
            }

            if (materiasRequeridas.some(m => m.id_materia == idMateria)) {
                showMessage('Atención', 'Esta materia ya fue añadida a la lista.', 'warning');
                return;
            }

            materiasRequeridas.push({
                id_materia: parseInt(idMateria),
                nombre_materia: nombreMateria,
                descripcion_requerida: '',
                id_perito_asignado: idPerito ? parseInt(idPerito) : null,
                nombre_perito_asignado: idPerito ? nombrePerito : null
            });

            ELEMENTS.materiaSelect.value = '';
            document.getElementById('perito-select').innerHTML = '<option value="" selected>Primero seleccione una materia</option>';
            document.getElementById('perito-select').disabled = true;

            renderMateriasRequeridas();
        }

        if (ELEMENTS.btnAddMateria) {
            ELEMENTS.btnAddMateria.addEventListener('click', addMateria);
        }

        // === MANEJO DE SOLICITUD DE PERITAJE ===
        if (ELEMENTS.solicitudForm) {
            ELEMENTS.solicitudForm.addEventListener('submit', async (e) => {
                e.preventDefault();

                if (materiasRequeridas.length === 0) {
                    showMessage('Error', 'Debe añadir al menos una materia para registrar la solicitud de peritaje.', 'error');
                    return;
                }

                await handleSolicitudSubmission();
            });
        }

        async function handleSolicitudSubmission() {
            const btnGuardar = document.getElementById('btn-guardar-solicitud');
            const originalHTML = btnGuardar.innerHTML;

            btnGuardar.disabled = true;
            btnGuardar.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Enviando solicitud...';

            try {
                const formData = new FormData();
                formData.append('action', 'register_solicitud');
                formData.append('id_caso', idCasoGlobal);
                formData.append('materias_requeridas', JSON.stringify(materiasRequeridas));

                // DEBUG: Ver qué se está enviando
                console.log('📤 Enviando materias con peritos:', materiasRequeridas);

                const response = await fetch('oficialia.php', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    await Swal.fire('¡Solicitud Creada!', `La Solicitud de Peritaje fue registrada con ID: ${result.id_solicitud}`, 'success');
                    resetPage();
                } else {
                    Swal.fire('Error en Solicitud', result.message, 'error');
                }
            } catch (error) {
                console.error('Error al enviar la solicitud:', error);
                Swal.fire('Error Crítico', 'Ocurrió un error de red o servidor al registrar la solicitud.', 'error');
            } finally {
                btnGuardar.disabled = false;
                btnGuardar.innerHTML = originalHTML;
            }
        }








        // Registrar dictamen desde Oficialía (PENDIENTE o EN PROCESO)
        // SOLICITUDES ABRIR MODAL DE REGISTRO (SIEMPRE ENCIMA)
        window.abrirRegistroOficialia = function(id_sol_materia) {
            document.getElementById('id_sol_materia_oculto').value = id_sol_materia;

            const modalElement = document.getElementById('modalRegistroOficialia');
            modalElement.style.zIndex = '2050';

            const modal = new bootstrap.Modal(modalElement, {
                backdrop: 'static'
            });
            modal.show();

            setTimeout(() => {
                const backdrops = document.querySelectorAll('.modal-backdrop');
                if (backdrops.length > 1) backdrops[0].style.opacity = '0.3';
            }, 100);
        };

        // GUARDAR DICTAMEN (ASYNC + ACTUALIZA EL MODAL DE DETALLES)
        document.getElementById('btnGuardarDictamenOficialia').addEventListener('click', async function() {
            const form = document.getElementById('formDictamenOficialia');
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            const formData = new FormData(form);
            const btn = this;
            const original = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = 'Guardando...';

            try {
                const response = await fetch('ajax/dictamenOficialia.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();

                // Después de guardar el dictamen (dentro del fetch success)
                if (data.success) {
                    // Cerrar modal
                    bootstrap.Modal.getInstance(document.getElementById('modalRegistroOficialia')).hide();

                    // Recargar solo las materias
                    fetch(`oficialia.php?action=get_detalles_solicitud&id_solicitud=${window.currentSolicitudId}`)
                        .then(r => r.json())
                        .then(res => {
                            if (res.success) {
                                document.getElementById('contenedor-materias').innerHTML =
                                    generarHTMLMateriasPeritos(res.data.materias);
                            }
                        });

                    Swal.fire('Éxito', 'Dictamen registrado correctamente', 'success');
                } else {
                    Swal.fire('Error', data.message, 'error');
                }
            } catch (e) {
                Swal.fire('Error', 'Error de conexión', 'error');
            } finally {
                btn.disabled = false;
                btn.innerHTML = original;
            }
        });

        // Descargar dictamen del perito (cuando ya está FINALIZADO)
        window.descargarDictamenPerito = function(id_sol_materia) {
            Swal.fire({
                title: 'Descargar Dictamen del Perito',
                text: 'Se abrirá el archivo entregado por el perito',
                icon: 'info',
                showCancelButton: true,
                confirmButtonText: 'Descargar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open(`ajax/descargar_dictamen_perito.php?id_sol_materia=${id_sol_materia}`, '_blank');
                }
            });
        };


        window.registrarEntregaFisica = function(id_sol_materia) {
            document.getElementById('id_sol_materia_entrega').value = id_sol_materia;

            const modal = new bootstrap.Modal(document.getElementById('modalEntregaFisica'), {
                backdrop: 'static',
                keyboard: false
            });
            modal.show();
        };

        document.getElementById('formEntregaFisica').addEventListener('submit', async function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const btn = this.querySelector('button[type="submit"]');
            const original = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = 'Registrando...';

            try {
                const response = await fetch('ajax/entregarDictamen.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();

                // CERRAR MODAL PRIMERO
                bootstrap.Modal.getInstance(document.getElementById('modalEntregaFisica')).hide();

                if (data.success) {
                    // RECARGAR MATERIAS
                    fetch(`oficialia.php?action=get_detalles_solicitud&id_solicitud=${window.currentSolicitudId}`)
                        .then(r => r.json())
                        .then(res => {
                            if (res.success) {
                                document.getElementById('contenedor-materias').innerHTML =
                                    generarHTMLMateriasPeritos(res.data.materias);
                            }
                        });

                    Swal.fire({
                        icon: 'success',
                        title: '¡Entrega Registrada!',
                        text: data.message,
                        timer: 2500,
                        showConfirmButton: false
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message
                    });
                }
            } catch (error) {
                bootstrap.Modal.getInstance(document.getElementById('modalEntregaFisica')).hide();
                Swal.fire('Error', 'Error de conexión', 'error');
            } finally {
                btn.disabled = false;
                btn.innerHTML = original;
            }
        });




        // ==========================================
        // AQUÍ VA TODO TU OTRO CÓDIGO (cargarSolicitudes, etc.)
        // ==========================================

        // ==========================================
        // LÓGICA DE SOLICITUDES (ASYNC, BÚSQUEDA Y PAGINACIÓN)
        // ==========================================

        let currentPage = 1;
        let currentSearch = '';
        let searchTimeout = null;
        let solicitudesLoaded = false;

        // Función de diagnóstico para verificar elementos del DOM
        function verificarElementosSolicitudes() {
            const elementos = {
                'solicitudes-tbody': document.getElementById('solicitudes-tbody'),
                'table-loader': document.getElementById('table-loader'),
                'pagination-info': document.getElementById('pagination-info'),
                'pagination-pages': document.getElementById('pagination-pages'),
                'search-solicitudes': document.getElementById('search-solicitudes'),
                'btn-refresh-solicitudes': document.getElementById('btn-refresh-solicitudes')
            };

            console.log('🔍 Diagnóstico de elementos de solicitudes:');
            Object.entries(elementos).forEach(([id, element]) => {
                console.log(`  ${id}: ${element ? '✅ Encontrado' : '❌ NO encontrado'}`);
            });

            return Object.values(elementos).every(el => el !== null);
        }

        // 1. Función Principal de Carga
        // 1. Función Principal de Carga - VERSIÓN MEJORADA CON DIAGNÓSTICO
        async function cargarSolicitudes(page = 1, search = '') {
            console.log('🚀 Iniciando carga de solicitudes...');

            // Ejecutar diagnóstico
            const elementosOk = verificarElementosSolicitudes();
            if (!elementosOk) {
                console.error('❌ Elementos críticos no encontrados, abortando carga');
                return;
            }

            const tbody = document.getElementById('solicitudes-tbody');
            const loader = document.getElementById('table-loader');
            const infoContainer = document.getElementById('pagination-info');
            const pagesContainer = document.getElementById('pagination-pages');

            // Mostrar loader
            if (loader) {
                loader.classList.remove('d-none');
                loader.classList.add('d-flex');
            }

            try {
                console.log(`📥 Cargando solicitudes - Página: ${page}, Búsqueda: "${search}"`);
                const url = `oficialia.php?action=get_solicitudes_ajax&page=${page}&search=${encodeURIComponent(search)}`;
                const response = await fetch(url);

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const result = await response.json();
                console.log('📊 Respuesta recibida:', result);

                if (result.success) {
                    renderTableRows(result.data);
                    renderPaginationSolicitudes(result.pagination);
                    console.log(`✅ ${result.data.length} solicitudes cargadas correctamente`);
                } else {
                    console.error('❌ Error en respuesta:', result.message);
                    tbody.innerHTML = `<tr><td colspan="7" class="text-center text-danger py-4">
                <i class="fas fa-exclamation-triangle me-2"></i>Error: ${result.message || 'Error desconocido'}
            </td></tr>`;

                    // Limpiar paginación en caso de error
                    if (infoContainer) infoContainer.textContent = 'Error al cargar datos';
                    if (pagesContainer) pagesContainer.innerHTML = '';
                }
            } catch (error) {
                console.error('❌ Error cargando solicitudes:', error);
                tbody.innerHTML = `<tr><td colspan="7" class="text-center text-danger py-4">
            <i class="fas fa-wifi me-2"></i>Error de conexión al servidor
        </td></tr>`;

                // Limpiar paginación en caso de error
                if (infoContainer) infoContainer.textContent = 'Error de conexión';
                if (pagesContainer) pagesContainer.innerHTML = '';
            } finally {
                // Ocultar loader
                if (loader) {
                    loader.classList.remove('d-flex');
                    loader.classList.add('d-none');
                }
            }
        }

        // 2. Renderizado de Filas (HTML Generation)
        // 2. Renderizado de Filas - VERSIÓN MEJORADA
        function renderTableRows(data) {
            const tbody = document.getElementById('solicitudes-tbody');
            if (!tbody) {
                console.error('❌ Elemento tbody no encontrado');
                return;
            }

            tbody.innerHTML = '';

            if (!data || data.length === 0) {
                tbody.innerHTML = `
            <tr>
                <td colspan="7" class="text-center py-5">
                    <i class="fas fa-inbox fa-2x text-muted mb-3"></i>
                    <p class="text-muted">No se encontraron solicitudes.</p>
                    <small class="text-info">Intenta con otros términos de búsqueda</small>
                </td>
            </tr>`;
                return;
            }

            data.forEach(sol => {
                // Lógica de estilos de estatus mejorada
                let badgeClass = 'estado-pendiente';
                const estatusUpper = (sol.estatus || '').toUpperCase();

                if (estatusUpper.includes('PROCESO')) badgeClass = 'estado-proceso';
                else if (estatusUpper.includes('FINALIZADO')) badgeClass = 'estado-finalizado';
                else if (estatusUpper.includes('CANCELADO')) badgeClass = 'estado-cancelado';
                else if (estatusUpper.includes('URGENTE')) badgeClass = 'estado-pendiente animate-pulse-subtle';

                const fecha = new Date(sol.fecha_solicitud).toLocaleDateString('es-MX', {
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                });

                const materiasHTML = sol.materias ?
                    `<span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25">${sol.materias}</span>` :
                    '<span class="text-muted small">Sin materias</span>';

                const peritosHTML = sol.peritos ?
                    `<span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">${sol.peritos}</span>` :
                    '<span class="text-muted small">Sin asignar</span>';

                const row = `
            <tr class="align-middle animate-fade-in">
                <td class="fw-medium">
                    <small class="text-primary">${sol.nomenclatura || 'N/A'}</small>
                </td>
                <td>
                    <strong>${sol.expediente_num || 'N/A'}</strong><br>
                    <small class="text-muted">Folio: ${sol.folio || 'N/A'}</small>
                </td>
                <td>${materiasHTML}</td>
                <td>${peritosHTML}</td>
                <td>
                    <span class="estado-badge ${badgeClass}">
                        ${sol.estatus || 'PENDIENTE'}
                    </span>
                </td>
                <td>
                    <small class="text-muted">${fecha}</small>
                </td>
                <td>
                    <button class="btn btn-sm btn-outline-primary btn-ver-solicitud" data-id="${sol.id_solicitud}">
                        <i class="fas fa-eye me-1"></i> Detalles
                    </button>
                </td>
            </tr>
        `;
                tbody.insertAdjacentHTML('beforeend', row);
            });
        }

        // 3. Renderizado de Paginación - VERSIÓN CORREGIDA Y ROBUSTA
        function renderPaginationSolicitudes(meta) {
            console.log('🔄 Renderizando paginación con meta:', meta);

            const pagesContainer = document.getElementById('pagination-pages');
            const infoContainer = document.getElementById('pagination-info');

            // Verificar que los elementos existen antes de manipularlos
            if (!pagesContainer) {
                console.error('❌ Elemento pagination-pages no encontrado en el DOM');
                // Intentar encontrar el elemento de otra manera
                const container = document.querySelector('#pagination-container ul');
                if (container) {
                    console.log('✅ Elemento encontrado mediante querySelector');
                    pagesContainer = container;
                } else {
                    console.error('❌ No se pudo encontrar el contenedor de paginación');
                    return;
                }
            }

            if (!infoContainer) {
                console.error('❌ Elemento pagination-info no encontrado en el DOM');
                return;
            }

            try {
                // Actualizar información de paginación
                infoContainer.textContent = `Mostrando página ${meta.current_page} de ${meta.total_pages} (Total: ${meta.total_records})`;

                // Limpiar paginación anterior
                pagesContainer.innerHTML = '';

                // Botón Anterior
                if (meta.current_page > 1) {
                    const prevButton = document.createElement('li');
                    prevButton.className = 'page-item';
                    prevButton.innerHTML = `<button class="page-link" onclick="changePage(${meta.current_page - 1})">&laquo;</button>`;
                    pagesContainer.appendChild(prevButton);
                }

                // Páginas (mostrar rango alrededor de la actual)
                let start = Math.max(1, meta.current_page - 2);
                let end = Math.min(meta.total_pages, meta.current_page + 2);

                for (let i = start; i <= end; i++) {
                    const pageItem = document.createElement('li');
                    const active = i === meta.current_page ? 'active' : '';
                    pageItem.className = `page-item ${active}`;
                    pageItem.innerHTML = `<button class="page-link" onclick="changePage(${i})">${i}</button>`;
                    pagesContainer.appendChild(pageItem);
                }

                // Botón Siguiente
                if (meta.current_page < meta.total_pages) {
                    const nextButton = document.createElement('li');
                    nextButton.className = 'page-item';
                    nextButton.innerHTML = `<button class="page-link" onclick="changePage(${meta.current_page + 1})">&raquo;</button>`;
                    pagesContainer.appendChild(nextButton);
                }

                console.log('✅ Paginación renderizada correctamente');
            } catch (error) {
                console.error('❌ Error al renderizar paginación:', error);
            }
        }

        // Helpers Globales para Paginación
        window.changePage = function(page) {
            currentPage = page;
            cargarSolicitudes(currentPage, currentSearch);
        };

        // EVENT LISTENERS

        // A. Botón Refresh
        document.getElementById('btn-refresh-solicitudes')?.addEventListener('click', () => {
            solicitudesLoaded = false; // ← Permitir recarga manual
            cargarSolicitudes(currentPage, currentSearch);
        });

        // B. Búsqueda Secuencial (Debounce)
        document.getElementById('search-solicitudes')?.addEventListener('input', (e) => {
            const value = e.target.value.trim();
            currentSearch = value;

            // Cancelar timeout anterior si el usuario sigue escribiendo
            clearTimeout(searchTimeout);

            // Esperar 300ms antes de enviar la petición
            searchTimeout = setTimeout(() => {
                currentPage = 1; // Resetear a página 1 en nueva búsqueda
                cargarSolicitudes(1, currentSearch);
            }, 300);
        });


        // Ver detalles de solicitud
        document.addEventListener('click', function(e) {
            if (e.target.closest('.btn-ver-solicitud')) {
                const btn = e.target.closest('.btn-ver-solicitud');
                const idSolicitud = btn.dataset.id;
                verDetallesSolicitud(idSolicitud);
            }

            if (e.target.closest('.btn-descargar-solicitud')) {
                const btn = e.target.closest('.btn-descargar-solicitud');
                const idSolicitud = btn.dataset.id;
                descargarSolicitud(idSolicitud);
            }
        });

        async function verDetallesSolicitud(idSolicitud) {
            try {
                const response = await fetch(`oficialia.php?action=get_detalles_solicitud&id_solicitud=${idSolicitud}`);
                const result = await response.json();

                if (result.success) {
                    mostrarModalDetalles(result.data);
                } else {
                    Swal.fire('Error', 'No se pudieron cargar los detalles de la solicitud', 'error');
                }
            } catch (error) {
                console.error('Error al cargar detalles:', error);
                Swal.fire('Error', 'Error de conexión al cargar detalles', 'error');
            }
        }

        function mostrarModalDetalles(datos) {
            // Guardamos el ID para recarga async
            window.currentSolicitudId = datos.id_solicitud;

            const modalHTML = `
    <div class="modal fade" id="modalDetallesSolicitud" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold">
                        Detalle de Solicitud #${datos.id_solicitud}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-4">
                        <!-- INFORMACIÓN GENERAL -->
                        <div class="col-lg-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body">
                                    <h6 class="fw-bold text-primary mb-3">Información del Caso</h6>
                                    <table class="table table-sm table-borderless">
                                        <tr><td><strong>Nomenclatura:</strong></td><td>${datos.nomenclatura || 'N/A'}</td></tr>
                                        <tr><td><strong>Expediente:</strong></td><td><strong>${datos.expediente_num || 'N/A'}</strong></td></tr>
                                        <tr><td><strong>Folio:</strong></td><td>${datos.folio || 'N/A'}</td></tr>
                                        <tr><td><strong>Fecha Solicitud:</strong></td><td>${new Date(datos.fecha_solicitud).toLocaleDateString('es-MX', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })}</td></tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- MOTIVO RELEVANTE -->
                        <div class="col-lg-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body">
                                    <h6 class="fw-bold text-primary mb-3">Motivo Relevante</h6>
                                    ${datos.motivo_relevante === 'Ninguno' ? 
                                        '<p class="text-muted fst-italic">No aplica</p>' : 
                                        `<span class="badge fs-5 px-4 py-2 ${getColorMotivo(datos.id_motivo_relevante)}">
                                            ${datos.motivo_relevante}
                                         </span>`
                                    }
                                    ${datos.detalle_hallazgo_relevante ? 
                                        `<p class="mt-3"><strong>Detalle:</strong><br>
                                         <small class="text-muted fst-italic">${datos.detalle_hallazgo_relevante}</small></p>` : ''
                                    }
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <h5 class="fw-bold text-primary mb-4">
                        Materias y Estado del Peritaje
                    </h5>

                    <div id="contenedor-materias">
                        ${generarHTMLMateriasPeritos(datos.materias)}
                    </div>
                </div>

                <div class="modal-footer" style="background: #f8f9fa; border-top: 1px solid #dee2e6;">
    <button type="button" 
            class="btn text-white px-5 py-3 shadow-lg" 
            data-bs-dismiss="modal"
            style="background: linear-gradient(135deg, #202A44, #274CBC); border: none; font-weight: 700; border-radius: 12px;">
        Cerrar
    </button>
</div>
            </div>
        </div>
    </div>`;

            function getColorMotivo(id) {
                const colores = {
                    1: 'bg-danger text-white',
                    2: 'bg-maroon text-white',
                    3: 'bg-orange text-white',
                    4: 'bg-warning text-dark',
                    5: 'bg-secondary text-white',
                    7: 'bg-dark text-white'
                };
                return colores[id] || 'bg-secondary text-white';
            }

            // Eliminar modal anterior
            document.getElementById('modalDetallesSolicitud')?.remove();
            document.body.insertAdjacentHTML('beforeend', modalHTML);

            // Mostrar
            const modal = new bootstrap.Modal(document.getElementById('modalDetallesSolicitud'));
            modal.show();
        }

        // === FUNCIÓN MODULAR PARA GENERAR CADA CARD DE MATERIA ===
        function generarHTMLMateriasPeritos(materias) {
            if (!materias || materias.length === 0) {
                return '<div class="text-center py-5 text-muted"><i class="fas fa-inbox fa-3x mb-3"></i><p>No hay materias asignadas</p></div>';
            }

            return materias.map(materia => {
                const estatus = materia.estatus_perito?.toUpperCase() || 'SIN ASIGNAR';
                let badgeClass = 'bg-secondary';
                let icon = 'fa-question-circle';

                if (materia.id_estatus_perito === 3) {
                    badgeClass = 'bg-success text-white';
                    icon = 'fa-check-circle';
                } else if (materia.id_estatus_perito === 2) {
                    badgeClass = 'bg-primary text-white';
                    icon = 'fa-cog fa-spin';
                } else if (materia.id_estatus_perito === 4) {
                    badgeClass = 'bg-danger text-white';
                    icon = 'fa-times-circle';
                } else if (materia.id_estatus_perito === 1) {
                    badgeClass = 'bg-warning text-dark';
                    icon = 'fa-clock';
                }

                // DICTAMEN DE OFICIALÍA
                const tieneDictamenOficialia = !!materia.dictamen_oficialia;
                const dictamenHTML = tieneDictamenOficialia ? `
            <div class="alert border-0 mt-3 p-3" style="background: linear-gradient(135deg, #202A44, #274CBC); color: white; border-radius: 12px;">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <strong style="font-size: 1.1rem;">Dictamen Oficialía Registrado</strong><br>
                        <span class="badge bg-light text-dark px-3 py-2 mt-1">
                            ${materia.tipo_dictamen_oficialia || 'Registrado'}
                        </span>
                        <br>
                        <small class="opacity-75">
                            ${materia.fecha_dictamen_oficialia ? new Date(materia.fecha_dictamen_oficialia).toLocaleDateString('es-MX') : 'Sin fecha'}
                        </small>
                    </div>
                    <a href="views/dictamenes/uploads/oficialia/${materia.dictamen_oficialia}"
                       target="_blank"
                       class="btn text-white px-4 py-2 shadow-lg"
                       style="background: linear-gradient(135deg, #1E6FD9, #274CBC); border: none; font-weight: 700;">
                        Descargar Dictamen
                    </a>
                </div>
            </div>
        ` : '';

                // ALERTA DE YA ENTREGADO (CON TODOS LOS DATOS)
                const entregadoHTML = materia.entregado_fisicamente ? `
    <div class="alert alert-success border-0 shadow-sm mt-4 p-4 text-center" 
         style="background: linear-gradient(135deg, #d4edda, #c3e6cb); border-radius: 16px;">
        <div class="d-flex flex-column align-items-center gap-2">
            <i class="fas fa-check-double fa-3x text-success mb-2"></i>
            <strong class="fs-4 text-success">DICTAMEN ENTREGADO FÍSICAMENTE</strong>
            <div class="mt-3">
                <p class="mb-1"><strong>Recibió:</strong> ${materia.entregado_a}</p>
                <p class="mb-1"><strong>Entregó:</strong> ${materia.entregado_por_nombre}</p>
                <p class="mb-1"><strong>Fecha:</strong> 
                    ${new Date(materia.fecha_entrega_fisica).toLocaleDateString('es-MX', { 
                        weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', 
                        hour: '2-digit', minute: '2-digit' 
                    })}
                </p>
                ${materia.observaciones_entrega ? 
                    `<p class="mb-0 mt-3"><strong>Observaciones:</strong><br>
                     <em class="text-muted fst-italic">${materia.observaciones_entrega}</em></p>` 
                    : ''
                }
            </div>
        </div>
    </div>
` : '';

                // BOTÓN DE ENTREGA (solo si no está entregado)
                const botonEntregaHTML = ([3, 5].includes(materia.id_estatus_perito) && !materia.entregado_fisicamente) ? `
    <div class="text-center mt-4">
        <button class="btn text-white w-100 py-4 shadow-lg" 
                onclick="registrarEntregaFisica(${materia.id_sol_materia})"
                style="background: linear-gradient(135deg, #202A44, #1E6FD9); 
                       border: none; 
                       font-weight: 700; 
                       border-radius: 16px; 
                       font-size: 1.2rem;
                       transition: all 0.3s;">
            Entregar Dictamen Físico
        </button>
    </div>
` : '';

                return `
        <div class="col-lg-6">
            <div class="card border-0 shadow h-100" style="border-radius: 16px; overflow: hidden;">
                <div class="card-header text-white py-3" style="background: linear-gradient(135deg, #202A44, #274CBC);">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold">${materia.nombre_materia}</h6>
                        <span class="badge ${badgeClass} fs-6 px-4 py-2">${estatus}</span>
                    </div>
                </div>
                <div class="card-body bg-light">
                    <p class="small text-muted mb-3">
                        <strong>Descripción:</strong><br>
                        ${materia.descripcion_requerida || '<em class="text-muted">Sin descripción</em>'}
                    </p>

                    ${materia.perito ? `
                        <p class="mb-2 small fw-bold text-dark">
                            Perito: ${materia.perito.nombres} ${materia.perito.apellido_paterno}
                        </p>
                        <p class="mb-3 small text-muted">
                            Asignado: ${materia.perito.fecha_asignacion ? new Date(materia.perito.fecha_asignacion).toLocaleDateString('es-MX') : 'N/A'}
                        </p>

                        <div class="text-center mb-3">
    <a href="ajax/generar_oficio_designacion.php?id_sol_materia=${materia.id_sol_materia}"
       target="_blank"
       class="btn text-white w-100 py-4 shadow-lg d-flex align-items-center justify-content-center gap-3 position-relative overflow-hidden"
       style="background: linear-gradient(135deg, #202A44, #274CBC); 
              border: none; 
              font-weight: 700; 
              border-radius: 16px; 
              font-size: 1.2rem;
              transition: all 0.4s ease;">
        
        <!-- ÍCONO OFICIO -->
        <i class="fas fa-file-contract fa-2x animate__animated animate__pulse animate__infinite"></i>
        
        <span class="fw-bold">Descargar Oficio de Designación</span>

        <div style="position: absolute; top: 0; left: -100%; width: 100%; height: 100%; 
                    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
                    transition: 0.6s;"></div>
    </a>


                        <!-- BOTONES DE ACCIÓN -->
                        <div class="d-grid gap-3 mb-3">
                            ${[1,2].includes(materia.id_estatus_perito) ? `
                            <button class="btn text-white shadow-lg" 
                                    onclick="abrirRegistroOficialia(${materia.id_sol_materia})"
                                    style="background: linear-gradient(135deg, #1E6FD9, #274CBC); border: none; font-weight: 700; border-radius: 12px;">
                                Registrar Dictamen (Oficialía)
                            </button>
                            ` : ''}

                            ${materia.id_estatus_perito === 3 ? `
                            <button class="btn text-white w-100 py-4 shadow-lg d-flex align-items-center justify-content-center gap-3 position-relative overflow-hidden"
            onclick="descargarDictamenPerito(${materia.id_sol_materia})"
            style="background: linear-gradient(135deg, #c82333, #dc3545, #b02a37); 
                   border: none; 
                   font-weight: 700; 
                   border-radius: 16px; 
                   font-size: 1.2rem;
                   transition: all 0.4s ease;">
        
        <!-- ÍCONO PDF ANIMADO -->
        <i class="fas fa-file-pdf fa-2x animate__animated animate__pulse animate__infinite"></i>
        
        <!-- TEXTO -->
        <span class="fw-bold">Descargar Dictamen del Perito</span>

        <!-- BRILLO AL PASAR EL MOUSE -->
        <div style="position: absolute; top: 0; left: -100%; width: 100%; height: 100%; 
                    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
                    transition: 0.7s;"></div>
    </button>
                            ` : ''}
                        </div>

                        <!-- BOTÓN DE ENTREGA FÍSICA (AQUÍ SÍ VA DENTRO DEL PERITO) -->
                        ${botonEntregaHTML}

                        <!-- ALERTA DE YA ENTREGADO -->
                        ${entregadoHTML}

                        <!-- DICTAMEN DE OFICIALÍA -->
                        ${dictamenHTML}
                    </div>
                    ` : `
                    <div class="text-center text-muted py-5">
                        <i class="fas fa-user-slash fa-3x opacity-50"></i>
                        <p class="mt-3">Sin perito asignado</p>
                    </div>
                    `}
                </div>
            </div>
        </div>`;
            }).join('');
        }



        // ==========================================
        // LÓGICA DE COMPARECENCIAS (Mejorada)
        // ==========================================

        // Variables globales para el estado de las pestañas
        let comparecenciasLoaded = false;
        let registroCompActive = false;
        let listaCompActive = false;

        document.addEventListener('DOMContentLoaded', function() {
            console.log('Comparecencias - Sistema inicializado');

            inicializarPestanasComparecencias();
            inicializarListaComparecencias();

            // Carga inicial si estamos en lista
            if (document.querySelector('a[href="#tab-lista-comp"].active')) {
                cargarComparecencias(1, '');
                comparecenciasLoaded = true;
            }
        });

        // === PROTECCIÓN GLOBAL: Solo inicializar el formulario UNA VEZ ===
        if (!window.comparecenciaFormInitialized) {
            window.comparecenciaFormInitialized = true;

            document.addEventListener('shown.bs.tab', function(e) {
                if (e.target.getAttribute('href') === '#tab-registro-comp') {
                    console.log("Pestaña Registro activada - Inicializando formulario (solo una vez)");
                    inicializarBuscadorCaso();
                    inicializarFiltroPeritos();
                    inicializarFormularioComparecencia(); // ← Ahora solo se llama UNA vez
                }

                if (e.target.getAttribute('href') === '#tab-lista-comp') {
                    if (!comparecenciasLoaded) {
                        cargarComparecencias(1, '');
                        comparecenciasLoaded = true;
                    }
                }
            });
        } else {
            console.log("Formulario ya inicializado, saltando...");
        }

        // ===== INICIALIZACIÓN DE PESTAÑAS =====
        function inicializarPestanasComparecencias() {
            const tabRegistro = document.querySelector('a[href="#tab-registro-comp"]');
            const tabLista = document.querySelector('a[href="#tab-lista-comp"]');

            // Detectar pestaña activa al cargar la página
            if (tabRegistro && tabRegistro.classList.contains('active')) {
                registroCompActive = true;
                console.log("Pestaña Registro activa al inicio");
            }

            if (tabLista && tabLista.classList.contains('active')) {
                listaCompActive = true;
                cargarComparecencias(1, '');
                console.log("Pestaña Lista activa al inicio");
            }

            // Precargar también con click directo (por si falla BS)
            if (tabLista) {
                tabLista.addEventListener('click', function() {
                    setTimeout(() => {
                        if (!comparecenciasLoaded) {
                            console.log("Carga por click directo");
                            cargarComparecencias(1, '');
                            comparecenciasLoaded = true;
                        }
                    }, 100);
                });
            }
        }

        function inicializarBuscadorCaso() {
            const inputBuscar = document.getElementById('buscar-caso-input');
            const suggestionsBox = document.getElementById('lista-sugerencias-casos');
            const hiddenId = document.getElementById('selected_id_caso');
            let searchTimeoutComp = null;

            if (!inputBuscar) {
                // Si aún no existe el input en el DOM, salimos sin error (se intentará luego)
                return;
            }

            // --- PROTECCIÓN: Evitar inicializar doble vez ---
            if (inputBuscar.dataset.initialized === 'true') {
                console.log("⚠️ El buscador ya estaba inicializado. Saltando...");
                return;
            }
            // Marcamos el input como inicializado
            inputBuscar.dataset.initialized = 'true';
            // ---------------------------------------------

            console.log("✅ Buscador de casos ACTIVADO y escuchando...");

            // Evento Input (Búsqueda)
            inputBuscar.addEventListener('input', function(e) {
                const term = e.target.value.trim();

                clearTimeout(searchTimeoutComp);

                // Ocultar sugerencias si borramos el texto o es muy corto
                if (term.length < 3) {
                    suggestionsBox.classList.add('d-none');
                    return;
                }

                // Debounce
                searchTimeoutComp = setTimeout(async () => {
                    console.log(`🚀 Buscando: "${term}"`);

                    try {
                        suggestionsBox.innerHTML = '<div class="list-group-item text-center"><i class="fas fa-spinner fa-spin"></i> Buscando...</div>';
                        suggestionsBox.classList.remove('d-none');

                        // Asegúrate que esta ruta 'oficialia.php' sea correcta desde donde estás
                        const url = `oficialia.php?action=search_cases_ajax&term=${encodeURIComponent(term)}`;

                        const response = await fetch(url);
                        if (!response.ok) throw new Error(`HTTP error! Status: ${response.status}`);

                        const data = await response.json();

                        if (Array.isArray(data) && data.length > 0) {
                            renderSugerencias(data);
                        } else {
                            suggestionsBox.innerHTML = '<div class="list-group-item text-muted text-center">No se encontraron casos.</div>';
                        }
                    } catch (error) {
                        console.error('❌ Error en fetch:', error);
                        suggestionsBox.innerHTML = '<div class="list-group-item text-danger text-center">Error de conexión</div>';
                    }
                }, 300);
            });

            // Ocultar al hacer click fuera
            document.addEventListener('click', function(e) {
                if (suggestionsBox && !inputBuscar.contains(e.target) && !suggestionsBox.contains(e.target)) {
                    suggestionsBox.classList.add('d-none');
                }
            });

            // --- Funciones internas (se mantienen igual, solo asegúrate que estén dentro o accesibles) ---
            function renderSugerencias(casos) {
                suggestionsBox.innerHTML = '';
                casos.forEach(caso => {
                    const item = document.createElement('a');
                    item.href = '#';
                    item.className = 'list-group-item list-group-item-action px-3 py-2 border-bottom';
                    // ... (tu HTML de sugerencias se mantiene igual) ...
                    item.innerHTML = `
                <div class="d-flex w-100 justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold text-primary">${caso.nomenclatura}</h6>
                    <small class="text-muted">${caso.fecha_registro || ''}</small>
                </div>
                <small class="text-muted">Exp: ${caso.expediente_num || 'S/N'}</small>
            `;

                    item.addEventListener('click', (e) => {
                        e.preventDefault();
                        seleccionarCaso(caso);
                    });
                    suggestionsBox.appendChild(item);
                });
            }

            function seleccionarCaso(caso) {
                const hiddenId = document.getElementById('selected_id_caso');
                hiddenId.value = caso.id_caso;

                // Actualizar UI del preview
                document.getElementById('preview-nomenclatura').textContent = caso.nomenclatura;
                document.getElementById('preview-detalle').textContent = `Expediente: ${caso.expediente_num} - Oficio: ${caso.num_oficio}`;

                // Mostrar tarjeta y ocultar input
                document.getElementById('caso-seleccionado-info').classList.remove('d-none');
                document.getElementById('buscar-caso-input').classList.add('d-none');
                document.getElementById('lista-sugerencias-casos').classList.add('d-none');

                // Limpiar error visual
                const errorDiv = document.getElementById('error-caso');
                if (errorDiv) {
                    errorDiv.classList.remove('d-block'); // Quitamos la clase que lo fuerza a mostrarse
                    errorDiv.style.display = 'none'; // Aseguramos que se oculte
                }
            }

            // Exponer función global para limpiar
            window.limpiarSeleccionCaso = function() {
                hiddenId.value = '';
                inputBuscar.value = '';
                inputBuscar.classList.remove('d-none');
                document.getElementById('caso-seleccionado-info').classList.add('d-none');
                setTimeout(() => inputBuscar.focus(), 50);

                const errorDiv = document.getElementById('error-caso');
                if (errorDiv) {
                    errorDiv.style.display = 'none';
                    // O si quieres que vuelva a aparecer el error al limpiar, borra la línea de arriba y pon:
                    // errorDiv.classList.add('d-block'); 
                }
            };
        }

        function inicializarFiltroPeritos() {
            if (document.body.dataset.filterInitialized === 'true') return;
            document.body.dataset.filterInitialized = 'true';

            console.log("✅ Filtro Inteligente (Acumulativo) ACTIVADO");

            const containerPeritos = document.getElementById('container_peritos_comp');
            const selectMateria = document.getElementById('select_materia_comp'); // Asegúrate que este ID exista en tu HTML

            // Escuchar cambios en el select de Materia
            selectMateria.addEventListener('change', async function(e) {
                const idMateria = e.target.value;
                if (!containerPeritos) return;

                // 1. SALVAR LOS SELECCIONADOS ACTUALES
                // Buscamos todos los checkboxes que estén marcados actualmente
                const selectedInputs = Array.from(containerPeritos.querySelectorAll('input[type="checkbox"]:checked'));

                // Guardamos sus datos (ID, Nombre y el elemento HTML completo del div padre)
                const savedPeritos = selectedInputs.map(input => {
                    return {
                        id: input.value,
                        html: input.closest('.form-check') // Guardamos todo el div
                    };
                });

                // 2. UI: Mostrar carga (sin borrar todo bruscamente aun)
                containerPeritos.style.opacity = '0.5';

                try {
                    const response = await fetch(`oficialia.php?action=get_peritos_materia_region&id_materia=${idMateria}`);
                    const result = await response.json();

                    // 3. LIMPIAR CONTENEDOR
                    containerPeritos.innerHTML = '';
                    containerPeritos.style.opacity = '1';

                    // 4. RESTAURAR LOS SELECCIONADOS (Siempre van arriba)
                    if (savedPeritos.length > 0) {
                        const label = document.createElement('div');
                        label.className = "text-primary small fw-bold mb-1 border-bottom pb-1";
                        label.innerHTML = '<i class="fas fa-check-circle"></i> Seleccionados previamente:';
                        containerPeritos.appendChild(label);

                        savedPeritos.forEach(item => {
                            // Clonamos el nodo para no tener problemas de referencia
                            containerPeritos.appendChild(item.html);
                        });
                    }

                    // 5. AGREGAR LOS NUEVOS DE LA MATERIA SELECCIONADA
                    if (result.success && result.data.length > 0) {

                        // Título separador si hay seleccionados previos
                        if (savedPeritos.length > 0) {
                            const separator = document.createElement('div');
                            separator.className = "text-muted small fw-bold mt-2 mb-1 border-bottom pb-1";
                            separator.textContent = "Disponibles en esta materia:";
                            containerPeritos.appendChild(separator);
                        }

                        result.data.forEach(p => {
                            // EVITAR DUPLICADOS: Si el perito ya estaba seleccionado y restaurado, no lo agregamos otra vez
                            if (savedPeritos.some(saved => saved.id == p.id_personal)) {
                                return; // Saltamos este ciclo
                            }

                            const div = document.createElement('div');
                            div.className = 'form-check mb-1 animate-fade-in'; // Le damos efecto suave

                            div.innerHTML = `
                        <input class="form-check-input" type="checkbox" 
                               name="id_personal_perito[]" 
                               value="${p.id_personal}" 
                               id="perito_${p.id_personal}">
                        <label class="form-check-label text-dark user-select-none" for="perito_${p.id_personal}" style="cursor:pointer;">
                            ${p.nombre_completo}
                        </label>
                    `;
                            containerPeritos.appendChild(div);
                        });
                    } else {
                        const msg = document.createElement('div');
                        msg.className = "text-muted small p-2 text-center";
                        msg.textContent = "No hay peritos adicionales en esta materia.";
                        containerPeritos.appendChild(msg);
                    }

                } catch (err) {
                    console.error(err);
                    containerPeritos.innerHTML = '<div class="text-danger small">Error de conexión</div>';
                }
            });

            // Limpiar TODO al resetear formulario
            const form = document.getElementById('comparecenciaForm');
            if (form) {
                form.addEventListener('reset', () => {
                    setTimeout(() => {
                        if (containerPeritos) {
                            containerPeritos.innerHTML = '<div class="text-muted small fst-italic p-1 text-center mt-4"><i class="fas fa-arrow-left"></i> Primero seleccione materia</div>';
                        }
                    }, 100);
                });
            }
        }

        function inicializarFormularioComparecencia() {
            const formComparecencia = document.getElementById('comparecenciaForm');
            const btnSaveComp = document.getElementById('btn-save-comparecencia');

            // PROTECCIÓN: Solo agregar el listener UNA vez
            if (formComparecencia && !formComparecencia.dataset.submitInitialized) {
                formComparecencia.dataset.submitInitialized = 'true';

                formComparecencia.addEventListener('submit', async function(e) {
                    e.preventDefault();

                    if (!document.getElementById('selected_id_caso').value) {
                        Swal.fire('Error', 'Debe buscar y seleccionar un caso primero.', 'warning');
                        return;
                    }

                    if (!this.checkValidity()) {
                        this.classList.add('was-validated');
                        return;
                    }

                    const originalText = btnSaveComp.innerHTML;
                    btnSaveComp.disabled = true;
                    btnSaveComp.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';

                    try {
                        const formData = new FormData(this);
                        const response = await fetch('oficialia.php?action=register_comparecencia', {
                            method: 'POST',
                            body: formData
                        });
                        const result = await response.json();

                        if (result.success) {
                            Swal.fire('¡Registrado!', 'La comparecencia ha sido agendada correctamente.', 'success');
                            resetComparecenciaForm();
                            if (listaCompActive) {
                                cargarComparecencias(1, '');
                            }
                        } else {
                            Swal.fire('Error', result.message || 'Error al registrar', 'error');
                        }
                    } catch (error) {
                        console.error(error);
                        Swal.fire('Error', 'Ocurrió un error al guardar.', 'error');
                    } finally {
                        btnSaveComp.disabled = false;
                        btnSaveComp.innerHTML = originalText;
                    }
                });

                console.log("Submit listener registrado (solo una vez)");
            }

            // La función reset sigue igual
            window.resetComparecenciaForm = function() {
                if (formComparecencia) {
                    formComparecencia.reset();
                    formComparecencia.classList.remove('was-validated');
                }
                if (typeof limpiarSeleccionCaso === 'function') {
                    limpiarSeleccionCaso();
                }
                const selectPeritoComp = document.getElementById('select_perito_comp');
                if (selectPeritoComp) {
                    selectPeritoComp.innerHTML = '<option value="" selected>Primero seleccione materia</option>';
                    selectPeritoComp.disabled = true;
                }
            };
        }

        function inicializarListaComparecencias() {
            // Botón de refrescar
            document.getElementById('btn-refresh-comparecencias')?.addEventListener('click', () => {
                comparecenciasLoaded = false;
                cargarComparecencias(1, document.getElementById('search-comparecencias')?.value.trim() || '');
            });

            // Búsqueda con debounce
            let searchTimeout;
            document.getElementById('search-comparecencias')?.addEventListener('input', function(e) {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    comparecenciasLoaded = false;
                    cargarComparecencias(1, e.target.value.trim());
                }, 500);
            });

            // Delegación de eventos para botones dinámicos
            document.addEventListener('click', function(e) {
                if (e.target.closest('.btn-ver-detalle')) {
                    const btn = e.target.closest('.btn-ver-detalle');
                    const id = btn.dataset.id;
                    verDetalle(id);
                }

                if (e.target.closest('.btn-confirmar-asistencia')) {
                    const btn = e.target.closest('.btn-confirmar-asistencia');
                    const id = btn.dataset.id;
                    const valor = parseInt(btn.dataset.valor);
                    confirmarAsistencia(id, valor);
                }
            });

            // Convertir a mayúsculas automáticamente
            document.getElementById('tipo_comparecencia_input')?.addEventListener('input', function(e) {
                this.value = this.value.toUpperCase();
            });
        }

        document.addEventListener('shown.bs.tab', function(e) {
            // Detectar si se activó la pestaña de lista de comparecencias
            if (e.target.getAttribute('href') === '#tab-lista-comp' ||
                e.target.closest('[href="#tab-lista-comp"]')) {

                console.log("Pestaña 'Mis Comparecencias' activada");

                // Solo cargar la primera vez o si se fuerza
                if (!comparecenciasLoaded || document.getElementById('search-comparecencias').value !== compSearch) {
                    cargarComparecencias(1, '');
                    comparecenciasLoaded = true;
                }
            }

            if (e.target.getAttribute('href') === '#tab-registro-comp') {
                registroCompActive = true;
                listaCompActive = false;
                console.log("Pestaña Registro activada");

                inicializarBuscadorCaso();
                inicializarFiltroPeritos(); // ← siempre se llama aquí

            }
        });

        // ===== LIST FUNCTIONS =====
        let compPage = 1;
        let compSearch = '';

        async function cargarComparecencias(page = 1, search = '') {
            compPage = page;
            compSearch = search;

            const tbody = document.getElementById('comparecencias-tbody');
            const info = document.getElementById('comparecencias-info');
            const pagination = document.getElementById('comparecencias-pagination');

            if (!tbody) return;

            // CHANGE: colspan down to 6 because we removed a column
            tbody.innerHTML = '<tr><td colspan="6" class="text-center"><i class="fas fa-spinner fa-spin"></i> Cargando...</td></tr>';

            try {
                const response = await fetch(`oficialia.php?action=list_comparecencias_ajax&page=${page}&search=${encodeURIComponent(search)}`);
                const result = await response.json();

                if (result.success && result.data.length > 0) {
                    tbody.innerHTML = '';
                    result.data.forEach(c => {
                        // WE NO LONGER NEED THE BADGE LOGIC HERE

                        // Note: c.perito_nombre will show the "Principal" (the first one saved)
                        const row = `
                    <tr>
                        <td>
                            <strong>${c.nomenclatura}</strong><br>
                            <small class="text-muted">${c.expediente_num || 'Sin carpeta'}</small>
                        </td>
                        <td>
                            <i class="fas fa-user-tie text-secondary me-1"></i> ${c.perito_nombre}
                            ${c.extra_peritos > 0 ? `<span class="badge bg-secondary rounded-pill">+${c.extra_peritos}</span>` : ''}
                        </td>
                        <td>${c.tipo_comparecencia}</td>
                        <td>${new Date(c.fecha_inicio).toLocaleString('es-MX')}</td>
                        <td>${c.lugar_traslado}</td>
                        
                        <td>
                            <button class="btn btn-sm btn-primary btn-ver-detalle shadow-sm" data-id="${c.id_comparecencia}">
                                <i class="fas fa-list-check"></i> Gestionar
                            </button>
                        </td>
                    </tr>`;
                        tbody.insertAdjacentHTML('beforeend', row);
                    });

                    info.textContent = `Página ${result.pagination.current_page} de ${result.pagination.total_pages} (${result.pagination.total_records} registros)`;
                    renderPaginationComparecencias(result.pagination);
                } else {
                    // CHANGE: colspan down to 6
                    tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-4">No hay comparecencias registradas</td></tr>';
                    info.textContent = '';
                    pagination.innerHTML = '';
                }
            } catch (e) {
                console.error('Error cargando comparecencias:', e);
                tbody.innerHTML = '<tr><td colspan="6" class="text-danger text-center">Error de conexión</td></tr>';
            }
        }

        function renderPaginationComparecencias(meta) {
            const ul = document.getElementById('comparecencias-pagination');
            if (!ul) return;

            ul.innerHTML = '';

            const prev = `<li class="page-item ${meta.current_page === 1 ? 'disabled' : ''}">
        <button class="page-link" onclick="cargarComparecencias(${meta.current_page - 1}, compSearch)">«</button>
    </li>`;
            ul.innerHTML += prev;

            for (let i = 1; i <= meta.total_pages; i++) {
                if (i === meta.current_page || Math.abs(i - meta.current_page) <= 2) {
                    ul.innerHTML += `<li class="page-item ${i === meta.current_page ? 'active' : ''}">
                <button class="page-link" onclick="cargarComparecencias(${i}, compSearch)">${i}</button>
            </li>`;
                }
            }

            const next = `<li class="page-item ${meta.current_page === meta.total_pages ? 'disabled' : ''}">
        <button class="page-link" onclick="cargarComparecencias(${meta.current_page + 1}, compSearch)">»</button>
    </li>`;
            ul.innerHTML += next;
        }

        // Función para abrir el modal con la lista de peritos
        async function verDetalle(id) {
            try {
                const response = await fetch(`oficialia.php?action=get_comparecencia_detalle&id=${id}`);
                const result = await response.json();

                if (!result.success) throw new Error();

                const c = result.data;
                const peritos = c.lista_peritos || [];

                // 1. Construimos el HTML de la lista de peritos
                let htmlPeritos = '';

                if (peritos.length > 0) {
                    htmlPeritos = `
                <div class="table-responsive mt-3">
                    <table class="table table-sm table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Perito Citado</th>
                                <th class="text-center">Estatus Actual</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
            `;

                    peritos.forEach(p => {
                        // Determinamos qué mostrar según el estatus
                        // 1 = Programada, 2 = Asistió, 3 = No Asistió
                        let estadoBadge = '';
                        let botones = '';

                        if (p.id_estatus_comparecencia == 1) {
                            // Si está PROGRAMADA, mostramos botones
                            estadoBadge = '<span class="badge bg-secondary">Pendiente</span>';
                            botones = `
                        <button class="btn btn-success btn-sm btn-accion-perito" 
                                data-comp="${id}" data-pers="${p.id_personal}" data-status="2" title="Marcar Asistencia">
                            <i class="fas fa-check"></i>
                        </button>
                        <button class="btn btn-danger btn-sm btn-accion-perito" 
                                data-comp="${id}" data-pers="${p.id_personal}" data-status="3" title="Marcar Inasistencia">
                            <i class="fas fa-times"></i>
                        </button>
                    `;
                        } else if (p.id_estatus_comparecencia == 2) {
                            estadoBadge = '<span class="badge bg-success"><i class="fas fa-check"></i> ASISTIÓ</span>';
                            botones = '<small class="text-muted">Finalizado</small>';
                        } else if (p.id_estatus_comparecencia == 3) {
                            estadoBadge = '<span class="badge bg-danger"><i class="fas fa-times"></i> NO ASISTIÓ</span>';
                            botones = '<small class="text-muted">Finalizado</small>';
                        } else {
                            estadoBadge = `<span class="badge bg-dark">${p.nombre_estatus}</span>`;
                        }

                        htmlPeritos += `
                    <tr>
                        <td>${p.nombre_completo}</td>
                        <td class="text-center">${estadoBadge}</td>
                        <td class="text-center">${botones}</td>
                    </tr>
                `;
                    });

                    htmlPeritos += '</tbody></table></div>';
                } else {
                    htmlPeritos = '<div class="alert alert-warning">No hay peritos asignados a este registro.</div>';
                }

                // 2. Renderizamos el detalle completo
                document.getElementById('detalle-body').innerHTML = `
            <div class="row mb-3">
                <div class="col-md-6">
                    <h6 class="fw-bold text-primary">Información del Caso</h6>
                    <ul class="list-unstyled small">
                        <li><strong>Nomenclatura del Caso:</strong> ${c.nomenclatura}</li>
                        <li><strong>Expediente C.I.:</strong> ${c.expediente_num || 'N/A'}</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6 class="fw-bold text-primary">Detalles de la Cita</h6>
                    <ul class="list-unstyled small">
                        <li><strong>Solicitud:</strong> ${c.tipo_comparecencia}</li>
                        <li><strong>Fecha solicitada:</strong> ${new Date(c.fecha_inicio).toLocaleString('es-MX')}</li>
                        <li><strong>Lugar:</strong> ${c.lugar_traslado}</li>
                        <li><strong>Autoridad que lo solicitó:</strong> ${c.autoridad_solicitante || 'N/A'}</li>
                    </ul>
                </div>
                <div class="col-12 mt-2">
                    <strong>Observaciones:</strong> <span class="text-muted">${c.observaciones || 'Ninguna'}</span>
                </div>
            </div>
            
            <hr>
            <h6 class="fw-bold">Control de Asistencia por Perito</h6>
            ${htmlPeritos}
        `;

                // Limpiamos el footer antiguo ya que las acciones están en la tabla
                document.getElementById('detalle-footer').innerHTML = `
            <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Cerrar</button>
        `;

                new bootstrap.Modal(document.getElementById('modalDetalleComparecencia')).show();

            } catch (e) {
                console.error(e);
                Swal.fire('Error', 'No se pudo cargar el detalle', 'error');
            }
        }

        // Nueva lógica de Event Delegation para los botones de la tabla
        document.addEventListener('click', async function(e) {
            // Buscamos si el click fue en el botón o en el ícono dentro del botón
            const btn = e.target.closest('.btn-accion-perito');

            if (btn) {
                const idComp = btn.dataset.comp;
                const idPers = btn.dataset.pers;
                const status = btn.dataset.status; // 2 o 3
                const accion = status == 2 ? 'ASISTIÓ' : 'NO ASISTIÓ';

                // --- CORRECCIÓN AQUÍ ---
                const confirm = await Swal.fire({
                    title: `¿Marcar que ${accion}?`,
                    text: "Esta acción registrará el estatus para este perito específico.",
                    icon: status == 2 ? 'success' : 'warning',
                    showCancelButton: true,
                    confirmButtonColor: status == 2 ? '#198754' : '#dc3545',
                    confirmButtonText: 'Sí, registrar',
                    cancelButtonText: 'Cancelar',

                    // 1. Evitar que SweetAlert pelee por el foco
                    returnFocus: false,

                    // 2. Arreglar el problema de la pantalla oscura (overlay)
                    didClose: () => {
                        // Si el modal de Bootstrap sigue visible, forzamos la clase en el body
                        const modalBootstrap = document.getElementById('modalDetalleComparecencia');
                        if (modalBootstrap && modalBootstrap.classList.contains('show')) {
                            document.body.classList.add('modal-open');
                            // Opcional: Devolver el foco al modal manualmente
                            modalBootstrap.focus();
                        }
                    }
                });

                if (confirm.isConfirmed) {
                    try {
                        const formData = new FormData();
                        formData.append('id_comparecencia', idComp);
                        formData.append('id_personal', idPers);
                        formData.append('estatus', status);

                        const response = await fetch('oficialia.php?action=actualizar_estatus_perito', {
                            method: 'POST',
                            body: formData
                        });
                        const res = await response.json();

                        if (res.success) {
                            // Recargar el modal para ver el cambio actualizado
                            verDetalle(idComp);

                            if (typeof cargarComparecencias === 'function') cargarComparecencias(compPage, compSearch);

                            // Toast no invasivo
                            const Toast = Swal.mixin({
                                toast: true,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 2000,
                                didOpen: (toast) => {
                                    // Asegurar que el Toast tampoco rompa el scroll
                                    const modalBootstrap = document.getElementById('modalDetalleComparecencia');
                                    if (modalBootstrap && modalBootstrap.classList.contains('show')) {
                                        document.body.classList.add('modal-open');
                                    }
                                }
                            });
                            Toast.fire({
                                icon: 'success',
                                title: 'Estatus actualizado'
                            });
                        } else {
                            // Si da error, usal Swal normal pero con la misma protección didClose
                            Swal.fire({
                                title: 'Error',
                                text: res.message,
                                icon: 'error',
                                didClose: () => document.body.classList.add('modal-open')
                            });
                        }
                    } catch (err) {
                        console.error(err);
                        Swal.fire({
                            title: 'Error',
                            text: 'Error de conexión',
                            icon: 'error',
                            didClose: () => document.body.classList.add('modal-open')
                        });
                    }
                }
            }
        });

        async function confirmarAsistencia(id, valor) {
            const texto = valor == 1 ? 'asistió' : 'NO asistió';
            const result = await Swal.fire({
                title: '¿Confirmar asistencia?',
                text: `¿Estás seguro que el perito ${texto}? Esta acción no se puede deshacer.`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, confirmar',
                cancelButtonText: 'Cancelar'
            });

            if (result.isConfirmed) {
                const response = await fetch('oficialia.php?action=actualizar_asistencia', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: `id_comparecencia=${id}&cumplio=${valor}`
                });
                const res = await response.json();

                if (res.success) {
                    Swal.fire('¡Confirmado!', `Se marcó que el perito ${texto}.`, 'success');
                    bootstrap.Modal.getInstance(document.getElementById('modalDetalleComparecencia')).hide();
                    cargarComparecencias(compPage, compSearch);
                } else {
                    Swal.fire('Error', res.message, 'error');
                }
            }
        }



        // Forzar carga si ya estamos en la pestaña al cargar la página (por si se recarga)
        if (window.location.hash === '#tab-lista-comp' ||
            document.querySelector('.nav-link.active')?.getAttribute('href') === '#tab-lista-comp') {
            setTimeout(() => {
                cargarComparecencias(1, '');
                comparecenciasLoaded = true;
            }, 300);
        }



        // Botón de refrescar (siempre funciona)
        document.getElementById('btn-refresh-comparecencias')?.addEventListener('click', () => {
            comparecenciasLoaded = false; // Forzar recarga completa
            cargarComparecencias(1, document.getElementById('search-comparecencias')?.value.trim() || '');
        });

        // Búsqueda con debounce
        document.getElementById('search-comparecencias')?.addEventListener('input', function(e) {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                comparecenciasLoaded = false;
                cargarComparecencias(1, e.target.value.trim());
            }, 500);
        });


        // Delegación de eventos para botones generados dinámicamente
        document.addEventListener('click', function(e) {
            if (e.target.closest('.btn-ver-detalle')) {
                const btn = e.target.closest('.btn-ver-detalle');
                const id = btn.dataset.id;
                verDetalle(id);
            }
        });

        // Convertir a mayúsculas automáticamente
        document.getElementById('tipo_comparecencia_input')?.addEventListener('input', function(e) {
            this.value = this.value.toUpperCase();
        });

        // === DELEGACIÓN SEGURA PARA CONFIRMAR ASISTENCIA (NUNCA FALLA) ===
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.btn-confirmar-asistencia');
            if (!btn) return;

            const id = btn.dataset.id;
            const valor = parseInt(btn.dataset.valor);

            confirmarAsistencia(id, valor);
        });

        // Solución definitiva para el bloqueo de pantalla al cerrar modales
        const modalDetalle = document.getElementById('modalDetalleComparecencia');
        if (modalDetalle) {
            modalDetalle.addEventListener('hidden.bs.modal', function() {
                // 1. Remover la clase que bloquea el scroll
                document.body.classList.remove('modal-open');
                document.body.style.overflow = '';
                document.body.style.paddingRight = '';

                // 2. Eliminar cualquier fondo oscuro residual (backdrop)
                const backdrops = document.querySelectorAll('.modal-backdrop');
                backdrops.forEach(backdrop => backdrop.remove());
            });
        }

        // === FUNCIONES DE RESET Y NAVEGACIÓN (CORREGIDA Y A PRUEBA DE BALAS) ===
        window.showSection = function(name, el) {
            // 1. Ocultar todas las secciones
            document.querySelectorAll('.section').forEach(s => s.classList.add('d-none'));

            // 2. Mostrar la sección seleccionada
            const section = document.getElementById(name + '-section');
            if (section) section.classList.remove('d-none');

            // 3. Activar menú lateral
            document.querySelectorAll('.nav-item').forEach(link => link.classList.remove('active'));
            if (el) el.classList.add('active');

            // === LÓGICA ESPECÍFICA DE CADA MÓDULO (AHORA ES 100% SEGURA) ===
            if (name === 'solicitudes') {
                if (typeof solicitudesLoaded !== 'undefined' && !solicitudesLoaded) {
                    setTimeout(() => {
                        if (typeof verificarElementosSolicitudes === 'function') verificarElementosSolicitudes();
                        if (typeof cargarSolicitudes === 'function') cargarSolicitudes(1, '');
                        solicitudesLoaded = true;
                    }, 150);
                }
            }

            if (name === 'comparecencia') {
                const tabLista = document.querySelector('a[href="#tab-lista-comp"]');
                if (tabLista) new bootstrap.Tab(tabLista).show();
                if (typeof comparecenciasLoaded !== 'undefined' && !comparecenciasLoaded) {
                    if (typeof cargarComparecencias === 'function') cargarComparecencias(1, '');
                    comparecenciasLoaded = true;
                }
            }

            // === MÓDULO CURSOS - AHORA ES SEGURO ===
            if (name === 'cursos') {
                mostrarSeccionCursos();
                // Si el módulo aún no se cargó, esperar un poquito
                if (typeof cargarCursos === 'undefined') {
                    console.log('Módulo de cursos no cargado aún. Reintentando...');
                    setTimeout(() => showSection('cursos', el), 300);
                    return;
                }

                // Si ya está cargado, ejecutar normalmente
                if (!cursosLoaded) {
                    cargarCursos(1, '');
                    cursosLoaded = true;
                }
            }

            // === MÓDULO CONFIGURACIÓN - AGREGAR ESTO ===
            if (name === 'configuracion') {
                console.log('🎯 Activando sección de configuración');

                // Si la función existe, llamarla directamente
                if (typeof mostrarSeccionConfiguracion === 'function') {
                    console.log('✅ Llamando mostrarSeccionConfiguracion()');
                    mostrarSeccionConfiguracion();
                } else {
                    console.log('⚠️ mostrarSeccionConfiguracion no está disponible, intentando inicializar módulo');

                    // Intentar inicializar el módulo si existe
                    if (typeof inicializarModuloConfiguracion === 'function') {
                        inicializarModuloConfiguracion();
                    } else {
                        console.error('❌ Módulo de configuración no cargado');
                        // Forzar carga de datos del usuario
                        cargarDatosUsuarioDirecto();
                    }
                }
            }

            // En la función showSection, agrega:
            if (name === 'notificaciones') {
                console.log('🎯 Mostrando sección de notificaciones');
                mostrarSeccionNotificaciones();
            }

            // === BLOQUEO VISUAL SI SE DEBE CAMBIAR CONTRASEÑA ===
            if (typeof window.FORZAR_CAMBIO_PASSWORD !== 'undefined' && window.FORZAR_CAMBIO_PASSWORD) {
                document.addEventListener('DOMContentLoaded', function() {
                    // 1. Mostrar solo la sección de configuración (cambio de contraseña)
                    showSection('configuracion');

                    // 2. Deshabilitar todos los links del menú menos "Configuración"
                    document.querySelectorAll('.nav-item').forEach(item => {
                        const onclick = item.getAttribute('onclick');
                        if (onclick && !onclick.includes('configuracion')) {
                            item.style.pointerEvents = 'none';
                            item.style.opacity = '0.5';
                            item.title = 'Debes cambiar tu contraseña primero';
                            item.querySelector('a')?.setAttribute('onclick', 'return false;');
                        }
                    });

                    // 3. Mostrar alerta grande
                    const alertHTML = `
            <div class="alert alert-warning alert-dismissible fade show position-fixed top-50 start-50 translate-middle" 
                 style="z-index: 9999; width: 90%; max-width: 500px; box-shadow: 0 10px 30px rgba(0,0,0,0.3);">
                <h4 class="alert-heading">Cambio de contraseña obligatorio</h4>
                <p>Has iniciado sesión con una contraseña temporal o recuperada.</p>
                <strong>Debes cambiarla ahora para poder usar el sistema.</strong>
                <hr>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
                    document.body.insertAdjacentHTML('beforeend', alertHTML);
                });
            }
        };

        // === INICIALIZACIÓN (ABRE EN "SOLICITAR PERITAJE" POR DEFECTO) ===
        function initialize() {
            setTimeout(() => {
                console.log('Sistema Oficialía inicializado');

                window.updateExpediente();
                cargarProximoFolio();

                if (ELEMENTS.radioInterna && ELEMENTS.radioInterna.checked) {
                    toggleTipoAutoridad();
                }

                // ABRIR POR DEFECTO EN "SOLICITAR PERITAJE"
                const defaultLink = document.querySelector('a[onclick*="peritaje"]');
                if (defaultLink) {
                    showSection('peritaje', defaultLink);
                }
            }, 200);
        }

        initialize();
    });
</script>