<?php

declare(strict_types=1);

namespace Portfolio\Cms;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMXPath;
use PDO;
use RuntimeException;

final class Importer
{
    public function importAll(int $userId): array
    {
        $cards = $this->indexCards();
        $files = glob(PROJECT_ROOT . '/blog/*/index.html') ?: [];
        sort($files);
        $result = [];
        foreach ($files as $file) {
            $slug = basename(dirname($file));
            if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug)) continue;
            $data = $this->extractPost($file, $slug, $cards[$slug] ?? []);
            $this->upsert($data, $userId);
            $result[] = ['slug'=>$slug,'title'=>$data['title']];
        }
        Audit::record('posts_imported', null, ['count'=>count($result)]);
        return $result;
    }

    public function extractPost(string $file, string $slug, array $card = []): array
    {
        $html = file_get_contents($file);
        if ($html === false) throw new RuntimeException('Falha ao ler ' . $file);
        [$doc,$xpath] = $this->document($html);
        $schema = $this->blogPostingSchema($xpath);
        $title = $this->text($xpath, '//section[contains(@class,"blog-hero")]//h1');
        $seoTitle = $this->text($xpath, '//title');
        $metaDescription = $this->attr($xpath, '//meta[@name="description"]', 'content');
        $body = $this->node($xpath, '//div[contains(@class,"blog-post-body")]');
        $contentHtml = '';
        if ($body) {
            foreach (iterator_to_array($body->childNodes) as $child) {
                if ($child instanceof DOMElement && str_contains(' ' . $child->getAttribute('class') . ' ', ' blog-post-meta ')) continue;
                $contentHtml .= $doc->saveHTML($child);
            }
        }
        $metaParts = $this->texts($xpath, '//p[contains(@class,"blog-post-meta")]/span[not(contains(@class,"dot"))]');
        $reading = 1;
        foreach ($metaParts as $part) if (preg_match('/(\d+)\s*min/u', $part, $match)) $reading=(int)$match[1];
        $related = [];
        foreach ($xpath->query('//section[contains(@class,"blog-related")]//a[contains(@class,"blog-card")]') ?: [] as $link) {
            if (!$link instanceof DOMElement) continue;
            $related[] = ['href'=>$link->getAttribute('href'),'title'=>$this->text(new DOMXPath($doc),'.//h2',$link),'summary'=>$this->text(new DOMXPath($doc),'.//p',$link),'meta1'=>$this->text(new DOMXPath($doc),'.//div[contains(@class,"blog-card-meta")]/span[1]',$link),'meta2'=>$this->text(new DOMXPath($doc),'.//div[contains(@class,"blog-card-meta")]/span[last()]',$link),'button'=>$link->getAttribute('data-button')];
        }
        $lead = $this->node($xpath, '//section[contains(@class,"lead-magnet")]');
        $leadForm = $this->node($xpath, '//form[contains(@class,"lead-magnet-form")]');
        $navWa = $this->node($xpath, '//nav//a[@data-wa-intent]');
        $ctaSection = $this->node($xpath, '//section[contains(@class,"blog-cta")]');
        $ctaWa = $ctaSection ? $this->node($xpath, './/a[@data-wa-intent]', $ctaSection) : null;
        $ctaLinks = $ctaSection ? $xpath->query('.//div[contains(@class,"blog-cta-actions")]/a', $ctaSection) : null;
        $secondary = $ctaLinks && $ctaLinks->length > 1 ? $ctaLinks->item(1) : null;
        $published = $schema['datePublished'] ?? substr($this->sitemapDate($slug),0,10);
        $modified = $schema['dateModified'] ?? $published;
        $image = (string)($schema['image'] ?? $this->attr($xpath,'//meta[@property="og:image"]','content'));
        $sourceHash = hash('sha256',$html);
        return [
            'slug'=>$slug,'status'=>'published','title'=>$title,'seo_title'=>$seoTitle,'meta_description'=>$metaDescription,
            'hero_summary'=>$this->text($xpath,'//p[contains(@class,"blog-hero-sub")]'),'category_label'=>$this->text($xpath,'//section[contains(@class,"blog-hero")]//p[contains(@class,"tag")]'),
            'index_summary'=>$card['summary']??$metaDescription,'content_html'=>HtmlSanitizer::clean($contentHtml),'reading_minutes'=>$reading,
            'author_name'=>(string)($schema['author']['name']??cms_config('site.author_name','Izaias Ramos')),
            'og_title'=>$this->attr($xpath,'//meta[@property="og:title"]','content')?:$title,'og_description'=>$this->attr($xpath,'//meta[@property="og:description"]','content')?:$metaDescription,'og_image'=>$image,
            'twitter_title'=>$this->attr($xpath,'//meta[@name="twitter:title"]','content')?:$title,'twitter_description'=>$this->attr($xpath,'//meta[@name="twitter:description"]','content')?:$metaDescription,'twitter_image'=>$this->attr($xpath,'//meta[@name="twitter:image"]','content')?:$image,
            'wa_intent_nav'=>$navWa?->getAttribute('data-wa-intent')?:'blog','wa_intent_cta'=>$ctaWa?->getAttribute('data-wa-intent')?:'blog',
            'cta_title'=>$ctaSection?$this->text($xpath,'.//h2',$ctaSection):'Quer conversar sobre este assunto?','cta_body'=>$ctaSection?$this->text($xpath,'.//div[contains(@class,"blog-cta-inner")]/p',$ctaSection):'Fale comigo no WhatsApp.',
            'cta_secondary_href'=>$secondary instanceof DOMElement?$secondary->getAttribute('href'):'../../#services','cta_secondary_label'=>$secondary instanceof DOMElement?trim($secondary->textContent):'Ver pacotes de serviços',
            'lead_magnet_enabled'=>$lead?1:0,'lead_magnet_type'=>$leadForm?->getAttribute('data-pdf-type')?:null,'lead_magnet_icon'=>$lead?$this->text($xpath,'.//div[contains(@class,"lead-magnet-icon")]',$lead):'PDF','lead_magnet_title'=>$lead?$this->text($xpath,'.//*[contains(@class,"lead-magnet-title")]',$lead):null,'lead_magnet_description'=>$lead?$this->text($xpath,'.//*[contains(@class,"lead-magnet-desc")]',$lead):null,'lead_magnet_button_label'=>$lead?$this->text($xpath,'.//button[@type="submit"]',$lead):null,
            'related_json'=>json_encode($related,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR),'faq_json'=>'[]','noindex'=>0,
            'published_at'=>$this->sqlDate((string)$published),'modified_at'=>$this->sqlDate((string)$modified),'source_hash'=>$sourceHash,'generated_hash'=>null,
        ];
    }

    private function upsert(array $data,int $userId): void
    {
        $pdo=Database::connection();$existing=(new PostRepository())->findBySlug($data['slug']);
        $columns=array_keys($data);$params=$data;$params['created_by']=$userId;$params['updated_by']=$userId;
        if(!$existing){$all=array_merge($columns,['created_by','updated_by']);$pdo->prepare('INSERT INTO cms_posts ('.implode(',',$all).') VALUES (:'.implode(',:',$all).')')->execute($params);return;}
        if(!empty($existing['generated_hash'])&&is_file(PROJECT_ROOT.'/blog/'.$data['slug'].'/index.html')&&!hash_equals((string)$existing['generated_hash'],hash_file('sha256',PROJECT_ROOT.'/blog/'.$data['slug'].'/index.html')))throw new RuntimeException('O post '.$data['slug'].' foi alterado fora do CMS.');
        $sets=array_map(static fn(string $c):string=>$c.'=:'.$c,$columns);$params['id']=$existing['id'];$pdo->prepare('UPDATE cms_posts SET '.implode(',',$sets).',updated_by=:updated_by WHERE id=:id')->execute($params);
    }
    private function indexCards(): array { $html=(string)file_get_contents(PROJECT_ROOT.'/blog/index.html');[, $xp]=$this->document($html);$cards=[];foreach($xp->query('//section[contains(@class,"blog-list")]//a[contains(@class,"blog-card")]')?:[] as $link){if(!$link instanceof DOMElement)continue;$slug=trim($link->getAttribute('href'),'/');if($slug==='')continue;$cards[$slug]=['summary'=>$this->text($xp,'.//p',$link)];}return $cards; }
    private function document(string $html): array { $doc=new DOMDocument('1.0','UTF-8');libxml_use_internal_errors(true);$doc->loadHTML('<?xml encoding="UTF-8">'.$html,LIBXML_HTML_NODEFDTD);libxml_clear_errors();return [$doc,new DOMXPath($doc)]; }
    private function blogPostingSchema(DOMXPath $xp): array { foreach($xp->query('//script[@type="application/ld+json"]')?:[] as $node){try{$json=json_decode($node->textContent,true,512,JSON_THROW_ON_ERROR);if(is_array($json)&&($json['@type']??null)==='BlogPosting')return $json;}catch(\JsonException){}}return []; }
    private function text(DOMXPath $xp,string $query,?DOMNode $ctx=null): string { $node=$xp->query($query,$ctx)->item(0);return $node?trim(preg_replace('/\s+/u',' ',$node->textContent)??''):''; }
    private function texts(DOMXPath $xp,string $query): array { $out=[];foreach($xp->query($query)?:[] as $node)$out[]=trim($node->textContent);return $out; }
    private function attr(DOMXPath $xp,string $query,string $attr): string { $node=$xp->query($query)->item(0);return $node instanceof DOMElement?trim($node->getAttribute($attr)):''; }
    private function node(DOMXPath $xp,string $query,?DOMNode $ctx=null): ?DOMElement { $node=$xp->query($query,$ctx)->item(0);return $node instanceof DOMElement?$node:null; }
    private function sqlDate(string $value): string { $time=strtotime($value);return $time===false?date('Y-m-d H:i:s'):date('Y-m-d H:i:s',$time); }
    private function sitemapDate(string $slug): string { $xml=new DOMDocument();$xml->load(PROJECT_ROOT.'/sitemap.xml');$xp=new DOMXPath($xml);$xp->registerNamespace('s','http://www.sitemaps.org/schemas/sitemap/0.9');$nodes=$xp->query('//s:url[contains(s:loc,"/blog/'.$slug.'/")]/s:lastmod');return $nodes?->item(0)?->textContent?:date('Y-m-d'); }
}
