<?php
// models/AgenciaModel.php
require_once __DIR__ . '/../services/DBService.php';

class AgenciaModel
{
    private $db;

    public function __construct()
    {
        $this->db = DBService::getInstance()->getConnection();
    }

    // ===================================
    // --- CRUD: AGENCIAS ---
    // ===================================

    public function createAgenciaSimple($clave, $nombre, $id_region)
    {
        try {
            $stmt = $this->db->prepare("
            INSERT INTO agencias (clave, nombre_agencia, id_region, estatus)
            VALUES (?, ?, ?, 1)
        ");
            return $stmt->execute([$clave, $nombre, $id_region]);
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Obtiene todas las agencias con sus detalles de ubicaci¨®n.
     */
    public function getAllAgencias()
    {
        $sql = "SELECT a.id_agencia, a.clave, a.nombre_agencia, a.id_localidad, a.estatus, a.fua,
                l.nombre_localidad, 
                m.id_municipio, m.nombre_municipio,
                r.id_region, r.nombre_region
            FROM agencias a
            LEFT JOIN localidades l ON a.id_localidad = l.id_localidad
            LEFT JOIN municipios m ON l.id_municipio = m.id_municipio
            LEFT JOIN regiones r ON m.id_region = r.id_region
            ORDER BY a.nombre_agencia";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * Obtiene solo agencias activas para dropdowns
     */
    public function getAllActiveAgencias()
    {
        $stmt = $this->db->query("SELECT id_agencia, clave, nombre_agencia FROM agencias WHERE estatus = 1 ORDER BY nombre_agencia");
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getAgenciaById($id_agencia)
    {
        $sql = "SELECT * FROM agencias WHERE id_agencia = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id_agencia]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function createAgencia($clave, $nombre, $id_localidad)
    {
        $sql = "INSERT INTO agencias (clave, nombre_agencia, id_localidad, estatus) 
                VALUES (:clave, :nombre, :id_localidad, 1)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':clave' => $clave, ':nombre' => $nombre, ':id_localidad' => $id_localidad]);
    }

    public function updateAgencia($id_agencia, $clave, $nombre, $id_localidad)
    {
        $sql = "UPDATE agencias SET clave = :clave, nombre_agencia = :nombre, id_localidad = :id_localidad 
                WHERE id_agencia = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':clave' => $clave, ':nombre' => $nombre, ':id_localidad' => $id_localidad, ':id' => $id_agencia]);
    }

    public function toggleAgenciaStatus($id_agencia, $current_status)
    {
        $new_status = ($current_status == 1) ? 0 : 1;
        $sql = "UPDATE agencias SET estatus = :new_status WHERE id_agencia = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':new_status' => $new_status, ':id' => $id_agencia]);
    }

    public function deleteAgencia($id_agencia)
    {
        // NOTA: Requiere revisi¨®n de Foreign Keys, especialmente 'autoridades_internas_detalles'
        $sql = "DELETE FROM agencias WHERE id_agencia = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id_agencia]);
    }

    /**
     * Obtiene agencias activas filtradas por regi¨®n.
     */
    public function getActiveAgenciasByRegion($id_region)
    {
        $sql = "SELECT a.id_agencia, a.clave, a.nombre_agencia
                FROM agencias a
                JOIN localidades l ON a.id_localidad = l.id_localidad
                JOIN municipios m ON l.id_municipio = m.id_municipio
                JOIN regiones r ON m.id_region = r.id_region
                WHERE a.estatus = 1 AND r.id_region = :id_region
                ORDER BY a.nombre_agencia";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_region' => $id_region]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getUltimaAgenciaCreada()
    {
        $sql = "SELECT id_agencia, clave, nombre_agencia FROM agencias ORDER BY id_agencia DESC LIMIT 1";
        $stmt = $this->db->query($sql);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }
}
