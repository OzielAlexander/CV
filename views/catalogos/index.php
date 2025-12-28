<?php
// views/catalogos/index.php
// DISEÑO PREMIUM - Gestión de Catálogos con SweetAlert2
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogos del Sistema</title>
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --fiscalia-blue: #202A44;
            --fiscalia-light-blue: #274CBC;
            --fiscalia-bg: #f8f9fa;
        }

        body { background-color: var(--fiscalia-bg); font-family: 'Inter', sans-serif; }

        /* Animaciones */
        .animate-fade-in { animation: fadeIn 0.5s ease-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        /* Tarjeta de la tabla */
        .table-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
            overflow: hidden;
            border: 1px solid #eef2f7;
        }

        /* Cabecera de tabla */
        .table thead th {
            background-color: var(--fiscalia-blue);
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            padding: 1rem;
            border: none;
        }

        /* Filas de tabla */
        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            color: #495057;
            border-bottom: 1px solid #f1f1f1;
            font-size: 0.9rem;
        }

        .table-hover tbody tr:hover {
            background-color: #f8faff;
            transition: background-color 0.2s ease;
        }

        /* Badges Suaves */
        .badge-soft-success { background-color: rgba(25, 135, 84, 0.1); color: #198754; border: 1px solid rgba(25, 135, 84, 0.2); padding: 0.5em 0.8em; border-radius: 50px; font-weight: 600; }
        .badge-soft-danger { background-color: rgba(220, 53, 69, 0.1); color: #dc3545; border: 1px solid rgba(220, 53, 69, 0.2); padding: 0.5em 0.8em; border-radius: 50px; font-weight: 600; }
        .badge-soft-secondary { background-color: rgba(108, 117, 125, 0.1); color: #6c757d; border: 1px solid rgba(108, 117, 125, 0.2); padding: 0.5em 0.8em; border-radius: 50px; font-weight: 600; }

        /* Buscador Premium */
        .search-input {
            padding-left: 45px;
            border-radius: 50px;
            border: 1px solid #e2e8f0;
            height: 45px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.02);
            transition: all 0.3s ease;
        }
        .search-input:focus {
            border-color: var(--fiscalia-light-blue);
            box-shadow: 0 0 0 4px rgba(39, 76, 188, 0.1);
        }
        .search-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #adb5bd;
            font-size: 1.1rem;
        }

        /* Botones con Gradiente */
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--fiscalia-blue) 0%, var(--fiscalia-light-blue) 100%);
            border: none; color: white;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(32, 42, 68, 0.2);
        }
        .btn-primary-custom:hover {
            opacity: 0.95; transform: translateY(-2px); box-shadow: 0 6px 12px rgba(32, 42, 68, 0.25); color: white;
        }

        /* Header Modal */
        .modal-header-fiscalia {
            background: linear-gradient(135deg, var(--fiscalia-blue) 0%, var(--fiscalia-light-blue) 100%);
            color: white;
        }
    </style>
</head>

<body>
    <div class="container-fluid px-4 animate-fade-in">
        
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 mb-4 gap-3">
            <div>
                <h1 class="h3 fw-bold text-primary mb-0">
                    <i class="bi bi-collection-fill me-2"></i><?= htmlspecialchars($titulo) ?>
                </h1>
                <p class="text-muted small mb-0">Administración del catálogo del sistema</p>
            </div>
            
            <div class="d-flex gap-2 align-items-center w-100 w-md-auto justify-content-md-end">
                <div class="position-relative w-100" style="max-width: 300px;">
                    <i class="bi bi-search search-icon"></i>
                    <input type="text" id="searchInput" class="form-control search-input" placeholder="Buscar registro...">
                </div>

                <button class="btn btn-primary-custom rounded-pill px-4 py-2 fw-medium text-nowrap" onclick="abrirModal('create')">
                    <i class="bi bi-plus-lg me-1"></i> Nuevo
                </button>
                
                <a href="index.php?controller=home" class="btn btn-outline-secondary rounded-circle" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;" title="Volver al Dashboard">
                    <i class="bi bi-arrow-return-left fs-5"></i>
                </a>
            </div>
        </div>
        
        <?php if (isset($_GET['msg'])): ?>
            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    Swal.fire({
                        icon: '<?= ($_GET['status']=='success') ? "success" : "error" ?>',
                        title: '<?= ($_GET['status']=='success') ? "¡Éxito!" : "Error" ?>',
                        text: '<?= htmlspecialchars(urldecode($_GET['msg'])) ?>',
                        timer: 3000,
                        showConfirmButton: false
                    });
                });
            </script>
        <?php endif; ?>

        <div class="table-responsive table-card">
            <table class="table table-hover mb-0" id="catalogoTable">
                <thead>
                    <tr>
                        <th class="ps-4" style="width: 80px;">ID</th>
                        <th>Nombre / Descripción</th>
                        <?php if ($has_status): ?><th class="text-center" style="width: 150px;">Estatus</th><?php endif; ?>
                        <th class="text-end pe-4" style="width: 180px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($registros)): ?>
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                <div class="d-flex flex-column align-items-center">
                                    <i class="bi bi-inbox-fill fs-1 mb-2 opacity-25"></i>
                                    <h6 class="fw-bold">No hay registros</h6>
                                    <p class="small mb-0">Este catálogo está vacío actualmente.</p>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($registros as $row): ?>
                            <tr>
                                <td class="ps-4 text-muted fw-bold small">#<?= $row['id'] ?></td>
                                
                                <td class="fw-medium text-dark">
                                    <?= htmlspecialchars($row['nombre']) ?>
                                </td>
                                
                                <?php if ($has_status): ?>
                                    <td class="text-center">
                                        <?php if ($row['estatus'] == 1): ?>
                                            <span class="badge badge-soft-success">
                                                <i class="bi bi-check-circle me-1"></i>Activo
                                            </span>
                                        <?php else: ?>
                                            <span class="badge badge-soft-secondary">
                                                <i class="bi bi-slash-circle me-1"></i>Inactivo
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                <?php endif; ?>
                                
                                <td class="text-end pe-4">
                                    <div class="btn-group">
                                        <button class="btn btn-sm btn-light text-primary border me-1" 
                                                onclick="abrirModal('update', <?= $row['id'] ?>, '<?= addslashes($row['nombre']) ?>')" 
                                                data-bs-toggle="tooltip" title="Editar">
                                            <i class="bi bi-pencil-square fs-6"></i>
                                        </button>

                                        <?php if ($has_status): ?>
                                            <?php 
                                                $estatusActual = $row['estatus'];
                                                $btnClass = $estatusActual == 1 ? 'text-danger' : 'text-success';
                                                $iconClass = $estatusActual == 1 ? 'bi-toggle-on' : 'bi-toggle-off';
                                                $tooltipTitle = $estatusActual == 1 ? 'Desactivar' : 'Activar';
                                            ?>
                                            <button class="btn btn-sm btn-light border <?= $btnClass ?>" 
                                                    onclick="toggleCatalogoStatus(<?= $row['id'] ?>, <?= $estatusActual ?>, '<?= $tipo ?>')"
                                                    data-bs-toggle="tooltip" title="<?= $tooltipTitle ?>">
                                                <i class="bi <?= $iconClass ?> fs-5"></i>
                                            </button>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-light text-danger border" 
                                                    onclick="deleteCatalogo(<?= $row['id'] ?>, '<?= $tipo ?>')"
                                                    data-bs-toggle="tooltip" title="Eliminar Permanentemente">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="modalCatalogo" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
                <div class="modal-header modal-header-fiscalia">
                    <h5 class="modal-title fw-bold" id="modalTitle">
                        <i class="bi bi-pencil-square me-2"></i>Registro
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="index.php?controller=catalogos" method="POST">
                    <div class="modal-body p-4">
                        <input type="hidden" name="tipo" value="<?= $tipo ?>">
                        <input type="hidden" name="action" id="formAction" value="create">
                        <input type="hidden" name="id" id="itemId">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary small text-uppercase">Nombre / Descripción <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-card-text"></i></span>
                                <input type="text" class="form-control border-start-0 ps-2 bg-light" name="nombre" id="itemNombre" required autocomplete="off" placeholder="Ingrese el valor...">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-top-0 px-4 py-3">
                        <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary-custom px-4 shadow-sm">
                            <i class="bi bi-check-circle-fill me-2"></i>Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
    // Inicializar Tooltips
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
          return new bootstrap.Tooltip(tooltipTriggerEl)
        });
    });

    // Función del Buscador en Tiempo Real
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('#catalogoTable tbody tr');
        
        rows.forEach(row => {
            let text = row.innerText.toLowerCase();
            row.style.display = text.includes(filter) ? '' : 'none';
        });
    });

    // Función para abrir el Modal
    function abrirModal(action, id = null, nombre = '') {
        const modal = new bootstrap.Modal(document.getElementById('modalCatalogo'));
        
        document.getElementById('formAction').value = action;
        document.getElementById('itemId').value = id;
        document.getElementById('itemNombre').value = nombre;
        
        const title = (action === 'create') ? 'Nuevo Registro' : 'Editar Registro';
        document.getElementById('modalTitle').innerHTML = `<i class="bi bi-${action === 'create' ? 'plus-circle' : 'pencil-square'} me-2"></i>${title}`;
        
        modal.show();
        
        // Auto-focus al input
        setTimeout(() => {
            document.getElementById('itemNombre').focus();
        }, 500);
    }

    // 🛑 Función SweetAlert para Toggle Status
    window.toggleCatalogoStatus = function(id, currentStatus, tipo) {
        const actionText = currentStatus == 1 ? 'desactivar' : 'activar';
        const btnColor = currentStatus == 1 ? '#dc3545' : '#198754';

        Swal.fire({
            title: '¿Confirmar acción?',
            text: `Se va a ${actionText} este registro del catálogo.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: btnColor,
            cancelButtonColor: '#6c757d',
            confirmButtonText: `Sí, ${actionText}`,
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                // Crear form dinámico y enviar
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'index.php?controller=catalogos';
                form.innerHTML = `
                    <input type="hidden" name="tipo" value="${tipo}">
                    <input type="hidden" name="action" value="toggle_status">
                    <input type="hidden" name="id" value="${id}">
                    <input type="hidden" name="estatus" value="${currentStatus}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        });
    };

    // 🛑 Función SweetAlert para Eliminar
    window.deleteCatalogo = function(id, tipo) {
        Swal.fire({
            title: '¿Eliminar permanentemente?',
            text: "Esta acción no se puede deshacer. Asegúrese que no esté en uso.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'index.php?controller=catalogos';
                form.innerHTML = `
                    <input type="hidden" name="tipo" value="${tipo}">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="${id}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        });
    };
    </script>
</body>
</html>