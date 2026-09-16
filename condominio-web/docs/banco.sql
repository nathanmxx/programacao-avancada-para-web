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
    CONSTRAINT fk_morador_apartamento FOREIGN KEY (idApartamento) REFERENCES apartamentos(idApartamento) ON DELETE RESTRICT
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS veiculos (
    idVeiculo INT AUTO_INCREMENT PRIMARY KEY,
    placa VARCHAR(10) NOT NULL UNIQUE,
    modelo VARCHAR(100) NOT NULL,
    cor VARCHAR(50) NOT NULL,
    idMorador INT NOT NULL,
    CONSTRAINT fk_veiculo_morador FOREIGN KEY (idMorador) REFERENCES moradores(idMorador) ON DELETE CASCADE
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS areas_comuns (
    idArea INT AUTO_INCREMENT PRIMARY KEY,
    nomeArea VARCHAR(100) NOT NULL UNIQUE,
    capacidade INT NOT NULL,
    descricao VARCHAR(255)
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS reservas (
    idReserva INT AUTO_INCREMENT PRIMARY KEY,
    dataReserva DATE NOT NULL,
    horarioInicio TIME NOT NULL,
    horarioFim TIME NOT NULL,
    idMorador INT NOT NULL,
    idArea INT NOT NULL,
    CONSTRAINT fk_reserva_morador FOREIGN KEY (idMorador) REFERENCES moradores(idMorador) ON DELETE CASCADE,
    CONSTRAINT fk_reserva_area FOREIGN KEY (idArea) REFERENCES areas_comuns(idArea) ON DELETE CASCADE
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS ocorrencias (
    idOcorrencia INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    descricao TEXT NOT NULL,
    dataOcorrencia DATE NOT NULL,
    status VARCHAR(50) DEFAULT 'aberta',
    idMorador INT NOT NULL,
    CONSTRAINT fk_ocorrencia_morador FOREIGN KEY (idMorador) REFERENCES moradores(idMorador) ON DELETE CASCADE
) ENGINE = InnoDB;

INSERT INTO apartamentos (numero, bloco, andar, area) VALUES
('101', 'A', 1, 65.00),
('202', 'A', 2, 80.00),
('301', 'B', 3, 90.00);

INSERT INTO moradores (nomeMorador, cpf, email, telefone, idApartamento) VALUES
('João Silva', '123.456.789-00', 'joao@email.com', '(11) 99999-0001', 1),
('Maria Santos', '987.654.321-00', 'maria@email.com', '(11) 99999-0002', 2);

INSERT INTO veiculos (placa, modelo, cor, idMorador) VALUES
('ABC-1234', 'Honda Civic', 'Prata', 1),
('XYZ-5678', 'Toyota Corolla', 'Branco', 2);

INSERT INTO areas_comuns (nomeArea, capacidade, descricao) VALUES
('Salão de Festas', 100, 'Salão com cozinha e área de dança'),
('Piscina', 30, 'Piscina adulto e infantil'),
('Churrasqueira', 20, 'Área gourmet com churrasqueira');

INSERT INTO reservas (dataReserva, horarioInicio, horarioFim, idMorador, idArea) VALUES
('2026-06-10', '18:00:00', '23:00:00', 1, 1),
('2026-06-15', '10:00:00', '16:00:00', 2, 2);

INSERT INTO ocorrencias (titulo, descricao, dataOcorrencia, status, idMorador) VALUES
('Barulho excessivo', 'Vizinho fazendo barulho após as 22h', '2026-05-20', 'aberta', 1),
('Lâmpada queimada', 'Lâmpada do corredor do 2º andar queimada', '2026-05-22', 'em andamento', 2);
