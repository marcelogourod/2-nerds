# 📁 Estrutura do Projeto - 2 Nerds

Guia completo da organização de arquivos e pastas.

```
2 Nerds/
│
├── 📄 README.md                    # Documentação principal
├── 📄 SETUP_RAPIDO.md              # Guia de instalação rápida
├── 📄 API_DOCUMENTATION.md         # Documentação da API
├── 📄 ESTRUTURA.md                 # Este arquivo
├── 📄 .gitignore                   # Arquivos ignorados pelo Git
├── 📄 start.bat                    # Inicia servidor (Windows)
│
├── 🖼️ banner.png                   # Banner do portal
├── 🖼️ logo.png                     # Logo principal
├── 🖼️ favicon.png                  # Ícone do site
│
├── 📂 config/                      # Configurações globais
│   ├── config.php                  # Config PHP (paths, DB, etc)
│   └── env.example                 # Exemplo de .env
│
├── 📂 database/                    # Banco de dados
│   └── schema.sql                  # Schema completo (tabelas + dados iniciais)
│
├── 📂 portal/                      # 🌐 PORTAL PHP
│   │
│   ├── 📂 public/                  # Arquivos públicos (document root)
│   │   ├── index.php               # Entry point / Router
│   │   ├── 📂 css/
│   │   │   └── style.css           # Estilos principais
│   │   └── 📂 js/
│   │       └── main.js             # JavaScript principal
│   │
│   ├── 📂 includes/                # Arquivos PHP auxiliares
│   │   ├── database.php            # Classe Database + helpers
│   │   └── functions.php           # Funções auxiliares
│   │
│   ├── 📂 views/                   # Templates das páginas
│   │   ├── header.php              # Header comum
│   │   ├── footer.php              # Footer comum
│   │   ├── home.php                # Página inicial
│   │   ├── category.php            # Página de categoria
│   │   ├── post.php                # Página do post
│   │   ├── search.php              # Página de busca
│   │   └── 404.php                 # Página de erro
│   │
│   └── 📂 admin/                   # Painel administrativo
│       ├── index.php               # Dashboard admin
│       ├── login.php               # Login admin
│       └── api-agent.php           # API para o agente
│
├── 📂 agent/                       # 🤖 AGENTE PYTHON
│   │
│   ├── 📄 config.py                # Configurações do agente
│   ├── 📄 database.py              # DB utilities
│   ├── 📄 pipeline.py              # Orquestrador principal ⭐
│   ├── 📄 requirements.txt         # Dependências Python
│   ├── 📄 run_agent.bat            # Executar agente (Windows)
│   ├── 📄 run_agent.sh             # Executar agente (Linux/Mac)
│   │
│   ├── 📂 src/                     # Código fonte
│   │   │
│   │   ├── 📂 collectors/          # Coleta de notícias
│   │   │   └── rss_collector.py    # Coletor de RSS
│   │   │
│   │   ├── 📂 processors/          # Processamento
│   │   │   └── event_processor.py  # Clustering e validação
│   │   │
│   │   ├── 📂 generators/          # Geração de conteúdo
│   │   │   ├── content_generator.py    # Geração de texto (IA)
│   │   │   ├── carousel_generator.py   # Geração de carrosséis
│   │   │   └── short_generator.py      # Geração de shorts
│   │   │
│   │   └── 📂 publishers/          # Publicação
│   │       └── blog_publisher.py   # Publisher para blog
│   │
│   └── 📂 logs/                    # Logs do agente
│       └── pipeline_*.log          # Logs por dia
│
├── 📂 assets/                      # 🎨 ASSETS
│   │
│   ├── 📂 images/                  # Imagens
│   │   ├── default-thumb.jpg       # Thumbnail padrão
│   │   ├── default-hero.jpg        # Hero padrão
│   │   ├── banner.jpg              # Banner
│   │   └── 📂 carousels/           # Carrosséis gerados
│   │       └── carousel_*.png
│   │
│   ├── 📂 videos/                  # Vídeos
│   │   └── 📂 shorts/              # Shorts gerados
│   │       └── short_*.mp4
│   │
│   └── 📂 templates/               # Templates HTML
│       └── carousel_template.html  # Template de carrossel
│
└── 📂 cache/                       # Cache do portal (criado automaticamente)
```

## 🎯 Arquivos Principais

### Portal PHP

| Arquivo | Descrição |
|---------|-----------|
| `portal/public/index.php` | Router principal - ponto de entrada |
| `portal/includes/functions.php` | Funções auxiliares (helpers) |
| `portal/includes/database.php` | Classe de conexão com DB |
| `portal/views/home.php` | Template da home |
| `portal/views/post.php` | Template de post individual |
| `portal/admin/api-agent.php` | API para receber posts do agente |

### Agente Python

| Arquivo | Descrição |
|---------|-----------|
| `agent/pipeline.py` | ⭐ **Orquestrador principal** - execute este! |
| `agent/config.py` | Todas as configurações |
| `agent/database.py` | Funções de acesso ao banco |
| `agent/src/collectors/rss_collector.py` | Coleta feeds RSS |
| `agent/src/processors/event_processor.py` | Cluster + validação |
| `agent/src/generators/content_generator.py` | Gera conteúdo com IA |
| `agent/src/publishers/blog_publisher.py` | Publica no blog |

## 🚀 Como Navegar

### Para desenvolver o portal:

```
portal/
├── public/css/style.css    → Editar estilos
├── public/js/main.js       → Editar JavaScript
├── views/*.php             → Editar templates
└── includes/functions.php  → Adicionar funções
```

### Para desenvolver o agente:

```
agent/
├── config.py               → Ajustar configurações
├── pipeline.py             → Modificar fluxo
└── src/
    ├── collectors/         → Adicionar novos coletores
    ├── processors/         → Modificar validação
    ├── generators/         → Adicionar geradores
    └── publishers/         → Adicionar canais
```

### Para modificar o design:

```
assets/templates/
└── carousel_template.html  → Editar template de carrossel

portal/public/css/style.css
→ Variáveis CSS em :root (linhas 20-80)
→ Cores principais
→ Espaçamentos
→ Fontes
```

## 📦 Arquivos Gerados (não versionados)

Estes arquivos são criados automaticamente:

```
.env                        # Configurações locais
cache/                      # Cache do portal
agent/logs/                 # Logs do agente
agent/venv/                 # Ambiente virtual Python
assets/images/carousels/    # Carrosséis gerados
assets/videos/shorts/       # Shorts gerados
```

## 🔧 Arquivos de Configuração

| Arquivo | Finalidade |
|---------|------------|
| `.env` | Variáveis de ambiente (criar baseado em `config/env.example`) |
| `config/config.php` | Configurações PHP (carrega .env) |
| `agent/config.py` | Configurações Python (carrega .env) |
| `database/schema.sql` | Schema do banco de dados |

## 📝 Arquivos de Documentação

| Arquivo | Conteúdo |
|---------|----------|
| `README.md` | Documentação completa |
| `SETUP_RAPIDO.md` | Guia de instalação rápida |
| `API_DOCUMENTATION.md` | Documentação da API |
| `ESTRUTURA.md` | Este arquivo |

## 🎨 Assets de Identidade Visual

| Arquivo | Uso |
|---------|-----|
| `logo.png` | Logo principal (2 Nerds) |
| `banner.png` | Banner para redes sociais |
| `favicon.png` | Ícone do site |

## 🔄 Fluxo de Dados

```
1. RSS Feeds
   ↓
2. agent/src/collectors/rss_collector.py
   ↓ (salva em news_items)
3. agent/src/processors/event_processor.py
   ↓ (cria events)
4. agent/src/generators/content_generator.py
   ↓ (gera conteúdo)
5. agent/src/publishers/blog_publisher.py
   ↓ (POST para API)
6. portal/admin/api-agent.php
   ↓ (cria posts)
7. portal/views/post.php
   ↓ (exibe para usuário)
```

## 🗄️ Estrutura do Banco de Dados

Ver `database/schema.sql` para estrutura completa.

**Principais tabelas:**

- `categories` - Categorias do portal
- `tags` - Tags para filtros
- `posts` - Posts publicados
- `sources` - Fontes RSS
- `news_items` - Notícias coletadas
- `events` - Eventos agrupados
- `assets` - Mídias geradas
- `deliveries` - Status de publicações
- `users` - Usuários admin

---

**💡 Dica:** Use este arquivo como referência para entender onde cada funcionalidade está implementada!
