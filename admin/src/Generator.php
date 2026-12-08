<?php

declare(strict_types=1);

namespace Portfolio\Cms;

use DateTimeImmutable;
use DateTimeZone;
use DOMDocument;
use DOMXPath;
use RuntimeException;

final class Generator
{
    private PostRepository $posts;
    private string $storage;
    private string $manifestPath;

    public function __construct(?PostRepository $posts = null)
    {
        $this->posts = $posts ?? new PostRepository();
        $this->storage = CMS_ROOT . '/storage';
        $this->manifestPath = $this->storage . '/build-manifest.json';
    }

    public function renderPost(array $post): string
    {
        $site = $this->siteContext();
        $related = $this->decodeArray($post['related_json'] ?? '[]');
        $faq = $this->decodeArray($post['faq_json'] ?? '[]');
        $canonical = $site['base_url'] . '/blog/' . $post['slug'] . '/';
        $zone = new DateTimeZone((string) cms_config('app.timezone', 'America/Sao_Paulo'));
        $published = new DateTimeImmutable($post['published_at'] ?: 'now', $zone);
        $modified = new DateTimeImmutable($post['modified_at'] ?: $post['published_at'] ?: 'now', $zone);
        $publishedIso = $published->format(DATE_ATOM);
        $modifiedIso = $modified->format(DATE_ATOM);
        $displayDate = $this->formatDatePt($published);
        $trackingPrefix = 'post-' . substr($post['slug'], 0, 80);
        // Posts do Instagram incorporados (fachada leve, gerada no servidor).
        $post['content_html'] = InstagramEmbed::inject((string) $post['slug'], (string) $post['content_html'], $trackingPrefix);
        $hasEmbed = str_contains((string) $post['content_html'], 'data-ig-embed=');
        $embedVersion = InstagramEmbed::ASSET_VERSION;
        return $this->template(CMS_ROOT . '/templates/post.php', compact('post', 'related', 'faq', 'site', 'canonical', 'publishedIso', 'modifiedIso', 'displayDate', 'trackingPrefix', 'hasEmbed', 'embedVersion'));
    }

    public function renderIndex(array $posts): string
    {
        $site = $this->siteContext();
        return $this->template(CMS_ROOT . '/templates/index.php', compact('posts', 'site'));
    }

    public function renderSitemap(array $published): string
    {
        $path = PROJECT_ROOT . '/sitemap.xml';
        $document = new DOMDocument('1.0', 'UTF-8');
        $document->preserveWhiteSpace = false;
        $document->formatOutput = true;
        if (!$document->load($path)) {
            throw new RuntimeException('Não foi possível ler sitemap.xml.');
        }
        $xpath = new DOMXPath($document);
        $xpath->registerNamespace('sm', 'http://www.sitemaps.org/schemas/sitemap/0.9');
        foreach (iterator_to_array($xpath->query('//sm:url[starts-with(sm:loc, "' . $this->siteContext()['base_url'] . '/blog/")]') ?: []) as $node) {
            $node->parentNode?->removeChild($node);
        }
        $urlset = $document->documentElement;
        if (!$urlset) throw new RuntimeException('Sitemap sem urlset.');
        $namespace = 'http://www.sitemaps.org/schemas/sitemap/0.9';
        $latest = '1970-01-01';
        foreach ($published as $post) {
            $date = substr((string)($post['modified_at'] ?: $post['published_at']), 0, 10);
            if ($date > $latest) $latest = $date;
            $url = $document->createElementNS($namespace, 'url');
            foreach (['loc'=>$this->siteContext()['base_url'].'/blog/'.$post['slug'].'/','lastmod'=>$date,'changefreq'=>'monthly','priority'=>'0.7'] as $name=>$value) {
                $url->appendChild($document->createElementNS($namespace, $name, $value));
            }
            $urlset->appendChild($url);
        }
        $blog = $document->createElementNS($namespace, 'url');
        foreach (['loc'=>$this->siteContext()['base_url'].'/blog/','lastmod'=>$latest==='1970-01-01'?date('Y-m-d'):$latest,'changefreq'=>'weekly','priority'=>'0.75'] as $name=>$value) {
            $blog->appendChild($document->createElementNS($namespace, $name, $value));
        }
        $firstBlogPost = null;
        foreach ($urlset->childNodes as $node) {
            if (!$node instanceof \DOMElement) continue;
            $loc = $node->getElementsByTagName('loc')->item(0)?->textContent ?? '';
            if (str_contains($loc, '/privacidade/')) { $firstBlogPost = $node; break; }
        }
        $urlset->insertBefore($blog, $firstBlogPost);
        return $document->saveXML() ?: '';
    }

    public function repairPublicPermissions(): array
    {
        $published = $this->posts->published();
        $paths = [PROJECT_ROOT . '/blog', PROJECT_ROOT . '/blog/index.html', PROJECT_ROOT . '/sitemap.xml'];
        foreach ($published as $post) {
            $directory = PROJECT_ROOT . '/blog/' . $post['slug'];
            $paths[] = $directory;
            $paths[] = $directory . '/index.html';
        }

        $repaired = [];
        foreach ($paths as $path) {
            if (is_dir($path)) {
                $this->ensurePublicDirectory($path);
                $repaired[] = substr($path, strlen(PROJECT_ROOT) + 1) . '/';
                continue;
            }
            if (!is_file($path)) {
                continue;
            }
            if (!chmod($path, 0644)) {
                throw new RuntimeException('Não foi possível reparar a permissão de ' . $path);
            }
            $repaired[] = substr($path, strlen(PROJECT_ROOT) + 1);
        }

        Audit::record('public_permissions_repaired', null, ['paths' => $repaired]);
        return $repaired;
    }

    public function publish(int $postId): array
    {
        $post = $this->posts->find($postId);
        if (!$post || $post['status'] !== 'published') {
            throw new RuntimeException('Defina o status como Publicado antes de publicar.');
        }
        $published = $this->posts->published();
        $outputs = [];
        foreach ($published as $item) {
            $outputs['blog/' . $item['slug'] . '/index.html'] = $this->renderPost($item);
        }
        $outputs['blog/index.html'] = $this->renderIndex($published);
        $outputs['sitemap.xml'] = $this->renderSitemap($published);
        return $this->commit($outputs, $published);
    }

    private function commit(array $outputs, array $published): array
    {
        $this->ensureDirectory($this->storage);
        $lock = fopen($this->storage . '/publish.lock', 'c+');
        if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) {
            throw new RuntimeException('Outra publicação está em andamento. Tente novamente em instantes.');
        }
        try {
            $manifest = $this->readManifest();
            foreach ($outputs as $relative => $content) {
                $target = PROJECT_ROOT . '/' . $relative;
                $known = $manifest['files'][$relative]['hash'] ?? null;
                if (is_file($target) && $known !== null && !hash_equals($known, hash_file('sha256', $target))) {
                    throw new RuntimeException('Publicação bloqueada: ' . $relative . ' foi editado fora do CMS.');
                }
                $this->validateHtmlOrXml($relative, $content);
            }
            $staging = $this->storage . '/staging-' . bin2hex(random_bytes(6));
            $this->ensureDirectory($staging);
            foreach ($outputs as $relative => $content) {
                $stageFile = $staging . '/' . $relative;
                $this->ensureDirectory(dirname($stageFile));
                if (file_put_contents($stageFile, $content, LOCK_EX) === false) throw new RuntimeException('Falha ao preparar ' . $relative);
            }
            foreach ($outputs as $relative => $content) {
                $target = PROJECT_ROOT . '/' . $relative;
                $this->ensurePublicDirectory(dirname($target));
                $temporary = $target . '.cms-' . bin2hex(random_bytes(4));
                if (!copy($staging . '/' . $relative, $temporary)) {
                    throw new RuntimeException('Falha ao preparar a publicação de ' . $relative);
                }
                if (!chmod($temporary, 0644)) {
                    @unlink($temporary);
                    throw new RuntimeException('Não foi possível aplicar permissão pública ao arquivo ' . $relative);
                }
                if (!rename($temporary, $target)) {
                    @unlink($temporary);
                    throw new RuntimeException('Falha ao publicar ' . $relative);
                }
                if (!chmod($target, 0644)) {
                    throw new RuntimeException('Arquivo publicado, mas não foi possível confirmar a permissão de ' . $relative);
                }
                $manifest['files'][$relative] = ['hash'=>hash('sha256',$content),'published_at'=>date(DATE_ATOM)];
            }
            $manifest['version'] = 1;
            $manifest['last_build'] = date(DATE_ATOM);
            file_put_contents($this->manifestPath, json_encode($manifest, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR), LOCK_EX);
            foreach ($published as $item) {
                $relative = 'blog/' . $item['slug'] . '/index.html';
                $this->posts->updateGeneratedHash((int)$item['id'], hash('sha256', $outputs[$relative]));
            }
            $this->removeTree($staging);
            Audit::record('site_published', null, ['files'=>array_keys($outputs)]);
            return array_keys($outputs);
        } finally {
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }

    private function siteContext(): array
    {
        return array_merge((array)cms_config('site', []), ['base_url'=>rtrim((string)cms_config('app.base_url',''),'/')]);
    }
    private function template(string $path, array $variables): string { extract($variables, EXTR_SKIP); ob_start(); require $path; return (string)ob_get_clean(); }
    private function decodeArray(mixed $json): array { try { $value=json_decode((string)$json,true,512,JSON_THROW_ON_ERROR); return is_array($value)?$value:[]; } catch(\JsonException){ return []; } }
    private function ensureDirectory(string $path): void { if(!is_dir($path)&&!mkdir($path,0750,true)&&!is_dir($path)) throw new RuntimeException('Não foi possível criar '.$path); }
    private function ensurePublicDirectory(string $path): void
    {
        $projectRoot = realpath(PROJECT_ROOT);
        $parent = realpath(dirname($path));
        if ($projectRoot === false || ($parent !== false && $parent !== $projectRoot && !str_starts_with($parent, $projectRoot . DIRECTORY_SEPARATOR))) {
            throw new RuntimeException('Diretório público fora da raiz permitida.');
        }
        if (!is_dir($path) && !mkdir($path, 0755, true) && !is_dir($path)) {
            throw new RuntimeException('Não foi possível criar o diretório público ' . $path);
        }
        if (!chmod($path, 0755)) {
            throw new RuntimeException('Não foi possível aplicar permissão pública ao diretório ' . $path);
        }
    }
    private function readManifest(): array { if(!is_file($this->manifestPath))return ['version'=>1,'files'=>[]]; try{$data=json_decode((string)file_get_contents($this->manifestPath),true,512,JSON_THROW_ON_ERROR);return is_array($data)?$data:['version'=>1,'files'=>[]];}catch(\JsonException){throw new RuntimeException('Manifesto de publicação inválido.');} }
    private function validateHtmlOrXml(string $path,string $content): void { if(trim($content)==='')throw new RuntimeException('Saída vazia: '.$path); $dom=new DOMDocument(); libxml_use_internal_errors(true); $ok=str_ends_with($path,'.xml')?$dom->loadXML($content):$dom->loadHTML($content); $errors=libxml_get_errors();libxml_clear_errors();if(!$ok)throw new RuntimeException('Saída inválida: '.$path);if(str_ends_with($path,'.html')&&!str_contains($content,'</html>'))throw new RuntimeException('HTML incompleto: '.$path); }
    private function removeTree(string $dir): void { if(!is_dir($dir))return;foreach(scandir($dir)?:[] as $item){if($item==='.'||$item==='..')continue;$path=$dir.'/'.$item;is_dir($path)?$this->removeTree($path):unlink($path);}@rmdir($dir); }
    private function formatDatePt(DateTimeImmutable $date): string { $months=[1=>'janeiro',2=>'fevereiro',3=>'março',4=>'abril',5=>'maio',6=>'junho',7=>'julho',8=>'agosto',9=>'setembro',10=>'outubro',11=>'novembro',12=>'dezembro'];return $date->format('j').' de '.$months[(int)$date->format('n')].', '.$date->format('Y'); }
}
