<?php
class DictamenesModel {
    private $db;

    /**
     * Constructor que recibe la conexión PDO.
     * @param PDO $db_connection Objeto de conexión PDO válido.
     */
    public function __construct(PDO $db_connection) {
         if (!$db_connection instanceof PDO) {
             throw new InvalidArgumentException("Se esperaba una conexión PDO válida.");
        }
        $this->db = $db_connection;
    }

    // ⭐️ FUNCIÓN CLAVE PARA EVITAR DUPLICIDAD ⭐️
    /**
     * Verifica si ya existe un dictamen registrado para una solicitud y un perito.
     * @return bool True si existe, false si no.
     */
    public function checkIfDictamenExists(int $id_solicitud, int $id_perito): bool {
        $sql = "SELECT id_dictamen FROM dictamenes 
                WHERE id_solicitud = :solicitud AND id_perito_asignado = :perito LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':solicitud' => $id_solicitud, ':perito' => $id_perito]);
        return $stmt->fetchColumn() !== false;
    }

    // ==================================================================
    // ASIGNACIONES DEL PERITO
    // ==================================================================

    public function getAsignacionesPerito(int $id_perito): array
    {
        $sql = "SELECT 
                    ap.id_asignacion,
                    ap.id_sol_materia,
                    ap.fecha_asignacion,
                    rc.nomenclatura AS caso_nomenclatura,
                    cm.nombre_materia,
                    cep.nombre_estatus AS estatus_perito,
                    d.id_dictamen,
                    d.ruta_documento_pdf
                FROM asignacion_peritos ap
                JOIN solicitud_materia_requerida smr ON ap.id_sol_materia = smr.id_sol_materia
                JOIN solicitudes s ON smr.id_solicitud = s.id_solicitud
                JOIN registro_casos rc ON s.id_caso = rc.id_caso
                JOIN cat_materias cm ON smr.id_materia = cm.id_materia
                JOIN cat_estatus_perito cep ON ap.id_estatus_perito = cep.id_estatus_perito
                LEFT JOIN dictamenes d ON s.id_solicitud = d.id_solicitud 
                                         AND d.id_perito_asignado = ap.id_personal
                WHERE ap.id_personal = :id_perito
                ORDER BY 
                    CASE 
                        WHEN cep.nombre_estatus = 'PENDIENTE' THEN 1
                        WHEN cep.nombre_estatus = 'EN PROCESO' THEN 2
                        WHEN cep.nombre_estatus = 'FINALIZADO' THEN 3
                        ELSE 4
                    END,
                    ap.fecha_asignacion DESC";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id_perito' => $id_perito]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error getAsignacionesPerito [DictamenesModel.php]: " . $e->getMessage());
            return [];
        }
    }

    public function getDetalleAsignacion(int $id_asignacion): array|false
    {
        $sql = "SELECT 
                    ap.*,
                    smr.id_solicitud,
                    smr.id_materia
                FROM asignacion_peritos ap
                JOIN solicitud_materia_requerida smr ON ap.id_sol_materia = smr.id_sol_materia
                WHERE ap.id_asignacion = :id_asignacion";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id_asignacion' => $id_asignacion]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error getDetalleAsignacion [DictamenesModel.php]: " . $e->getMessage());
            return false;
        }
    }

    // ==================================================================
    // CREACIÓN DE DICTAMEN + CAMPOS DINÁMICOS
    // ==================================================================

    public function createDictamen(array $data, array $camposDinamicos = []): bool
    {
        // ⭐️ 1. CHEQUEO DE UNICIDAD ANTES DE LA TRANSACCIÓN ⭐️
        if ($this->checkIfDictamenExists($data['id_solicitud'], $data['id_perito_asignado'])) {
             error_log("Error: Dictamen ya existe para Solicitud {$data['id_solicitud']} y Perito {$data['id_perito_asignado']}. EVITANDO DUPLICADO.");
             return false; 
        }
        
        $id_estatus_finalizado = $this->getIdEstatusPerito('FINALIZADO');
        if (!$id_estatus_finalizado) {
            error_log("Error Crítico [DictamenesModel.php]: Estatus 'FINALIZADO' no encontrado en cat_estatus_perito.");
            return false;
        }

        $sql_dictamen = "INSERT INTO dictamenes (
                                    id_solicitud, id_perito_asignado, fecha_asignacion,
                                    fecha_elaboracion, metodologia_usada, conclusiones, ruta_documento_pdf
                                ) VALUES (
                                    :id_solicitud, :id_perito_asignado, :fecha_asignacion,
                                    :fecha_elaboracion, :metodologia_usada, :conclusiones, :ruta_documento_pdf
                                )";

        $sql_update = "UPDATE asignacion_peritos
                        SET id_estatus_perito = :id_estatus_finalizado,
                            fecha_entrega_perito = NOW()
                        WHERE id_asignacion = :id_asignacion";

        $sql_campos = "INSERT INTO dictamen_campos_dinamicos (id_dictamen, nombre_campo, valor)
                        VALUES (:id_dictamen, :nombre_campo, :valor)";

        try {
            $this->db->beginTransaction();

            // 1. Insertar dictamen principal
            $stmt = $this->db->prepare($sql_dictamen);
            $stmt->execute([
                ':id_solicitud' => $data['id_solicitud'],
                ':id_perito_asignado' => $data['id_perito_asignado'],
                ':fecha_asignacion' => $data['fecha_asignacion'],
                ':fecha_elaboracion' => $data['fecha_elaboracion'],
                ':metodologia_usada' => $data['metodologia_usada'],
                ':conclusiones' => $data['conclusiones'],
                ':ruta_documento_pdf' => $data['ruta_documento_pdf'] ?? null
            ]);

            $id_dictamen = $this->db->lastInsertId();

            // 2. Insertar campos dinámicos
            if (!empty($camposDinamicos)) {
                $stmtCampos = $this->db->prepare($sql_campos);
                foreach ($camposDinamicos as $nombre => $valor) {
                    $valorFinal = is_array($valor) ? json_encode($valor, JSON_UNESCAPED_UNICODE) : (string)$valor;

                    $stmtCampos->execute([
                        ':id_dictamen' => $id_dictamen,
                        ':nombre_campo' => $nombre,
                        ':valor' => $valorFinal
                    ]);
                }
            }

            // 3. Actualizar estado de la asignación
            $stmtUpdate = $this->db->prepare($sql_update);
            $stmtUpdate->execute([
                ':id_estatus_finalizado' => $id_estatus_finalizado,
                ':id_asignacion' => $data['id_asignacion']
            ]);

            $this->db->commit();
            return true;
        } catch (PDOException $e) {
            $this->db->rollBack();
            error_log("Error createDictamen [DictamenesModel.php]: " . $e->getMessage());
            error_log("Datos recibidos: " . print_r($data, true));
            return false;
        }
    }

    // ==================================================================
    // CAMPOS DINÁMICOS
    // ==================================================================

    public function getCamposDinamicosByMateria(int $idMateria): array
    {
        $sql = "SELECT 
                    nombre_campo_tecnico AS nombre_campo,
                    etiqueta_campo_interfaz AS etiqueta,
                    descripcion_campo
                FROM cat_materia_campos
                WHERE id_materia = :id_materia AND estatus = 1
                ORDER BY id_campo ASC";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id_materia' => $idMateria]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error getCamposDinamicosByMateria [DictamenesModel.php]: " . $e->getMessage());
            return [];
        }
    }

    public function getValoresCamposDinamicos(int $idDictamen): array
    {
        $sql = "SELECT nombre_campo, valor
                FROM dictamen_campos_dinamicos
                WHERE id_dictamen = :id_dictamen";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id_dictamen' => $idDictamen]);

            $resultados = $stmt->fetchAll(PDO::FETCH_KEY_PAIR); // Directamente clave => valor
            return $resultados ?: [];
        } catch (PDOException $e) {
            error_log("Error getValoresCamposDinamicos [DictamenesModel.php]: " . $e->getMessage());
            return [];
        }
    }

    // ==================================================================
    // DETALLES Y AUXILIARES
    // ==================================================================

    private function getIdEstatusPerito(string $nombreEstatus): int|false
    {
        $sql = "SELECT id_estatus_perito
                FROM cat_estatus_perito
                WHERE nombre_estatus = :nombre
                LIMIT 1";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':nombre' => $nombreEstatus]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row ? (int)$row['id_estatus_perito'] : false;
        } catch (PDOException $e) {
            error_log("Error getIdEstatusPerito('$nombreEstatus') [DictamenesModel.php]: " . $e->getMessage());
            return false;
        }
    }

    public function getDictamenDetails(int $id_dictamen): array|false
    {
        $sql = "SELECT 
                    d.id_dictamen,
                    d.fecha_elaboracion,
                    d.metodologia_usada,
                    d.conclusiones,
                    d.ruta_documento_pdf,
                    rc.nomenclatura AS caso_nomenclatura,
                    s.fecha_solicitud,
                    CONCAT(p.nombres, ' ', p.apellido_paterno, ' ', COALESCE(p.apellido_materno, '')) AS nombre_perito
                FROM dictamenes d
                JOIN solicitudes s ON d.id_solicitud = s.id_solicitud
                JOIN registro_casos rc ON s.id_caso = rc.id_caso
                JOIN personal p ON d.id_perito_asignado = p.id_personal
                WHERE d.id_dictamen = :id_dictamen";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id_dictamen' => $id_dictamen]);
            $detalle = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($detalle) {
                $detalle['campos_dinamicos'] = $this->getValoresCamposDinamicos($id_dictamen);
            }

            return $detalle;
        } catch (PDOException $e) {
            error_log("Error getDictamenDetails [DictamenesModel.php]: " . $e->getMessage());
            return false;
        }
    }
}