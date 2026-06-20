CREATE DATABASE IF NOT EXISTS smart_wash CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE smart_wash;

CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

INSERT INTO roles (nombre) VALUES ('Gerente'), ('Administrador'), ('Asistente');

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role_id INT,
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Contraseñas profesionales seguras correspondientes a: Gerente#2026*W, Admin#2026*W, Asistente#2026*W
INSERT INTO usuarios (nombre, email, password, role_id) VALUES 
('Yoko Gerente', 'gerente@smartwash.com', 'Gerente#2026*W', 1),
('Elisabeth Administradora', 'admin@smartwash.com', 'Admin#2026*W', 2),
('William Asistente', 'asistente@smartwash.com', 'Asistente#2026*W', 3);

CREATE TABLE paquetes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente VARCHAR(150) NOT NULL,
    descripcion TEXT NOT NULL,
    peso_kg DECIMAL(5,2) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    color_colgador VARCHAR(50) NOT NULL,
    estado ENUM('Ingresado', 'Entregado') DEFAULT 'Ingresado',
    fecha_entrada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_salida DATETIME NULL,
    usuario_registro_id INT,
    FOREIGN KEY (usuario_registro_id) REFERENCES usuarios(id)
) ENGINE=InnoDB;