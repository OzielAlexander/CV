<?php
// views/notificaciones/index.php
// $pendientes (viene del controlador)
// 🛑 NOTA: Asumimos que SweetAlert2 y Bootstrap JS están cargados en el layout principal.
?>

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
    
    /* --- Diseño Premium --- */
    .card-header-fiscalia {
        background: linear-gradient(135deg, var(--fiscalia-blue) 0%, var(--fiscalia-light-blue) 100%);
        border-bottom: 4px solid var(--fiscalia-blue);
    }
    .card-title-fiscalia { font-weight: 600; }
    .table-card { background: white; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); overflow: hidden; border: 1px solid #eef2f7; }
    
    /* Botones de Acción (Gradiente) */
    .btn-primary-custom {
        background: linear-gradient(135deg, var(--fiscalia-blue) 0%, var(--fiscalia-light-blue) 100%);
        border: none; color: white;
        transition: all 0.3s ease;
        box-shadow: 0 4px 6px rgba(32, 42, 68, 0.2);
    }
    .btn-primary-custom:hover {
        opacity: 0.95; transform: translateY(-1px); box-shadow: 0 6px 12px rgba(32, 42, 68, 0.25); color: white;
    }

    /* --- Estilo de Tabla Moderno --- */
    .table-modern { border-collapse: separate; border-spacing: 0 8px; }
    .table-modern thead th { background-color: var(--fiscalia-blue); color: white; border: 0; font-weight: 600; text-transform: uppercase; font-size: 0.8rem; padding: 1rem; }
    .table-modern tbody tr { background-color: #fff; box-shadow: 0 2px 8px rgba(0,0,0,0.04); border-radius: 8px; transition: all 0.2s ease-out; }
    .table-modern tbody tr:hover { transform: translateY(-2px); box-shadow: 0 5px 12px rgba(0,0,0,0.08); }
    .table-modern tbody td { padding: 1rem 1rem; vertical-align: middle; border: 0; border-top: 1px solid #eee; border-bottom: 1px solid #eee; font-size: 0.9rem; }
</style>

<div class="container-fluid px-4 animate-fade-in">

    <h1 class="mt-4 mb-3 h2 fw-bold text-primary"><i class="bi bi-bell-fill me-2"></i>Notificaciones de Devolución</h1>
    
    <div class="mb-3">
        <?php if (isset($_SESSION['mensaje_exito'])): ?> <div class="alert alert-success alert-dismissible fade show" role="alert"><i class="bi bi-check-circle-fill me-2"></i> <?= htmlspecialchars($_SESSION['mensaje_exito']) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div> <?php unset($_SESSION['mensaje_exito']); ?> <?php endif; ?>
        <?php if (isset($_SESSION['mensaje_error'])): ?> <div class="alert alert-danger alert-dismissible fade show" role="alert"><i class="bi bi-exclamation-triangle-fill me-2"></i> <?= htmlspecialchars($_SESSION['mensaje_error']) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div> <?php unset($_SESSION['mensaje_error']); ?> <?php endif; ?>
    </div>

    <div class="card shadow-sm border-0 animate-slide-in-up table-card">
        <div class="card-header card-header-fiscalia text-white py-3">
            <h5 class="mb-0 card-title-fiscalia">
                Indicios Pendientes de Recepción en Bodega
            </h5>
        </div>
        <div class="card-body">
            <p class="text-muted">La siguiente lista muestra los indicios marcados como Pendiente de Devolución por los peritos y que requieren su confirmación física.</p>
            
            <div class="table-responsive">
                <table class="table table-hover table-modern align-middle">
                    <thead class="table-light text-uppercase small">
                        <tr>
                            <th style="width: 80px;" class="ps-3">ID</th>
                            <th style="width: 150px;">Nomenclatura</th>
                            <th>Descripción</th>
                            <th style="width: 250px;">Perito que Devuelve</th>
                            <th class="text-center" style="width: 200px;">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($pendientes)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted p-5">
                                    <i class="bi bi-check-circle fs-1 d-block mb-3 opacity-50"></i>
                                    <h5 class="fw-normal">No hay devoluciones pendientes.</h5>
                                    <p class="mb-0 small">Todo está en orden en este momento.</p>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($pendientes as $indicio): ?>
                                <tr>
                                    <td class="ps-3 fw-bold text-secondary">#<?= htmlspecialchars($indicio['id_indicio']) ?></td>
                                    <td>
                                        <span class="badge bg-secondary bg-opacity-10 text-dark fw-bold px-3 py-1">
                                            <?= htmlspecialchars($indicio['nomenclatura']) ?>
                                        </span>
                                    </td>
                                    <td class="text-muted small"><?= htmlspecialchars(substr($indicio['descripcion'] ?? 'Sin descripción', 0, 80)) ?>...</td>
                                    <td>
                                        <div class="fw-bold text-dark small"><?= htmlspecialchars($indicio['nombre_perito_entrega']) ?></div>
                                        <span class="text-muted small fst-italic">Solicitud de Devolución</span>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" 
                                                class="btn btn-primary-custom btn-sm px-3 shadow-sm"
                                                onclick="confirmarRecepcion(<?= htmlspecialchars($indicio['id_indicio']) ?>, '<?= htmlspecialchars($indicio['nomenclatura']) ?>')"
                                                title="Confirmar Recepción Física">
                                            <i class="bi bi-check-circle-fill me-1"></i> Confirmar Recepción
                                        </button>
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // 🛑 FUNCIÓN SWEETALERT PARA CONFIRMAR RECEPCIÓN EN BODEGA
    window.confirmarRecepcion = function(id_indicio, nomenclatura) {
        
        if (typeof Swal === 'undefined') {
            alert("Error: La librería de alertas no se cargó. Por favor recargue la página.");
            return;
        }

        Swal.fire({
            title: 'Confirmar Recepción de Indicio',
            html: `¿Ha recibido físicamente el indicio ${nomenclatura}?<br><br>Al confirmar, el estatus del indicio volverá a <strong>"Registrado en Bodega"</strong>.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, CONFIRMAR',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#198754', // Verde de éxito
            cancelButtonColor: '#6c757d',
            customClass: {
                confirmButton: 'btn btn-success shadow-sm px-4', 
                cancelButton: 'btn btn-secondary',
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                // Si confirman, enviamos el formulario oculto al controlador
                submitConfirmacionForm(id_indicio);
            }
        });
    };

    function submitConfirmacionForm(id_indicio) {
        // Crear form dinámico y enviarlo
        const form = document.createElement('form');
        form.method = 'POST';
        // Apuntamos al controlador y acción correcta
        form.action = 'bodegaindex.php?controller=notificaciones&action=confirmar'; 
        form.innerHTML = `
            <input type="hidden" name="id_indicio" value="${id_indicio}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
});
</script>
</body>
</html>