# Movimento e acabamento — 09/11/2026

Camada progressiva em `public/assets/css/motion.css` e `public/assets/js/motion.js`, carregada depois da base visual em todas as páginas.

- Entrada sequenciada dos elementos da abertura.
- Entrada dos títulos por palavra, preservando o texto e sua seleção.
- Entrada dos cards e conteúdos institucionais ao chegar à área visível.
- Profundidade suave do fundo da TV e do banner durante a rolagem, apenas em computadores com mouse e telas maiores.
- Luz acompanhando o cursor e inclinação de até aproximadamente um grau em cards, com retorno ao sair.
- Reflexo nos botões ao passar o mouse ou navegar por teclado.
- Acabamento de bordas, sombras, linhas e iluminação das seções.

Não há bloqueio, aceleração ou substituição da rolagem nativa. A transmissão, o player, os banners e os dados editoriais não são substituídos por animações. Nenhum novo asset remoto ou biblioteca foi adicionado.

A preferência por movimento reduzido desativa os efeitos por padrão. No rodapé, Ativar efeitos visuais permite uma escolha explícita apenas para este site; Reduzir movimento os desativa novamente. A escolha é salva localmente quando o navegador permite. Nenhuma configuração do sistema operacional é alterada. Conteúdo permanece visível se JavaScript ou observadores não estiverem disponíveis. No celular não há inclinação de cards nem parallax; as entradas são leves. Eventos de mouse e rolagem são agrupados em requestAnimationFrame, e os efeitos são suspensos quando a aba fica oculta.
