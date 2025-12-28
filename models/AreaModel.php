<?php
// models/AreaModel.php
require_once __DIR__ . '/../services/DBService.php';

class AreaModel
{
    private $db;

    public function __construct()
    {
        // ⭐️ Asegurarse que solo se conecta una vez
        $this->db = DBService::getInstance()->getConnection();
    }

    // ===================================
    // --- MÉTODOS AÑADIDOS PARA LOGGING ---
    // ===================================

    /**
     * ⭐️ NUEVO: Obtiene la información básica de un servicio pericial.
     */
    public function getServicioById($id_servicio)
    {
        $sql = "SELECT id_servicio, nombre_servicio, clave, estatus FROM servicios_periciales WHERE id_servicio = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id_servicio]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * ⭐️ NUEVO: Obtiene el nombre completo del personal.
     */
    public function getPersonalById($id_personal)
    {
        $sql = "SELECT 
                    CONCAT(nombres, ' ', apellido_paterno, IFNULL(CONCAT(' ', apellido_materno), '')) AS nombre_completo
                FROM personal WHERE id_personal = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id_personal]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * ⭐️ NUEVO: Obtiene detalles de una conexión de Recepcionista.
     */
    public function getRecepcionistaConexionById($id_conexion)
    {
        $sql = "SELECT id_servicio, id_personal, estatus FROM recepcionistas_periciales WHERE id_conexion = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id_conexion]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * ⭐️ NUEVO: Obtiene detalles de una conexión de Bodeguero.
     */
    public function getBodegueroConexionById($id_conexion)
    {
        $sql = "SELECT id_servicio, id_personal, estatus FROM bodega_periciales WHERE id_bodega_conexion = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id_conexion]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * ⭐️ NUEVO: Obtiene el ID del último servicio creado.
     * Necesario si `createServicio` devuelve `true` en lugar del ID.
     */
    public function getLastInsertId()
    {
        return $this->db->lastInsertId();
    }


    // ===================================
    // --- CRUD: SERVICIOS PERICIALES (OFICIALÍAS) ---
    // ===================================

    public function getAllServicios()
    {
        $sql = "SELECT s.id_servicio, s.nombre_servicio, s.clave, s.estatus, s.fua, 
                       l.nombre_localidad, m.nombre_municipio, r.nombre_region
                FROM servicios_periciales s
                JOIN localidades l ON s.id_localidad = l.id_localidad
                JOIN municipios m ON l.id_municipio = m.id_municipio
                JOIN regiones r ON m.id_region = r.id_region
                ORDER BY s.nombre_servicio";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC); // Se cambió a FETCH_ASSOC para consistencia
    }

    public function getRegionIdByServicio($id_servicio)
    {
        $sql = "SELECT r.id_region
                FROM servicios_periciales s
                JOIN localidades l ON s.id_localidad = l.id_localidad
                JOIN municipios m ON l.id_municipio = m.id_municipio
                JOIN regiones r ON m.id_region = r.id_region
                WHERE s.id_servicio = :id_servicio";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_servicio' => $id_servicio]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC); // Se cambió a FETCH_ASSOC para consistencia
        return $result['id_region'] ?? null;
    }

    public function createServicio($nombre, $clave, $id_localidad, $estatus = 1)
    {
        $sql = "INSERT INTO servicios_periciales (nombre_servicio, clave, id_localidad, estatus) 
                 VALUES (:nombre, :clave, :id_localidad, :estatus)";
        $stmt = $this->db->prepare($sql);
        if ($stmt->execute([':nombre' => $nombre, ':clave' => $clave, ':id_localidad' => $id_localidad, ':estatus' => $estatus])) {
             return $this->db->lastInsertId();
        }
        return false;
    }

    public function toggleServicioStatus($id_servicio, $current_status)
    {
        $new_status = ($current_status == 1) ? 0 : 1;
        $sql = "UPDATE servicios_periciales SET estatus = :new_status WHERE id_servicio = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':new_status' => $new_status, ':id' => $id_servicio]);
    }

    // ===================================
    // --- ASIGNACIÓN: RECEPCIONISTAS ---
    // ===================================

    public function getActiveRecepcionistas($id_region = null)
    {
        $sql = "SELECT p.id_personal, CONCAT(p.nombres, ' ', p.apellido_paterno) AS nombre_completo
                FROM personal p
                WHERE p.rol_id = 3 AND p.estatus = 1";
        $params = [];
        if ($id_region) {
            $sql .= " AND p.id_region = :id_region";
            $params[':id_region'] = $id_region;
        }
        $sql .= " ORDER BY p.apellido_paterno";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRecepcionistasByServicio($id_servicio)
    {
        $sql = "SELECT rc.id_conexion, rc.estatus, p.id_personal, p.num_empleado, 
                   CONCAT(p.nombres, ' ', p.apellido_paterno, IFNULL(CONCAT(' ', p.apellido_materno), '')) AS nombre_completo
            FROM recepcionistas_periciales rc
            JOIN personal p ON rc.id_personal = p.id_personal
            WHERE rc.id_servicio = :id_servicio";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_servicio' => $id_servicio]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function assignRecepcionista($id_servicio, $id_personal)
    {
        $sql = "INSERT INTO recepcionistas_periciales (id_servicio, id_personal) 
                 VALUES (:id_servicio, :id_personal)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id_servicio' => $id_servicio, ':id_personal' => $id_personal]);
    }

    public function toggleRecepcionistaStatus($id_conexion, $current_status)
    {
        $new_status = ($current_status == 1) ? 0 : 1;
        $sql = "UPDATE recepcionistas_periciales SET estatus = :new_status WHERE id_conexion = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':new_status' => $new_status, ':id' => $id_conexion]);
    }

    // ===================================
    // --- ASIGNACIÓN: BODEGUEROS ---
    // ===================================

    public function getActiveBodegueros($id_region = null)
    {
        $sql = "SELECT p.id_personal, CONCAT(p.nombres, ' ', p.apellido_paterno) AS nombre_completo
                FROM personal p
                WHERE p.rol_id = 4 AND p.estatus = 1";
        $params = [];
        if ($id_region) {
            $sql .= " AND p.id_region = :id_region";
            $params[':id_region'] = $id_region;
        }
        $sql .= " ORDER BY p.apellido_paterno";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getBodeguerosByServicio($id_servicio)
    {
        $sql = "SELECT bp.id_bodega_conexion, bp.estatus, p.id_personal, p.num_empleado, 
                   CONCAT(p.nombres, ' ', p.apellido_paterno, IFNULL(CONCAT(' ', p.apellido_materno), '')) AS nombre_completo
            FROM bodega_periciales bp
            JOIN personal p ON bp.id_personal = p.id_personal
            WHERE bp.id_servicio = :id_servicio";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_servicio' => $id_servicio]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function assignBodeguero($id_servicio, $id_personal)
    {
        // Tu lógica de ON DUPLICATE KEY UPDATE es correcta
        $sql = "INSERT INTO bodega_periciales (id_servicio, id_personal) 
                 VALUES (:id_servicio, :id_personal)
                 ON DUPLICATE KEY UPDATE estatus = 1, fua = CURRENT_TIMESTAMP()";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id_servicio' => $id_servicio, ':id_personal' => $id_personal]);
    }

    public function toggleBodegueroStatus($id_bodega_conexion, $current_status)
    {
        $new_status = ($current_status == 1) ? 0 : 1;
        $sql = "UPDATE bodega_periciales SET estatus = :new_status WHERE id_bodega_conexion = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':new_status' => $new_status, ':id' => $id_bodega_conexion]);
    }
}