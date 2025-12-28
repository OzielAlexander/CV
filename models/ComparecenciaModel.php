<?php
// models/ComparecenciaModel.php
require_once __DIR__ . '/../services/DBService.php';

class ComparecenciaModel
{
    private $db;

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
    public function getPersonalById($id_personal)
    {
        $sql = "SELECT CONCAT(nombres, ' ', apellido_paterno, ' ', apellido_materno) AS nombre_completo
                FROM personal WHERE id_personal = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_personal]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Obtiene la nomenclatura del caso por ID.
     */
    public function getNomenclaturaById($id_caso)
    {
        $sql = "SELECT nomenclatura FROM registro_casos WHERE id_caso = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_caso]);
        return $stmt->fetchColumn();
    }
    
    /**
     * Obtiene los nombres de los peritos dados un array de IDs.
     */
    public function getPeritoNamesByIds(array $ids)
    {
        if (empty($ids)) return [];
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        
        $sql = "SELECT CONCAT(nombres, ' ', apellido_paterno) as nombre 
                FROM personal WHERE id_personal IN ({$placeholders})";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($ids);
        return array_column($stmt->fetchAll(PDO::FETCH_ASSOC), 'nombre');
    }

    /**
     * Obtiene datos clave de la comparecencia para el log de asistencia.
     */
    public function getComparecenciaByIdLog($id_comparecencia)
    {
        $sql = "SELECT c.fecha_inicio, rc.nomenclatura 
                FROM comparecencias c 
                JOIN registro_casos rc ON c.id_caso = rc.id_caso
                WHERE c.id_comparecencia = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_comparecencia]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Obtiene el nombre del estatus de comparecencia (e.g., "Asistió", "No Asistió").
     */
    public function getEstatusComparecenciaNombre($id_estatus)
    {
        $sql = "SELECT nombre_estatus FROM cat_estatus_comparecencia WHERE id_estatus_comparecencia = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_estatus]);
        return $stmt->fetchColumn();
    }
    

    // 1. BUSCADOR INTELIGENTE DE CASOS
    public function searchCasos($termino)
    {
        // ... (Se mantiene igual)
        try {
            $termino = trim($termino);
            if (strlen($termino) < 2) return [];

            $sql = "SELECT 
                        rc.id_caso, rc.nomenclatura, rc.expediente_num, 
                        rc.num_oficio, rc.folio, rc.fecha_registro
                    FROM registro_casos rc
                    WHERE LOWER(rc.nomenclatura) LIKE LOWER(?)
                       OR LOWER(COALESCE(rc.expediente_num, '')) LIKE LOWER(?)
                       OR LOWER(COALESCE(rc.folio, '')) LIKE LOWER(?)
                       OR LOWER(COALESCE(rc.num_oficio, '')) LIKE LOWER(?)
                    ORDER BY rc.fecha_registro DESC LIMIT 15";

            $stmt = $this->db->prepare($sql);
            $likeTerm = "%" . $termino . "%";
            $stmt->execute([$likeTerm, $likeTerm, $likeTerm, $likeTerm]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error searchCasos: " . $e->getMessage());
            return [];
        }
    }

    // 2. FILTRAR PERITOS
    public function getPeritosByMateriaAndRegion($id_materia, $id_region)
    {
        // ... (Se mantiene igual)
         try {
             $sql = "SELECT p.id_personal, CONCAT(p.nombres, ' ', p.apellido_paterno) as nombre_completo
                     FROM personal p
                     INNER JOIN perito_materias pm ON p.id_personal = pm.id_personal
                     WHERE pm.id_materia = :id_materia AND p.id_region = :id_region AND p.estatus = 1
                     ORDER BY p.nombres ASC";
             $stmt = $this->db->prepare($sql);
             $stmt->execute([':id_materia' => $id_materia, ':id_region' => $id_region]);
             return $stmt->fetchAll(PDO::FETCH_ASSOC);
         } catch (Exception $e) {
             return [];
         }
    }

    // 3. REGISTRAR COMPARECENCIA (Lógica Multi-Materia)
    public function createComparecencia($data)
    {
        // ... (Se mantiene igual)
        $peritos = $data['id_personal_perito'];
        if (!is_array($peritos)) { $peritos = [$peritos]; }
        $peritoPrincipal = $peritos[0];

        try {
            $this->db->beginTransaction();

            $sql = "INSERT INTO comparecencias (
                         id_caso, id_personal_perito, num_oficio_solicitante, fecha_recepcion_oficio, 
                         autoridad_solicitante, fecha_inicio, fecha_termino, lugar_origen, lugar_traslado, 
                         institucion_comparecer, tipo_comparecencia, observaciones
                    ) VALUES (
                         :id_caso, :id_personal_perito, :num_oficio_solicitante, :fecha_recepcion_oficio, 
                         :autoridad_solicitante, :fecha_inicio, :fecha_termino, :lugar_origen, :lugar_traslado, 
                         :institucion_comparecer, :tipo_comparecencia, :observaciones
                    )";

            $stmt = $this->db->prepare($sql);

            $fecha_recepcion = !empty($data['fecha_recepcion_oficio']) ? $data['fecha_recepcion_oficio'] : null;
            $fecha_termino = !empty($data['fecha_termino']) ? $data['fecha_termino'] : null;
            $fecha_inicio = !empty($data['fecha_inicio']) ? $data['fecha_inicio'] : date('Y-m-d H:i:s');

            $stmt->execute([
                ':id_caso' => $data['id_caso'],
                ':id_personal_perito' => $peritoPrincipal,
                ':num_oficio_solicitante' => $data['num_oficio_solicitante'],
                ':fecha_recepcion_oficio' => $fecha_recepcion,
                ':autoridad_solicitante' => $data['autoridad_solicitante'],
                ':fecha_inicio' => $fecha_inicio,
                ':fecha_termino' => $fecha_termino,
                ':lugar_origen' => $data['lugar_origen'] ?? 'Fiscalía Regional',
                ':lugar_traslado' => $data['lugar_traslado'],
                ':institucion_comparecer' => $data['institucion_comparecer'],
                ':tipo_comparecencia' => $data['tipo_comparecencia'],
                ':observaciones' => $data['observaciones']
            ]);

            $id_comparecencia = $this->db->lastInsertId();

            // Insertar en PIVOTE (Estatus 1 = PROGRAMADA)
            $sqlPivot = "INSERT INTO comparecencia_peritos_citados 
                         (id_comparecencia, id_personal, id_estatus_comparecencia) 
                         VALUES (:id_comp, :id_pers, :status)";

            $stmtPivot = $this->db->prepare($sqlPivot);

            foreach ($peritos as $id_perito) {
                $stmtPivot->execute([
                    ':id_comp' => $id_comparecencia,
                    ':id_pers' => $id_perito,
                    ':status'  => 1
                ]);
            }

            $this->db->commit();
            return $id_comparecencia;
        } catch (Exception $e) {
            $this->db->rollBack();
            error_log("Error Transaction: " . $e->getMessage());
            // Lanza la excepción para que el controlador la capture y la loguee
            throw $e; 
        }
    }
    
    // ... (El resto de métodos se mantienen iguales, pero ahora el controlador tiene lo necesario)
    public function getComparecenciasList($id_region = null, $limit = 8, $offset = 0, $search = '')
    {
        // ... (Se mantiene igual)
         try {
             $sql = "SELECT 
                         c.id_comparecencia, c.id_caso, rc.nomenclatura, rc.expediente_num,
                         c.tipo_comparecencia, 
                         CONCAT(p.nombres, ' ', p.apellido_paterno) as perito_nombre,
                         c.num_oficio_solicitante, c.fecha_inicio, c.lugar_traslado,
                         c.cumplio, c.observaciones,
                         (SELECT COUNT(*) - 1 FROM comparecencia_peritos_citados WHERE id_comparecencia = c.id_comparecencia) as extra_peritos
                     FROM comparecencias c
                     INNER JOIN registro_casos rc ON c.id_caso = rc.id_caso
                     INNER JOIN personal p ON c.id_personal_perito = p.id_personal
                     WHERE 1=1";

             $params = [];
             if ($id_region) {
                 $sql .= " AND p.id_region = ?";
                 $params[] = $id_region;
             }
             if (!empty($search)) {
                 $sql .= " AND (rc.nomenclatura LIKE ? OR c.num_oficio_solicitante LIKE ?)";
                 $like = "%$search%";
                 $params = array_merge($params, [$like, $like]);
             }

             $sql .= " ORDER BY c.id_comparecencia DESC LIMIT ? OFFSET ?";

             $params[] = $limit;
             $params[] = $offset;

             $stmt = $this->db->prepare($sql);
             $stmt->execute($params);
             return $stmt->fetchAll(PDO::FETCH_ASSOC);
         } catch (Exception $e) {
             error_log("Error Listado: " . $e->getMessage());
             return [];
         }
    }

    public function countComparecencias($id_region = null, $search = '')
    {
        // ... (Se mantiene igual)
        try {
            $sql = "SELECT COUNT(*) FROM comparecencias c 
                      INNER JOIN personal p ON c.id_personal_perito = p.id_personal WHERE 1=1";
            $params = [];
            if ($id_region) {
                $sql .= " AND p.id_region = ?";
                $params[] = $id_region;
            }
            if (!empty($search)) {
                $sql .= " AND (c.num_oficio_solicitante LIKE ? OR EXISTS(SELECT 1 FROM registro_casos rc WHERE rc.id_caso = c.id_caso AND rc.nomenclatura LIKE ?))";
                $params[] = "%$search%";
                $params[] = "%$search%";
            }
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return (int)$stmt->fetchColumn();
        } catch (Exception $e) {
            return 0;
        }
    }

    public function getComparecenciaById($id_comparecencia)
    {
        // ... (Se mantiene igual)
        try {
            $sql = "SELECT c.*, rc.nomenclatura, rc.expediente_num, 
                             cm.nombre_materia, 
                             CONCAT(p.nombres, ' ', p.apellido_paterno) as perito_nombre
                      FROM comparecencias c
                      INNER JOIN registro_casos rc ON c.id_caso = rc.id_caso
                      INNER JOIN personal p ON c.id_personal_perito = p.id_personal
                      LEFT JOIN perito_materias pm ON p.id_personal = pm.id_personal
                      LEFT JOIN cat_materias cm ON pm.id_materia = cm.id_materia
                      WHERE c.id_comparecencia = ?";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id_comparecencia]);
            $data = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($data) {
                $sqlPeritos = "SELECT 
                                     p.id_personal, 
                                     CONCAT(p.nombres, ' ', p.apellido_paterno) as nombre_completo,
                                     cpc.id_estatus_comparecencia,
                                     ec.nombre_estatus,
                                     cpc.observaciones_perito
                                 FROM comparecencia_peritos_citados cpc
                                 INNER JOIN personal p ON cpc.id_personal = p.id_personal
                                 INNER JOIN cat_estatus_comparecencia ec ON cpc.id_estatus_comparecencia = ec.id_estatus_comparecencia
                                 WHERE cpc.id_comparecencia = ?";

                $stmtP = $this->db->prepare($sqlPeritos);
                $stmtP->execute([$id_comparecencia]);
                $data['lista_peritos'] = $stmtP->fetchAll(PDO::FETCH_ASSOC);
            }

            return $data;
        } catch (Exception $e) {
            return false;
        }
    }

    public function actualizarAsistencia($id_comparecencia, $cumplio)
    {
        // ... (Se mantiene igual)
        $nuevoEstatus = ($cumplio == 1) ? 2 : 3; 

        try {
            $this->db->beginTransaction();

            $sql = "UPDATE comparecencias 
                      SET cumplio = ?
                      WHERE id_comparecencia = ? AND cumplio IS NULL";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$cumplio, $id_comparecencia]);

            if ($stmt->rowCount() > 0) {
                $sqlPivot = "UPDATE comparecencia_peritos_citados 
                              SET id_estatus_comparecencia = ? 
                              WHERE id_comparecencia = ? AND id_estatus_comparecencia = 1";
                $stmtPivot = $this->db->prepare($sqlPivot);
                $stmtPivot->execute([$nuevoEstatus, $id_comparecencia]);

                $this->db->commit();
                return true;
            }

            $this->db->rollBack();
            return false;
        } catch (Exception $e) {
            $this->db->rollBack();
            error_log("Error actualizarAsistencia: " . $e->getMessage());
            return false;
        }
    }

    public function actualizarEstatusPerito($id_comparecencia, $id_personal, $id_estatus)
    {
        // ... (Se mantiene igual)
        try {
            $sql = "UPDATE comparecencia_peritos_citados 
                      SET id_estatus_comparecencia = ?, fua = NOW()
                      WHERE id_comparecencia = ? AND id_personal = ?";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id_estatus, $id_comparecencia, $id_personal]);

            return $stmt->rowCount() > 0;
        } catch (Exception $e) {
            error_log("Error actualizarEstatusPerito: " . $e->getMessage());
            return false;
        }
    }

    public function getComparecenciasPorPerito($id_perito)
    {
        // ... (Se mantiene igual)
        $sql = "SELECT 
                     c.id_comparecencia,
                     c.fecha_inicio,
                     c.fecha_termino, 
                     DATE_FORMAT(c.fecha_inicio, '%d/%m/%Y %h:%i %p') AS fecha_hora_fmt,
                     c.lugar_traslado,
                     c.observaciones,
                     rc.nomenclatura,
                     rc.expediente_num,
                     cec.nombre_estatus,
                     cpc.id_estatus_comparecencia
                 FROM comparecencia_peritos_citados cpc
                 INNER JOIN comparecencias c ON cpc.id_comparecencia = c.id_comparecencia
                 INNER JOIN registro_casos rc ON c.id_caso = rc.id_caso
                 LEFT JOIN cat_estatus_comparecencia cec ON cpc.id_estatus_comparecencia = cec.id_estatus_comparecencia
                 WHERE cpc.id_personal = :id_perito
                 AND cpc.id_estatus_comparecencia = 1
                 ORDER BY c.fecha_inicio ASC";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id_perito' => $id_perito]);
            $citas = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Lógica de estado y urgencia en PHP
            $hoy = new DateTime();
            foreach ($citas as &$cita) {
                $fecha_cita = new DateTime($cita['fecha_inicio']);
                $dias_restantes = $hoy->diff($fecha_cita)->days;
                
                if ($fecha_cita < $hoy) {
                    $cita['estado_visual_tarjeta'] = 'Vencida';
                    $cita['estado_clase'] = 'badge-soft-danger';
                } elseif ($dias_restantes <= 7) {
                    $cita['estado_visual_tarjeta'] = 'Urgente';
                    $cita['estado_clase'] = 'badge-soft-warning';
                } else {
                    $cita['estado_visual_tarjeta'] = 'Programada';
                    $cita['estado_clase'] = 'badge-soft-programada';
                }
            }
            
            return $citas;
        } catch (Exception $e) {
            error_log("Error getComparecenciasPorPerito: " . $e->getMessage());
            return [];
        }
    }
}