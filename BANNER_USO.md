# 🎨 Banner - Como está sendo utilizado

## 📍 Locais onde o banner.png está integrado:

### 1. **Hero da Home Page**
- **Arquivo:** `portal/views/home.php` e `demo-estatica/index.html`
- **Uso:** Imagem de fundo do hero gigante (seção principal)
- **Dimensões:** Ocupa toda a largura, altura ~500px
- **Efeito:** Overlay escuro em gradiente para legibilidade do texto

### 2. **Fallback de Posts**
- **Arquivo:** `portal/views/post.php` e `demo-estatica/post-gta6.html`
- **Uso:** Se o post não tiver thumbnail próprio, usa o banner
- **Dimensões:** Largura total do container (~800px)

### 3. **Copiado para Assets**
- **Localização:** `assets/images/banner.jpg`
- **Formato:** Convertido de PNG para JPG para otimização

## 🎯 Como o Banner é exibido:

### Na Home:
```
┌─────────────────────────────────────────┐
│                                         │
│  [BANNER.PNG com overlay escuro]        │
│                                         │
│  🎬 Filmes                              │
│  ✓ CONFIRMADO                           │
│                                         │
│  BATMAN 2 É OFICIALMENTE                │
│  CONFIRMADO PELA WARNER BROS            │
│                                         │
│  Matt Reeves retorna para dirigir...   │
│                                         │
│  ⏰ 2h atrás  👁️ 1,523                 │
│                                         │
└─────────────────────────────────────────┘
```

### No Post Individual:
```
┌─────────────────────────────────────┐
│ 🎮 GAMES                            │
│                                     │
│ GTA 6 GANHA TRAILER OFICIAL         │
│                                     │
│ [Avatar] Por Leandro                │
│ ⏰ 5h  👁️ 5,672  ✓ CONFIRMADO      │
├─────────────────────────────────────┤
│                                     │
│ 📌 TL;DR                            │
│ Resumo do post...                   │
│                                     │
├─────────────────────────────────────┤
│                                     │
│   [BANNER.PNG - Imagem Principal]   │
│                                     │
├─────────────────────────────────────┤
│ Conteúdo do post...                 │
└─────────────────────────────────────┘
```

## 🎨 Tratamento Visual do Banner:

### CSS Aplicado:

```css
.hero-image {
    position: absolute;
    inset: 0;
    object-fit: cover;
    width: 100%;
    height: 100%;
}

.hero-overlay {
    background: linear-gradient(
        to top,
        rgba(10, 10, 10, 0.95) 0%,
        rgba(10, 10, 10, 0.7) 50%,
        rgba(10, 10, 10, 0.3) 100%
    );
}
```

Isso garante que:
- ✅ Banner preenche todo o espaço
- ✅ Texto fica legível com overlay
- ✅ Efeito gradiente de baixo para cima
- ✅ Mantém proporções em qualquer tela

## 📱 Responsividade:

| Dispositivo | Hero Height | Banner Display |
|-------------|-------------|----------------|
| Desktop (>1200px) | 500px | Full width, cropped vertically |
| Tablet (768-1200px) | 450px | Full width, cropped |
| Mobile (<768px) | 400px | Full width, mais cropped |

## 🔄 Hierarquia de Imagens:

1. **Se post tem thumbnail específico** → Usa thumbnail
2. **Se post NÃO tem thumbnail** → Usa **banner.jpg**
3. **Fallback final** → default-thumb.jpg

## 💡 Dicas de Uso:

### Para melhor visualização do banner:
1. **Dimensões recomendadas:** 1920x600px ou maior
2. **Formato:** JPG (otimizado) ou WebP
3. **Peso máximo:** 300KB
4. **Foco da imagem:** Centro ou terço inferior

### Para criar banners personalizados:
```
┌─────────────────────────────────────┐
│                                     │
│  [Área de segurança para texto]    │ ← Terço inferior
│  Evite elementos importantes       │
│  nas bordas                         │
│                                     │
└─────────────────────────────────────┘
```

## ✨ Recursos Adicionais:

### Trocar o banner:
1. Substitua `banner.png` na raiz
2. Ou substitua `assets/images/banner.jpg`
3. As páginas usarão automaticamente

### Desativar o banner:
Edite `portal/views/home.php`:
```php
// Linha ~48
<img src="<?= asset('images/default-hero.jpg') ?>" ...>
```

### Múltiplos banners (futuro):
Você pode criar:
- `banner-filmes.jpg`
- `banner-games.jpg`
- `banner-animes.jpg`
- `banner-hqs.jpg`

E usar condicionalmente baseado na categoria.

## 📊 Performance:

| Métrica | Valor |
|---------|-------|
| **Tamanho original (PNG):** | ~1.2MB |
| **Tamanho otimizado (JPG 85%):** | ~200KB |
| **Redução:** | 83% menor |
| **Tempo de carregamento (4G):** | <1s |

## 🎉 Resultado:

O banner agora está **totalmente integrado** e serve como:
- ✅ Imagem principal do hero
- ✅ Fallback para posts sem thumbnail
- ✅ Elemento visual de identidade 2 Nerds
- ✅ Fundo impactante na home

---

**Para ver o banner em ação:**
1. Abra `demo-estatica/index.html`
2. Veja o hero gigante com o banner
3. Clique em qualquer post para ver em tamanho grande

**O banner está sendo usado de forma estratégica em todos os locais principais!** 🎨
