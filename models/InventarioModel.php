<?php
// models/InventarioModel.php
require_once __DIR__ . '/../services/DBService.php';

class InventarioModel
{
    private $db;

    public function __construct()
    {
        $this->db = DBService::getInstance()->getConnection();
    }

    /**
     * Obtiene el inventario actual de indicios con filtros.
     * Esta consulta calcula el custodio actual basándose en la última transferencia.
     */
    public function getInventario($filtros = [])
    {
        $sql = "
            SELECT 
                i.id_indicio,
                i.nomenclatura,
                i.descripcion,
                cei.nombre_estatus AS estatus_actual,
                ctu.nombre_tipo_ubicacion AS ubicacion_actual,
                
                -- Se usa IFNULL para mostrar el custodio actual.
                IFNULL(sp_actual.nombre_completo, sp_inicial.nombre_completo) AS custodio_actual
                
            FROM indicios i
            
            -- Joins para catálogos
            LEFT JOIN catestatusindicio cei ON i.id_estatus_indicio = cei.id_estatus_indicio
            LEFT JOIN cat_tipo_ubicacion ctu ON i.id_tipo_ubicacion = ctu.id_tipo_ubicacion
            
            -- Joins para encontrar al custodio
            LEFT JOIN servidorespublicos sp_inicial ON i.id_servidor_recibe_inicial = sp_inicial.id_servidor

            -- Subconsulta para encontrar la ÚLTIMA transferencia
            LEFT JOIN (
                SELECT 
                    t.id_indicio, 
                    t.id_servidor_recibe,
                    t.fecha_hora_entrega
                FROM trazabilidadcustodia t
                INNER JOIN (
                    SELECT id_indicio, MAX(fecha_hora_entrega) AS max_fecha
                    FROM trazabilidadcustodia
                    GROUP BY id_indicio
                ) tm ON t.id_indicio = tm.id_indicio AND t.fecha_hora_entrega = tm.max_fecha
            ) AS ultima_transferencia ON i.id_indicio = ultima_transferencia.id_indicio
            
            LEFT JOIN servidorespublicos sp_actual ON ultima_transferencia.id_servidor_recibe = sp_actual.id_servidor
        ";

        // --- Aplicación de Filtros ---
        $where = [];
        $params = [];

        if (!empty($filtros['nomenclatura'])) {
            $where[] = "i.nomenclatura LIKE :nomenclatura";
            $params[':nomenclatura'] = '%' . $filtros['nomenclatura'] . '%';
        }
        if (!empty($filtros['id_estatus_indicio'])) {
            $where[] = "i.id_estatus_indicio = :id_estatus_indicio";
            $params[':id_estatus_indicio'] = $filtros['id_estatus_indicio'];
        }
        if (!empty($filtros['id_tipo_ubicacion'])) {
            $where[] = "i.id_tipo_ubicacion = :id_tipo_ubicacion";
            $params[':id_tipo_ubicacion'] = $filtros['id_tipo_ubicacion'];
        }
        
        // ⭐️ FILTRO POR REGIÓN
        if (!empty($filtros['id_region'])) {
            $where[] = "i.id_region = :id_region";
            $params[':id_region'] = $filtros['id_region'];
        }

        if (!empty($where)) {
            $sql .= " WHERE " . implode(" AND ", $where);
        }

        $sql .= " ORDER BY i.id_indicio DESC";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en getInventario [InventarioModel.php]: " . $e->getMessage());
            return [];
        }
    }

    // --- Funciones para poblar los filtros ---

    public function getEstatusParaFiltro() {
        try {
            $stmt = $this->db->query("SELECT id_estatus_indicio, nombre_estatus FROM catestatusindicio WHERE estatus = 1 ORDER BY nombre_estatus");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) { return []; }
    }

    public function getUbicacionesParaFiltro() {
        try {
            $stmt = $this->db->query("SELECT id_tipo_ubicacion, nombre_tipo_ubicacion FROM cat_tipo_ubicacion WHERE estatus = 1 ORDER BY nombre_tipo_ubicacion");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) { return []; }
    }
}