"""
Content Generator
Gera conteúdo estruturado usando IA
"""

import json
from typing import Dict, Optional
from loguru import logger

import sys
sys.path.append('../../')

from config import OPENAI_API_KEY, PIPELINE_CONFIG

try:
    from openai import OpenAI
    client = OpenAI(api_key=OPENAI_API_KEY) if OPENAI_API_KEY else None
except ImportError:
    client = None
    logger.warning("OpenAI não disponível")


class ContentGenerator:
    """Gerador de conteúdo com IA"""
    
    def __init__(self):
        self.model = PIPELINE_CONFIG['ai_model']
        self.max_tokens = PIPELINE_CONFIG['max_tokens']
        self.temperature = PIPELINE_CONFIG['temperature']
    
    def generate_blog_post(self, event: Dict) -> Optional[Dict]:
        """Gera post do blog a partir de um evento"""
        
        if not client:
            logger.error("OpenAI não configurado")
            return None
        
        # Preparar prompt
        sources = json.loads(event.get('sources_json', '[]'))
        sources_text = '\n'.join([f"- {s['name']}: {s['url']}" for s in sources])
        
        prompt = f"""
Você é um redator especializado em cultura pop (filmes, games, animes, HQs) do portal "2 Nerds".

Crie um post estruturado baseado nesta notícia:

TÍTULO: {event['title']}
TEMA: {event['theme']}
TL;DR: {event.get('tldr', '')}
CONFIANÇA: {'CONFIRMADO' if event['confidence_score'] >= 0.7 else 'RUMOR' if event.get('is_rumor') else 'NÃO VERIFICADO'}

FONTES:
{sources_text}

Gere um post no seguinte formato JSON:

{{
  "why_matters": "1 parágrafo curto explicando por que isso importa (2-3 linhas)",
  "what_happened": "O que aconteceu em bullets/parágrafos curtos",
  "confirmed_details": "Detalhes confirmados com datas/nomes em bullets",
  "context_info": "Contexto relevante (2-6 linhas sobre o background)",
  "what_next": "O que esperar agora / próximos passos",
  "instagram_caption": "Legenda para Instagram (máx 150 caracteres, engajadora)",
  "instagram_hashtags": ["hashtag1", "hashtag2", ...],
  "carousel_script": [
    {{"slide": 1, "title": "TÍTULO IMPACTANTE", "text": "Texto curto"}},
    {{"slide": 2, "title": "O QUE ROLOU", "text": "Resumo"}},
    ...
  ],
  "short_script": {{
    "hook": "Gancho de 3-5 segundos (frase impactante)",
    "content": "Conteúdo principal (30-40s)",
    "cta": "Call to action / fechamento"
  }}
}}

IMPORTANTE:
- Tom descontraído mas informativo
- Sem clickbait ou sensacionalismo
- Se for rumor, deixe MUITO claro
- Foco em fatos verificáveis
- Linguagem de gamer/nerd brasileiro
"""
        
        try:
            response = client.chat.completions.create(
                model=self.model,
                messages=[
                    {"role": "system", "content": "Você é um redator especializado em cultura pop."},
                    {"role": "user", "content": prompt}
                ],
                max_tokens=self.max_tokens,
                temperature=self.temperature,
                response_format={"type": "json_object"}
            )
            
            content = response.choices[0].message.content
            generated = json.loads(content)
            
            logger.info(f"Conteúdo gerado para evento #{event['id']}")
            
            return generated
            
        except Exception as e:
            logger.error(f"Erro ao gerar conteúdo: {str(e)}")
            return None
    
    def generate_fallback_content(self, event: Dict) -> Dict:
        """Gera conteúdo simples sem IA (fallback)"""
        
        return {
            "why_matters": f"Notícia importante sobre {event['theme']}.",
            "what_happened": event.get('tldr', event['title']),
            "confirmed_details": "Detalhes sendo verificados.",
            "context_info": f"Novidade relacionada a {event['theme']}.",
            "what_next": "Aguardamos mais informações.",
            "instagram_caption": event['title'][:100],
            "instagram_hashtags": ["2nerds", event['theme'], "popculture"],
            "carousel_script": [
                {"slide": 1, "title": "NOVIDADE", "text": event['title'][:80]},
                {"slide": 2, "title": "RESUMO", "text": event.get('tldr', '')[:80]},
                {"slide": 3, "title": "FIQUE LIGADO", "text": "Mais em 2nerds.com"}
            ],
            "short_script": {
                "hook": event['title'][:50],
                "content": event.get('tldr', '')[:100],
                "cta": "Siga 2 Nerds para mais!"
            }
        }


def main():
    """Teste"""
    from database import get_events_by_status
    
    generator = ContentGenerator()
    
    # Pegar um evento ready
    events = get_events_by_status('ready', limit=1)
    
    if events:
        event = events[0]
        content = generator.generate_blog_post(event)
        
        if content:
            print(json.dumps(content, indent=2, ensure_ascii=False))
        else:
            print("Erro ao gerar conteúdo")
    else:
        print("Nenhum evento ready encontrado")


if __name__ == '__main__':
    main()
