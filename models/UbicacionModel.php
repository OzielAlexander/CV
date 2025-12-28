<?php
// models/ubicacionModel.php
require_once __DIR__ . '/../services/DBService.php';

class UbicacionModel
{
    private $db;

    public function __construct()
    {
        $this->db = DBService::getInstance()->getConnection();
    }

    // ===================================
    // --- REGION CRUD ---
    // ===================================

    public function getAllRegiones()
    {
        $stmt = $this->db->query("SELECT id_region, clave, nombre_region, coordinador_region, fua 
                              FROM regiones 
                              ORDER BY nombre_region");
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getRegionById($id_region)
    {
        // READ by ID
        $sql = "SELECT id_region, clave, nombre_region, fua FROM regiones WHERE id_region = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id_region]);
        return $stmt->fetch(PDO::FETCH_OBJ); // Devuelve OBJETO
    }

    /**
     * ⭐️ CORREGIDO: Devuelve el ID insertado o false.
     */
    public function createRegion($clave, $nombre, $coordinador = null)
    {
        $sql = "INSERT INTO regiones (clave, nombre_region, coordinador_region) 
            VALUES (:clave, :nombre, :coordinador)";
        try {
            $stmt = $this->db->prepare($sql);
            $exec = $stmt->execute([
                ':clave'       => $clave,
                ':nombre'      => $nombre,
                ':coordinador' => $coordinador ?: null
            ]);
            return $exec ? $this->db->lastInsertId() : false;
        } catch (\PDOException $e) {
            return false;
        }
    }

    public function updateRegion($id_region, $clave, $nombre)
    {
        // UPDATE
        $sql = "UPDATE regiones SET clave = :clave, nombre_region = :nombre WHERE id_region = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':clave' => $clave, ':nombre' => $nombre, ':id' => $id_region]);
    }

    public function updateCoordinadorRegion($id_region, $coordinador)
    {
        $sql = "UPDATE regiones 
            SET coordinador_region = :coordinador, fua = NOW() 
            WHERE id_region = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':coordinador' => $coordinador ?: null,
            ':id'          => $id_region
        ]);
    }

    public function deleteRegion($id_region)
    {
        // DELETE
        $sql = "DELETE FROM regiones WHERE id_region = :id";
        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':id' => $id_region]);
        } catch (\PDOException $e) {
            return false; // Fallo por Foreign Key
        }
    }

    // ===================================
    // --- MUNICIPIO CRUD ---
    // ===================================

    public function getAllMunicipalidades()
    {
        // MODIFIED: Fetches the region name using a JOIN
        $sql = "SELECT m.id_municipio, m.nombre_municipio, r.nombre_region, m.id_region, m.fua 
             FROM municipios m 
             JOIN regiones r ON m.id_region = r.id_region 
             ORDER BY m.nombre_municipio";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getMunicipioById($id_municipio)
    {
        // READ by ID
        $sql = "SELECT id_municipio, nombre_municipio, id_region, fua FROM municipios WHERE id_municipio = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id_municipio]);
        return $stmt->fetch(PDO::FETCH_OBJ); // Devuelve OBJETO
    }

    /**
     * ⭐️ CORREGIDO: Devuelve el ID insertado o false.
     */
    public function createMunicipio($nombre, $id_region)
    {
        $sql = "INSERT INTO municipios (nombre_municipio, id_region) VALUES (:nombre, :id_region)";
        try {
            $stmt = $this->db->prepare($sql);
            if ($stmt->execute([':nombre' => $nombre, ':id_region' => $id_region])) {
                return $this->db->lastInsertId();
            }
            return false;
        } catch (\PDOException $e) {
            return false;
        }
    }

    public function updateMunicipio($id_municipio, $nombre, $id_region)
    {
        // UPDATE
        $sql = "UPDATE municipios SET nombre_municipio = :nombre, id_region = :id_region WHERE id_municipio = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':nombre' => $nombre, ':id_region' => $id_region, ':id' => $id_municipio]);
    }

    public function deleteMunicipio($id_municipio)
    {
        // DELETE
        $sql = "DELETE FROM municipios WHERE id_municipio = :id";
        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':id' => $id_municipio]);
        } catch (\PDOException $e) {
            return false; // Fallo por Foreign Key
        }
    }

    // ===================================
    // --- LOCALIDAD CRUD ---
    // ===================================

    public function getAllLocalidades()
    {
        // MODIFIED: Added l.abrev_localidad
        $sql = "SELECT l.id_localidad, l.nombre_localidad, l.abrev_localidad, l.codigo_postal, l.descripcion, 
             m.nombre_municipio, l.id_municipio, l.fua 
             FROM localidades l 
             JOIN municipios m ON l.id_municipio = m.id_municipio 
             ORDER BY l.nombre_localidad";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getLocalidadById($id_localidad)
    {
        // MODIFIED: Added abrev_localidad
        $sql = "SELECT id_localidad, nombre_localidad, abrev_localidad, id_municipio, descripcion, codigo_postal, fua 
                 FROM localidades WHERE id_localidad = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id_localidad]);
        return $stmt->fetch(PDO::FETCH_OBJ); // Devuelve OBJETO
    }

    /**
     * ⭐️ CORREGIDO: Devuelve el ID insertado o false.
     */
    public function createLocalidad($nombre, $abrev, $id_municipio, $cp = null)
    {
        $sql = "INSERT INTO localidades (nombre_localidad, abrev_localidad, id_municipio, codigo_postal) VALUES (:nombre, :abrev, :id_municipio, :cp)";
        try {
            $stmt = $this->db->prepare($sql);
            if ($stmt->execute([
                ':nombre' => $nombre,
                ':abrev' => $abrev,
                ':id_municipio' => $id_municipio,
                ':cp' => $cp
            ])) {
                return $this->db->lastInsertId();
            }
            return false;
        } catch (\PDOException $e) {
            return false;
        }
    }

    public function updateLocalidad($id_localidad, $nombre, $abrev, $id_municipio, $cp, $descripcion = null)
    {
        // UPDATE
        $sql = "UPDATE localidades SET 
                         nombre_localidad = :nombre, 
                         abrev_localidad = :abrev, 
                         id_municipio = :id_municipio, 
                         codigo_postal = :cp, 
                         descripcion = :descripcion 
                 WHERE id_localidad = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nombre' => $nombre,
            ':abrev' => $abrev,
            ':id_municipio' => $id_municipio,
            ':cp' => $cp,
            ':descripcion' => $descripcion,
            ':id' => $id_localidad
        ]);
    }

    public function deleteLocalidad($id_localidad)
    {
        // DELETE
        $sql = "DELETE FROM localidades WHERE id_localidad = :id";
        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':id' => $id_localidad]);
        } catch (\PDOException $e) {
            return false; // Fallo por Foreign Key
        }
    }

    // --- METODOS AUXILIARES (Used by Controller) ---

    // Original method used by the controller, retained for compatibility but can be replaced by getAllMunicipalities()
    public function getMunicipalitiesByRegion($id_region)
    {
        $sql = "SELECT id_municipio, nombre_municipio, fua FROM municipios WHERE id_region = :id_region";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_region' => $id_region]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // Original method used by the controller, retained for compatibility but can be replaced by getAllLocalidades()
    public function getLocalidadesByMunicipio($id_municipio)
    {
        $sql = "SELECT id_localidad, nombre_localidad, codigo_postal, fua FROM localidades WHERE id_municipio = :id_municipio";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_municipio' => $id_municipio]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
}
