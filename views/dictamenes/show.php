<?php
/*
 * VISTA: views/dictamenes/show.php
 * VERSIÓN MEJORADA (Diseño completo de la Fiscalía)
 * La variable $dictamen viene del DictamenesController
 */
?>

<style>
    /* Colores base de la Fiscalía */
    :root {
        --fiscalia-blue: #202A44;
        --fiscalia-light-blue: #274CBC;
        --fiscalia-gray: #878B8F;
    }

    /* Clases de diseño de la Fiscalía */
    .bg-fiscalia { 
        background-color: var(--fiscalia-blue) !important; 
    }
    .text-fiscalia { 
        color: var(--fiscalia-blue) !important; 
    }
    .card-header-fiscalia {
        background: linear-gradient(135deg, var(--fiscalia-blue) 0%, #274CBC 100%);
        border-bottom: 4px solid var(--fiscalia-blue);
    }
    .card-title-fiscalia {
        font-weight: 600;
    }

    /* Animación de fundido y deslizamiento */
    @keyframes fadeInSlideUp {
        from {
            opacity: 0;
            transform: translateY(15px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .animate-fade-in {
        animation: fadeInSlideUp 0.5s ease-out;
    }

    /* Estilo de las tarjetas de detalle */
    .dictamen-detalle-card {
        background-color: #fff;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }
    .dictamen-header {
        background-color: #f8f9fa;
        border-bottom: 1px solid #e0e0e0;
        padding: 1rem 1.5rem;
    }
    .dictamen-body {
        padding: 1.5rem;
    }
    .dictamen-seccion {
        margin-bottom: 1.5rem;
    }
    .dictamen-seccion h6 {
        color: var(--fiscalia-blue, #202A44);
        font-weight: 700;
        border-bottom: 2px solid var(--fiscalia-blue, #202A44);
        padding-bottom: 0.5rem;
        margin-bottom: 1rem;
    }
    /* Estilo para mostrar el texto con saltos de línea */
    .dictamen-seccion p {
        background-color: #fdfdfd;
        padding: 1rem;
        border-radius: 6px;
        border: 1px solid #eee;
        white-space: pre-wrap; /* Respeta los saltos de línea */
        font-family: monospace;
        color: #333;
    }
    /* Estilo para los items de info general */
    .detalle-item {
        margin-bottom: 0.5rem;
    }
    .detalle-label {
        font-weight: 600;
        color: #555;
    }
    .detalle-valor {
        color: #212121;
    }
</style>

<div class="container-fluid animate-fade-in">

    <?php if (isset($dictamen) && $dictamen): ?>
        
        <div class="card shadow border-0 mb-4">
            <div class="card-header card-header-fiscalia text-white d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 card-title-fiscalia"><i class="bi bi-file-earmark-text-fill me-2"></i>Detalles del Dictamen Finalizado</h5>
                <a href="peritajesindex.php?controller=dictamenes" class="btn btn-light btn-sm">
                    <i class="bi bi-arrow-left-circle me-1"></i>Volver a la lista
                </a>
            </div>
        </div>

        <div class="row g-4">
            
            <div class="col-lg-4">
                <div class="card dictamen-detalle-card h-100">
                    <div class="dictamen-header">
                        <h5 class="mb-0 text-dark"><i class="bi bi-info-circle-fill me-2 text-primary"></i>Información General</h5>
                    </div>
                    <div class="dictamen-body">
                        <div class="detalle-item">
                            <span class="detalle-label">Nomenclatura del Caso:</span>
                            <span class="detalle-valor d-block"><?= htmlspecialchars($dictamen['caso_nomenclatura']) ?></span>
                        </div>
                        <hr class="my-3">
                        <div class="detalle-item">
                            <span class="detalle-label">Elaborado por:</span>
                            <span class="detalle-valor d-block"><?= htmlspecialchars($dictamen['nombre_perito']) ?></span>
                        </div>
                        <hr class="my-3">
                        <div class="detalle-item">
                            <span class="detalle-label">Fecha de Solicitud:</span>
                            <span class="detalle-valor d-block"><?= htmlspecialchars(date('d/m/Y H:i', strtotime($dictamen['fecha_solicitud']))) ?></span>
                        </div>
                        <hr class="my-3">
                        <div class="detalle-item">
                            <span class="detalle-label">Fecha de Elaboración:</span>
                            <span class="detalle-valor d-block"><?= htmlspecialchars(date('d/m/Y', strtotime($dictamen['fecha_elaboracion']))) ?></span>
                        </div>
                        
                        <?php if (!empty($dictamen['ruta_documento_pdf'])): ?>
                            <hr class="my-3">
                            <div class="mt-3">
                                <span class="detalle-label d-block mb-2">Documento Adjunto:</span>
                                <a href="<?= htmlspecialchars($dictamen['ruta_documento_pdf']) ?>" target="_blank" class="btn btn-danger w-100">
                                    <i class="bi bi-file-earmark-pdf-fill me-2"></i> Ver PDF Adjunto
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card dictamen-detalle-card h-100">
                    <div class="dictamen-header">
                        <h5 class="mb-0 text-dark"><i class="bi bi-journal-richtext me-2 text-primary"></i>Contenido del Dictamen</h5>
                    </div>
                    <div class="dictamen-body">
                        <div class="dictamen-seccion">
                            <h6>Metodología Utilizada</h6>
                            <p><?= htmlspecialchars($dictamen['metodologia_usada']) ?></p>
                        </div>
                        
                        <div class="dictamen-seccion">
                            <h6>Conclusiones</h6>
                            <p><?= htmlspecialchars($dictamen['conclusiones']) ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <?php else: ?>
        <div class="alert alert-danger">
            <h4 class="alert-heading">Error</h4>
            <p>No se pudieron cargar los detalles del dictamen. Es posible que no exista.</p>
            <a href="peritajesindex.php?controller=dictamenes" class="btn btn-danger"><i class="bi bi-arrow-left-circle me-1"></i>Volver a la lista</a>
        </div>
    <?php endif; ?>
</div>