<?php
// views/indicios/oficialia_index.php
// $indicios_oficialia (viene del controlador)
// $mensaje_exito y $mensaje_error (opcionales) también vienen del controlador
?>

<style>
    /* (Pego los estilos mejorados de tu solicitud anterior) */
    :root {
        --fiscalia-blue: #202A44;
        --fiscalia-light-blue: #274CBC;
    }
    .card-header-fiscalia {
        background: linear-gradient(135deg, var(--fiscalia-blue) 0%, var(--fiscalia-light-blue) 100%);
        border-bottom: 4px solid var(--fiscalia-blue);
    }
    .card-title-fiscalia { font-weight: 600; }
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    @keyframes slideInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in { animation: fadeIn 0.4s ease-out; }
    .animate-slide-in-up { animation: slideInUp 0.5s ease-out forwards; opacity: 0; }
    .table-modern { border-collapse: separate; border-spacing: 0 8px; }
    .table-modern thead th { background-color: #f8f9fa; color: var(--fiscalia-blue); border: 0; border-bottom: 2px solid #dee2e6; font-weight: 600; text-transform: uppercase; font-size: 0.8rem; }
    .table-modern thead th:first-child { border-radius: 8px 0 0 8px; }
    .table-modern thead th:last-child { border-radius: 0 8px 8px 0; }
    .table-modern tbody tr { background-color: #fff; box-shadow: 0 2px 8px rgba(0,0,0,0.04); border-radius: 8px; }
    .table-modern tbody tr:hover { transform: translateY(-2px); box-shadow: 0 5px 12px rgba(0,0,0,0.08); }
    .table-modern tbody td { padding: 1rem 1rem; vertical-align: middle; border: 0; border-top: 1px solid #eee; border-bottom: 1px solid #eee; }
    .table-modern tbody tr td:first-child { border-left: 1px solid #eee; border-radius: 8px 0 0 8px; }
    .table-modern tbody tr td:last-child { border-right: 1px solid #eee; border-radius: 0 8px 8px 0; }
</style>

<div class="container-fluid mt-4 animate-fade-in">

    <div class="mb-3">
        <?php if (isset($mensaje_exito)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($mensaje_exito) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (isset($mensaje_error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($mensaje_error) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
    </div>

    <div class="card shadow-sm border-0 animate-slide-in-up">
        <div class="card-header card-header-fiscalia text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0 card-title-fiscalia"><i class="fas fa-boxes me-2"></i>Gestión de Indicios (Oficialía)</h5>
            <span class="badge bg-light text-dark fs-6">
                <?php echo count($indicios_oficialia); ?> Indicios bajo mi custodia
            </span>
        </div>
        <div class="card-body">
            <p class="text-muted">
                Esta es la lista de indicios que se encuentran actualmente bajo su custodia.
            </p>

            <div class="table-responsive">
                <table id="tabla_indicios_oficialia" class="table table-modern align-middle" style="width:100%">
                    <thead class="table-light text-uppercase small">
                        <tr>
                            <th>Nomenclatura</th>
                            <th>Descripción</th>
                            <th>Carpeta de Inv.</th>
                            <th>Fecha de Recepción</th>
                            <th>Estatus</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($indicios_oficialia)): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted p-5">
                                    <i class="fas fa-info-circle fa-3x d-block mb-3" style="opacity: 0.5;"></i>
                                    <h5 class="fw-normal">No tiene indicios bajo su custodia actualmente.</h5>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($indicios_oficialia as $indicio): ?>
                                <tr>
                                    <td>
                                        <span class="badge bg-primary fs-6">
                                            <?php echo htmlspecialchars($indicio['nomenclatura'] ?? $indicio['id_indicio']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($indicio['descripcion']); ?></td>
                                    <td><?php echo htmlspecialchars($indicio['carpeta_investigacion'] ?? 'N/A'); ?></td>
                                    <td class="text-nowrap"><?php echo htmlspecialchars($indicio['fecha_recepcion']); ?></td>
                                    <td>
                                        <?php
                                            $estatus_texto = $indicio['nombre_estatus'] ?? 'N/A';
                                            $estatus_clase = 'secondary'; // Default
                                            
                                            if ($indicio['id_estatus_indicio'] == 8) { // Pendiente de Devolución
                                                $estatus_clase = 'warning text-dark';
                                            } elseif ($indicio['id_estatus_indicio'] == 2) { // En Análisis Pericial
                                                $estatus_clase = 'success';
                                            } elseif ($indicio['id_estatus_indicio'] == 1) { // Registrado en Bodega
                                                $estatus_clase = 'dark';
                                            }
                                        ?>
                                        <span class="badge bg-<?= $estatus_clase ?> fs-6"><?= htmlspecialchars($estatus_texto) ?></span>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="oficialia.php?controller=indicios&action=trazabilidad&id=<?php echo $indicio['id_indicio']; ?>" class="btn btn-info btn-sm" title="Ver Trazabilidad">
                                                <i class="fas fa-route"></i>
                                            </a>
                                            <a href="oficialia.php?controller=indicios&action=trazabilidad&id=<?php echo $indicio['id_indicio']; ?>" class="btn btn-warning btn-sm" title="Transferir Custodia">
                                                <i class="fas fa-exchange-alt"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
// Cargar DataTable
$(document).ready(function() {
    $('#tabla_indicios_oficialia').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Spanish.json"
        },
        "order": [[ 3, "desc" ]],
        "pageLength": 10
    });
});
</script>