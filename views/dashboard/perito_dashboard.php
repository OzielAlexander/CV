<?php
/*
 * VISTA: views/dashboard/perito_dashboard.php
 * ⭐️ REDISEÑADO: Panel de Control para Peritos
 * Variables esperadas (inyectadas por CursosController):
 * - $cursos_asignados (array de cursos del usuario con estado_visual/estado_clase)
 * - $nombre_usuario (para el header, si el router no lo maneja)
 */

// Aseguramos que $cursos_asignados esté definido para evitar errores
if (!isset($cursos_asignados) || !is_array($cursos_asignados)) {
    $cursos_asignados = [];
}
?>

<style>
    /* Estilos específicos para las tarjetas del dashboard */
    :root {
        --fiscalia-blue: #202A44;
        --fiscalia-light-blue: #274CBC;
    }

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

    /* Colores de fondo sutiles y textos de énfasis */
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

    .bg-secondary-subtle {
        background-color: #f8f9fa !important;
    }

    .text-secondary-emphasis {
        color: #5c636a !important;
    }

    .bg-warning-subtle {
        background-color: #fff8e6 !important;
    }

    .text-warning-emphasis {
        color: #ffc107 !important;
    }

    /* Animaciones */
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
        /* Inicia invisible */
    }

    /* Estilo para la lista de cursos dentro de la tarjeta */
    .list-group-item:last-child {
        border-bottom-right-radius: 12px;
        border-bottom-left-radius: 12px;
    }

    .list-group-item {
        border-top: 1px solid rgba(0, 0, 0, .05);
    }
</style>

<div class="container-fluid px-4">
    <div class="d-flex align-items-center justify-content-between mt-4 mb-4">
        <h1 class="h2 fw-bold text-primary mb-0">Panel de Control - Perito</h1>
        <div class="text-end">
            <span class="text-muted small d-block text-uppercase" style="font-size: 0.75rem; letter-spacing: 1px;">Fecha de Hoy</span>
            <span class="fw-bold text-dark"><?php echo date('d/m/Y'); ?></span>
        </div>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">

        <div class="col animate-card" style="animation-delay: 100ms;">
            <a href="peritajesindex.php?controller=dictamenes" class="card card-hover h-100 text-decoration-none">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-success-subtle rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">
                        <i class="bi bi-file-earmark-text-fill text-success-emphasis fs-3"></i>
                    </div>
                    <div>
                        <h5 class="card-title fw-bold text-dark mb-1">Mis Dictámenes</h5>
                        <p class="card-text small text-muted mb-0">Consultar asignaciones, elaborar dictámenes y subir conclusiones.</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col animate-card" style="animation-delay: 200ms;">
            <a href="peritajesindex.php?controller=indicios" class="card card-hover h-100 text-decoration-none">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-primary-subtle rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">
                        <i class="bi bi-box-seam-fill text-primary-emphasis fs-3"></i>
                    </div>
                    <div>
                        <h5 class="card-title fw-bold text-dark mb-1">Gestión de Indicios</h5>
                        <p class="card-text small text-muted mb-0">Ver indicios bajo mi custodia, realizar devoluciones y ver historial.</p>
                    </div>
                </div>
            </a>
        </div>


        <div class="col animate-card" style="animation-delay: 400ms;">
            <a href="peritajesindex.php?controller=cursos" class="card card-hover h-100 text-decoration-none">
                <div class="card-body p-4 d-flex align-items-center">

                    <div class="bg-warning-subtle rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">
                        <i class="bi bi-mortarboard-fill text-warning-emphasis fs-3"></i>
                    </div>

                    <div>
                        <h5 class="card-title fw-bold text-dark mb-1">Mis Cursos Asignados</h5>

                        <?php
                        // Asumiendo que $cursos_asignados está cargado y disponible
                        $num_cursos = count($cursos_asignados);
                        $alerta_clase = ($num_cursos > 0) ? 'text-danger fw-bold' : 'text-success';
                        $mensaje_alerta = ($num_cursos > 0) ? '¡Revisa las fechas!' : 'No hay pendientes.';
                        ?>

                        <p class="card-text small mb-0">
                            Tiene <span class="<?= $alerta_clase ?>"><?= $num_cursos ?></span> capacitaciones pendientes o futuras.
                        </p>



                    </div>
                </div>
            </a>
        </div>

        <div class="col animate-card" style="animation-delay: 400ms;">
            <a href="peritajesindex.php?controller=perfil" class="card card-hover h-100 text-decoration-none">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-secondary-subtle rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">
                        <i class="bi bi-person-gear text-secondary-emphasis fs-3"></i>
                    </div>
                    <div>
                        <h5 class="card-title fw-bold text-dark mb-1">Mi Perfil</h5>
                        <p class="card-text small text-muted mb-0">Actualizar información de contacto y cambiar contraseña de acceso.</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col animate-card" style="animation-delay: 300ms;">
            <a href="peritajesindex.php?controller=comparecencias" class="card card-hover h-100 text-decoration-none">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-warning-subtle rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">
                        <i class="bi bi-calendar-event-fill text-warning-emphasis fs-3"></i>
                    </div>
                    <div>
                        <h5 class="card-title fw-bold text-dark mb-1">Mis Comparecencias</h5>
                        <p class="card-text small text-muted mb-0">Consulta tus citaciones a juzgados y ratificaciones pendientes.</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>