# 🎮 2 Nerds - Portal Pop Culture + Agente Multicanal

Portal moderno de notícias de cultura pop (Filmes, Games, Animes, HQs) com agente de IA para coleta, validação e publicação multicanal.

![2 Nerds Logo](logo.png)

## 📋 Visão Geral

**MVP 2026** - Sistema completo que:

- ✅ Coleta notícias de feeds RSS
- ✅ Consolida e valida (anti-rumor/anti-alucinação)
- ✅ Gera conteúdo estruturado em camadas
- ✅ Publica no blog PHP moderno
- ✅ Produz carrossel para Instagram
- ✅ Gera Shorts para YouTube
- ✅ Performance e UX de portal atual

## 🏗️ Arquitetura

```
2 Nerds/
├── portal/              # Portal PHP (frontend + admin)
│   ├── public/          # Assets públicos e entry point
│   ├── views/           # Templates das páginas
│   ├── includes/        # Funções e DB helpers
│   └── admin/           # Painel administrativo
│
├── agent/               # Agente Python (pipeline de IA)
│   ├── src/
│   │   ├── collectors/  # Coleta de notícias (RSS/API)
│   │   ├── processors/  # Clustering e validação
│   │   ├── generators/  # Geração de conteúdo e mídia
│   │   └── publishers/  # Publicação multicanal
│   ├── config.py        # Configurações
│   ├── database.py      # DB utilities
│   └── pipeline.py      # Orquestrador principal
│
├── database/            # SQL schemas
├── assets/              # Imagens, vídeos e templates
├── config/              # Configurações globais
└── README.md
```

## 🚀 Instalação

### Requisitos

- **PHP** 8.0+ com extensões: mysqli, pdo, json, mbstring
- **Python** 3.9+ com pip
- **MySQL/MariaDB** 8.0+
- **Redis** (opcional, para filas)
- **FFmpeg** (para geração de vídeos)

### 1. Configurar Banco de Dados

```bash
# Criar banco e importar schema
mysql -u root -p < database/schema.sql
```

### 2. Configurar Portal PHP

```bash
# Copiar configuração
cp config/env.example .env

# Editar .env com suas credenciais
# DB_HOST, DB_USER, DB_PASS, etc.

# Iniciar servidor PHP (desenvolvimento)
cd portal/public
php -S localhost:8000
```

Acesse: http://localhost:8000

### 3. Configurar Agente Python

```bash
# Criar ambiente virtual
cd agent
python -m venv venv

# Ativar ambiente (Windows)
venv\Scripts\activate

# Ativar ambiente (Linux/Mac)
# source venv/bin/activate

# Instalar dependências
pip install -r requirements.txt

# Instalar Playwright (para carrosséis)
playwright install chromium

# Configurar .env com API keys
# OPENAI_API_KEY, IG_ACCESS_TOKEN, YT_API_KEY, etc.
```

## 📊 Uso do Agente

### Pipeline Completo

```bash
python pipeline.py full
```

Executa todas as etapas:
1. Coleta notícias
2. Cluster e validação
3. Geração de conteúdo
4. Publicação

### Comandos Individuais

```bash
# Apenas coletar notícias
python pipeline.py collect

# Apenas processar (cluster + validação)
python pipeline.py process

# Apenas gerar conteúdo
python pipeline.py generate

# Apenas publicar
python pipeline.py publish
```

## ⚙️ Jobs/Cron (Automação)

### Windows (Task Scheduler)

```powershell
# A cada 30 minutos: coleta
schtasks /create /tn "2Nerds-Collect" /tr "python C:\path\to\agent\pipeline.py collect" /sc minute /mo 30

# A cada hora: processar
schtasks /create /tn "2Nerds-Process" /tr "python C:\path\to\agent\pipeline.py process" /sc hourly

# 3x ao dia: gerar e publicar
schtasks /create /tn "2Nerds-Publish" /tr "python C:\path\to\agent\pipeline.py full" /sc daily /st 09:00
```

### Linux/Mac (Cron)

```bash
# Editar crontab
crontab -e

# Adicionar jobs
*/30 * * * * cd /path/to/agent && python pipeline.py collect
0 * * * * cd /path/to/agent && python pipeline.py process
0 9,15,21 * * * cd /path/to/agent && python pipeline.py full
```

## 🎨 Identidade Visual

- **Cores principais:**
  - Preto (#0a0a0a)
  - Vermelho (#e74c3c)
  - Amarelo/Dourado (#f1c40f)

- **Tipografia:** System fonts (Segoe UI, Arial, sans-serif)
- **Estilo:** Moderno, dark mode, cards com sombras
- **Ícones:** Emojis nativos para performance

## 🔐 Segurança

### APIs Protegidas

O endpoint `/api/agent/posts` requer header de autenticação:

```
X-Agent-API-Key: your-secret-key
```

Configure `AGENT_API_KEY` no `.env`.

### Usuário Admin Padrão

- **Username:** admin
- **Password:** admin123
- ⚠️ **IMPORTANTE:** Altere imediatamente em produção!

```sql
-- Alterar senha do admin
UPDATE users 
SET password_hash = '$2y$10$NOVA_HASH_AQUI' 
WHERE username = 'admin';
```

## 📱 Redes Sociais (Configuração)

### Instagram (Meta Graph API)

1. Criar app no [Facebook Developers](https://developers.facebook.com/)
2. Obter `Access Token` e `Account ID`
3. Configurar no `.env`:
   ```
   IG_ACCESS_TOKEN=...
   IG_ACCOUNT_ID=...
   ```

### YouTube (Data API v3)

1. Criar projeto no [Google Cloud Console](https://console.cloud.google.com/)
2. Ativar YouTube Data API v3
3. Criar credenciais (API Key)
4. Configurar no `.env`:
   ```
   YT_API_KEY=...
   YT_CHANNEL_ID=...
   ```

## 🎯 MVP - O que está incluído

### ✅ Funcional

- Portal moderno (home, categorias, posts)
- Modo escuro
- Coleta RSS automática
- Clustering e validação de notícias
- Geração de conteúdo com IA (OpenAI)
- Sistema de confiança (Confirmado/Rumor)
- API para agente
- Geração de carrosséis Instagram
- Geração de YouTube Shorts
- Painel admin básico

### 🚫 Fora do MVP (futuro)

- Vídeos longos (4-8 min)
- Recomendação personalizada
- Sistema completo de comentários
- Busca instantânea (Meilisearch)
- Newsletter automatizada
- Scraping avançado

## 📈 Próximas Evoluções

### MVP 2
- Busca instantânea (Meilisearch)
- Trending real com analytics
- Newsletter "Top 5 do dia"

### MVP 3
- Calendário de lançamentos
- Feed embed IG/YT
- Personalização por tags

## 🐛 Troubleshooting

### Erro de conexão com banco

```bash
# Verificar se MySQL está rodando
# Windows:
net start MySQL

# Linux:
sudo systemctl status mysql
```

### Playwright não funciona

```bash
# Reinstalar browsers
playwright install --force chromium
```

### Imports Python não funcionam

```bash
# Certifique-se de estar no ambiente virtual
# E de ter instalado todas as dependências
pip install -r requirements.txt
```

## 📄 Licença

© 2026 2 Nerds. Todos os direitos reservados.

---

## 🤝 Contribuindo

Para contribuir:

1. Fork o projeto
2. Crie uma branch (`git checkout -b feature/nova-funcionalidade`)
3. Commit suas mudanças (`git commit -m 'Adiciona nova funcionalidade'`)
4. Push para a branch (`git push origin feature/nova-funcionalidade`)
5. Abra um Pull Request

## 📞 Suporte

- 📧 Email: suporte@2nerds.com
- 🐦 Twitter: [@2nerds](https://twitter.com/2nerds)
- 📷 Instagram: [@2nerds](https://instagram.com/2nerds)

---

**Desenvolvido com ❤️ e ☕ para a comunidade nerd brasileira**
