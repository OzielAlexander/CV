<?php
// models/PerfilModel.php
require_once __DIR__ . '/../services/DBService.php';

class PerfilModel
{
    private $db;

    public function __construct()
    {
        $this->db = DBService::getInstance()->getConnection();
    }

    /**
     * Obtiene los datos del perfil de un usuario, incluyendo el nombre de su rol.
     */
    public function getDatosPerfil($id_usuario)
    {
        $sql = "SELECT p.*, r.nombre_rol 
                FROM personal p
                LEFT JOIN roles r ON p.rol_id = r.id_rol
                WHERE p.id_personal = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_usuario]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Valida la contraseña actual del usuario.
     */
    public function validarPasswordActual($id_usuario, $password_actual)
    {
        $stmt = $this->db->prepare("SELECT contrasena_hash FROM personal WHERE id_personal = ?");
        $stmt->execute([$id_usuario]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($password_actual, $usuario['contrasena_hash'])) {
            return true;
        }
        return false;
    }

    /**
     * Actualiza la contraseña del usuario.
     */
    public function actualizarPassword($id_usuario, $nuevo_password_hasheado)
    {
        $stmt = $this->db->prepare("UPDATE personal 
            SET contrasena_hash = ?, 
                requiere_cambio_password = 0 
            WHERE id_personal = ?");
        return $stmt->execute([$nuevo_password_hasheado, $id_usuario]);
    }

    /**
     * Marca que el usuario ya cambió su contraseña (quita el bloqueo forzado)
     */
    public function marcarCambioPasswordCompletado($id_personal)
    {
        $sql = "UPDATE personal SET requiere_cambio_password = 0 WHERE id_personal = ?";
        $stmt = $this->db->prepare($sql);
        $resultado = $stmt->execute([$id_personal]);

        // Opcional: registrar en log si falla
        if (!$resultado) {
            error_log("PerfilModel: Falló marcarCambioPasswordCompletado para ID {$id_personal}");
        }

        return $resultado;
    }

    /**
     * (Opcional pero recomendado) Activa el bloqueo forzado (para recuperación)
     */
    public function forzarCambioPassword($id_personal)
    {
        $sql = "UPDATE personal SET requiere_cambio_password = 1 WHERE id_personal = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id_personal]);
    }
}
