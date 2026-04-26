"""
Carousel Generator
Gera imagens de carrossel para Instagram
"""

import asyncio
from pathlib import Path
from typing import List, Dict
from loguru import logger

import sys
sys.path.append('../../')

from config import TEMPLATES_DIR, IMAGES_DIR

try:
    from playwright.async_api import async_playwright
    PLAYWRIGHT_AVAILABLE = True
except ImportError:
    PLAYWRIGHT_AVAILABLE = False
    logger.warning("Playwright não disponível - instale com: playwright install")


class CarouselGenerator:
    """Gerador de carrosséis"""
    
    def __init__(self):
        self.template_path = TEMPLATES_DIR / "carousel_template.html"
        self.output_dir = IMAGES_DIR / "carousels"
        self.output_dir.mkdir(parents=True, exist_ok=True)
    
    async def generate_carousel(self, event_id: int, carousel_script: List[Dict],
                                is_rumor: bool = False) -> List[str]:
        """Gera todas as imagens do carrossel"""
        
        if not PLAYWRIGHT_AVAILABLE:
            logger.error("Playwright não disponível")
            return []
        
        # Ler template
        with open(self.template_path, 'r', encoding='utf-8') as f:
            template = f.read()
        
        total_slides = len(carousel_script)
        generated_files = []
        
        async with async_playwright() as p:
            browser = await p.chromium.launch()
            page = await browser.new_page(viewport={'width': 1080, 'height': 1080})
            
            for idx, slide in enumerate(carousel_script, 1):
                try:
                    # Preparar conteúdo do slide
                    content = self._prepare_slide_content(slide, idx, is_rumor)
                    
                    # Substituir placeholders
                    html = template.replace('{{SLIDE_NUMBER}}', str(idx))
                    html = html.replace('{{TOTAL_SLIDES}}', str(total_slides))
                    html = html.replace('{{CONTENT}}', content)
                    
                    # Carregar HTML
                    await page.set_content(html, wait_until='networkidle')
                    
                    # Capturar screenshot
                    filename = f"carousel_{event_id}_slide_{idx}.png"
                    filepath = self.output_dir / filename
                    
                    await page.screenshot(path=str(filepath), full_page=False)
                    
                    generated_files.append(str(filepath))
                    logger.info(f"✓ Gerado: {filename}")
                    
                except Exception as e:
                    logger.error(f"Erro ao gerar slide {idx}: {str(e)}")
            
            await browser.close()
        
        return generated_files
    
    def _prepare_slide_content(self, slide: Dict, slide_number: int, is_rumor: bool) -> str:
        """Prepara o HTML do conteúdo do slide"""
        
        title = slide.get('title', '')
        text = slide.get('text', '')
        
        # Primeiro slide: adicionar badge
        if slide_number == 1:
            badge_class = 'rumor' if is_rumor else ''
            badge_text = '⚠ RUMOR' if is_rumor else '✓ CONFIRMADO'
            
            return f'''
                <div class="badge {badge_class}">{badge_text}</div>
                <h1 class="title">{title}</h1>
                <p class="text">{text}</p>
            '''
        
        # Último slide: CTA
        elif 'cta' in slide or 'Siga' in text or 'Acesse' in text:
            return f'''
                <div class="cta">{title}</div>
                <p class="cta-text">{text}</p>
            '''
        
        # Slides intermediários
        else:
            return f'''
                <h2 class="title">{title}</h2>
                <p class="text">{text}</p>
            '''
    
    def generate_carousel_sync(self, event_id: int, carousel_script: List[Dict],
                               is_rumor: bool = False) -> List[str]:
        """Versão síncrona para facilitar uso"""
        return asyncio.run(self.generate_carousel(event_id, carousel_script, is_rumor))


def main():
    """Teste"""
    
    # Script de teste
    test_script = [
        {
            "title": "NOVIDADE BOMBÁSTICA",
            "text": "Novo jogo anunciado!"
        },
        {
            "title": "O QUE ROLOU",
            "text": "Desenvolvedora revelou teaser surpresa durante evento"
        },
        {
            "title": "DETALHES",
            "text": "Lançamento previsto para 2026 em todas as plataformas"
        },
        {
            "title": "FIQUE LIGADO",
            "text": "Siga @2nerds para mais novidades!"
        }
    ]
    
    generator = CarouselGenerator()
    files = generator.generate_carousel_sync(999, test_script, is_rumor=False)
    
    if files:
        print(f"✓ Gerados {len(files)} slides")
        for f in files:
            print(f"  - {f}")
    else:
        print("✗ Erro ao gerar carrossel")


if __name__ == '__main__':
    main()
