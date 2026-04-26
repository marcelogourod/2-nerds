"""
Short Generator (YouTube Shorts)
Gera vídeos curtos com TTS e motion graphics simples
MVP: Geração básica com texto e áudio
"""

import os
import json
from pathlib import Path
from typing import Dict, Optional
from loguru import logger

import sys
sys.path.append('../../')

from config import VIDEOS_DIR, TEMPLATES_DIR

try:
    from moviepy.editor import (
        VideoClip, TextClip, CompositeVideoClip, 
        AudioFileClip, ColorClip
    )
    MOVIEPY_AVAILABLE = True
except ImportError:
    MOVIEPY_AVAILABLE = False
    logger.warning("MoviePy não disponível")


class ShortGenerator:
    """Gerador de YouTube Shorts"""
    
    def __init__(self):
        self.output_dir = VIDEOS_DIR / "shorts"
        self.output_dir.mkdir(parents=True, exist_ok=True)
        self.resolution = (1080, 1920)  # 9:16 vertical
        self.fps = 30
    
    def generate_short(self, event_id: int, short_script: Dict,
                       title: str, is_rumor: bool = False) -> Optional[str]:
        """
        Gera um YouTube Short
        MVP: Video simples com texto animado
        """
        
        if not MOVIEPY_AVAILABLE:
            logger.error("MoviePy não disponível")
            return None
        
        try:
            hook = short_script.get('hook', '')
            content = short_script.get('content', '')
            cta = short_script.get('cta', 'Siga 2 Nerds!')
            
            # Criar vídeo base (fundo preto)
            duration = 45  # segundos
            
            background = ColorClip(
                size=self.resolution,
                color=(10, 10, 10),
                duration=duration
            )
            
            # Textos
            clips = [background]
            
            # Hook (0-5s)
            hook_clip = self._create_text_clip(
                hook,
                duration=5,
                fontsize=80,
                color='#f1c40f',
                position='center',
                start_time=0
            )
            clips.append(hook_clip)
            
            # Badge (3-8s)
            badge_text = '⚠ RUMOR' if is_rumor else '✓ CONFIRMADO'
            badge_clip = self._create_text_clip(
                badge_text,
                duration=5,
                fontsize=50,
                color='#ffffff' if not is_rumor else '#000000',
                bg_color='#e74c3c' if not is_rumor else '#f39c12',
                position=('center', 150),
                start_time=3
            )
            clips.append(badge_clip)
            
            # Content (5-35s)
            content_clip = self._create_text_clip(
                content,
                duration=30,
                fontsize=60,
                color='#ffffff',
                position='center',
                start_time=5
            )
            clips.append(content_clip)
            
            # CTA (35-45s)
            cta_clip = self._create_text_clip(
                cta,
                duration=10,
                fontsize=70,
                color='#f1c40f',
                position=('center', 'bottom'),
                start_time=35
            )
            clips.append(cta_clip)
            
            # Logo no topo (todo o vídeo)
            logo_clip = self._create_text_clip(
                '2 NERDS',
                duration=duration,
                fontsize=60,
                color='#f1c40f',
                position=('center', 100),
                start_time=0
            )
            clips.append(logo_clip)
            
            # Compor vídeo final
            final_video = CompositeVideoClip(clips, size=self.resolution)
            final_video = final_video.set_duration(duration)
            final_video = final_video.set_fps(self.fps)
            
            # Salvar
            filename = f"short_{event_id}.mp4"
            filepath = self.output_dir / filename
            
            final_video.write_videofile(
                str(filepath),
                fps=self.fps,
                codec='libx264',
                audio_codec='aac',
                temp_audiofile='temp-audio.m4a',
                remove_temp=True,
                logger=None  # Silenciar logs do moviepy
            )
            
            logger.info(f"✓ Short gerado: {filename}")
            
            return str(filepath)
            
        except Exception as e:
            logger.error(f"Erro ao gerar short: {str(e)}")
            return None
    
    def _create_text_clip(self, text: str, duration: float,
                         fontsize: int, color: str,
                         position='center', bg_color=None,
                         start_time: float = 0):
        """Cria um clip de texto"""
        
        # Quebrar texto em linhas se muito longo
        max_chars_per_line = 25
        if len(text) > max_chars_per_line:
            words = text.split()
            lines = []
            current_line = []
            current_length = 0
            
            for word in words:
                if current_length + len(word) + 1 <= max_chars_per_line:
                    current_line.append(word)
                    current_length += len(word) + 1
                else:
                    lines.append(' '.join(current_line))
                    current_line = [word]
                    current_length = len(word)
            
            if current_line:
                lines.append(' '.join(current_line))
            
            text = '\n'.join(lines)
        
        clip = TextClip(
            text,
            fontsize=fontsize,
            color=color,
            font='Arial-Bold',
            method='caption',
            size=(self.resolution[0] - 100, None),
            align='center',
            bg_color=bg_color
        )
        
        clip = clip.set_duration(duration)
        clip = clip.set_start(start_time)
        clip = clip.set_position(position)
        
        return clip
    
    def generate_thumbnail(self, event_id: int, title: str,
                          is_rumor: bool = False) -> Optional[str]:
        """Gera thumbnail para o short (9:16)"""
        
        # Simplificado: usar primeiro frame do vídeo
        # ou gerar uma imagem estática similar ao carrossel
        
        logger.info("Thumbnail generation - implementar posteriormente")
        return None


def main():
    """Teste"""
    
    test_script = {
        "hook": "🔥 BOMBA NO MUNDO DOS GAMES!",
        "content": "Nova versão do jogo favorito dos fãs foi oficialmente confirmada pela desenvolvedora. Lançamento em 2026!",
        "cta": "👆 Siga para mais! @2nerds"
    }
    
    generator = ShortGenerator()
    video_path = generator.generate_short(
        event_id=999,
        short_script=test_script,
        title="Novo jogo anunciado",
        is_rumor=False
    )
    
    if video_path:
        print(f"✓ Short gerado: {video_path}")
    else:
        print("✗ Erro ao gerar short")


if __name__ == '__main__':
    main()
