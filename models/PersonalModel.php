<?php
// models/PersonalModel.php
require_once __DIR__ . '/../services/DBService.php';

class PersonalModel
{
    private $db;
    const PERSONAL_PER_PAGE = 10; // Configuración para paginación

    public function __construct()
    {
        $this->db = DBService::getInstance()->getConnection();
    }

    // ===================================
    // --- MÉTODOS DE BÚSQUEDA GENERAL (RETORNAN OBJETOS) ---
    // ===================================

    public function getAllPersonal()
    {
        $sql = "SELECT p.*, r.nombre_rol, reg.nombre_region 
                FROM personal p
                JOIN roles r ON p.rol_id = r.id_rol
                LEFT JOIN regiones reg ON p.id_region = reg.id_region
                ORDER BY p.apellido_paterno";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getPaginatedPersonal($page = 1, $searchTerm = '', $regionId = '', $sort = 'newest')
    {
        $offset = ($page - 1) * self::PERSONAL_PER_PAGE;
        $limit = self::PERSONAL_PER_PAGE;

        $sql = "SELECT p.*, r.nombre_rol, reg.nombre_region, reg.clave as clave_region 
            FROM personal p
            JOIN roles r ON p.rol_id = r.id_rol
            LEFT JOIN regiones reg ON p.id_region = reg.id_region";

        $where = [];
        $params = [];
        $paramTypes = [];

        // Búsqueda
        if ($searchTerm !== '') {
            $where[] = "(p.nombres LIKE ? OR p.apellido_paterno LIKE ? OR p.apellido_materno LIKE ? OR p.num_empleado LIKE ?)";
            $params[] = '%' . $searchTerm . '%';
            $params[] = '%' . $searchTerm . '%';
            $params[] = '%' . $searchTerm . '%';
            $params[] = '%' . $searchTerm . '%';
            $paramTypes = array_merge($paramTypes, [PDO::PARAM_STR, PDO::PARAM_STR, PDO::PARAM_STR, PDO::PARAM_STR]);
        }

        // Región
        if ($regionId !== '' && $regionId !== null) {
            $where[] = "p.id_region = ?";
            $params[] = (int)$regionId;
            $paramTypes[] = PDO::PARAM_INT;
        }

        if (!empty($where)) {
            $sql .= " WHERE " . implode(" AND ", $where);
        }

        // Orden
        if ($sort === 'alpha') {
            $sql .= " ORDER BY p.apellido_paterno ASC, p.nombres ASC";
        } else {
            $sql .= " ORDER BY p.id_personal DESC";
        }

        // LIMIT y OFFSET siempre se agregan
        $sql .= " LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        $paramTypes[] = PDO::PARAM_INT;
        $paramTypes[] = PDO::PARAM_INT;

        $stmt = $this->db->prepare($sql);

        // Bindear todos los parámetros
        foreach ($params as $i => $value) {
            $paramType = $paramTypes[$i] ?? (is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
            $stmt->bindValue($i + 1, $value, $paramType);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getTotalPersonal($searchTerm = '', $regionId = '')
    {
        $sql = "SELECT COUNT(*) FROM personal p";
        $where = [];
        $params = [];
        $paramTypes = [];

        if ($searchTerm !== '') {
            $where[] = "(p.nombres LIKE ? OR p.apellido_paterno LIKE ? OR p.apellido_materno LIKE ? OR p.num_empleado LIKE ?)";
            $params[] = '%' . $searchTerm . '%';
            $params[] = '%' . $searchTerm . '%';
            $params[] = '%' . $searchTerm . '%';
            $params[] = '%' . $searchTerm . '%';
            $paramTypes = array_merge($paramTypes, [PDO::PARAM_STR, PDO::PARAM_STR, PDO::PARAM_STR, PDO::PARAM_STR]);
        }

        if ($regionId !== '' && $regionId !== null) {
            $where[] = "p.id_region = ?";
            $params[] = (int)$regionId;
            $paramTypes[] = PDO::PARAM_INT;
        }

        if (!empty($where)) {
            $sql .= " WHERE " . implode(" AND ", $where);
        }

        $stmt = $this->db->prepare($sql);

        foreach ($params as $i => $value) {
            $paramType = $paramTypes[$i] ?? (is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
            $stmt->bindValue($i + 1, $value, $paramType);
        }

        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    public function getPersonalById($id_personal)
    {
        $sql = "SELECT * FROM personal WHERE id_personal = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id_personal]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function getAllRoles()
    {
        $stmt = $this->db->query("SELECT id_rol, nombre_rol, fua FROM roles ORDER BY nombre_rol");
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getAllActivePeritos()
    {
        $sql = "SELECT id_personal, nombres, apellido_paterno, apellido_materno 
                FROM personal 
                WHERE rol_id = 2 AND estatus = 1 
                ORDER BY apellido_paterno";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getAllActivePeritosByRegion($id_region)
    {
        $sql = "SELECT id_personal, nombres, apellido_paterno, apellido_materno 
                FROM personal 
                WHERE rol_id = 2 AND estatus = 1 AND id_region = :id_region
                ORDER BY apellido_paterno";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_region' => $id_region]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getPeritosByMateriaAndRegion(int $id_materia, int $id_region): array
    {
        $sql = "SELECT DISTINCT p.id_personal, p.nombres, p.apellido_paterno, p.apellido_materno
            FROM personal p
            INNER JOIN perito_materias pm ON p.id_personal = pm.id_personal
            WHERE pm.id_materia = :id_materia 
            AND p.id_region = :id_region
            AND p.estatus = 1
            AND p.rol_id = 2
            ORDER BY p.apellido_paterno, p.nombres";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id_materia' => $id_materia,
            ':id_region' => $id_region
        ]);

        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getActiveMaterias()
    {
        $stmt = $this->db->query("SELECT id_materia, nombre_materia FROM cat_materias WHERE estatus = 1 ORDER BY nombre_materia");
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function findByCorreo($correo)
    {
        $sql = "SELECT p.*, r.nombre_rol 
            FROM personal p 
            JOIN roles r ON p.rol_id = r.id_rol
            WHERE p.correo = :correo AND p.estatus = 1 
            LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':correo' => $correo]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // ===================================
    // --- CRUD DEL PERSONAL ---
    // ===================================

    public function createPersonal($data)
    {
        $password_plain = $data['num_empleado'];
        $password_hash = password_hash($password_plain, PASSWORD_DEFAULT);

        $sql = "INSERT INTO personal (num_empleado, nombres, apellido_paterno, apellido_materno, correo, telefono, 
                                      contrasena_hash, rol_id, id_region, estatus) 
                VALUES (:num_empleado, :nombres, :paterno, :materno, :correo, :telefono, 
                        :hash, :rol, :region, :estatus)";

        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([
            ':num_empleado' => $data['num_empleado'],
            ':nombres' => $data['nombres'],
            ':paterno' => $data['apellido_paterno'],
            ':materno' => $data['apellido_materno'],
            ':correo' => $data['correo'],
            ':telefono' => $data['telefono'],
            ':hash' => $password_hash,
            ':rol' => $data['rol_id'],
            ':region' => $data['id_region'],
            ':estatus' => $data['estatus']
        ]);

        if ($result) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    public function updatePersonal($data)
    {
        $sql = "UPDATE personal SET num_empleado=:num_empleado, nombres=:nombres, apellido_paterno=:paterno, 
                apellido_materno=:materno, correo=:correo, telefono=:telefono, 
                rol_id=:rol, id_region=:region, estatus=:estatus
                WHERE id_personal = :id";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $data['id_personal'],
            ':num_empleado' => $data['num_empleado'],
            ':nombres' => $data['nombres'],
            ':paterno' => $data['apellido_paterno'],
            ':materno' => $data['apellido_materno'],
            ':correo' => $data['correo'],
            ':telefono' => $data['telefono'],
            ':rol' => $data['rol_id'],
            ':region' => $data['id_region'],
            ':estatus' => $data['estatus']
        ]);
    }

    public function assignMateriasToNewPersonal($id_personal, $materias_ids)
    {
        if (empty($materias_ids)) {
            return true;
        }

        $sql = "INSERT INTO perito_materias (id_personal, id_materia) VALUES (:id_personal, :id_materia)";
        $stmt = $this->db->prepare($sql);

        $this->db->beginTransaction();

        try {
            foreach ($materias_ids as $id_materia) {
                $stmt->execute([
                    ':id_personal' => $id_personal,
                    ':id_materia' => $id_materia
                ]);
            }
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw new Exception("Error al asignar especialidades: " . $e->getMessage());
        }
    }

    public function resetPassword($id_personal, $num_empleado)
    {
        $new_password_plain = $num_empleado;
        $new_password_hash = password_hash($new_password_plain, PASSWORD_DEFAULT);

        $sql = "UPDATE personal SET contrasena_hash = :hash, requiere_cambio_password = 1 WHERE id_personal = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':hash' => $new_password_hash, ':id' => $id_personal]);
    }

    public function actualizarPassword($id_personal, $nuevo_hash)
    {
        $sql = "UPDATE personal 
            SET contrasena_hash = ?, 
                requiere_cambio_password = 0 
            WHERE id_personal = ?";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$nuevo_hash, $id_personal]);
    }

    public function deletePersonal($id_personal)
    {
        $sql = "DELETE FROM personal WHERE id_personal = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id_personal]);
    }

    public function togglePersonalStatus($id_personal, $current_status)
    {
        $new_status = ($current_status == 1) ? 0 : 1;
        $sql = "UPDATE personal SET estatus = :new_status WHERE id_personal = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':new_status' => $new_status,
            ':id' => $id_personal
        ]);
    }

    // ===================================
    // --- VALIDACIONES DE ASIGNACIÓN ---
    // ===================================

    // Verificar si un recepcionista está asignado a una oficialía activa
    public function estaAsignadoAOficialia($id_personal)
    {
        $sql = "SELECT 1 
            FROM recepcionistas_periciales rp
            JOIN servicios_periciales sp ON rp.id_servicio = sp.id_servicio
            WHERE rp.id_personal = :id_personal 
              AND rp.estatus = 1 
              AND sp.estatus = 1
            LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_personal' => $id_personal]);
        return $stmt->fetch() !== false;
    }

    // Verificar si un bodeguero está asignado a una bodega activa
    public function estaAsignadoABodega($id_personal)
    {
        $sql = "SELECT 1 
            FROM bodega_periciales bp
            JOIN servicios_periciales sp ON bp.id_servicio = sp.id_servicio
            WHERE bp.id_personal = :id_personal 
              AND bp.estatus = 1 
              AND sp.estatus = 1
            LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_personal' => $id_personal]);
        return $stmt->fetch() !== false;
    }

    // ===================================
    // --- CRUD DEL ROL (Catálogo) ---
    // ===================================

    public function createRol($nombre_rol)
    {
        $sql = "INSERT INTO roles (nombre_rol) VALUES (:nombre)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':nombre' => $nombre_rol]);
    }

    public function updateRol($id_rol, $nombre_rol)
    {
        $sql = "UPDATE roles SET nombre_rol = :nombre WHERE id_rol = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':nombre' => $nombre_rol, ':id' => $id_rol]);
    }

    public function deleteRol($id_rol)
    {
        $sql = "DELETE FROM roles WHERE id_rol = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id_rol]);
    }

    public function marcarRequiereCambioPassword($id_personal, $valor = 1)
    {
        $sql = "UPDATE personal SET requiere_cambio_password = ? WHERE id_personal = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$valor, $id_personal]);
    }

    public function marcarCambioPasswordCompletado($id_personal)
    {
        $sql = "UPDATE personal SET requiere_cambio_password = 0 WHERE id_personal = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id_personal]);
    }

    /**
     * Genera y asigna una contraseña temporal al usuario por recuperación de correo.
     * Hace TODO en una sola consulta: cambia hash + activa cambio obligatorio.
     * 
     * @param int $id_personal ID del usuario
     * @return array ['success' => bool, 'temp_password' => string]
     */
    public function generarContrasenaTemporalParaRecuperacion($id_personal)
    {
        // Generar contraseña temporal segura (10 caracteres: letras, números y símbolos)
        $caracteres = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ!@#$%&*';
        $tempPassword = substr(str_shuffle($caracteres), 0, 10);

        // Hashear
        $hash = password_hash($tempPassword, PASSWORD_DEFAULT);

        // UNA SOLA consulta: actualiza contraseña + activa cambio forzado
        $sql = "UPDATE personal 
             SET contrasena_hash = ?, 
                 requiere_cambio_password = 1 
             WHERE id_personal = ?";

        $stmt = $this->db->prepare($sql);
        $exito = $stmt->execute([$hash, $id_personal]);

        return $exito ? $tempPassword : false;
    }
}
