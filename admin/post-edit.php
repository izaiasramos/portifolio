<?php

declare(strict_types=1);
require __DIR__ . '/src/bootstrap.php';

use Portfolio\Cms\Auth;
use Portfolio\Cms\Csrf;
use Portfolio\Cms\Flash;
use Portfolio\Cms\PostRepository;
use Portfolio\Cms\Validation;

$user = Auth::requireUser();
$repository = new PostRepository();
$rawId = $_GET['id'] ?? $_POST['id'] ?? null;
$id = filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$id = $id === false ? null : $id;
$post = $id !== null ? $repository->find($id) : null;
if ($id !== null && $post === null) {
    http_response_code(404);
    exit('Post não encontrado.');
}
$defaults = [
    'slug'=>'','status'=>'draft','title'=>'','seo_title'=>'','meta_description'=>'','hero_summary'=>'','category_label'=>'Guia para pequenos negócios','index_summary'=>'','content_html'=>'<p>Comece a escrever aqui.</p>','reading_minutes'=>5,'author_name'=>cms_config('site.author_name','Izaias Ramos'),'og_title'=>'','og_description'=>'','og_image'=>cms_config('site.default_social_image',''),'twitter_title'=>'','twitter_description'=>'','twitter_image'=>cms_config('site.default_social_image',''),'wa_intent_nav'=>'blog','wa_intent_cta'=>'blog','cta_title'=>'Quer conversar sobre este assunto?','cta_body'=>'Fale comigo no WhatsApp para entender o melhor caminho para o seu projeto.','cta_secondary_href'=>'../../#services','cta_secondary_label'=>'Ver pacotes de serviços','lead_magnet_enabled'=>1,'lead_magnet_type'=>'checklist','lead_magnet_icon'=>'PDF','lead_magnet_title'=>'Baixe o material complementar','lead_magnet_description'=>'Receba o conteúdo no seu e-mail.','lead_magnet_button_label'=>'Enviar PDF','related_json'=>'[]','faq_json'=>'[]','noindex'=>0,'published_at'=>date('Y-m-d\TH:i'),'modified_at'=>date('Y-m-d\TH:i'),
];
$values = array_merge($defaults, $post ?: []);
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        Csrf::verify($_POST['csrf_token'] ?? null);
        [$values, $errors] = Validation::post($_POST);
        if ($errors === []) {
            $savedId = $repository->save($values, $id, (int) $user['id']);
            $action = (string) ($_POST['action'] ?? 'save');
            if ($action === 'preview') {
                header('Location: preview.php?id=' . $savedId, true, 303);
                exit;
            }
            if ($action === 'publish') {
                $_SESSION['publish_token'] = Csrf::token();
                header('Location: publish.php?id=' . $savedId . '&token=' . rawurlencode($_SESSION['publish_token']), true, 303);
                exit;
            }
            Flash::set('success', 'Rascunho salvo.');
            header('Location: post-edit.php?id=' . $savedId, true, 303);
            exit;
        }
    } catch (Throwable $exception) {
        $errors['general'] = $exception->getMessage();
    }
}
function field_error(array $errors, string $name): string { return isset($errors[$name]) ? '<small class="field-error">'.htmlspecialchars($errors[$name],ENT_QUOTES,'UTF-8').'</small>' : ''; }
function val(array $values, string $key): string { return htmlspecialchars((string)($values[$key]??''),ENT_QUOTES,'UTF-8'); }
function datetime_local(mixed $value): string { if(!$value)return ''; $time=strtotime((string)$value); return $time===false?'':date('Y-m-d\TH:i',$time); }
$pageTitle = $id !== null ? 'Editar post' : 'Novo post';
require __DIR__ . '/partials/header.php';
?>
<div class="page-head"><div><h1><?= $id !== null ? 'Editar post' : 'Novo post' ?></h1><p class="muted">Salve como rascunho, confira a prévia e publique quando estiver pronto.</p></div><a class="button" href="index.php">Voltar</a></div>
<?php if ($errors): ?><ul class="error-list" role="alert"><?php foreach($errors as $error): ?><li><?= htmlspecialchars($error,ENT_QUOTES,'UTF-8') ?></li><?php endforeach; ?></ul><?php endif; ?>
<form method="post" class="editor-form">
<?= Csrf::field() ?><?php if ($id !== null): ?><input type="hidden" name="id" value="<?= $id ?>"><?php endif; ?>
<div>
<section class="panel">
<div class="field"><label for="title">Título do artigo</label><input id="title" name="title" value="<?= val($values,'title') ?>" required><?= field_error($errors,'title') ?></div>
<div class="field"><label for="slug">Slug da URL</label><input id="slug" name="slug" value="<?= val($values,'slug') ?>" pattern="[a-z0-9]+(?:-[a-z0-9]+)*" required><small>/blog/<span class="help-code">slug-do-post</span>/</small><?= field_error($errors,'slug') ?></div>
<div class="field"><label for="hero_summary">Resumo do hero</label><textarea id="hero_summary" name="hero_summary" required><?= val($values,'hero_summary') ?></textarea><?= field_error($errors,'hero_summary') ?></div>
<div class="field"><label for="content_html">Conteúdo do artigo</label><textarea id="content_html" name="content_html" class="editor" required><?= val($values,'content_html') ?></textarea><small>HTML permitido: p, h2, h3, listas, links, strong, em, blockquote, code, hr e div.blog-callout.</small><?= field_error($errors,'content_html') ?></div>
</section>
<section class="panel" style="margin-top:22px"><div class="tabs"><button class="button tab-button" type="button" data-tab-target="seo">SEO</button><button class="button tab-button" type="button" data-tab-target="social">Social</button><button class="button tab-button" type="button" data-tab-target="cta">CTA e captura</button><button class="button tab-button" type="button" data-tab-target="related">Relacionados e FAQ</button></div>
<div data-tab="seo">
<div class="field"><label for="seo_title">Título SEO</label><input id="seo_title" name="seo_title" value="<?= val($values,'seo_title') ?>" data-count="#seo-count" required><span id="seo-count" class="seo-count"></span></div>
<div class="field"><label for="meta_description">Meta description</label><textarea id="meta_description" name="meta_description" data-count="#description-count" required><?= val($values,'meta_description') ?></textarea><span id="description-count" class="seo-count"></span></div>
<div class="field"><label for="index_summary">Resumo do card no blog</label><textarea id="index_summary" name="index_summary" required><?= val($values,'index_summary') ?></textarea></div>
<div class="field-row"><div class="field"><label>Categoria</label><input name="category_label" value="<?= val($values,'category_label') ?>" required></div><div class="field"><label>Minutos de leitura</label><input name="reading_minutes" type="number" min="1" max="120" value="<?= (int)$values['reading_minutes'] ?>"></div></div>
<label class="checkbox"><input type="checkbox" name="noindex" value="1" <?= !empty($values['noindex'])?'checked':'' ?>> Impedir indexação</label>
</div>
<div data-tab="social" class="hidden-panel">
<div class="field"><label>Título Open Graph</label><input name="og_title" value="<?= val($values,'og_title') ?>"></div><div class="field"><label>Descrição Open Graph</label><textarea name="og_description"><?= val($values,'og_description') ?></textarea></div><div class="field"><label>Imagem Open Graph</label><input name="og_image" value="<?= val($values,'og_image') ?>"></div>
<div class="field"><label>Título Twitter</label><input name="twitter_title" value="<?= val($values,'twitter_title') ?>"></div><div class="field"><label>Descrição Twitter</label><textarea name="twitter_description"><?= val($values,'twitter_description') ?></textarea></div><div class="field"><label>Imagem Twitter</label><input name="twitter_image" value="<?= val($values,'twitter_image') ?>"></div>
</div>
<div data-tab="cta" class="hidden-panel">
<div class="field-row"><div class="field"><label>Intent no topo</label><select name="wa_intent_nav"><?php foreach(Validation::WA_INTENTS as $intent): ?><option <?= $values['wa_intent_nav']===$intent?'selected':'' ?>><?= htmlspecialchars($intent) ?></option><?php endforeach; ?></select></div><div class="field"><label>Intent no CTA</label><select name="wa_intent_cta"><?php foreach(Validation::WA_INTENTS as $intent): ?><option <?= $values['wa_intent_cta']===$intent?'selected':'' ?>><?= htmlspecialchars($intent) ?></option><?php endforeach; ?></select></div></div>
<div class="field"><label>Título CTA</label><input name="cta_title" value="<?= val($values,'cta_title') ?>" required></div><div class="field"><label>Texto CTA</label><textarea name="cta_body" required><?= val($values,'cta_body') ?></textarea></div><div class="field-row"><div class="field"><label>Link secundário</label><input name="cta_secondary_href" value="<?= val($values,'cta_secondary_href') ?>"></div><div class="field"><label>Rótulo secundário</label><input name="cta_secondary_label" value="<?= val($values,'cta_secondary_label') ?>"></div></div>
<label class="checkbox"><input type="checkbox" name="lead_magnet_enabled" value="1" <?= !empty($values['lead_magnet_enabled'])?'checked':'' ?>> Exibir captura de lead</label><div class="field-row"><div class="field"><label>PDF</label><select name="lead_magnet_type"><option value="checklist" <?= $values['lead_magnet_type']==='checklist'?'selected':'' ?>>Checklist</option><option value="brief" <?= $values['lead_magnet_type']==='brief'?'selected':'' ?>>Brief</option></select></div><div class="field"><label>Ícone/texto curto</label><input name="lead_magnet_icon" value="<?= val($values,'lead_magnet_icon') ?>"></div></div><div class="field"><label>Título do material</label><input name="lead_magnet_title" value="<?= val($values,'lead_magnet_title') ?>"></div><div class="field"><label>Descrição</label><textarea name="lead_magnet_description"><?= val($values,'lead_magnet_description') ?></textarea></div><div class="field"><label>Botão</label><input name="lead_magnet_button_label" value="<?= val($values,'lead_magnet_button_label') ?>"></div>
</div>
<div data-tab="related" class="hidden-panel"><div class="field"><label>Cards relacionados (JSON)</label><textarea name="related_json" class="editor" style="min-height:240px"><?= val($values,'related_json') ?></textarea><small>Array de objetos com href, title, summary, meta1, meta2 e button.</small></div><div class="field"><label>FAQ (JSON opcional)</label><textarea name="faq_json" class="editor" style="min-height:180px"><?= val($values,'faq_json') ?></textarea><small>Array de objetos com question e answer. O conteúdo será exibido no artigo e no JSON-LD.</small></div></div>
</section>
</div>
<aside><section class="panel sticky"><h2>Publicação</h2><div class="field"><label>Status</label><select name="status"><option value="draft" <?= $values['status']==='draft'?'selected':'' ?>>Rascunho</option><option value="published" <?= $values['status']==='published'?'selected':'' ?>>Publicado</option><option value="archived" <?= $values['status']==='archived'?'selected':'' ?>>Arquivado</option></select></div><div class="field"><label>Publicado em</label><input type="datetime-local" name="published_at" value="<?= htmlspecialchars(datetime_local($values['published_at'])) ?>"></div><div class="field"><label>Modificado em</label><input type="datetime-local" name="modified_at" value="<?= htmlspecialchars(datetime_local($values['modified_at'])) ?>"></div><div class="field"><label>Autor</label><input name="author_name" value="<?= val($values,'author_name') ?>"></div><div class="form-actions"><button class="button" name="action" value="save">Salvar</button><button class="button" name="action" value="preview">Prévia</button><button class="button button-primary" name="action" value="publish" data-confirm="Publicar e atualizar o blog e o sitemap agora?">Publicar</button></div></section></aside>
</form>
<?php require __DIR__ . '/partials/footer.php'; ?>
