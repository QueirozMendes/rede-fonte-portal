# Rede Fonte · Portal Fonte TV

Site original em PHP, HTML, CSS e JavaScript. Home editorial e páginas institucionais com a logo fornecida pelo cliente. Sem frameworks, sem código do site anterior e sem publicação em produção. O escopo permanece exclusivamente Fonte TV.

## Executar

Requer PHP 8.1+:

```sh
php -S 127.0.0.1:8080 -t public
```

Abra http://127.0.0.1:8080. O servidor embutido é apenas para desenvolvimento. Na hospedagem, o document root deve apontar exclusivamente para `public/`, mantendo configuração, ferramentas e testes fora do acesso web.

## Páginas

| Página | Endereço |
| --- | --- |
| Início | `index.php` |
| A Rede Fonte | `index.php?pagina=rede` |
| Fonte TV e catálogo | `index.php?pagina=tv` |
| Anuncie | `index.php?pagina=anuncie` |
| Contato | `index.php?pagina=contato` |

A seleção de página usa uma lista fechada e responde 404 para rotas desconhecidas. A logo é o PNG original enviado pelo cliente. Textos institucionais, contatos e nomes do catálogo vêm das páginas oficiais indicadas, com origem documentada em `docs/fontes-oficiais.md`. A lista de títulos não confirma a grade atual.

## Experiência

- Cabeçalho fixo com menu institucional expansível, teclado e Escape; navegação útil sem JavaScript.
- Imagem conceitual otimizada em WebP, faixa tipográfica em movimento, revelações durante leitura, órbitas e realces interativos.
- Transições entre páginas em navegadores compatíveis com View Transitions; navegação normal nos demais.
- Preferência `prefers-reduced-motion` respeitada e controle adicional no rodapé. Somente essa preferência visual pode ser salva localmente.
- Player placeholder sem URL ou reprodução fictícia; modo ampliado e Escape.
- Grade demonstrativa com sete dias, sem horários inventados; seleção por teclado.
- Catálogo pesquisável com normalização de acentos e estado sem resultados.
- Links reais de telefone e e-mail. O formulário de contato valida campos e abre um rascunho no aplicativo de e-mail; não envia nem armazena mensagens. Não há backend de formulário ou integração SMTP nesta versão.

## Estrutura

- `public/`: entrada web mínima; é a raiz pública do servidor.
- `public/assets/images/brand/` e `hero/`: marca e imagem da abertura.
- `public/assets/css/`: arquivos de estilo separados.
- `public/assets/js/`: JavaScript do navegador.
- `php/`: todo o PHP interno, separado em `config/`, `data/`, `pages/` e `partials/`.
- `php/config/database.php`: fábrica PDO para uma futura camada de dados; a home não chama o banco.
- `database/schema.sql`: MySQL 8+ para programas, horários e notícias, sem seeds fictícias.
- `tools/export-preview.php`: apresentação HTML offline com páginas ligadas entre si.
- `tests/smoke.php`: renderização, URLs internas, assets, catálogo e rota 404.
- `docs/`: roteiro, origem das informações e arte conceitual.

## Apresentação offline

```sh
php tools/export-preview.php /pasta/fonte-tv-apresentacao.html
```

O comando grava cinco HTMLs na pasta existente: a home com o nome informado, `rede.html`, `tv.html`, `anuncie.html` e `contato.html`. Cada página incorpora seus estilos, JavaScript, logo e imagem; mantenha os cinco arquivos juntos para navegar entre eles sem internet. Telefones, e-mail, mapa e links de fontes oficiais abrem serviços externos conforme a escolha do visitante. Reexporte após mudanças.

## Verificação

```sh
php tests/smoke.php
node --check public/assets/js/site.js
```

Valide também os PHPs com `php -l`. O workflow executa essas verificações e a exportação. Revisão manual: desktop e celular, menu principal e submenu com Escape, busca com e sem resultados, navegação entre páginas, player ampliado e preferência de movimento. O formulário não deve ser enviado durante QA.

## Dados ainda pendentes

Player oficial, horários e sinopses atualizados, fotos autorizadas de programas e notícias aprovadas. A imagem do estúdio é conceitual, gerada por IA, e está identificada. Cores, composição e artes são proposta visual, sujeita à validação da emissora. Não se presume audiência, preços, patrocínios ou cobertura atual além da descrição atribuída à fonte oficial.

## MySQL futuro

Criar uma base, aplicar `database/schema.sql` e definir no ambiente as variáveis de `.env.example` (não há carregamento automático de `.env`). Usar a fábrica retornada por `php/config/database.php` com consultas preparadas na camada de acesso a dados futura. Não salvar credenciais no repositório. Datas editoriais devem ser armazenadas em UTC; a grade mantém fuso explícito. A futura camada de programação deve tratar horários que atravessam a meia-noite. Não há administração ou autenticação nesta entrega.

## Padrão permanente de organização

A árvore completa e as orientações para hospedagem estão em `docs/estrutura.md`. O arquivo `AGENTS.md` registra a preferência do cliente para manter essa separação em todas as próximas alterações. O código do servidor fica fora de `public/`; imagens, CSS e JavaScript ficam em pastas próprias. A apresentação offline continua sendo um artefato exportado, sem alterar essa organização.
