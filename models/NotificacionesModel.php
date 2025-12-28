<?php
// models/NotificacionesModel.php
require_once 'models/IndiciosModel.php'; // Requerimos IndiciosModel para usar su lógica

class NotificacionesModel {
    private $db;

    public function __construct($db_connection) {
        $this->db = $db_connection;
    }

    // ===================================
    // ⭐️ MÉTODOS DE SOPORTE PARA AUDIT LOGGER ⭐️
    // ===================================

    /**
     * Obtiene nomenclatura y el nombre del perito que entrega (último custodio) para el log.
     */
    public function getDetalleIndicioParaLog($id_indicio) {
        $sql = "
            WITH UltimaTrazabilidad AS (
                SELECT
                    id_indicio,
                    id_servidor_recibe,
                    ROW_NUMBER() OVER(
                        PARTITION BY id_indicio 
                        ORDER BY fecha_hora_entrega DESC, id_trazabilidad DESC
                    ) as rn
                FROM trazabilidadcustodia 
                WHERE id_indicio = :id_indicio
            )
            SELECT 
                i.nomenclatura,
                COALESCE(
                    CONCAT(p.nombres, ' ', p.apellido_paterno),
                    CONCAT(sp.nombre_completo, ' (', sp.institucion_cargo, ')')
                ) AS nombre_perito_entrega
            FROM indicios i
            JOIN UltimaTrazabilidad ut ON i.id_indicio = ut.id_indicio
            LEFT JOIN personal p ON ut.id_servidor_recibe = p.id_personal
            LEFT JOIN servidorespublicos sp ON ut.id_servidor_recibe = sp.id_servidor
            WHERE i.id_indicio = :id_indicio AND ut.rn = 1;
        ";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id_indicio' => $id_indicio]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error en getDetalleIndicioParaLog: " . $e->getMessage());
            return [];
        }
    }


    /**
     * Obtiene todos los indicios que tienen un estatus específico
     * y el perito que lo tiene actualmente.
     */
    public function getPendientesDeDevolucion($id_estatus_pendiente) {
        
        $sql = "
            WITH UltimaTrazabilidad AS (
                SELECT
                    id_indicio,
                    id_servidor_recibe,
                    ROW_NUMBER() OVER(
                        PARTITION BY id_indicio 
                        ORDER BY fecha_hora_entrega DESC, id_trazabilidad DESC
                    ) as rn
                FROM trazabilidadcustodia 
            )
            SELECT 
                i.id_indicio, i.nomenclatura, i.descripcion,
                COALESCE(
                    CONCAT(p.nombres, ' ', p.apellido_paterno, ' (', r.nombre_rol, ')'),
                    CONCAT(sp.nombre_completo, ' (', sp.institucion_cargo, ')')
                ) AS nombre_perito_entrega,
                ut.id_servidor_recibe AS id_perito_entrega
            FROM indicios i
            JOIN UltimaTrazabilidad ut ON i.id_indicio = ut.id_indicio
            LEFT JOIN personal p ON ut.id_servidor_recibe = p.id_personal
            LEFT JOIN roles r ON p.rol_id = r.id_rol
            LEFT JOIN servidorespublicos sp ON ut.id_servidor_recibe = sp.id_servidor
            WHERE i.id_estatus_indicio = ? AND ut.rn = 1
            ORDER BY i.id_indicio DESC;
        ";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id_estatus_pendiente]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error en getPendientesDeDevolucion: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Confirma la recepción de un indicio por parte de Bodega.
     * Esto se ejecuta dentro de una transacción.
     */
    public function confirmarRecepcion($id_indicio, $id_bodeguero_recibe, $id_estatus_final) {
        
        // 1. Instanciamos IndiciosModel para usar su función de trazabilidad (asumimos que addTransferenciaCustodia está en IndiciosModel)
        $indiciosModel = new IndiciosModel($this->db);

        // 2. Obtenemos el ID del Perito que está entregando
        $sql_perito = "
            WITH UltimaTrazabilidad AS (
                SELECT id_servidor_recibe,
                       ROW_NUMBER() OVER(PARTITION BY id_indicio ORDER BY fecha_hora_entrega DESC, id_trazabilidad DESC) as rn
                FROM trazabilidadcustodia 
                WHERE id_indicio = ?
            )
            SELECT id_servidor_recibe FROM UltimaTrazabilidad WHERE rn = 1 LIMIT 1;
        ";
        $stmt_perito = $this->db->prepare($sql_perito);
        $stmt_perito->execute([$id_indicio]);
        $id_perito_entrega = $stmt_perito->fetchColumn();

        if (!$id_perito_entrega) {
            error_log("Error en confirmarRecepcion: No se pudo encontrar el perito que entrega el indicio $id_indicio.");
            return false;
        }

        // 3. Iniciar Transacción
        try {
            $this->db->beginTransaction();

            // 4. Registrar la transferencia de custodia
            $datos_transferencia = [
                'id_indicio' => $id_indicio,
                'fecha_hora_entrega' => date('Y-m-d H:i:s'), // Fecha y hora actual
                'id_servidor_entrega' => $id_perito_entrega,
                'id_servidor_recibe' => $id_bodeguero_recibe,
                'actividad_proposito' => 'Devolución y Recepción en Bodega',
                'lugar_permanencia' => 'Bodega de Indicios',
                'observaciones' => 'Confirmación de devolución por sistema.'
            ];
            // Aseguramos que la función exista en IndiciosModel
            $indiciosModel->addTransferenciaCustodia($datos_transferencia);

            // 5. Actualizar el estatus del indicio a "Registrado en Bodega"
            $sql_update = "UPDATE indicios SET id_estatus_indicio = ? WHERE id_indicio = ?";
            $stmt_update = $this->db->prepare($sql_update);
            $stmt_update->execute([$id_estatus_final, $id_indicio]);

            // 6. Confirmar Transacción
            $this->db->commit();
            return true;

        } catch (Exception $e) {
            // 7. Revertir en caso de error
            $this->db->rollBack();
            error_log("Error en la transacción confirmarRecepcion: " . $e->getMessage());
            return false;
        }
    }
}