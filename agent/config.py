"""
2 Nerds Agent - Configuration
MVP 2026
"""

import os
from pathlib import Path
from dotenv import load_dotenv

# Load environment variables
load_dotenv()

# Paths
BASE_DIR = Path(__file__).parent.parent
AGENT_DIR = BASE_DIR / "agent"
ASSETS_DIR = BASE_DIR / "assets"
IMAGES_DIR = ASSETS_DIR / "images"
VIDEOS_DIR = ASSETS_DIR / "videos"
TEMPLATES_DIR = ASSETS_DIR / "templates"
LOGS_DIR = AGENT_DIR / "logs"

# Ensure directories exist
for dir_path in [IMAGES_DIR, VIDEOS_DIR, TEMPLATES_DIR, LOGS_DIR]:
    dir_path.mkdir(parents=True, exist_ok=True)

# Database
DB_CONFIG = {
    'host': os.getenv('DB_HOST', 'localhost'),
    'port': int(os.getenv('DB_PORT', 3306)),
    'user': os.getenv('DB_USER', 'root'),
    'password': os.getenv('DB_PASS', ''),
    'database': os.getenv('DB_NAME', 'nerds_portal'),
    'charset': 'utf8mb4'
}

# Redis (task queue)
REDIS_URL = os.getenv('REDIS_URL', 'redis://localhost:6379/0')

# Blog API
BLOG_API_URL = os.getenv('BLOG_API_URL', 'http://localhost:8000/api/agent/posts')
BLOG_API_KEY = os.getenv('AGENT_API_KEY', 'agent-secret-key-change-me')

# AI APIs
OPENAI_API_KEY = os.getenv('OPENAI_API_KEY', '')
ANTHROPIC_API_KEY = os.getenv('ANTHROPIC_API_KEY', '')

# Social Media APIs
INSTAGRAM_ACCESS_TOKEN = os.getenv('IG_ACCESS_TOKEN', '')
INSTAGRAM_ACCOUNT_ID = os.getenv('IG_ACCOUNT_ID', '')
YOUTUBE_API_KEY = os.getenv('YT_API_KEY', '')
YOUTUBE_CHANNEL_ID = os.getenv('YT_CHANNEL_ID', '')

# Pipeline settings
PIPELINE_CONFIG = {
    # Coleta
    'fetch_interval_minutes': 30,
    'max_items_per_source': 50,
    
    # Clustering
    'similarity_threshold': 0.75,
    'min_sources_for_event': 1,
    
    # Validação
    'tier1_sources': [
        'IGN', 'GameSpot', 'Polygon', 'Kotaku', 'The Verge',
        'Crunchyroll', 'Anime News Network', 'ComicBook.com'
    ],
    'rumor_keywords': [
        'rumor', 'leak', 'suposto', 'allegedly', 'supposed',
        'unconfirmed', 'não confirmado', 'vazou'
    ],
    'sensitive_keywords': [
        'morte', 'death', 'acusação', 'accused', 'arrest',
        'crime', 'sexual', 'assault'
    ],
    'min_confidence_auto_publish': 0.7,
    
    # Geração
    'ai_model': os.getenv('AI_MODEL', 'gpt-4-turbo-preview'),
    'max_tokens': 2000,
    'temperature': 0.7,
    
    # Mídia
    'carousel_slides': 6,
    'short_duration_seconds': 45,
    'video_resolution': (1080, 1920),  # 9:16 vertical
    'video_fps': 30,
    
    # Publicação
    'auto_publish_blog': True,
    'auto_publish_instagram': False,  # MVP: manual review first
    'auto_publish_youtube': False,    # MVP: manual review first
}

# Logging
LOG_LEVEL = os.getenv('LOG_LEVEL', 'INFO')
LOG_FORMAT = "<green>{time:YYYY-MM-DD HH:mm:ss}</green> | <level>{level: <8}</level> | <cyan>{name}</cyan>:<cyan>{function}</cyan> - <level>{message}</level>"

# Categories mapping
CATEGORIES = {
    'filmes': ['movie', 'film', 'cinema', 'trailer', 'filme'],
    'games': ['game', 'gaming', 'videogame', 'jogo', 'patch'],
    'animes': ['anime', 'manga', 'otaku', 'temporada'],
    'hqs': ['comic', 'hq', 'marvel', 'dc', 'quadrinho']
}

# Default confidence levels
CONFIDENCE_LEVELS = {
    'confirmed': 'confirmed',
    'rumor': 'rumor',
    'unverified': 'unverified'
}
