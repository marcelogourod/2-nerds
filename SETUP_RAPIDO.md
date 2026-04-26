# 🚀 Setup Rápido - 2 Nerds

Guia para colocar o portal no ar em **menos de 10 minutos**.

## ⚡ Início Rápido

### 1. Banco de Dados (2 min)

```bash
# Criar banco
mysql -u root -p -e "CREATE DATABASE nerds_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Importar schema
mysql -u root -p nerds_portal < database/schema.sql

# Pronto! O schema já inclui:
# - Categorias (Filmes, Games, Animes, HQs)
# - Tags iniciais
# - Fontes RSS de exemplo
# - Usuário admin (user: admin, pass: admin123)
```

### 2. Portal PHP (1 min)

```bash
# Copiar configuração
copy config\env.example .env

# Editar .env (mínimo necessário):
# DB_HOST=localhost
# DB_USER=root
# DB_PASS=sua_senha
# DB_NAME=nerds_portal

# Iniciar servidor
cd portal\public
php -S localhost:8000
```

✅ **Portal rodando em:** http://localhost:8000

### 3. Agente Python (3 min)

```bash
# Criar ambiente virtual
cd agent
python -m venv venv

# Ativar (Windows)
venv\Scripts\activate

# Instalar dependências básicas
pip install pymysql feedparser loguru requests python-dotenv

# Testar coleta
python pipeline.py collect
```

## 🎯 Primeiro Uso

### Coletar Notícias

```bash
cd agent
python pipeline.py collect
```

Isso irá buscar notícias das fontes RSS configuradas.

### Processar e Criar Eventos

```bash
python pipeline.py process
```

Agrupa notícias similares e cria eventos validados.

### Ver no Portal

Acesse: http://localhost:8000/admin

**Login:**
- Username: `admin`
- Password: `admin123`

## ⚙️ Configuração Completa (Opcional)

### Para usar IA (geração de conteúdo):

1. Obter API Key da OpenAI: https://platform.openai.com/api-keys

2. Adicionar no `.env`:
   ```
   OPENAI_API_KEY=sk-...
   ```

3. Instalar dependência:
   ```bash
   pip install openai
   ```

4. Testar geração:
   ```bash
   python pipeline.py full
   ```

### Para gerar carrosséis Instagram:

```bash
# Instalar Playwright
pip install playwright
playwright install chromium

# Testar geração
cd src/generators
python carousel_generator.py
```

### Para gerar YouTube Shorts:

```bash
# Instalar MoviePy (requer FFmpeg)
pip install moviepy

# Baixar FFmpeg: https://ffmpeg.org/download.html
# Adicionar ao PATH do sistema

# Testar geração
cd src/generators
python short_generator.py
```

## 🔄 Automação (Cron/Tasks)

### Opção 1: Manual

Execute quando quiser:

```bash
python pipeline.py full
```

### Opção 2: Task Scheduler (Windows)

```powershell
# Coletar a cada 30 min
schtasks /create /tn "2Nerds" /tr "C:\path\to\venv\Scripts\python.exe C:\path\to\agent\pipeline.py collect" /sc minute /mo 30
```

### Opção 3: Cron (Linux)

```bash
# Editar crontab
crontab -e

# Adicionar:
*/30 * * * * cd /path/to/agent && ./venv/bin/python pipeline.py collect
```

## 📝 Checklist de Produção

Antes de colocar em produção:

- [ ] Alterar senha do admin
- [ ] Mudar `SECRET_KEY` e `AGENT_API_KEY` no `.env`
- [ ] Configurar `APP_ENV=production`
- [ ] Ativar HTTPS (SSL/TLS)
- [ ] Configurar backup do banco de dados
- [ ] Testar todas as páginas
- [ ] Configurar domínio personalizado
- [ ] Adicionar Google Analytics (opcional)
- [ ] Testar em mobile

## 🆘 Problemas Comuns

### "Connection refused" ao acessar portal

**Solução:** Verifique se o servidor PHP está rodando:
```bash
cd portal\public
php -S localhost:8000
```

### Agente não coleta notícias

**Solução:** Verifique conexão com banco:
```bash
python -c "from database import get_active_sources; print(get_active_sources())"
```

### Imagens não aparecem

**Solução:** Criar imagem padrão:
```bash
# Copiar logo.png para assets/images/default-thumb.jpg
copy logo.png assets\images\default-thumb.jpg
```

## 📚 Próximos Passos

1. **Adicionar fontes RSS:**
   - Vá em Admin → Fontes
   - Adicione feeds de sites de notícias

2. **Personalizar visual:**
   - Editar `portal/public/css/style.css`
   - Ajustar cores em `:root`

3. **Configurar redes sociais:**
   - Ver instruções em README.md seção "Redes Sociais"

4. **Criar posts manualmente:**
   - Admin → Novo Post
   - Preencher formulário

## 🎉 Pronto!

Seu portal está funcionando! 

Para dúvidas, consulte o `README.md` completo.

**Happy nerding! 🎮🎬🎭**
