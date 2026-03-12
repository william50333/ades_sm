<?php
class Beneficiario extends Model {
    protected $table = 'beneficiarios';
    
    public function getAll($estado = null) {
        $sql = "SELECT b.*, prog.nombre as programa_nombre 
                FROM {$this->table} b 
                LEFT JOIN programas prog ON b.programa_id = prog.id";
        if ($estado) {
            $sql .= " WHERE b.estado = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$estado]);
        } else {
            $stmt = $this->db->query($sql);
        }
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
        $stats['egresados'] = $this->count("estado = 'egresado'");
        
        $stmt = $this->db->query("SELECT tipo_beneficiario, COUNT(*) as total FROM {$this->table} GROUP BY tipo_beneficiario");
        $stats['por_tipo'] = $stmt->fetchAll();
        
        $stmt = $this->db->query("SELECT MONTH(fecha_ingreso) as mes, COUNT(*) as total FROM {$this->table} WHERE YEAR(fecha_ingreso) = YEAR(CURDATE()) GROUP BY mes");
        $stats['por_mes'] = $stmt->fetchAll();
        
        return $stats;
    }
    
    public function getByPrograma($programaId) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE programa_id = ? AND estado = 'activo'");
        $stmt->execute([$programaId]);
        return $stmt->fetchAll();
    }
}

class Programa extends Model {
    protected $table = 'programas';
    
    public function getWithStats() {
        $stmt = $this->db->query("SELECT p.*, 
                                   (SELECT COUNT(*) FROM beneficiarios b WHERE b.programa_id = p.id AND b.estado = 'activo') as num_beneficiarios
                                   FROM {$this->table} p 
                                   ORDER BY p.created_at DESC");
        return $stmt->fetchAll();
    }
}

class Donante extends Model {
    protected $table = 'donantes';
    
    public function getAll($activo = null) {
        if ($activo !== null) {
            return $this->where('activo', $activo);
        }
        return $this->all();
    }
    
    public function getByNit($nit) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE nit = ?");
        $stmt->execute([$nit]);
        return $stmt->fetch();
    }
    
    public function getEstadisticas() {
        $stats = [];
        $stats['total'] = $this->count();
        $stats['activos'] = $this->count("activo = 1");
        
        $stmt = $this->db->query("SELECT tipo_donante, COUNT(*) as total FROM {$this->table} GROUP BY tipo_donante");
        $stats['por_tipo'] = $stmt->fetchAll();
        
        return $stats;
    }
}

class Donacion extends Model {
    protected $table = 'donaciones';
    
    public function getAll($estado = null) {
        $sql = "SELECT d.*, don.razon_social as donante_nombre, p.nombre as proyecto_nombre, prog.nombre as programa_nombre
                FROM {$this->table} d
                LEFT JOIN donantes don ON d.donante_id = don.id
                LEFT JOIN proyectos p ON d.proyecto_id = p.id
                LEFT JOIN programas prog ON d.programa_id = prog.id";
        
        if ($estado) {
            $sql .= " WHERE d.estado = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$estado]);
        } else {
            $sql .= " ORDER BY d.fecha DESC";
            $stmt = $this->db->query($sql);
        }
        return $stmt->fetchAll();
    }
    
    public function getTotalByEstado($estado) {
        $stmt = $this->db->prepare("SELECT COALESCE(SUM(monto), 0) as total FROM {$this->table} WHERE estado = ?");
        $stmt->execute([$estado]);
        return $stmt->fetch()['total'];
    }
    
    public function getTotalByDonante($donanteId) {
        $stmt = $this->db->prepare("SELECT COALESCE(SUM(monto), 0) as total FROM {$this->table} WHERE donante_id = ? AND estado = 'confirmada'");
        $stmt->execute([$donanteId]);
        return $stmt->fetch()['total'];
    }
    
    public function getByFecha($fechaInicio, $fechaFin) {
        $stmt = $this->db->prepare("SELECT d.*, don.razon_social as donante_nombre 
                                    FROM {$this->table} d
                                    LEFT JOIN donantes don ON d.donante_id = don.id
                                    WHERE d.fecha BETWEEN ? AND ? AND d.estado = 'confirmada'
                                    ORDER BY d.fecha DESC");
        $stmt->execute([$fechaInicio, $fechaFin]);
        return $stmt->fetchAll();
    }
    
    public function getEstadisticas() {
        $stats = [];
        $stats['total_recibidas'] = $this->getTotalByEstado('confirmada');
        $stats['total_pendientes'] = $this->getTotalByEstado('pendiente');
        
        $stmt = $this->db->query("SELECT tipo, SUM(monto) as total FROM {$this->table} WHERE estado = 'confirmada' GROUP BY tipo");
        $stats['por_tipo'] = $stmt->fetchAll();
        
        $stmt = $this->db->query("SELECT MONTH(fecha) as mes, SUM(monto) as total FROM {$this->table} WHERE estado = 'confirmada' AND YEAR(fecha) = YEAR(CURDATE()) GROUP BY mes");
        $stats['por_mes'] = $stmt->fetchAll();
        
        return $stats;
    }
}
