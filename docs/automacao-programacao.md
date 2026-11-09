# Automação dos banners e da programação

## Funcionamento

- Sem horário aprovado no momento: banner de vitrine alterna os títulos do catálogo a cada oito segundos. Não indica que o programa está no ar. Há controles anterior/próximo e pausa.
- Com programa no ar na grade aprovada: banner mostra sua capa, nome e intervalo de exibição. A rotação da vitrine fica suspensa; a troca ocorre no limite entre programas.
- Os cards Agora/A seguir acompanham os mesmos eventos, inclusive na virada do dia. Horário de Brasília.
- O navegador consulta `public/api/programming.php` a cada minuto e ao retornar à aba. Alterações na grade entram sem recarregar a página. O relógio é sincronizado com o servidor.
- A próxima atualização é agendada para o início/fim mais próximo de um programa, limitada a um minuto. Uma aba suspensa ou um navegador ocupado pode atrasar o temporizador; o estado é recalculado ao retomar.
- Ao falhar a conexão, não prolonga o horário de nenhum programa. Se não houver evento válido, volta à vitrine identificada.
- Movimento reduzido desativa a rotação e as animações; a troca manual continua disponível. Hover, foco, pausa e aba oculta interrompem a vitrine. A grade continua determinando as mudanças editoriais mesmo com movimento reduzido.
- O botão Conhecer programa abre os detalhes do banner selecionado. Assistir à TV abre o player único, preservando o controle de áudio com a rádio.

## Dados necessários

A grade oficial ainda não foi fornecida. Preencher `php/data/schedule.php` com validade e horários aprovados, seguindo `conteudo-editorial.md`. Capas e detalhes vêm de `php/data/programs.php`. Não há painel administrativo nem descoberta automática da grade a partir do sinal HLS.

O HTML de apresentação contém a vitrine e a grade disponível na exportação, sem consultar a API PHP. Reexportar quando os dados forem alterados. A apresentação utiliza o relógio do dispositivo; o site PHP sincroniza com o servidor.

## Arquivos

- `php/partials/program-banner.php`: composição inicial do banner.
- `public/assets/js/programming.js`: rotação, controles e seleção de eventos.
- `public/assets/js/broadcast.js`: atualização dos cards, sincronização e temporizadores.
- `public/api/programming.php`: somente leitura da grade validada; não precisa de banco ou tarefa agendada no servidor.
- `tests/programming.js` e `tests/schedule.php`: limites de horário, pausas, validade e prioridade da grade.

Nenhuma grade de exemplo foi publicada. A automação está implementada; sua identificação do programa no ar depende da grade real.

## Banners dos dois cards

Os cards da seção Na nossa tela sempre exibem artes dos programas. Com grade válida, mostram o programa no ar e o próximo, usando primeiro a versão horizontal. Sem evento aprovado, apresentam Momento de Fé e Fábio Sousa Com Você como destaques do catálogo, com rótulos Em destaque e Conheça também, sem atribuir horários. Os botões Ampliar transmissão e Explorar a grade foram preservados. A composição exibe as imagens integralmente acima dos textos, inclusive na apresentação HTML.
