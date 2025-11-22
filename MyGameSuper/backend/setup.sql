-- setup.sql - Script de criação do banco para MyGameSuper
-- Execute no phpMyAdmin ou via linha de comando MySQL.

CREATE DATABASE IF NOT EXISTS mygamesuper CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE mygamesuper;

-- Tabela de contatos
CREATE TABLE IF NOT EXISTS contato (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL,
  telefone VARCHAR(40) NULL,
  mensagem TEXT NOT NULL,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX (email)
) ENGINE=InnoDB;

-- Tabela de jogos (tier list)
CREATE TABLE IF NOT EXISTS tierlist (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(140) NOT NULL,
  descricao VARCHAR(300) NOT NULL,
  imagem VARCHAR(255) NULL,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Inserts de exemplo (edite conforme desejar)
INSERT INTO tierlist (titulo, descricao, imagem) VALUES
('Elden Ring', 'RPG de mundo aberto desafiador e premiado.', 'eldenring.jpg'),
('Hades', 'Roguelike rápido com narrativa dinâmica.', 'hades.jpg'),
('Stardew Valley', 'Simulador de fazenda relaxante com muita profundidade.', 'stardew.jpg');

-- Exemplo de contato de teste
INSERT INTO contato (nome, email, telefone, mensagem) VALUES
('Teste', 'teste@example.com', '11999990000', 'Primeiro contato de exemplo.');
