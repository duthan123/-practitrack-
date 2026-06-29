CREATE DATABASE IF NOT EXISTS practitrack_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE practitrack_db;

CREATE TABLE IF NOT EXISTS usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    correo VARCHAR(100) NOT NULL,
    clave VARCHAR(255) NOT NULL,
    rol VARCHAR(30) NOT NULL DEFAULT 'Estudiante',
    estado VARCHAR(20) NOT NULL DEFAULT 'Activo',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS empresas (
    id_empresa INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(200) NOT NULL,
    ruc VARCHAR(11) UNIQUE,
    rubro VARCHAR(150),
    direccion TEXT,
    telefono VARCHAR(20),
    correo VARCHAR(100),
    representante VARCHAR(150),
    estado VARCHAR(20) NOT NULL DEFAULT 'Activo',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS estudiantes (
    id_estudiante INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NULL,
    codigo VARCHAR(20) NOT NULL UNIQUE,
    nombres VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    dni VARCHAR(8) NOT NULL UNIQUE,
    carrera VARCHAR(100) NOT NULL,
    ciclo VARCHAR(10),
    telefono VARCHAR(20),
    correo VARCHAR(100),
    direccion TEXT,
    estado VARCHAR(20) NOT NULL DEFAULT 'Activo',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS supervisores (
    id_supervisor INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NULL,
    id_empresa INT NULL,
    cargo VARCHAR(100),
    telefono VARCHAR(20),
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE SET NULL,
    FOREIGN KEY (id_empresa) REFERENCES empresas(id_empresa) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS practicas (
    id_practica INT AUTO_INCREMENT PRIMARY KEY,
    id_estudiante INT NOT NULL,
    id_empresa INT NOT NULL,
    id_supervisor INT NULL,
    id_coordinador INT NULL,
    titulo_practica VARCHAR(250) NOT NULL,
    area_practica VARCHAR(150),
    modalidad VARCHAR(50),
    fecha_inicio DATE,
    fecha_fin DATE,
    horas_requeridas INT NOT NULL DEFAULT 0,
    horas_completadas INT NOT NULL DEFAULT 0,
    estado VARCHAR(30) NOT NULL DEFAULT 'Pendiente',
    descripcion TEXT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_estudiante) REFERENCES estudiantes(id_estudiante) ON DELETE CASCADE,
    FOREIGN KEY (id_empresa) REFERENCES empresas(id_empresa) ON DELETE CASCADE,
    FOREIGN KEY (id_supervisor) REFERENCES supervisores(id_supervisor) ON DELETE SET NULL,
    FOREIGN KEY (id_coordinador) REFERENCES usuarios(id_usuario) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS avances (
    id_avance INT AUTO_INCREMENT PRIMARY KEY,
    id_practica INT NOT NULL,
    semana INT NOT NULL,
    fecha DATE NOT NULL,
    descripcion TEXT,
    horas INT NOT NULL DEFAULT 0,
    observacion TEXT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_practica) REFERENCES practicas(id_practica) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS evaluaciones (
    id_evaluacion INT AUTO_INCREMENT PRIMARY KEY,
    id_practica INT NOT NULL,
    id_supervisor INT NULL,
    criterio VARCHAR(200),
    nota DECIMAL(4,2),
    observacion TEXT,
    fecha_evaluacion DATE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_practica) REFERENCES practicas(id_practica) ON DELETE CASCADE,
    FOREIGN KEY (id_supervisor) REFERENCES supervisores(id_supervisor) ON DELETE SET NULL
) ENGINE=InnoDB;
