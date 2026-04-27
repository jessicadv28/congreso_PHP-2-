-- Creamos la base de datos si es que aún no existe
CREATE DATABASE IF NOT EXISTS congreso_db;
USE congreso_db;

-- 1. Tabla para registrar a los Asistentes y Ponentes
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL UNIQUE,
    telefono VARCHAR(15),
    institucion VARCHAR(100),
    tipo_registro ENUM('participante', 'ponente') NOT NULL,
    tipo_ponencia ENUM('ponencia', 'memoria', 'ninguno') DEFAULT 'ninguno',
    archivo_ruta VARCHAR(255),
    monto_pago DECIMAL(10,2),
    pagado TINYINT(1) DEFAULT 0,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Tabla para los Administradores del sistema
CREATE TABLE administradores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- 3. Insertamos un usuario administrador por defecto para que puedas iniciar sesión
-- Usuario: admin
-- Contraseña: admin123
INSERT INTO administradores (usuario, password) VALUES ('admin', 'admin123');