# ✅ Checklist Pré-Produção - 2 Nerds

Lista completa de verificação antes de colocar o portal em produção.

## 🔒 Segurança (CRÍTICO)

- [ ] **Alterar senha do admin**
  ```sql
  -- No MySQL:
  UPDATE users 
  SET password_hash = PASSWORD('sua_nova_senha_forte') 
  WHERE username = 'admin';
  ```

- [ ] **Gerar novas chaves secretas**
  ```bash
  # Gerar chaves aleatórias:
  openssl rand -base64 32
  ```
  
  Atualizar no `.env`:
  - [ ] `SECRET_KEY`
  - [ ] `AGENT_API_KEY`

- [ ] **Configurar HTTPS/SSL**
  - [ ] Obter certificado SSL (Let's Encrypt grátis)
  - [ ] Configurar redirect HTTP → HTTPS
  - [ ] Atualizar `BASE_URL` no `.env` para https://

- [ ] **Proteger arquivos sensíveis**
  - [ ] `.env` não acessível via web
  - [ ] `config/` não acessível via web
  - [ ] `database/` não acessível via web

- [ ] **Firewall e restrições**
  - [ ] MySQL não exposto publicamente (bind 127.0.0.1)
  - [ ] Redis protegido com senha
  - [ ] API do agente com IP whitelist (opcional)

## 🗄️ Banco de Dados

- [ ] **Backup automático configurado**
  ```bash
  # Exemplo de cron para backup diário:
  0 3 * * * mysqldump -u root -p'senha' nerds_portal | gzip > /backups/nerds_$(date +\%Y\%m\%d).sql.gz
  ```

- [ ] **Índices otimizados** (já incluídos no schema.sql)

- [ ] **Limpeza periódica de logs**
  ```sql
  -- Limpar logs com mais de 30 dias:
  DELETE FROM pipeline_logs WHERE created_at < DATE_SUB(NOW(), INTERVAL 30 DAY);
  ```

- [ ] **Permissões corretas**
  - Usuário do banco com privilégios mínimos necessários
  - Não usar root em produção

## ⚙️ Configuração

- [ ] **Environment produção**
  ```bash
  APP_ENV=production
  DEBUG=false
  ```

- [ ] **URLs corretas**
  ```bash
  BASE_URL=https://seu-dominio.com
  BLOG_API_URL=https://seu-dominio.com/api/agent/posts
  ```

- [ ] **API Keys configuradas**
  - [ ] `OPENAI_API_KEY` (se usar IA)
  - [ ] `IG_ACCESS_TOKEN` (se usar Instagram)
  - [ ] `YT_API_KEY` (se usar YouTube)

- [ ] **Redis configurado** (se usar)
  ```bash
  REDIS_URL=redis://localhost:6379/0
  ```

## 🚀 Performance

- [ ] **Cache habilitado**
  ```php
  // Em config.php:
  define('CACHE_ENABLED', true);
  ```

- [ ] **Imagens otimizadas**
  - [ ] Converter para WebP/AVIF
  - [ ] Comprimir JPGs (80-85% quality)
  - [ ] Dimensões adequadas (thumbnails 600x400)

- [ ] **CDN configurado** (opcional mas recomendado)
  - Cloudflare (grátis)
  - AWS CloudFront
  - Outro CDN

- [ ] **Compressão GZIP/Brotli ativada**
  ```apache
  # .htaccess (se usar Apache):
  <IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/css text/javascript application/json
  </IfModule>
  ```

- [ ] **Browser caching configurado**
  ```apache
  # .htaccess:
  <IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType image/jpg "access plus 1 year"
    ExpiresByType text/css "access plus 1 month"
  </IfModule>
  ```

## 🔍 SEO

- [ ] **robots.txt criado**
  ```
  User-agent: *
  Allow: /
  Disallow: /admin/
  Disallow: /api/
  
  Sitemap: https://seu-dominio.com/sitemap.xml
  ```

- [ ] **Sitemap XML** (implementar ou usar plugin)

- [ ] **Meta tags completas** (já implementadas)
  - Open Graph
  - Twitter Cards
  - Títulos únicos por página

- [ ] **Google Analytics / Plausible**
  - Adicionar código de tracking em `footer.php`

- [ ] **Google Search Console**
  - Cadastrar propriedade
  - Enviar sitemap

## 📊 Monitoramento

- [ ] **Error logging configurado**
  ```php
  // Em produção, logs em arquivo:
  error_log($mensagem, 3, '/var/log/2nerds_errors.log');
  ```

- [ ] **Uptime monitoring**
  - UptimeRobot (grátis)
  - Pingdom
  - StatusCake

- [ ] **Análise de performance**
  - Google PageSpeed Insights
  - GTmetrix
  - WebPageTest

- [ ] **Logs do agente monitorados**
  ```bash
  # Verificar logs periodicamente:
  tail -f agent/logs/pipeline_*.log
  ```

## 🤖 Agente Python

- [ ] **Ambiente virtual em produção**
  ```bash
  python -m venv venv
  source venv/bin/activate  # ou venv\Scripts\activate no Windows
  pip install -r requirements.txt
  ```

- [ ] **Cron jobs configurados**
  ```bash
  # Exemplo:
  */30 * * * * cd /var/www/2nerds/agent && /usr/bin/python3 pipeline.py collect
  0 * * * * cd /var/www/2nerds/agent && /usr/bin/python3 pipeline.py process
  0 9,15,21 * * * cd /var/www/2nerds/agent && /usr/bin/python3 pipeline.py full
  ```

- [ ] **Logs rotacionados**
  - Configurar logrotate para `agent/logs/`

- [ ] **Notificações de erro** (opcional)
  - Email em caso de falha crítica
  - Slack/Discord webhook

## 🌐 Servidor Web

- [ ] **PHP 8.0+ instalado**
  ```bash
  php -v  # Verificar versão
  ```

- [ ] **Extensões PHP necessárias**
  - [ ] mysqli
  - [ ] pdo_mysql
  - [ ] json
  - [ ] mbstring
  - [ ] curl

- [ ] **Permissões de arquivos corretas**
  ```bash
  # Permissões recomendadas:
  find . -type f -exec chmod 644 {} \;
  find . -type d -exec chmod 755 {} \;
  chmod 600 .env
  chmod -R 777 cache/
  chmod -R 777 assets/images/
  chmod -R 777 assets/videos/
  ```

- [ ] **Virtual host configurado**
  - Apache ou Nginx
  - Document root apontando para `portal/public`

- [ ] **URL rewrite ativado**
  ```apache
  # Apache (.htaccess):
  RewriteEngine On
  RewriteCond %{REQUEST_FILENAME} !-f
  RewriteCond %{REQUEST_FILENAME} !-d
  RewriteRule ^(.*)$ index.php [QSA,L]
  ```

## 📱 Redes Sociais

- [ ] **Instagram configurado** (se usar)
  - [ ] Meta App criado
  - [ ] Conta profissional vinculada
  - [ ] Access token de longa duração
  - [ ] Testar publicação

- [ ] **YouTube configurado** (se usar)
  - [ ] Google Cloud Project criado
  - [ ] YouTube Data API ativada
  - [ ] Quotas verificadas
  - [ ] Testar upload

- [ ] **Links das redes no footer**
  - Atualizar URLs em `portal/views/footer.php`

## 🧪 Testes

- [ ] **Testar fluxo completo**
  1. Coleta de notícias
  2. Processamento
  3. Geração de conteúdo
  4. Publicação no blog
  5. Visualização no portal

- [ ] **Testar em múltiplos navegadores**
  - [ ] Chrome
  - [ ] Firefox
  - [ ] Safari
  - [ ] Edge

- [ ] **Testar em mobile**
  - [ ] iOS
  - [ ] Android
  - [ ] Responsive design

- [ ] **Testar formulários**
  - [ ] Busca
  - [ ] Login admin
  - [ ] Navegação

- [ ] **Testar API do agente**
  ```bash
  curl -X POST https://seu-dominio.com/api/agent/posts \
    -H "X-Agent-API-Key: sua-key" \
    -H "Content-Type: application/json" \
    -d '{"category":"games","title":"Teste","tldr":"Teste","confidence_level":"confirmed"}'
  ```

## 📄 Legal

- [ ] **Política de Privacidade**
  - Criar página `/privacidade`
  - Acordo com LGPD (Brasil)

- [ ] **Termos de Uso**
  - Criar página `/termos`

- [ ] **Cookies** (se usar analytics)
  - Banner de consentimento
  - Política de cookies

- [ ] **Copyright**
  - Footer atualizado com ano correto
  - Créditos apropriados

## 🎨 Conteúdo

- [ ] **Posts iniciais criados**
  - Pelo menos 10-20 posts para não parecer vazio

- [ ] **Categorias populadas**
  - Cada categoria com conteúdo

- [ ] **About/Sobre criado**
  - Página sobre o portal
  - Equipe
  - Contato

- [ ] **Imagens padrão adequadas**
  - Substituir placeholders
  - Todas as imagens otimizadas

## 🔄 Manutenção

- [ ] **Plano de backup**
  - Frequência: diária
  - Retenção: 30 dias
  - Teste de restore

- [ ] **Plano de atualização**
  - PHP, MySQL, dependências
  - Agendamento de janelas de manutenção

- [ ] **Documentação interna**
  - Procedimentos operacionais
  - Contatos de emergência
  - Credenciais (em local seguro!)

## ✅ Lançamento

- [ ] **Fazer backup final**

- [ ] **Testar TUDO uma última vez**

- [ ] **Anunciar nas redes sociais**

- [ ] **Submeter para Google**
  - Google Search Console
  - Google Analytics

- [ ] **Monitorar primeiras 24h de perto**
  - Erros
  - Performance
  - Feedback de usuários

---

## 🎉 Pós-Lançamento

Após o lançamento, continue monitorando:

- **Dia 1-7:** Monitorar erros e ajustes rápidos
- **Semana 2-4:** Otimizações de performance
- **Mês 2+:** Análise de métricas e planejamento MVP 2

---

**💡 Dica:** Imprima este checklist e vá marcando item por item. Não pule etapas!

**⚠️ NUNCA lance sem fazer o básico de segurança (primeiros itens)!**
