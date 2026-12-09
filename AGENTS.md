# Organização permanente deste projeto

- Nos ZIPs de apresentação, a página inicial deve se chamar `index.html`. Exportar com esse nome e manter os links internos e as instruções de abertura consistentes.

Preferência do cliente: manter todas as alterações organizadas por responsabilidade e tipo de arquivo.

- `public/index.php` é apenas a entrada web. Não colocar layout ou regras de negócio nele.
- Todo PHP interno fica em `php/`: inicialização e rotas na raiz, configurações em `config/`, dados em `data/`, páginas em `pages/` e componentes reutilizáveis em `partials/`.
- Imagens ficam em `public/assets/images/`, agrupadas por finalidade (`brand/`, `hero/` e novas categorias quando houver arquivos correspondentes).
- CSS fica em `public/assets/css/`; JavaScript em `public/assets/js/`. Não confundir JavaScript com Java.
- Não adicionar CSS/JavaScript inline aos templates. O exportador offline pode incorporar assets apenas nos artefatos gerados.
- Manter SQL em `database/`, documentação em `docs/`, ferramentas locais em `tools/` e verificações em `tests/`.
- Usar nomes descritivos, minúsculos e com hífens. Evitar arquivos de rascunho, cópias de segurança e dependências geradas no repositório.
- Referenciar PHP pelo caminho de `__DIR__`; nunca montar includes a partir de entrada do visitante.
- Ao mover arquivos, atualizar includes, URLs de imagens, referências em CSS, exportador, testes, CI e documentação.
- Antes de concluir mudanças estruturais, executar a verificação de sintaxe PHP, `php tests/smoke.php`, a validação JavaScript e a exportação offline. Verificar que os assets locais e as cinco páginas continuam acessíveis.
- O servidor deve usar `public/` como raiz web. Preservar a logo enviada, o foco na Fonte TV, o botão da Fonte FM autorizado em 03/11/2026 e os placeholders de informações ainda não confirmadas.
