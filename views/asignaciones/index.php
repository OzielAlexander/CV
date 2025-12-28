<?php session_start(); ?>
<div class="container-fluid">

    <!-- Mensajes -->
    <div class="mb-3">
       <?php if (isset($_SESSION['mensaje_exito'])): ?> <div class="alert alert-success alert-dismissible fade show" role="alert"><i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($_SESSION['mensaje_exito']) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php unset($_SESSION['mensaje_exito']); endif; ?>
       <?php if (isset($_SESSION['mensaje_error'])): ?> <div class="alert alert-danger alert-dismissible fade show" role="alert"><i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($_SESSION['mensaje_error']) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php unset($_SESSION['mensaje_error']); endif; ?>
    </div>

    <div class="card shadow border-0">
        <div class="card-header bg-fiscalia text-white d-flex justify-content-between align-items-center py-2">
            <h5 class="mb-0 card-title-fiscalia"><i class="bi bi-person-plus-fill me-2"></i>Solicitudes Pendientes de Asignar Perito</h5>
            <!-- Opcional: Enlace para ver asignaciones ya realizadas -->
            <!-- <a href="index.php?controller=asignaciones&action=list" class="btn btn-light btn-sm">Ver Asignaciones Realizadas</a> -->
        </div>
        <div class="card-body p-3">
            <div class="table-responsive">
                <table class="table table-hover table-bordered table-striped table-sm align-middle">
                    <thead class="table-dark">
                        <tr class="text-center small">
                            <th style="width:5%"># Sol.</th>
                            <th style="width:20%">Caso (Nomenclatura)</th>
                            <th style="width:20%">Materia Solicitada</th>
                            <th style="width:30%">Descripción Requerida</th>
                            <th style="width:15%">Fecha Solicitud</th>
                            <th style="width:10%">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($pendientes)): ?>
                            <tr><td colspan="6" class="text-center text-muted py-3">No hay solicitudes pendientes de asignar en este momento.</td></tr>
                        <?php else: ?>
                            <?php foreach ($pendientes as $p): ?>
                                <tr class="text-center small">
                                    <th scope="row"><?= htmlspecialchars($p['id_sol_materia']) ?></th>
                                    <td class="text-start"><?= htmlspecialchars($p['caso_nomenclatura']) ?></td>
                                    <td class="text-start fw-bold"><?= htmlspecialchars($p['nombre_materia']) ?></td>
                                    <td class="text-start fst-italic text-muted">"<?= htmlspecialchars($p['descripcion_requerida']) ?>"</td>
                                    <td><?= htmlspecialchars(date('d/m/y H:i', strtotime($p['fecha_solicitud']))) ?></td>
                                    <td>
                                        <!-- Botón para ir al formulario de asignación específico -->
                                        <a href="index.php?controller=asignaciones&action=create&id_sol_materia=<?= $p['id_sol_materia'] ?>" 
                                           class="btn btn-info btn-sm text-white w-100" 
                                           title="Asignar Perito a esta Solicitud">
                                            <i class="bi bi-person-check-fill"></i> Asignar
                                        </a>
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
