<?php
// views/estadisticas/index_dictamenes.php
// Variables esperadas: $regiones
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> 

<style>
    :root {
        --fiscalia-blue: #202A44;
        --fiscalia-light-blue: #274CBC;
        --fiscalia-accent: #00A896; /* Verde/Cian para resaltar */
    }

    /* Mejora de la fuente para mejor legibilidad */
    body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }

    /* Estilos para el Acordeón Premium */
    .accordion-item {
        border: none;
        border-radius: 12px !important;
        box-shadow: 0 6px 12px rgba(0,0,0,0.08); /* Sombra más profunda */
        margin-bottom: 1.5rem;
        transition: all 0.3s;
    }
    .accordion-button {
        background-color: #fff;
        color: var(--fiscalia-blue);
        font-weight: 700; /* Más audaz */
        padding: 1.25rem 1.5rem;
        box-shadow: none !important;
    }
    .accordion-button:not(.collapsed) {
        background-color: var(--fiscalia-light-blue); /* Fondo azul para activo */
        color: white; /* Letra blanca para contraste */
    }
    .accordion-button:not(.collapsed) .bi { /* Iconos dentro del botón activo */
        color: white !important;
    }
    .accordion-body {
        background-color: white;
    }

    /* Avatar del Perito (Círculo con iniciales) */
    .perito-avatar {
        width: 40px; /* Más grande */
        height: 40px;
        background-color: var(--fiscalia-accent); /* Color de acento de Fiscalía */
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        font-weight: bold;
        margin-right: 15px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }

    /* Badges personalizados */
    .badge-custom {
        padding: 0.6em 1em;
        border-radius: 10px; /* Más redondeado */
        font-weight: 600;
        letter-spacing: 0.5px;
        min-width: 100px;
        text-align: center;
        font-size: 0.85rem;
    }
    .text-success-fiscalia { color: var(--fiscalia-accent) !important; }
    .bg-success-fiscalia-light { background-color: rgba(0, 168, 150, 0.1); }
</style>

<div class="container-fluid px-4 animate-fade-in">
    
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 mb-4 gap-3">
        <div>
            <h1 class="h2 fw-bold text-primary mb-0" style="color: var(--fiscalia-blue);">
                <i class="bi bi-file-earmark-medical-fill me-2 text-danger"></i>Dictámenes Entregados
            </h1>
            <p class="text-muted small mb-0">Análisis detallado de productividad y eficiencia por perito</p>
        </div>
        
        <div class="d-flex gap-2 bg-white p-2 rounded shadow-sm">
            <div class="input-group">
                <span class="input-group-text bg-white border-0"><i class="bi bi-funnel-fill text-secondary"></i></span>
                <select id="regionFilterDetail" class="form-select border-0 bg-light" style="min-width: 200px; font-weight:500;">
                    <option value="">Todas las Regiones</option>
                    <?php foreach ($regiones as $region): ?>
                        <option value="<?= $region['id_region'] ?>"><?= htmlspecialchars($region['nombre_region']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="vr"></div>
            
            <button id="btnExportarExcel" class="btn btn-outline-success border-0 fw-bold" title="Descargar Reporte de Productividad">
                <i class="bi bi-file-earmark-excel-fill fs-5"></i>
            </button>
            
            <button class="btn btn-outline-danger border-0" onclick="exportarTablaPDF()" title="Descargar PDF" data-bs-toggle="tooltip">
                <i class="bi bi-file-pdf-fill fs-5"></i>
            </button>
            
            <a href="index.php?controller=estadisticas" class="btn btn-outline-secondary border-0" title="Volver al Dashboard">
                <i class="bi bi-arrow-left-circle-fill fs-5"></i>
            </a>
        </div>
    </div>

    <div class="accordion" id="accordionDictamenes">
        
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingGraph">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseGraph" aria-expanded="true" aria-controls="collapseGraph">
                    <i class="bi bi-bar-chart-line-fill me-2" style="color: var(--fiscalia-blue);"></i> Análisis Gráfico de Rendimiento
                </button>
            </h2>
            <div id="collapseGraph" class="accordion-collapse collapse show" aria-labelledby="headingGraph" data-bs-parent="#accordionDictamenes">
                <div class="accordion-body">
                    <div style="height: 350px; position: relative;">
                        <canvas id="chartDetalle"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header" id="headingTable">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTable" aria-expanded="false" aria-controls="collapseTable">
                    <i class="bi bi-table me-2" style="color: var(--fiscalia-blue);"></i> Detalle de Productividad por Perito
                </button>
            </h2>
            <div id="collapseTable" class="accordion-collapse collapse show" aria-labelledby="headingTable" data-bs-parent="#accordionDictamenes">
                <div class="accordion-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle" id="tablaDictamenes">
                            <thead class="bg-light text-secondary text-uppercase small">
                                <tr>
                                    <th class="ps-4 py-3">Perito</th>
                                    <th>Región</th>
                                    <th class="text-center">Total Asignados</th>
                                    <th class="text-center text-success-fiscalia">Entregados</th>
                                    <th class="text-center text-warning">Pendientes</th>
                                    <th class="text-center">Efectividad</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="tablaBody">
                                </tbody>
                        </table>
                        <p id="noDataMessage" class="text-center text-muted py-5" style="display: none;"><i class="bi bi-inbox fs-1 d-block mb-2"></i>No hay datos de peritos para mostrar.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.23/jspdf.plugin.autotable.min.js"></script>

<script>
let chartInstance = null;
let peritoData = []; 

document.addEventListener('DOMContentLoaded', function() {
    // Inicializar el tooltip de Bootstrap
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl)
    })
    
    Chart.defaults.font.family = "'Inter', sans-serif";
    
    cargarDetalles();
    document.getElementById('regionFilterDetail').addEventListener('change', cargarDetalles);
    
    // ⭐️ MANEJADOR DEL BOTÓN DE EXCEL ⭐️
    document.getElementById('btnExportarExcel').addEventListener('click', manejarExportacionExcel);
});

function manejarExportacionExcel() {
    const regionId = document.getElementById('regionFilterDetail').value;
    const regionText = document.getElementById('regionFilterDetail').options[document.getElementById('regionFilterDetail').selectedIndex].text;

    // Usar SweetAlert para la confirmación o espera
    Swal.fire({
        title: 'Confirmar Exportación',
        html: `Se generará el reporte de productividad para la región: <strong>${regionText}</strong>. ¿Desea continuar?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#198754', // Verde
        cancelButtonColor: '#dc3545', // Rojo
        confirmButtonText: '<i class="bi bi-file-earmark-excel-fill"></i> Sí, Generar XLSX',
        cancelButtonText: '<i class="bi bi-x-circle-fill"></i> Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            // Mostrar SweetAlert de carga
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
            
            // Construcción de la URL y Redirección al controlador
            let exportUrl = "index.php?controller=estadisticas&action=exportar_excel";
            if (regionId) {
                // Notar que se usa exportar_excel, que también acepta id_region
                exportUrl += `&id_region=${encodeURIComponent(regionId)}`;
            }
            
            window.location.href = exportUrl;

            // Se cierra el SweetAlert después de un tiempo (la descarga es forzada)
            setTimeout(() => {
                Swal.close();
            }, 3000); 
        }
    });
}


function cargarDetalles() {
    const regionId = document.getElementById('regionFilterDetail').value;
    
    // Ocultar mensaje de no data y mostrar spinner
    document.getElementById('noDataMessage').style.display = 'none';
    document.getElementById('tablaBody').innerHTML = '<tr><td colspan="7" class="text-center py-4 text-muted"><span class="spinner-border spinner-border-sm me-2"></span>Cargando datos...</td></tr>';
    
    fetch(`index.php?controller=estadisticas&action=get_dictamenes_data&id_region=${regionId}`)
        .then(res => {
            if (!res.ok) throw new Error(`HTTP error! status: ${res.status}`);
            return res.json();
        })
        .then(resp => {
            if(resp.success) {
                peritoData = resp.data; 
                renderTabla(peritoData);
                renderGrafico(peritoData);
            } else {
                document.getElementById('tablaBody').innerHTML = `<tr><td colspan="7" class="text-center py-5 text-danger"><i class="bi bi-x-octagon fs-1 d-block mb-2"></i>Error al cargar datos: ${resp.message}</td></tr>`;
            }
        })
        .catch(err => {
             console.error(err);
             document.getElementById('tablaBody').innerHTML = `<tr><td colspan="7" class="text-center py-5 text-danger"><i class="bi bi-x-octagon fs-1 d-block mb-2"></i>Error de conexión con el servidor.</td></tr>`;
        });
}

function renderTabla(data) {
    const tbody = document.getElementById('tablaBody');
    tbody.innerHTML = '';
    
    if (data.length === 0) {
        document.getElementById('noDataMessage').style.display = 'block';
        return;
    }
    document.getElementById('noDataMessage').style.display = 'none';
    
    data.forEach(row => {
        const peritoId = row.id_personal; 
        const efectividad = row.total_asignados > 0 
            ? Math.round((row.finalizados / row.total_asignados) * 100) 
            : 0;
        
        // Función mejorada para iniciales: toma la primera letra de las dos primeras palabras
        const nameParts = row.nombre_completo.trim().split(' ');
        let iniciales = '';
        if (nameParts.length > 0) iniciales += nameParts[0].charAt(0).toUpperCase();
        if (nameParts.length > 1) iniciales += nameParts[1].charAt(0).toUpperCase();

        const tr = `
            <tr>
                <td class="ps-4">
                    <div class="d-flex align-items-center">
                        <div class="perito-avatar shadow-sm">${iniciales}</div>
                        <div>
                            <div class="fw-bold text-dark">${row.nombre_completo}</div>
                            <small class="text-muted" style="font-size: 0.75rem;">ID: ${peritoId}</small>
                        </div>
                    </div>
                </td>
                <td><span class="badge bg-light text-dark border">${row.nombre_region || 'General'}</span></td>
                <td class="text-center"><span class="fw-bold text-dark">${row.total_asignados}</span></td>
                <td class="text-center"><span class="badge-custom bg-success-fiscalia-light text-success-fiscalia">${row.finalizados}</span></td>
                <td class="text-center"><span class="badge-custom bg-warning bg-opacity-10 text-warning">${row.pendientes}</span></td>
                <td class="text-center" style="width: 15%;">
                    <div class="d-flex align-items-center">
                        <div class="progress flex-grow-1 me-2" style="height: 8px; border-radius: 10px;">
                            <div class="progress-bar bg-info" style="width: ${efectividad}%" aria-valuenow="${efectividad}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <small class="fw-bold text-primary">${efectividad}%</small>
                    </div>
                </td>
                <td class="text-center">
                    <a href="index.php?controller=estadisticas&action=detalle_pendientes_perito&id_perito=${peritoId}" 
                        class="btn btn-sm btn-outline-primary" 
                        title="Ver dictámenes pendientes">
                        <i class="bi bi-search me-1"></i> Detalle
                    </a>
                </td>
            </tr>
        `;
        tbody.innerHTML += tr;
    });
}

function renderGrafico(data) {
    const ctx = document.getElementById('chartDetalle').getContext('2d');
    if (chartInstance) chartInstance.destroy();

    if (data.length === 0) {
        // Mostrar un mensaje si no hay datos para el gráfico
        ctx.clearRect(0, 0, ctx.canvas.width, ctx.canvas.height);
        return; 
    }

    // Crear gradiente para las barras (Mejora visual)
    let gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, '#274CBC'); 
    gradient.addColorStop(1, 'rgba(39, 76, 188, 0.4)'); 

    chartInstance = new Chart(ctx, {
        type: 'bar',
        data: {
            // Usar solo el nombre y primer apellido para etiquetas cortas
            labels: data.map(d => {
                const parts = d.nombre_completo.split(' ');
                return parts[0] + ' ' + (parts[1] || '');
            }), 
            datasets: [{
                label: 'Dictámenes Entregados',
                data: data.map(d => d.finalizados),
                backgroundColor: gradient,
                borderRadius: 6,
                barThickness: 25, 
                borderWidth: 1,
                borderColor: '#202A44'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { 
                legend: { display: false },
                tooltip: { 
                    backgroundColor: '#202A44', 
                    titleColor: '#fff',
                    padding: 10,
                    cornerRadius: 8
                }
            },
            scales: {
                y: { 
                    beginAtZero: true, 
                    grid: { borderDash: [5, 5], color: '#e9ecef' },
                    ticks: { font: { family: "'Inter', sans-serif" } }
                },
                x: {
                    grid: { display: false },
                    ticks: { font: { family: "'Inter', sans-serif" }, maxRotation: 45, minRotation: 45 }
                }
            }
        }
    });
}

function exportarTablaPDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF('p', 'mm', 'a4');
    
    // Header Institucional
    doc.setFillColor(32, 42, 68); 
    doc.rect(0, 0, 210, 20, 'F');
    
    doc.setTextColor(255, 255, 255);
    doc.setFontSize(14);
    doc.text("Reporte de Dictámenes Entregados por Perito", 14, 13);
    
    doc.setFontSize(10);
    doc.text(`Generado: ${new Date().toLocaleDateString()}`, 160, 13);
    
    // Datos de la tabla usando jsPDF-AutoTable
    doc.autoTable({
        head: [['Perito', 'Región', 'Total Asignados', 'Entregados', 'Pendientes', 'Efectividad']],
        body: peritoData.map(d => [
            d.nombre_completo, 
            d.nombre_region || 'General', 
            d.total_asignados, 
            d.finalizados, 
            d.pendientes,
            (d.total_asignados > 0 ? Math.round((d.finalizados / d.total_asignados) * 100) : 0) + '%'
        ]),
        startY: 30,
        theme: 'grid',
        styles: { 
            font: 'helvetica', 
            fontSize: 8, 
            cellPadding: 2 
        },
        headStyles: { 
            fillColor: [32, 42, 68], 
            textColor: 255,
            fontStyle: 'bold'
        },
        alternateRowStyles: {
            fillColor: [245, 247, 250]
        },
        columnStyles: {
            0: { fontStyle: 'bold', cellWidth: 50 }, 
            5: { halign: 'center', cellWidth: 20 }
        }
    });
    
    // Agregar el gráfico como imagen (si es posible)
    const chartCanvas = document.getElementById('chartDetalle');
    const finalY = doc.autoTable.previous.finalY;
    
    if (chartCanvas && finalY < 150) { // Si hay espacio en la primera página
        const img = chartCanvas.toDataURL('image/jpeg', 1.0);
        doc.text("Análisis Gráfico de Entregados", 14, finalY + 10);
        doc.addImage(img, 'JPEG', 15, finalY + 15, 180, 90);
    }
    
    doc.save('Productividad_Peritos.pdf');
}
</script>