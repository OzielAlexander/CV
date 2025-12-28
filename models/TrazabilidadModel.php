<?php
// models/TrazabilidadModel.php
class TrazabilidadModel {
    private $db;

    /**
     * Constructor que recibe la conexión PDO.
     * @param PDO $db_connection Objeto de conexión PDO válido.
     */
    public function __construct($db_connection) {
        if (!$db_connection instanceof PDO) {
             throw new InvalidArgumentException("Se esperaba una conexión PDO válida.");
        }
        $this->db = $db_connection;
    }

    /**
     * Obtiene TODOS los registros de trazabilidad con filtros opcionales.
     * ⭐️ MODIFICADO: Acepta y aplica filtro 'id_region_indicio'.
     */
    public function getAllTrazabilidad($filtros = []) {
        // Base de la consulta con todos los JOINs necesarios
        $sql = "SELECT 
                    t.id_trazabilidad, t.fecha_hora_entrega, t.actividad_proposito, 
                    t.lugar_permanencia, t.observaciones,
                    i.nomenclatura AS indicio_nomenclatura,
                    i.id_indicio,
                    
                    -- Prioriza la tabla 'personal' (internos) primero
                    COALESCE(
                        CONCAT(p_entrega.nombres, ' ', p_entrega.apellido_paterno, ' (', r_entrega.nombre_rol, ')'),
                        CONCAT(sp_entrega.nombre_completo, ' (', sp_entrega.institucion_cargo, ')')
                    ) AS servidor_entrega_nombre,
                    
                    COALESCE(
                        CONCAT(p_recibe.nombres, ' ', p_recibe.apellido_paterno, ' (', r_recibe.nombre_rol, ')'),
                        CONCAT(sp_recibe.nombre_completo, ' (', sp_recibe.institucion_cargo, ')')
                    ) AS servidor_recibe_nombre
                    
                FROM trazabilidadcustodia t
                
                JOIN indicios i ON t.id_indicio = i.id_indicio
                
                -- Joins para SERVIDOR ENTREGA
                LEFT JOIN servidorespublicos sp_entrega ON t.id_servidor_entrega = sp_entrega.id_servidor
                LEFT JOIN personal p_entrega ON t.id_servidor_entrega = p_entrega.id_personal
                LEFT JOIN roles r_entrega ON p_entrega.rol_id = r_entrega.id_rol
                
                -- Joins para SERVIDOR RECIBE
                LEFT JOIN servidorespublicos sp_recibe ON t.id_servidor_recibe = sp_recibe.id_servidor
                LEFT JOIN personal p_recibe ON t.id_servidor_recibe = p_recibe.id_personal
                LEFT JOIN roles r_recibe ON p_recibe.rol_id = r_recibe.id_rol";


        $where_clauses = []; 
        $params = [];        

        // --- Filtros Existentes ---
        if (!empty($filtros['nomenclatura'])) {
            $where_clauses[] = "i.nomenclatura LIKE :nomenclatura";
            $params[':nomenclatura'] = '%' . $filtros['nomenclatura'] . '%';
        }
        
        // Filtro de Servidor Entrega/Recibe
        if (!empty($filtros['servidor_entrega'])) {
            $where_clauses[] = "(p_entrega.nombres LIKE :servidor_entrega OR p_entrega.apellido_paterno LIKE :servidor_entrega OR sp_entrega.nombre_completo LIKE :servidor_entrega)";
            $params[':servidor_entrega'] = '%' . $filtros['servidor_entrega'] . '%';
        }
         if (!empty($filtros['servidor_recibe'])) {
            $where_clauses[] = "(p_recibe.nombres LIKE :servidor_recibe OR p_recibe.apellido_paterno LIKE :servidor_recibe OR sp_recibe.nombre_completo LIKE :servidor_recibe)";
            $params[':servidor_recibe'] = '%' . $filtros['servidor_recibe'] . '%';
        }
        
        // ⭐️ FILTRO CRÍTICO: RESTRICCIÓN POR REGIÓN DEL INDICIO ⭐️
        if (!empty($filtros['id_region_indicio'])) {
            $where_clauses[] = "i.id_region = :id_region_indicio";
            $params[':id_region_indicio'] = $filtros['id_region_indicio'];
        }

        if (!empty($filtros['fecha_inicio'])) {
            $where_clauses[] = "DATE(t.fecha_hora_entrega) >= :fecha_inicio";
            $params[':fecha_inicio'] = $filtros['fecha_inicio'];
        }
        if (!empty($filtros['fecha_fin'])) {
            $where_clauses[] = "DATE(t.fecha_hora_entrega) <= :fecha_fin";
            $params[':fecha_fin'] = $filtros['fecha_fin'];
        }
         if (!empty($filtros['actividad'])) {
            $where_clauses[] = "t.actividad_proposito LIKE :actividad";
            $params[':actividad'] = '%' . $filtros['actividad'] . '%';
        }
        
        // --- Aplicar Filtros ---
        if (!empty($where_clauses)) {
            $sql .= " WHERE " . implode(" AND ", $where_clauses);
        }

        $sql .= " ORDER BY t.fecha_hora_entrega DESC"; 

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC); 
        } catch (PDOException $e) {
            error_log("Error getAllTrazabilidad [TrazabilidadModel.php]: " . $e->getMessage());
            error_log("SQL: " . $sql);
            return [];
        }
    }
}
?>