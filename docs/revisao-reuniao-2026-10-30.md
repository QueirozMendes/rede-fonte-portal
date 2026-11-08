# Revisão da reunião de 30/10/2026

Pedidos identificados pela transcrição completa da gravação e conferência de trechos visuais. A gravação e a transcrição bruta permanecem fora do repositório.

| Trecho | Pedido | Resultado |
| --- | --- | --- |
| 03:24–09:28 | Boas-vindas e frase institucional; TV na abertura, ampliável, com prévia sem áudio | Sinal enviado pelo usuário em 07/11 configurado e reproduzido no navegador, inclusive no diálogo ampliado. `TV_STREAM_URL` permite substituir o endereço. |
| 08:24–11:12 | Tirar rótulos de demonstração e conteúdos institucionais do começo | Removidos a faixa superior da home, o complemento “TV & institucional”, “nova experiência digital”, atalhos e blocos repetidos. |
| 13:12–17:36 | Botão fixo da Fonte FM e prevenção de conflito de áudio | Inclusão confirmada pelo usuário em 03/11. Áudio identificado em fontefm.com, integrado sem autoplay; abrir TV pausa rádio. Um único elemento de vídeo é movido entre home e diálogo. |
| 18:00–20:08 | Cards Agora e A seguir | Cards e cálculo de Agora/A seguir implementados com validade editorial, virada do dia e fuso de Brasília. Conteúdo real depende da grade aprovada. |
| 20:16–24:08 | Carrossel único de programas com detalhes, sem blocos duplicados | Catálogo oficial com 25 títulos e diálogo de detalhes, acessível por teclado e Escape. 19 capas oficiais verificadas e seis artes provisórias identificadas. Detalhes com imagem e acesso à transmissão também na página TV. Sinopses, apresentadores e horários não foram inventados. |
| 21:04–22:56 | Marca Rede Fonte News e duas últimas notícias sincronizadas | Logo oficial e API WordPress pública verificadas. Cache de cinco minutos, atualização na página e último resultado real como fallback. Links levam à publicação completa no portal. |
| 24:16–24:48 | CTA comercial com WhatsApp | CTA comercial incluído, mantendo telefone e e-mail confirmados. `COMMERCIAL_WHATSAPP` habilita o botão direto quando houver número aprovado para a Rede Fonte. O WhatsApp de atendimento da rádio não foi usado como se fosse da TV. |
| 26:32–30:00 | Menu simples; missão, visão e valores perto do rodapé; história institucional | Menu simplificado e institucional no fim da home. A página institucional permanece. Composição lateral da história implementada, com campos para parágrafos e fotografia. O texto histórico e a imagem citados na reunião ainda precisam ser fornecidos. |
| 30:08–32:36 | Página Fonte TV e nome Rede Fonte News no menu | Página preservada com acesso ao mesmo player ampliado. Portal de notícias identificado por extenso. Animação somente do símbolo da marca concluída em 08/11, respeitando movimento reduzido. Banner oficial substitui a imagem conceitual na página TV. |

## Integrações e validações

- Rádio: `https://fontefm.com/` publica o áudio `https://centova2.svdns.com.br:20082/stream`; resposta `200 audio/aac`, reprodução confirmada no navegador.
- Notícias: `https://redefontenews.com.br/wp-json/wp/v2/posts?per_page=2&_embed=1`; atualização real confirmada em 07/11/2026. Apenas títulos, imagens e links; sem cópia integral dos artigos.
- TV: o endereço consultado em 03/11 retornou 404 naquela data. Em 07/11/2026, o usuário forneceu `https://59fb88a1b1108.streamlock.net/fonte/_definst_/fontetv/chunklist_w1224511652.m3u8`: HTTP 200, CORS permitido e reprodução confirmada no navegador em 1280 × 720. Player ampliado com som, rádio pausada e apenas um elemento de vídeo. A disponibilidade futura depende do provedor; substituir `TV_STREAM_URL` se o endereço mudar.
- HLS.js 1.7.4: biblioteca obtida do registro npm oficial, arquivo e licença em `public/assets/js/vendor/`. Só é carregada quando há URL HTTPS de TV configurada. Não é código do site anterior.
- Grade: os sete dias filtram a programação quando houver grade aprovada e válida. Sem ela, exibem o catálogo identificado, sem horários presumidos. Serviço e testes cobrem validade, sobreposição e meia-noite.
- Contato: continua preparando rascunho no aplicativo do visitante. Nenhuma mensagem foi enviada e nenhuma integração SMTP foi presumida.

## Servidor

Requer PHP 8.1+, HTTPS habilitado com OpenSSL e cadeia de certificados confiável para atualizar notícias. Nunca desabilitar verificação TLS. Permitir escrita em `var/cache/` para persistência do cache; sem escrita, a página continua exibindo o snapshot confirmado, e a API tenta consultar a fonte sem persistir o resultado. A raiz web continua sendo `public/`.

O HTML de apresentação contém todos os estilos, scripts e imagens locais. Conteúdo estático e navegação funcionam sem internet. Rádio, TV, links do portal e contato dependem de conexão ou do aplicativo apropriado. A apresentação não consulta a API PHP nem atualiza as notícias automaticamente.

Materiais ainda necessários e instruções de inserção: `conteudo-editorial.md`.
