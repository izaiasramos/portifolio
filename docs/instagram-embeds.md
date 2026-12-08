# Posts do Instagram incorporados (@izaiasdev)

Fachada leve: o visitante vê uma capa em WebP (tamanho fixo) e o embed oficial do Instagram (`blockquote` + `embed.js`) só carrega **no clique**. Perto da tela, o JS apenas faz `preconnect`. Nada do Instagram carrega no HTML inicial.

## Onde está
| O quê | Arquivo |
|---|---|
| Registro dos posts, colocações por artigo e bloco da home | `admin/src/InstagramEmbed.php` |
| Inserção nos artigos (no publicar do CMS) | `admin/src/Generator.php` (`renderPost`) e `admin/templates/post.php` |
| Estilo / comportamento | `assets/css/instagram-embed.css`, `assets/js/instagram-embed.js` |
| Capas | `assets/img/ig-*-360w.webp` e `-720w.webp` |
| Bloco "Dicas em vídeo" da home | `index.html`, entre `<!-- ig-embeds:start -->` e `<!-- ig-embeds:end -->` |

## Como adicionar ou trocar um post
1. Gere a capa em WebP (360 e 720 de largura) em `assets/img/` e inclua o post em `InstagramEmbed::EMBEDS` (permalink limpo, sem `?igsh`/UTM, e um resumo fiel ao conteúdo).
2. Para um artigo, inclua a colocação em `InstagramEmbed::PLACEMENTS` (slug, `anchor` com parte do texto do H2, `mode`, CTA e mensagem do WhatsApp).
3. Para a home, edite `InstagramEmbed::HOME` e rode `php scripts/render-home-embeds.php`.
4. Faça o deploy e, no CMS (`/admin`), clique em **Publicar** em qualquer post: o gerador refaz todos os artigos publicados, já com os embeds.

## Regras
- Os artigos do blog são gerados pelo CMS e não podem ser editados à mão (o publicar bloqueia quando o arquivo muda fora do CMS).
- Se o título (`anchor`) não existir no artigo, o embed simplesmente não é inserido.
- Tracking: `data-section` / `data-button` no padrão do site, mais o evento `ig_embed_play` no `dataLayer`.
- Privacidade: a página `/privacidade/` cita o conteúdo incorporado do Instagram.
- Validação: `php admin/validate.php`.
