# Fonte TV

Primeira versão original em PHP, HTML, CSS e JavaScript, sem dependências de produção e sem código do site anterior.

## Executar localmente

Requer PHP 8.1 ou superior. Na raiz do repositório:

```sh
php -S 127.0.0.1:8080 -t public
```

Abra http://127.0.0.1:8080. O servidor embutido é apenas para desenvolvimento. Na hospedagem PHP, o document root deve apontar exclusivamente para `public/`, mantendo configuração e demais arquivos fora do acesso web. Esta entrega não publica em produção.

## Organização

- `public/`: entrada web, CSS responsivo e JavaScript de menu e seleção de dias.
- `app/`: bootstrap, escape HTML e conteúdo editorial provisório.
- `templates/`: cabeçalho e rodapé reutilizáveis.
- `config/database.php`: fábrica de conexão PDO, ainda não utilizada pela página.
- `database/schema.sql`: base futura para programas, horários e notícias em MySQL 8+.
- `tests/smoke.php`: verificação de renderização e integridade dos placeholders.

## Dados pendentes

Identidade visual e artes são provisórias e originais. Não há notícias, nomes de programas, horários, apresentadores, contatos ou redes inventados. Os espaços correspondentes estão identificados. O destaque de transmissão é um placeholder sem URL, sem reprodução e sem indicador falso de sinal ao vivo. Os sete dias exibem o estado de grade não confirmada. O menu funciona sem JavaScript; com JavaScript, há menu móvel recolhível e seleção de dia.

Antes de disponibilizar ao público, substituir os espaços reservados por dados oficiais aprovados, validar a identidade visual e fornecer o player oficial. A integração do player é futura: a versão atual não aceita nem incorpora URLs externas. Revisar as permissões de incorporação quando o provedor for definido.

## MySQL futuro

A página funciona sem banco. Para integrar, criar uma base, aplicar `database/schema.sql` e definir as variáveis de ambiente de `.env.example`. Não há carregador automático de `.env`. Chamar a fábrica retornada por `config/database.php` na camada de acesso a dados futura, com consultas preparadas. Não colocar credenciais no repositório. Não há seeds fictícias, login ou administração. Datas editoriais devem ser armazenadas em UTC; a grade mantém um fuso explícito por entrada. Horários que atravessam a meia-noite devem ser tratados pela futura camada de programação.

## Verificar

```sh
php tests/smoke.php
```

Validar também cada arquivo com `php -l`. O workflow do GitHub executa essas verificações em pushes e pull requests. Revisão manual em 390px, 768px e 1440px: teclado, menu com Escape, seleção dos sete dias, leitura sem JavaScript e ausência de rolagem horizontal da página (a lista de dias pode rolar).
