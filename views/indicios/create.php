<?php
// views/indicios/create.php (CON MODAL DE LISTA DE SELECCIÓN DE CASOS)
// Variables esperadas: $id_region_usuario, $nombre_usuario_actual, $id_usuario_actual, $nuevo_folio, $regiones, $tipos_indicio, $estatus_indicio, $tipos_ubicacion, $clasificaciones_ubicacion, $materias, $servidores, $embalajes
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Nuevo Indicio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <style>
        :root { 
            --fiscalia-blue: #202A44; 
            --fiscalia-light-blue: #274CBC; 
        }
        .bg-fiscalia { 
            background-color: var(--fiscalia-blue) !important; 
        }
        .text-fiscalia { 
            color: var(--fiscalia-blue) !important; 
        }
        .card-header-fiscalia { 
            background: linear-gradient(135deg, var(--fiscalia-blue) 0%, var(--fiscalia-light-blue) 100%); 
            border-bottom: 4px solid var(--fiscalia-blue); 
        }
        .card-title-fiscalia { 
            font-weight: 600; 
        }
        .btn-primary-custom { 
            background: linear-gradient(135deg, var(--fiscalia-blue) 0%, var(--fiscalia-light-blue) 100%); 
            border: none; 
            color: white; 
        }
        .btn-primary-custom:hover { 
            opacity: 0.9; 
        }
        @keyframes fadeIn { 
            from { opacity: 0; } 
            to { opacity: 1; } 
        }
        @keyframes slideInUp { 
            from { opacity: 0; transform: translateY(20px); } 
            to { opacity: 1; transform: translateY(0); } 
        }
        .animate-fade-in { 
            animation: fadeIn 0.4s ease-out; 
        }
        .animate-slide-in-up { 
            animation: slideInUp 0.5s ease-out forwards; 
            opacity: 0; 
        }
        .form-card-title { 
            color: var(--fiscalia-blue); 
            font-weight: 600; 
            margin-bottom: 1rem; 
            padding-bottom: 0.5rem; 
            border-bottom: 2px solid var(--fiscalia-blue); 
        }
        
        /* Estilo para bloquear visualmente el select si ya tiene región */
        .readonly-select {
            pointer-events: none;
            background-color: #e9ecef;
        }
        
        /* Corrección de sombreado residual */
        #tablaCasos tbody tr.selected,
        #tablaCasos tbody tr.active {
            background-color: transparent !important; 
        }
        
        /* Estilos para DataTables */
        #tablaCasos {
            border-collapse: separate !important;
            border-spacing: 0;
        }
        
        #tablaCasos tbody tr {
            background-color: transparent !important;
        }
        
        #tablaCasos tbody tr:hover {
            background-color: rgba(32, 42, 68, 0.05) !important;
        }
        
        /* Asegurar que el modal esté por encima de todo */
        .modal-backdrop {
            z-index: 1040 !important;
        }
        
        #modalSeleccionCasos {
            z-index: 1050 !important;
        }
        
        /* Estilo para el input de carpeta cuando está bloqueado */
        input[readonly] {
            background-color: #f8f9fa;
            cursor: not-allowed;
        }
        
        /* Mejora visual para el estado del caso */
        #caso-status span.text-success {
            font-weight: bold;
        }
        
        #caso-status span.text-danger {
            font-weight: bold;
        }
    </style>
</head>
<body>
<div class="container-fluid px-4 animate-fade-in">
    
    <form id="formRegistroIndicio" action="bodegaindex.php?controller=indicios&action=store" method="POST">
        <input type="hidden" name="id_caso" id="id_caso" value="">
        
        <div class="card shadow border-0 mb-4">
            <div class="card-header card-header-fiscalia text-white d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 card-title-fiscalia"><i class="bi bi-box-seam me-2"></i>Registro de Nuevo Indicio</h5>
                <div>
                    <a href="bodegaindex.php?controller=indicios" class="btn btn-light btn-sm me-2"><i class="bi bi-x-lg me-1"></i>Cancelar</a>
                    <button type="submit" class="btn btn-success btn-sm"><i class="bi bi-check-circle-fill me-1"></i>Registrar Indicio</button>
                </div>
            </div>
            
            <div class="card-body p-4" style="background-color: #f8f9fa;">
                
                <div class="card mb-4 border-light shadow-sm animate-slide-in-up" style="animation-delay: 100ms;">
                    <div class="card-body p-3 p-md-4">
                        <h6 class="form-card-title"><i class="bi bi-info-circle-fill me-2"></i>Información General</h6>
                        <div class="row g-3">
                            
                            <div class="col-md-6">
                                <label for="carpeta_investigacion" class="form-label fw-bold">Carpeta / Expediente <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" class="form-control" name="carpeta_investigacion" id="carpeta_investigacion" placeholder="Expediente/Carpeta (Texto Libre)" required>
                                    
                                    <button class="btn btn-primary-custom" type="button" data-bs-toggle="modal" data-bs-target="#modalSeleccionCasos" id="btn-abrir-busqueda-caso">
                                        <i class="bi bi-list-columns-reverse"></i> Seleccionar Caso
                                    </button>
                                </div>
                                <small id="caso-status" class="form-text mt-1 fw-bold d-block">
                                    Estado: <span class="text-danger">No asociado</span>
                                </small>
                            </div>

                            <div class="col-md-3">
                                <label for="id_region" class="form-label fw-bold">Región <span class="text-danger">*</span></label>
                                <?php 
                                    $region_fija = ($id_region_usuario > 0) ? 'readonly-select' : '';
                                ?>
                                <select class="form-select <?= $region_fija ?>" name="id_region" id="id_region" required tabindex="<?= ($id_region_usuario > 0) ? '-1' : '0' ?>">
                                    <option value="" disabled <?= ($id_region_usuario == 0) ? 'selected' : '' ?>>Selecciona...</option>
                                    <?php foreach ($regiones as $region): ?> 
                                        <option value="<?= htmlspecialchars($region['id_region']) ?>" 
                                            <?= ($id_region_usuario == $region['id_region']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($region['nombre_region']) ?>
                                        </option> 
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="col-md-3">
                                <label for="nomenclatura" class="form-label fw-bold">Folio Indicio (Automático) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control bg-light" name="nomenclatura" id="nomenclatura" value="<?= htmlspecialchars($nuevo_folio) ?>" readonly required>
                            </div>
                            
                            <div class="col-md-4">
                                <label for="folio_oficialia" class="form-label fw-bold">Folio Oficialía</label>
                                <input type="text" class="form-control" name="folio_oficialia" id="folio_oficialia" placeholder="Folio de oficialía...">
                            </div>

                            <div class="col-md-4">
                                <label for="id_tipo_indicio" class="form-label fw-bold">Clasificación Indicio <span class="text-danger">*</span></label>
                                <select class="form-select" name="id_tipo_indicio" required>
                                    <option value="" selected disabled>Selecciona...</option>
                                    <?php foreach ($tipos_indicio as $tipo): ?> 
                                        <option value="<?= htmlspecialchars($tipo['id_tipo_indicio']) ?>"><?= htmlspecialchars($tipo['nombre_tipo_indicio']) ?></option> 
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="id_estatus_indicio" class="form-label fw-bold">Status Indicio <span class="text-danger">*</span></label>
                                <select class="form-select" name="id_estatus_indicio" required>
                                    <option value="" selected disabled>Selecciona...</option>
                                    <?php foreach ($estatus_indicio as $estatus): ?> 
                                        <option value="<?= htmlspecialchars($estatus['id_estatus_indicio']) ?>"><?= htmlspecialchars($estatus['nombre_estatus']) ?></option> 
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4 border-light shadow-sm animate-slide-in-up" style="animation-delay: 200ms;">
                    <div class="card-body p-3 p-md-4">
                        <h6 class="form-card-title"><i class="bi bi-archive-fill me-2"></i>Datos de Recepción</h6>
                         <div class="row g-3">
                            <div class="col-md-9">
                                <label for="descripcion" class="form-label fw-bold">Descripción Indicio <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="descripcion" rows="2" placeholder="Describe el indicio..." required></textarea>
                            </div>
                            <div class="col-md-3">
                                <label for="cantidad" class="form-label fw-bold">Cantidad <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="cantidad" value="1" min="1" required>
                            </div>
                            <div class="col-md-4">
                                <label for="fecha_hora_registro" class="form-label fw-bold">Fecha Recepción <span class="text-danger">*</span></label>
                                <input type="datetime-local" class="form-control" name="fecha_hora_registro" required>
                            </div>
                            
                            <div class="col-md-8">
                                <label for="id_embalaje" class="form-label fw-bold">Condiciones Embalaje <span class="text-danger">*</span></label>
                                <select class="form-select" name="id_embalaje" required>
                                    <option value="" selected disabled>Selecciona embalaje...</option>
                                    <?php if(isset($embalajes)): foreach ($embalajes as $emb): ?> 
                                        <option value="<?= htmlspecialchars($emb['id_embalaje']) ?>"><?= htmlspecialchars($emb['nombre_embalaje']) ?></option> 
                                    <?php endforeach; endif; ?>
                                </select>
                                <input type="text" class="form-control mt-2" name="condiciones_embalaje" placeholder="Detalles adicionales (opcional)...">
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card mb-4 border-light shadow-sm animate-slide-in-up" style="animation-delay: 300ms;">
                    <div class="card-body p-3 p-md-4">
                        <h6 class="form-card-title"><i class="bi bi-geo-alt-fill me-2"></i>Ubicación y Asunto</h6>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="id_tipo_ubicacion" class="form-label fw-bold">Tipo Ubicación <span class="text-danger">*</span></label>
                                <select class="form-select" name="id_tipo_ubicacion" required>
                                    <option value="" selected disabled>Selecciona...</option>
                                    <?php foreach ($tipos_ubicacion as $tu): ?> 
                                        <option value="<?= htmlspecialchars($tu['id_tipo_ubicacion']) ?>">
                                            <?= htmlspecialchars($tu['nombre_tipo_ubicacion']) ?>
                                        </option> 
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="id_clasificacion_ubicacion" class="form-label fw-bold">Clasif. Ubicación <span class="text-danger">*</span></label>
                                <select class="form-select" name="id_clasificacion_ubicacion" required>
                                    <option value="" selected disabled>Selecciona...</option>
                                    <?php foreach ($clasificaciones_ubicacion as $cu): ?> 
                                        <option value="<?= htmlspecialchars($cu['id_clasificacion_ubicacion']) ?>">
                                            <?= htmlspecialchars($cu['nombre_clasificacion']) ?>
                                        </option> 
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="asunto" class="form-label fw-bold">Asunto <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="asunto" id="asunto" placeholder="Asunto relacionado..." required>
                            </div>
                            <div class="col-md-12">
                                <label for="ubicacion_lugar" class="form-label fw-bold">Descrip. Ubicación Indicio <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="ubicacion_lugar" rows="2" placeholder="Describe dónde se encontró..." required></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4 border-light shadow-sm animate-slide-in-up" style="animation-delay: 400ms;">
                    <div class="card-body p-3 p-md-4">
                        <h6 class="form-card-title"><i class="bi bi-people-fill me-2"></i>Materia y Entrega Inicial</h6>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="id_materia" class="form-label fw-bold">Materia <span class="text-danger">*</span></label>
                                <select class="form-select" name="id_materia" id="id_materia" required>
                                    <option value="" selected disabled>Selecciona...</option>
                                    <?php foreach ($materias as $materia): ?> 
                                        <option value="<?= htmlspecialchars($materia['id_materia']) ?>">
                                            <?= htmlspecialchars($materia['nombre_materia']) ?>
                                        </option> 
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="col-md-4">
                                <label for="servidor_entrega_input" class="form-label fw-bold">Nombre Quien Entrega <span class="text-danger">*</span></label>
                                <input class="form-control" list="servidoresEntregaList" id="servidor_entrega_input" placeholder="Escribe para buscar..." autocomplete="off" required>
                                <datalist id="servidoresEntregaList">
                                    <?php foreach($servidores as $s): ?> 
                                        <option value="<?= htmlspecialchars($s['nombre_completo']) ?>" data-id="<?= htmlspecialchars($s['id_servidor']) ?>">
                                            <?= htmlspecialchars($s['institucion_cargo']) ?>
                                        </option> 
                                    <?php endforeach; ?>
                                </datalist>
                                <input type="hidden" name="id_servidor_entrega_inicial" id="id_servidor_entrega_inicial">
                            </div>

                            <div class="col-md-4">
                                <label for="servidor_recibe_display" class="form-label fw-bold">Nombre Quien Recibe (Usted) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control bg-light" id="servidor_recibe_display" value="<?= htmlspecialchars($nombre_usuario_actual) ?>" readonly>
                                <input type="hidden" name="id_servidor_recibe_inicial" value="<?= htmlspecialchars($id_usuario_actual) ?>">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-light shadow-sm animate-slide-in-up" style="animation-delay: 500ms;">
                    <div class="card-body p-3 p-md-4">
                        <h6 class="form-card-title"><i class="bi bi-chat-left-text me-2"></i>Observaciones y Salida</h6>
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label for="observaciones" class="form-label fw-bold">Observaciones (Opcional)</label>
                                <textarea class="form-control" name="observaciones" rows="2" placeholder="Añade observaciones..."></textarea>
                            </div>
                            <div class="col-md-4">
                                <label for="fecha_salida" class="form-label fw-bold">Fecha de Salida (Opcional)</label>
                                <input type="datetime-local" class="form-control" name="fecha_salida">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 animate-slide-in-up" style="animation-delay: 600ms;">
                    <a href="bodegaindex.php?controller=indicios" class="btn btn-secondary btn-lg"><i class="bi bi-x-circle me-1"></i>Cancelar</a>
                    <button type="submit" class="btn btn-primary-custom btn-lg"><i class="bi bi-check-circle-fill me-1"></i>Registrar Indicio</button>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Modal para selección de casos -->
<div class="modal fade" id="modalSeleccionCasos" tabindex="-1" aria-labelledby="modalSeleccionCasosLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-fiscalia text-white py-3">
                <h5 class="modal-title fw-bold" id="modalSeleccionCasosLabel">
                    <i class="bi bi-list-columns-reverse me-2"></i>Seleccionar Expediente o Carpeta
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h6 class="text-fiscalia fw-bold mb-3">Filtro de Casos</h6>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="filtro_fecha_inicio" class="form-label small text-muted">Fecha de Registro: Desde</label>
                                <input type="date" class="form-control" id="filtro_fecha_inicio">
                            </div>
                            <div class="col-md-4">
                                <label for="filtro_fecha_fin" class="form-label small text-muted">Fecha de Registro: Hasta</label>
                                <input type="date" class="form-control" id="filtro_fecha_fin">
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button id="btnAplicarFiltrosCasos" class="btn btn-info text-white w-100 fw-bold">
                                    <i class="bi bi-funnel-fill me-1"></i> Aplicar Filtros
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="tablaCasos" class="table table-striped table-hover align-middle" style="width:100%">
                        <thead class="bg-light">
                            <tr>
                                <th>Expediente/Carpeta</th>
                                <th>Oficio</th>
                                <th>Fecha Registro</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Los datos se cargan via AJAX -->
                        </tbody>
                    </table>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- Scripts en el orden CORRECTO -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Variables globales
let dataTableCasos = null;
let modalSeleccionCasosInstance = null;

// Document Ready
$(document).ready(function() {
    // Variables del formulario
    const inputCarpeta = $('#carpeta_investigacion');
    const inputIdCaso = $('#id_caso');
    const inputAsunto = $('#asunto');
    const inputFolioOficialia = $('#folio_oficialia');
    const casoStatusSpan = $('#caso-status span');
    
    // Inicializar modal
    const modalElement = document.getElementById('modalSeleccionCasos');
    if (modalElement) {
        modalSeleccionCasosInstance = new bootstrap.Modal(modalElement);
        
        // Evento cuando se muestra el modal
        $(modalElement).on('show.bs.modal', function() {
            // Limpiar DataTable si existe
            if (dataTableCasos && $.fn.DataTable.isDataTable('#tablaCasos')) {
                dataTableCasos.destroy();
                dataTableCasos = null;
                $('#tablaCasos').empty();
            }
        });
        
        // Evento cuando se muestra completamente el modal
        $(modalElement).on('shown.bs.modal', function() {
            // Inicializar DataTable
            initializeDataTable();
        });
        
        // Evento cuando se oculta el modal
        $(modalElement).on('hidden.bs.modal', function() {
            // Limpiar DataTable
            if (dataTableCasos && $.fn.DataTable.isDataTable('#tablaCasos')) {
                dataTableCasos.destroy();
                dataTableCasos = null;
            }
            $('#tablaCasos tbody').empty();
            
            // Limpiar clases de Bootstrap
            $('body').removeClass('modal-open');
            $('.modal-backdrop').remove();
        });
    }
    
    // Función para inicializar DataTable
    function initializeDataTable() {
        dataTableCasos = $('#tablaCasos').DataTable({
            "processing": true,
            "serverSide": true,
            "ajax": {
                "url": "bodegaindex.php?controller=indicios&action=get_all_casos",
                "type": "GET",
                "data": function(d) {
                    // Agregar filtros personalizados
                    d.fecha_inicio = $('#filtro_fecha_inicio').val();
                    d.fecha_fin = $('#filtro_fecha_fin').val();
                    return d;
                },
                "error": function(xhr, error, thrown) {
                    console.error("Error al cargar casos:", error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'No se pudieron cargar los casos. Intente nuevamente.'
                    });
                }
            },
            "columns": [
                { 
                    "data": "expediente_num",
                    "render": function(data, type, row) {
                        return `<span class="fw-bold">${data}</span>`;
                    }
                },
                { 
                    "data": "num_oficio",
                    "render": function(data, type, row) {
                        return data || '-';
                    }
                },
                { 
                    "data": "fecha_registro",
                    "render": function(data, type, row) {
                        return new Date(data).toLocaleDateString('es-MX');
                    }
                },
                { 
                    "data": "id_caso",
                    "orderable": false,
                    "render": function(data, type, row) {
                        return `
                            <button class="btn btn-sm btn-success btn-select-caso" 
                                    data-id="${data}"
                                    data-expediente="${row.expediente_num}"
                                    data-oficio="${row.num_oficio || ''}">
                                <i class="bi bi-hand-index-thumb me-1"></i> Seleccionar
                            </button>
                        `;
                    }
                }
            ],
            "order": [[2, "desc"]],
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
            },
            "pageLength": 10,
            "responsive": true,
            "drawCallback": function(settings) {
                // Remover cualquier clase residual de selección
                $('#tablaCasos tbody tr').removeClass('selected active');
            }
        });
        
        // Delegación de eventos para los botones de selección
        $('#tablaCasos').on('click', '.btn-select-caso', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const idCaso = $(this).data('id');
            const expediente = $(this).data('expediente');
            const oficio = $(this).data('oficio');
            
            seleccionarCaso(idCaso, expediente, oficio);
        });
    }
    
    // Función para seleccionar un caso
    function seleccionarCaso(idCaso, expediente, oficio) {
        if (idCaso && expediente) {
            // Asociar el caso
            inputIdCaso.val(idCaso);
            inputCarpeta.val(expediente).prop('readonly', true);
            inputFolioOficialia.val(oficio || '');
            
            if (inputAsunto.length) {
                inputAsunto.val(`RELACIONADO A EXPEDIENTE: ${expediente}`);
            }
            
            // Actualizar estado visual
            casoStatusSpan.text(`Asociado a ID: ${idCaso}`);
            casoStatusSpan.removeClass('text-danger text-warning').addClass('text-success');
            
            // Cerrar el modal
            if (modalSeleccionCasosInstance) {
                modalSeleccionCasosInstance.hide();
            }
            
            // Limpiar el estado del modal después de cerrar
            setTimeout(() => {
                if (dataTableCasos && $.fn.DataTable.isDataTable('#tablaCasos')) {
                    dataTableCasos.destroy();
                    dataTableCasos = null;
                }
                $('#tablaCasos tbody').empty();
            }, 300);
        }
    }
    
    // Botón para aplicar filtros
    $('#btnAplicarFiltrosCasos').on('click', function() {
        if (dataTableCasos) {
            dataTableCasos.ajax.reload();
        }
    });
    
    // Permitir re-asociación al hacer clic en el input de carpeta
    inputCarpeta.on('click', function() {
        if ($(this).prop('readOnly')) {
            // Limpiar la asociación actual
            inputIdCaso.val('');
            $(this).prop('readOnly', false);
            
            // Actualizar estado visual
            casoStatusSpan.text('No asociado (Se registrará como nuevo)');
            casoStatusSpan.removeClass('text-success').addClass('text-danger');
            
            // Limpiar campos relacionados
            inputFolioOficialia.val('');
            if (inputAsunto.length) {
                inputAsunto.val('');
            }
        }
    });
    
    // Lógica para el folio dinámico
    const regionSelect = document.getElementById('id_region');
    const folioInput = document.getElementById('nomenclatura');
    
    if (regionSelect && !regionSelect.classList.contains('readonly-select')) {
        regionSelect.addEventListener('change', function() {
            const idRegion = this.value;
            if (!idRegion) return;
            
            folioInput.value = 'Calculando...';
            
            fetch(`bodegaindex.php?controller=indicios&action=get_folio_preview&id_region=${idRegion}`)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        folioInput.value = data.folio;
                    }
                })
                .catch(err => console.error(err));
        });
    }
    
    // Lógica de autocompletar para servidores
    $('#servidor_entrega_input').on('input', function() {
        const inputValue = $(this).val();
        const option = $(`#servidoresEntregaList option[value="${inputValue}"]`);
        
        if (option.length) {
            $('#id_servidor_entrega_inicial').val(option.data('id'));
        } else {
            $('#id_servidor_entrega_inicial').val('');
        }
    });
    
    // Manejar el cambio en el datalist
    $('#servidor_entrega_input').on('change', function() {
        if ($(this).val() === '') {
            $('#id_servidor_entrega_inicial').val('');
        }
    });
    
    // Validación del formulario antes de enviar
    $('#formRegistroIndicio').on('submit', function(e) {
        // Validar que si hay id_caso, también haya carpeta_investigacion
        const idCaso = inputIdCaso.val();
        const carpeta = inputCarpeta.val();
        
        if (idCaso && !carpeta) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Hay un problema con la asociación del caso. Por favor, verifique.'
            });
            return false;
        }
        
        // Validar que el servidor que entrega esté seleccionado correctamente
        const servidorInput = $('#servidor_entrega_input').val();
        const servidorHidden = $('#id_servidor_entrega_inicial').val();
        
        if (servidorInput && !servidorHidden) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Servidor no válido',
                text: 'Por favor, seleccione un servidor válido de la lista.'
            });
            return false;
        }
        
        return true;
    });
});
</script>
</body>
</html>