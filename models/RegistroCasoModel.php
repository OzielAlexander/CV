<?php
// models/RegistroCasoModel.php
require_once __DIR__ . '/../services/DBService.php';
require_once __DIR__ . '/../services/SessionManager.php';

class RegistroCasoModel
{
    private $db;

    public function __construct()
    {
        $this->db = DBService::getInstance()->getConnection();
    }

    // ===============================================
    // ⭐️ MÉTODOS DE SOPORTE PARA AUDIT LOGGER ⭐️
    // ===============================================

    /**
     * Obtiene el nombre de una materia por su ID.
     */
    public function getMateriaNombreById(int $id_materia)
    {
        $sql = "SELECT nombre_materia FROM cat_materias WHERE id_materia = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_materia]);
        return $stmt->fetchColumn() ?? 'Materia Desconocida';
    }


    // ===============================================
    // MÉTODOS DE REGISTRO DEL CASO PRINCIPAL
    // ===============================================

    /**
     * Registra un nuevo caso en la tabla registro_casos.
     */
    public function createCase($data, $id_usuario_atendio)
    {
        $sql = "INSERT INTO registro_casos (
        id_tipo_expediente, nomenclatura, folio, num_oficio, fecha_registro, 
        expediente_num, id_agencia, descripcion_anexo, id_anexo, 
        id_estatus_solicitud, detalle_hallazgo_relevante, id_motivo_relevante, 
        id_usuario_atendio, id_tipo_atencion, id_autoridad_fk
    ) VALUES (
        :id_tipo_expediente, :nomenclatura, :folio, :num_oficio, NOW(), 
        :expediente_num, :id_agencia, :descripcion_anexo, :id_anexo, 
        :id_estatus_solicitud, :detalle_hallazgo_relevante, :id_motivo_relevante, 
        :id_usuario_atendio, :id_tipo_atencion, :id_autoridad_fk
    )";

        $stmt = $this->db->prepare($sql);

        $params = [
            ':id_tipo_expediente' => $data['id_tipo_expediente'],
            ':nomenclatura'       => $data['nomenclatura'],
            ':folio'              => $data['folio'],
            ':num_oficio'         => $data['num_oficio'],
            ':expediente_num'     => $data['expediente_num'],
            ':id_agencia'         => $data['id_agencia'],
            ':descripcion_anexo'  => $data['descripcion_anexo'] ?? null,
            ':id_anexo'           => $data['id_anexo'] ?? 0,
            ':id_estatus_solicitud' => $data['id_estatus_solicitud'],
            ':detalle_hallazgo_relevante' => $data['detalle_hallazgo_relevante'] ?? null,
            ':id_motivo_relevante' => $data['id_motivo_relevante'] ?? null,
            ':id_usuario_atendio' => $id_usuario_atendio,
            ':id_tipo_atencion'   => $data['id_tipo_atencion'],
            ':id_autoridad_fk'    => $data['id_autoridad_fk'] ?? null
        ];

        try {
            $this->db->beginTransaction();
            $result = $stmt->execute($params);

            if ($result) {
                $id_caso = $this->db->lastInsertId();
                // ⭐️ ACTUALIZAR EL CONTADOR SÓLO SI LA INSERCIÓN FUE EXITOSA ⭐️
                // === SOLUCIÓN FINAL: usar id_region del usuario logueado, NO id_agencia ===
                $user = SessionManager::getUser();
                $id_region_real = $user['id_region'] ?? 1;
                $this->updateFolioConsecutivo($id_region_real, date('Y'));
                $this->db->commit();
                return $id_caso;
            } else {
                $this->db->rollBack();
                throw new Exception("Error al insertar el caso.");
            }
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
    
    // ===============================================
    // MÉTODOS DE FOLIOS Y CONSECUTIVOS
    // ===============================================

    /**
     * Obtiene el siguiente folio sin bloquear la tabla (vista previa).
     */
    public function getCurrentFolioConsecutivo($id_region, $year)
    {
        try {
            // SOLO CONSULTA
            $sql = "SELECT ultimo_numero FROM contador_consecutivos 
                     WHERE id_region = :id_region AND año = :year";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id_region' => $id_region, ':year' => $year]);
            $ultimo_numero = $stmt->fetchColumn();

            if ($ultimo_numero === false) {
                return 1;
            } else {
                return $ultimo_numero + 1;
            }
        } catch (Exception $e) {
            throw new Exception("Error al consultar el folio consecutivo: " . $e->getMessage());
        }
    }

    /**
     * Incrementa el folio consecutivo DESPUÉS de registrar un caso.
     */
    private function updateFolioConsecutivo($id_region, $year)
    {
        // Se ejecuta dentro de la transacción de createCase
        $sql_select = "SELECT ultimo_numero FROM contador_consecutivos 
                         WHERE id_region = :id_region AND año = :year FOR UPDATE";
        $stmt_select = $this->db->prepare($sql_select);
        $stmt_select->execute([':id_region' => $id_region, ':year' => $year]);
        $ultimo_numero = $stmt_select->fetchColumn();

        if ($ultimo_numero === false) {
            $nuevo_folio = 1;
            $sql_insert = "INSERT INTO contador_consecutivos (id_region, año, ultimo_numero) 
                             VALUES (:id_region, :year, :ultimo_numero)";
            $stmt_insert = $this->db->prepare($sql_insert);
            $stmt_insert->execute([':id_region' => $id_region, ':year' => $year, ':ultimo_numero' => $nuevo_folio]);
        } else {
            $nuevo_folio = $ultimo_numero + 1;
            $sql_update = "UPDATE contador_consecutivos SET ultimo_numero = :nuevo_folio 
                             WHERE id_region = :id_region AND año = :year";
            $stmt_update = $this->db->prepare($sql_update);
            $stmt_update->execute([
                ':nuevo_folio' => $nuevo_folio,
                ':id_region' => $id_region,
                ':year' => $year
            ]);
        }

        return $nuevo_folio;
    }

    public function getNextFolioConsecutivo($id_region, $year)
    {
        // Esta función ahora solo llama a la lógica de consulta (getCurrentFolioConsecutivo)
        // La actualización real se hace dentro de createCase
        return $this->getCurrentFolioConsecutivo($id_region, $year);
    }

    // ===============================================
    // MÉTODOS DE REGISTRO DE SOLICITUDES Y ASIGNACIONES
    // ===============================================

    public function createSolicitud($id_caso, $id_dictamen = null)
    {
        $sql = "INSERT INTO solicitudes (id_caso, fecha_solicitud, id_dictamen) 
                 VALUES (:id_caso, NOW(), :id_dictamen)";
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([
            ':id_caso' => $id_caso,
            ':id_dictamen' => $id_dictamen
        ]);

        if (!$result) {
            throw new Exception("Error al crear la solicitud de peritaje.");
        }
        return $this->db->lastInsertId();
    }

    public function assignMateriasToSolicitud($id_solicitud, $materias_requeridas)
    {
        if (empty($materias_requeridas)) {
            return true;
        }

        $sql_materia = "INSERT INTO solicitud_materia_requerida (id_solicitud, id_materia, descripcion_requerida) 
                         VALUES (:id_solicitud, :id_materia, :descripcion_requerida)";

        $sql_perito = "INSERT INTO asignacion_peritos (id_sol_materia, id_personal, fecha_asignacion, id_estatus_perito) 
                         VALUES (:id_sol_materia, :id_personal, NOW(), :id_estatus_perito)";

        $stmt_materia = $this->db->prepare($sql_materia);
        $stmt_perito = $this->db->prepare($sql_perito);

        $this->db->beginTransaction();
        try {
            foreach ($materias_requeridas as $materia) {
                $stmt_materia->execute([
                    ':id_solicitud' => $id_solicitud,
                    ':id_materia' => $materia['id_materia'],
                    ':descripcion_requerida' => $materia['descripcion_requerida'] ?? null
                ]);

                if (!empty($materia['id_perito_asignado'])) {
                    $id_sol_materia = $this->db->lastInsertId();
                    $stmt_perito->execute([
                        ':id_sol_materia' => $id_sol_materia,
                        ':id_personal' => $materia['id_perito_asignado'],
                        ':id_estatus_perito' => 1 // Asignado
                    ]);
                }
            }
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw new Exception("Error al asignar materias y peritos a la solicitud: " . $e->getMessage());
        }
    }

    public function assignPeritoToMateria($id_sol_materia, $id_personal, $id_estatus_perito = 1)
    {
        $sql = "INSERT INTO asignacion_peritos (id_sol_materia, id_personal, fecha_asignacion, id_estatus_perito) 
                 VALUES (:id_sol_materia, :id_personal, NOW(), :id_estatus_perito)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_sol_materia' => $id_sol_materia,
            ':id_personal' => $id_personal,
            ':id_estatus_perito' => $id_estatus_perito
        ]);
    }

    public function findCaseByExpediente($id_agencia, $expediente_num)
    {
        $sql = "SELECT * FROM registro_casos WHERE id_agencia = ? AND expediente_num = ? ORDER BY fecha_registro DESC LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_agencia, $expediente_num]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getCaseById($id_caso)
    {
        $sql = "SELECT * FROM registro_casos WHERE id_caso = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_caso]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getSolicitudesByUsuario($id_usuario)
    {
        // Deshabilitamos temporalmente el modo estricto de GROUP BY para esta consulta
        $this->db->query("SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''))");

        $sql = "SELECT 
            s.id_solicitud,
            s.fecha_solicitud,
            rc.nomenclatura,
            rc.expediente_num,
            rc.folio,
            tes.tipo_solicitud as estatus,
            GROUP_CONCAT(DISTINCT cm.nombre_materia SEPARATOR ', ') as materias,
            GROUP_CONCAT(DISTINCT CONCAT(p.nombres, ' ', p.apellido_paterno) SEPARATOR ', ') as peritos,
            COUNT(DISTINCT smr.id_sol_materia) as total_materias
        FROM solicitudes s
        INNER JOIN registro_casos rc ON s.id_caso = rc.id_caso
        INNER JOIN cat_estatus_solicitud tes ON rc.id_estatus_solicitud = tes.id_estatus_solicitud
        LEFT JOIN solicitud_materia_requerida smr ON s.id_solicitud = smr.id_solicitud
        LEFT JOIN cat_materias cm ON smr.id_materia = cm.id_materia
        LEFT JOIN asignacion_peritos ap ON smr.id_sol_materia = ap.id_sol_materia
        LEFT JOIN personal p ON ap.id_personal = p.id_personal
        GROUP BY s.id_solicitud, s.fecha_solicitud, rc.nomenclatura, rc.expediente_num, rc.folio, tes.tipo_solicitud
        ORDER BY s.fecha_solicitud DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getDetallesSolicitudById(int $id_solicitud)
    {
        $sql = "SELECT
        rc.nomenclatura, 
        rc.expediente_num, 
        rc.folio, 
        rc.fecha_registro,
        rc.detalle_hallazgo_relevante,
        rc.id_motivo_relevante,
        COALESCE(cmr.motivo_relevante, 'Ninguno') as motivo_relevante,
        tes.tipo_solicitud as estatus_solicitud, 
        s.fecha_solicitud, 
        s.id_solicitud
    FROM solicitudes s
    INNER JOIN registro_casos rc ON s.id_caso = rc.id_caso
    INNER JOIN cat_estatus_solicitud tes ON rc.id_estatus_solicitud = tes.id_estatus_solicitud
    LEFT JOIN cat_motivos_relevantes cmr ON rc.id_motivo_relevante = cmr.id_hallazgo
    WHERE s.id_solicitud = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_solicitud]);
        $solicitud = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$solicitud) {
            return false;
        }

        // === PRIMERO: OBTENER LAS MATERIAS COMPLETAS ===
        $sql_materias = "SELECT
        smr.id_sol_materia,
        smr.descripcion_requerida,
        cm.nombre_materia,
        p.nombres,
        p.apellido_paterno,
        ap.fecha_asignacion,
        ap.fecha_entrega_perito,
        COALESCE(cep.nombre_estatus, 'SIN ASIGNAR') as estatus_perito,
        COALESCE(cep.id_estatus_perito, 0) as id_estatus_perito,

        -- DICTAMEN DE OFICIALÍA
        d_ofi.ruta_documento_pdf AS dictamen_oficialia_ruta,
        d_ofi.tipo_dictamen AS tipo_dictamen_oficialia,
        d_ofi.fecha_registro_oficialia

    FROM solicitud_materia_requerida smr
    INNER JOIN cat_materias cm ON smr.id_materia = cm.id_materia
    LEFT JOIN asignacion_peritos ap ON smr.id_sol_materia = ap.id_sol_materia
    LEFT JOIN personal p ON ap.id_personal = p.id_personal
    LEFT JOIN cat_estatus_perito cep ON ap.id_estatus_perito = cep.id_estatus_perito
    LEFT JOIN dictamenes d_ofi ON d_ofi.id_solicitud = smr.id_solicitud 
        AND d_ofi.id_perito_asignado = ap.id_personal 
        AND d_ofi.registrado_por_oficialia = 1
    WHERE smr.id_solicitud = ?
    ORDER BY cm.nombre_materia";

        $stmt_materias = $this->db->prepare($sql_materias);
        $stmt_materias->execute([$id_solicitud]);
        $materias_data = $stmt_materias->fetchAll(PDO::FETCH_ASSOC);

        // === SEGUNDO: OBTENER LAS ENTREGAS FÍSICAS ===
        $sql_entregas = "SELECT 
        edf.id_sol_materia,
        edf.entregado_a,
        edf.fecha_entrega,
        edf.observaciones,
        CONCAT(pe.nombres, ' ', pe.apellido_paterno, ' ', COALESCE(pe.apellido_materno,'')) as entregado_por_nombre
    FROM entrega_dictamen_fisico edf
    JOIN personal pe ON edf.entregado_por = pe.id_personal
    WHERE edf.id_sol_materia IN (
        SELECT id_sol_materia FROM solicitud_materia_requerida WHERE id_solicitud = ?
    ) AND edf.estatus_entrega = 1";

        $stmt_entregas = $this->db->prepare($sql_entregas);
        $stmt_entregas->execute([$id_solicitud]);
        $entregas_raw = $stmt_entregas->fetchAll(PDO::FETCH_ASSOC);

        // Convertir a formato id_sol_materia => datos
        $entregas = [];
        foreach ($entregas_raw as $e) {
            $entregas[$e['id_sol_materia']] = $e;
        }

        // === TERCERO: ARMAR EL ARRAY FINAL CON TODO ===
        $solicitud['materias'] = array_map(function ($m) use ($entregas) {
            $entrega = $entregas[$m['id_sol_materia']] ?? null;

            return [
                'id_sol_materia' => (int)$m['id_sol_materia'],
                'nombre_materia' => $m['nombre_materia'],
                'descripcion_requerida' => $m['descripcion_requerida'] ?? 'Sin descripción',
                'perito' => $m['nombres'] ? [
                    'nombres' => $m['nombres'],
                    'apellido_paterno' => $m['apellido_paterno'],
                    'fecha_asignacion' => $m['fecha_asignacion'],
                    'fecha_entrega' => $m['fecha_entrega_perito']
                ] : null,
                'estatus_perito' => $m['estatus_perito'],
                'id_estatus_perito' => (int)$m['id_estatus_perito'],

                // DICTAMEN OFICIALÍA
                'dictamen_oficialia' => $m['dictamen_oficialia_ruta'] ? basename($m['dictamen_oficialia_ruta']) : null,
                'tipo_dictamen_oficialia' => $m['tipo_dictamen_oficialia'] ?? null,
                'fecha_dictamen_oficialia' => $m['fecha_registro_oficialia'],

                // ENTREGA FÍSICA
                'entregado_fisicamente' => $entrega ? true : false,
                'entregado_a' => $entrega['entregado_a'] ?? null,
                'fecha_entrega_fisica' => $entrega['fecha_entrega'] ?? null,
                'observaciones_entrega' => $entrega['observaciones'] ?? null,
                'entregado_por_nombre' => $entrega['entregado_por_nombre'] ?? null,
            ];
        }, $materias_data);

        return $solicitud;
    }

    // --- MÉTODOS DE BÚSQUEDA DE CATÁLOGOS ---

    public function getAllTiposExpediente()
    {
        $stmt = $this->db->query("SELECT id_tipo_expediente, nombre_expediente FROM cat_tipo_expediente ORDER BY nombre_expediente");
        return $stmt->fetchAll();
    }

    public function getAllEstatusSolicitud()
    {
        $stmt = $this->db->query("SELECT id_estatus_solicitud, tipo_solicitud FROM cat_estatus_solicitud ORDER BY tipo_solicitud");
        return $stmt->fetchAll();
    }

    public function getAllTiposAtencion()
    {
        $stmt = $this->db->query("SELECT id_atencion, tipo_atencion FROM cat_atencion_caso ORDER BY tipo_atencion");
        return $stmt->fetchAll();
    }

    public function getAllAnexos()
    {
        $stmt = $this->db->query("SELECT id_anexo, titulo_anexo FROM cat_anexos");
        return $stmt->fetchAll();
    }

    public function getAllMotivosRelevantes()
    {
        $stmt = $this->db->query("SELECT id_hallazgo, motivo_relevante FROM cat_motivos_relevantes ORDER BY motivo_relevante");
        return $stmt->fetchAll();
    }

    /**
     * Busca un caso por número de expediente O por nomenclatura.
     * Usado en Bodega para autocompletar.
     */
    public function findCaseByExpedienteGlobal($termino_busqueda)
    {
        // ⭐️ CORRECCIÓN: Ahora busca en 'expediente_num' O en 'nomenclatura'
        // Usamos LOWER() para hacer la búsqueda insensible a mayúsculas/minúsculas si la colación no lo es
        $sql = "SELECT * FROM registro_casos 
                 WHERE expediente_num = :busqueda 
                    OR nomenclatura = :busqueda 
                 ORDER BY fecha_registro DESC LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':busqueda' => $termino_busqueda]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
