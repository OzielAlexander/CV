<?php
// views/comparecencia/perito_list.php
// Listado de comparecencias/citaciones para el Perito
// Variable esperada: $mis_citas (array asociativo con datos ya preparados por el controlador)

if (!isset($mis_citas) || !is_array($mis_citas)) {
    $mis_citas = [];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Comparecencias | Peritajes</title>

    <!-- Bootstrap Icons (asegúrate de tenerlo cargado en el layout general o aquí si es independiente) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --fiscalia-blue: #202A44;
            --fiscalia-light-blue: #274CBC;
            --soft-bg: #f8faff;
        }

        .page-title {
            color: var(--fiscalia-blue);
        }

        .table-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            border: 1px solid #e9ecef;
        }

        .table thead th {
            background-color: var(--fiscalia-blue);
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.785rem;
            letter-spacing: 0.5px;
            padding: 1rem;
        }

        .table tbody tr:hover {
            background-color: var(--soft-bg);
            transition: background-color 0.2s ease;
        }

        .badge {
            font-size: 0.85rem;
            padding: 0.5em 1em;
            border-radius: 50px;
            font-weight: 600;
        }

        .badge-programada   { background: #e3f2fd; color: var(--fiscalia-light-blue); }
        .badge-urgente      { background: #fff8e6; color: #b45309; border: 1px solid #ffecb5; animation: pulse 2s infinite; }
        .badge-vencida      { background: #f8d7da; color: #842029; border: 1px solid #f5c6cb; }
        .badge-asistio      { background: #d1e7dd; color: #0f5132; }
        .badge-cancelada    { background: #e2e3e5; color: #6c757d; }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        .empty-state {
            padding: 4rem 2rem;
            color: #6c757d;
        }

        .empty-state i {
            font-size: 4rem;
            opacity: 0.3;
        }
    </style>
</head>
<body>

<div class="container-fluid px-4 py-5">
    <!-- Encabezado -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold page-title mb-1">
                <i class="bi bi-calendar-check-fill me-2"></i>
                Mis Comparecencias
            </h2>
            <p class="text-muted mb-0">Citaciones y ratificaciones asignadas a tu persona</p>
        </div>
        <a href="peritajesindex.php" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm">
            <i class="bi bi-arrow-left me-2"></i>Volver al Panel
        </a>
    </div>

    <!-- Tabla -->
    <div class="table-responsive table-card">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Fecha y Hora</th>
                    <th>Nomenclatura / Carpeta</th>
                    <th>Lugar de Traslado</th>
                    <th>Observaciones</th>
                    <th class="text-center">Estatus</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($mis_citas)): ?>
                    <tr>
                        <td colspan="5" class="text-center empty-state">
                            <i class="bi bi-calendar-x d-block mb-3"></i>
                            <h5 class="text-muted">Sin comparecencias programadas</h5>
                            <p class="mb-0">Cuando te asignen una citación, aparecerá aquí.</p>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($mis_citas as $cita): ?>
                        <?php
                        // Valores seguros con fallback
                        $fechaFmt       = htmlspecialchars($cita['fecha_hora_fmt'] ?? 'Sin fecha');
                        $nomenclatura   = htmlspecialchars($cita['nomenclatura'] ?? 'S/N');
                        $expediente     = htmlspecialchars($cita['expediente_num'] ?? 'S/D');
                        $lugar          = htmlspecialchars($cita['lugar_traslado'] ?? 'No especificado');
                        $observaciones  = htmlspecialchars($cita['observaciones'] ?? '-');
                        $estatus        = htmlspecialchars($cita['nombre_estatus'] ?? 'Pendiente');
                        $claseBadge     = $cita['estado_clase'] ?? 'badge-programada'; // por defecto
                        ?>
                        <tr>
                            <td class="ps-4 fw-bold text-dark">
                                <i class="bi bi-clock-history text-muted me-2"></i>
                                <?= $fechaFmt ?>
                            </td>
                            <td>
                                <div class="fw-bold text-primary"><?= $nomenclatura ?></div>
                                <small class="text-muted">Exp: <?= $expediente ?></small>
                            </td>
                            <td>
                                <i class="bi bi-geo-alt-fill text-danger me-2"></i>
                                <?= $lugar ?>
                            </td>
                            <td class="small text-muted" style="max-width: 280px; word-break: break-word;">
                                <?= $observaciones === '-' ? '<em class="text-muted">Sin observaciones</em>' : $observaciones ?>
                            </td>
                            <td class="text-center">
                                <span class="badge <?= $claseBadge ?>">
                                    <?= $estatus ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>