<?php
// services/AuditLogger.php
require_once 'DBService.php';

/**
 * Clase de utilidad estática para registrar acciones de auditoría.
 */
class AuditLogger {

    /**
     * Registra una acción en la bitácora del sistema.
     *
     * @param string $modulo El módulo donde se origina la acción (Ej: "Casos", "Indicios", "Personal").
     * @param string $accion La acción específica (Ej: "Creación", "Actualización", "Asignación de Perito").
     * @param string $descripcion Un detalle completo de lo que sucedió (Ej: "Se creó el caso NUC-123 con folio F-456").
     */
    public static function log($modulo, $accion, $descripcion) {
        
        // Iniciar sesión si no está activa para poder leer los datos del usuario.
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        // --- ⭐️ INICIO DE LA CORRECCIÓN ⭐️ ---
        // Obtenemos el ID y nombre del usuario de la sesión anidada 'user'.
        // Usamos 'nombre' como se definió en tu SessionManager.php
        
        $id_personal = $_SESSION['user']['id_personal'] ?? null;
        $nombre_usuario = $_SESSION['user']['nombre'] ?? 'Sistema (Sin Sesión)';
        
        // --- ⭐️ FIN DE LA CORRECCIÓN ⭐️ ---


        // Definimos la consulta SQL.
        $sql = "INSERT INTO bitacora_acciones 
                    (id_personal, nombre_usuario, modulo, accion, descripcion_detalle)
                VALUES 
                    (:id, :nombre, :modulo, :accion, :desc)";
        
        try {
            // Obtenemos la conexión y ejecutamos la inserción.
            $db = DBService::getInstance()->getConnection();
            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':id' => $id_personal,
                ':nombre' => $nombre_usuario,
                ':modulo' => $modulo,
                ':accion' => $accion,
                ':desc' => $descripcion
            ]);
        } catch (Exception $e) {
            // Es importante que si la bitácora falla, la aplicación principal NO se detenga.
            // Solo registramos el error en el log del servidor.
            error_log("Error al registrar en Bitácora: " . $e->getMessage());
        }
    }
}
?>