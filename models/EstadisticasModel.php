<?php
// models/EstadisticasModel.php
require_once __DIR__ . '/../services/DBService.php';

class EstadisticasModel
{
    private $db;

    public function __construct()
    {
        // Asumiendo que DBService::getInstance()->getConnection() devuelve la conexión PDO
        $this->db = DBService::getInstance()->getConnection();
    }

    // -------------------------------------------------------------------------
    // MÉTODOS BASE (KPIs y Gráficos del Dashboard)
    // -------------------------------------------------------------------------

    public function getAllRegiones()
    {
        $stmt = $this->db->query("SELECT id_region, nombre_region FROM regiones ORDER BY nombre_region");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllMaterias()
    {
        $stmt = $this->db->query("SELECT id_materia, nombre_materia FROM cat_materias ORDER BY nombre_materia");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene el nombre completo de un perito.
     */
    public function getPeritoNombreById($id_perito)
    {
        $sql = "SELECT CONCAT(nombres, ' ', apellido_paterno, ' ', apellido_materno) 
                FROM personal 
                WHERE id_personal = :id_perito";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_perito' => $id_perito]);
        
        return $stmt->fetchColumn() ?: 'Perito Desconocido';
    }


    public function getResumenGeneral($id_region = null)
    {
        $stats = [];

        // Total de Casos
        $sqlCasos = "SELECT COUNT(rc.id_caso) 
                     FROM registro_casos rc 
                     JOIN agencias a ON rc.id_agencia = a.id_agencia
                     JOIN localidades l ON a.id_localidad = l.id_localidad
                     JOIN municipios m ON l.id_municipio = m.id_municipio";
        
        $whereRegion = $id_region ? " WHERE m.id_region = :id_region" : "";
        
        $stmtCasos = $this->db->prepare($sqlCasos . $whereRegion);
        if ($id_region) $stmtCasos->execute(['id_region' => $id_region]);
        else $stmtCasos->execute();
        $stats['total_casos'] = $stmtCasos->fetchColumn();


        // Total de Indicios
        $sqlIndicios = "SELECT COUNT(id_indicio) FROM indicios i";
        $whereIndicios = $id_region ? " WHERE i.id_region = :id_region" : "";
        
        $stmtIndicios = $this->db->prepare($sqlIndicios . $whereIndicios);
        if ($id_region) $stmtIndicios->execute(['id_region' => $id_region]);
        else $stmtIndicios->execute();
        $stats['total_indicios'] = $stmtIndicios->fetchColumn();


        // Total de Dictámenes (Asignaciones finalizadas)
        $sqlDictamenes = "SELECT COUNT(ap.id_asignacion) FROM asignacion_peritos ap 
                          JOIN personal p ON ap.id_personal = p.id_personal
                          WHERE ap.id_estatus_perito = 3"; // 3 = Finalizado
        
        $whereDictamenes = $id_region ? " AND p.id_region = :id_region" : "";
        
        $stmtDictamenes = $this->db->prepare($sqlDictamenes . $whereDictamenes);
        if ($id_region) $stmtDictamenes->execute(['id_region' => $id_region]);
        else $stmtDictamenes->execute();
        $stats['total_dictamenes'] = $stmtDictamenes->fetchColumn();


        // Total de Peritos Activos
        $sqlPeritos = "SELECT COUNT(id_personal) FROM personal p 
                       WHERE p.rol_id = 2 AND p.estatus = 1"; // Rol 2 = Perito, Estatus 1 = Activo
        
        $wherePeritos = $id_region ? " AND p.id_region = :id_region" : "";
        
        $stmtPeritos = $this->db->prepare($sqlPeritos . $wherePeritos);
        
        // ⭐️ Corrección para la ejecución del parámetro de región ⭐️
        if ($id_region) $stmtPeritos->execute(['id_region' => $id_region]);
        else $stmtPeritos->execute();
        $stats['total_peritos'] = $stmtPeritos->fetchColumn();

        return $stats;
    }

    public function getDesempeñoPeritos($id_region = null)
    {
        $sql = "SELECT 
                    CONCAT(p.nombres, ' ', p.apellido_paterno) as nombre_perito,
                    SUM(CASE WHEN ap.id_estatus_perito = 3 THEN 1 ELSE 0 END) as atendidos,
                    SUM(CASE WHEN ap.id_estatus_perito IN (1, 2) THEN 1 ELSE 0 END) as pendientes
                FROM personal p
                LEFT JOIN asignacion_peritos ap ON p.id_personal = ap.id_personal
                WHERE p.rol_id = 2 AND p.estatus = 1"; 

        if ($id_region) {
            $sql .= " AND p.id_region = :id_region"; 
        }

        $sql .= " GROUP BY p.id_personal, nombre_perito";
        
        $stmt = $this->db->prepare($sql);
        if ($id_region) $stmt->execute(['id_region' => $id_region]); 
        else $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getEstatusIndicios($id_region = null)
    {
        $sql = "SELECT 
                    cei.nombre_estatus,
                    COUNT(i.id_indicio) as cantidad
                FROM indicios i
                JOIN catestatusindicio cei ON i.id_estatus_indicio = cei.id_estatus_indicio
                WHERE 1=1";

        if ($id_region) {
            $sql .= " AND i.id_region = :id_region"; 
        }

        $sql .= " GROUP BY cei.nombre_estatus ORDER BY cantidad DESC";

        $stmt = $this->db->prepare($sql);
        if ($id_region) $stmt->execute(['id_region' => $id_region]); 
        else $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTopMaterias($id_region = null)
    {
        $sql = "SELECT 
                    cm.nombre_materia,
                    COUNT(smr.id_materia) as total_solicitudes
                FROM solicitud_materia_requerida smr
                JOIN cat_materias cm ON smr.id_materia = cm.id_materia
                JOIN solicitudes s ON smr.id_solicitud = s.id_solicitud
                JOIN registro_casos rc ON s.id_caso = rc.id_caso
                JOIN agencias a ON rc.id_agencia = a.id_agencia
                JOIN localidades l ON a.id_localidad = l.id_localidad
                JOIN municipios m ON l.id_municipio = m.id_municipio
                WHERE 1=1";

        if ($id_region) {
            $sql .= " AND m.id_region = :id_region"; 
        }

        $sql .= " GROUP BY cm.nombre_materia 
                  ORDER BY total_solicitudes DESC 
                  LIMIT 5";
        
        $stmt = $this->db->prepare($sql);
        if ($id_region) $stmt->execute(['id_region' => $id_region]); 
        else $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getConteoCadaveresPorMes($id_region = null)
    {
        $sql = "SELECT 
                    YEAR(d.fecha_elaboracion) as anio,
                    MONTH(d.fecha_elaboracion) as mes_num,
                    CASE MONTH(d.fecha_elaboracion)
                        WHEN 1 THEN 'Enero' WHEN 2 THEN 'Febrero' WHEN 3 THEN 'Marzo' 
                        WHEN 4 THEN 'Abril' WHEN 5 THEN 'Mayo' WHEN 6 THEN 'Junio' 
                        WHEN 7 THEN 'Julio' WHEN 8 THEN 'Agosto' WHEN 9 THEN 'Septiembre' 
                        WHEN 10 THEN 'Octubre' WHEN 11 THEN 'Noviembre' WHEN 12 THEN 'Diciembre'
                    END as mes_nombre,
                    COALESCE(SUM(CAST(dcd.valor AS UNSIGNED)), 0) as total_cadaveres
                FROM dictamenes d
                JOIN dictamen_campos_dinamicos dcd ON d.id_dictamen = dcd.id_dictamen
                JOIN solicitudes s ON d.id_solicitud = s.id_solicitud
                JOIN registro_casos rc ON s.id_caso = rc.id_caso
                JOIN agencias a ON rc.id_agencia = a.id_agencia
                JOIN localidades l ON a.id_localidad = l.id_localidad
                JOIN municipios m ON l.id_municipio = m.id_municipio
                WHERE dcd.nombre_campo = 'num_cadaver'
                AND YEAR(d.fecha_elaboracion) = YEAR(CURDATE())";
        
        if ($id_region) {
            $sql .= " AND m.id_region = :id_region"; 
        }

        $sql .= " GROUP BY anio, mes_num, mes_nombre ORDER BY anio ASC, mes_num ASC";
        
        $stmt = $this->db->prepare($sql);
        $params = [];
        if ($id_region) $params['id_region'] = $id_region;
        
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // -------------------------------------------------------------------------
    // MÉTODOS DE DICTÁMENES Y EXPORTACIÓN
    // -------------------------------------------------------------------------

    public function getDetalleDictamenesPorPerito($id_region = null)
    {
        $sql = "SELECT 
                    p.id_personal, 
                    CONCAT(p.nombres, ' ', p.apellido_paterno, ' ', p.apellido_materno) as nombre_completo,
                    r.nombre_region,
                    COUNT(ap.id_asignacion) as total_asignados,
                    SUM(CASE WHEN ap.id_estatus_perito = 3 THEN 1 ELSE 0 END) as finalizados,
                    SUM(CASE WHEN ap.id_estatus_perito IN (1, 2) THEN 1 ELSE 0 END) as pendientes
                FROM personal p
                LEFT JOIN asignacion_peritos ap ON p.id_personal = ap.id_personal
                LEFT JOIN regiones r ON p.id_region = r.id_region
                WHERE p.rol_id = 2 AND p.estatus = 1"; 

        if ($id_region) {
            $sql .= " AND p.id_region = :id_region"; 
        }

        $sql .= " GROUP BY p.id_personal, nombre_completo, r.nombre_region";

        $stmt = $this->db->prepare($sql);
        if ($id_region) $stmt->execute(['id_region' => $id_region]); 
        else $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Obtiene los dictámenes pendientes de un perito con filtros detallados.
     */
    public function getDictamenesPendientesByPeritoAndFilters(array $filtros)
    {
        $sql = "SELECT 
                    ap.id_sol_materia,
                    rc.expediente_num,
                    rc.num_oficio,
                    cm.nombre_materia,
                    smr.descripcion_requerida,
                    DATE(ap.fecha_asignacion) AS fecha_asignacion,
                    cep.nombre_estatus
                FROM asignacion_peritos ap
                JOIN cat_estatus_perito cep ON ap.id_estatus_perito = cep.id_estatus_perito
                JOIN solicitud_materia_requerida smr ON ap.id_sol_materia = smr.id_sol_materia
                JOIN cat_materias cm ON smr.id_materia = cm.id_materia
                JOIN solicitudes s ON smr.id_solicitud = s.id_solicitud
                JOIN registro_casos rc ON s.id_caso = rc.id_caso
                WHERE ap.id_personal = ?"; // Usamos ? para el ID del perito

        $params = [$filtros['id_perito']];

        if (!empty($filtros['expediente'])) {
            $sql .= " AND rc.expediente_num LIKE ?";
            $params[] = '%' . $filtros['expediente'] . '%';
        }
        
        if (!empty($filtros['oficio'])) {
            $sql .= " AND rc.num_oficio LIKE ?";
            $params[] = '%' . $filtros['oficio'] . '%';
        }
        
        if (!empty($filtros['id_materia'])) {
            $sql .= " AND cm.id_materia = ?";
            $params[] = $filtros['id_materia'];
        }

        // Manejo del estatus con múltiples IDs (usando parámetros posicionales)
        $estatus_ids = [];
        if (!empty($filtros['estatus'])) {
            // Si el valor NO es vacío ('1,2' o '3'), se filtran esos estatus.
            $estatus_ids = array_map('intval', explode(',', $filtros['estatus']));
        } 

        if (!empty($estatus_ids)) {
            $placeholders = implode(',', array_fill(0, count($estatus_ids), '?'));
            $sql .= " AND cep.id_estatus_perito IN (" . $placeholders . ")";
            $params = array_merge($params, $estatus_ids);
        }

        if (!empty($filtros['fecha_inicio'])) {
            $sql .= " AND DATE(ap.fecha_asignacion) >= ?";
            $params[] = $filtros['fecha_inicio'];
        }

        if (!empty($filtros['fecha_fin'])) {
            $sql .= " AND DATE(ap.fecha_asignacion) <= ?";
            $params[] = $filtros['fecha_fin'];
        }

        $sql .= " ORDER BY ap.fecha_asignacion DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Obtiene todos los Indicios/Solicitudes con todos los filtros requeridos para la exportación.
     * ⭐️ MODIFICACIÓN: Se cambia el FROM para dar prioridad a los CASOS/SOLICITUDES (más robusto).
     */
    public function getDatosParaExportar(array $filtros)
    {
        $sql = "SELECT 
                    rc.expediente_num AS 'Expediente/Carpeta',
                    rc.num_oficio AS 'Oficio de Solicitud',
                    GROUP_CONCAT(DISTINCT cm.nombre_materia SEPARATOR ', ') AS 'Materias Solicitadas',
                    i.nomenclatura AS 'Nomenclatura Indicio',
                    i.descripcion AS 'Descripción Indicio',
                    r.nombre_region AS 'Región',
                    COALESCE(cei.nombre_estatus, 'Sin Indicio') AS 'Estatus Actual', -- Muestra 'Sin Indicio' si solo trae el caso
                    rc.fecha_registro AS 'Fecha de Solicitud'
                FROM registro_casos rc                                  -- ⭐️ 1. CAMBIO DE ENFOQUE: Empezamos por el Caso
                
                LEFT JOIN solicitudes s ON rc.id_caso = s.id_caso         -- Solicitud del caso
                LEFT JOIN solicitud_materia_requerida smr ON s.id_solicitud = smr.id_solicitud
                LEFT JOIN cat_materias cm ON smr.id_materia = cm.id_materia
                
                -- Navegar a Región desde el Caso
                LEFT JOIN agencias a ON rc.id_agencia = a.id_agencia     
                LEFT JOIN localidades l ON a.id_localidad = l.id_localidad
                LEFT JOIN municipios m ON l.id_municipio = m.id_municipio
                LEFT JOIN regiones r ON m.id_region = r.id_region         
                
                LEFT JOIN indicios i ON i.id_caso = rc.id_caso            -- Indicios del caso (Puede ser NULL)
                LEFT JOIN catestatusindicio cei ON i.id_estatus_indicio = cei.id_estatus_indicio
                
                WHERE 1=1";

        $params = [];

        // --- Filtros de Caso (Expediente/Oficio) ---
        if (!empty($filtros['expediente'])) {
            $sql .= " AND rc.expediente_num LIKE :expediente";
            $params['expediente'] = '%' . $filtros['expediente'] . '%';
        }
        
        if (!empty($filtros['oficio'])) {
            $sql .= " AND rc.num_oficio LIKE :oficio";
            $params['oficio'] = '%' . $filtros['oficio'] . '%';
        }
        
        // --- Filtro de Región del Caso ---
        if (isset($filtros['id_region']) && !empty($filtros['id_region'])) {
            $sql .= " AND m.id_region = :id_region";
            $params['id_region'] = $filtros['id_region'];
        }
        
        // --- Filtro de Materia ---
        if (!empty($filtros['id_materia'])) {
            $sql .= " AND EXISTS (
                        SELECT 1 FROM solicitud_materia_requerida smr2 
                        JOIN solicitudes s2 ON smr2.id_solicitud = s2.id_solicitud
                        WHERE s2.id_caso = rc.id_caso AND smr2.id_materia = :id_materia
                    )";
            $params['id_materia'] = $filtros['id_materia'];
        }

        // --- Filtros de Fecha ---
        if (!empty($filtros['fecha_inicio'])) {
            $sql .= " AND DATE(rc.fecha_registro) >= :fecha_inicio";
            $params['fecha_inicio'] = $filtros['fecha_inicio'];
        }

        if (!empty($filtros['fecha_fin'])) {
            $sql .= " AND DATE(rc.fecha_registro) <= :fecha_fin";
            $params['fecha_fin'] = $filtros['fecha_fin'];
        }

        // --- Filtro de Pendientes (Solo Indicios Pendientes) ---
        if (isset($filtros['pendientes']) && $filtros['pendientes'] == 1) {
            $sql .= " AND i.id_estatus_indicio IN (1, 2, 4, 8)";
        }

        // ⭐️ 2. AGRUPACIÓN CLAVE: Agrupar por Caso e Indicio ⭐️
        // Permite que aparezcan filas de casos sin indicios, pero también filas separadas para cada indicio.
        $sql .= " GROUP BY rc.id_caso, i.id_indicio, rc.expediente_num, rc.num_oficio, i.nomenclatura, i.descripcion, r.nombre_region, cei.nombre_estatus, rc.fecha_registro";
        $sql .= " ORDER BY rc.fecha_registro DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}