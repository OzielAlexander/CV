<?php
class IndiciosModel {
    private $db;

    public function __construct($db_connection) {
        if (!$db_connection instanceof PDO) {
            throw new InvalidArgumentException("Se esperaba una conexión PDO válida.");
        }
        $this->db = $db_connection;
    }

    // ===================================
    // ⭐️ MÉTODOS DE BÚSQUEDA DE CASOS (NUEVOS PARA VALIDACIÓN) ⭐️
    // ===================================

    /**
     * Busca casos (Expedientes/Carpetas) por nomenclatura existente.
     * Esto alimenta el campo de búsqueda en el formulario de registro de indicios.
     */
    public function buscarCasoPorNomenclatura(string $nomenclatura): array
    {
        // Buscamos en registro_casos para validar que existe
        $sql = "SELECT 
                    rc.id_caso, 
                    rc.expediente_num, 
                    rc.num_oficio,
                    rc.fecha_registro
                FROM registro_casos rc
                WHERE rc.expediente_num LIKE :nomenclatura 
                OR rc.num_oficio LIKE :nomenclatura
                ORDER BY rc.fecha_registro DESC
                LIMIT 10"; 
        
        try {
            $stmt = $this->db->prepare($sql);
            // Usamos comodines al inicio y al final para buscar coincidencias parciales
            $stmt->execute([':nomenclatura' => '%' . $nomenclatura . '%']);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error buscarCasoPorNomenclatura: " . $e->getMessage());
            return [];
        }
    }

    public function getAllCasosForSelection(array $filtros): array
    {
        $sql = "SELECT 
                    rc.id_caso, 
                    rc.expediente_num, 
                    rc.num_oficio,
                    rc.fecha_registro
                FROM registro_casos rc
                WHERE 1=1"; 
        
        $params = [];
        
        if (!empty($filtros['fecha_inicio'])) {
            $sql .= " AND DATE(rc.fecha_registro) >= :fecha_inicio";
            $params[':fecha_inicio'] = $filtros['fecha_inicio'];
        }

        if (!empty($filtros['fecha_fin'])) {
            $sql .= " AND DATE(rc.fecha_registro) <= :fecha_fin";
            $params[':fecha_fin'] = $filtros['fecha_fin'];
        }
        
        // Agregar filtro de búsqueda general si existe (usando la función existente)
        if (!empty($filtros['expediente_num'])) {
            $sql .= " AND (rc.expediente_num LIKE :exp OR rc.num_oficio LIKE :exp)";
            $params[':exp'] = '%' . $filtros['expediente_num'] . '%';
        }

        $sql .= " ORDER BY rc.fecha_registro DESC"; 
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error getAllCasosForSelection: " . $e->getMessage());
            return [];
        }
    }

    // ===================================
    // ⭐️ MÉTODOS DE SOPORTE PARA AUDIT LOGGER Y NOMENCLATURA ⭐️
    // ===================================

    /**
     * Helper para obtener la clave de la región (ej: CTR, ACA)
     */
    public function getClaveRegion($id_region) {
        try {
            $stmt = $this->db->prepare("SELECT clave FROM regiones WHERE id_region = ?");
            $stmt->execute([$id_region]);
            return $stmt->fetchColumn() ?: 'GEN'; // Retorna 'GEN' si no encuentra clave
        } catch (Exception $e) {
            return 'ERR';
        }
    }

    /**
     * Obtiene la nomenclatura del último indicio creado en la región.
     */
    public function getUltimaNomenclaturaByRegion($id_region) { // ⭐️ CORREGIDO: Eliminado 'public' duplicado
        try {
            $sql = "SELECT nomenclatura FROM indicios 
                    WHERE id_region = ? 
                    ORDER BY id_indicio DESC 
                    LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id_region]);
            return $stmt->fetchColumn();
        } catch (Exception $e) {
            error_log("Error al obtener última nomenclatura: " . $e->getMessage());
            return "N/A - Fallo de Consulta";
        }
    }
    
    /**
     * Obtiene el nombre completo del servidor (para transferencias).
     */
    public function getServidorNombreCompleto($id_servidor) {
        try {
            // Prioriza la tabla 'personal'
            $sql = "SELECT COALESCE(CONCAT(p.nombres, ' ', p.apellido_paterno), s.nombre_completo) as nombre
                    FROM personal p 
                    LEFT JOIN servidorespublicos s ON p.id_personal = s.id_servidor
                    WHERE p.id_personal = ? LIMIT 1";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id_servidor]);
            return $stmt->fetchColumn() ?: 'Servidor Desconocido';
        } catch (Exception $e) {
            error_log("Error getServidorNombreCompleto: " . $e->getMessage());
            return "Error Consulta";
        }
    }

    /**
     * INSERTA un nuevo indicio con FOLIO AUTOMÁTICO POR REGIÓN, asociado a un id_caso.
     */
    public function createIndicio($data) {
        
        // ⭐️ CLAVE: Se valida que el ID del caso exista ⭐️
        $id_caso_final = empty($data['id_caso']) ? null : $data['id_caso'];
        $id_region = $data['id_region']; 
        
        // 🚨 VALIDACIÓN CRÍTICA
        if (!$id_caso_final) {
             // Lanzamos excepción antes de empezar la transacción
             throw new InvalidArgumentException("El indicio debe estar asociado a un Expediente/Carpeta de Investigación válido (ID de Caso).");
        }
        
        try {
            // 1. INICIAR TRANSACCIÓN
            $this->db->beginTransaction();

            // --- GENERACIÓN DE FOLIO POR REGIÓN ---
            $anio_actual = date('Y');
            
            // Bloqueamos la fila del contador para ESTA región y ESTE año
            $stmt_count = $this->db->prepare("SELECT ultimo_numero FROM contador_indicios WHERE año = :anio AND id_region = :id_region FOR UPDATE");
            $stmt_count->execute([':anio' => $anio_actual, ':id_region' => $id_region]);
            $contador = $stmt_count->fetchColumn();

            if ($contador === false) {
                // Si no existe registro para esta región/año, lo creamos iniciando en 0
                $stmt_ins = $this->db->prepare("INSERT INTO contador_indicios (id_region, año, ultimo_numero) VALUES (:id_region, :anio, 0)");
                $stmt_ins->execute([':id_region' => $id_region, ':anio' => $anio_actual]);
                $siguiente_numero = 1;
            } else {
                $siguiente_numero = $contador + 1;
            }

            // Actualizamos el contador de la región
            $stmt_upd = $this->db->prepare("UPDATE contador_indicios SET ultimo_numero = :nuevo_numero WHERE año = :anio AND id_region = :id_region");
            $stmt_upd->execute([':nuevo_numero' => $siguiente_numero, ':anio' => $anio_actual, ':id_region' => $id_region]);

            // Obtenemos la clave (ej: CTR, ACA)
            $clave_region = $this->getClaveRegion($id_region);

            // Construimos el folio: FGE-IND-[CLAVE]-[001]-[2025]
            $folio_generado = "FGE-IND-" . $clave_region . "-" . str_pad($siguiente_numero, 3, "0", STR_PAD_LEFT) . "-" . $anio_actual;
            // ---------------------------

            // 2. INSERTAR EL INDICIO
            $sql = "INSERT INTO indicios (
                          carpeta_investigacion, id_region, id_estatus_indicio, nomenclatura, folio_oficialia, 
                          cantidad, descripcion, asunto, condiciones_embalaje, 
                          id_tipo_ubicacion, id_clasificacion_ubicacion, 
                          observaciones, id_servidor_entrega_inicial, id_servidor_recibe_inicial,
                          fecha_hora_registro, ubicacion_lugar, fecha_salida, 
                          id_caso, id_tipo_indicio, id_materia 
                      ) VALUES (
                          :carpeta_investigacion, :id_region, :id_estatus_indicio, :nomenclatura, :folio_oficialia,
                          :cantidad, :descripcion, :asunto, :condiciones_embalaje,
                          :id_tipo_ubicacion, :id_clasificacion_ubicacion, 
                          :observaciones, :id_servidor_entrega_inicial, :id_servidor_recibe_inicial,
                          :fecha_hora_registro, :ubicacion_lugar, :fecha_salida,
                          :id_caso, :id_tipo_indicio, :id_materia
                      )";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':carpeta_investigacion' => $data['carpeta_investigacion'] ?? null, 
                ':id_region' => $id_region, 
                ':id_estatus_indicio' => $data['id_estatus_indicio'],
                ':nomenclatura' => $folio_generado, // <--- Folio con región
                ':folio_oficialia' => empty($data['folio_oficialia']) ? null : $data['folio_oficialia'],
                ':cantidad' => $data['cantidad'],
                ':descripcion' => $data['descripcion'] ?? null,
                ':asunto' => $data['asunto'] ?? null,
                ':condiciones_embalaje' => $data['condiciones_embalaje'] ?? null,
                ':id_tipo_ubicacion' => empty($data['id_tipo_ubicacion']) ? null : $data['id_tipo_ubicacion'],
                ':id_clasificacion_ubicacion' => empty($data['id_clasificacion_ubicacion']) ? null : $data['id_clasificacion_ubicacion'],
                ':observaciones' => $data['observaciones'] ?? null,
                ':id_servidor_entrega_inicial' => empty($data['id_servidor_entrega_inicial']) ? null : $data['id_servidor_entrega_inicial'],
                ':id_servidor_recibe_inicial' => empty($data['id_servidor_recibe_inicial']) ? null : $data['id_servidor_recibe_inicial'],
                ':fecha_hora_registro' => $data['fecha_hora_registro'],
                ':ubicacion_lugar' => $data['ubicacion_lugar'] ?? null,
                ':fecha_salida' => empty($data['fecha_salida']) ? null : $data['fecha_salida'], 
                ':id_caso' => $id_caso_final, // ⭐️ ID de Caso (FK) ⭐️
                ':id_tipo_indicio' => $data['id_tipo_indicio'],
                ':id_materia' => empty($data['id_materia']) ? null : $data['id_materia']
            ]);
            
            $this->db->commit();
            return true;

        } catch (PDOException $e) {
            // El rollback se hace aquí si falla la inserción SQL
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            error_log("Error al crear indicio: " . $e->getMessage()); 
            if ($e->getCode() == '23000') {
                return "Error: El folio generado ya existe. Intente nuevamente.";
            }
            return "Error de base de datos: " . $e->getMessage();
        }
    }

    /**
     * Vista previa del folio basada en la región seleccionada.
     */
    public function getProximoFolioPreview($id_region) {
        if (empty($id_region)) return "Seleccione región...";

        $anio_actual = date('Y');
        try {
            // Consultamos el contador ESPECÍFICO de esa región
            $stmt = $this->db->prepare("SELECT ultimo_numero FROM contador_indicios WHERE año = :anio AND id_region = :id_region");
            $stmt->execute([':anio' => $anio_actual, ':id_region' => $id_region]);
            $contador = $stmt->fetchColumn();

            $siguiente = ($contador === false) ? 1 : $contador + 1;
            
            // Obtenemos la clave para la vista previa
            $clave_region = $this->getClaveRegion($id_region);

            return "FGE-IND-" . $clave_region . "-" . str_pad($siguiente, 3, "0", STR_PAD_LEFT) . "-" . $anio_actual;

        } catch (Exception $e) {
            return "Error al calcular";
        }
    }

    /**
     * Lee todos los indicios activos (con filtro de región opcional).
     */
    public function getAllIndicios($id_region = null) {
        $sql = "SELECT 
                    i.*, 
                    cei.nombre_estatus,
                    cti.nombre_tipo_indicio,
                    r.nombre_region,        
                    rc.expediente_num as caso_nomenclatura -- ⭐️ CAMPO PARA EL EXCEL ⭐️
                FROM indicios i
                LEFT JOIN catestatusindicio cei ON i.id_estatus_indicio = cei.id_estatus_indicio
                LEFT JOIN cat_tipo_indicio cti ON i.id_tipo_indicio = cti.id_tipo_indicio
                LEFT JOIN regiones r ON i.id_region = r.id_region                
                LEFT JOIN registro_casos rc ON i.id_caso = rc.id_caso
                WHERE i.estatus = 1"; // <--- Esta es la cláusula base
        
        $params = [];
        if (!empty($id_region)) {
            $sql .= " AND i.id_region = :id_region";
            $params[':id_region'] = $id_region;
        }
        $sql .= " ORDER BY i.id_indicio DESC";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params); // <-- Ejecuta con el filtro de región
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener indicios: " . $e->getMessage());
            return []; 
        }
    }

    /**
     * Obtiene los indicios del perito (Universal sin WITH).
     */
    public function getIndiciosPorPerito($id_perito)
    {
        $sql = "
            SELECT 
                i.*, 
                t.fecha_hora_entrega AS fecha_recepcion,
                t.observaciones AS observacion_recepcion,
                cei.nombre_estatus
            FROM indicios i
            
            JOIN trazabilidadcustodia t ON i.id_indicio = t.id_indicio
            
            INNER JOIN (
                SELECT id_indicio, MAX(id_trazabilidad) as max_id
                FROM trazabilidadcustodia
                GROUP BY id_indicio
            ) tm ON t.id_indicio = tm.id_indicio AND t.id_trazabilidad = tm.max_id
            
            LEFT JOIN catestatusindicio cei ON i.id_estatus_indicio = cei.id_estatus_indicio
            
            WHERE t.id_servidor_recibe = ?
            ORDER BY t.fecha_hora_entrega DESC
        ";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id_perito]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error en getIndiciosPorPerito: " . $e->getMessage());
            return [];
        }
    }

    public function getIndicioById($id_indicio) {
        try { 
            $stmt = $this->db->prepare("SELECT id_indicio, nomenclatura, descripcion, id_servidor_entrega_inicial, id_servidor_recibe_inicial FROM indicios WHERE id_indicio = :id LIMIT 1"); 
            $stmt->execute([':id' => $id_indicio]); 
            return $stmt->fetch(PDO::FETCH_ASSOC); 
        } catch (Exception $e) { return false; }
    }

    public function getIndicioFullById($id_indicio) {
        try { 
            $stmt = $this->db->prepare("SELECT * FROM indicios WHERE id_indicio = :id LIMIT 1"); 
            $stmt->execute([':id' => $id_indicio]); 
            return $stmt->fetch(PDO::FETCH_ASSOC); 
        } catch (Exception $e) { return false; }
    }

    public function updateIndicio($data) {
        if (empty($data['id_indicio'])) return false;
        $id_caso_final = empty($data['id_caso']) ? null : $data['id_caso'];
        
        $sql = "UPDATE indicios SET 
                     carpeta_investigacion=:ci, id_region=:ir, id_estatus_indicio=:iei, nomenclatura=:nom, folio_oficialia=:fo, 
                     cantidad=:cant, descripcion=:desc, asunto=:asu, condiciones_embalaje=:ce, id_tipo_ubicacion=:itu, 
                     id_clasificacion_ubicacion=:icu, observaciones=:obs, id_servidor_entrega_inicial=:isei, 
                     id_servidor_recibe_inicial=:isri, fecha_hora_registro=:fhr, ubicacion_lugar=:ul, fecha_salida=:fs, 
                     id_caso=:ic, id_tipo_indicio=:iti, id_materia=:im 
                WHERE id_indicio=:id";
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':ci'=>$data['carpeta_investigacion'] ?? null, 
                ':ir'=>$data['id_region'], ':iei'=>$data['id_estatus_indicio'], 
                ':nom'=>$data['nomenclatura'], ':fo'=>$data['folio_oficialia'], ':cant'=>$data['cantidad'], 
                ':desc'=>$data['descripcion'], ':asu'=>$data['asunto'], ':ce'=>$data['condiciones_embalaje'], 
                ':itu'=>$data['id_tipo_ubicacion'], ':icu'=>$data['id_clasificacion_ubicacion'], ':obs'=>$data['observaciones'], 
                ':isei'=>$data['id_servidor_entrega_inicial'], ':isri'=>$data['id_servidor_recibe_inicial'], 
                ':fhr'=>$data['fecha_hora_registro'], ':ul'=>$data['ubicacion_lugar'], ':fs'=>$data['fecha_salida'], 
                ':ic'=>$id_caso_final, // ⭐️ ID de Caso (FK) ⭐️
                ':iti'=>$data['id_tipo_indicio'], ':im'=>$data['id_materia'], ':id'=>$data['id_indicio']
            ]);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) { return false; }
    }

    public function checkNomenclaturaExists($nomenclatura) {
        try { 
            $stmt = $this->db->prepare("SELECT 1 FROM indicios WHERE nomenclatura = ? LIMIT 1"); 
            $stmt->execute([$nomenclatura]); 
            return $stmt->fetchColumn() !== false; 
        } catch (Exception $e) { return true; }
    }

    // --- Catálogos (Filtrados por estatus = 1) ---
    public function getEstatusIndicio() { try { $stmt = $this->db->prepare("SELECT id_estatus_indicio, nombre_estatus FROM catestatusindicio WHERE estatus = 1 ORDER BY id_estatus_indicio"); $stmt->execute(); return $stmt->fetchAll(PDO::FETCH_ASSOC); } catch (PDOException $e) { return []; } }
    public function getTiposIndicio() { try { $stmt = $this->db->prepare("SELECT id_tipo_indicio, nombre_tipo_indicio FROM cat_tipo_indicio WHERE estatus = 1 ORDER BY nombre_tipo_indicio"); $stmt->execute(); return $stmt->fetchAll(PDO::FETCH_ASSOC); } catch (PDOException $e) { return []; } }
    public function getEmbalajes() { try { $stmt = $this->db->prepare("SELECT id_embalaje, nombre_embalaje FROM catembalajes WHERE estatus = 1 ORDER BY nombre_embalaje"); $stmt->execute(); return $stmt->fetchAll(PDO::FETCH_ASSOC); } catch (PDOException $e) { return []; } }
    public function getRegiones() { try { return $this->db->query("SELECT id_region, nombre_region FROM regiones ORDER BY nombre_region")->fetchAll(PDO::FETCH_ASSOC); } catch (Exception $e) { return []; } }
    public function getTiposUbicacion() { try { return $this->db->query("SELECT id_tipo_ubicacion, nombre_tipo_ubicacion FROM cat_tipo_ubicacion WHERE estatus=1 ORDER BY nombre_tipo_ubicacion")->fetchAll(PDO::FETCH_ASSOC); } catch (Exception $e) { return []; } }
    public function getClasificacionesUbicacion() { try { return $this->db->query("SELECT id_clasificacion_ubicacion, nombre_clasificacion FROM cat_clasificacion_ubicacion WHERE estatus=1 ORDER BY nombre_clasificacion")->fetchAll(PDO::FETCH_ASSOC); } catch (Exception $e) { return []; } }
    public function getMaterias() { try { return $this->db->query("SELECT id_materia, nombre_materia FROM cat_materias WHERE estatus=1 ORDER BY nombre_materia")->fetchAll(PDO::FETCH_ASSOC); } catch (Exception $e) { return []; } }

    public function getServidoresPublicos() { 
        try { return $this->db->query("SELECT p.id_personal as id_servidor, CONCAT(p.nombres, ' ', p.apellido_paterno) as nombre_completo, r.nombre_rol as institucion_cargo FROM personal p LEFT JOIN roles r ON p.rol_id = r.id_rol WHERE p.estatus = 1 AND p.rol_id IN (2, 3) ORDER BY nombre_completo ASC")->fetchAll(PDO::FETCH_ASSOC); } catch (Exception $e) { return []; } 
    }

    // --- Trazabilidad ---
    public function getTrazabilidadPorIndicio($id_indicio) {
        $sql = "SELECT t.*, 
                COALESCE(CONCAT(p1.nombres,' ',p1.apellido_paterno), CONCAT(s1.nombre_completo,' (',s1.institucion_cargo,')')) as servidor_entrega_nombre, 
                COALESCE(CONCAT(p2.nombres,' ',p2.apellido_paterno), CONCAT(s2.nombre_completo,' (',s2.institucion_cargo,')')) as servidor_recibe_nombre 
                FROM trazabilidadcustodia t 
                LEFT JOIN personal p1 ON t.id_servidor_entrega=p1.id_personal LEFT JOIN servidorespublicos s1 ON t.id_servidor_entrega=s1.id_servidor
                LEFT JOIN personal p2 ON t.id_servidor_recibe=p2.id_personal LEFT JOIN servidorespublicos s2 ON t.id_servidor_recibe=s2.id_servidor
                WHERE t.id_indicio = ? ORDER BY t.fecha_hora_entrega ASC";
        try { $stmt=$this->db->prepare($sql); $stmt->execute([$id_indicio]); return $stmt->fetchAll(PDO::FETCH_ASSOC); } catch(Exception $e){ return []; }
    }

    public function addTransferenciaCustodia($data) {
        try { 
            $stmt=$this->db->prepare("INSERT INTO trazabilidadcustodia (id_indicio, fecha_hora_entrega, id_servidor_entrega, id_servidor_recibe, actividad_proposito, lugar_permanencia, observaciones) VALUES (?,?,?,?,?,?,?)");
            return $stmt->execute([$data['id_indicio'], $data['fecha_hora_entrega'], $data['id_servidor_entrega'], $data['id_servidor_recibe'], $data['actividad_proposito'], $data['lugar_permanencia'], $data['observaciones']]); 
        } catch(Exception $e){ return false; }
    }

    public function solicitarDevolucion($id_indicio, $id_perito_solicita, $id_estatus_pendiente) {
        // 1. Verificar custodia
        $sql_check = "SELECT t.id_servidor_recibe 
                      FROM trazabilidadcustodia t
                      INNER JOIN (
                          SELECT id_indicio, MAX(id_trazabilidad) as max_id
                          FROM trazabilidadcustodia
                          WHERE id_indicio = ?
                          GROUP BY id_indicio
                      ) tm ON t.id_indicio = tm.id_indicio AND t.id_trazabilidad = tm.max_id";
        
        $stmt_check = $this->db->prepare($sql_check);
        $stmt_check->execute([$id_indicio]);
        $custodio_actual_id = $stmt_check->fetchColumn();

        if ($custodio_actual_id != $id_perito_solicita) {
            return false; 
        }
        
        // 2. Actualizar estatus
        try {
            $sql_update = "UPDATE indicios SET id_estatus_indicio = ? WHERE id_indicio = ?";
            $stmt_update = $this->db->prepare($sql_update);
            $stmt_update->execute([$id_estatus_pendiente, $id_indicio]);
            return $stmt_update->rowCount() > 0;
        } catch (PDOException $e) {
            return false;
        }
    }
}