# Rede Fonte · Portal Fonte TV

Site em PHP, HTML, CSS e JavaScript, com identidade oficial fornecida pelo cliente. A revisão da reunião de 30/10/2026 coloca a transmissão no início e simplifica a home. A inclusão do áudio da Fonte FM foi autorizada pelo usuário em 03/11. Não houve implantação em produção e não foi reutilizado código do site antigo.

## Executar

Requer PHP 8.1+. Para atualização de notícias, habilitar OpenSSL/HTTPS e certificados confiáveis no PHP. Não desabilitar a verificação TLS.

```sh
php -S 127.0.0.1:8080 -t public
```

A raiz web da hospedagem deve ser exclusivamente `public/`, mantendo o PHP interno, configurações e cache fora do acesso web. O servidor embutido é somente para desenvolvimento.

## Experiência

- Home: boas-vindas, player da TV no topo, cards Agora/A seguir, carrossel único de programas, Rede Fonte News, CTA comercial e missão/visão/valores no final.
- Menu direto: Início, A Rede Fonte, Fonte TV, Rede Fonte News, Anuncie e Contato. Botão da rádio permanece no cabeçalho fixo.
- Rádio oficial sem autoplay. Abrir a TV pausa a rádio; iniciar a rádio pausa a TV. Um único elemento de vídeo é movido entre home e diálogo, sem duplicar streams.
- TV: sinal fornecido pelo usuário em 07/11/2026 configurado como padrão, substituível por `TV_STREAM_URL`. Reprodução nativa ou HLS.js, prévia muda quando permitida e controles de áudio no diálogo. Redução de movimento/economia de dados evita autoplay da prévia. O funcionamento do sinal depende de formato, disponibilidade, CORS e validação do provedor.
- Carrossel de 25 títulos do catálogo oficial, com detalhes por diálogo, capa oficial quando disponível, botão para assistir e Escape. Sem grade confirmada, os sete dias representam a seleção da interface; não filtram uma programação inventada.
- Duas publicações reais do Rede Fonte News, com links para o portal. Endpoint `api/news.php` consulta a API pública e usa cache de cinco minutos em `var/cache/`. Em indisponibilidade, preserva o último resultado e sua data real. O navegador consulta ao carregar e periodicamente enquanto a página está visível.
- Contato: abre um rascunho no aplicativo de e-mail do visitante; não envia nem armazena mensagens. Não há SMTP nesta entrega.

## Páginas

`index.php`, `index.php?pagina=rede`, `index.php?pagina=tv`, `index.php?pagina=anuncie`, `index.php?pagina=contato`. O roteamento é uma lista fechada e responde 404 para caminhos desconhecidos.

## Organização

A árvore e as instruções de hospedagem estão em `docs/estrutura.md`; o padrão permanente está em `AGENTS.md`.

- `public/`: entrada web, API pública e `assets/images/`, `assets/css/`, `assets/js/`.
- `php/`: bootstrap/rotas, `config/`, `data/`, `pages/`, `partials/`, `services/`.
- `database/`: SQL para MySQL futuro; a página não depende de banco.
- `var/cache/`: cache de execução ignorado pelo Git, fora da raiz web. Permitir escrita para persistência das notícias.
- `docs/`, `tools/`, `tests/`: documentação, exportação e verificações.

HLS.js 1.7.4 foi obtido do registro npm oficial. A biblioteca e a licença estão em `public/assets/js/vendor/`; sua carga só ocorre com TV configurada. Não há frameworks ou ferramentas de build obrigatórias.

## Apresentação

```sh
php tools/export-preview.php /pasta/fonte-tv-apresentacao.html
```

O comando gera cinco HTMLs com assets locais incorporados. Mantenha os arquivos juntos. A navegação e o visual funcionam offline; rádio, TV, links de notícias e contato exigem internet ou aplicativo adequado. A apresentação usa um snapshot real com data explícita e não consulta a API PHP. Reexportar após alterações.

## Verificar

```sh
php tests/smoke.php
php tests/schedule.php
node --check public/assets/js/site.js
node --check public/assets/js/broadcast.js
```

Validar também PHP com `php -l`. O workflow executa essas verificações e a exportação. Revisão manual: menu móvel, dias por teclado, carrossel, programas com Escape, player único, pausa da rádio ao abrir TV, pesquisa do catálogo e navegação entre páginas. Não enviar formulários durante QA.

## Pendências oficiais

- Grade aprovada com horários e validade, duas capas restantes, sinopses e apresentadores. Já há 23 capas oficiais verificadas; ver `docs/conteudo-editorial.md`.
- WhatsApp comercial aprovado para a Rede Fonte: definir `COMMERCIAL_WHATSAPP` com DDI e DDD. Sem ele, o CTA mantém a página de anúncio com telefone e e-mail oficiais. O WhatsApp da rádio não é presumido como comercial da TV.
- Texto histórico e fotos oficiais mencionados na reunião. A página da TV agora usa o banner oficial. O espaço da história já tem a composição lateral solicitada; os campos permanecem sem conteúdo inventado.

## Banco futuro

Aplicar `database/schema.sql` quando necessário e definir as variáveis de ambiente de `.env.example`. Não há carregador automático de `.env`. A fábrica PDO está em `php/config/database.php`; usar consultas preparadas na futura camada de dados. Não salvar credenciais no repositório. Ainda não há administração/autenticação.

## Complementos da reunião — 08/11/2026

Detalhes dos programas também na página Fonte TV; símbolo da marca animado com redução de movimento; serviço de grade com validade editorial, virada de dia e atualização Agora/A seguir. Configuração dos conteúdos e origem das 23 capas em `docs/conteudo-editorial.md`. Sem grade aprovada, mantém o catálogo e informa horários em atualização.

## Banners automáticos

Vitrine com troca a cada oito segundos, controles e pausa; com grade válida, dá prioridade ao programa no ar. Grade sincronizada por API de leitura, sem recarregar a página, com relógio do servidor e troca nos limites de horário. Ver `docs/automacao-programacao.md`. Testar com `node tests/programming.js`.

## Abertura cinematográfica

A home usa a TV ao vivo como fundo silencioso com overlay, mantendo os textos e Explorar programação. Play discreto abre o mesmo vídeo com som; controle de pausa da prévia e respeito a movimento reduzido. Detalhes em `docs/abertura-cinematografica.md`.

## Acabamento e movimento

Camada progressiva sem dependências em `assets/css/motion.css` e `assets/js/motion.js`. Entradas de títulos e cards, profundidade na rolagem, luz no cursor e reflexo nos botões. Movimento reduzido e dispositivos móveis recebem tratamento próprio. Ver `docs/movimento-e-acabamento.md`.
