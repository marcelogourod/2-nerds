"""
RSS Feed Collector
Coleta notícias de fontes RSS
"""

import hashlib
import feedparser
from datetime import datetime
from typing import List, Dict
from loguru import logger

import sys
sys.path.append('../../')

from database import get_active_sources, create_news_item, log_pipeline
from config import PIPELINE_CONFIG, CATEGORIES


class RSSCollector:
    """Coletor de feeds RSS"""
    
    def __init__(self):
        self.max_items_per_source = PIPELINE_CONFIG['max_items_per_source']
    
    def collect_all(self) -> int:
        """Coleta de todas as fontes ativas"""
        sources = get_active_sources()
        total_collected = 0
        
        logger.info(f"Iniciando coleta de {len(sources)} fontes RSS")
        
        for source in sources:
            if source['type'] == 'rss':
                try:
                    count = self.collect_from_source(source)
                    total_collected += count
                    logger.info(f"✓ {source['name']}: {count} itens coletados")
                except Exception as e:
                    logger.error(f"✗ {source['name']}: {str(e)}")
                    log_pipeline(
                        stage='collect',
                        level='error',
                        message=f"Erro ao coletar {source['name']}: {str(e)}",
                        context_json=str({'source_id': source['id']})
                    )
        
        logger.info(f"Coleta finalizada: {total_collected} novos itens")
        log_pipeline(
            stage='collect',
            level='info',
            message=f"Coleta finalizada: {total_collected} novos itens"
        )
        
        return total_collected
    
    def collect_from_source(self, source: Dict) -> int:
        """Coleta de uma fonte específica"""
        feed = feedparser.parse(source['url'])
        
        if feed.bozo:
            raise Exception(f"Feed inválido: {feed.bozo_exception}")
        
        collected = 0
        entries = feed.entries[:self.max_items_per_source]
        
        for entry in entries:
            try:
                # Extrair dados
                title = entry.get('title', '').strip()
                url = entry.get('link', '').strip()
                
                if not title or not url:
                    continue
                
                # Gerar fingerprint único
                fingerprint = self._generate_fingerprint(url, title)
                
                # Extrair excerpt
                excerpt = entry.get('summary', '') or entry.get('description', '')
                excerpt = self._clean_html(excerpt)[:500]
                
                # Data de publicação
                published_at = None
                if 'published_parsed' in entry and entry.published_parsed:
                    published_at = datetime(*entry.published_parsed[:6]).strftime('%Y-%m-%d %H:%M:%S')
                
                # Inferir tema
                theme = self._infer_theme(title, excerpt)
                
                # Salvar no banco
                item_id = create_news_item(
                    source_id=source['id'],
                    title=title,
                    url=url,
                    fingerprint=fingerprint,
                    excerpt=excerpt,
                    published_at=published_at,
                    theme=theme,
                    raw_data={'entry': str(entry)[:1000]}
                )
                
                if item_id > 0:
                    collected += 1
                    
            except Exception as e:
                logger.warning(f"Erro ao processar item: {str(e)}")
                continue
        
        return collected
    
    def _generate_fingerprint(self, url: str, title: str) -> str:
        """Gera um hash único para a notícia"""
        content = f"{url}|{title}".lower()
        return hashlib.sha256(content.encode()).hexdigest()
    
    def _clean_html(self, text: str) -> str:
        """Remove tags HTML básicas"""
        import re
        text = re.sub(r'<[^>]+>', '', text)
        text = re.sub(r'\s+', ' ', text)
        return text.strip()
    
    def _infer_theme(self, title: str, excerpt: str) -> str:
        """Infere o tema baseado no conteúdo"""
        text = (title + ' ' + excerpt).lower()
        
        theme_scores = {}
        for theme, keywords in CATEGORIES.items():
            score = sum(1 for keyword in keywords if keyword in text)
            if score > 0:
                theme_scores[theme] = score
        
        if theme_scores:
            return max(theme_scores, key=theme_scores.get)
        
        return 'geral'


def main():
    """Executar coleta"""
    collector = RSSCollector()
    total = collector.collect_all()
    print(f"Coletados {total} novos itens")


if __name__ == '__main__':
    main()
