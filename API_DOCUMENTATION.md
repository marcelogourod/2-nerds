# 📡 2 Nerds - API Documentation

Documentação da API interna do agente.

## Endpoint: Criar Post

**URL:** `POST /api/agent/posts`

**Autenticação:** Header `X-Agent-API-Key`

### Request

```json
{
  "event_id": 123,
  "category": "games",
  "title": "Novo jogo anunciado",
  "tldr": "Desenvolvedora anuncia novo título para 2026",
  "confidence_level": "confirmed",
  "why_matters": "Primeira novidade da franquia em 5 anos",
  "what_happened": "Durante evento online, desenvolvedora revelou teaser...",
  "confirmed_details": "- Lançamento: Q4 2026\n- Plataformas: PC, PS5, Xbox Series",
  "context_info": "A franquia vendeu mais de 10 milhões de cópias...",
  "what_next": "Trailer completo será revelado na E3 2026",
  "sources": [
    {
      "name": "IGN",
      "url": "https://ign.com/article"
    }
  ],
  "tags": ["lancamento", "playstation", "xbox"],
  "thumbnail": "game_announce_2026.jpg",
  "youtube_short_id": "abc123xyz",
  "instagram_post_id": "CxYZ123",
  "auto_publish": true
}
```

### Request Fields

| Campo | Tipo | Obrigatório | Descrição |
|-------|------|-------------|-----------|
| `event_id` | int | Não | ID do evento no banco do agente |
| `category` | string | **Sim** | Slug da categoria: `filmes`, `games`, `animes`, `hqs` |
| `title` | string | **Sim** | Título do post |
| `tldr` | string | **Sim** | Resumo rápido (2-3 linhas) |
| `confidence_level` | string | **Sim** | `confirmed`, `rumor`, ou `unverified` |
| `why_matters` | string | Não | Por que isso importa (1 parágrafo) |
| `what_happened` | string | Não | O que aconteceu (bullets/parágrafos) |
| `confirmed_details` | string | Não | Detalhes confirmados |
| `context_info` | string | Não | Contexto relevante |
| `what_next` | string | Não | Próximos passos |
| `sources` | array | Não | Array de objetos `{name, url}` |
| `tags` | array | Não | Array de slugs de tags |
| `thumbnail` | string | Não | Nome do arquivo da thumbnail |
| `youtube_short_id` | string | Não | ID do short no YouTube |
| `instagram_post_id` | string | Não | ID do post no Instagram |
| `auto_publish` | bool | Não | Publicar automaticamente? (default: false) |

### Response - Success (201)

```json
{
  "success": true,
  "post_id": 42,
  "slug": "novo-jogo-anunciado",
  "url": "http://localhost:8000/post/novo-jogo-anunciado",
  "status": "published"
}
```

### Response - Error (400)

```json
{
  "error": "Missing required field: title"
}
```

### Response - Error (401)

```json
{
  "error": "Unauthorized"
}
```

### Response - Error (500)

```json
{
  "error": "Internal server error"
}
```

## Exemplos de Uso

### cURL

```bash
curl -X POST http://localhost:8000/api/agent/posts \
  -H "Content-Type: application/json" \
  -H "X-Agent-API-Key: agent-secret-key-change-me" \
  -d '{
    "category": "games",
    "title": "Novo jogo anunciado",
    "tldr": "Desenvolvedora anuncia novo título",
    "confidence_level": "confirmed",
    "auto_publish": true
  }'
```

### Python (requests)

```python
import requests

url = "http://localhost:8000/api/agent/posts"
headers = {
    "Content-Type": "application/json",
    "X-Agent-API-Key": "agent-secret-key-change-me"
}
data = {
    "category": "games",
    "title": "Novo jogo anunciado",
    "tldr": "Desenvolvedora anuncia novo título",
    "confidence_level": "confirmed",
    "auto_publish": True
}

response = requests.post(url, json=data, headers=headers)
print(response.json())
```

### JavaScript (fetch)

```javascript
const response = await fetch('http://localhost:8000/api/agent/posts', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
    'X-Agent-API-Key': 'agent-secret-key-change-me'
  },
  body: JSON.stringify({
    category: 'games',
    title: 'Novo jogo anunciado',
    tldr: 'Desenvolvedora anuncia novo título',
    confidence_level: 'confirmed',
    auto_publish: true
  })
});

const result = await response.json();
console.log(result);
```

## Categorias Válidas

- `filmes` - Filmes, cinema, trailers
- `games` - Jogos, gaming, e-sports
- `animes` - Animes, mangás, cultura japonesa
- `hqs` - Quadrinhos, graphic novels, Marvel/DC

## Níveis de Confiança

- `confirmed` - Notícia confirmada (aparece com badge verde ✓)
- `rumor` - Rumor/vazamento (aparece com badge amarelo ⚠)
- `unverified` - Não verificado (aparece com badge cinza ?)

## Tags Disponíveis

Consulte o banco de dados para lista completa:

```sql
SELECT slug, name FROM tags ORDER BY name;
```

Tags comuns:
- `trailer`
- `lancamento`
- `patch`
- `temporada`
- `marvel`
- `dc`
- `star-wars`
- `nintendo`
- `playstation`
- `xbox`
- `netflix`
- `disney-plus`

## Rate Limiting

Atualmente não há rate limiting implementado. 

Para produção, considere adicionar:
- Máximo de X requisições por minuto
- Proteção contra flooding
- IP whitelist

## Segurança

⚠️ **IMPORTANTE:**

1. **Mantenha a API Key secreta** - Não commite no git
2. **Use HTTPS em produção** - Nunca HTTP puro
3. **Valide entrada** - A API já faz validação básica
4. **Monitore logs** - Verifique tentativas de acesso não autorizadas
5. **Atualize a chave** - Mude `AGENT_API_KEY` regularmente

## Testando a API

### Teste básico

```bash
# Verificar se API está acessível
curl -X POST http://localhost:8000/api/agent/posts \
  -H "Content-Type: application/json" \
  -H "X-Agent-API-Key: wrong-key"

# Deve retornar: {"error":"Unauthorized"}
```

### Teste completo

Execute o teste integrado do agente:

```bash
cd agent/src/publishers
python blog_publisher.py
```

## Troubleshooting

### Erro 404

- Verifique se o servidor PHP está rodando
- Confirme a URL base no `.env`

### Erro 401 (Unauthorized)

- Verifique se o header `X-Agent-API-Key` está correto
- Confirme o valor de `AGENT_API_KEY` no `.env`

### Erro 400 (Bad Request)

- Verifique se o JSON está válido
- Confirme que os campos obrigatórios estão presentes
- Verifique se `category` é válida

### Erro 500

- Verifique logs do PHP
- Confirme conexão com banco de dados
- Ative `DEBUG=true` no `.env` para ver detalhes

## Endpoints Futuros (Roadmap)

- `GET /api/posts` - Listar posts
- `GET /api/posts/{slug}` - Obter post específico
- `PUT /api/posts/{id}` - Atualizar post
- `DELETE /api/posts/{id}` - Deletar post
- `GET /api/categories` - Listar categorias
- `GET /api/tags` - Listar tags
- `POST /api/media/upload` - Upload de imagens

---

**Versão:** MVP 2026  
**Última atualização:** 2026-02-16
