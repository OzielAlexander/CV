<?php
// models/MateriaModel.php
require_once __DIR__ . '/../services/DBService.php';

class MateriaModel
{
    private $db;
    const MATERIAS_PER_PAGE = 5; // Limite de 5 materias por página

    public function __construct()
    {
        $this->db = DBService::getInstance()->getConnection();
    }

    public function getAllActiveMaterias()
    {
        // Solo trae las materias que están ACTIVAS (estatus = 1) para asignación
        $stmt = $this->db->query("SELECT id_materia, nombre_materia FROM cat_materias WHERE estatus = 1 ORDER BY nombre_materia");
        return $stmt->fetchAll(PDO::FETCH_OBJ); // Aseguramos objeto para compatibilidad
    }

    public function getPaginatedMaterias($page = 1, $searchTerm = '')
    {
        $offset = ($page - 1) * self::MATERIAS_PER_PAGE;
        $limit = self::MATERIAS_PER_PAGE;
        
        // 1. Consulta base para materias
        $sql = "SELECT m.id_materia, m.nombre_materia, m.estatus 
                 FROM cat_materias m";
        
        $params = [];
        
        // 2. Aplicar filtro de búsqueda
        if ($searchTerm) {
            $sql .= " WHERE m.nombre_materia LIKE :searchTerm";
            $params[':searchTerm'] = '%' . $searchTerm . '%';
        }

        // 3. Aplicar paginación (limit/offset)
        $sql .= " ORDER BY m.nombre_materia ASC LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        
        // Asignar parámetro de búsqueda si existe
        if ($searchTerm) {
             // Usar bindValue si el valor viene de $params
             $stmt->bindValue(':searchTerm', $params[':searchTerm'], PDO::PARAM_STR); 
        }

        $stmt->execute();
        $materias = $stmt->fetchAll(PDO::FETCH_OBJ);
        
        // 4. Obtener los campos dinámicos para cada materia
        $allData = [];
        foreach ($materias as $m) {
            $m->campos = $this->getCamposByMateria($m->id_materia);
            $allData[] = $m;
        }

        return $allData;
    }


    /**
     * Obtiene el conteo total de materias (para la paginación)
     */
    public function getTotalMaterias($searchTerm = '')
    {
        $sql = "SELECT COUNT(id_materia) FROM cat_materias";
        $params = [];

        if ($searchTerm) {
            $sql .= " WHERE nombre_materia LIKE :searchTerm";
            $params[':searchTerm'] = '%' . $searchTerm . '%';
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }


    // ===================================
    // --- CRUD DE MATERIAS (CATÁLOGO PRINCIPAL) ---
    // ===================================


    public function getAllMaterias()
    {
        $stmt = $this->db->query("SELECT id_materia, nombre_materia, estatus, fua FROM cat_materias ORDER BY nombre_materia");
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * ⭐️ CORREGIDO: Devuelve OBJETO (para getMateriaById)
     */
    public function getMateriaById($id_materia)
    {
        $sql = "SELECT id_materia, nombre_materia, estatus, fua FROM cat_materias WHERE id_materia = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id_materia]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    /**
     * ⭐️ CORREGIDO: Devuelve el ID de la materia creada o false.
     */
    public function createMateria($nombre, $estatus = 1)
    {
        $sql = "INSERT INTO cat_materias (nombre_materia, estatus) VALUES (:nombre, :estatus)";
        try {
            $stmt = $this->db->prepare($sql);
            if ($stmt->execute([':nombre' => $nombre, ':estatus' => $estatus])) {
                return $this->db->lastInsertId(); // Retorna el ID
            }
            return false;
        } catch (\PDOException $e) {
            return false; // Error de duplicado u otro error de BD
        }
    }

    public function updateMateria($id_materia, $nombre, $estatus)
    {
        // Se mantiene la excepción para forzar el uso de toggle para cambios de estatus
        throw new Exception("La edición directa de nombres de Materia no está permitida.");
        // $sql = "UPDATE cat_materias SET nombre_materia = :nombre, estatus = :estatus WHERE id_materia = :id";
        // ... (resto del código)
    }

    public function toggleMateriaStatus($id_materia, $current_status)
    {
        $new_status = ($current_status == 1) ? 0 : 1;
        
        $sql = "UPDATE cat_materias SET estatus = :new_status WHERE id_materia = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':new_status' => $new_status,
            ':id' => $id_materia
        ]);
    }

    public function deleteMateria($id_materia)
    {
        throw new Exception("La eliminación de Materias Periciales no está permitida.");
        // $sql = "DELETE FROM cat_materias WHERE id_materia = :id";
        // ... (resto del código)
    }

    // ===================================
    // --- CRUD DE CAMPOS DINÁMICOS ---
    // ===================================

    public function getCamposByMateria($id_materia)
    {
        $sql = "SELECT id_campo, nombre_campo_tecnico, etiqueta_campo_interfaz, descripcion_campo, estatus, fua 
                 FROM cat_materia_campos 
                 WHERE id_materia = :id_materia 
                 ORDER BY etiqueta_campo_interfaz";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_materia' => $id_materia]);
        return $stmt->fetchAll(PDO::FETCH_OBJ); // Usar OBJ para consistencia con el controlador
    }

    /**
     * ⭐️ CORREGIDO: Devuelve OBJETO (para getCampoById)
     */
    public function getCampoById($id_campo)
    {
        $sql = "SELECT * FROM cat_materia_campos WHERE id_campo = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id_campo]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    /**
     * ⭐️ CORREGIDO: Devuelve el ID del campo creado o false.
     */
    public function createCampo($id_materia, $tecnico, $etiqueta, $descripcion, $estatus)
    {
        $sql = "INSERT INTO cat_materia_campos (id_materia, nombre_campo_tecnico, etiqueta_campo_interfaz, descripcion_campo, estatus) 
                 VALUES (:id_materia, :tecnico, :etiqueta, :descripcion, :estatus)";
        try {
            $stmt = $this->db->prepare($sql);
            if ($stmt->execute([
                ':id_materia' => $id_materia,
                ':tecnico' => $tecnico,
                ':etiqueta' => $etiqueta,
                ':descripcion' => $descripcion,
                ':estatus' => $estatus
            ])) {
                 return $this->db->lastInsertId(); // Retorna el ID
            }
            return false;
        } catch (\PDOException $e) {
             return false;
        }
    }

    public function updateCampo($id_campo, $tecnico, $etiqueta, $descripcion, $estatus)
    {
        $sql = "UPDATE cat_materia_campos SET nombre_campo_tecnico=:tecnico, etiqueta_campo_interfaz=:etiqueta, descripcion_campo=:descripcion, estatus=:estatus 
                 WHERE id_campo = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $id_campo,
            ':tecnico' => $tecnico,
            ':etiqueta' => $etiqueta,
            ':descripcion' => $descripcion,
            ':estatus' => $estatus
        ]);
    }


    public function toggleCampoStatus($id_campo, $current_status)
    {
        $new_status = ($current_status == 1) ? 0 : 1;
        $sql = "UPDATE cat_materia_campos SET estatus = :new_status WHERE id_campo = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':new_status' => $new_status,
            ':id' => $id_campo
        ]);
    }

    public function deleteCampo($id_campo)
    {
        // NOTA: Debe fallar si hay respuestas ('solicitud_materia_valores') vinculadas.
        $sql = "DELETE FROM cat_materia_campos WHERE id_campo = :id";
        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':id' => $id_campo]);
        } catch (\PDOException $e) {
            // Error de llave foránea (restricción)
            error_log("Error al eliminar campo ID {$id_campo}: " . $e->getMessage());
            return false;
        }
    }
}