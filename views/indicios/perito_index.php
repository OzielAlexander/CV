<?php
// views/indicios/perito_index.php
// La variable $indicios_perito viene del controlador
// $mensaje_exito y $mensaje_error (opcionales) también vienen del controlador
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Indicios (Perito)</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        /* Colores base de la Fiscalía */
        :root {
            --fiscalia-blue: #202A44;
            --fiscalia-light-blue: #274CBC;
            --proceso: #1E6FD9;
            --finalizado: #28A745;
            --pendiente: #ffc107;
            --proceso-light: #E8F2FF;
            --finalizado-light: #E8F8EC;
            --pendiente-light: #FFF8E1;
            --enviado: #6C757D;
            --enviado-light: #F8F9FA;
        }
        /* Clases de diseño de la Fiscalía */
        .card-header-fiscalia {
            background: linear-gradient(135deg, var(--fiscalia-blue) 0%, var(--fiscalia-light-blue) 100%);
            border-bottom: 4px solid var(--fiscalia-blue);
        }
        .card-title-fiscalia { font-weight: 600; }

        /* --- Animaciones --- */
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-in { animation: fadeIn 0.4s ease-out; }
        .animate-slide-in-up { animation: slideInUp 0.5s ease-out forwards; opacity: 0; }

        /* --- Estilo de Tabla Moderno --- */
        .table-card { background: white; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); overflow: hidden; border: 1px solid #eef2f7; }
        .table-modern { border-collapse: separate; border-spacing: 0 8px; }
        .table-modern thead th { background-color: var(--fiscalia-blue); color: white; border: 0; font-weight: 600; text-transform: uppercase; font-size: 0.8rem; padding: 1rem; }
        .table-modern tbody tr { background-color: #fff; box-shadow: 0 2px 8px rgba(0,0,0,0.04); border-radius: 8px; transition: all 0.2s ease-out; }
        .table-modern tbody tr:hover { transform: translateY(-2px); box-shadow: 0 5px 12px rgba(0,0,0,0.08); }
        .table-modern tbody td { padding: 1rem 1rem; vertical-align: middle; border: 0; border-top: 1px solid #eee; border-bottom: 1px solid #eee; }
        .table-modern tbody tr td:first-child { border-left: 1px solid #eee; border-radius: 8px 0 0 8px; }
        .table-modern tbody tr td:last-child { border-right: 1px solid #eee; border-radius: 0 8px 8px 0; }
        
        /* Badges de estatus */
        .badge-pill-status { padding: 0.5em 0.85em; border-radius: 50rem; font-size: 0.8rem; font-weight: 600; display: inline-flex; align-items: center; gap: 0.4rem; }
        .badge-status-pendiente { background-color: var(--pendiente-light); color: var(--pendiente); }
        .badge-status-proceso { background-color: var(--proceso-light); color: var(--proceso); }
        .badge-status-enviado { background-color: var(--enviado-light); color: var(--enviado); }
        .badge-status-devolucion { background-color: #f7e6ff; color: #9c27b0; } /* Pendiente de Devolución */

        /* ⭐️ ESTILO PARA BOTÓN DE DEVOLUCIÓN ⭐️ */
        .btn-devolver-premium {
            background: linear-gradient(135deg, #0d6efd 0%, #0c63e4 100%); /* Azul fuerte para contraste */
            border: none;
            color: white;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        .btn-devolver-premium:hover:not(:disabled) {
            background: #0c63e4;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
            color: white;
            transform: translateY(-1px);
        }
        .btn-devolver-premium:disabled {
             background: #adb5bd;
             color: #fff;
             opacity: 0.8;
             box-shadow: none;
        }
    </style>
</head>

<body>
<div class="container-fluid mt-4 animate-fade-in">

    <div class="mb-3">
        <?php if (isset($mensaje_exito)): ?> 
            <div class="alert alert-success alert-dismissible fade show" role="alert"><i class="bi bi-check-circle-fill me-2"></i> <?= htmlspecialchars($mensaje_exito) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div> 
        <?php endif; ?>
        <?php if (isset($mensaje_error)): ?> 
            <div class="alert alert-danger alert-dismissible fade show" role="alert"><i class="bi bi-exclamation-triangle-fill me-2"></i> <?= htmlspecialchars($mensaje_error) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div> 
        <?php endif; ?>
    </div>

    <div class="card shadow-sm border-0 animate-slide-in-up">
        <div class="card-header card-header-fiscalia text-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0 card-title-fiscalia"><i class="bi bi-box-seam-fill me-2"></i>Gestión de Indicios (Perito)</h5>
            <span class="badge bg-light text-dark fs-6 rounded-pill px-3 py-2">
                <?php echo count($indicios_perito); ?> Indicios bajo mi custodia
            </span>
        </div>
        <div class="card-body">
            <p class="text-muted">
                Esta es la lista de indicios que se encuentran actualmente bajo su custodia para análisis pericial.
            </p>

            <div class="table-responsive">
                <table id="tabla_indicios_perito" class="table table-modern align-middle" style="width:100%">
                    <thead class="table-light text-uppercase small">
                        <tr>
                            <th style="width: 150px;">Nomenclatura</th>
                            <th>Descripción</th>
                            <th style="width: 120px;">Carpeta de Inv.</th>
                            <th style="width: 150px;">Fecha de Recepción</th>
                            <th style="width: 180px;">Estatus</th>
                            <th class="text-center" style="width: 150px;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($indicios_perito)): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted p-5">
                                    <i class="bi bi-info-circle fa-3x d-block mb-3" style="opacity: 0.5;"></i>
                                    <h5 class="fw-normal">No tiene indicios bajo su custodia actualmente.</h5>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($indicios_perito as $indicio): ?>
                                <tr>
                                    <td class="text-start fw-bold text-primary">
                                        <?php echo htmlspecialchars($indicio['nomenclatura'] ?? $indicio['id_indicio']); ?>
                                    </td>
                                    <td class="text-muted small"><?php echo htmlspecialchars(substr($indicio['descripcion'], 0, 80)); ?>...</td>
                                    <td><?php echo htmlspecialchars($indicio['carpeta_investigacion'] ?? 'N/A'); ?></td>
                                    <td class="text-nowrap small">
                                        <?php echo htmlspecialchars(date('d/m/Y H:i', strtotime($indicio['fecha_recepcion']))); ?>
                                    </td>
                                    <td class="text-center">
                                        <?php
                                            $id_estatus = $indicio['id_estatus_indicio']; 
                                            $estatus_texto = htmlspecialchars($indicio['nombre_estatus'] ?? 'N/A');
                                            $estatus_clase = match((int)$id_estatus) {
                                                2 => 'badge-status-proceso', // En Análisis Pericial
                                                8 => 'badge-status-devolucion', // Pendiente de Devolución
                                                default => 'badge-status-enviado' // Registrado en Bodega, o estatus inicial
                                            };
                                        ?>
                                        <span class="badge-pill-status <?= $estatus_clase ?>">
                                            <?= $estatus_texto ?>
                                        </span>
                                    </td>
                                    
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            
                                            
                                            <?php 
                                                $isDisabled = ($indicio['id_estatus_indicio'] == 8) ? 'disabled' : ''; 
                                                $buttonText = ($indicio['id_estatus_indicio'] == 8) ? '<i class="bi bi-clock"></i> Pendiente' : '<i class="bi bi-arrow-return-left me-1"></i> Devolver';
                                            ?>
                                            <button type="button" 
                                                    class="btn btn-sm btn-devolver-premium shadow-sm border" 
                                                    onclick="confirmarDevolucion(<?= $indicio['id_indicio'] ?>, '<?= addslashes($indicio['nomenclatura']) ?>')"
                                                    title="Solicitar Devolución a Bodega"
                                                    <?= $isDisabled ?> >
                                                <?= $buttonText ?>
                                            </button>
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
document.addEventListener('DOMContentLoaded', function() {
    // 🛑 LÓGICA SWEETALERT PARA SOLICITAR DEVOLUCIÓN
    window.confirmarDevolucion = function(id_indicio, nomenclatura) {
        // Verificar si Swal está cargado (la línea de inclusión está arriba)
        if (typeof Swal === 'undefined') {
            alert("Error: La librería de alertas no se cargó. Por favor recargue la página.");
            return;
        }
        
        Swal.fire({
            title: 'Confirmar Solicitud de Devolución',
            html: `Se solicitará a Bodega la devolución del indicio:<br><strong>${nomenclatura}</strong>.<br><br>¿Desea continuar?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, Solicitar Devolución',
            cancelButtonText: 'Cancelar',
            // Usamos los colores de la fiscalía en el botón
            confirmButtonColor: '#202A44',
            cancelButtonColor: '#6c757d',
            customClass: {
                confirmButton: 'btn btn-primary-custom shadow-sm px-4', // Usamos la clase de gradiente
                cancelButton: 'btn btn-secondary',
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                // Si confirman, enviamos el formulario oculto al controlador
                submitDevolucionForm(id_indicio);
            }
        });
    };

    function submitDevolucionForm(id_indicio) {
        // Crear form dinámico y enviarlo
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'peritajesindex.php?controller=indicios&action=solicitar_devolucion'; 
        form.innerHTML = `<input type="hidden" name="id_indicio" value="${id_indicio}">`;
        document.body.appendChild(form);
        form.submit();
    }

    // Inicializar Datatables (Si el JS de DataTables está cargado en el layout)
    if (typeof $ !== 'undefined' && $.fn.DataTable) {
        $('#tabla_indicios_perito').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Spanish.json"
            },
            "order": [[ 3, "desc" ]], // Ordenar por fecha de recepción
            "pageLength": 10,
            "dom": 'lfrtip' 
        });
    }
});
</script>
</body>
</html>