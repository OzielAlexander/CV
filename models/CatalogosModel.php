<?php
// models/CatalogosModel.php
require_once __DIR__ . '/../services/DBService.php';

class CatalogosModel
{
    private $db;

    // Configuración centralizada de tablas (TODOS ahora tienen 'has_status' TRUE)
    private $config = [
        'tipos_indicio' => [
            'table' => 'cat_tipo_indicio',
            'pk' => 'id_tipo_indicio',
            'name_col' => 'nombre_tipo_indicio',
            'label' => 'Tipos de Indicio',
            'has_status' => true 
        ],
        'embalajes' => [
            'table' => 'catembalajes',
            'pk' => 'id_embalaje',
            'name_col' => 'nombre_embalaje',
            'label' => 'Tipos de Embalaje',
            'has_status' => true
        ],
        'estatus_indicio' => [
            'table' => 'catestatusindicio',
            'pk' => 'id_estatus_indicio',
            'name_col' => 'nombre_estatus',
            'label' => 'Estatus de Indicio',
            'has_status' => true
        ],
        'motivos' => [
            'table' => 'cat_motivos_relevantes',
            'pk' => 'id_hallazgo',
            'name_col' => 'motivo_relevante',
            'label' => 'Motivos Relevantes',
            'has_status' => true 
        ],
        'tipos_expediente' => [
            'table' => 'cat_tipo_expediente',
            'pk' => 'id_tipo_expediente',
            'name_col' => 'nombre_expediente',
            'label' => 'Tipos de Expediente',
            'has_status' => true 
        ],
        'tipos_atencion' => [
            'table' => 'cat_atencion_caso',
            'pk' => 'id_atencion',
            'name_col' => 'tipo_atencion',
            'label' => 'Tipos de Atención',
            'has_status' => true 
        ],
        'tipos_busqueda' => [
            'table' => 'cat_tipo_busqueda',
            'pk' => 'id_tipo_busqueda',
            'name_col' => 'nombre_busqueda',
            'label' => 'Tipos de Búsqueda (Canina)',
            'has_status' => true 
        ]
    ];

    public function __construct()
    {
        $this->db = DBService::getInstance()->getConnection();
    }

    public function getConfig($tipo) {
        return $this->config[$tipo] ?? null;
    }

    /**
     * ⭐️ NUEVO: Obtiene un registro por ID. Necesario para obtener el nombre
     * antes de actualizar, eliminar o cambiar estatus.
     */
    public function getById($tipo, $id) {
        $conf = $this->config[$tipo];
        $sql = "SELECT {$conf['name_col']} as nombre, {$conf['pk']} as id";
        
        if ($conf['has_status']) {
            $sql .= ", estatus";
        }
        
        $sql .= " FROM {$conf['table']} WHERE {$conf['pk']} = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function getAll($tipo)
    {
        $conf = $this->config[$tipo];
        $sql = "SELECT {$conf['pk']} as id, {$conf['name_col']} as nombre";
        
        if ($conf['has_status']) {
            $sql .= ", estatus";
        } else {
            $sql .= ", 1 as estatus"; // Si la columna no existe, asumimos que siempre está activo
        }
        
        $sql .= " FROM {$conf['table']} ORDER BY {$conf['name_col']}";
        
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * ⭐️ CORREGIDO: Ahora devuelve el ID de la fila insertada o false.
     */
    public function create($tipo, $nombre)
    {
        $conf = $this->config[$tipo];
        
        // Determinar si insertar el estatus (asumiendo estatus=1 por defecto)
        $fields = $conf['name_col'];
        $values = ':nombre';
        $params = [':nombre' => $nombre];
        
        if ($conf['has_status']) {
             $fields .= ', estatus';
             $values .= ', 1';
        }

        $sql = "INSERT INTO {$conf['table']} ({$fields}) VALUES ({$values})";
        
        try {
            $stmt = $this->db->prepare($sql);
            if ($stmt->execute($params)) {
                return $this->db->lastInsertId(); // Retorna el ID insertado
            }
            return false;
        } catch (\PDOException $e) {
            error_log("Error al crear registro en {$tipo}: " . $e->getMessage());
            return false;
        }
    }

    public function update($tipo, $id, $nombre)
    {
        $conf = $this->config[$tipo];
        $sql = "UPDATE {$conf['table']} SET {$conf['name_col']} = :nombre WHERE {$conf['pk']} = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':nombre' => $nombre, ':id' => $id]);
    }

    public function toggleStatus($tipo, $id, $current_status)
    {
        $conf = $this->config[$tipo];
        if (!$conf['has_status']) return false;

        $new_status = ($current_status == 1) ? 0 : 1;
        $sql = "UPDATE {$conf['table']} SET estatus = :new_status WHERE {$conf['pk']} = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':new_status' => $new_status, ':id' => $id]);
    }

    public function delete($tipo, $id) {
        $conf = $this->config[$tipo];
        
        // Tu lógica de negocio prefiere no eliminar si tiene estatus (usar toggle)
        if ($conf['has_status']) {
             error_log("Intento de eliminar catálogo {$tipo}. Se recomienda desactivar en su lugar.");
             return false;
        }
        
        try {
            $sql = "DELETE FROM {$conf['table']} WHERE {$conf['pk']} = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $e) {
             error_log("Error al eliminar catálogo {$tipo}: " . $e->getMessage());
            return false; // Error de restricción de llave foránea
        }
    }
}