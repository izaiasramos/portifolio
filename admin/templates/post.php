<?php
/** @var array $post */
/** @var array $related */
/** @var array $faq */
/** @var array $site */
/** @var string $canonical */
/** @var string $publishedIso */
/** @var string $modifiedIso */
/** @var string $displayDate */
/** @var string $trackingPrefix */
/** @var bool $hasEmbed */
/** @var string $embedVersion */
$e = static fn(mixed $value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$json = static fn(array $value): string => json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
$articleSchema = ['@context'=>'https://schema.org','@type'=>'BlogPosting','headline'=>$post['title'],'description'=>$post['meta_description'],'url'=>$canonical,'datePublished'=>$publishedIso,'dateModified'=>$modifiedIso,'inLanguage'=>'pt-BR','author'=>['@type'=>'Person','name'=>$post['author_name'],'url'=>$site['author_url']],'publisher'=>['@type'=>'Person','name'=>$site['author_name'],'url'=>$site['author_url']],'mainEntityOfPage'=>['@type'=>'WebPage','@id'=>$canonical],'image'=>$post['og_image']];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= $e($post['seo_title']) ?></title>
  <meta name="description" content="<?= $e($post['meta_description']) ?>" />
  <meta name="robots" content="<?= !empty($post['noindex']) ? 'noindex, follow' : 'index, follow, max-image-preview:large' ?>" />
  <meta name="author" content="<?= $e($post['author_name']) ?>" />
  <link rel="canonical" href="<?= $e($canonical) ?>" />
  <link rel="icon" type="image/svg+xml" href="../../assets/favicon.svg" />
  <meta name="theme-color" content="#0a0a0f" />
  <meta property="og:locale" content="pt_BR" />
  <meta property="og:type" content="article" />
  <meta property="og:title" content="<?= $e($post['og_title'] ?: $post['title']) ?>" />
  <meta property="og:description" content="<?= $e($post['og_description'] ?: $post['meta_description']) ?>" />
  <meta property="og:url" content="<?= $e($canonical) ?>" />
  <meta property="og:site_name" content="<?= $e($site['site_name']) ?>" />
  <meta property="og:image" content="<?= $e($post['og_image']) ?>" />
  <meta property="article:published_time" content="<?= $e($publishedIso) ?>" />
  <meta property="article:modified_time" content="<?= $e($modifiedIso) ?>" />
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="<?= $e($post['twitter_title'] ?: $post['title']) ?>" />
  <meta name="twitter:description" content="<?= $e($post['twitter_description'] ?: $post['meta_description']) ?>" />
  <meta name="twitter:image" content="<?= $e($post['twitter_image'] ?: $post['og_image']) ?>" />
  <script type="application/ld+json"><?= $json($articleSchema) ?></script>
<?php if ($faq !== []): $faqSchema=['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>array_map(static fn(array $item): array => ['@type'=>'Question','name'=>(string)($item['question']??''),'acceptedAnswer'=>['@type'=>'Answer','text'=>(string)($item['answer']??'')]],$faq)]; ?>
  <script type="application/ld+json"><?= $json($faqSchema) ?></script>
<?php endif; ?>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link rel="dns-prefetch" href="https://www.googletagmanager.com" />
  <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&amp;family=Fira+Code:wght@400;500&amp;display=swap" onload="this.onload=null;this.rel='stylesheet'" />
  <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&amp;family=Fira+Code:wght@400;500&amp;display=swap" /></noscript>
  <link rel="stylesheet" href="../../assets/css/main.css" />
  <link rel="stylesheet" href="../blog.css" />
<?php if (!empty($hasEmbed)): ?>
  <link rel="stylesheet" href="../../assets/css/instagram-embed.css?v=<?= $e($embedVersion) ?>" />
<?php endif; ?>
</head>
<body>
<nav><div class="container nav-inner"><a href="../../" class="nav-logo">izaias<span>.dev</span></a><ul class="nav-links"><li><a href="../" data-section="<?= $e($trackingPrefix) ?>-nav" data-button="Voltar Blog">← Blog</a></li><li><a href="../../#services" data-section="<?= $e($trackingPrefix) ?>-nav" data-button="Servicos">Serviços</a></li><li><a href="https://wa.me/<?= $e($site['whatsapp_number']) ?>" target="_blank" rel="noopener" data-wa-intent="<?= $e($post['wa_intent_nav']) ?>" class="nav-cta" data-section="<?= $e($trackingPrefix) ?>-nav" data-button="WhatsApp Topo">WhatsApp</a></li></ul></div></nav>
<section class="blog-hero"><div class="container"><a href="../" class="blog-back" data-section="<?= $e($trackingPrefix) ?>-hero" data-button="Voltar Blog">← Voltar ao blog</a><p class="tag accent" style="margin-bottom:12px"><?= $e($post['category_label']) ?></p><h1><?= $e($post['title']) ?></h1><p class="blog-hero-sub"><?= $e($post['hero_summary']) ?></p></div></section>
<section class="blog-post"><div class="container"><div class="blog-post-body"><p class="blog-post-meta"><span><?= $e($displayDate) ?></span><span class="dot"></span><span><?= (int)$post['reading_minutes'] ?> min de leitura</span><span class="dot"></span><span>Por <?= $e($post['author_name']) ?></span></p><?= $post['content_html'] ?>
<?php if ($faq !== []): ?><section class="blog-faq" aria-labelledby="post-faq-title"><h2 id="post-faq-title">Perguntas frequentes</h2><?php foreach($faq as $item): ?><details><summary><?= $e($item['question']??'') ?></summary><p><?= $e($item['answer']??'') ?></p></details><?php endforeach; ?></section><?php endif; ?>
</div></div></section>
<?php if ($related !== []): ?><section class="blog-related"><div class="container"><h3>Continue lendo</h3><div class="blog-related-grid"><?php foreach($related as $item): ?><a href="<?= $e($item['href']??'#') ?>" class="blog-card" data-section="<?= $e($trackingPrefix) ?>-related" data-button="<?= $e($item['button']??'Artigo relacionado') ?>"><div class="blog-card-meta"><span><?= $e($item['meta1']??'Conteúdo') ?></span><span class="dot"></span><span><?= $e($item['meta2']??'Blog') ?></span></div><h2><?= $e($item['title']??'') ?></h2><p><?= $e($item['summary']??'') ?></p><span class="blog-card-cta">Ler artigo →</span></a><?php endforeach; ?></div></div></section><?php endif; ?>
<?php if (!empty($post['lead_magnet_enabled'])): ?><section class="lead-magnet"><div class="container"><div class="lead-magnet-inner"><div class="lead-magnet-icon"><?= $e($post['lead_magnet_icon']) ?></div><h3 class="lead-magnet-title"><?= $e($post['lead_magnet_title']) ?></h3><p class="lead-magnet-desc"><?= $e($post['lead_magnet_description']) ?></p><form class="lead-magnet-form" data-pdf-type="<?= $e($post['lead_magnet_type']) ?>"><input type="text" name="website" style="display:none" tabindex="-1" autocomplete="off" /><input type="text" name="name" placeholder="Seu nome (opcional)" class="lead-magnet-input" /><input type="email" name="email" placeholder="Seu melhor e-mail" class="lead-magnet-input" required /><input type="tel" name="whatsapp" placeholder="WhatsApp (opcional)" class="lead-magnet-input" /><button type="submit" class="btn btn-primary" data-section="<?= $e($trackingPrefix) ?>-lead-magnet" data-button="<?= $e($post['lead_magnet_button_label']) ?>"><?= $e($post['lead_magnet_button_label']) ?></button></form><p class="lead-magnet-status"></p><p class="lead-magnet-privacy">Sem spam. Seu e-mail fica seguro comigo.</p></div></div></section><?php endif; ?>
<section class="blog-cta"><div class="container"><div class="blog-cta-inner"><h2><?= $e($post['cta_title']) ?></h2><p><?= $e($post['cta_body']) ?></p><div class="blog-cta-actions"><a href="https://wa.me/<?= $e($site['whatsapp_number']) ?>" target="_blank" rel="noopener" data-wa-intent="<?= $e($post['wa_intent_cta']) ?>" class="btn btn-primary" data-section="<?= $e($trackingPrefix) ?>-cta-final" data-button="WhatsApp Final">Falar no WhatsApp</a><a href="<?= $e($post['cta_secondary_href']) ?>" class="btn btn-ghost" data-section="<?= $e($trackingPrefix) ?>-cta-final" data-button="Ver Servicos"><?= $e($post['cta_secondary_label']) ?></a></div></div></div></section>
<footer><div class="container"><div class="footer-bottom"><span>© <?= date('Y') ?> Izaias Ramos. Todos os direitos reservados.</span><a href="../../">izaiasbessa.com.br</a></div></div></footer>
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f)})(window,document,'script','dataLayer','<?= $e($site['gtm_id']) ?>');</script>
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?= $e($site['gtm_id']) ?>" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<script src="../../assets/js/main.js" defer></script>
<?php if (!empty($hasEmbed)): ?>
<script src="../../assets/js/instagram-embed.js?v=<?= $e($embedVersion) ?>" defer></script>
<?php endif; ?>
</body>
</html>
