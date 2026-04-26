# 🎯 Como Ver a Demo do 2 Nerds

## ⚠️ Requisito: PHP Instalado

Para rodar o portal, você precisa ter PHP instalado no Windows.

## 📥 Opção 1: Instalar PHP (Recomendado)

### Método Rápido com XAMPP (Mais Fácil)

1. **Baixar XAMPP:**
   - Acesse: https://www.apachefriends.org/download.html
   - Baixe a versão Windows (PHP 8.2+)

2. **Instalar:**
   - Execute o instalador
   - Deixe marcado: Apache, MySQL, PHP
   - Instale em `C:\xampp`

3. **Iniciar serviços:**
   - Abra o "XAMPP Control Panel"
   - Clique em "Start" no Apache
   - Clique em "Start" no MySQL

4. **Configurar o projeto:**
   - Copie a pasta "2 Nerds" para `C:\xampp\htdocs\`
   - Acesse: http://localhost/2%20Nerds/portal/public/

5. **Importar banco de dados:**
   - Acesse: http://localhost/phpmyadmin
   - Clique em "Import"
   - Selecione: `C:\xampp\htdocs\2 Nerds\database\schema.sql`
   - Execute
   - Depois importe: `database\demo_data.sql`

### Método com PHP Standalone

1. **Baixar PHP:**
   - Acesse: https://windows.php.net/download
   - Baixe "Thread Safe" ZIP (PHP 8.2+)

2. **Extrair:**
   - Extraia para `C:\php`

3. **Adicionar ao PATH:**
   - Pesquise "Variáveis de Ambiente" no Windows
   - Em "Path" do sistema, adicione: `C:\php`
   - Reinicie o terminal

4. **Testar:**
   ```bash
   php -v
   ```

5. **Rodar servidor:**
   ```bash
   cd "C:\Users\mrodrigues7\Downloads\2 Nerds\portal\public"
   php -S localhost:8000
   ```

## 📥 Opção 2: Docker (Avançado)

Se você tiver Docker instalado:

```bash
cd "C:\Users\mrodrigues7\Downloads\2 Nerds"

# Criar container PHP + MySQL
docker-compose up -d
```

## 📥 Opção 3: Ver Screenshots/Demo Estático

Enquanto configura o PHP, vou criar screenshots do layout:

### O que você verá quando rodar:

**HOME PAGE:**
```
┌─────────────────────────────────────────────┐
│ [2 NERDS Logo]  Filmes Games Animes HQs 🔍 │
├─────────────────────────────────────────────┤
│                                             │
│  🎬 FILMES                                  │
│  ✓ CONFIRMADO                               │
│                                             │
│  BATMAN 2 É OFICIALMENTE CONFIRMADO         │
│  PELA WARNER BROS                           │
│                                             │
│  Matt Reeves retorna para dirigir a        │
│  sequência do sucesso de 2022...           │
│                                             │
│  ⏰ 2h atrás  👁️ 1,523 visualizações       │
│                                             │
├─────────────────────────────────────────────┤
│  🔥 TRENDING AGORA                          │
├─────────────────────────────────────────────┤
│  [Card] [Card] [Card] [Card] [Card] [Card] │
│                                             │
│  - Quarteto Fantástico elenco              │
│  - GTA 6 trailer oficial                   │
│  - Nintendo Switch 2 rumor                 │
│  - One Piece saga final                    │
│  - Attack on Titan filme                   │
│  - Superman Legacy detalhes                │
└─────────────────────────────────────────────┘
```

**POST INDIVIDUAL:**
```
┌─────────────────────────────────────────────┐
│ 🎮 GAMES                                    │
│                                             │
│ GTA 6 GANHA TRAILER OFICIAL E DATA DE      │
│ LANÇAMENTO                                  │
│                                             │
│ ⏰ 5h atrás  👁️ 5,672  ✓ CONFIRMADO       │
├─────────────────────────────────────────────┤
│                                             │
│ 📌 TL;DR (resumo rápido)                   │
│                                             │
│ Após 10 anos de espera desde GTA V, o     │
│ jogo mais aguardado da década finalmente   │
│ foi revelado oficialmente.                 │
│                                             │
├─────────────────────────────────────────────┤
│                                             │
│ 💡 Por que isso importa                    │
│                                             │
│ Após 10 anos de espera desde GTA V, o     │
│ jogo mais aguardado da década finalmente   │
│ foi revelado oficialmente.                 │
│                                             │
├─────────────────────────────────────────────┤
│ [Imagem do post]                           │
│                                             │
├─────────────────────────────────────────────┤
│                                             │
│ 📰 O que aconteceu                         │
│                                             │
│ Rockstar Games divulgou o primeiro trailer │
│ de GTA 6, confirmando Vice City como       │
│ cenário...                                  │
│                                             │
│ ✅ Detalhes confirmados                    │
│                                             │
│ - Lançamento: 2025                         │
│ - Plataformas: PS5, Xbox Series X/S        │
│ - Cenário: Vice City                       │
│ - Dois protagonistas jogáveis              │
│                                             │
│ 📚 Contexto                                │
│                                             │
│ GTA V é o segundo jogo mais vendido...    │
│                                             │
│ 🔮 O que esperar agora                     │
│                                             │
│ Rockstar promete mais trailers...          │
│                                             │
├─────────────────────────────────────────────┤
│                                             │
│ 📎 Fontes                                  │
│                                             │
│ • Rockstar Games (rockstargames.com)       │
│ • IGN (ign.com/gta-6-reveal)               │
│                                             │
└─────────────────────────────────────────────┘
```

## 🎨 Características Visuais:

- ✅ **Dark Mode** por padrão (preto #0a0a0a)
- ✅ **Cores da marca:** Vermelho #e74c3c, Amarelo #f1c40f
- ✅ **Badges coloridos:** Verde (Confirmado), Amarelo (Rumor)
- ✅ **Cards com hover:** Efeito de elevação
- ✅ **Responsive:** Funciona em mobile
- ✅ **Performance:** Lazy loading de imagens
- ✅ **Ícones:** Emojis nativos (🎮🎬⚡💥)

## 📋 Checklist para Ver a Demo:

- [ ] PHP instalado (via XAMPP ou standalone)
- [ ] MySQL rodando
- [ ] Banco `nerds_portal` criado
- [ ] Schema importado (`database\schema.sql`)
- [ ] Dados demo importados (`database\demo_data.sql`)
- [ ] Servidor PHP iniciado
- [ ] Browser aberto em http://localhost:8000

## 🆘 Problemas Comuns:

### "Page not found"
- Verifique se está acessando a URL correta
- Use http://localhost:8000 (sem `/portal/public`)

### Página em branco
- Verifique se o banco tem dados
- Olhe os erros no console do PHP
- Confirme que o `.env` está configurado

### "Connection refused"
- MySQL não está rodando
- Inicie via XAMPP Control Panel

### Páginas sem conteúdo
- Dados demo não foram importados
- Execute `database\demo_data.sql` no MySQL

## 📞 Precisa de Ajuda?

Se encontrar dificuldades, me avise qual erro específico está aparecendo!

---

**💡 Dica:** XAMPP é a forma mais fácil de rodar o portal no Windows!
