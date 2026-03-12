-- ============================================================
-- BASE DE DATOS ONG - ESTRUCTURA COMPLETA
-- ============================================================

CREATE DATABASE IF NOT EXISTS ong_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ong_management;

-- Tablas base
CREATE TABLE IF NOT EXISTS roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    descripcion TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS permisos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    modulo VARCHAR(50) NOT NULL,
    descripcion TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS rol_permisos (
    rol_id INT NOT NULL,
    permiso_id INT NOT NULL,
    PRIMARY KEY (rol_id, permiso_id),
    FOREIGN KEY (rol_id) REFERENCES roles(id) ON DELETE CASCADE,
    FOREIGN KEY (permiso_id) REFERENCES permisos(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS categorias_contables (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    tipo ENUM('ingreso', 'gasto') NOT NULL,
    naturaleza ENUM('operacional', 'no_operacional') DEFAULT 'operacional',
    padre_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (padre_id) REFERENCES categorias_contables(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS categorias_inventario (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    padre_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (padre_id) REFERENCES categorias_inventario(id) ON DELETE SET NULL
);

-- Personas
CREATE TABLE IF NOT EXISTS personas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombres VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    tipo_documento VARCHAR(20),
    numero_documento VARCHAR(50),
    fecha_nacimiento DATE,
    genero VARCHAR(20),
    email VARCHAR(100),
    telefono VARCHAR(20),
    direccion TEXT,
    ciudad VARCHAR(100),
    pais VARCHAR(100) DEFAULT 'Colombia',
    tipo_persona ENUM('miembro', 'voluntario', 'beneficiario', 'donante') DEFAULT 'miembro',
    profesion VARCHAR(100),
    formacion TEXT,
    observaciones TEXT,
    foto VARCHAR(255),
    activo TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Usuarios
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    rol_id INT NOT NULL,
    persona_id INT NULL,
    activo TINYINT(1) DEFAULT 1,
    ultimo_login DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (rol_id) REFERENCES roles(id),
    FOREIGN KEY (persona_id) REFERENCES personas(id) ON DELETE SET NULL
);

-- Proyectos
CREATE TABLE IF NOT EXISTS proyectos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(200) NOT NULL,
    descripcion TEXT,
    donors TEXT,
    presupuesto DECIMAL(15,2) DEFAULT 0,
    fondos DECIMAL(15,2) DEFAULT 0,
    fecha_inicio DATE NOT NULL,
    fecha_fin DATE NOT NULL,
    estado ENUM('planificacion', 'activo', 'pausado', 'completado', 'cancelado') DEFAULT 'planificacion',
    responsable_id INT,
    objetivos TEXT,
    resultados TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (responsable_id) REFERENCES personas(id) ON DELETE SET NULL
);

-- Programas
CREATE TABLE IF NOT EXISTS programas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(200) NOT NULL,
    descripcion TEXT,
    objetivo_general TEXT,
    poblacion_objetivo TEXT,
    fecha_inicio DATE,
    fecha_fin DATE,
    presupuesto DECIMAL(15,2),
    estado ENUM('planificacion', 'activo', 'completado', 'cancelado') DEFAULT 'planificacion',
    responsable_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (responsable_id) REFERENCES personas(id) ON DELETE SET NULL
);

-- Donantes
CREATE TABLE IF NOT EXISTS donantes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipo_donante ENUM('individual', 'empresa', 'ong', 'gobierno', 'otro') NOT NULL,
    nombres VARCHAR(100),
    razon_social VARCHAR(200),
    nit VARCHAR(50),
    tipo_documento VARCHAR(20),
    numero_documento VARCHAR(50),
    email VARCHAR(100),
    telefono VARCHAR(20),
    direccion TEXT,
    ciudad VARCHAR(100),
    pais VARCHAR(100),
    contacto_nombre VARCHAR(100),
    contacto_email VARCHAR(100),
    contacto_telefono VARCHAR(20),
    frecuencia_donacion ENUM('unica', 'mensual', 'trimestral', 'semestral', 'anual') DEFAULT 'unica',
    activo TINYINT(1) DEFAULT 1,
    observaciones TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Beneficiarios
CREATE TABLE IF NOT EXISTS beneficiarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    persona_id INT,
    nombres VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    tipo_documento VARCHAR(20),
    numero_documento VARCHAR(50),
    fecha_nacimiento DATE,
    genero VARCHAR(20),
    email VARCHAR(100),
    telefono VARCHAR(20),
    direccion TEXT,
    barrio VARCHAR(100),
    ciudad VARCHAR(100),
    tipo_beneficiario ENUM('nino', 'adolescente', 'adulto', 'adulto_mayor', 'familia', 'otro') DEFAULT 'otro',
    condicion_especial TEXT,
    ingresos_familiar DECIMAL(12,2),
    num_integrantes_familia INT DEFAULT 1,
    programa_id INT,
    fecha_ingreso DATE NOT NULL,
    estado ENUM('activo', 'inactivo', 'egresado') DEFAULT 'activo',
    fecha_egreso DATE,
    observaciones TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (persona_id) REFERENCES personas(id) ON DELETE SET NULL,
    FOREIGN KEY (programa_id) REFERENCES programas(id) ON DELETE SET NULL
);

-- Voluntarios
CREATE TABLE IF NOT EXISTS voluntarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    persona_id INT,
    nombres VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    tipo_documento VARCHAR(20),
    numero_documento VARCHAR(50),
    email VARCHAR(100),
    telefono VARCHAR(20),
    fecha_nacimiento DATE,
    profesion VARCHAR(100),
    disponibilidad TEXT,
    habilidades TEXT,
    experiencia TEXT,
    horas_mes INT DEFAULT 0,
    fecha_ingreso DATE NOT NULL,
    estado ENUM('activo', 'inactivo', 'egresado') DEFAULT 'activo',
    motivo_egreso TEXT,
    observaciones TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (persona_id) REFERENCES personas(id) ON DELETE SET NULL
);

-- Inventario
CREATE TABLE IF NOT EXISTS inventario (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(200) NOT NULL,
    descripcion TEXT,
    categoria_id INT NOT NULL,
    codigo VARCHAR(50) UNIQUE,
    unidad_medida VARCHAR(20) DEFAULT 'und',
    cantidad_minima INT DEFAULT 0,
    cantidad_actual INT DEFAULT 0,
    ubicacion VARCHAR(100),
    estado ENUM('disponible', 'en_uso', 'dañado', 'baja') DEFAULT 'disponible',
    fecha_adquisicion DATE,
    costo_unitario DECIMAL(10,2),
    proveedor VARCHAR(200),
    observaciones TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias_inventario(id)
);

-- Actividades
CREATE TABLE IF NOT EXISTS actividades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    proyecto_id INT NOT NULL,
    nombre VARCHAR(200) NOT NULL,
    descripcion TEXT,
    fecha DATE NOT NULL,
    hora TIME NOT NULL,
    duracion_minutos INT DEFAULT 60,
    lugar VARCHAR(200),
    tipo ENUM('reunion', 'capacitacion', 'evento', 'visita', 'otro') DEFAULT 'otro',
    responsable_id INT NOT NULL,
    estado ENUM('programada', 'en_progreso', 'completada', 'cancelada') DEFAULT 'programada',
    observaciones TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (proyecto_id) REFERENCES proyectos(id) ON DELETE CASCADE,
    FOREIGN KEY (responsable_id) REFERENCES personas(id)
);

-- Participantes
CREATE TABLE IF NOT EXISTS participantes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombres VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    telefono VARCHAR(20),
    organizacion VARCHAR(200),
    observaciones TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS participacion (
    id INT AUTO_INCREMENT PRIMARY KEY,
    participante_id INT NOT NULL,
    actividad_id INT NOT NULL,
    asistio TINYINT(1) DEFAULT 0,
    observaciones TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (participante_id) REFERENCES participantes(id) ON DELETE CASCADE,
    FOREIGN KEY (actividad_id) REFERENCES actividades(id) ON DELETE CASCADE,
    UNIQUE KEY unique_participacion (participante_id, actividad_id)
);

-- Donaciones
CREATE TABLE IF NOT EXISTS donaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    donante_id INT NOT NULL,
    tipo ENUM('monetaria', 'especie', 'servicio') NOT NULL,
    monto DECIMAL(12,2),
    descripcion TEXT,
    fecha DATE NOT NULL,
    metodo_pago ENUM('efectivo', 'transferencia', 'cheque', 'tarjeta', 'otro') DEFAULT 'efectivo',
    referencia VARCHAR(100),
    proyecto_id INT,
    programa_id INT,
    comprobante VARCHAR(255),
    estado ENUM('pendiente', 'confirmada', 'cancelada') DEFAULT 'pendiente',
    observacion TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (donante_id) REFERENCES donantes(id),
    FOREIGN KEY (proyecto_id) REFERENCES proyectos(id) ON DELETE SET NULL,
    FOREIGN KEY (programa_id) REFERENCES programas(id) ON DELETE SET NULL
);

-- Transacciones
CREATE TABLE IF NOT EXISTS transacciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipo ENUM('ingreso', 'gasto') NOT NULL,
    categoria_id INT NOT NULL,
    monto DECIMAL(12,2) NOT NULL,
    descripcion TEXT,
    fecha DATE NOT NULL,
    metodo_pago ENUM('efectivo', 'transferencia', 'cheque', 'tarjeta', 'otro') DEFAULT 'efectivo',
    referencia VARCHAR(100),
    proyecto_id INT,
    programa_id INT,
    donacion_id INT,
    beneficiario_id INT,
    proveedor_beneficiario VARCHAR(200),
    documento_adjunto VARCHAR(255),
    estado ENUM('pendiente', 'aprobado', 'rechazado', 'cancelado') DEFAULT 'aprobado',
    usuario_aprueba_id INT,
    fecha_aprobacion DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias_contables(id),
    FOREIGN KEY (proyecto_id) REFERENCES proyectos(id) ON DELETE SET NULL,
    FOREIGN KEY (programa_id) REFERENCES programas(id) ON DELETE SET NULL,
    FOREIGN KEY (donacion_id) REFERENCES donaciones(id) ON DELETE SET NULL,
    FOREIGN KEY (beneficiario_id) REFERENCES beneficiarios(id) ON DELETE SET NULL,
    FOREIGN KEY (usuario_aprueba_id) REFERENCES usuarios(id) ON DELETE SET NULL
);

-- Presupuestos
CREATE TABLE IF NOT EXISTS presupuestos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    proyecto_id INT,
    programa_id INT,
    año INT NOT NULL,
    mes INT,
    categoria_id INT NOT NULL,
    monto_presupuestado DECIMAL(12,2) NOT NULL,
    monto_ejecutado DECIMAL(12,2) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (proyecto_id) REFERENCES proyectos(id) ON DELETE CASCADE,
    FOREIGN KEY (programa_id) REFERENCES programas(id) ON DELETE CASCADE,
    FOREIGN KEY (categoria_id) REFERENCES categorias_contables(id)
);

-- Movimientos inventario
CREATE TABLE IF NOT EXISTS movimientos_inventario (
    id INT AUTO_INCREMENT PRIMARY KEY,
    inventario_id INT NOT NULL,
    tipo ENUM('entrada', 'salida', 'ajuste') NOT NULL,
    cantidad INT NOT NULL,
    motivo TEXT,
    proyecto_id INT,
    beneficiario_id INT,
    usuario_id INT NOT NULL,
    fecha DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (inventario_id) REFERENCES inventario(id) ON DELETE CASCADE,
    FOREIGN KEY (proyecto_id) REFERENCES proyectos(id) ON DELETE SET NULL,
    FOREIGN KEY (beneficiario_id) REFERENCES beneficiarios(id) ON DELETE SET NULL,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- Horas voluntarios
CREATE TABLE IF NOT EXISTS horas_voluntarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    voluntario_id INT NOT NULL,
    proyecto_id INT,
    actividad VARCHAR(200),
    horas DECIMAL(5,2) NOT NULL,
    fecha DATE NOT NULL,
    descripcion TEXT,
    usuario_registra_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (voluntario_id) REFERENCES voluntarios(id) ON DELETE CASCADE,
    FOREIGN KEY (proyecto_id) REFERENCES proyectos(id) ON DELETE SET NULL,
    FOREIGN KEY (usuario_registra_id) REFERENCES usuarios(id)
);

-- Eventos
CREATE TABLE IF NOT EXISTS eventos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    descripcion TEXT,
    fecha_inicio DATETIME NOT NULL,
    fecha_fin DATETIME NOT NULL,
    tipo ENUM('reunion', 'evento', 'capacitacion', 'recordatorio', 'otro') DEFAULT 'evento',
    lugar VARCHAR(200),
    proyecto_id INT,
    programa_id INT,
    actividad_id INT,
    color VARCHAR(7) DEFAULT '#3498db',
    recordatorio ENUM('sin_recordatorio', '15_min', '1_hora', '1_dia', '1_semana') DEFAULT 'sin_recordatorio',
    responsable_id INT,
    creado_por_id INT NOT NULL,
    estado ENUM('programado', 'realizado', 'cancelado') DEFAULT 'programado',
    observaciones TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (proyecto_id) REFERENCES proyectos(id) ON DELETE SET NULL,
    FOREIGN KEY (programa_id) REFERENCES programas(id) ON DELETE SET NULL,
    FOREIGN KEY (actividad_id) REFERENCES actividades(id) ON DELETE SET NULL,
    FOREIGN KEY (responsable_id) REFERENCES personas(id) ON DELETE SET NULL,
    FOREIGN KEY (creado_por_id) REFERENCES usuarios(id)
);

CREATE TABLE IF NOT EXISTS evento_participantes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    evento_id INT NOT NULL,
    persona_id INT,
    voluntario_id INT,
    beneficiario_id INT,
    confirmado TINYINT(1) DEFAULT 0,
    asistio TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (evento_id) REFERENCES eventos(id) ON DELETE CASCADE,
    FOREIGN KEY (persona_id) REFERENCES personas(id) ON DELETE SET NULL,
    FOREIGN KEY (voluntario_id) REFERENCES voluntarios(id) ON DELETE SET NULL,
    FOREIGN KEY (beneficiario_id) REFERENCES beneficiarios(id) ON DELETE SET NULL
);

-- Auditoría
CREATE TABLE IF NOT EXISTS auditoria (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    accion VARCHAR(50) NOT NULL,
    tabla_afectada VARCHAR(50) NOT NULL,
    registro_id INT,
    datos_anteriores TEXT,
    datos_nuevos TEXT,
    ip VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- Configuración
CREATE TABLE IF NOT EXISTS configuracion (
    id INT AUTO_INCREMENT PRIMARY KEY,
    clave VARCHAR(50) UNIQUE NOT NULL,
    valor TEXT,
    descripcion VARCHAR(200),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ============================================================
-- DATOS INICIALES
-- ============================================================

INSERT INTO roles (nombre, descripcion) VALUES 
('Administrador', 'Acceso completo al sistema'),
('Coordinador', 'Gestión de proyectos y reportes'),
('Operador', 'Registro de actividades y participantes'),
('Usuario', 'Solo acceso a consultas');

INSERT INTO permisos (nombre, modulo, descripcion) VALUES 
('ver_dashboard', 'dashboard', 'Ver panel de control'),
('gestionar_usuarios', 'usuarios', 'Administrar usuarios'),
('gestionar_proyectos', 'proyectos', 'Gestionar proyectos'),
('gestionar_actividades', 'actividades', 'Gestionar actividades'),
('gestionar_beneficiarios', 'beneficiarios', 'Gestionar beneficiarios'),
('gestionar_donantes', 'donantes', 'Gestionar donantes'),
('gestionar_donaciones', 'donaciones', 'Gestionar donaciones'),
('gestionar_finanzas', 'finanzas', 'Gestión contable'),
('gestionar_inventario', 'inventario', 'Administración de inventario'),
('gestionar_voluntarios', 'voluntarios', 'Gestionar voluntarios'),
('gestionar_calendario', 'calendario', 'Administrar calendario'),
('gestionar_personas', 'personas', 'Gestionar personas'),
('generar_reportes', 'reportes', 'Generar informes');

INSERT INTO rol_permisos (rol_id, permiso_id) SELECT 1, id FROM permisos;

INSERT INTO categorias_contables (nombre, tipo, naturaleza) VALUES 
('Donaciones', 'ingreso', 'operacional'),
('Subvenciones', 'ingreso', 'operacional'),
('Otros Ingresos', 'ingreso', 'no_operacional'),
('Personal', 'gasto', 'operacional'),
('Materiales', 'gasto', 'operacional'),
('Servicios', 'gasto', 'operacional'),
('Transporte', 'gasto', 'operacional'),
('Infraestructura', 'gasto', 'no_operacional'),
('Otros Gastos', 'gasto', 'no_operacional');

INSERT INTO categorias_inventario (nombre, descripcion) VALUES 
('Tecnología', 'Equipos y dispositivos electrónicos'),
('Muebles', 'Mobiliario y equipamiento'),
('Papelería', 'Suministros de oficina'),
('Materiales Didácticos', 'Recursos para capacitación'),
('Alimentos', 'Insumos alimentarios'),
('Medicamentos', 'Materiales médicos'),
('Ropa', 'Vestimenta y textiles'),
('Otros', 'Otros materiales');

-- Usuario admin: admin / admin123
INSERT INTO usuarios (username, password, email, rol_id, activo) VALUES 
('admin', '$2y$10$l.vXGqbiXowkQ4Aoa4CHnOZScZrLUjcKQiKB6BdjzOII9b3Bkncpa', 'admin@ong.local', 1, 1);

INSERT INTO configuracion (clave, valor, descripcion) VALUES 
('nombre_organizacion', 'ONG Gestión', 'Nombre de la organización'),
('moneda', 'COP', 'Moneda predeterminada'),
('simbolo_moneda', '$', 'Símbolo de moneda'),
('pais', 'Colombia', 'País de operación'),
('iva', '19', 'Porcentaje de IVA');
