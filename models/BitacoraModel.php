<?php
// models/BitacoraModel.php
class BitacoraModel {
    private $db;

    public function __construct($db_connection) {
        if (!$db_connection instanceof PDO) {
            throw new InvalidArgumentException("Se esperaba una conexión PDO válida.");
        }
        $this->db = $db_connection;
    }

    /**
     * Obtiene los registros de la bitácora, con filtros y paginación.
     * ⭐️ MODIFICADO: Añadido JOIN con 'personal' y parámetros LIMIT/OFFSET.
     */
    public function getAllLogs($filtros = [], $limit, $offset) {
        // ⭐️ MODIFICADO: 'b' es bitacora_acciones, 'p' es personal.
        // Se usa COALESCE para mostrar el nombre de 'personal' primero, 
        // si es nulo, muestra el 'nombre_usuario' guardado en la bitácora.
        $sql = "SELECT 
                    b.id_bitacora, 
                    b.fecha_hora, 
                    COALESCE(CONCAT(p.nombres, ' ', p.apellido_paterno), b.nombre_usuario, 'Sistema') AS nombre_usuario,
                    b.modulo, 
                    b.accion, 
                    b.descripcion_detalle 
                FROM bitacora_acciones b
                LEFT JOIN personal p ON b.id_personal = p.id_personal";
        
        $where = [];
        $params = [];

        if (!empty($filtros['id_personal'])) {
            $where[] = "b.id_personal = :id_personal";
            $params[':id_personal'] = $filtros['id_personal'];
        }
        if (!empty($filtros['modulo'])) {
            $where[] = "b.modulo = :modulo";
            $params[':modulo'] = $filtros['modulo'];
        }
        if (!empty($filtros['fecha_inicio'])) {
            $where[] = "DATE(b.fecha_hora) >= :fecha_inicio";
            $params[':fecha_inicio'] = $filtros['fecha_inicio'];
        }
        if (!empty($filtros['fecha_fin'])) {
            $where[] = "DATE(b.fecha_hora) <= :fecha_fin";
            $params[':fecha_fin'] = $filtros['fecha_fin'];
        }

        if (!empty($where)) {
            $sql .= " WHERE " . implode(" AND ", $where);
        }

        // ⭐️ MODIFICADO: Se usa LIMIT y OFFSET para paginación
        $sql .= " ORDER BY b.fecha_hora DESC LIMIT :limit OFFSET :offset"; 
        
        // Añadimos los parámetros de paginación
        $params[':limit'] = $limit;
        $params[':offset'] = $offset;

        try {
            $stmt = $this->db->prepare($sql);
            
            // ⭐️ MODIFICADO: Se bindean los tipos de dato para LIMIT/OFFSET
            $stmt->bindParam(':limit', $params[':limit'], PDO::PARAM_INT);
            $stmt->bindParam(':offset', $params[':offset'], PDO::PARAM_INT);
            
            // Bindeo del resto de parámetros
            foreach ($params as $key => &$val) {
                if ($key !== ':limit' && $key !== ':offset') {
                    $stmt->bindParam($key, $val);
                }
            }

            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error getAllLogs [BitacoraModel.php]: " . $e->getMessage());
            return [];
        }
    }

    /**
     * ⭐️ NUEVA FUNCIÓN: Cuenta el total de registros que coinciden con los filtros.
     */
    public function countAllLogs($filtros = []) {
        $sql = "SELECT COUNT(b.id_bitacora) 
                FROM bitacora_acciones b
                LEFT JOIN personal p ON b.id_personal = p.id_personal";
        
        $where = [];
        $params = [];

        if (!empty($filtros['id_personal'])) {
            $where[] = "b.id_personal = :id_personal";
            $params[':id_personal'] = $filtros['id_personal'];
        }
        if (!empty($filtros['modulo'])) {
            $where[] = "b.modulo = :modulo";
            $params[':modulo'] = $filtros['modulo'];
        }
        if (!empty($filtros['fecha_inicio'])) {
            $where[] = "DATE(b.fecha_hora) >= :fecha_inicio";
            $params[':fecha_inicio'] = $filtros['fecha_inicio'];
        }
        if (!empty($filtros['fecha_fin'])) {
            $where[] = "DATE(b.fecha_hora) <= :fecha_fin";
            $params[':fecha_fin'] = $filtros['fecha_fin'];
        }

        if (!empty($where)) {
            $sql .= " WHERE " . implode(" AND ", $where);
        }

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return (int)$stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log("Error countAllLogs [BitacoraModel.php]: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Obtiene la lista de usuarios para poblar el dropdown de filtro.
     * ⭐️ MODIFICADO: Ahora consulta la tabla 'personal' directamente.
     */
    public function getUsuariosParaFiltro() {
        try {
            // Consulta a la tabla 'personal' para obtener la lista real de usuarios
            $sql = "SELECT 
                        id_personal, 
                        CONCAT(nombres, ' ', apellido_paterno) AS nombre_usuario
                    FROM personal 
                    WHERE estatus = 1 
                    ORDER BY nombre_usuario ASC";
            $stmt = $this->db->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error getUsuariosParaFiltro [BitacoraModel.php]: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Obtiene la lista de módulos para poblar el dropdown de filtro.
     */
    public function getModulosParaFiltro() {
        // Lista manual de todos tus módulos para asegurar que aparezcan todos
        $modulos = [
            ['modulo' => 'Agencias'],
            ['modulo' => 'Areas de Atención'],
            ['modulo' => 'Asignaciones'],
            ['modulo' => 'Autoridades'],
            ['modulo' => 'Bitácora'],
            ['modulo' => 'Dictámenes'],
            ['modulo' => 'Estadísticas'],
            ['modulo' => 'Indicios'],
            ['modulo' => 'Indicios (Bodega)'],
            ['modulo' => 'Indicios (Perito)'],
            ['modulo' => 'Indicios (Trazabilidad)'],
            ['modulo' => 'Inventario'],
            ['modulo' => 'Login'],
            ['modulo' => 'Materias Periciales'],
            ['modulo' => 'Notificaciones'],
            ['modulo' => 'Oficialía'],
            ['modulo' => 'Perfil'],
            ['modulo' => 'Personal'],
            ['modulo' => 'Solicitudes'],
            ['modulo' => 'Trazabilidad'],
            ['modulo' => 'Trazabilidad (Global)'],
            ['modulo' => 'Ubicaciones']
        ];
        
        return $modulos;
    }
}
?>