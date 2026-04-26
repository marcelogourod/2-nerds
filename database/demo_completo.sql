-- 2 Nerds - Demo Completa com Autores
-- Importar APÓS schema.sql

USE nerds_portal;

-- Criar tabela de autores
CREATE TABLE IF NOT EXISTS authors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    avatar VARCHAR(255),
    bio TEXT,
    twitter VARCHAR(100),
    instagram VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Adicionar coluna author_id na tabela posts (se não existir)
SET @exist := (SELECT COUNT(*) FROM information_schema.COLUMNS 
               WHERE TABLE_SCHEMA = 'nerds_portal' 
               AND TABLE_NAME = 'posts' 
               AND COLUMN_NAME = 'author_id');

SET @sqlstmt := IF(@exist = 0, 
    'ALTER TABLE posts ADD COLUMN author_id INT DEFAULT NULL AFTER category_id, ADD FOREIGN KEY (author_id) REFERENCES authors(id)',
    'SELECT "Column already exists"');

PREPARE stmt FROM @sqlstmt;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Inserir os dois autores: Leandro e Marcelo
INSERT INTO authors (id, name, avatar, bio, twitter, instagram) VALUES
(1, 'Leandro', 'leandro.png', 'Especialista em jogos e cultura geek. Gamer desde os 8 bits. Adora RPGs, FPS e tudo que envolva pixel art.', '@leandro2nerds', '@leandro2nerds'),
(2, 'Marcelo', 'marcelo.png', 'Apaixonado por filmes, animes e quadrinhos. Crítico de cultura pop e colecionador de action figures.', '@marcelo2nerds', '@marcelo2nerds')
ON DUPLICATE KEY UPDATE name=name;

-- Posts de Filmes (Marcelo)
INSERT INTO posts (category_id, author_id, slug, title, tldr, status, confidence_level, why_matters, what_happened, confirmed_details, context_info, what_next, sources_json, thumbnail, views_count, published_at) VALUES
(1, 2, 'batman-2-confirmado', 'Batman 2 é oficialmente confirmado pela Warner Bros', 'Matt Reeves retorna para dirigir a sequência do sucesso de 2022, com Robert Pattinson de volta como o Cavaleiro das Trevas', 'published', 'confirmed', 'Após o enorme sucesso de crítica e bilheteria do primeiro filme, os fãs aguardavam ansiosamente pela confirmação oficial da sequência.', 'A Warner Bros. anunciou oficialmente Batman 2 durante evento especial para investidores. Matt Reeves está confirmado como diretor e roteirista, com Robert Pattinson retornando como Bruce Wayne/Batman.', '- Lançamento previsto: 2026\n- Matt Reeves dirige e escreve\n- Robert Pattinson confirmado\n- Orçamento estimado em $200 milhões', 'O Batman (2022) arrecadou $770 milhões mundialmente e recebeu aclamação crítica, estabelecendo uma nova visão noir para o personagem. O filme deixou vários vilões em aberto para futuras aparições.', 'Produção deve começar em 2025. Especula-se que o Coringa de Barry Keoghan terá papel maior, e novos vilões podem ser introduzidos.', '[{"name":"Variety","url":"https://variety.com/batman-2"},{"name":"Hollywood Reporter","url":"https://thr.com/batman-sequel"}]', 'default-thumb.jpg', 1523, NOW()),

(1, 2, 'marvel-quarteto-fantastico-elenco', 'Quarteto Fantástico da Marvel revela elenco completo', 'Pedro Pascal, Vanessa Kirby, Joseph Quinn e Ebon Moss-Bachrach foram confirmados como o novo Quarteto Fantástico do MCU', 'published', 'confirmed', 'A Marvel finalmente traz o Quarteto Fantástico para o MCU após anos de especulação, com elenco de peso e diretor premiado.', 'Kevin Feige anunciou o elenco oficial durante painel da Marvel na Comic-Con. Pedro Pascal será Reed Richards, Vanessa Kirby como Sue Storm, Joseph Quinn como Johnny Storm e Ebon Moss-Bachrach como Ben Grimm/Coisa.', '- Direção: Matt Shakman (WandaVision)\n- Estreia: 25 de julho de 2025\n- Parte da Fase 6 do MCU\n- Ambientado nos anos 1960s', 'O Quarteto Fantástico é uma das propriedades mais icônicas da Marvel Comics, mas nunca teve uma adaptação cinematográfica bem-sucedida. Esta será a primeira versão oficial no MCU.', 'Filmagens começam em março de 2024. O filme será crucial para a Saga do Multiverso e pode introduzir Doctor Doom como o próximo grande vilão do MCU.', '[{"name":"Marvel Studios","url":"https://marvel.com/ff-cast"},{"name":"Deadline","url":"https://deadline.com/fantastic-four"}]', 'default-thumb.jpg', 2341, DATE_SUB(NOW(), INTERVAL 2 HOUR));

-- Posts de Games (Leandro)
INSERT INTO posts (category_id, author_id, slug, title, tldr, status, confidence_level, why_matters, what_happened, confirmed_details, context_info, what_next, sources_json, thumbnail, views_count, published_at) VALUES
(2, 1, 'gta-6-trailer-oficial', 'GTA 6 ganha trailer oficial e data de lançamento', 'Rockstar Games finalmente revelou Grand Theft Auto VI com trailer cinematográfico e janela de lançamento para 2025', 'published', 'confirmed', 'Após 10 anos de espera desde GTA V, o jogo mais aguardado da década finalmente foi revelado oficialmente.', 'Rockstar Games divulgou o primeiro trailer de GTA 6, confirmando Vice City como cenário, protagonistas Lucia e Jason em uma história inspirada por Bonnie & Clyde, e gráficos de nova geração impressionantes.', '- Lançamento: 2025 (sem data específica)\n- Plataformas: PS5, Xbox Series X/S\n- Cenário: Vice City e arredores da Flórida\n- Dois protagonistas jogáveis\n- Maior mapa da história da série', 'GTA V é o segundo jogo mais vendido de todos os tempos com 190 milhões de cópias. A comunidade aguardava GTA 6 há mais de uma década, com vazamentos e especulações constantes.', 'Rockstar promete mais trailers e gameplay nos próximos meses. Versão PC será anunciada posteriormente. Analistas estimam que o jogo pode gerar $1 bilhão em vendas no primeiro fim de semana.', '[{"name":"Rockstar Games","url":"https://rockstargames.com/gta6"},{"name":"IGN","url":"https://ign.com/gta-6-reveal"}]', 'default-thumb.jpg', 5672, DATE_SUB(NOW(), INTERVAL 5 HOUR)),

(2, 1, 'nintendo-switch-2-rumor', 'Nintendo Switch 2: especificações técnicas vazam online', 'Documentos supostamente internos revelam hardware mais potente com suporte a 4K e retrocompatibilidade', 'published', 'rumor', 'Se confirmado, o sucessor do Switch pode competir tecnicamente com PS5 e Xbox Series, mantendo a portabilidade.', 'Usuário anônimo no Reddit postou imagens de documentos técnicos alegadamente da Nintendo, mostrando especificações do "Switch 2" incluindo chip customizado NVIDIA com DLSS, 12GB RAM, e modo dock 4K.', '- Chip: NVIDIA customizado (não confirmado oficialmente)\n- RAM: 12GB (alegado)\n- Resolução portátil: 1080p / Dock: 4K\n- Retrocompatibilidade com Switch 1\n- Lançamento: final de 2024 ou início 2025 (rumor)', 'O Nintendo Switch original foi lançado em 2017 e vendeu mais de 130 milhões de unidades. Nintendo tradicionalmente mantém sigilo absoluto sobre novos hardwares até o anúncio oficial.', 'Nintendo ainda não comentou. Especula-se anúncio oficial em Direct especial no início de 2024. Desenvolvedores third-party supostamente já têm dev kits.', '[{"name":"Reddit User","url":"https://reddit.com/r/gaming"},{"name":"VGC","url":"https://videogameschronicle.com/switch-2-leak"}]', 'default-thumb.jpg', 3421, DATE_SUB(NOW(), INTERVAL 8 HOUR));

-- Posts de Animes (Marcelo)
INSERT INTO posts (category_id, author_id, slug, title, tldr, status, confidence_level, why_matters, what_happened, confirmed_details, context_info, what_next, sources_json, thumbnail, views_count, published_at) VALUES
(3, 2, 'one-piece-temporada-final', 'One Piece entra em sua saga final confirmada por Oda', 'Criador Eiichiro Oda anuncia que o mangá mais longo da história entrará em sua arc final, com conclusão prevista em 3-5 anos', 'published', 'confirmed', 'Após 26 anos de publicação, a história mais épica dos mangás finalmente verá sua conclusão, emocionando milhões de fãs mundialmente.', 'Em carta oficial publicada na Weekly Shonen Jump, Eiichiro Oda confirmou que One Piece entrou oficialmente em sua saga final. O autor agradeceu os fãs e prometeu um finale digno da jornada.', '- Saga Final iniciada oficialmente\n- Previsão de conclusão: 3 a 5 anos\n- Capítulo atual: 1100+\n- Oda planeja revelar o One Piece e a história do Século Perdido\n- Anime continuará adaptando', 'One Piece começou em 1997 e se tornou o mangá mais vendido da história com 500+ milhões de cópias. A série revolucionou o gênero shonen e criou um fenômeno cultural global.', 'Próximos arcs focarão em Elbaf, confronto final com o Governo Mundial, e revelação do tesouro One Piece. Netflix continua produção da série live-action.', '[{"name":"Shonen Jump Official","url":"https://shonenjump.com/onepiece-final"},{"name":"Crunchyroll","url":"https://crunchyroll.com/news/one-piece-final-saga"}]', 'default-thumb.jpg', 4521, DATE_SUB(NOW(), INTERVAL 1 DAY)),

(3, 2, 'attack-on-titan-filme', 'Attack on Titan ganhará filme final em IMAX', 'Estúdio MAPPA anuncia filme compilação da temporada final com cenas inéditas e experiência IMAX', 'published', 'confirmed', 'Fãs terão oportunidade única de ver o épico finale de Attack on Titan nas telonas com qualidade IMAX e conteúdo extra.', 'MAPPA Studio anunciou produção de filme especial de Attack on Titan: The Final Chapters, compilando episódios da temporada final com cenas extras, animação aprimorada e áudio remasterizado para IMAX.', '- Lançamento: março de 2025\n- Formato: IMAX e salas convencionais\n- Duração: aproximadamente 145 minutos\n- 15 minutos de cenas inéditas\n- Áudio remixado para cinema', 'Attack on Titan (Shingeki no Kyojin) revolucionou o anime nos anos 2010 e se tornou fenômeno global. A série encerrou seu mangá em 2021 e o anime em 2023 após 10 anos.', 'Distribuição internacional será anunciada. Esperado lançamento simultâneo em mais de 100 países. Box sets especiais da série completa estão em produção.', '[{"name":"MAPPA Studio","url":"https://mappa.jp/aot-movie"},{"name":"Anime News Network","url":"https://animenewsnetwork.com/aot-film"}]', 'default-thumb.jpg', 2156, DATE_SUB(NOW(), INTERVAL 6 HOUR));

-- Posts de HQs (Marcelo e Leandro alternados)
INSERT INTO posts (category_id, author_id, slug, title, tldr, status, confidence_level, why_matters, what_happened, confirmed_details, context_info, what_next, sources_json, thumbnail, views_count, published_at) VALUES
(4, 2, 'superman-legacy-james-gunn', 'James Gunn revela primeiros detalhes de Superman: Legacy', 'Novo filme do Homem de Aço será "humanizado e esperançoso", focando em Clark Kent repórter', 'published', 'confirmed', 'Este será o filme que reinicia o DCU sob comando de James Gunn e Peter Safran, estabelecendo o tom para o futuro da DC nos cinemas.', 'Em entrevista exclusiva, James Gunn revelou que Superman: Legacy focará em Clark Kent como repórter investigativo, explorando sua humanidade e o desafio de ser símbolo de esperança em mundo cínico.', '- Título: Superman: Legacy\n- Direção: James Gunn\n- Lançamento: 11 de julho de 2025\n- Foco: Clark Kent jornalista e Superman herói\n- Ator: David Corenswet\n- Lois Lane: Rachel Brosnahan', 'Superman: Legacy reinicia o DC Universe cinematográfico após o fim da era Snyder. Este será o primeiro Superman solo desde Man of Steel (2013) e estabelecerá novo tom para personagem.', 'Filmagens começam em fevereiro de 2024. Gunn confirmou que outros heróis da DC já existem neste universo. Filme focará em esperança e humanidade ao invés de só ação.', '[{"name":"DC Studios","url":"https://dcstudios.com/superman"},{"name":"Entertainment Weekly","url":"https://ew.com/james-gunn-superman"}]', 'default-thumb.jpg', 3845, DATE_SUB(NOW(), INTERVAL 3 HOUR)),

(4, 1, 'spider-man-marvel-sony', 'Novo acordo Marvel-Sony: 3 filmes do Aranha confirmados', 'Disney e Sony renovam parceria para manter Spider-Man no MCU até pelo menos 2028', 'published', 'confirmed', 'Garante que Spider-Man continuará integrado ao MCU e aparecerá em futuros Avengers, além de novos filmes solo.', 'Marvel Studios e Sony Pictures anunciaram renovação de acordo de compartilhamento do Spider-Man. Tom Holland está confirmado para mais 3 filmes: Spider-Man 4 solo e 2 filmes Avengers (Kang Dynasty e Secret Wars).', '- 3 novos filmes confirmados com Tom Holland\n- Spider-Man 4: 2025\n- Avengers: The Kang Dynasty: 2026\n- Avengers: Secret Wars: 2027\n- Sony mantém direitos de distribuição dos solos\n- Marvel produz e integra ao MCU', 'O acordo Marvel-Sony tem sido renovado filme a filme desde 2015. Spider-Man é o herói mais popular da Marvel e crucial para o sucesso do MCU, mas os direitos pertencem à Sony.', 'Spider-Man 4 começará produção no final de 2024. Tom Holland expressou interesse em eventualmente passar o manto. Miles Morales pode aparecer no MCU.', '[{"name":"Marvel Studios","url":"https://marvel.com/spider-man-deal"},{"name":"Variety","url":"https://variety.com/sony-marvel-spiderman"}]', 'default-thumb.jpg', 4234, DATE_SUB(NOW(), INTERVAL 4 HOUR));

-- Adicionar algumas tags aos posts
INSERT INTO post_tags (post_id, tag_id) VALUES
(1, 1), (1, 5),  -- Batman: trailer, marvel
(2, 1), (2, 5),  -- Quarteto: trailer, marvel
(3, 2), (3, 9),  -- GTA: lançamento, playstation
(4, 3), (4, 8),  -- Switch 2: patch, nintendo
(5, 4),          -- One Piece: temporada
(6, 1), (6, 4),  -- Attack on Titan: trailer, temporada
(7, 1), (7, 6),  -- Superman: trailer, dc
(8, 2), (8, 5);  -- Spider-Man: lançamento, marvel

-- Atualizar contador de posts nas categorias
UPDATE sources SET last_fetch = NOW(), last_success = NOW() WHERE id <= 5;
