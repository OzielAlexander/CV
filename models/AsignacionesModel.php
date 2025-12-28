<?php

class AsignacionesModel
{
    private $db;

    /**
     * Constructor que recibe la conexión PDO.
     *
     * @param PDO $db_connection Objeto de conexión PDO válido.
     * @throws InvalidArgumentException Si no es una instancia de PDO.
     */
    public function __construct($db_connection)
    {
        if (!$db_connection instanceof PDO) {
            throw new InvalidArgumentException('Se esperaba una conexión PDO válida.');
        }
        $this->db = $db_connection;
    }

    // ==================================================================
    // MÉTODOS PARA AUDIT LOGGER
    // ==================================================================

    /**
     * Obtiene el nombre completo del perito por su ID.
     *
     * @param int $id_personal ID del personal (perito)
     * @return array|false Array con 'nombre_completo' o false en caso de error
     */
    public function getPersonalById(int $id_personal): array|false
    {
        $sql = "SELECT 
                    CONCAT(
                        nombres, ' ', 
                        apellido_paterno, 
                        IFNULL(CONCAT(' ', apellido_materno), '')
                    ) AS nombre_completo
                FROM personal 
                WHERE id_personal = :id_personal";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id_personal' => $id_personal]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error getPersonalById [AsignacionesModel.php]: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtiene NUC y nombre de la materia de una solicitud para auditoría.
     *
     * @param int $id_sol_materia ID de solicitud_materia_requerida
     * @return array|false Datos relevantes o false si no existe/error
     */
    public function getDetalleSolicitudMateriaLog(int $id_sol_materia): array|false
    {
        $sql = "SELECT 
                    cm.nombre_materia AS materia, 
                    rc.nomenclatura AS nuc
                FROM solicitud_materia_requerida smr
                JOIN cat_materias cm       ON smr.id_materia = cm.id_materia
                JOIN solicitudes s         ON smr.id_solicitud = s.id_solicitud
                JOIN registro_casos rc     ON s.id_caso = rc.id_caso
                WHERE smr.id_sol_materia = :id_sol_materia";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id_sol_materia' => $id_sol_materia]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error getDetalleSolicitudMateriaLog [AsignacionesModel.php]: " . $e->getMessage());
            return false;
        }
    }

    // ==================================================================
    // MÉTODOS PRINCIPALES (EXISTENTES)
    // ==================================================================

    /**
     * Lista todas las asignaciones de peritos.
     */
    public function getAllAsignaciones(): array
    {
        $sql = "SELECT 
                    ap.id_asignacion,
                    rc.nomenclatura AS caso_nomenclatura,
                    cm.nombre_materia,
                    CONCAT(p.nombres, ' ', p.apellido_paterno) AS nombre_perito,
                    ap.fecha_asignacion,
                    cep.nombre_estatus AS estatus_asignacion
                FROM asignacion_peritos ap
                JOIN solicitud_materia_requerida smr ON ap.id_sol_materia = smr.id_sol_materia
                JOIN solicitudes s                  ON smr.id_solicitud = s.id_solicitud
                JOIN registro_casos rc              ON s.id_caso = rc.id_caso
                JOIN cat_materias cm                ON smr.id_materia = cm.id_materia
                JOIN personal p                     ON ap.id_personal = p.id_personal
                JOIN cat_estatus_perito cep         ON ap.id_estatus_perito = cep.id_estatus_perito
                ORDER BY ap.fecha_asignacion DESC";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error getAllAsignaciones [AsignacionesModel.php]: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Solicitudes de materia pendientes de asignar.
     */
    public function getSolicitudesMateriasPendientes(): array
    {
        $sql = "SELECT 
                    smr.id_sol_materia,
                    rc.nomenclatura AS caso_nomenclatura,
                    cm.nombre_materia,
                    s.fecha_solicitud,
                    smr.descripcion_requerida
                FROM solicitud_materia_requerida smr
                JOIN solicitudes s      ON smr.id_solicitud = s.id_solicitud
                JOIN registro_casos rc  ON s.id_caso = rc.id_caso
                JOIN cat_materias cm    ON smr.id_materia = cm.id_materia
                LEFT JOIN asignacion_peritos ap ON smr.id_sol_materia = ap.id_sol_materia
                WHERE ap.id_asignacion IS NULL
                ORDER BY s.fecha_solicitud ASC";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error getSolicitudesMateriasPendientes [AsignacionesModel.php]: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Peritos disponibles para una materia específica.
     */
    public function getPeritosPorMateria(int $id_materia): array
    {
        $sql = "SELECT 
                    p.id_personal,
                    CONCAT(
                        p.num_empleado, ' - ', p.nombres, ' ', 
                        p.apellido_paterno, ' ', 
                        COALESCE(p.apellido_materno, '')
                    ) AS nombre_completo_con_num
                FROM personal p
                JOIN perito_materias pm ON p.id_personal = pm.id_personal
                WHERE p.rol_id = 2
                  AND p.estatus = 1
                  AND pm.id_materia = :id_materia
                ORDER BY p.apellido_paterno, p.apellido_materno, p.nombres";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id_materia' => $id_materia]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error getPeritosPorMateria (Materia ID: $id_materia) [AsignacionesModel.php]: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Detalle completo de una solicitud de materia.
     */
    public function getDetalleSolicitudMateria(int $id_sol_materia): array|false
    {
        $sql = "SELECT 
                    smr.id_sol_materia,
                    smr.id_materia,
                    cm.nombre_materia,
                    rc.nomenclatura,
                    smr.descripcion_requerida
                FROM solicitud_materia_requerida smr
                JOIN cat_materias cm   ON smr.id_materia = cm.id_materia
                JOIN solicitudes s     ON smr.id_solicitud = s.id_solicitud
                JOIN registro_casos rc ON s.id_caso = rc.id_caso
                WHERE smr.id_sol_materia = :id_sol_materia";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id_sol_materia' => $id_sol_materia]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error getDetalleSolicitudMateria [AsignacionesModel.php]: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Crea una nueva asignación de perito.
     *
     * @param array $data ['id_sol_materia' => int, 'id_personal' => int]
     * @return bool Éxito o fallo
     */
    public function createAsignacion(array $data): bool
    {
        $id_estatus_inicial = 1;

        $sql = "INSERT INTO asignacion_peritos 
                    (id_sol_materia, id_personal, fecha_asignacion, id_estatus_perito)
                VALUES 
                    (:id_sol_materia, :id_personal, NOW(), :id_estatus_inicial)";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':id_sol_materia'       => $data['id_sol_materia'],
                ':id_personal'          => $data['id_personal'],
                ':id_estatus_inicial'   => $id_estatus_inicial
            ]);
            return true;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                error_log("Intento de asignación duplicada [AsignacionesModel.php]: id_sol_materia = " . ($data['id_sol_materia'] ?? 'N/A'));
            } else {
                error_log("Error createAsignacion [AsignacionesModel.php]: " . $e->getMessage());
            }
            return false;
        }
    }
}