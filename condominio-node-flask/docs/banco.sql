CREATE DATABASE IF NOT EXISTS condominio_db;
USE condominio_db;

CREATE TABLE IF NOT EXISTS apartamentos (
    idApartamento INT AUTO_INCREMENT PRIMARY KEY,
    numero VARCHAR(10) NOT NULL UNIQUE,
    bloco VARCHAR(10) NOT NULL,
    andar INT NOT NULL,
    area DECIMAL(8,2) NOT NULL
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS moradores (
    idMorador INT AUTO_INCREMENT PRIMARY KEY,
    nomeMorador VARCHAR(150) NOT NULL,
    cpf VARCHAR(14) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    telefone VARCHAR(20),
    idApartamento INT NOT NULL,
    CONSTRAINT fk_morador_apartamento
        FOREIGN KEY (idApartamento) REFERENCES apartamentos(idApartamento)
        ON DELETE RESTRICT
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS veiculos (
    idVeiculo INT AUTO_INCREMENT PRIMARY KEY,
    placa VARCHAR(10) NOT NULL UNIQUE,
    modelo VARCHAR(100) NOT NULL,
    cor VARCHAR(50) NOT NULL,
    idMorador INT NOT NULL,
    CONSTRAINT fk_veiculo_morador
        FOREIGN KEY (idMorador) REFERENCES moradores(idMorador)
        ON DELETE RESTRICT
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS usuarios (
    idUsuario INT AUTO_INCREMENT PRIMARY KEY,
    nomeUsuario VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
) ENGINE = InnoDB;

INSERT IGNORE INTO apartamentos (numero, bloco, andar, area) VALUES
('101', 'A', 1, 65.00),
('202', 'A', 2, 80.00),
('301', 'B', 3, 90.00);

INSERT IGNORE INTO moradores (nomeMorador, cpf, email, telefone, idApartamento) VALUES
('Joao Silva', '123.456.789-00', 'joao@email.com', '(12) 99999-0001', 1),
('Maria Santos', '987.654.321-00', 'maria@email.com', '(12) 99999-0002', 2);

INSERT IGNORE INTO veiculos (placa, modelo, cor, idMorador) VALUES
('ABC-1234', 'Honda Civic', 'Prata', 1),
('XYZ-5678', 'Toyota Corolla', 'Branco', 2);

INSERT IGNORE INTO usuarios (nomeUsuario, email, senha) VALUES
('Administrador', 'admin@condominio.com', '$2b$12$9e0Pjo1YrW122XKx3xnhD.wnj2WnAOjiNMnHJWvwMR3uIpkcYbGKW');
