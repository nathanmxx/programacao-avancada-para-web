USE condominio_db;

CREATE TABLE IF NOT EXISTS usuarios (
    idUsuario INT AUTO_INCREMENT PRIMARY KEY,
    nomeUsuario VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
) ENGINE = InnoDB;

INSERT IGNORE INTO usuarios (nomeUsuario, email, senha) VALUES
('Administrador', 'admin@condominio.com', '$2y$12$7vAP1UsBrOeDOSyfW6HW/ezRiE8jAr3JxyPjxcFIUVgpuDsKzv9AS');
