# 🎮 2 Nerds - Demo em Execução!

## ✅ Servidor Iniciado!

O portal está rodando em: **http://localhost:8000**

## 📊 Para ver o blog com conteúdo demo:

### Opção 1: Importar dados via linha de comando

Se você tiver MySQL no PATH:

```bash
cd "C:\Users\mrodrigues7\Downloads\2 Nerds"
mysql -u root -p nerds_portal < database\demo_data.sql
```

### Opção 2: Importar via phpMyAdmin ou MySQL Workbench

1. Abra phpMyAdmin ou MySQL Workbench
2. Selecione o banco `nerds_portal`
3. Vá em "Import" ou "Importar"
4. Selecione o arquivo: `C:\Users\mrodrigues7\Downloads\2 Nerds\database\demo_data.sql`
5. Execute

### Opção 3: Copiar e colar SQL

1. Abra o arquivo `database\demo_data.sql` em um editor de texto
2. Copie todo o conteúdo
3. Abra seu cliente MySQL (Workbench, phpMyAdmin, etc)
4. Cole e execute o SQL

## 🌐 Páginas para visitar:

Após importar os dados demo:

- **Home:** http://localhost:8000
  - Hero com post em destaque
  - Seção "Trending Agora"
  - Posts por categoria (Filmes, Games, Animes, HQs)

- **Categorias:**
  - http://localhost:8000/categoria/filmes
  - http://localhost:8000/categoria/games
  - http://localhost:8000/categoria/animes
  - http://localhost:8000/categoria/hqs

- **Posts individuais (exemplos):**
  - http://localhost:8000/post/batman-2-confirmado
  - http://localhost:8000/post/gta-6-trailer-oficial
  - http://localhost:8000/post/one-piece-temporada-final
  - http://localhost:8000/post/spider-man-marvel-sony

- **Busca:**
  - http://localhost:8000/busca

- **Admin:**
  - http://localhost:8000/admin
  - User: `admin` | Pass: `admin123`

## 📝 Posts Demo Incluídos:

### 🎬 Filmes (2 posts)
- **Batman 2 é oficialmente confirmado** (Confirmado ✓)
- **Quarteto Fantástico da Marvel revela elenco** (Confirmado ✓)

### 🎮 Games (2 posts)
- **GTA 6 ganha trailer oficial** (Confirmado ✓)
- **Nintendo Switch 2: especificações vazam** (Rumor ⚠)

### ⚡ Animes (2 posts)
- **One Piece entra em sua saga final** (Confirmado ✓)
- **Attack on Titan ganhará filme final em IMAX** (Confirmado ✓)

### 💥 HQs (2 posts)
- **James Gunn revela detalhes de Superman: Legacy** (Confirmado ✓)
- **Novo acordo Marvel-Sony: 3 filmes do Aranha** (Confirmado ✓)

## 🎨 Recursos Visuais Demo:

- ✅ Hero dinâmico com último post trending
- ✅ Badges de confiança (Confirmado/Rumor)
- ✅ Cards com hover effects
- ✅ Contadores de views
- ✅ Time ago (tempo relativo)
- ✅ Design dark mode
- ✅ Mobile responsive
- ✅ Footer completo

## 🔍 Testando Funcionalidades:

1. **Navegação:** Clique nas categorias no menu
2. **Busca:** Digite "Batman" ou "GTA" na busca
3. **Post individual:** Veja estrutura completa com TL;DR, contexto, fontes
4. **Badges:** Note diferença entre posts "Confirmado" e "Rumor"
5. **Responsive:** Redimensione o navegador ou teste no mobile

## ⚠️ Nota Importante:

**O banco precisa ter os dados demo importados** para ver o conteúdo. Caso veja páginas vazias:

1. Confirme que o schema.sql foi importado (estrutura do banco)
2. Importe o demo_data.sql (posts de exemplo)
3. Recarregue a página no navegador

## 🛑 Para Parar o Servidor:

Pressione `Ctrl+C` no terminal onde o servidor está rodando.

---

**Divirta-se explorando o 2 Nerds! 🎮🎬⚡💥**
