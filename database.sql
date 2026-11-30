CREATE DATABASE IF NOT EXISTS conectasocial CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE conectasocial;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    tipo ENUM('voluntario', 'ong') NOT NULL,
    consentimento_lgpd TINYINT(1) NOT NULL DEFAULT 1,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE voluntarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    telefone VARCHAR(20) NOT NULL,
    cidade VARCHAR(100) NOT NULL,
    habilidade VARCHAR(100) NOT NULL,
    disponibilidade VARCHAR(50) NOT NULL,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

CREATE TABLE organizacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    cnpj VARCHAR(20) NOT NULL,
    area_atuacao VARCHAR(100) NOT NULL,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

CREATE TABLE acoes_sociais (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ong_id INT NOT NULL,
    titulo VARCHAR(150) NOT NULL,
    descricao TEXT NOT NULL,
    habilidade_requerida VARCHAR(100) NOT NULL,
    turno_requerido VARCHAR(50) NOT NULL,
    data_evento DATE NOT NULL,
    vagas INT NOT NULL,
    FOREIGN KEY (ong_id) REFERENCES organizacoes(id) ON DELETE CASCADE
);

CREATE TABLE inscricoes_compartilhadas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    acao_id INT NOT NULL,
    voluntario_id INT NOT NULL,
    ong_origem_id INT DEFAULT NULL,
    status ENUM('Pendente', 'Aprovado', 'Compartilhado') DEFAULT 'Pendente',
    data_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (acao_id) REFERENCES acoes_sociais(id) ON DELETE CASCADE,
    FOREIGN KEY (voluntario_id) REFERENCES voluntarios(id) ON DELETE CASCADE
);
