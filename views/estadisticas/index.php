<?php
// views/estadisticas/index.php
// Variables esperadas: $regiones, $resumen, $materias
// Asegúrate de que los archivos de estilos (Bootstrap, icons, SweetAlert) estén incluidos en tu layout principal si no están aquí.

// NOTA: Se asume que jQuery, Bootstrap 5 JS y SweetAlert2 están cargados en el layout principal.
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<style>
    /* Estilos base para las tarjetas de estadísticas */
    .stat-card { 
        transition: transform 0.2s; 
        border-radius: 12px; 
        border: none; 
        box-shadow: 0 4px 6px rgba(0,0,0,0.05); 
        background-color: #fff;
    }
    .stat-card:hover { 
        transform: translateY(-5px); 
        box-shadow: 0 6px 12px rgba(0,0,0,0.1);
    }
    .icon-box { 
        width: 48px; 
        height: 48px; 
        border-radius: 12px; 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        font-size: 1.5rem; 
    }
    .text-primary-sigep { color: #202A44 !important; }
    .bg-primary-sigep-light { background-color: #274CBC20 !important; }
</style>

<div class="container-fluid px-4 animate-fade-in" id="dashboard-container">
    
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 mb-4 gap-3">
        <div>
            <h1 class="h2 fw-bold text-primary-sigep mb-0">Tablero de Estadísticas</h1>
            <p class="text-muted small mb-0">Métricas generales del sistema SIGEP</p>
        </div>
        
        <div class="d-flex gap-2 align-items-center flex-wrap">
            <div class="input-group">
                <label class="input-group-text bg-light fw-bold" for="regionFilter"><i class="bi bi-geo-alt-fill me-2"></i>Región</label>
                <select class="form-select" id="regionFilter" name="id_region">
                    <option value="">Todas las Regiones (Estatal)</option>
                    <?php if (isset($regiones)): ?>
                        <?php foreach ($regiones as $region): ?>
                            <option value="<?= $region['id_region'] ?>"><?= htmlspecialchars($region['nombre_region']) ?></option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
            
            <a href="index.php?controller=estadisticas&action=dictamenes_entregados" class="btn btn-info text-white shadow-sm">
                <i class="bi bi-person-workspace me-1"></i> Ver Peritos
            </a>

            <button class="btn btn-primary shadow-sm" onclick="generarReporteGeneralPDF()">
                <i class="bi bi-file-pdf-fill me-1"></i> Reporte PDF
            </button>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small mb-1 fw-bold text-uppercase">Total Casos</p>
                        <h2 class="mb-0 fw-bold text-dark" id="val-casos"><i class="bi bi-arrow-clockwise fa-spin"></i></h2>
                    </div>
                    <div class="icon-box bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-journal-bookmark-fill"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card h-100"><div class="card-body d-flex justify-content-between align-items-center">
                <div><p class="text-muted small mb-1 fw-bold">INDICIOS ACTIVOS</p><h2 class="mb-0 fw-bold text-dark" id="val-indicios"><i class="bi bi-arrow-clockwise fa-spin"></i></h2></div>
                <div class="icon-box bg-warning bg-opacity-10 text-warning"><i class="bi bi-box-seam-fill"></i></div>
            </div></div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card h-100"><div class="card-body d-flex justify-content-between align-items-center">
                <div><p class="text-muted small mb-1 fw-bold">DICTÁMENES</p><h2 class="mb-0 fw-bold text-dark" id="val-dictamenes"><i class="bi bi-arrow-clockwise fa-spin"></i></h2></div>
                <div class="icon-box bg-success bg-opacity-10 text-success"><i class="bi bi-file-earmark-check-fill"></i></div>
            </div></div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card h-100"><div class="card-body d-flex justify-content-between align-items-center">
                <div><p class="text-muted small mb-1 fw-bold">PERITOS ACTIVOS</p><h2 class="mb-0 fw-bold text-dark" id="val-peritos"><i class="bi bi-arrow-clockwise fa-spin"></i></h2></div>
                <div class="icon-box bg-info bg-opacity-10 text-info"><i class="bi bi-people-fill"></i></div>
            </div></div>
        </div>
    </div>
    
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 fw-bold text-primary-sigep"><i class="bi bi-funnel-fill me-2"></i>Filtros para Exportación General (Indicios/Solicitudes)</h6>
            <button id="btnExportarExcel" class="btn btn-success shadow-sm fw-bold">
                <i class="bi bi-file-earmark-excel-fill me-1"></i> Generar Reporte XLSX
            </button>
        </div>
        <div class="card-body">
            <form id="formExportacion" method="GET" action="index.php">
                <input type="hidden" name="controller" value="estadisticas">
                <input type="hidden" name="action" value="exportar_excel">
                <input type="hidden" name="id_region" id="region_export_hidden">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="expediente_filtro" class="form-label small text-muted">Expediente / Carpeta</label>
                        <input type="text" class="form-control" id="expediente_filtro" name="expediente" placeholder="Buscar por expediente">
                    </div>
                    <div class="col-md-3">
                        <label for="oficio_filtro" class="form-label small text-muted">Oficio de Solicitud</label>
                        <input type="text" class="form-control" id="oficio_filtro" name="oficio" placeholder="Buscar por oficio">
                    </div>
                    <div class="col-md-3">
                        <label for="materia_filtro" class="form-label small text-muted">Materia Pericial</label>
                        <select id="materia_filtro" name="id_materia" class="form-select">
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
                        <label for="pendientes_filtro" class="form-label small text-muted">Estatus de Indicios</label>
                        <select id="pendientes_filtro" name="pendientes" class="form-select">
                            <option value="">Todos los Registros</option>
                            <option value="1">Solo Indicios Pendientes</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="fecha_inicio_filtro" class="form-label small text-muted">Rango de Fecha: Desde</label>
                        <input type="date" class="form-control" id="fecha_inicio_filtro" name="fecha_inicio">
                    </div>
                    <div class="col-md-6">
                        <label for="fecha_fin_filtro" class="form-label small text-muted">Rango de Fecha: Hasta</label>
                        <input type="date" class="form-control" id="fecha_fin_filtro" name="fecha_fin">
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3"><h6 class="m-0 fw-bold text-primary-sigep">Productividad por Perito</h6></div>
                <div class="card-body"><div style="position: relative; height:350px;"><canvas id="peritosChart"></canvas></div></div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3"><h6 class="m-0 fw-bold text-danger"><i class="bi bi-activity me-1"></i> Conteo de Cadáveres (Criminalística)</h6></div>
                <div class="card-body d-flex align-items-center"><div style="position: relative; height:350px; width:100%;"><canvas id="cadaveresChart"></canvas></div></div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3"><h6 class="m-0 fw-bold text-primary-sigep">Top Materias Solicitadas</h6></div>
                <div class="card-body"><div style="position: relative; height:300px;"><canvas id="materiasChart"></canvas></div></div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3"><h6 class="m-0 fw-bold text-primary-sigep">Estado de Indicios</h6></div>
                <div class="card-body d-flex align-items-center"><div style="position: relative; height:250px; width:100%;"><canvas id="indiciosChart"></canvas></div></div>
            </div>
        </div>
    </div>
</div>

<script>
// Plugin para asegurar el fondo blanco al exportar (esencial para PDF/Impresión)
const backgroundWhitePlugin = {
    id: 'backgroundWhitePlugin',
    beforeDraw: (chart) => {
        const ctx = chart.canvas.getContext('2d');
        ctx.save();
        ctx.fillStyle = 'white';
        ctx.fillRect(0, 0, chart.width, chart.height);
        ctx.restore();
    }
};

const charts = {};

document.addEventListener('DOMContentLoaded', () => {
    cargarDatos();
    // Evento para recargar gráficos al cambiar la región
    document.getElementById('regionFilter').addEventListener('change', cargarDatos);
    
    // ⭐️ IMPLEMENTACIÓN DEL BOTÓN DE EXCEL CON SWAL ⭐️
    document.getElementById('btnExportarExcel').addEventListener('click', manejarExportacionExcel);
});

// Función para manejar el clic del botón de exportación a Excel
function manejarExportacionExcel() {
    const regionId = document.getElementById('regionFilter').value;
    const form = document.getElementById('formExportacion');
    
    // 1. Adjuntar dinámicamente el ID de la región al formulario
    document.getElementById('region_export_hidden').value = regionId;

    // 2. Usar SweetAlert para la confirmación o espera (UX)
    Swal.fire({
        title: 'Confirmar Exportación',
        text: 'Se generará el reporte Excel con los filtros de abajo y la Región seleccionada arriba. ¿Desea continuar?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#198754', // Verde
        cancelButtonColor: '#dc3545', // Rojo
        confirmButtonText: '<i class="bi bi-file-earmark-excel-fill"></i> Sí, Exportar',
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
            
            // 3. Simular el submit del formulario (el action ya es 'exportar_excel')
            form.submit();

            // 4. Se cierra el SweetAlert después de un tiempo (la descarga es forzada)
            setTimeout(() => {
                Swal.close();
            }, 3000); 
        }
    });
}


// Función para cargar todos los datos y actualizar los gráficos
function cargarDatos() {
    const regionId = document.getElementById('regionFilter').value;
    
    // Muestra indicadores de carga en los KPI
    document.getElementById('val-casos').innerHTML = '<i class="bi bi-arrow-clockwise fa-spin"></i>';
    document.getElementById('val-indicios').innerHTML = '<i class="bi bi-arrow-clockwise fa-spin"></i>';
    document.getElementById('val-dictamenes').innerHTML = '<i class="bi bi-arrow-clockwise fa-spin"></i>';
    document.getElementById('val-peritos').innerHTML = '<i class="bi bi-arrow-clockwise fa-spin"></i>';
    
    // Se utiliza el action 'get_chart_data' para obtener todos los datos dinámicos
    fetch(`index.php?controller=estadisticas&action=get_chart_data&id_region=${regionId}`)
        .then(res => {
            if (!res.ok) throw new Error(`HTTP error! status: ${res.status}`);
            return res.json();
        })
        .then(data => {
            if (!data.success) {
                console.error("Error al cargar datos:", data.message);
                Swal.fire('Error', 'No se pudieron cargar los datos dinámicos. ' + data.message, 'error');
                return;
            }
            updateUI(data.data);
        })
        .catch(error => {
            console.error('Fetch error:', error);
            Swal.fire('Error de Conexión', 'No se pudo conectar al servidor para obtener los datos de los gráficos.', 'error');
        });
}

// Función para actualizar los KPIs y dibujar los gráficos
function updateUI(data) {
    // Actualizar KPIs
    document.getElementById('val-casos').innerText = data.resumen.total_casos.toLocaleString('es-MX');
    document.getElementById('val-indicios').innerText = data.resumen.total_indicios.toLocaleString('es-MX');
    document.getElementById('val-dictamenes').innerText = data.resumen.total_dictamenes.toLocaleString('es-MX');
    document.getElementById('val-peritos').innerText = data.resumen.total_peritos.toLocaleString('es-MX');

    // Destruir gráficos existentes antes de redibujar
    if (charts.peritos) charts.peritos.destroy();
    if (charts.indicios) charts.indicios.destroy();
    if (charts.materias) charts.materias.destroy();
    if (charts.cadaveres) charts.cadaveres.destroy(); 

    // 1. Gráfico de Productividad por Perito
    const ctx1 = document.getElementById('peritosChart').getContext('2d');
    charts.peritos = new Chart(ctx1, {
        type: 'bar',
        data: {
            labels: data.peritos.map(p => p.nombre_perito),
            datasets: [
                { label: 'Atendidos', data: data.peritos.map(p => p.atendidos), backgroundColor: '#198754' },
                { label: 'Pendientes', data: data.peritos.map(p => p.pendientes), backgroundColor: '#ffc107' }
            ]
        },
        plugins: [backgroundWhitePlugin], 
        options: { 
            responsive: true, 
            maintainAspectRatio: false, 
            scales: { 
                x: { stacked: true, grid: { display: false } }, 
                y: { stacked: true, beginAtZero: true } 
            },
            indexAxis: 'y'
        }
    });

    // 2. Gráfico Contador de Cadáveres por Mes y Región
    const ctx_cadaveres = document.getElementById('cadaveresChart').getContext('2d');
    charts.cadaveres = new Chart(ctx_cadaveres, {
        type: 'line',
        data: {
            labels: data.cadaveres.map(c => c.mes_nombre),
            datasets: [{
                label: 'Total de Cadáveres',
                data: data.cadaveres.map(c => c.total_cadaveres),
                borderColor: '#dc3545',
                backgroundColor: 'rgba(220, 53, 69, 0.1)',
                fill: true,
                tension: 0.4,
                pointRadius: 5
            }]
        },
        plugins: [backgroundWhitePlugin],
        options: { 
            responsive: true, 
            maintainAspectRatio: false,
            scales: {
                y: { 
                    beginAtZero: true, 
                    title: { display: true, text: 'Número de Cadáveres' }
                },
                x: { grid: { display: false } }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });

    // 3. Gráfico de Estado de Indicios (Dona)
    const ctx2 = document.getElementById('indiciosChart').getContext('2d');
    charts.indicios = new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: data.indicios.map(i => i.nombre_estatus),
            datasets: [{
                data: data.indicios.map(i => i.cantidad),
                backgroundColor: ['#0d6efd', '#0dcaf0', '#6f42c1', '#dc3545', '#adb5bd', '#ffc107']
            }]
        },
        plugins: [backgroundWhitePlugin], 
        options: { 
            responsive: true, 
            maintainAspectRatio: false, 
            cutout: '70%', 
            plugins: { legend: { position: 'bottom' } } 
        }
    });

    // 4. Gráfico de Materias Solicitadas (Barra Horizontal)
    const ctx3 = document.getElementById('materiasChart').getContext('2d');
    charts.materias = new Chart(ctx3, {
        type: 'bar',
        data: {
            labels: data.materias.map(m => m.nombre_materia),
            datasets: [{
                label: 'Solicitudes',
                data: data.materias.map(m => m.total_solicitudes),
                backgroundColor: '#0d6efd',
            }]
        },
        plugins: [backgroundWhitePlugin],
        options: { 
            responsive: true, 
            maintainAspectRatio: false,
            indexAxis: 'y', // Convertir a barra horizontal
            scales: { y: { beginAtZero: true } }
        }
    });
}

// Lógica de Reporte PDF (existente en tu código)
function generarReporteGeneralPDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF('p', 'mm', 'a4');
    const fecha = new Date().toLocaleDateString();
    const regionSelect = document.getElementById('regionFilter');
    const regionTexto = regionSelect.options[regionSelect.selectedIndex].text;

    doc.setFontSize(18);
    doc.setTextColor(32, 42, 68); 
    doc.text("Reporte General de Estadísticas SIGEP", 15, 20);
    
    doc.setFontSize(10);
    doc.setTextColor(100);
    doc.text(`Región: ${regionTexto}`, 15, 28);
    doc.text(`Generado el: ${fecha}`, 15, 33);

    // Obtener valores de KPIs
    const casos = document.getElementById('val-casos').innerText;
    const indicios = document.getElementById('val-indicios').innerText;
    const dictamenes = document.getElementById('val-dictamenes').innerText;
    doc.setTextColor(0);
    doc.text(`Total Casos: ${casos}  |  Indicios: ${indicios}  |  Dictámenes: ${dictamenes}`, 15, 42);
    
    // Gráfico 1 (Peritos)
    const canvas1 = document.getElementById('peritosChart');
    const img1 = canvas1.toDataURL('image/jpeg', 1.0);
    doc.addImage(img1, 'JPEG', 15, 50, 180, 90);

    // Gráfico 2 (Cadáveres)
    const canvas_cadaveres = document.getElementById('cadaveresChart');
    const img_cadaveres = canvas_cadaveres.toDataURL('image/jpeg', 1.0);
    doc.addImage(img_cadaveres, 'JPEG', 15, 145, 180, 90);
    
    // Gráfico 3 (Indicios, más pequeño)
    const canvas2 = document.getElementById('indiciosChart');
    const img2 = canvas2.toDataURL('image/jpeg', 1.0);
    doc.addImage(img2, 'JPEG', 15, 240, 70, 50);
    
    // Gráfico 4 (Materias) - Se añade debajo o en la siguiente página si no cabe
    const canvas3 = document.getElementById('materiasChart');
    const img3 = canvas3.toDataURL('image/jpeg', 1.0);
    
    // Asumiendo que aún queda espacio para el gráfico de Materias (el más grande es el de peritos y cadáveres)
    if (doc.internal.pageSize.height > 297 - 240) { // Si hay más de 57mm de espacio
        doc.addImage(img3, 'JPEG', 95, 240, 100, 50);
    } else {
        // Opción de agregar página
        doc.addPage();
        doc.addImage(img3, 'JPEG', 15, 20, 180, 90);
    }


    doc.save(`Reporte_Estadisticas_${regionTexto.replace(/ /g, '_')}_${fecha.replace(/\//g, '-')}.pdf`);
}

</script>