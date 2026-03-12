<?php
class Voluntario extends Model {
    protected $table = 'voluntarios';
    
    public function getAll($estado = null) {
        if ($estado) {
            return $this->where('estado', $estado);
        }
        return $this->all();
    }
    
    public function getActivos() {
        $stmt = $this->db->query("SELECT * FROM {$this->table} WHERE estado = 'activo' ORDER BY nombres, apellidos");
        return $stmt->fetchAll();
    }
    
    public function getByDocumento($tipo, $numero) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE tipo_documento = ? AND numero_documento = ?");
        $stmt->execute([$tipo, $numero]);
        return $stmt->fetch();
    }
    
    public function getEstadisticas() {
        $stats = [];
        $stats['total'] = $this->count();
        $stats['activos'] = $this->count("estado = 'activo'");
        $stats['inactivos'] = $this->count("estado = 'inactivo'");
        
        $stmt = $this->db->query("SELECT SUM(horas_mes) as total_horas FROM {$this->table} WHERE estado = 'activo'");
        $stats['horas_mes'] = $stmt->fetch()['total_horas'];
        
        $stmt = $this->db->query("SELECT YEAR(fecha_ingreso) as año, COUNT(*) as total FROM {$this->table} GROUP BY año ORDER BY año DESC");
        $stats['por_año'] = $stmt->fetchAll();
        
        return $stats;
    }
    
    public function getHorasByMonth($voluntarioId, $año, $mes) {
        $stmt = $this->db->prepare("SELECT SUM(horas) as total FROM horas_voluntarios 
                                    WHERE voluntario_id = ? AND YEAR(fecha) = ? AND MONTH(fecha) = ?");
        $stmt->execute([$voluntarioId, $año, $mes]);
        return $stmt->fetch()['total'] ?? 0;
    }
}

class HorasVoluntario extends Model {
    protected $table = 'horas_voluntarios';
    
    public function getByVoluntario($voluntarioId) {
        $stmt = $this->db->prepare("SELECT hv.*, p.nombre as proyecto_nombre 
                                    FROM {$this->table} hv 
                                    LEFT JOIN proyectos p ON hv.proyecto_id = p.id 
                                    WHERE hv.voluntario_id = ?
                                    ORDER BY hv.fecha DESC");
        $stmt->execute([$voluntarioId]);
        return $stmt->fetchAll();
    }
    
    public function getTotalByVoluntario($voluntarioId) {
        $stmt = $this->db->prepare("SELECT COALESCE(SUM(horas), 0) as total FROM {$this->table} WHERE voluntario_id = ?");
        $stmt->execute([$voluntarioId]);
        return $stmt->fetch()['total'];
    }
    
    public function getEstadisticas($año = null) {
        $año = $año ?? date('Y');
        
        $stmt = $this->db->prepare("SELECT SUM(horas) as total FROM {$this->table} WHERE YEAR(fecha) = ?");
        $stmt->execute([$año]);
        $stats['total_horas'] = $stmt->fetch()['total'] ?? 0;
        
        $stmt = $this->db->prepare("SELECT MONTH(fecha) as mes, SUM(horas) as total 
                                    FROM {$this->table} 
                                    WHERE YEAR(fecha) = ? 
                                    GROUP BY mes ORDER BY mes");
        $stmt->execute([$año]);
        $stats['por_mes'] = $stmt->fetchAll();
        
        return $stats;
    }
}

class CategoriaContable extends Model {
    protected $table = 'categorias_contables';
    
    public function getByTipo($tipo) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE tipo = ? ORDER BY nombre");
        $stmt->execute([$tipo]);
        return $stmt->fetchAll();
    }
}

class Transaccion extends Model {
    protected $table = 'transacciones';
    
    public function getAll($filtros = []) {
        $sql = "SELECT t.*, cc.nombre as categoria_nombre, cc.tipo as tipo_categoria,
                       p.nombre as proyecto_nombre, prog.nombre as programa_nombre,
                       u.username as usuario_aprueba
                FROM {$this->table} t
                LEFT JOIN categorias_contables cc ON t.categoria_id = cc.id
                LEFT JOIN proyectos p ON t.proyecto_id = p.id
                LEFT JOIN programas prog ON t.programa_id = prog.id
                LEFT JOIN usuarios u ON t.usuario_aprueba_id = u.id
                WHERE 1=1";
        
        $params = [];
        
        if (!empty($filtros['tipo'])) {
            $sql .= " AND t.tipo = ?";
            $params[] = $filtros['tipo'];
        }
        if (!empty($filtros['categoria_id'])) {
            $sql .= " AND t.categoria_id = ?";
            $params[] = $filtros['categoria_id'];
        }
        if (!empty($filtros['proyecto_id'])) {
            $sql .= " AND t.proyecto_id = ?";
            $params[] = $filtros['proyecto_id'];
        }
        if (!empty($filtros['fecha_inicio'])) {
            $sql .= " AND t.fecha >= ?";
            $params[] = $filtros['fecha_inicio'];
        }
        if (!empty($filtros['fecha_fin'])) {
            $sql .= " AND t.fecha <= ?";
            $params[] = $filtros['fecha_fin'];
        }
        
        $sql .= " ORDER BY t.fecha DESC, t.id DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    public function getTotales($año = null) {
        $año = $año ?? date('Y');
        
        $stmt = $this->db->prepare("SELECT tipo, COALESCE(SUM(monto), 0) as total 
                                    FROM {$this->table} 
                                    WHERE YEAR(fecha) = ? AND estado = 'aprobado'
                                    GROUP BY tipo");
        $stmt->execute([$año]);
        $result = $stmt->fetchAll();
        
        $totales = ['ingreso' => 0, 'gasto' => 0];
        foreach ($result as $row) {
            $totales[$row['tipo']] = $row['total'];
        }
        
        $totales['balance'] = $totales['ingreso'] - $totales['gasto'];
        
        return $totales;
    }
    
    public function getGastosPorCategoria($año = null) {
        $año = $año ?? date('Y');
        $stmt = $this->db->prepare("SELECT cc.nombre, SUM(t.monto) as total
                                    FROM {$this->table} t
                                    JOIN categorias_contables cc ON t.categoria_id = cc.id
                                    WHERE t.tipo = 'gasto' AND YEAR(t.fecha) = ? AND t.estado = 'aprobado'
                                    GROUP BY cc.id, cc.nombre
                                    ORDER BY total DESC");
        $stmt->execute([$año]);
        return $stmt->fetchAll();
    }
    
    public function getIngresosPorCategoria($año = null) {
        $año = $año ?? date('Y');
        $stmt = $this->db->prepare("SELECT cc.nombre, SUM(t.monto) as total
                                    FROM {$this->table} t
                                    JOIN categorias_contables cc ON t.categoria_id = cc.id
                                    WHERE t.tipo = 'ingreso' AND YEAR(t.fecha) = ? AND t.estado = 'aprobado'
                                    GROUP BY cc.id, cc.nombre
                                    ORDER BY total DESC");
        $stmt->execute([$año]);
        return $stmt->fetchAll();
    }
    
    public function getByMes($año, $mes) {
        $stmt = $this->db->prepare("SELECT t.*, cc.nombre as categoria_nombre
                                    FROM {$this->table} t
                                    LEFT JOIN categorias_contables cc ON t.categoria_id = cc.id
                                    WHERE YEAR(t.fecha) = ? AND MONTH(t.fecha) = ?
                                    ORDER BY t.fecha DESC");
        $stmt->execute([$año, $mes]);
        return $stmt->fetchAll();
    }
}

class Presupuesto extends Model {
    protected $table = 'presupuestos';
    
    public function getByAño($año) {
        $stmt = $this->db->prepare("SELECT pb.*, cc.nombre as categoria_nombre, cc.tipo,
                                    p.nombre as proyecto_nombre, prog.nombre as programa_nombre
                                    FROM {$this->table} pb
                                    LEFT JOIN categorias_contables cc ON pb.categoria_id = cc.id
                                    LEFT JOIN proyectos p ON pb.proyecto_id = p.id
                                    LEFT JOIN programas prog ON pb.programa_id = prog.id
                                    WHERE pb.año = ?
                                    ORDER BY pb.categoria_id");
        $stmt->execute([$año]);
        return $stmt->fetchAll();
    }
    
    public function getResumen($año) {
        $stmt = $this->db->prepare("SELECT cc.tipo, SUM(pb.monto_presupuestado) as presupuestado, 
                                    SUM(pb.monto_ejecutado) as ejecutado
                                    FROM {$this->table} pb
                                    JOIN categorias_contables cc ON pb.categoria_id = cc.id
                                    WHERE pb.año = ?
                                    GROUP BY cc.tipo");
        $stmt->execute([$año]);
        return $stmt->fetchAll();
    }
}
