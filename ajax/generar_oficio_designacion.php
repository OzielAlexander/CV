<?php
define('AJAX_REQUEST', true);
require_once '../vendor/autoload.php';
require_once '../services/DBService.php';
require_once '../services/SessionManager.php';

use TCPDF;

SessionManager::requireRole([1, 3]);

if (!isset($_GET['id_sol_materia']) || !is_numeric($_GET['id_sol_materia'])) {
    http_response_code(400);
    die('Parámetro inválido');
}

$id_sol_materia = (int)$_GET['id_sol_materia'];
$db = DBService::getInstance()->getConnection();

$sql = "SELECT
    rc.nomenclatura,
    rc.num_oficio,
    rc.fecha_registro,        -- Esta es la fecha de recepción en Periciales
    rc.expediente_num,
    rc.folio,
    s.fecha_solicitud,         -- Esta es la fecha del oficio que envió la autoridad
    cm.nombre_materia,
    p.nombres,
    p.apellido_paterno,
    COALESCE(p.apellido_materno, '') as apellido_materno,
    reg.nombre_region,
    
    COALESCE(
        CONCAT(fa.nombres, ' ', fa.apellido_paterno, ' ', COALESCE(fa.apellido_materno,'')),
        'AUTORIDAD SOLICITANTE'
    ) as nombre_autoridad,
    
    COALESCE(
        CASE 
            WHEN fa.id_tipo_autoridad = 1 THEN aid.cargo
            WHEN fa.id_tipo_autoridad = 2 THEN aed.cargo_e_institucion
            ELSE 'P R E S E N T E'
        END,
        'P R E S E N T E'
    ) as cargo_autoridad,

    -- Fecha del oficio que envió la autoridad (solicitud)
    DAY(s.fecha_solicitud) as dia_oficio,
    MONTH(s.fecha_solicitud) as mes_oficio_num,
    YEAR(s.fecha_solicitud) as año_oficio,

    -- Fecha de recepción en Periciales (registro del caso)
    DAY(rc.fecha_registro) as dia_recepcion,
    MONTH(rc.fecha_registro) as mes_recepcion_num,
    YEAR(rc.fecha_registro) as año_recepcion

FROM solicitud_materia_requerida smr
JOIN solicitudes s ON smr.id_solicitud = s.id_solicitud
JOIN registro_casos rc ON s.id_caso = rc.id_caso
JOIN cat_materias cm ON smr.id_materia = cm.id_materia
JOIN asignacion_peritos ap ON smr.id_sol_materia = ap.id_sol_materia
JOIN personal p ON ap.id_personal = p.id_personal
JOIN regiones reg ON p.id_region = reg.id_region
LEFT JOIN fiscalia_autoridades fa ON rc.id_autoridad_fk = fa.id_autoridad
LEFT JOIN autoridades_internas_detalles aid ON fa.id_autoridad = aid.id_autoridad AND fa.id_tipo_autoridad = 1
LEFT JOIN autoridades_externas_detalles aed ON fa.id_autoridad = aed.id_autoridad AND fa.id_tipo_autoridad = 2
WHERE smr.id_sol_materia = ?
LIMIT 1";

$stmt = $db->prepare($sql);
$stmt->execute([$id_sol_materia]);
$datos = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$datos) {
    http_response_code(404);
    die('No se encontraron datos para el oficio');
}

// ==================== FECHA ACTUAL (HOY) ====================
$dia_actual     = date('j');                    // 7
$mes_actual_num = date('n');                    // 8
$año_actual     = date('Y');                    // 2025

$meses = ['ENERO','FEBRERO','MARZO','ABRIL','MAYO','JUNIO','JULIO','AGOSTO','SEPTIEMBRE','OCTUBRE','NOVIEMBRE','DICIEMBRE'];
$mes_actual = $meses[$mes_actual_num - 1];
$mes_oficio = $meses[$datos['mes_oficio_num'] - 1];

$nombre_perito = "C. " . trim($datos['nombres'] . " " . $datos['apellido_paterno'] . " " . $datos['apellido_materno']);

// Fecha del oficio que envió la autoridad
$dia_oficio = $datos['dia_oficio'];
$mes_oficio_num = $datos['mes_oficio_num'];
$año_oficio = $datos['año_oficio'];
$mes_oficio = $meses[$mes_oficio_num - 1];

// Fecha de recepción en Periciales (cuando se registró el caso)
$dia_recepcion = $datos['dia_recepcion'];
$mes_recepcion_num = $datos['mes_recepcion_num'];
$año_recepcion = $datos['año_recepcion'];
$mes_recepcion = $meses[$mes_recepcion_num - 1];

// PDF - Tamaño OFICIO (8.5" x 13") en puntos
$pdf = new TCPDF('P', 'pt', array(612, 936), true, 'UTF-8', false);
$pdf->SetCreator('SIGEP - FGE Guerrero');
$pdf->SetTitle('Oficio de Designación de Perito');
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);
// Margen superior reducido para que el texto se sobreponga al membrete
// Por esta (margen inferior súper reducido):
$pdf->SetMargins(40, 70, 40);
$pdf->SetAutoPageBreak(TRUE, 5);  // ← ¡AQUÍ ESTÁ LA CLAVE! (8 pt = ~5–6 px)

// === DESPUÉS DE AddPage() queda igual ===
$pdf->AddPage();
// Configurar fuente Tahoma para todo el documento
$pdf->SetFont('helvetica', '', 12); // TCPDF usa 'helvetica' como equivalente de Tahoma/Arial

// Agregar membrete en la parte superior - usando todo el ancho
$membretePath = 'membrete.png'; // Ajusta la ruta si es necesario

// === CONFIGURACIÓN FINAL DEL MEMBRETE (más pegado al contenido) ===
if (file_exists($membretePath)) {
    list($imgWidth, $imgHeight) = getimagesize($membretePath);
    $pageWidth = 612;
    $proportionalHeight = ($imgHeight * $pageWidth) / $imgWidth;

    // AQUÍ ESTÁ LA CLAVE: el 4to parámetro es la posición Y (empezar más abajo)
    // Ejemplo: bajar 40 pt (≈ 20 mm) → la imagen empieza más abajo
    $pdf->Image(
        $membretePath,
        0,                    // X = 0 (izquierda)
        25,                   // Y = 40 pt → ¡BAJA LA IMAGEN!
        $pageWidth,
        $proportionalHeight,
        'PNG',
        '',
        '',
        true,
        300,
        '',
        false,
        false,
        0,
        false,
        false,
        false
    );

    // Ahora el texto empieza justo donde debe (sobrepuesto al final del membrete)
    $pdf->SetY($proportionalHeight + 25 - 59);  // Ajustas según cuánto bajaste la imagen
} else {
    $pdf->SetY(15);
    $pdf->SetFont('helvetica', 'B', 14);
    $pdf->Cell(0, 10, 'FISCALÍA GENERAL DEL ESTADO DE GUERRERO', 0, 1, 'C');
    $pdf->Ln(5);
}

// === DATOS DEL COORDINADOR ===
$stmtCoord = $db->prepare("SELECT coordinador_region, clave FROM regiones WHERE nombre_region = ? LIMIT 1");
$stmtCoord->execute([$datos['nombre_region']]);
$coord = $stmtCoord->fetch(PDO::FETCH_ASSOC);
$nombre_coordinador = !empty($coord['coordinador_region']) ? trim($coord['coordinador_region']) : "EL COORDINADOR REGIONAL";
$clave_region = strtoupper($coord['clave'] ?? 'SN');

// === NÚMERO DE OFICIO OFICIAL ===
$num_oficio = "FGE/CRSP/{$clave_region}/" . ($datos['folio'] ?? '000') . "/" . $datos['año_actual'] . ".";
$lugar_solicitud = $datos['nombre_region'] ?? 'Chilpancingo de los Bravo';
$carpeta = $datos['expediente_num'] ?? 'S/N';

$html = '
<style>
    .oficio { font-family: helvetica, arial, sans-serif; font-size: 10.8pt; color: #000; }
    .text-right { text-align: right; }
    .text-center { text-align: center; }
    .bold { font-weight: bold; }
    .indent { margin-left: 60px; margin-right: 55px; text-align: justify; line-height: 1.5; }
</style>

<div class="oficio">

    <!-- TODO EL ENCABEZADO + NÚMERO DE OFICIO EN UN SOLO BLOQUE (SIN SALTO) -->
    <div style="text-align: right; line-height: 0.95; margin-bottom: 8px;">
        <!-- Encabezado institucional -->
        <div style="font-weight: bold; font-size: 12.8pt; margin:0; padding:0;">FISCALÍA GENERAL DEL ESTADO DE GUERRERO.</div>
        <div style="font-weight: bold; font-size: 10.8pt; margin:0; padding:0; position:relative; top:-2px;">VICEFISCALÍA DE INVESTIGACIÓN.</div>
        <div style="font-weight: bold; font-size: 10.8pt; margin:0; padding:0; position:relative; top:-4px;">COORDINACIÓN GENERAL DE LOS SERVICIOS PERICIALES.</div>
        <div style="font-weight: bold; font-size: 10.8pt; margin:0; padding:0; position:relative; top:-6px;">
            COORDINACIÓN REGIONAL ' . strtoupper($datos['nombre_region'] ?? 'CENTRO') . ' DE LOS SERVICIOS PERICIALES
        </div>

        <!-- NÚMERO DE OFICIO, C.I. y ASUNTO (justo debajo, sin espacio grande) -->
        <div style="font-weight: bold; font-size: 10.8pt; margin:4px 0 0 0; padding:0;">NÚMERO DE OFICIO: ' . htmlspecialchars($num_oficio) . '</div>
        <div style="font-weight: bold; font-size: 10.8pt; margin:1px 0 0 0; padding:0; position:relative; top:-1px;">C.I: ' . htmlspecialchars($carpeta) . '.</div>
        <div style="font-weight: bold; font-size: 10.8pt; margin:1px 0 0 0; padding:0; position:relative; top:-2px;">ASUNTO: SE DESIGNA PERITO.</div>
    </div>

    <div class="text-right" style="font-size: 10pt; margin-top: 20px;">
    Solicitado en la región ' . htmlspecialchars($lugar_solicitud) . ', perteneciente al estado de Guerrero, a <strong>' . $dia_actual . '</strong> de <strong>' . $mes_actual . '</strong> de <strong>' . $año_actual . '</strong>.
</div>

</div>

<!-- DESTINATARIO - ULTRA COMPACTO Y ALINEADO A LA IZQUIERDA -->
<div style="text-align: left; line-height: 0.95; margin-top: 15px; margin-bottom: 10px;">
    <div style="font-weight: bold; font-size: 11pt; margin:0; padding:0;">
        C. LCDO. ' . htmlspecialchars($datos['nombre_autoridad'] ?? 'AUTORIDAD SOLICITANTE') . '
    </div>
    <div style="font-weight: bold; font-size: 11pt; margin:0; padding:0; position:relative; top:-3px;">
        ' . htmlspecialchars($datos['cargo_autoridad'] ?? '_______________') . '
    </div>
    <div style="font-weight: bold; font-size: 11pt; margin:0; padding:0; position:relative; top:-6px;">
        P R E S E N T E
    </div>
</div>

    <!-- CUERPO DEL OFICIO -->
    <div class="indent">
    Con fundamento en lo dispuesto en los artículos 1, 8 y 21 de la Constitución Política de los Estados Unidos Mexicanos, así como de lo establecido en los Artículos 7, 17, 24 fracción VI, 31 y 34 fracción I de la Ley Orgánica de la Fiscalía General del Estado de Guerrero número 500 y Artículo 49 de su Reglamento y en atención al oficio número <strong>' . ($datos['num_oficio'] ?? 'S/N') . '</strong>, de fecha <strong>' . $dia_recepcion . ' de ' . $mes_recepcion . ' del ' . $año_recepcion . '</strong>, recepcionado en esta Coordinación Regional en fecha <strong>' . $dia_oficio . ' de ' . $mes_oficio . ' del ' . $año_oficio . '</strong>, relacionado con la Carpeta de Investigación al rubro citada, mediante el cual solicita se designe perito en materia de <strong>' . htmlspecialchars($datos['nombre_materia']) . '</strong>, y realice los trabajos descritos en el cuerpo del oficio a que hacemos referencia.
</div>

    <div class="indent">
        De lo anterior me permito hacer de su conocimiento que se designa al <strong>' . $nombre_perito . '</strong>, Perito en la materia solicitada, adscrito a esta Coordinación Regional, con residencia en <strong>REGIÓN ' . strtoupper($datos['nombre_region'] ?? 'CENTRO') . '</strong>, Guerrero, dependiente de la Fiscalía General del Estado de Guerrero, quien atenderá su solicitud, emitiendo el dictamen pericial correspondiente o en su defecto informará el impedimento que tuviera para ello dentro del término establecido en el Artículo 49 fracción VIII del Reglamento de la Ley Orgánica de la Fiscalía General del Estado de Guerrero número 500.
    </div>

    <div class="indent">
        Lo que comunico a Usted para los efectos legales conducentes a que haya lugar.
    </div>

    <div class="text-center bold" style="line-height: 1.4;">
        A T E N T A M E N T E<br>
    </div>

    <br>

    <div class="text-center bold" style="line-height: 1.5;">
        ' . htmlspecialchars($nombre_coordinador) . '<br>
        COORDINADOR REGIONAL DE LOS SERVICIOS PERICIALES<br>
        ZONA ' . strtoupper($datos['nombre_region'] ?? '_____') . '
    </div>

    <br>

    <div class="text-center" style="font-size: 9.5pt;">
        C.c.p.- Perito ' . $nombre_perito . '.- Para su conocimiento y debido cumplimiento.- debiendo informar a esta Coordinación los resultados obtenidos de su intervención.- PRESENTE.
    </div>

</div>
';

$pdf->writeHTML($html, true, false, true, false, '');

$filename = "Oficio_Designacion_" . preg_replace('/[^a-zA-Z0-9]/', '_', $datos['nomenclatura']) . ".pdf";
$pdf->Output($filename, 'I');
