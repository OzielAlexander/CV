<?php 
// views/cursos/index.php (Tabla detallada de cursos asignados)
// Variables esperadas: $cursos (array de cursos con estado_visual/estado_clase)

// Aseguramos que $cursos esté definido
if (!isset($cursos) || !is_array($cursos)) {
    $cursos = [];
}
?>

<style>
    /* Estilos Premium (Asegurar la existencia de estas variables en tu CSS principal o header) */
    :root {
        --fiscalia-blue: #202A44;
        --fiscalia-light-blue: #274CBC;
        --success-color: #198754;
        --info-color: #0dcaf0;
        --warning-color: #ffc107;
        --hover-bg: #f0f3f6;
    }
    .card-title-fiscalia {
        color: var(--fiscalia-blue);
    }
    .table-row-hover:hover {
        background-color: var(--hover-bg); 
    }
    .status-badge-vigente {
        background-color: #e6f6f8; /* info-subtle */
        color: var(--info-color);
        padding: 4px 8px;
        border-radius: 4px;
        font-weight: 600;
        font-size: 0.85em;
    }
    .status-badge-finalizado {
        background-color: #e6f6e9; /* success-subtle */
        color: var(--success-color);
        padding: 4px 8px;
        border-radius: 4px;
        font-weight: 600;
        font-size: 0.85em;
    }
    /* Estilo para las cabeceras de tabla */
    .table-light th {
        background-color: #f4f6f8 !important;
        border-bottom: 2px solid #e9ecef;
    }
</style>

<div class="container-fluid animate-fade-in">
    
    <div class="d-flex align-items-center justify-content-between mt-4 mb-4">
        <h1 class="h2 fw-bold card-title-fiscalia mb-0">Mis Cursos y Capacitaciones Asignadas</h1>
        
    </div>

    <div class="card shadow border-0">
        <div class="card-body p-4">

            <?php if (empty($cursos)): ?>
                <div class="alert alert-info text-center mt-4">
                    <i class="bi bi-info-circle me-2"></i> No tienes cursos asignados o la lista está vacía.
                </div>
            <?php else: ?>
                
                <p class="text-muted small">
                    Aquí puede consultar el historial de cursos recibidos, las fechas programadas y su estatus.
                </p>

                <div class="table-responsive rounded border">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" class="fw-bold">Título / Área Solicita</th>
                                <th scope="col" class="fw-bold">Materia</th>
                                <th scope="col" class="fw-bold">Fecha Inicio</th>
                                <th scope="col" class="fw-bold">Hora Inicio</th> 
                                <th scope="col" class="fw-bold">Fecha Fin</th>
                                <th scope="col" class="fw-bold">Ponente</th>
                                <th scope="col" class="fw-bold text-center">Estatus</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cursos as $curso): 
                                $estado_clase = $curso['estado_visual'] == 'Finalizado' ? 'status-badge-finalizado' : 'status-badge-vigente';
                                
                                // Usamos los nuevos alias con fecha y hora separada
                                $fecha_inicio_date = htmlspecialchars($curso['fecha_inicio_fmt_date'] ?? 'N/A');
                                $hora_inicio_time = htmlspecialchars($curso['fecha_inicio_fmt_time'] ?? 'N/A');
                                $fecha_fin_date = htmlspecialchars($curso['fecha_fin_fmt_date'] ?? 'N/A');
                            ?>
                                <tr class="table-row-hover">
                                    <td class="fw-medium text-primary-emphasis">
                                        <i class="bi bi-patch-check-fill me-1 text-success small"></i>
                                        <?= htmlspecialchars($curso['area_solicita']) ?>
                                    </td>
                                    <td><?= htmlspecialchars($curso['nombre_materia'] ?? 'General') ?></td>
                                    <td class="text-muted"><?= $fecha_inicio_date ?></td> 
                                    <td class="fw-semibold"><?= $hora_inicio_time ?></td>
                                    <td class="text-muted"><?= $fecha_fin_date ?></td>
                                    <td><?= htmlspecialchars($curso['ponente']) ?></td>
                                    
                                    <td class="text-center">
                                        <span class="<?= $estado_clase ?>">
                                            <?= htmlspecialchars($curso['estado_visual']) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>