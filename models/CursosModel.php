<?php
// models/CursosModel.php
require_once __DIR__ . '/../services/DBService.php';

class CursosModel
{
    public $db;

    public function __construct()
    {
        $this->db = DBService::getInstance()->getConnection();
    }
    
    // ===================================
    // ⭐️ MÉTODOS DE SOPORTE PARA AUDIT LOGGER ⭐️
    // ===================================

    /**
     * Obtiene el nombre completo del personal.
     */
    public function getPersonalSimpleById($id_personal)
    {
        $sql = "SELECT CONCAT(nombres, ' ', apellido_paterno, ' ', COALESCE(apellido_materno,'')) AS nombre_completo
                FROM personal WHERE id_personal = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_personal]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene detalles de una participación para el log de eliminación.
     */
    public function getParticipacionDetalle($id_participacion)
    {
        $sql = "SELECT 
                    pp.id_participacion,
                    pp.id_curso,
                    pp.id_personal,
                    c.descripcion_curso,
                    CONCAT(p.nombres, ' ', p.apellido_paterno) AS nombre_completo
                FROM participacion_personal pp
                JOIN cursos c ON pp.id_curso = c.id_curso
                JOIN personal p ON pp.id_personal = p.id_personal
                WHERE pp.id_participacion = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_participacion]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // === LISTA DE CURSOS (Admin/General) ===
    public function getCursos($limit = 10, $offset = 0, $search = '')
    {
        $sql = "SELECT 
                    c.id_curso, c.area_solicita, c.ponente, c.descripcion_curso,
                    c.fecha_inicio, c.fecha_fin, c.lugar_link, c.correo_contacto,
                    COALESCE(cm.nombre_materia, 'General') as nombre_materia,
                    (SELECT COUNT(*) FROM participacion_personal WHERE id_curso = c.id_curso) as total_asistentes
                FROM cursos c
                LEFT JOIN cat_materias cm ON c.id_materia = cm.id_materia
                WHERE 1=1";

        $params = [];
        if (!empty($search)) {
            $sql .= " AND (c.area_solicita LIKE ? OR c.ponente LIKE ? OR c.descripcion_curso LIKE ?)";
            $like = "%$search%";
            $params = [$like, $like, $like];
        }

        $sql .= " ORDER BY c.fecha_inicio DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countCursos($search = '')
    {
        $sql = "SELECT COUNT(*) FROM cursos WHERE 1=1";
        $params = [];
        if (!empty($search)) {
            $sql .= " AND (area_solicita LIKE ? OR ponente LIKE ? OR descripcion_curso LIKE ?)";
            $like = "%$search%";
            $params = [$like, $like, $like];
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public function getCursoById($id_curso)
    {
        $sql = "SELECT c.*, COALESCE(cm.nombre_materia, 'General') as nombre_materia 
                 FROM cursos c 
                 LEFT JOIN cat_materias cm ON c.id_materia = cm.id_materia 
                 WHERE c.id_curso = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_curso]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Obtener personal ya asignado (CORREGIDO - sin cat_roles)
    public function getPersonalAsignado($id_curso)
    {
        $sql = "SELECT 
                    pp.id_participacion,
                    p.id_personal,
                    CONCAT(p.nombres, ' ', p.apellido_paterno, ' ', COALESCE(p.apellido_materno,'')) as nombre_completo,
                    p.num_empleado,
                    -- Asignar nombre del rol basado en rol_id
                    CASE 
                        WHEN p.rol_id = 2 THEN 'Perito'
                        WHEN p.rol_id = 3 THEN 'Oficialía'
                        WHEN p.rol_id = 4 THEN 'Bodega'
                        ELSE 'Otro'
                    END as rol_sistema
                FROM participacion_personal pp
                INNER JOIN personal p ON pp.id_personal = p.id_personal
                WHERE pp.id_curso = ?
                ORDER BY p.nombres";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_curso]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // === FILTRO INTELIGENTE DE PERSONAL (CORREGIDO - sin cat_roles) ===
    public function getPersonalDisponible($id_region, $rol_filtro = null)
    {
        $sql = "SELECT 
                    p.id_personal,
                    CONCAT(p.nombres, ' ', p.apellido_paterno, ' ', COALESCE(p.apellido_materno,'')) as nombre_completo,
                    -- Asignar nombre del rol basado en rol_id
                    CASE 
                        WHEN p.rol_id = 2 THEN 'Perito'
                        WHEN p.rol_id = 3 THEN 'Oficialía'
                        WHEN p.rol_id = 4 THEN 'Bodega'
                        ELSE 'Otro'
                    END as nombre_rol,
                    p.rol_id
                FROM personal p
                WHERE p.id_region = ? 
                  AND p.estatus = 1 
                  AND p.rol_id IN (2, 3, 4)"; // Solo estos roles permitidos

        $params = [$id_region];

        if ($rol_filtro && in_array($rol_filtro, [2, 3, 4])) {
            $sql .= " AND p.rol_id = ?";
            $params[] = $rol_filtro;
        }

        $sql .= " ORDER BY p.nombres ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Asignar personal (Simple: Curso + Persona)
    public function asignarPersonal($id_curso, $id_personal)
    {
        $sql = "INSERT IGNORE INTO participacion_personal (id_curso, id_personal) VALUES (?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id_curso, $id_personal]);
    }

    // Eliminar del curso
    public function eliminarParticipacion($id_participacion)
    {
        $sql = "DELETE FROM participacion_personal WHERE id_participacion = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id_participacion]);
    }

    public function crearCurso($data)
    {
        $sql = "INSERT INTO cursos 
                 (area_solicita, ponente, descripcion_curso, fecha_inicio, fecha_fin, 
                  id_materia, id_via_curso, lugar_link, correo_contacto)
                 VALUES 
                 (:area_solicita, :ponente, :descripcion_curso, :fecha_inicio, :fecha_fin,
                  :id_materia, :id_via_curso, :lugar_link, :correo_contacto)";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':area_solicita' => $data['area_solicita'],
            ':ponente' => $data['ponente'],
            ':descripcion_curso' => $data['descripcion_curso'],
            ':fecha_inicio' => $data['fecha_inicio'],
            ':fecha_fin' => $data['fecha_fin'] ?? null,
            ':id_materia' => $data['id_materia'] ?? null,
            ':id_via_curso' => $data['id_via_curso'] ?? 1,
            ':lugar_link' => $data['lugar_link'] ?? null,
            ':correo_contacto' => $data['correo_contacto'] ?? null
        ]);

        return $this->db->lastInsertId();
    }

    // =========================================================
    // MÉTODOS DE CONSULTA Y ESTADO DE CURSOS ASIGNADOS (Paso 1)
    // =========================================================

    /**
     * Obtiene los cursos asignados al usuario con formatos de fecha y hora separados.
     */
    public function getCursosByPersonalId($id_personal)
    {
        $sql = "SELECT 
            c.id_curso, 
            c.area_solicita, 
            c.ponente,
            c.fecha_inicio,
            c.fecha_fin,
            DATE_FORMAT(c.fecha_inicio, '%d/%m/%Y') AS fecha_inicio_fmt_date,
            DATE_FORMAT(c.fecha_inicio, '%H:%i') AS fecha_inicio_fmt_time,
            DATE_FORMAT(c.fecha_fin, '%d/%m/%Y') AS fecha_fin_fmt_date,
            c.lugar_link,
            c.descripcion_curso,
            c.correo_contacto,
            COALESCE(cm.nombre_materia, 'General') as nombre_materia,
            pp.id_participacion,
            pp.fua AS fecha_registro
        FROM participacion_personal pp
        INNER JOIN cursos c ON pp.id_curso = c.id_curso
        LEFT JOIN cat_materias cm ON c.id_materia = cm.id_materia
        WHERE pp.id_personal = ?
        ORDER BY c.fecha_inicio DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_personal]);
        $cursos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // LÓGICA DE ESTADO EN PHP
        $today = new DateTime();
        foreach ($cursos as &$curso) {
            $fecha_corte = $curso['fecha_fin'] ? new DateTime($curso['fecha_fin']) : new DateTime($curso['fecha_inicio']);

            if ($fecha_corte < $today) {
                $curso['estado_visual'] = 'Finalizado';
                $curso['estado_clase'] = 'status-badge-finalizado';
            } else {
                $curso['estado_visual'] = 'Próximo / Vigente';
                $curso['estado_clase'] = 'status-badge-vigente';
            }
        }
        return $cursos;
    }

    /**
     * Implementación para el controlador: Eliminar curso de la tabla principal
     */
    public function eliminarCursoDefinitivo($id_curso)
    {
        $sql = "DELETE FROM cursos WHERE id_curso = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id_curso]);
    }

    public function eliminarParticipacionesPorCurso($id_curso)
    {
        $sql = "DELETE FROM participacion_personal WHERE id_curso = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id_curso]);
    }
    
    // ===================================
    // MÉTODOS DE CAMBIO DE CONTRASEÑA
    // ===================================

    /**
     * Verificar contraseña actual del usuario
     */
    public function verificarPasswordActual($id_personal, $password_actual)
    {
        $sql = "SELECT contrasena_hash FROM personal WHERE id_personal = ? AND estatus = 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_personal]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            return false;
        }
        return password_verify($password_actual, $user['contrasena_hash']);
    }

    /**
     * Actualizar contraseña del usuario
     */
    public function actualizarPassword($id_personal, $nueva_password)
    {
        $nuevo_hash = password_hash($nueva_password, PASSWORD_DEFAULT);

        $sql = "UPDATE personal 
            SET contrasena_hash = ?, 
                requiere_cambio_password = 0 
            WHERE id_personal = ?";
            
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$nuevo_hash, $id_personal]);
    }

    public function marcarCambioPasswordCompletado($id_personal)
    {
        $sql = "UPDATE personal SET requiere_cambio_password = 0 WHERE id_personal = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id_personal]);
    }

    /**
     * Registrar cambio de contraseña en bitácora (opcional)
     */
    public function registrarCambioPasswordBitacora($id_personal, $ip_address = null, $user_agent = null)
    {
        try {
            // Verificar si la tabla existe o crearla (Lógica original, mejorada con AuditLogger en Controller)
            $tableExists = $this->db->query("SHOW TABLES LIKE 'bitacora_cambios_password'")->rowCount() > 0;

            if (!$tableExists) {
                $createTableSQL = "CREATE TABLE IF NOT EXISTS bitacora_cambios_password (
                    id_bitacora INT AUTO_INCREMENT PRIMARY KEY,
                    id_personal INT NOT NULL,
                    fecha_cambio TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    ip_address VARCHAR(45),
                    user_agent TEXT,
                    FOREIGN KEY (id_personal) REFERENCES personal(id_personal) ON DELETE CASCADE
                )";
                $this->db->exec($createTableSQL);
            }

            $sql = "INSERT INTO bitacora_cambios_password (id_personal, ip_address, user_agent) 
                      VALUES (?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                $id_personal,
                $ip_address ?? ($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1'),
                $user_agent ?? ($_SERVER['HTTP_USER_AGENT'] ?? 'Unknown')
            ]);
        } catch (Exception $e) {
            error_log("Error registrando en bitácora: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener datos del usuario por ID (para mostrar en perfil)
     */
    public function getUsuarioById($id_personal)
    {
        $sql = "SELECT id_personal, num_empleado, nombres, apellido_paterno, apellido_materno, 
                     correo, telefono, rol_id, id_region, estatus
                 FROM personal 
                 WHERE id_personal = ? AND estatus = 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_personal]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
