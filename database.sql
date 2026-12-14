-- Importar con la base de datos ya seleccionada
CREATE TABLE IF NOT EXISTS roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    descripcion VARCHAR(50) NOT NULL,
    estatus TINYINT NOT NULL            -- 1 = administrador, 2 = usuario estándar
) DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO roles (id, descripcion, estatus) VALUES
    (1, 'Administrador', 1),
    (2, 'Usuario', 2);

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,     -- hash bcrypt
    id_rol INT NOT NULL DEFAULT 2,
    estatus TINYINT NOT NULL DEFAULT 1, -- 1 = activo, 0 = restringido
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_rol) REFERENCES roles(id)
) DEFAULT CHARSET=utf8mb4;

-- Para hacerte administrador (primero regístrate en la página):
-- UPDATE usuarios SET id_rol = 1 WHERE correo = 'tu_correo';
