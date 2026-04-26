"""
Blog Publisher
Publica conteúdo no portal PHP via API
"""

import json
import requests
from typing import Dict, Optional
from loguru import logger

import sys
sys.path.append('../../')

from config import BLOG_API_URL, BLOG_API_KEY


class BlogPublisher:
    """Publicador para o blog"""
    
    def __init__(self):
        self.api_url = BLOG_API_URL
        self.api_key = BLOG_API_KEY
    
    def publish(self, event: Dict, content: Dict, auto_publish: bool = True) -> Optional[Dict]:
        """Publica um evento no blog"""
        
        # Preparar payload
        sources = json.loads(event.get('sources_json', '[]'))
        
        # Determinar confidence level
        if event['confidence_score'] >= 0.7 and not event.get('is_rumor'):
            confidence_level = 'confirmed'
        elif event.get('is_rumor'):
            confidence_level = 'rumor'
        else:
            confidence_level = 'unverified'
        
        payload = {
            'event_id': event['id'],
            'category': event['theme'],
            'title': event['title'],
            'tldr': event.get('tldr', ''),
            'confidence_level': confidence_level,
            'why_matters': content.get('why_matters', ''),
            'what_happened': content.get('what_happened', ''),
            'confirmed_details': content.get('confirmed_details', ''),
            'context_info': content.get('context_info', ''),
            'what_next': content.get('what_next', ''),
            'sources': sources,
            'tags': self._extract_tags(event, content),
            'auto_publish': auto_publish
        }
        
        # Headers
        headers = {
            'Content-Type': 'application/json',
            'X-Agent-API-Key': self.api_key
        }
        
        try:
            response = requests.post(
                self.api_url,
                json=payload,
                headers=headers,
                timeout=30
            )
            
            response.raise_for_status()
            result = response.json()
            
            logger.info(f"Post publicado: {result.get('url', 'N/A')}")
            
            return result
            
        except requests.exceptions.RequestException as e:
            logger.error(f"Erro ao publicar: {str(e)}")
            if hasattr(e, 'response') and e.response is not None:
                logger.error(f"Response: {e.response.text}")
            return None
    
    def _extract_tags(self, event: Dict, content: Dict) -> list:
        """Extrai tags relevantes"""
        tags = []
        
        # Tags baseadas no tema
        theme_tags = {
            'filmes': ['trailer', 'lancamento'],
            'games': ['patch', 'lancamento'],
            'animes': ['temporada', 'lancamento'],
            'hqs': ['lancamento']
        }
        
        if event['theme'] in theme_tags:
            tags.extend(theme_tags[event['theme']])
        
        # Tags de franquias (detectar em título)
        franchises = ['marvel', 'dc', 'star-wars', 'nintendo', 'playstation', 'xbox', 'netflix']
        title_lower = event['title'].lower()
        
        for franchise in franchises:
            if franchise.replace('-', ' ') in title_lower or franchise.replace('-', '') in title_lower:
                tags.append(franchise)
        
        return list(set(tags))[:5]  # Max 5 tags


def main():
    """Teste"""
    from database import get_events_by_status
    from generators.content_generator import ContentGenerator
    
    publisher = BlogPublisher()
    generator = ContentGenerator()
    
    # Pegar um evento ready
    events = get_events_by_status('ready', limit=1)
    
    if events:
        event = events[0]
        
        # Gerar conteúdo
        content = generator.generate_blog_post(event)
        
        if not content:
            content = generator.generate_fallback_content(event)
        
        # Publicar
        result = publisher.publish(event, content, auto_publish=False)
        
        if result:
            print(f"✓ Publicado: {result.get('url')}")
            print(f"  Status: {result.get('status')}")
        else:
            print("✗ Erro ao publicar")
    else:
        print("Nenhum evento ready encontrado")


if __name__ == '__main__':
    main()
