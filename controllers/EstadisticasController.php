<?php
// controllers/EstadisticasController.php

// ⭐️ INCLUSIÓN DE LA LIBRERÍA PhpSpreadsheet ⭐️
// ASEGÚRATE DE QUE ESTA RUTA ES CORRECTA PARA TU INSTALACIÓN DE COMPOSER
require_once __DIR__ . '/../../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

require_once __DIR__ . '/../models/EstadisticasModel.php';

class EstadisticasController
{
    private $model;

    public function __construct()
    {
        $this->model = new EstadisticasModel();
    }

    /**
     * Vista Principal (Dashboard de Estadísticas)
     */
    public function index()
    {
        $regiones = $this->model->getAllRegiones();
        $resumen = $this->model->getResumenGeneral();
        $materias = $this->model->getAllMaterias();
        
        // ⭐️ Incluye tu HEADER y NAVBAR aquí ⭐️
        // include __DIR__ . '/../views/layout/header.php'; 
        
        include __DIR__ . '/../views/estadisticas/index.php';
        
        // ⭐️ Incluye tu FOOTER aquí ⭐️
        // include __DIR__ . '/../views/layout/footer.php';
    }

    /**
     * Vista Detallada: Dictámenes Entregados (Resumen por Perito)
     */
    public function dictamenes_entregados()
    {
        $regiones = $this->model->getAllRegiones();
        
        // ⭐️ Incluye tu HEADER y NAVBAR aquí ⭐️
        // include __DIR__ . '/../views/layout/header.php';
        
        include __DIR__ . '/../views/estadisticas/index_dictamenes.php';
        
        // ⭐️ Incluye tu FOOTER aquí ⭐️
        // include __DIR__ . '/../views/layout/footer.php';
    }

    /**
     * Vista Detalle: Pendientes de Dictamen de un Perito Específico.
     */
    public function detalle_pendientes_perito()
    {
        $perito_id = $_GET['id_perito'] ?? null;
        
        if (!$perito_id) {
             header('Location: index.php?controller=estadisticas&action=dictamenes_entregados&mensaje_error=' . urlencode('ID de Perito no especificado.'));
             exit;
        }

        $perito_nombre = $this->model->getPeritoNombreById($perito_id);
        $materias = $this->model->getAllMaterias();
        
        // ⭐️ Incluye tu HEADER y NAVBAR aquí ⭐️
        // include __DIR__ . '/../views/layout/header.php';

        // Pasar variables a la vista
        include __DIR__ . '/../views/estadisticas/detalle_pendientes_perito.php';
        
        // ⭐️ Incluye tu FOOTER aquí ⭐️
        // include __DIR__ . '/../views/layout/footer.php';
    }


    // -------------------------------------------------------------------------
    // ACCIONES AJAX (Gráficos y Tablas)
    // -------------------------------------------------------------------------

    public function getChartData()
    {
        ob_clean();
        header('Content-Type: application/json');
        $id_region = $_GET['id_region'] ?? null;

        try {
            $data = [
                'resumen' => $this->model->getResumenGeneral($id_region),
                'peritos' => $this->model->getDesempeñoPeritos($id_region),
                'indicios' => $this->model->getEstatusIndicios($id_region),
                'materias' => $this->model->getTopMaterias($id_region),
                'cadaveres' => $this->model->getConteoCadaveresPorMes($id_region)
            ];
            echo json_encode(['success' => true, 'data' => $data]);
        } catch (Exception $e) {
            http_response_code(500);
            error_log("Error en getChartData: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Error interno al cargar gráficos.']);
        }
        exit;
    }

    public function getDictamenesData()
    {
        ob_clean();
        header('Content-Type: application/json');
        $id_region = $_GET['id_region'] ?? null;

        try {
            $data = $this->model->getDetalleDictamenesPorPerito($id_region);
            echo json_encode(['success' => true, 'data' => $data]);
        } catch (Exception $e) {
            http_response_code(500);
            error_log("Error en getDictamenesData: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Error interno al cargar la tabla de peritos.']);
        }
        exit;
    }

    public function get_perito_pendientes_data()
    {
        ob_clean();
        header('Content-Type: application/json');

        $filtros = [
            'id_perito' => $_GET['id_perito'] ?? null,
            'expediente' => $_GET['expediente'] ?? '',
            'oficio' => $_GET['oficio'] ?? '',
            'id_materia' => $_GET['id_materia'] ?? null,
            'estatus' => $_GET['estatus'] ?? '1,2',
            'fecha_inicio' => $_GET['fecha_inicio'] ?? null,
            'fecha_fin' => $_GET['fecha_fin'] ?? null,
        ];

        if (!$filtros['id_perito']) {
            echo json_encode(['success' => false, 'data' => [], 'message' => 'ID de Perito requerido.']);
            exit;
        }

        try {
            $data = $this->model->getDictamenesPendientesByPeritoAndFilters($filtros);
            echo json_encode(['success' => true, 'data' => $data]);
        } catch (Exception $e) {
            http_response_code(500);
            error_log("Error en get_perito_pendientes_data: " . $e->getMessage());
            echo json_encode(['success' => false, 'data' => [], 'message' => 'Error de servidor: ' . $e->getMessage()]);
        }
        exit;
    }
    

    // -------------------------------------------------------------------------
    // ACCIÓN DE EXPORTACIÓN GENERAL (USANDO PhpSpreadsheet)
    // -------------------------------------------------------------------------

    public function exportar_excel()
    {
        ob_clean(); // Limpiar el buffer de salida
        
        $filtros = [
            'expediente' => $_GET['expediente'] ?? '',
            'oficio'     => $_GET['oficio'] ?? '',
            'id_materia' => $_GET['id_materia'] ?? null,
            'fecha_inicio' => $_GET['fecha_inicio'] ?? null,
            'fecha_fin'  => $_GET['fecha_fin'] ?? null,
            'pendientes' => $_GET['pendientes'] ?? null,
        ];

        try {
            $datos = $this->model->getDatosParaExportar($filtros);

            if (empty($datos)) {
                header('Location: index.php?controller=estadisticas&mensaje_error=' . urlencode('No se encontraron datos con los filtros seleccionados.'));
                exit;
            }

            // ⭐️ PASO 2: Creación del Objeto Spreadsheet ⭐️
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            
            // ⭐️ PASO 3: Definir Cabeceras y Estilos ⭐️
            $header = array_keys($datos[0]);
            $sheet->fromArray($header, NULL, 'A1');

            // Estilos para la cabecera
            $styleArray = [
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF202A44']], // Azul Fiscalía
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFCCCCCC']]],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ];
            $highestColumn = $sheet->getHighestColumn();
            $sheet->getStyle('A1:' . $highestColumn . '1')->applyFromArray($styleArray);

            // ⭐️ PASO 4: Escribir los Datos ⭐️
            // El fromArray empieza en A2 (después de la cabecera)
            $sheet->fromArray($datos, NULL, 'A2');
            
            // Autoajustar ancho de columnas
            foreach (range('A', $highestColumn) as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }

            // ⭐️ PASO 5: Configurar la Descarga (Header y Escritor) ⭐️
            $filename = "Reporte_Estadistico_SIGEP_" . date('Ymd_His') . ".xlsx";
            
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $filename . '"');
            header('Cache-Control: max-age=0');
            
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');

            exit; 

        } catch (Exception $e) {
            error_log("Error de exportación general con Spreadsheet: " . $e->getMessage());
            header('Location: index.php?controller=estadisticas&mensaje_error=' . urlencode('Error interno al generar el reporte general.'));
            exit;
        }
    }

    // -------------------------------------------------------------------------
    // ACCIÓN DE EXPORTACIÓN DE DETALLE DE PERITO (USANDO PhpSpreadsheet)
    // -------------------------------------------------------------------------

    public function exportar_pendientes_excel()
    {
        ob_clean(); 
        
        $filtros = [
            'id_perito' => $_GET['id_perito'] ?? null,
            'expediente' => $_GET['expediente'] ?? '',
            'oficio'     => $_GET['oficio'] ?? '',
            'id_materia' => $_GET['id_materia'] ?? null,
            'estatus'    => $_GET['estatus'] ?? '', 
            'fecha_inicio' => $_GET['fecha_inicio'] ?? null,
            'fecha_fin'  => $_GET['fecha_fin'] ?? null,
        ];

        if (!$filtros['id_perito']) {
            header('Location: index.php?controller=estadisticas&action=dictamenes_entregados&mensaje_error=' . urlencode('ID de Perito requerido para la exportación.'));
            exit;
        }

        try {
            $datos = $this->model->getDictamenesPendientesByPeritoAndFilters($filtros);

            if (empty($datos)) {
                $perito_id_url = '&id_perito=' . $filtros['id_perito'];
                header('Location: index.php?controller=estadisticas&action=detalle_pendientes_perito' . $perito_id_url . '&mensaje_error=' . urlencode('No se encontraron asignaciones con los filtros seleccionados para exportar.'));
                exit;
            }

            $perito_nombre = $this->model->getPeritoNombreById($filtros['id_perito']);
            
            // Cabeceras de la tabla con nombres amigables
            $headers = [
                'ID Solicitud', 
                'Expediente/Carpeta', 
                'Oficio de Solicitud', 
                'Materia Pericial', 
                'Descripción Requerida', 
                'Fecha de Asignación', 
                'Estatus Actual'
            ];
            
            // Re-mapear los datos para asegurar el orden y limpieza
            $excel_data = [];
            foreach ($datos as $row) {
                $excel_data[] = [
                    $row['id_sol_materia'],
                    $row['expediente_num'],
                    $row['num_oficio'],
                    $row['nombre_materia'],
                    $row['descripcion_requerida'],
                    $row['fecha_asignacion'],
                    $row['nombre_estatus'],
                ];
            }
            
            // ⭐️ PASO 2: Creación del Objeto Spreadsheet ⭐️
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            // ⭐️ PASO 3: Título del Reporte ⭐️
            $sheet->setCellValue('A1', 'Reporte Detallado de Asignaciones Periciales');
            $sheet->setCellValue('A2', 'Perito: ' . $perito_nombre);
            $sheet->setCellValue('A3', 'Fecha de Generación: ' . date('Y-m-d H:i:s'));
            
            // Estilos para el Título
            $sheet->mergeCells('A1:G1');
            $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16)->getColor()->setARGB('FF202A44');
            $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            
            // ⭐️ PASO 4: Escribir Cabeceras (inicia en la fila 5) ⭐️
            $sheet->fromArray($headers, NULL, 'A5');
            
            // Estilos para la cabecera de datos
            $styleArray = [
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF274CBC']], // Azul claro Fiscalía
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFCCCCCC']]],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ];
            $highestColumn = $sheet->getHighestColumn();
            $sheet->getStyle('A5:' . $highestColumn . '5')->applyFromArray($styleArray);

            // ⭐️ PASO 5: Escribir los Datos (inicia en la fila 6) ⭐️
            $sheet->fromArray($excel_data, NULL, 'A6');
            
            // Autoajustar ancho de columnas
            foreach (range('A', $highestColumn) as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }

            // ⭐️ PASO 6: Configurar la Descarga (Header y Escritor) ⭐️
            $perito_nombre_file = str_replace([' ', '.'], ['_', ''], $perito_nombre);
            $filename = "Pendientes_{$perito_nombre_file}_" . date('Ymd_His') . ".xlsx";
            
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $filename . '"');
            header('Cache-Control: max-age=0');

            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
            
            exit; 

        } catch (Exception $e) {
            error_log("Error de exportación de detalle con Spreadsheet: " . $e->getMessage());
            $perito_id_url = '&id_perito=' . $filtros['id_perito'];
            header('Location: index.php?controller=estadisticas&action=detalle_pendientes_perito' . $perito_id_url . '&mensaje_error=' . urlencode('Error interno al generar el reporte: ' . $e->getMessage()));
            exit;
        }
    }

    /**
     * Enrutador del Controlador
     */
    public function handleRequest()
    {
        $action = $_GET['action'] ?? 'index';

        switch ($action) {
            case 'get_chart_data':
                $this->getChartData();
                break;
            case 'dictamenes_entregados': 
                $this->dictamenes_entregados();
                break;
            case 'get_dictamenes_data':
                $this->getDictamenesData();
                break;
            case 'exportar_excel': 
                $this->exportar_excel();
                break;
            case 'exportar_pendientes_excel': 
                $this->exportar_pendientes_excel();
                break;
            case 'detalle_pendientes_perito': 
                $this->detalle_pendientes_perito();
                break;
            case 'get_perito_pendientes_data': 
                $this->get_perito_pendientes_data();
                break;
            default:
                $this->index();
                break;
        }
    }
}