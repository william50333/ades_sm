<?php
class Persona extends Model {
    protected $table = 'personas';
    
    public function getAll($tipo = null) {
        if ($tipo) {
            return $this->where('tipo_persona', $tipo);
        }
        return $this->all();
    }
    
    public function getActivas() {
        $stmt = $this->db->query("SELECT * FROM {$this->table} WHERE activo = 1 ORDER BY nombres, apellidos");
        return $stmt->fetchAll();
    }
}

class Proyecto extends Model {
    protected $table = 'proyectos';
    
    public function getAll($estado = null) {
        if ($estado) {
            return $this->where('estado', $estado);
        }
        return $this->all();
    }
    
    public function getWithResponsable() {
        $stmt = $this->db->query("SELECT p.*, per.nombres as responsable_nombre, per.apellidos as responsable_apellidos 
                                  FROM {$this->table} p 
                                  LEFT JOIN personas per ON p.responsable_id = per.id 
                                  ORDER BY p.created_at DESC");
        return $stmt->fetchAll();
    }
    
    public function getPresupuestoTotal() {
        $stmt = $this->db->query("SELECT COALESCE(SUM(presupuesto), 0) as total FROM {$this->table}");
        return $stmt->fetch()['total'];
    }
    
    public function getFondosTotales() {
        $stmt = $this->db->query("SELECT COALESCE(SUM(fondos), 0) as total FROM {$this->table}");
        return $stmt->fetch()['total'];
    }
}

class Actividad extends Model {
    protected $table = 'actividades';
    
    public function getAll($estado = null) {
        $sql = "SELECT a.*, p.nombre as proyecto_nombre, 
                       per.nombres as responsable_nombre, per.apellidos as responsable_apellidos 
                FROM {$this->table} a
                JOIN proyectos p ON a.proyecto_id = p.id
                JOIN personas per ON a.responsable_id = per.id";
        
        if ($estado) {
            $sql .= " WHERE a.estado = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$estado]);
        } else {
            $sql .= " ORDER BY a.fecha DESC, a.hora DESC";
            $stmt = $this->db->query($sql);
        }
        return $stmt->fetchAll();
    }
    
    public function getByProyecto($proyectoId) {
        $stmt = $this->db->prepare("SELECT a.*, per.nombres as responsable_nombre, per.apellidos as responsable_apellidos 
                                    FROM {$this->table} a
                                    JOIN personas per ON a.responsable_id = per.id
                                    WHERE a.proyecto_id = ?
                                    ORDER BY a.fecha DESC");
        $stmt->execute([$proyectoId]);
        return $stmt->fetchAll();
    }
    
    public function getByFecha($fecha) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE fecha = ? ORDER BY hora");
        $stmt->execute([$fecha]);
        return $stmt->fetchAll();
    }
}

class Participante extends Model {
    protected $table = 'participantes';
}
