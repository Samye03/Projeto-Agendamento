-- Criar banco de dados
CREATE DATABASE IF NOT EXISTS projetoagen;
USE projetoagen;

-- Apagar tabelas antigas se existirem
DROP TABLE IF EXISTS reservas;
DROP TABLE IF EXISTS avisos;
DROP TABLE IF EXISTS areas;
DROP TABLE IF EXISTS users;

-- ======================
-- TABELA DE USUÁRIOS
-- ======================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    tipo ENUM('admin','user') DEFAULT 'user'
);

-- ======================
-- TABELA DE ÁREAS COMUNS
-- ======================
CREATE TABLE areas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome_area VARCHAR(100) NOT NULL
);

-- ======================
-- TABELA DE RESERVAS
-- ======================
CREATE TABLE reservas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    area_id INT NOT NULL,
    data_reserva DATE NOT NULL,
    hora_inicio TIME NOT NULL,
    hora_fim TIME NOT NULL,
    feedback TEXT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (area_id) REFERENCES areas(id) ON DELETE CASCADE
);

-- ======================
-- TABELA DE AVISOS
-- ======================
CREATE TABLE avisos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    mensagem TEXT NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ======================
-- USUÁRIOS INICIAIS
-- ======================
INSERT INTO users (nome, email, senha, tipo) VALUES
('Admin', 'admin@condominio.local', 'admin123', 'admin'),
('Samela', 'samela@condominio.local', 'samela123', 'user');

-- ======================
-- ÁREAS COMUNS
-- ======================
INSERT INTO areas (nome_area) VALUES
('Salão de Festas'),
('Churrasqueira'),
('Piscina');

