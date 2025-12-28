<?php
// views/dashboard/index.php (ACTUALIZADO CON CATÁLOGOS)
?>

<style>
    /* ... (Tus estilos anteriores se mantienen igual) ... */
    .card-hover {
        transition: all 0.2s ease-out;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid rgba(0, 0, 0, 0.05);
    }

    .card-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 24px rgba(32, 42, 68, 0.1);
        border-color: var(--fiscalia-light-blue) !important;
    }

    .bg-primary-subtle {
        background-color: #e9eefb !important;
    }

    .text-primary-emphasis {
        color: var(--fiscalia-light-blue) !important;
    }

    .bg-success-subtle {
        background-color: #e6f6e9 !important;
    }

    .text-success-emphasis {
        color: #198754 !important;
    }

    .bg-warning-subtle {
        background-color: #fff8e6 !important;
    }

    .text-warning-emphasis {
        color: #ffc107 !important;
    }

    .bg-info-subtle {
        background-color: #e6f6f8 !important;
    }

    .text-info-emphasis {
        color: #0dcaf0 !important;
    }

    .bg-danger-subtle {
        background-color: #fce8e8 !important;
    }

    .text-danger-emphasis {
        color: #dc3545 !important;
    }

    .bg-secondary-subtle {
        background-color: #f8f9fa !important;
    }

    .text-secondary-emphasis {
        color: #5c636a !important;
    }

    .bg-purple-subtle {
        background-color: #f3e8ff !important;
    }

    .text-purple-emphasis {
        color: #6f42c1 !important;
    }

    .bg-dark-subtle {
        background-color: #ced4da !important;
    }

    .text-dark-emphasis {
        color: #212529 !important;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-card {
        animation: fadeInUp 0.5s ease-out forwards;
        opacity: 0;
    }
</style>

<div class="container-fluid px-4">
    <div class="d-flex align-items-center justify-content-between mt-4 mb-4">
        <h1 class="h2 fw-bold text-primary mb-0">Panel de Control - Administrador</h1>
        <div class="text-end">
            <span class="text-muted small d-block text-uppercase" style="font-size: 0.75rem; letter-spacing: 1px;">Fecha de Hoy</span>
            <span class="fw-bold text-dark"><?php echo date('d/m/Y'); ?></span>
        </div>
    </div>

    <h3 class="h5 fw-bold text-dark mb-4 pb-2 border-bottom">Administración General</h3>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 mb-5">
        <div class="col animate-card" style="animation-delay: 100ms;">
            <a href="index.php?controller=personal" class="card card-hover h-100 text-decoration-none">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-primary-subtle rounded-circle p-3 me-3"><i class="bi bi-people-fill text-primary-emphasis fs-3"></i></div>
                    <div>
                        <h5 class="card-title fw-bold text-dark mb-1">Personal</h5>
                        <p class="card-text small text-muted mb-0">Gestión de usuarios y accesos.</p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col animate-card" style="animation-delay: 200ms;">
            <a href="index.php?controller=ubicacion" class="card card-hover h-100 text-decoration-none">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-success-subtle rounded-circle p-3 me-3"><i class="bi bi-geo-alt-fill text-success-emphasis fs-3"></i></div>
                    <div>
                        <h5 class="card-title fw-bold text-dark mb-1">Ubicaciones</h5>
                        <p class="card-text small text-muted mb-0">Regiones y municipios.</p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col animate-card" style="animation-delay: 300ms;">
            <a href="index.php?controller=materia" class="card card-hover h-100 text-decoration-none">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-info-subtle rounded-circle p-3 me-3"><i class="bi bi-collection-fill text-info-emphasis fs-3"></i></div>
                    <div>
                        <h5 class="card-title fw-bold text-dark mb-1">Materias Periciales</h5>
                        <p class="card-text small text-muted mb-0">Catálogo y campos dinámicos.</p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col animate-card" style="animation-delay: 400ms;">
            <a href="index.php?controller=area" class="card card-hover h-100 text-decoration-none">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-warning-subtle rounded-circle p-3 me-3"><i class="bi bi-building-fill text-warning-emphasis fs-3"></i></div>
                    <div>
                        <h5 class="card-title fw-bold text-dark mb-1">Áreas de Atención</h5>
                        <p class="card-text small text-muted mb-0">Oficinas y bodegas.</p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col animate-card" style="animation-delay: 500ms;">
            <a href="index.php?controller=autoridad" class="card card-hover h-100 text-decoration-none">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-danger-subtle rounded-circle p-3 me-3"><i class="bi bi-shield-fill-check text-danger-emphasis fs-3"></i></div>
                    <div>
                        <h5 class="card-title fw-bold text-dark mb-1">Autoridades</h5>
                        <p class="card-text small text-muted mb-0">Autoridades solicitantes.</p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col animate-card" style="animation-delay: 600ms;">
            <a href="index.php?controller=bitacora" class="card card-hover h-100 text-decoration-none">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-secondary-subtle rounded-circle p-3 me-3"><i class="bi bi-clock-history text-secondary-emphasis fs-3"></i></div>
                    <div>
                        <h5 class="card-title fw-bold text-dark mb-1">Bitácora</h5>
                        <p class="card-text small text-muted mb-0">Auditoría de sistema.</p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col animate-card" style="animation-delay: 700ms;">
            <a href="index.php?controller=estadisticas" class="card card-hover h-100 text-decoration-none">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-purple-subtle rounded-circle p-3 me-3"><i class="bi bi-bar-chart-fill text-purple-emphasis fs-3"></i></div>
                    <div>
                        <h5 class="card-title fw-bold text-dark mb-1">Estadísticas</h5>
                        <p class="card-text small text-muted mb-0">Reportes y gráficas.</p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col animate-card" style="animation-delay: 700ms;">
            <a href="index.php?controller=cuenta" class="card card-hover h-100 text-decoration-none">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-blue-subtle rounded-circle p-3 me-3">
                        <i class="bi bi-person-circle text-blue-emphasis fs-3"></i>
                    </div>
                    <div>
                        <h5 class="card-title fw-bold text-dark mb-1">Mi Cuenta</h5>
                        <p class="card-text small text-muted mb-0">Cambio de contraseña e información personal.</p>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <h3 class="h5 fw-bold text-dark mb-4 pb-2 border-bottom">Catálogos de Bodega de Indicios</h3>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 mb-5">

        <div class="col animate-card">
            <a href="index.php?controller=catalogos&tipo=tipos_indicio" class="card card-hover h-100 text-decoration-none">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-primary-subtle rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">
                        <i class="bi bi-tags-fill text-primary fs-3"></i>
                    </div>
                    <div>
                        <h5 class="card-title fw-bold text-dark mb-1">Tipos de Indicio</h5>
                        <p class="card-text small text-muted mb-0">Clasificación de evidencias (Biológico, Balístico, etc.).</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col animate-card">
            <a href="index.php?controller=catalogos&tipo=embalajes" class="card card-hover h-100 text-decoration-none">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-warning-subtle rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">
                        <i class="bi bi-box2-fill text-warning-emphasis fs-3"></i>
                    </div>
                    <div>
                        <h5 class="card-title fw-bold text-dark mb-1">Embalajes</h5>
                        <p class="card-text small text-muted mb-0">Tipos de empaque (Bolsa, Caja, Sobre, etc.).</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col animate-card">
            <a href="index.php?controller=catalogos&tipo=estatus_indicio" class="card card-hover h-100 text-decoration-none">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-success-subtle rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">
                        <i class="bi bi-flag-fill text-success fs-3"></i>
                    </div>
                    <div>
                        <h5 class="card-title fw-bold text-dark mb-1">Estatus Indicio</h5>
                        <p class="card-text small text-muted mb-0">Estados del flujo (En Bodega, Análisis, Baja).</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col animate-card">
            <a href="index.php?controller=catalogos&tipo=motivos" class="card card-hover h-100 text-decoration-none">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-danger-subtle rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">
                        <i class="bi bi-exclamation-triangle-fill text-danger fs-3"></i>
                    </div>
                    <div>
                        <h5 class="card-title fw-bold text-dark mb-1">Motivos Relevantes</h5>
                        <p class="card-text small text-muted mb-0">Causas de inicio de investigación (Cadáver, Restos).</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col animate-card">
            <a href="index.php?controller=catalogos&tipo=tipos_expediente" class="card card-hover h-100 text-decoration-none">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-info-subtle rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">
                        <i class="bi bi-folder2-open text-info-emphasis fs-3"></i>
                    </div>
                    <div>
                        <h5 class="card-title fw-bold text-dark mb-1">Tipos Expediente</h5>
                        <p class="card-text small text-muted mb-0">Clasificación de carpetas (Carpeta, Av. Previa).</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col animate-card">
            <a href="index.php?controller=catalogos&tipo=tipos_atencion" class="card card-hover h-100 text-decoration-none">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-secondary-subtle rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">
                        <i class="bi bi-headset text-secondary fs-3"></i>
                    </div>
                    <div>
                        <h5 class="card-title fw-bold text-dark mb-1">Tipos Atención</h5>
                        <p class="card-text small text-muted mb-0">Medio de recepción (Oficio, Llamada, Sin oficio).</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col animate-card">
            <a href="index.php?controller=catalogos&tipo=tipos_busqueda" class="card card-hover h-100 text-decoration-none">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-dark-subtle rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">
                        <i class="bi bi-search text-dark fs-3"></i>
                    </div>
                    <div>
                        <h5 class="card-title fw-bold text-dark mb-1">Tipos Búsqueda</h5>
                        <p class="card-text small text-muted mb-0">Especialidades caninas (Narcóticos, Restos, etc.).</p>
                    </div>
                </div>
            </a>
        </div>

    </div>