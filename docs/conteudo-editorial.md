# Capas e conteúdo editorial — 08/11/2026

Imagens identificadas nos fundos dos cards da página oficial https://redefonte.com.br/site/?page_id=1936. Somente os arquivos de imagem foram usados; nenhuma marcação, CSS ou JavaScript foi incorporado. Imagens convertidas para WebP, sem redesenhar as artes. O acervo é histórico; a emissora ainda deve confirmar sua atualidade.

| Programa | Arquivo local | Imagem publicada pela emissora |
| --- | --- | --- |
| Momento de Fé | `assets/images/programs/programa-02.webp` | https://redefonte.com.br/site/wp-content/uploads/2022/03/MOMENTO-DE-FE-1.png |
| Fonte da Vida Brasília | `assets/images/programs/programa-03.webp` | https://redefonte.com.br/site/wp-content/uploads/2022/03/Fonte-da-Vida-DF_Prancheta-1.jpg |
| Tio Uli | `assets/images/programs/programa-04.webp` | https://redefonte.com.br/site/wp-content/uploads/2022/03/Logos-Programas_Prancheta-1-copia-4.png |
| Placar Esportivo | `assets/images/programs/programa-05.webp` | https://redefonte.com.br/site/wp-content/uploads/2022/03/Placar-Esportivo_Prancheta-1.jpg |
| De bem com a vida | `assets/images/programs/programa-06.webp` | https://redefonte.com.br/site/wp-content/uploads/2022/03/De-bem-com-a-vida_Prancheta-1.jpg |
| Viola na Fonte | `assets/images/programs/programa-07.webp` | https://redefonte.com.br/site/wp-content/uploads/2022/03/Viola-na-Fonte_Prancheta-1.jpg |
| Universo Politheia | `assets/images/programs/programa-08.webp` | https://redefonte.com.br/site/wp-content/uploads/2022/04/Universo-Politheia.png |
| Gospel Show | `assets/images/programs/programa-09.webp` | https://redefonte.com.br/site/wp-content/uploads/2022/04/BANNERS-PROGRAMAS-SITE-REDE-FONTE-1.png |
| Vida e Você | `assets/images/programs/programa-10.webp` | https://redefonte.com.br/site/wp-content/uploads/2022/03/Vida-e-Voce_Prancheta-1.jpg |
| Manancial de Vida | `assets/images/programs/programa-11.webp` | https://redefonte.com.br/site/wp-content/uploads/2022/04/Manacial-de-Vida_Prancheta-1.jpg |
| Profetizando Vidas | `assets/images/programs/programa-12.webp` | https://redefonte.com.br/site/wp-content/uploads/2022/04/Profetizando-Vida_Prancheta-1.jpg |
| De Tudo um Pouco | `assets/images/programs/programa-13.webp` | https://redefonte.com.br/site/wp-content/uploads/2022/04/De-tudo-um-pouco_Prancheta-1.jpg |
| Hora Extra | `assets/images/programs/programa-14.webp` | https://redefonte.com.br/site/wp-content/uploads/2022/04/Hora-Extra_Prancheta-1.jpg |
| Palavra de Vida | `assets/images/programs/programa-15.webp` | https://redefonte.com.br/site/wp-content/uploads/2022/06/Palavra-de-Vida_Prancheta-1-copia-2.png |
| Hora da Saúde | `assets/images/programs/programa-16.webp` | https://redefonte.com.br/site/wp-content/uploads/2022/07/HORA-DA-SAUDE-6.png |
| Cine Fonte | `assets/images/programs/programa-17.webp` | https://redefonte.com.br/site/wp-content/uploads/2023/05/CINE-FONTE-1.png |
| Tudo Junto & Misturado | `assets/images/programs/programa-18.webp` | https://redefonte.com.br/site/wp-content/uploads/2023/05/TUDO-JUNTO-E-MISTURADO_Prancheta-1-copia-10-1.png |
| Contagem Regressiva | `assets/images/programs/programa-19.webp` | https://redefonte.com.br/site/wp-content/uploads/2023/05/CONTAGEM-REGRESSIVA-2.png |
| Fonte Esporte | `assets/images/programs/programa-20.webp` | https://redefonte.com.br/site/wp-content/uploads/2022/04/FONTE-ESPORTE.png |

## Capas ainda pendentes

- TOP 10 – Musical: o arquivo publicado como Top-10 contém a arte de Gospel Show. Não foi associado ao título.
- TIT Cast, Fábio Sousa Com Você, Fé e Oração, Fonte Notícias e Identidade.com: os links de imagem publicados retornaram HTML em duas consultas. Mantidos os títulos oficiais e as artes provisórias identificadas.

Banner da página Fonte TV: https://redefonte.com.br/site/wp-content/uploads/2025/03/FONTE-TV-BANNER.png, salvo em `assets/images/hero/fonte-tv-oficial.webp`. Substitui a imagem conceitual na página da TV.

## Inserção dos materiais aprovados

- `php/data/programs.php`: `image`, `synopsis` e `presenter` por índice do catálogo. Guardar capas em `public/assets/images/programs/`.
- `php/data/schedule.php`: preencher validade `valid_from`/`valid_until` (YYYY-MM-DD), dias ISO 1–7 e entradas `program`, `start`, `end`. Usar título exato do catálogo e HH:MM. A duração pode cruzar a meia-noite. A grade é interpretada em America/Sao_Paulo, rejeita sobreposições e não publica períodos não aprovados. O navegador atualiza Agora/A seguir a cada minuto; os dias filtram os cards apenas quando há grade válida.
- `php/data/institutional.php`: inserir parágrafos da história, caminho da fotografia em `assets/images/institutional/` e texto alternativo. O texto do carrossel mencionado na reunião não foi disponibilizado nas páginas oficiais consultadas.
- `COMMERCIAL_WHATSAPP`: número aprovado com 55, DDD e número. Sem número aprovado, o contato comercial continua apontando para telefone e e-mail oficiais.

A implementação está preparada; horários, sinopses, apresentadores, história, fotografia e WhatsApp permanecem dependentes de material aprovado. Não confundir estrutura implementada com conteúdo recebido.
