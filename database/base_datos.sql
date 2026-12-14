CREATE DATABASE IF NOT EXISTS plan_mejora_adso CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE plan_mejora_adso;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(60) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
);

-- Usuario: admin@sena.edu.co | Clave: 123456
INSERT IGNORE INTO usuarios (usuario, password_hash) VALUES
('admin@sena.edu.co', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

CREATE TABLE IF NOT EXISTS aprendices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    documento VARCHAR(30) NOT NULL UNIQUE,
    nombre VARCHAR(120) NOT NULL,
    correo VARCHAR(120) NOT NULL,
    programa VARCHAR(100) NOT NULL,
    estado ENUM('Activo', 'Inactivo') NOT NULL DEFAULT 'Activo'
);

INSERT IGNORE INTO aprendices (documento, nombre, correo, programa, estado) VALUES
('1001234567', 'Laura Méndez', 'laura@email.com', 'ADSO', 'Activo'),
('1002345678', 'Carlos Pérez', 'carlos@email.com', 'ADSO', 'Activo'),
('1003456789', 'Diana Ruiz', 'diana@email.com', 'ADSO', 'Inactivo');
