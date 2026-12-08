<?php

declare(strict_types=1);
require __DIR__ . '/src/bootstrap.php';

use Portfolio\Cms\Generator;
use Portfolio\Cms\HtmlSanitizer;
use Portfolio\Cms\Validation;

$failures = [];
$assert = static function (bool $condition, string $message) use (&$failures): void { if (!$condition) $failures[] = $message; };
$fixture = [
    'id'=>1,'slug'=>'post-de-validacao','status'=>'published','title'=>'Post de validação','seo_title'=>'Post de validação | Izaias Ramos','meta_description'=>'Descrição técnica do artigo usado para validar o gerador estático do blog.','hero_summary'=>'Resumo visível do artigo de validação.','category_label'=>'Testes','index_summary'=>'Resumo exibido no índice.','content_html'=>'<h2>Conteúdo</h2><p>Texto com <strong>destaque</strong>.</p>','reading_minutes'=>3,'author_name'=>'Izaias Ramos','og_title'=>'Post de validação','og_description'=>'Descrição social','og_image'=>'https://www.izaiasbessa.com.br/assets/img/og-izaias-bessa-dev.jpg','twitter_title'=>'Post de validação','twitter_description'=>'Descrição social','twitter_image'=>'https://www.izaiasbessa.com.br/assets/img/og-izaias-bessa-dev.jpg','wa_intent_nav'=>'blog','wa_intent_cta'=>'blog','cta_title'=>'Converse comigo','cta_body'=>'Envie sua dúvida.','cta_secondary_href'=>'../../#services','cta_secondary_label'=>'Ver serviços','lead_magnet_enabled'=>1,'lead_magnet_type'=>'checklist','lead_magnet_icon'=>'PDF','lead_magnet_title'=>'Material','lead_magnet_description'=>'Receba por e-mail.','lead_magnet_button_label'=>'Enviar PDF','related_json'=>'[]','faq_json'=>'[{"question":"Pergunta?","answer":"Resposta."}]','noindex'=>0,'published_at'=>'2026-11-03 10:00:00','modified_at'=>'2026-11-03 10:30:00',
];
$html=(new Generator())->renderPost($fixture);
$assert(str_contains($html,'<link rel="canonical" href="https://www.izaiasbessa.com.br/blog/post-de-validacao/"'),'Canonical ausente.');
$assert(str_contains($html,'"@type": "BlogPosting"'),'BlogPosting ausente.');
$assert(str_contains($html,'"@type": "FAQPage"'),'FAQPage ausente.');
$assert(str_contains($html,'data-section="post-post-de-validacao-cta-final"'),'Tracking do CTA ausente.');
$assert(str_contains($html,'data-pdf-type="checklist"'),'Lead magnet ausente.');
$assert(str_contains($html,'<script src="../../assets/js/main.js" defer>'),'main.js defer ausente.');
$dom=new DOMDocument();libxml_use_internal_errors(true);$assert($dom->loadHTML($html),'HTML gerado inválido.');libxml_clear_errors();
$embedFixture=array_merge($fixture,['slug'=>'dominio-hospedagem-guia-pme','content_html'=>'<p>Intro.</p><h2>A regra de ouro: o domínio fica no seu CPF ou CNPJ</h2><p>Primeiro parágrafo.</p><p>Segundo.</p><h2>Hospedagem</h2><p>Fim.</p>']);
$embedHtml=(new Generator())->renderPost($embedFixture);
$assert(str_contains($embedHtml,'data-ig-embed="reel-teste-10s"'),'Embed do Instagram não foi inserido.');
$assert(str_contains($embedHtml,'data-ig-permalink="https://www.instagram.com/reel/DgYQseQxnMu/"'),'Permalink do embed deve ser limpo.');
$assert(!str_contains($embedHtml,'DgYQseQxnMu/?'),'Permalink do embed não pode ter parâmetros.');
$assert(strpos($embedHtml,'Primeiro parágrafo.</p><figure')!==false,'Embed deve entrar depois do primeiro parágrafo do H2.');
$assert(str_contains($embedHtml,'instagram-embed.js') && str_contains($embedHtml,'instagram-embed.css'),'Assets do embed ausentes no post com embed.');
$assert(!str_contains($embedHtml,'instagram.com/embed.js'),'embed.js do Instagram não pode carregar no HTML inicial.');
$assert(!str_contains($html,'instagram-embed.js'),'Post sem colocação não deve carregar assets do embed.');
$dirty='<p onclick="alert(1)">Seguro <script>alert(1)</script><a href="javascript:alert(1)">link</a></p><div class="blog-callout">Ok</div>';
$clean=HtmlSanitizer::clean($dirty);
$assert(!str_contains($clean,'onclick'),'Sanitizador manteve evento.');$assert(!str_contains($clean,'javascript:'),'Sanitizador manteve javascript URL.');$assert(!str_contains($clean,'<script'),'Sanitizador manteve script.');$assert(str_contains($clean,'blog-callout'),'Sanitizador removeu callout permitido.');
[$valid,$errors]=Validation::post(array_merge($fixture,['content_html'=>$fixture['content_html'],'related_json'=>'[]','faq_json'=>'[]','lead_magnet_enabled'=>'1']));$assert($errors===[],'Fixture válida foi rejeitada: '.json_encode($errors));
[$invalid,$invalidErrors]=Validation::post(array_merge($fixture,['slug'=>'slug ok','wa_intent_nav'=>'intent-inexistente','og_image'=>'javascript:alert(1)','content_html'=>'']));$assert(isset($invalidErrors['wa_intent_nav']),'Intent inválida não foi rejeitada.');$assert(isset($invalidErrors['og_image']),'Imagem insegura não foi rejeitada.');$assert(isset($invalidErrors['content_html']),'Conteúdo vazio não foi rejeitado.');
$sitemap=(new Generator())->renderSitemap([$fixture]);$assert(str_contains($sitemap,'/cases/jessica-lopes/'),'Sitemap perdeu URL não-blog.');$assert(str_contains($sitemap,'/blog/post-de-validacao/'),'Sitemap não incluiu post.');$assert(!str_contains($sitemap,'/blog/como-escolher-desenvolvedor-pme/'),'Sitemap manteve post antigo fora da lista publicada de teste.');
if ($failures !== []) { fwrite(STDERR,"Falhas:\n- ".implode("\n- ",$failures)."\n"); exit(1); }
echo "Validação concluída: templates, SEO, tracking, sanitização e sitemap estão consistentes.\n";
