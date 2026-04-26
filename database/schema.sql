-- 2 Nerds Portal - Database Schema
-- MVP 2026: Portal Pop Culture + Agente Multicanal

-- ============================================================
-- PORTAL DATABASE
-- ============================================================

CREATE DATABASE IF NOT EXISTS nerds_portal 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE nerds_portal;

-- Categorias/Temas
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    icon VARCHAR(50),
    color VARCHAR(20),
    sort_order INT DEFAULT 0,
    enabled BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_enabled (enabled),
    INDEX idx_sort (sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tags rápidas
CREATE TABLE tags (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    type ENUM('content_type', 'franchise', 'platform', 'other') DEFAULT 'other',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_type (type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Posts do blog
CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    event_id INT,
    slug VARCHAR(255) NOT NULL UNIQUE,
    title VARCHAR(255) NOT NULL,
    tldr TEXT NOT NULL,
    status ENUM('draft', 'published', 'archived') DEFAULT 'draft',
    confidence_level ENUM('confirmed', 'rumor', 'unverified') DEFAULT 'unverified',
    why_matters TEXT,
    what_happened TEXT,
    confirmed_details TEXT,
    context_info TEXT,
    what_next TEXT,
    sources_json JSON,
    thumbnail VARCHAR(255),
    youtube_short_id VARCHAR(50),
    instagram_post_id VARCHAR(100),
    views_count INT DEFAULT 0,
    comments_count INT DEFAULT 0,
    published_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id),
    INDEX idx_status (status),
    INDEX idx_category (category_id),
    INDEX idx_published (published_at),
    INDEX idx_trending (published_at, views_count),
    FULLTEXT KEY ft_search (title, tldr, what_happened)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Relacionamento post <-> tags
CREATE TABLE post_tags (
    post_id INT NOT NULL,
    tag_id INT NOT NULL,
    PRIMARY KEY (post_id, tag_id),
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
    FOREIGN KEY (tag_id) REFERENCES tags(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Usuários admin
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'editor', 'viewer') DEFAULT 'viewer',
    enabled BOOLEAN DEFAULT TRUE,
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- AGENT DATABASE (pode ser mesmo banco)
-- ============================================================

-- Fontes RSS/APIs
CREATE TABLE sources (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    url VARCHAR(500) NOT NULL,
    type ENUM('rss', 'api', 'scrape') DEFAULT 'rss',
    theme ENUM('filmes', 'games', 'animes', 'hqs', 'geral') DEFAULT 'geral',
    tier INT DEFAULT 2 COMMENT '1=tier-1 (auto-publish), 2=normal, 3=questionável',
    enabled BOOLEAN DEFAULT TRUE,
    last_fetch TIMESTAMP NULL,
    last_success TIMESTAMP NULL,
    error_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_enabled (enabled),
    INDEX idx_theme (theme)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Notícias coletadas
CREATE TABLE news_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    source_id INT NOT NULL,
    title VARCHAR(500) NOT NULL,
    url VARCHAR(1000) NOT NULL,
    excerpt TEXT,
    published_at TIMESTAMP NULL,
    fingerprint VARCHAR(64) NOT NULL,
    theme VARCHAR(50),
    raw_data JSON,
    processed BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (source_id) REFERENCES sources(id),
    UNIQUE KEY unique_fingerprint (fingerprint),
    INDEX idx_processed (processed),
    INDEX idx_theme (theme),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Eventos (notícias clusterizadas)
CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    theme VARCHAR(50) NOT NULL,
    title VARCHAR(255) NOT NULL,
    tldr TEXT,
    summary TEXT,
    status ENUM('draft', 'ready', 'published', 'blocked') DEFAULT 'draft',
    confidence_score DECIMAL(3,2) DEFAULT 0.00,
    is_rumor BOOLEAN DEFAULT FALSE,
    is_sensitive BOOLEAN DEFAULT FALSE,
    sources_json JSON,
    news_items_ids JSON,
    entities_json JSON COMMENT 'entidades extraídas (nomes, franquias, etc)',
    generated_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_theme (theme),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Assets gerados (carrosséis, vídeos, thumbs)
CREATE TABLE assets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    type ENUM('carousel_image', 'short_video', 'thumbnail', 'audio', 'other') NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_size INT,
    metadata_json JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    INDEX idx_event (event_id),
    INDEX idx_type (type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Entregas/Publicações
CREATE TABLE deliveries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    channel ENUM('blog', 'instagram', 'youtube', 'tiktok') NOT NULL,
    status ENUM('pending', 'draft', 'published', 'error', 'skipped') DEFAULT 'pending',
    external_id VARCHAR(255),
    external_url VARCHAR(500),
    published_at TIMESTAMP NULL,
    error_message TEXT,
    retry_count INT DEFAULT 0,
    metadata_json JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    INDEX idx_status (status),
    INDEX idx_channel (channel),
    INDEX idx_event (event_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Logs do pipeline
CREATE TABLE pipeline_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    stage ENUM('collect', 'cluster', 'validate', 'generate', 'media', 'publish') NOT NULL,
    level ENUM('info', 'warning', 'error', 'critical') DEFAULT 'info',
    message TEXT NOT NULL,
    context_json JSON,
    event_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_stage (stage),
    INDEX idx_level (level),
    INDEX idx_created (created_at),
    INDEX idx_event (event_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- DADOS INICIAIS
-- ============================================================

-- Categorias padrão
INSERT INTO categories (slug, name, description, icon, color, sort_order) VALUES
('filmes', 'Filmes', 'Notícias de cinema, trailers e lançamentos', '🎬', '#e74c3c', 1),
('games', 'Games', 'Jogos, patches, lançamentos e e-sports', '🎮', '#3498db', 2),
('animes', 'Animes', 'Animes, mangás e cultura japonesa', '⚡', '#f39c12', 3),
('hqs', 'HQs', 'Quadrinhos, graphic novels e universos Marvel/DC', '💥', '#9b59b6', 4);

-- Tags iniciais
INSERT INTO tags (slug, name, type) VALUES
('trailer', 'Trailer', 'content_type'),
('lancamento', 'Lançamento', 'content_type'),
('patch', 'Patch/Update', 'content_type'),
('temporada', 'Nova Temporada', 'content_type'),
('marvel', 'Marvel', 'franchise'),
('dc', 'DC Comics', 'franchise'),
('star-wars', 'Star Wars', 'franchise'),
('nintendo', 'Nintendo', 'platform'),
('playstation', 'PlayStation', 'platform'),
('xbox', 'Xbox', 'platform'),
('netflix', 'Netflix', 'platform'),
('disney-plus', 'Disney+', 'platform');

-- Usuário admin padrão (senha: admin123 - MUDAR EM PRODUÇÃO!)
INSERT INTO users (username, email, password_hash, role) VALUES
('admin', 'admin@2nerds.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Fontes RSS iniciais (exemplos)
INSERT INTO sources (name, url, type, theme, tier) VALUES
('IGN Brasil', 'https://br.ign.com/feed.xml', 'rss', 'geral', 1),
('The Verge Gaming', 'https://www.theverge.com/games/rss/index.xml', 'rss', 'games', 2),
('Anime News Network', 'https://www.animenewsnetwork.com/rss.xml', 'rss', 'animes', 2),
('ComicBook.com', 'https://comicbook.com/rss.xml', 'rss', 'hqs', 2),
('Polygon', 'https://www.polygon.com/rss/index.xml', 'rss', 'games', 2);
