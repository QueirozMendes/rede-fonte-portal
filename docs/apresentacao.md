# Apresentação da revisão — Rede Fonte

Extraia todo o ZIP. Abra `fonte-tv-apresentacao.html` no navegador e mantenha `rede.html`, `tv.html`, `anuncie.html` e `contato.html` na mesma pasta.

## Roteiro

1. **Abertura:** boas-vindas e espaço da TV já no topo, conforme a reunião. “Explorar programação” leva direto ao catálogo.
2. **Fonte FM:** o botão no cabeçalho inicia e pausa o áudio oficial sem abrir outra página. Exige internet.
3. **Ampliar TV:** abre o mesmo player em um diálogo, pausando a rádio. O sinal fornecido pelo usuário está configurado; exige internet e disponibilidade do provedor.
4. **Agora e A seguir:** os cards estão prontos para receber os dados da grade. Não foram atribuídos programas ou horários sem confirmação.
5. **Programação:** selecione os dias, navegue pelas capas oficiais e provisórias identificadas e clique em um programa para abrir os detalhes. Os títulos e 23 capas são oficiais. Duas capas, sinopses, apresentação e horários ainda precisam ser fornecidos.
6. **Rede Fonte News:** duas publicações reais com a data da consulta e links para os textos completos. No PHP, existe atualização por API; neste HTML, a amostra é fixa e não finge atualização offline.
7. **Anuncie e institucional:** CTA comercial seguido por missão, visão e valores, perto do rodapé. O número de WhatsApp da TV e o conteúdo histórico continuam pendentes.
8. **Páginas internas:** A Rede Fonte, Fonte TV, Anuncie e Contato permanecem acessíveis pelo menu simplificado.

A apresentação visual funciona sem servidor. Áudio, transmissão, notícias completas, telefone, mapa e e-mail dependem de internet ou dos aplicativos correspondentes. O formulário apenas prepara um rascunho de e-mail. Nada foi publicado em produção.

## Banners de programação

A vitrine alterna os programas a cada oito segundos, com controles e pausa. Com movimento reduzido, a troca é manual. Quando houver grade válida, o banner acompanha o programa no ar; até lá, é identificado como vitrine. A sincronização da grade pelo servidor é exclusiva da versão PHP.

## Abertura com TV ao fundo

A transmissão ao vivo inicia automaticamente no fundo da abertura, sem áudio, com camada escura para leitura. O play ao lado de Explorar programação abre a TV com som. Pausar vídeo e Retomar vídeo controlam o fundo, independentemente dos efeitos visuais. Se o navegador bloquear a reprodução automática, use Retomar vídeo. A reprodução exige internet e sinal disponível; Tentar novamente permite reconectar em caso de indisponibilidade.

## Efeitos de apresentação

Percorra a página para ver as entradas dos títulos e dos cards. No computador, passe o mouse sobre as capas e os botões. Os efeitos respeitam a preferência por movimento reduzido do sistema e o controle do rodapé; por isso podem aparecer desativados em alguns dispositivos.
