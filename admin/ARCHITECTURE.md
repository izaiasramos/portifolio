# CMS do blog

## Escopo

O painel usa PHP e MySQL somente para administração. As páginas públicas continuam sendo arquivos HTML estáticos.

## Publicação

1. O editor salva um rascunho no MySQL.
2. A prévia é renderizada pelo mesmo template da publicação, sem alterar arquivos públicos.
3. Ao publicar, o gerador cria os arquivos em staging e os valida.
4. Um lock impede duas publicações simultâneas.
5. Os arquivos são substituídos por rename atômico:
   - `blog/<slug>/index.html`
   - `blog/index.html`
   - `sitemap.xml`
6. O manifesto registra caminho, post e SHA-256 da última versão gerada.
7. Se o arquivo público tiver sido editado depois da geração, a publicação é bloqueada para evitar perda de trabalho.

## Fonte de dados

`cms_posts` é a fonte editorial. O corpo é HTML sanitizado por allowlist para preservar parágrafos, headings, listas, links, callouts e blockquotes já usados pelo blog.

O campo `related_json` aceita cards de posts e links internos, pois a seção atual mistura essas duas opções. `faq_json` é opcional e só gera marcação quando as perguntas também aparecem visualmente.

## Importação inicial

A importação usa DOMDocument/DOMXPath, nunca regex sobre o documento inteiro. Ela:

- descobre `blog/*/index.html`;
- extrai SEO, JSON-LD, hero, metadados, corpo, relacionados, lead magnet, CTA e tracking;
- combina cada página com o card correspondente em `blog/index.html`;
- armazena o SHA-256 do original;
- importa como publicado, mas não reescreve os arquivos durante a importação;
- pode ser executada novamente sem duplicar posts.

## Segurança

- PDO e consultas preparadas;
- `password_hash` e `password_verify`;
- sessão estrita com cookies HttpOnly, Secure em HTTPS e SameSite Strict;
- token CSRF em qualquer operação de escrita;
- rate limit de login por e-mail e hash do IP;
- upload validado por tamanho, MIME real, extensão e dimensões;
- diretório de uploads sem execução de PHP;
- conteúdo HTML sanitizado;
- auditoria e revisões antes de salvar/publicar;
- configuração real fora do Git.

## Configuração na Locaweb

1. Criar um banco MySQL pelo painel.
2. Copiar `admin/config.example.php` para `admin/config.php` e preencher as credenciais.
3. Preferencialmente mover a configuração para fora de `public_html` e ajustar `bootstrap.php`.
4. Abrir `/admin/install.php`, criar o primeiro usuário e importar os posts.
5. Remover ou bloquear o instalador automaticamente após a conclusão.
6. Confirmar que o processo PHP pode escrever em `blog/`, `sitemap.xml` e `assets/img/blog/`.

A publicação imediata não usa cron. O cron limitado da hospedagem compartilhada pode ser usado apenas para backup periódico.
