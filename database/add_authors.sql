-- Adicionar sistema de autores aos posts
-- 2 Nerds Portal

USE nerds_portal;

-- Criar tabela de autores
CREATE TABLE IF NOT EXISTS authors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    avatar VARCHAR(255),
    bio TEXT,
    twitter VARCHAR(100),
    instagram VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Adicionar coluna author_id na tabela posts (se não existir)
ALTER TABLE posts 
ADD COLUMN author_id INT DEFAULT NULL AFTER category_id,
ADD FOREIGN KEY (author_id) REFERENCES authors(id);

-- Inserir os dois autores: Leandro e Marcelo
INSERT INTO authors (name, avatar, bio, twitter, instagram) VALUES
('Leandro', 'leandro.png', 'Especialista em jogos e cultura geek. Gamer desde os 8 bits.', '@leandro2nerds', '@leandro2nerds'),
('Marcelo', 'marcelo.png', 'Apaixonado por filmes, animes e quadrinhos. Crítico pop culture.', '@marcelo2nerds', '@marcelo2nerds');

-- Atribuir autores aleatoriamente aos posts existentes
UPDATE posts SET author_id = 1 WHERE id % 2 = 1;
UPDATE posts SET author_id = 2 WHERE id % 2 = 0;
