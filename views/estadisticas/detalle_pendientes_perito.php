<?php
// views/estadisticas/detalle_pendientes_perito.php
// Variables esperadas: $perito_id, $perito_nombre, $materias
// Mensajes de error (opcionales) vienen por URL: $mensaje_error
$mensaje_error = $_GET['mensaje_error'] ?? null;
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.23/jspdf.plugin.autotable.min.js"></script>

<style>
    /* Estilos de la Fiscalía */
    :root {
        --fiscalia-blue: #202A44;
        --fiscalia-light-blue: #274CBC;
        --fiscalia-danger: #dc3545;
        --bg-color: #f7f9fc;
    }
    
    body { background-color: var(--bg-color); }
    
    /* Diseño del Encabezado */
    .header-panel {
        /* Usamos el azul de la fiscalía en el degradado */
        background: linear-gradient(90deg, #fff 0%, #fff 70%, var(--fiscalia-light-blue) 100%);
        padding: 1.5rem 0;
        border-bottom: 2px solid var(--fiscalia-blue);
    }

    /* Botón Volver (Blanco con Azul) - Mayor Contraste */
    .btn-volver-custom {
        background-color: white !important;
        border: 1px solid var(--fiscalia-light-blue) !important;
        color: var(--fiscalia-light-blue) !important;
        transition: all 0.2s;
    }
    .btn-volver-custom:hover {
        background-color: var(--fiscalia-light-blue) !important;
        color: white !important;
    }

    /* Estilos generales de la interfaz */
    .card-title-perito { font-weight: 700; color: var(--fiscalia-blue); }
    
    /* Estilos mejorados para DataTables */
    .dataTables_wrapper .dataTables_filter input,
    .dataTables_wrapper .dataTables_length select { 
        border-radius: 8px; 
        border: 1px solid #dee2e6; 
        padding: 8px 12px;
        transition: border-color 0.2s;
    }
    .table-striped > tbody > tr:nth-of-type(odd) > * {
        background-color: #f0f3f8;
    }
    .badge-status-detail {
        padding: 0.6em 1.2em;
        border-radius: 50px;
        font-weight: 700;
        min-width: 110px;
    }
    /* Estilo para la columna de acciones en la tabla */
    #tablaPendientesPerito thead th:last-child {
        width: 100px; 
    }
</style>

<div class="container-fluid header-panel">
    <div class="d-flex justify-content-between align-items-center px-4">
        <div>
            <h1 class="h2 fw-bold mb-0" style="color: var(--fiscalia-blue);">
                <i class="bi bi-search-heart-fill me-2" style="color: var(--fiscalia-danger);"></i>
                Asignaciones Detalladas
            </h1>
            <p class="text-secondary mb-0 mt-1">
                Filtro de Dictámenes para: 
                <span class="fw-bold" style="color: var(--fiscalia-danger);"><?= htmlspecialchars($perito_nombre ?? 'Perito Desconocido') ?></span>
                <input type="hidden" id="peritoId" value="<?= htmlspecialchars($perito_id) ?>">
            </p>
        </div>
        <a href="index.php?controller=estadisticas&action=dictamenes_entregados" class="btn btn-volver-custom shadow-lg fw-bold px-4 py-2">
            <i class="bi bi-arrow-left-circle-fill me-1"></i> Volver a Resumen
        </a>
    </div>
</div>
<div class="container-fluid px-4 mt-4">

    <?php if ($mensaje_error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($mensaje_error) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-lg border-0 mb-4">
        <div class="card-header text-white py-3 d-flex justify-content-between align-items-center" style="background-color: var(--fiscalia-blue);">
            <h6 class="m-0 fw-bold"><i class="bi bi-funnel-fill me-2"></i>Filtros de Búsqueda</h6>
            <div class="d-flex gap-2">
                <button id="btnAplicarFiltros" class="btn btn-warning text-dark shadow-sm fw-bold">
                    <i class="bi bi-search me-1"></i> Aplicar Filtros
                </button>
                <button id="btnExportarDetalle" class="btn btn-success shadow-sm fw-bold">
                    <i class="bi bi-file-earmark-excel-fill me-1"></i> Exportar XLSX
                </button>
            </div>
        </div>
        <div class="card-body">
            <form id="formFiltrosPendientes">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="expediente_filtro_detalle" class="form-label small text-muted">Expediente / Carpeta</label>
                        <input type="text" class="form-control" id="expediente_filtro_detalle" name="expediente" placeholder="Buscar por expediente">
                    </div>
                    <div class="col-md-3">
                        <label for="oficio_filtro_detalle" class="form-label small text-muted">Oficio de Solicitud</label>
                        <input type="text" class="form-control" id="oficio_filtro_detalle" name="oficio" placeholder="Buscar por oficio">
                    </div>
                    <div class="col-md-3">
                        <label for="materia_filtro_detalle" class="form-label small text-muted">Materia Pericial</label>
                        <select id="materia_filtro_detalle" name="id_materia" class="form-select">
                            <option value="">Todas las Materias</option>
                            <?php 
                            if (isset($materias)) {
                                foreach ($materias as $materia): 
                            ?>
                                <option value="<?= $materia['id_materia'] ?>"><?= htmlspecialchars($materia['nombre_materia']) ?></option>
                            <?php 
                                endforeach;
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="pendientes_filtro_detalle" class="form-label small text-muted">Estatus de Asignación</label>
                        <select id="pendientes_filtro_detalle" name="estatus" class="form-select">
                            <option value="">Todos los Estatus</option> 
                            <option value="1,2" selected>Pendientes (Nuevos / En Proceso)</option>
                            <option value="3">Finalizados (Entregados)</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="fecha_inicio_filtro_detalle" class="form-label small text-muted">Rango de Fecha de Asignación: Desde</label>
                        <input type="date" class="form-control" id="fecha_inicio_filtro_detalle" name="fecha_inicio">
                    </div>
                    <div class="col-md-6">
                        <label for="fecha_fin_filtro_detalle" class="form-label small text-muted">Rango de Fecha de Asignación: Hasta</label>
                        <input type="date" class="form-control" id="fecha_fin_filtro_detalle" name="fecha_fin">
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-lg border-0">
        <div class="card-body p-4">
            <h5 class="card-title-perito mb-3"><i class="bi bi-card-list me-1" style="color: var(--fiscalia-danger);"></i>Resultados de Búsqueda</h5>
            <div class="table-responsive">
                <table id="tablaPendientesPerito" class="table table-striped table-hover align-middle table-sm" style="width:100%">
                    <thead class="bg-light">
                        <tr>
                            <th>ID Sol.</th>
                            <th>Expediente</th>
                            <th>Oficio</th>
                            <th>Materia</th>
                            <th>Descripción Requerida</th>
                            <th>Asignado Desde</th>
                            <th>Estatus</th>
                            <th>PDF</th>
                        </tr>
                    </thead>
                    <tbody>
                        </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.3/js/dataTables.bootstrap5.min.js"></script>

<script>
window.jsPDF = window.jspdf.jsPDF; 
let dataTableInstance;

// Función para generar un PDF de Dictamen con Diseño Institucional y elegante
function exportarDictamenPDF(rowData) {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF('p', 'mm', 'a4');
    const peritoNombre = "<?= htmlspecialchars($perito_nombre) ?>";
    const fecha = new Date().toLocaleDateString('es-MX', { year: 'numeric', month: 'long', day: 'numeric' });
    const fiscaliaBlue = [32, 42, 68]; // --fiscalia-blue
    const fiscaliaDanger = [220, 53, 69]; // --fiscalia-danger
    const primaryColor = fiscaliaBlue; 
    const secondaryColor = [150, 150, 150];

    // 1. ENCABEZADO INSTITUCIONAL (Barra y Títulos)
    doc.setFillColor(primaryColor[0], primaryColor[1], primaryColor[2]);
    doc.rect(0, 0, 210, 20, 'F'); // Barra superior
    
    doc.setTextColor(255, 255, 255);
    doc.setFontSize(16);
    doc.setFont(undefined, 'bold');
    doc.text("FISCALÍA GENERAL DEL ESTADO DE GUERRERO", 15, 10);
    doc.setFontSize(10);
    doc.setFont(undefined, 'normal');
    doc.text("Reporte de Asignación Pericial (SIGEP)", 15, 16);
    
    // 2. DATOS DEL PERITO Y FECHA
    let y = 30;
    doc.setTextColor(primaryColor[0], primaryColor[1], primaryColor[2]);
    doc.setFontSize(12);
    doc.text("DETALLES DE ASIGNACIÓN", 15, y);
    y += 5;
    
    doc.setFontSize(10);
    doc.setTextColor(50, 50, 50);

    // Tabla de dos columnas para detalles clave
    const detailsTable = [
        ["Perito Asignado:", peritoNombre, "ID Solicitud/Materia:", rowData.id_sol_materia],
        ["Estatus de Asignación:", rowData.nombre_estatus, "Fecha de Asignación:", rowData.fecha_asignacion],
        ["Fecha de Generación:", fecha, "", ""]
    ];

    doc.autoTable({
        startY: y,
        head: [],
        body: detailsTable,
        theme: 'plain', // Sin bordes para un look elegante
        styles: { fontSize: 10, cellPadding: 2 },
        columnStyles: {
            0: { fontStyle: 'bold', cellWidth: 35 }, // Columna de etiquetas (ej: "Perito Asignado:")
            1: { cellWidth: 60 },
            2: { fontStyle: 'bold', cellWidth: 35 },
            3: { cellWidth: 60 },
        },
        didDrawPage: function(data) {
            // Dibuja una línea de separación debajo de la tabla
            doc.setDrawColor(secondaryColor[0], secondaryColor[1], secondaryColor[2]);
            doc.setLineWidth(0.1);
            doc.line(15, data.cursor.y + 1, 195, data.cursor.y + 1);
        },
        margin: { left: 15, right: 15 }
    });
    
    // Ajustar Y al final de la tabla
    y = doc.autoTable.previous.finalY + 7; 
    
    // 3. DATOS DEL CASO
    doc.setFontSize(12);
    doc.setTextColor(fiscaliaDanger[0], fiscaliaDanger[1], fiscaliaDanger[2]);
    doc.text("DATOS DEL CASO Y EXPEDIENTE", 15, y);
    y += 5;

    // Tabla para detalles del caso
    const caseDetails = [
        ["Expediente/Carpeta:", rowData.expediente_num],
        ["Oficio de Solicitud:", rowData.num_oficio],
        ["Materia Requerida:", rowData.nombre_materia]
    ];

    doc.autoTable({
        startY: y,
        head: [],
        body: caseDetails,
        theme: 'grid', // Grid simple para estos datos
        styles: { fontSize: 10, cellPadding: 3, textColor: [50, 50, 50] },
        headStyles: { fillColor: [240, 240, 240], textColor: [0, 0, 0], fontStyle: 'bold' },
        columnStyles: {
            0: { fontStyle: 'bold', cellWidth: 40, fillColor: [245, 247, 250] },
            1: { cellWidth: 'auto' }
        },
        margin: { left: 15, right: 15 }
    });

    y = doc.autoTable.previous.finalY + 7;
    
    // 4. DESCRIPCIÓN REQUERIDA (Texto largo)
    doc.setFontSize(12);
    doc.setTextColor(primaryColor[0], primaryColor[1], primaryColor[2]);
    doc.text("OBJETIVO / DESCRIPCIÓN DE LA DILIGENCIA", 15, y);
    y += 5;
    
    doc.autoTable({
        startY: y,
        theme: 'striped',
        body: [[rowData.descripcion_requerida]],
        columns: [{ header: '', dataKey: 'desc' }],
        styles: { fontSize: 10, cellPadding: 4, textColor: [50, 50, 50], minCellHeight: 20 },
        headStyles: { fillColor: [220, 220, 220], textColor: [50, 50, 50], fontStyle: 'bold' },
        margin: { left: 15, right: 15 }
    });

    // 5. PIE DE PÁGINA (Página y Confidencialidad)
    doc.setFontSize(8);
    doc.setTextColor(150);
    doc.text(`Documento generado por el Sistema SIGEP. Perito: ${peritoNombre}`, 105, 290, null, null, "center");

    doc.save(`Detalle_Asignacion_${rowData.id_sol_materia}_${peritoNombre.split(' ')[0]}.pdf`);
}

$(document).ready(function() {
    // Función que recopila todos los filtros
    function getFilterData() {
        return {
            id_perito: $('#peritoId').val(),
            expediente: $('#expediente_filtro_detalle').val(),
            oficio: $('#oficio_filtro_detalle').val(),
            id_materia: $('#materia_filtro_detalle').val(),
            estatus: $('#pendientes_filtro_detalle').val(),
            fecha_inicio: $('#fecha_inicio_filtro_detalle').val(),
            fecha_fin: $('#fecha_fin_filtro_detalle').val()
        };
    }

    // Inicializar DataTables
    dataTableInstance = $('#tablaPendientesPerito').DataTable({
        "ajax": {
            "url": "index.php?controller=estadisticas&action=get_perito_pendientes_data",
            "type": "GET",
            "data": getFilterData,
            "dataSrc": "data",
            "error": function (xhr, error, code) {
                 console.error("Error de AJAX:", xhr.responseText);
                 $('#tablaPendientesPerito tbody').html('<tr><td colspan="8" class="text-center text-danger">⚠️ Fallo la carga de datos. Confirme la conexión y el controlador.</td></tr>');
            }
        },
        "columns": [
            { "data": "id_sol_materia" },
            { "data": "expediente_num" },
            { "data": "num_oficio" },
            { "data": "nombre_materia" },
            { "data": "descripcion_requerida" },
            { "data": "fecha_asignacion" },
            { "data": "nombre_estatus" },
            { "data": null, "defaultContent": "", "orderable": false } 
        ],
        "columnDefs": [
            {
                "targets": 6,
                "render": function (data, type, row) {
                    let badgeClass = 'bg-secondary';
                    if (data.includes('PENDIENTE')) badgeClass = 'bg-danger';
                    else if (data.includes('EN PROCESO')) badgeClass = 'bg-warning text-dark';
                    else if (data.includes('FINALIZADO')) badgeClass = 'bg-success';
                    return `<span class="badge badge-status-detail ${badgeClass}">${data}</span>`;
                }
            },
            {
                "targets": 7, 
                "render": function (data, type, row) {
                    // Botón para PDF
                    return `<button class="btn btn-sm btn-outline-danger btn-pdf-export" title="Descargar Detalle PDF">
                                <i class="bi bi-file-earmark-pdf"></i>
                            </button>`;
                }
            }
        ],
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Spanish.json",
            "processing": "Procesando la búsqueda..."
        },
        "order": [[ 5, "desc" ]],
        "processing": true,
        "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "Todos"]],
        "pageLength": 10
    });

    // 3. Manejador de eventos para el botón PDF (usando delegación)
    $('#tablaPendientesPerito tbody').on('click', '.btn-pdf-export', function() {
        const data = dataTableInstance.row($(this).parents('tr')).data();
        if (data) {
            exportarDictamenPDF(data);
        } else {
            Swal.fire('Error', 'No se pudieron obtener los datos de la fila para generar el PDF.', 'error');
        }
    });

    // 1. Evento para recargar la tabla al aplicar filtros
    $('#btnAplicarFiltros').on('click', function() {
        dataTableInstance.ajax.reload();
    });

    // 2. Evento para Exportar a Excel con SweetAlert2
    $('#btnExportarDetalle').on('click', function() {
        const peritoNombre = "<?= htmlspecialchars($perito_nombre) ?>";
        const filtros = getFilterData();

        Swal.fire({
            title: 'Confirmar Exportación',
            html: `¿Desea exportar la información detallada de las asignaciones para **${peritoNombre}** con los filtros actuales?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#198754',
            cancelButtonColor: '#dc3545',
            confirmButtonText: '<i class="bi bi-file-earmark-excel-fill"></i> Sí, Exportar XLSX', // Texto ajustado para reflejar XLSX
            cancelButtonText: '<i class="bi bi-x-circle-fill"></i> Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                 Swal.fire({
                    title: 'Generando Reporte XLSX...',
                    html: 'Esto puede tardar unos segundos. Por favor, espere. <br> No cierre la ventana.',
                    icon: 'info',
                    showConfirmButton: false,
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading()
                    }
                });

                // Llama a la acción del controlador que usa PhpSpreadsheet
                let exportUrl = "index.php?controller=estadisticas&action=exportar_pendientes_excel";
                for (const key in filtros) {
                    // Solo envía filtros que tienen valor. id_perito siempre lo tiene.
                    if (filtros[key]) {
                        exportUrl += `&${key}=${encodeURIComponent(filtros[key])}`;
                    }
                }
                
                window.location.href = exportUrl;

                // Cierra el SweetAlert después de un breve tiempo
                setTimeout(() => {
                    Swal.close();
                }, 3000); 
            }
        });
    });
});
</script>
</body>
</html>