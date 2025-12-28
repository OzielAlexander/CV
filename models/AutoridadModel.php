<?php
// models/AutoridadModel.php
require_once __DIR__ . '/../services/DBService.php';

class AutoridadModel
{
    private $db;
    const AUTORIDADES_PER_PAGE = 10;

    public function __construct()
    {
        $this->db = DBService::getInstance()->getConnection();
    }

    // ===================================
    // ⭐️ MÉTODOS DE SOPORTE PARA AUDIT LOGGER ⭐️
    // ===================================

    /**
     * ⭐️ NECESARIO: Devuelve el ID de la última inserción.
     */
    public function getLastInsertId()
    {
        return $this->db->lastInsertId();
    }

    // ===================================
    // --- CRUD: TIPO DE AUTORIDAD ---
    // ===================================

    public function getAllTiposAutoridad()
    {
        $stmt = $this->db->query("SELECT * FROM cat_tipo_autoridad ORDER BY nombre_tipo_autoridad");
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * ⭐️ CORREGIDO: Ahora devuelve el ID de la nueva autoridad (o false en caso de fallo).
     */
    public function createTipoAutoridad($nombre)
    {
        $sql = "INSERT INTO cat_tipo_autoridad (nombre_tipo_autoridad) VALUES (:nombre)";
        try {
            $stmt = $this->db->prepare($sql);
            if ($stmt->execute([':nombre' => $nombre])) {
                return $this->db->lastInsertId(); // Retorna el ID de la fila insertada
            }
            return false;
        } catch (\PDOException $e) {
            error_log("Error createTipoAutoridad: " . $e->getMessage());
            return false;
        }
    }

    // ===================================
    // --- CONSULTAS PAGINADAS (AUTORIDADES) ---
    // ===================================

    public function getPaginatedAutoridades($page = 1, $searchTerm = '')
    {
        $offset = ($page - 1) * self::AUTORIDADES_PER_PAGE;
        $limit = self::AUTORIDADES_PER_PAGE;

        $sql = "SELECT 
                    fa.id_autoridad, fa.nombres, fa.apellido_paterno, fa.apellido_materno, fa.estatus, 
                    cta.nombre_tipo_autoridad, 
                    r.nombre_region, 
                    aid.id_agencia, aid.cargo AS cargo_interno,
                    aed.cargo_e_institucion
                FROM fiscalia_autoridades fa
                JOIN cat_tipo_autoridad cta ON fa.id_tipo_autoridad = cta.id_tipo_autoridad
                LEFT JOIN regiones r ON fa.id_region = r.id_region
                LEFT JOIN autoridades_internas_detalles aid ON fa.id_autoridad = aid.id_autoridad
                LEFT JOIN autoridades_externas_detalles aed ON fa.id_autoridad = aed.id_autoridad
                ";

        $searchValue = '';

        // Búsqueda por nombre o apellido
        if ($searchTerm) {
            // CORRECCIÓN MENOR: Unir las condiciones de búsqueda
            $sql .= " WHERE fa.nombres LIKE :search1 
                         OR fa.apellido_paterno LIKE :search2
                         OR fa.apellido_materno LIKE :search3";
            $searchValue = '%' . $searchTerm . '%';
        }

        // Orden de nuevo a viejo
        $sql .= " ORDER BY fa.id_autoridad DESC LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);

        // Bind de todos los parámetros
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);

        if ($searchTerm) {
            $stmt->bindValue(':search1', $searchValue, PDO::PARAM_STR);
            $stmt->bindValue(':search2', $searchValue, PDO::PARAM_STR);
            $stmt->bindValue(':search3', $searchValue, PDO::PARAM_STR);
        }

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * Obtiene el total de autoridades
     */
    public function getTotalAutoridades($searchTerm = '')
    {
        $sql = "SELECT COUNT(fa.id_autoridad) FROM fiscalia_autoridades fa";
        $searchValue = '';

        if ($searchTerm) {
            // CORRECCIÓN MENOR: Unir las condiciones de búsqueda
            $sql .= " WHERE fa.nombres LIKE :search1 
                         OR fa.apellido_paterno LIKE :search2
                         OR fa.apellido_materno LIKE :search3";
            $searchValue = '%' . $searchTerm . '%';
        }

        $stmt = $this->db->prepare($sql);

        // Bind de todos los parámetros
        if ($searchTerm) {
            $stmt->bindValue(':search1', $searchValue, PDO::PARAM_STR);
            $stmt->bindValue(':search2', $searchValue, PDO::PARAM_STR);
            $stmt->bindValue(':search3', $searchValue, PDO::PARAM_STR);
        }

        $stmt->execute();

        return $stmt->fetchColumn();
    }

    /**
     * Alterna el estatus de una autoridad (Activo/Inactivo).
     */
    public function toggleAutoridadStatus($id_autoridad, $current_status)
    {
        $new_status = ($current_status == 1) ? 0 : 1;
        $sql = "UPDATE fiscalia_autoridades SET estatus = :new_status WHERE id_autoridad = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':new_status' => $new_status,
            ':id' => $id_autoridad
        ]);
    }

    /**
     * Obtiene todos los datos de una autoridad por ID (necesario para el modal de edición y para el AuditLogger)
     */
    public function getAutoridadById($id_autoridad)
    {
        $sql = "SELECT 
                    -- Campos de la tabla maestra (fiscalia_autoridades)
                    fa.id_autoridad, 
                    fa.nombres, 
                    fa.apellido_paterno, 
                    fa.apellido_materno,
                    fa.id_tipo_autoridad, 
                    fa.id_region, 
                    fa.estatus,
                    
                    -- Campos de cat_tipo_autoridad
                    cta.nombre_tipo_autoridad, 
                    
                    -- Campo de regiones
                    r.nombre_region, 
                    
                    -- Campos de detalles internos (aid)
                    aid.id_agencia, 
                    aid.cargo AS cargo_interno,
                    
                    -- Campos de detalles externos (aed)
                    aed.cargo_e_institucion, 
                    aed.especialidad,
                    
                    -- COALESCE: Toma el primer valor no nulo (para unificar campos de detalle)
                    COALESCE(aid.correo, aed.correo) AS correo,
                    COALESCE(aid.telefono, aed.telefono) AS telefono
                    
                FROM fiscalia_autoridades fa
                JOIN cat_tipo_autoridad cta ON fa.id_tipo_autoridad = cta.id_tipo_autoridad
                LEFT JOIN regiones r ON fa.id_region = r.id_region
                LEFT JOIN autoridades_internas_detalles aid ON fa.id_autoridad = aid.id_autoridad
                LEFT JOIN autoridades_externas_detalles aed ON fa.id_autoridad = aed.id_autoridad
                WHERE fa.id_autoridad = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id_autoridad]);

        $result = $stmt->fetch(PDO::FETCH_OBJ);

        return $result ?: false;
    }


    /**
     * Obtiene autoridades INTERNAS (id_tipo_autoridad = 1) adscritas a una agencia.
     */
    public function getInternalAutoridadesByAgencia($id_agencia)
    {
        $sql = "SELECT 
                    fa.id_autoridad, 
                    fa.nombres, 
                    fa.apellido_paterno, 
                    fa.apellido_materno,
                    aid.cargo
                FROM fiscalia_autoridades fa
                JOIN autoridades_internas_detalles aid ON fa.id_autoridad = aid.id_autoridad
                WHERE fa.id_tipo_autoridad = 1 
                AND fa.estatus = 1
                AND aid.id_agencia = :id_agencia
                ORDER BY fa.apellido_paterno";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_agencia' => $id_agencia]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getExternalAutoridadesByRegion($id_region)
    {
        // Esta consulta es similar a getInternalAutoridadesByAgencia, pero busca el tipo 2
        $sql = "SELECT 
                    fa.id_autoridad, 
                    CONCAT(fa.nombres, ' ', fa.apellido_paterno) as nombre_completo,
                    aed.cargo_e_institucion
                FROM fiscalia_autoridades fa
                JOIN autoridades_externas_detalles aed ON fa.id_autoridad = aed.id_autoridad
                WHERE fa.id_tipo_autoridad = 2 
                AND fa.estatus = 1
                AND fa.id_region = :id_region
                ORDER BY fa.apellido_paterno";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id_region' => $id_region]);
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (\PDOException $e) {
            error_log("Error getExternalAutoridadesByRegion: " . $e->getMessage());
            return [];
        }
    }

    // ===============================================
    // MÉTODOS DE SOPORTE YA EXISTENTES
    // (Se asume que los demás métodos están implementados en el modelo real)
    // ===============================================

    /**
     * Obtiene autoridades INTERNAS (tipo_autoridad = 1) adscritas a una agencia.
     */

    // ===================================
    // --- CREACIÓN DE AUTORIDAD (UNIFICADA) ---
    // ===================================

    /**
     * ⭐️ CORREGIDO: Asegura la devolución del ID de la nueva autoridad (o false en caso de fallo).
     */
    public function createAutoridad($data)
    {
        try {
            $this->db->beginTransaction();

            // 1. Inserción en la tabla maestra
            $sqlMaster = "INSERT INTO fiscalia_autoridades 
                         (id_tipo_autoridad, id_region, nombres, apellido_paterno, apellido_materno, estatus)
                         VALUES (:tipo, :region, :nombres, :paterno, :materno, :estatus)";
            $stmtMaster = $this->db->prepare($sqlMaster);

            $region = $data['id_region'] ?? NULL; // Permite NULL si no está definido (e.g. Interna)

            $stmtMaster->execute([
                ':tipo' => $data['id_tipo_autoridad'],
                // Usamos la lógica del controlador para determinar la región (NULL si es Interna, o el ID si es Externa)
                ':region' => ($data['id_tipo_autoridad'] == 1) ? null : $region,
                ':nombres' => $data['nombres'],
                ':paterno' => $data['apellido_paterno'],
                ':materno' => $data['apellido_materno'],
                ':estatus' => $data['estatus']
            ]);

            $id_autoridad = $this->db->lastInsertId();
            if (!$id_autoridad) {
                throw new Exception("Fallo al obtener ID después de insertar en fiscalia_autoridades.");
            }

            // 2. Inserción en tabla de detalle
            if ($data['id_tipo_autoridad'] == 1) { // Interna
                $sqlDetail = "INSERT INTO autoridades_internas_detalles 
                             (id_autoridad, id_agencia, cargo, telefono, correo)
                             VALUES (:id, :agencia, :cargo, :tel, :mail)";
                $stmtDetail = $this->db->prepare($sqlDetail);
                $stmtDetail->execute([
                    ':id' => $id_autoridad,
                    ':agencia' => $data['id_agencia'],
                    ':cargo' => $data['cargo_interno'],
                    ':tel' => $data['telefono'] ?? null,
                    ':mail' => $data['correo'] ?? null
                ]);
            } else { // Externa
                $sqlDetail = "INSERT INTO autoridades_externas_detalles 
                             (id_autoridad, cargo_e_institucion, especialidad, telefono, correo)
                             VALUES (:id, :institucion, :especialidad, :tel, :mail)";
                $stmtDetail = $this->db->prepare($sqlDetail);
                $stmtDetail->execute([
                    ':id' => $id_autoridad,
                    ':institucion' => $data['cargo_e_institucion'],
                    ':especialidad' => $data['especialidad'] ?? '',
                    ':tel' => $data['telefono'] ?? null,
                    ':mail' => $data['correo'] ?? null
                ]);
            }

            $this->db->commit();
            return $id_autoridad; // Retorna el ID insertado para el AuditLogger
        } catch (Exception $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            // Re-lanzamos la excepción para que el Controller la capture y la loguee
            throw $e;
        }
    }

    // models/AutoridadModel.php

    public function updateAutoridad($id_autoridad, $data)
    {
        try {
            $this->db->beginTransaction();

            // 1. ACTUALIZAR TABLA MAESTRA: fiscalia_autoridades
            $sqlMaster = "UPDATE fiscalia_autoridades SET 
            nombres = :nombres,
            apellido_paterno = :apellido_paterno,
            apellido_materno = :apellido_materno,
            id_tipo_autoridad = :id_tipo_autoridad,
            id_region = :id_region,
            estatus = :estatus
        WHERE id_autoridad = :id";

            $stmtMaster = $this->db->prepare($sqlMaster);
            $stmtMaster->execute([
                ':nombres' => $data['nombres'],
                ':apellido_paterno' => $data['apellido_paterno'],
                ':apellido_materno' => $data['apellido_materno'],
                ':id_tipo_autoridad' => $data['id_tipo_autoridad'],
                // CORRECCIÓN: id_region debe ser NULL si es Interna (tipo=1)
                ':id_region' => ($data['id_tipo_autoridad'] == 1) ? null : ($data['id_region'] ?? null),
                ':estatus' => $data['estatus'],
                ':id' => $id_autoridad
            ]);

            // 2. ACTUALIZAR DETALLES SEGÚN TIPO
            if ($data['id_tipo_autoridad'] == 1) {
                // INTERNA
                $sqlInterna = "UPDATE autoridades_internas_detalles SET 
                id_agencia = :id_agencia,
                cargo = :cargo,
                telefono = :telefono,
                correo = :correo
            WHERE id_autoridad = :id";

                $stmtInterna = $this->db->prepare($sqlInterna);
                $stmtInterna->execute([
                    ':id_agencia' => $data['id_agencia'],
                    ':cargo' => $data['cargo_interno'],
                    ':telefono' => $data['telefono'] ?? null,
                    ':correo' => $data['correo'] ?? null,
                    ':id' => $id_autoridad
                ]);
            } else {
                // EXTERNA
                $sqlExterna = "UPDATE autoridades_externas_detalles SET 
                cargo_e_institucion = :cargo_e_institucion,
                especialidad = :especialidad,
                telefono = :telefono,
                correo = :correo
            WHERE id_autoridad = :id";

                $stmtExterna = $this->db->prepare($sqlExterna);
                $stmtExterna->execute([
                    ':cargo_e_institucion' => $data['cargo_e_institucion'],
                    ':especialidad' => $data['especialidad'] ?? '',
                    ':telefono' => $data['telefono'] ?? null,
                    ':correo' => $data['correo'] ?? null,
                    ':id' => $id_autoridad
                ]);
            }

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            error_log("Error updateAutoridad: " . $e->getMessage());
            return false;
        }
    }
}
