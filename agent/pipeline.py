"""
2 Nerds Agent - Pipeline Principal
Orquestra todo o fluxo: coleta → cluster → valida → gera → publica
"""

import sys
from loguru import logger
from datetime import datetime

from config import LOG_LEVEL, LOG_FORMAT, LOGS_DIR
from database import get_events_by_status, update_event, create_delivery, log_pipeline
from src.collectors.rss_collector import RSSCollector
from src.processors.event_processor import EventProcessor
from src.generators.content_generator import ContentGenerator
from src.publishers.blog_publisher import BlogPublisher

# Configure logging
logger.remove()
logger.add(
    sys.stdout,
    format=LOG_FORMAT,
    level=LOG_LEVEL,
    colorize=True
)
logger.add(
    LOGS_DIR / "pipeline_{time:YYYY-MM-DD}.log",
    format=LOG_FORMAT,
    level=LOG_LEVEL,
    rotation="1 day",
    retention="30 days"
)


class Pipeline:
    """Pipeline principal do agente"""
    
    def __init__(self):
        self.collector = RSSCollector()
        self.processor = EventProcessor()
        self.generator = ContentGenerator()
        self.publisher = BlogPublisher()
    
    def run_full_pipeline(self):
        """Executa pipeline completo"""
        logger.info("=" * 60)
        logger.info("🚀 Iniciando Pipeline Completo - 2 Nerds Agent")
        logger.info("=" * 60)
        
        start_time = datetime.now()
        
        try:
            # Etapa 1: Coleta
            logger.info("\n📥 ETAPA 1: COLETA DE NOTÍCIAS")
            collected = self.collector.collect_all()
            logger.info(f"✓ Coletados {collected} novos itens\n")
            
            # Etapa 2: Cluster e Validação
            logger.info("🔄 ETAPA 2: CLUSTER E VALIDAÇÃO")
            events = self.processor.process_news_items()
            logger.info(f"✓ Criados {events} eventos\n")
            
            # Etapa 3: Geração de Conteúdo
            logger.info("✨ ETAPA 3: GERAÇÃO DE CONTEÚDO")
            generated = self.generate_content_for_ready_events()
            logger.info(f"✓ Conteúdo gerado para {generated} eventos\n")
            
            # Etapa 4: Publicação
            logger.info("📤 ETAPA 4: PUBLICAÇÃO")
            published = self.publish_ready_events()
            logger.info(f"✓ Publicados {published} posts\n")
            
        except Exception as e:
            logger.error(f"❌ Erro no pipeline: {str(e)}")
            log_pipeline('pipeline', 'critical', f"Erro no pipeline: {str(e)}")
        
        duration = (datetime.now() - start_time).total_seconds()
        logger.info("=" * 60)
        logger.info(f"✅ Pipeline finalizado em {duration:.1f}s")
        logger.info("=" * 60)
    
    def run_collect(self):
        """Apenas coleta"""
        logger.info("📥 Executando coleta...")
        collected = self.collector.collect_all()
        logger.info(f"✓ Coletados {collected} itens")
    
    def run_process(self):
        """Apenas processamento"""
        logger.info("🔄 Executando processamento...")
        events = self.processor.process_news_items()
        logger.info(f"✓ Criados {events} eventos")
    
    def generate_content_for_ready_events(self, limit: int = 10) -> int:
        """Gera conteúdo para eventos ready"""
        events = get_events_by_status('ready', limit=limit)
        
        if not events:
            logger.info("Nenhum evento ready para gerar conteúdo")
            return 0
        
        generated = 0
        
        for event in events:
            try:
                logger.info(f"Gerando conteúdo para: {event['title'][:50]}...")
                
                # Gerar conteúdo
                content = self.generator.generate_blog_post(event)
                
                if not content:
                    logger.warning("Usando conteúdo fallback")
                    content = self.generator.generate_fallback_content(event)
                
                # Atualizar evento com conteúdo gerado
                update_event(event['id'], {
                    'summary': str(content)[:1000],
                    'generated_at': datetime.now().strftime('%Y-%m-%d %H:%M:%S')
                })
                
                # Salvar conteúdo em campo temporário (ou pode criar tabela própria)
                # Por ora, vamos guardar no summary
                
                generated += 1
                
            except Exception as e:
                logger.error(f"Erro ao gerar conteúdo para evento {event['id']}: {str(e)}")
                log_pipeline(
                    'generate',
                    'error',
                    f"Erro ao gerar conteúdo: {str(e)}",
                    event_id=event['id']
                )
        
        return generated
    
    def publish_ready_events(self, limit: int = 10) -> int:
        """Publica eventos ready"""
        events = get_events_by_status('ready', limit=limit)
        
        if not events:
            logger.info("Nenhum evento ready para publicar")
            return 0
        
        published = 0
        
        for event in events:
            try:
                # Verificar se já foi publicado
                if event.get('generated_at') is None:
                    logger.warning(f"Evento {event['id']} sem conteúdo gerado, pulando")
                    continue
                
                logger.info(f"Publicando: {event['title'][:50]}...")
                
                # Recuperar conteúdo gerado (do summary ou de outra fonte)
                # Por simplicidade, vamos regenerar ou usar fallback
                content = self.generator.generate_fallback_content(event)
                
                # Publicar no blog
                result = self.publisher.publish(event, content, auto_publish=True)
                
                if result:
                    # Criar registro de entrega
                    create_delivery(
                        event_id=event['id'],
                        channel='blog',
                        status='published',
                        external_id=str(result.get('post_id')),
                        external_url=result.get('url')
                    )
                    
                    # Atualizar status do evento
                    update_event(event['id'], {'status': 'published'})
                    
                    published += 1
                    logger.success(f"✓ Publicado: {result.get('url')}")
                else:
                    # Marcar erro
                    create_delivery(
                        event_id=event['id'],
                        channel='blog',
                        status='error',
                        error_message='Falha ao publicar'
                    )
                    logger.error(f"✗ Falha ao publicar evento {event['id']}")
                
            except Exception as e:
                logger.error(f"Erro ao publicar evento {event['id']}: {str(e)}")
                create_delivery(
                    event_id=event['id'],
                    channel='blog',
                    status='error',
                    error_message=str(e)
                )
        
        return published


def main():
    """Entry point"""
    import argparse
    
    parser = argparse.ArgumentParser(description='2 Nerds Agent Pipeline')
    parser.add_argument('command', choices=['full', 'collect', 'process', 'generate', 'publish'],
                       help='Comando a executar')
    
    args = parser.parse_args()
    
    pipeline = Pipeline()
    
    if args.command == 'full':
        pipeline.run_full_pipeline()
    elif args.command == 'collect':
        pipeline.run_collect()
    elif args.command == 'process':
        pipeline.run_process()
    elif args.command == 'generate':
        pipeline.generate_content_for_ready_events()
    elif args.command == 'publish':
        pipeline.publish_ready_events()


if __name__ == '__main__':
    main()
