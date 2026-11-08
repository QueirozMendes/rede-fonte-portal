# Estrutura do projeto

```text
rede-fonte-portal/
├── public/                     Raiz pública do servidor
│   ├── index.php               Entrada mínima do site
│   └── assets/
│       ├── images/
│       │   ├── brand/          Logo oficial
│       │   └── hero/           Imagem conceitual otimizada em WebP
│       ├── css/
│       │   ├── site.css        Base visual e layout editorial responsivo
│       │   └── experience.css  Institucional, menu e movimento
│       └── js/
│           └── site.js         Navegação e interações progressivas
├── php/                        Código interno, fora da raiz web
│   ├── bootstrap.php           Inicialização, helpers e títulos das rotas
│   ├── routes.php              Seleção das páginas por lista fechada
│   ├── config/database.php     Configuração futura do PDO
│   ├── data/content.php        Dados de conteúdo
│   ├── pages/
│   │   ├── home.php            Layout da página inicial
│   │   └── institutional.php   Páginas institucionais e resposta 404
│   └── partials/
│       ├── header.php          Cabeçalho reutilizável
│       └── footer.php          Rodapé reutilizável
├── database/schema.sql         Estrutura futura do MySQL
├── docs/                       Roteiro, fontes, arte e documentação
├── tests/smoke.php              Verificações de renderização e links
├── tools/export-preview.php    Geração da apresentação offline
├── .github/workflows/check.yml Verificações no GitHub
├── .editorconfig               Formatação para os editores
├── .env.example                Referência das variáveis de ambiente
├── AGENTS.md                   Padrão permanente para próximas alterações
└── README.md                   Como executar e manter o projeto
```

## Fluxo de uma requisição

`public/index.php` carrega `php/bootstrap.php` e `php/routes.php`. O roteador usa uma lista fechada para escolher a home ou as páginas institucionais. As páginas incluem os componentes de `php/partials/`. Imagens, CSS e JavaScript são servidos como arquivos estáticos separados.

PHP é a linguagem do servidor; JavaScript (`js/`) cuida das interações no navegador. Não há código Java neste projeto.

## Onde adicionar cada coisa

Novas marcas entram em `images/brand/`. Novas imagens editoriais podem ter uma categoria própria em `images/`, com nomes descritivos. Estilos e interações continuam nas pastas de CSS e JavaScript, sem blocos inline nas páginas. Novos componentes compartilhados entram em `php/partials/`; novas páginas, em `php/pages/`, com inclusão explícita no roteamento.

O exportador incorpora os arquivos somente nos HTMLs de apresentação. Essa exceção permite demonstrar o site offline; o código PHP principal mantém os assets separados.

## Preparar a hospedagem

1. Enviar a estrutura do projeto preservando as posições relativas de `public/` e `php/`.
2. Configurar a raiz web do domínio para a pasta `public/`. Não apontar para a raiz do repositório: PHP interno, SQL, documentação e ferramentas devem ficar fora do acesso web.
3. Utilizar o PHP compatível descrito no README. A versão atual não depende de banco nem de dependências externas para renderizar as páginas.
4. Definir eventuais credenciais no ambiente do servidor; nunca publicá-las em `public/`.
5. Conferir as cinco páginas, imagens, CSS, JavaScript e a rota 404 antes da disponibilização.

Se a hospedagem fixar a raiz em `public_html`, mapear apenas o conteúdo de `public/` para essa pasta e manter `php/` no diretório imediatamente acima, como irmão de `public_html`. Essa disposição preserva o caminho utilizado pela entrada. Confirmar a configuração do provedor antes do envio.

A organização permite servir e manter os assets separadamente. Não foram aplicadas regras de cache permanente, pois os nomes atuais dos assets ainda não incluem versão ou hash. Compressão e políticas de cache devem ser configuradas de acordo com a hospedagem e a estratégia de atualização. Nenhuma implantação foi realizada nesta entrega.

## Integrações da revisão de novembro

- `php/config/media.php`: endereços de mídia e configuração do WhatsApp.
- `php/services/news.php`: leitura e normalização das duas publicações, com cache.
- `php/data/news-snapshot.json`: última amostra real incorporada à apresentação.
- `php/partials/player.php` e `dialogs.php`: player único e diálogos reutilizáveis.
- `public/api/news.php`: endpoint público de leitura das notícias.
- `public/assets/css/broadcast.css` e `js/broadcast.js`: visual e comportamento da nova home.
- `public/assets/js/vendor/`: biblioteca HLS e respectiva licença, carregada somente com TV configurada.
- `public/assets/images/news/`: fotos oficiais otimizadas do snapshot.
- `var/cache/`: cache de execução fora da raiz web, ignorado pelo Git.

O áudio da rádio e o feed foram adicionados após autorização para seguir a reunião. A grade de TV continua pendente; não há horários ou programa no ar deduzidos do catálogo.

## Conteúdo editorial da reunião

`php/data/programs.php`, `schedule.php` e `institutional.php` concentram os campos de conteúdo. `php/services/schedule.php` valida a grade e identifica Agora/A seguir. `php/partials/program-cover.php` é compartilhado pela home e pelo catálogo. Capas em `public/assets/images/programs/`; banner em `images/hero/`. Ver `docs/conteudo-editorial.md` para preencher os materiais aprovados.
