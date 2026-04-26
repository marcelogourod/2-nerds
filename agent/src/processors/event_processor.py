"""
Event Processor
Cluster notícias similares e valida para criar eventos
"""

import json
from typing import List, Dict, Set
from datetime import datetime, timedelta
from loguru import logger
from difflib import SequenceMatcher

import sys
sys.path.append('../../')

from database import (
    get_unprocessed_news_items, 
    mark_news_item_processed,
    create_event, 
    log_pipeline
)
from config import PIPELINE_CONFIG


class EventProcessor:
    """Processa notícias e cria eventos"""
    
    def __init__(self):
        self.similarity_threshold = PIPELINE_CONFIG['similarity_threshold']
        self.tier1_sources = PIPELINE_CONFIG['tier1_sources']
        self.rumor_keywords = PIPELINE_CONFIG['rumor_keywords']
        self.sensitive_keywords = PIPELINE_CONFIG['sensitive_keywords']
    
    def process_news_items(self) -> int:
        """Processa itens não processados"""
        items = get_unprocessed_news_items(limit=200)
        
        if not items:
            logger.info("Nenhum item para processar")
            return 0
        
        logger.info(f"Processando {len(items)} itens")
        
        # Agrupar por tema
        by_theme = {}
        for item in items:
            theme = item['theme'] or 'geral'
            if theme not in by_theme:
                by_theme[theme] = []
            by_theme[theme].append(item)
        
        events_created = 0
        
        # Processar cada tema
        for theme, theme_items in by_theme.items():
            clusters = self._cluster_items(theme_items)
            
            for cluster in clusters:
                try:
                    event_id = self._create_event_from_cluster(theme, cluster)
                    if event_id:
                        events_created += 1
                        # Marcar itens como processados
                        for item in cluster:
                            mark_news_item_processed(item['id'])
                except Exception as e:
                    logger.error(f"Erro ao criar evento: {str(e)}")
        
        logger.info(f"Criados {events_created} eventos")
        log_pipeline(
            stage='cluster',
            level='info',
            message=f"Processados {len(items)} itens, criados {events_created} eventos"
        )
        
        return events_created
    
    def _cluster_items(self, items: List[Dict]) -> List[List[Dict]]:
        """Agrupa itens similares"""
        clusters = []
        used_items: Set[int] = set()
        
        for i, item in enumerate(items):
            if item['id'] in used_items:
                continue
            
            cluster = [item]
            used_items.add(item['id'])
            
            # Procurar itens similares
            for j, other in enumerate(items[i+1:], start=i+1):
                if other['id'] in used_items:
                    continue
                
                similarity = self._calculate_similarity(item['title'], other['title'])
                
                if similarity >= self.similarity_threshold:
                    cluster.append(other)
                    used_items.add(other['id'])
            
            clusters.append(cluster)
        
        return clusters
    
    def _calculate_similarity(self, text1: str, text2: str) -> float:
        """Calcula similaridade entre dois textos"""
        return SequenceMatcher(None, text1.lower(), text2.lower()).ratio()
    
    def _create_event_from_cluster(self, theme: str, cluster: List[Dict]) -> int:
        """Cria um evento a partir de um cluster"""
        # Usar o título mais longo/completo
        title = max(cluster, key=lambda x: len(x['title']))['title']
        
        # Validar
        validation = self._validate_cluster(cluster)
        
        # Preparar dados
        sources = [{'name': item.get('source_name', 'Unknown'), 
                    'url': item['url']} for item in cluster]
        
        news_ids = [item['id'] for item in cluster]
        
        # TL;DR (usar o excerpt mais completo)
        tldr = max(cluster, key=lambda x: len(x.get('excerpt', '') or ''))
        tldr = tldr.get('excerpt', '')[:300]
        
        # Status baseado na validação
        status = 'ready' if validation['approved'] else 'draft'
        if validation['blocked']:
            status = 'blocked'
        
        # Criar evento
        event_id = create_event(
            title=title,
            theme=theme,
            tldr=tldr,
            status=status,
            confidence_score=validation['confidence_score'],
            is_rumor=validation['is_rumor'],
            is_sensitive=validation['is_sensitive'],
            sources_json=json.dumps(sources),
            news_items_ids=json.dumps(news_ids)
        )
        
        logger.info(f"Evento criado: #{event_id} - {title[:50]}... (status: {status})")
        
        return event_id
    
    def _validate_cluster(self, cluster: List[Dict]) -> Dict:
        """Valida um cluster de notícias"""
        num_sources = len(cluster)
        
        # Verificar se tem fontes tier-1
        has_tier1 = any(
            any(t1 in item.get('source_name', '').lower() 
                for t1 in [t.lower() for t in self.tier1_sources])
            for item in cluster
        )
        
        # Verificar keywords de rumor
        all_text = ' '.join([
            (item['title'] + ' ' + (item.get('excerpt') or '')).lower()
            for item in cluster
        ])
        
        is_rumor = any(keyword in all_text for keyword in self.rumor_keywords)
        is_sensitive = any(keyword in all_text for keyword in self.sensitive_keywords)
        
        # Calcular confidence score
        confidence = 0.0
        
        if has_tier1:
            confidence += 0.5
        
        if num_sources >= 2:
            confidence += 0.3
        elif num_sources >= 1:
            confidence += 0.1
        
        if not is_rumor:
            confidence += 0.2
        
        confidence = min(1.0, confidence)
        
        # Decisão de aprovação
        approved = (
            (has_tier1 or num_sources >= 2) and 
            not is_sensitive and
            confidence >= PIPELINE_CONFIG['min_confidence_auto_publish']
        )
        
        blocked = is_sensitive
        
        return {
            'approved': approved,
            'blocked': blocked,
            'confidence_score': round(confidence, 2),
            'is_rumor': is_rumor,
            'is_sensitive': is_sensitive,
            'num_sources': num_sources,
            'has_tier1': has_tier1
        }


def main():
    """Executar processamento"""
    processor = EventProcessor()
    total = processor.process_news_items()
    print(f"Criados {total} eventos")


if __name__ == '__main__':
    main()
