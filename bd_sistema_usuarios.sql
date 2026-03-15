USE bd_sistema_usuarios;

DROP TABLE IF EXISTS usuarios;

CREATE TABLE usuarios (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    correo VARCHAR(255) NOT NULL UNIQUE,
    nombre_usuario VARCHAR(100) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

select*from usuarios