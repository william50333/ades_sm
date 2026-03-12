<?php
class CategoriaInventario extends Model {
    protected $table = 'categorias_inventario';
    
    public function getArbol() {
        $stmt = $this->db->query("SELECT c1.*, c2.nombre as padre_nombre 
                                   FROM {$this->table} c1 
                                   LEFT JOIN {$this->table} c2 ON c1.padre_id = c2.id
                                   ORDER BY c1.nombre");
        return $stmt->fetchAll();
    }
    
    public function getHijas($padreId) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE padre_id = ? ORDER BY nombre");
        $stmt->execute([$padreId]);
        return $stmt->fetchAll();
    }
}

class Inventario extends Model {
    protected $table = 'inventario';
    
    public function getAll($filtros = []) {
        $sql = "SELECT i.*, ci.nombre as categoria_nombre
                FROM {$this->table} i
                LEFT JOIN categorias_inventario ci ON i.categoria_id = ci.id
                WHERE 1=1";
        
        $params = [];
        
        if (!empty($filtros['categoria_id'])) {
            $sql .= " AND i.categoria_id = ?";
            $params[] = $filtros['categoria_id'];
        }
        if (!empty($filtros['estado'])) {
            $sql .= " AND i.estado = ?";
            $params[] = $filtros['estado'];
        }
        if (!empty($filtros['busqueda'])) {
            $sql .= " AND (i.nombre LIKE ? OR i.codigo LIKE ?)";
            $params[] = "%{$filtros['busqueda']}%";
            $params[] = "%{$filtros['busqueda']}%";
        }
        
        $sql .= " ORDER BY i.nombre";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    public function getByCodigo($codigo) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE codigo = ?");
        $stmt->execute([$codigo]);
        return $stmt->fetch();
    }
    
    public function getConStockBajo() {
        $stmt = $this->db->query("SELECT i.*, ci.nombre as categoria_nombre
                                   FROM {$this->table} i
                                   LEFT JOIN categorias_inventario ci ON i.categoria_id = ci.id
                                   WHERE i.cantidad_actual <= i.cantidad_minima AND i.estado = 'disponible'
                                   ORDER BY (i.cantidad_actual - i.cantidad_minima) ASC");
        return $stmt->fetchAll();
    }
    
    public function getEstadisticas() {
        $stats = [];
        
        $stats['total_items'] = $this->count();
        $stats['total_valor'] = $this->db->query("SELECT COALESCE(SUM(cantidad_actual * costo_unitario), 0) as total FROM {$this->table} WHERE estado = 'disponible'")->fetch()['total'];
        
        $stmt = $this->db->query("SELECT estado, COUNT(*) as total FROM {$this->table} GROUP BY estado");
        $stats['por_estado'] = $stmt->fetchAll();
        
        $stmt = $this->db->query("SELECT ci.nombre as categoria, SUM(i.cantidad_actual) as total
                                   FROM {$this->table} i
                                   JOIN categorias_inventario ci ON i.categoria_id = ci.id
                                   WHERE i.estado = 'disponible'
                                   GROUP BY ci.id, ci.nombre");
        $stats['por_categoria'] = $stmt->fetchAll();
        
        return $stats;
    }
}

class MovimientoInventario extends Model {
    protected $table = 'movimientos_inventario';
    
    public function getByInventario($inventarioId) {
        $stmt = $this->db->prepare("SELECT m.*, i.nombre as item_nombre, p.nombre as proyecto_nombre,
                                     u.username as usuario
                                     FROM {$this->table} m
                                     LEFT JOIN inventario i ON m.inventario_id = i.id
                                     LEFT JOIN proyectos p ON m.proyecto_id = p.id
                                     LEFT JOIN usuarios u ON m.usuario_id = u.id
                                     WHERE m.inventario_id = ?
                                     ORDER BY m.created_at DESC");
        $stmt->execute([$inventarioId]);
        return $stmt->fetchAll();
    }
    
    public function registrarMovimiento($inventarioId, $tipo, $cantidad, $motivo, $proyectoId = null, $beneficiarioId = null) {
        $this->db->beginTransaction();
        
        try {
            $item = (new Inventario())->find($inventarioId);
            if (!$item) {
                throw new Exception("Item no encontrado");
            }
            
            if ($tipo === 'salida' && $item['cantidad_actual'] < $cantidad) {
                throw new Exception("Stock insuficiente");
            }
            
            $nuevaCantidad = $item['cantidad_actual'];
            if ($tipo === 'entrada') {
                $nuevaCantidad += $cantidad;
            } elseif ($tipo === 'salida') {
                $nuevaCantidad -= $cantidad;
            }
            
            $stmt = $this->db->prepare("INSERT INTO {$this->table} (inventario_id, tipo, cantidad, motivo, proyecto_id, beneficiario_id, usuario_id, fecha) VALUES (?, ?, ?, ?, ?, ?, ?, CURDATE())");
            $stmt->execute([$inventarioId, $tipo, $cantidad, $motivo, $proyectoId, $beneficiarioId, $_SESSION['usuario_id'] ?? 1]);
            
            $update = $this->db->prepare("UPDATE inventario SET cantidad_actual = ? WHERE id = ?");
            $update->execute([$nuevaCantidad, $inventarioId]);
            
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}

class Evento extends Model {
    protected $table = 'eventos';
    
    public function getAll($filtros = []) {
        $sql = "SELECT e.*, p.nombre as proyecto_nombre, prog.nombre as programa_nombre,
                       per.nombres as responsable_nombre, per.apellidos as responsable_apellidos
                FROM {$this->table} e
                LEFT JOIN proyectos p ON e.proyecto_id = p.id
                LEFT JOIN programas prog ON e.programa_id = prog.id
                LEFT JOIN personas per ON e.responsable_id = per.id
                WHERE 1=1";
        
        $params = [];
        
        if (!empty($filtros['tipo'])) {
            $sql .= " AND e.tipo = ?";
            $params[] = $filtros['tipo'];
        }
        if (!empty($filtros['fecha_inicio'])) {
            $sql .= " AND e.fecha_inicio >= ?";
            $params[] = $filtros['fecha_inicio'];
        }
        if (!empty($filtros['fecha_fin'])) {
            $sql .= " AND e.fecha_fin <= ?";
            $params[] = $filtros['fecha_fin'];
        }
        if (!empty($filtros['estado'])) {
            $sql .= " AND e.estado = ?";
            $params[] = $filtros['estado'];
        }
        
        $sql .= " ORDER BY e.fecha_inicio";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    public function getByFecha($fecha) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE DATE(fecha_inicio) = ? ORDER BY fecha_inicio");
        $stmt->execute([$fecha]);
        return $stmt->fetchAll();
    }
    
    public function getByRango($inicio, $fin) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} 
                                    WHERE (DATE(fecha_inicio) BETWEEN ? AND ?)
                                    OR (DATE(fecha_fin) BETWEEN ? AND ?)
                                    OR (fecha_inicio <= ? AND fecha_fin >= ?)
                                    ORDER BY fecha_inicio");
        $stmt->execute([$inicio, $fin, $inicio, $fin, $fin, $inicio]);
        return $stmt->fetchAll();
    }
    
    public function getProximos($dias = 7) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} 
                                    WHERE fecha_inicio BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL ? DAY)
                                    AND estado = 'programado'
                                    ORDER BY fecha_inicio");
        $stmt->execute([$dias]);
        return $stmt->fetchAll();
    }
}
