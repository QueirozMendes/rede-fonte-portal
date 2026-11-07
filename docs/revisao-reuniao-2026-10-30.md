# Revisão da reunião de 30/10/2026

Pedidos identificados pela transcrição completa da gravação e conferência de trechos visuais. A gravação e a transcrição bruta permanecem fora do repositório.

| Trecho | Pedido | Resultado |
| --- | --- | --- |
| 03:24–09:28 | Boas-vindas e frase institucional; TV na abertura, ampliável, com prévia sem áudio | Layout e diálogo implementados. A URL HLS publicada no site antigo retornou HTTP 404; não foi configurada uma URL presumida. `TV_STREAM_URL` aceita o endereço oficial quando for fornecido. |
| 08:24–11:12 | Tirar rótulos de demonstração e conteúdos institucionais do começo | Removidos a faixa superior da home, o complemento “TV & institucional”, “nova experiência digital”, atalhos e blocos repetidos. |
| 13:12–17:36 | Botão fixo da Fonte FM e prevenção de conflito de áudio | Inclusão confirmada pelo usuário em 03/11. Áudio identificado em fontefm.com, integrado sem autoplay; abrir TV pausa rádio. Um único elemento de vídeo é movido entre home e diálogo. |
| 18:00–20:08 | Cards Agora e A seguir | Cards montados, sem atribuir programas ao horário atual sem a grade oficial. |
| 20:16–24:08 | Carrossel único de programas com detalhes, sem blocos duplicados | Catálogo oficial com 25 títulos e diálogo de detalhes, acessível por teclado e Escape. Artes tipográficas provisórias; sinopses, apresentadores, capas e horários não foram inventados. |
| 21:04–22:56 | Marca Rede Fonte News e duas últimas notícias sincronizadas | Logo oficial e API WordPress pública verificadas. Cache de cinco minutos, atualização na página e último resultado real como fallback. Links levam à publicação completa no portal. |
| 24:16–24:48 | CTA comercial com WhatsApp | CTA comercial incluído, mantendo telefone e e-mail confirmados. `COMMERCIAL_WHATSAPP` habilita o botão direto quando houver número aprovado para a Rede Fonte. O WhatsApp de atendimento da rádio não foi usado como se fosse da TV. |
| 26:32–30:00 | Menu simples; missão, visão e valores perto do rodapé; história institucional | Menu simplificado e institucional no fim da home. A página institucional permanece. O texto histórico e a imagem oficial citados na reunião ainda precisam ser fornecidos. |
| 30:08–32:36 | Página Fonte TV e nome Rede Fonte News no menu | Página preservada com acesso ao mesmo player ampliado. Portal de notícias identificado por extenso. A animação de apenas um símbolo da marca foi tratada como refinamento posterior, conforme a reunião. |

## Integrações e validações

- Rádio: `https://fontefm.com/` publica o áudio `https://centova2.svdns.com.br:20082/stream`; resposta `200 audio/aac`, reprodução confirmada no navegador.
- Notícias: `https://redefontenews.com.br/wp-json/wp/v2/posts?per_page=2&_embed=1`; atualização real confirmada em 07/11/2026. Apenas títulos, imagens e links; sem cópia integral dos artigos.
- TV: o chunklist publicado em `https://redefonte.com.br/site/` e o manifesto do mesmo stream retornaram 404 em 03/11/2026. O estado indisponível é explícito; o funcionamento com o sinal oficial ainda depende de URL válida e teste no provedor.
- HLS.js 1.7.4: biblioteca obtida do registro npm oficial, arquivo e licença em `public/assets/js/vendor/`. Só é carregada quando há URL HTTPS de TV configurada. Não é código do site anterior.
- Grade: os sete dias mudam a seleção da interface, mas não filtram uma grade inexistente. A página informa que o catálogo não representa uma grade aprovada.
- Contato: continua preparando rascunho no aplicativo do visitante. Nenhuma mensagem foi enviada e nenhuma integração SMTP foi presumida.

## Servidor

Requer PHP 8.1+, HTTPS habilitado com OpenSSL e cadeia de certificados confiável para atualizar notícias. Nunca desabilitar verificação TLS. Permitir escrita em `var/cache/` para persistência do cache; sem escrita, a página continua exibindo o snapshot confirmado, e a API tenta consultar a fonte sem persistir o resultado. A raiz web continua sendo `public/`.

O HTML de apresentação contém todos os estilos, scripts e imagens locais. Conteúdo estático e navegação funcionam sem internet. Rádio, TV, links do portal e contato dependem de conexão ou do aplicativo apropriado. A apresentação não consulta a API PHP nem atualiza as notícias automaticamente.
