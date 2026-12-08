<?php

declare(strict_types=1);

namespace Portfolio\Cms;

/**
 * Posts do Instagram (@izaiasdev) incorporados ao site com "fachada" leve.
 *
 * - Fonte única: o registro de posts (EMBEDS) e as colocações por artigo (PLACEMENTS).
 * - O HTML é gerado no servidor, então o resumo do post fica indexável.
 * - O embed.js do Instagram só é carregado no clique (assets/js/instagram-embed.js).
 * - Os permalinks são sempre limpos (sem UTM, igsh ou parâmetros).
 */
final class InstagramEmbed
{
    public const WHATSAPP_NUMBER = '5511998110569';
    public const ASSET_VERSION = '20261208';

    /** Posts já publicados em @izaiasdev (links confirmados). */
    public const EMBEDS = [
        'reel-teste-10s' => [
            'kind' => 'reel',
            'label' => 'Reel',
            'permalink' => 'https://www.instagram.com/reel/DgYQseQxnMu/',
            'title' => 'Seu site perde cliente em 10 segundos?',
            'cover' => 'assets/img/ig-reel-teste-10s',
            'width' => 360,
            'height' => 640,
            'alt' => 'Primeiro quadro do reel do @izaiasdev: Seu site perde cliente em 10 segundos? Faz esse teste comigo.',
            'summary' => [
                'O reel propõe um teste rápido: abra o seu site no celular, como um cliente que nunca ouviu falar de você, e dê 1 ponto para cada SIM.',
                'As 6 perguntas: 1) Abriu em até 3 segundos? 2) Dá para entender o que você faz em 1 frase? 3) O WhatsApp está a 1 toque? 4) Cabe na tela sem zoom? 5) Tem rosto, nome e registro (CRP, CRO, OAB ou CRN)? 6) Abre sem o aviso de "Não seguro"?',
                'Sua nota: 6 SIM, ótimo. 4 a 5 SIM, ajustes. 0 a 3 SIM, alerta. Menos de 4 SIM? Seu site está trabalhando contra você.',
            ],
        ],
        'carrossel-preco-sp' => [
            'kind' => 'carousel',
            'label' => 'Carrossel',
            'permalink' => 'https://www.instagram.com/p/Df55pyKpXY9/',
            'title' => 'Quanto custa um site em SP em 2026?',
            'cover' => 'assets/img/ig-carrossel-preco-sp',
            'width' => 360,
            'height' => 450,
            'alt' => 'Capa do carrossel do @izaiasdev: Quanto custa um site em SP em 2026? Faixas reais, sem enrolação.',
            'summary' => [
                'O carrossel mostra as faixas reais de preço de site em São Paulo em 2026.',
                'Landing page de 1 página: R$ 450 a R$ 1.500, para profissionais liberais e pequenos serviços locais (página responsiva, WhatsApp e SEO básico, prazo de 5 a 10 dias úteis). Site institucional de 4 a 8 páginas: R$ 1.500 a R$ 4.000, para clínicas, escritórios e pequenos negócios (home, sobre, serviços, contato, blog, GTM/GA4 e Schema.org, prazo de 2 a 4 semanas).',
                'Multipágina com blog ativo: R$ 4.000 a R$ 8.000. Sistema web (dashboard, área logada, CRM simples e automação entre sistemas): a partir de R$ 12.000. Preço justo não é preço baixo.',
            ],
        ],
        'carrossel-teste-10s' => [
            'kind' => 'carousel',
            'label' => 'Carrossel',
            'permalink' => 'https://www.instagram.com/p/DgYMFp5pcBv/',
            'title' => 'Seu site passa no teste dos 10 segundos?',
            'cover' => 'assets/img/ig-carrossel-teste-10s',
            'width' => 360,
            'height' => 450,
            'alt' => 'Capa do carrossel do @izaiasdev: Seu site passa no teste dos 10 segundos? 6 perguntas, celular na mão.',
            'summary' => [
                'O carrossel traz um checklist de 6 perguntas para fazer no celular, como um cliente novo, com 1 ponto por SIM.',
                '1) Velocidade: abriu em até 3 segundos? Segundo o Google ("The Need for Mobile Speed", dados de 2016), 53% das visitas no celular são abandonadas quando a página demora mais de 3 segundos. 2) Clareza: dá para entender o que você faz em 1 frase? 3) Contato: WhatsApp a 1 toque, com mensagem já pronta. 4) Celular: cabe na tela sem zoom, com botões fáceis para o dedão. 5) Confiança: rosto, nome e registro (CRP, CRO, OAB ou CRN). 6) Segurança: abre sem o aviso de "Não seguro" (HTTPS).',
                'Sua nota: 6 SIM, ótimo. 4 a 5, ajustes. 0 a 3, alerta.',
            ],
        ],
    ];

    /**
     * Colocações nos artigos do blog (slug => lista de posts).
     * mode: after_h2_first_p  = depois do primeiro parágrafo do H2 que contém `anchor`
     *       before_h2         = logo antes do H2 que contém `anchor`
     * Se o título não for encontrado, nada é inserido (falha silenciosa).
     */
    public const PLACEMENTS = [
        'dominio-hospedagem-guia-pme' => [[
            'embed' => 'reel-teste-10s',
            'mode' => 'after_h2_first_p',
            'anchor' => 'a regra de ouro',
            'intro' => 'Domínio e hospedagem são a base do site. Antes de mexer neles, veja em 1 minuto se o seu site passa no teste dos 10 segundos:',
            'cta' => 'Quer que eu confira o domínio e o site do seu negócio? Me chama no WhatsApp.',
            'wa' => 'Olá Izaias! Li o guia de domínio e hospedagem, vi o vídeo do teste dos 10 segundos e quero que você confira o domínio e o site do meu negócio.',
            'key' => 'dominio',
        ]],
        'quanto-custa-site-sao-paulo-2026' => [[
            'embed' => 'carrossel-preco-sp',
            'mode' => 'after_h2_first_p',
            'anchor' => 'faixas típicas em sp',
            'intro' => 'Resumo em carrossel das faixas de preço, direto do Instagram:',
            'cta' => 'Quer saber em qual faixa o seu projeto entra? Me manda o que você precisa no WhatsApp e eu te passo um valor sem compromisso.',
            'wa' => 'Olá Izaias! Vi o carrossel e o guia de preços de site em São Paulo e quero um orçamento para o meu negócio.',
            'key' => 'preco',
        ]],
        'site-para-psicologos' => [[
            'embed' => 'reel-teste-10s',
            'mode' => 'before_h2',
            'anchor' => 'medir o que funciona',
            'intro' => 'Faça o teste no site do seu consultório. É rápido e mostra o que falta:',
            'cta' => 'Seu site tirou menos de 4 SIM? Me chama no WhatsApp que eu te mostro o que mudar.',
            'wa' => 'Olá Izaias! Fiz o teste dos 10 segundos e quero ajuda para melhorar o site do meu consultório de psicologia.',
            'key' => 'psicologos',
        ]],
        'site-para-dentistas' => [[
            'embed' => 'reel-teste-10s',
            'mode' => 'before_h2',
            'anchor' => 'erros comuns',
            'intro' => 'Faça o teste no site do seu consultório. É rápido e mostra o que falta:',
            'cta' => 'Seu site tirou menos de 4 SIM? Me chama no WhatsApp que eu te mostro o que mudar.',
            'wa' => 'Olá Izaias! Fiz o teste dos 10 segundos e quero ajuda para melhorar o site do meu consultório odontológico.',
            'key' => 'dentistas',
        ]],
        'site-para-nutricionistas' => [[
            'embed' => 'reel-teste-10s',
            'mode' => 'before_h2',
            'anchor' => 'erros comuns',
            'intro' => 'Faça o teste no site do seu consultório. É rápido e mostra o que falta:',
            'cta' => 'Seu site tirou menos de 4 SIM? Me chama no WhatsApp que eu te mostro o que mudar.',
            'wa' => 'Olá Izaias! Fiz o teste dos 10 segundos e quero ajuda para melhorar o site do meu consultório de nutrição.',
            'key' => 'nutricionistas',
        ]],
        'como-escolher-desenvolvedor-pme' => [[
            'embed' => 'carrossel-teste-10s',
            'mode' => 'after_h2_first_p',
            'anchor' => '4 perguntas que separam',
            'intro' => 'Além de escolher bem quem vai fazer o site, confira se o seu atual passa neste checklist:',
            'cta' => 'Recebeu um orçamento e ficou em dúvida? Me manda no WhatsApp que eu dou um segundo olhar de graça.',
            'wa' => 'Olá Izaias! Li o artigo sobre como escolher desenvolvedor, vi o checklist dos 10 segundos e quero um segundo olhar no meu orçamento.',
            'key' => 'dev',
        ]],
    ];

    /** Seção "Dicas em vídeo" da home (embed => texto do WhatsApp). */
    public const HOME = [
        ['embed' => 'reel-teste-10s', 'cta' => 'Quer que eu analise o seu site?', 'wa' => 'Olá Izaias! Vi o reel do teste dos 10 segundos no seu site e quero que você analise o meu site.', 'key' => 'reel-10s'],
        ['embed' => 'carrossel-preco-sp', 'cta' => 'Quer um orçamento para o seu projeto?', 'wa' => 'Olá Izaias! Vi o carrossel com as faixas de preço no seu site e quero um orçamento.', 'key' => 'preco-sp'],
        ['embed' => 'carrossel-teste-10s', 'cta' => 'Quer saber o que mudar no seu site?', 'wa' => 'Olá Izaias! Vi o checklist dos 10 segundos no seu site e quero saber o que mudar no meu.', 'key' => 'checklist-10s'],
    ];

    private static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /**
     * Gera o bloco completo (fachada, link, resumo e CTA).
     *
     * @param string $assetPrefix caminho relativo até a raiz do site ('' na home, '../../' nos artigos)
     * @param string $section     valor de data-section (padrão de tracking do site)
     * @param array{intro?:string,cta:string,wa:string,key:string,heading_tag?:string} $options
     */
    public static function render(string $embedId, string $assetPrefix, string $section, array $options): string
    {
        $post = self::EMBEDS[$embedId] ?? null;
        if ($post === null) {
            return '';
        }
        $key = $options['key'];
        $cover = $assetPrefix . $post['cover'];
        $waUrl = 'https://wa.me/' . self::WHATSAPP_NUMBER . '?text=' . rawurlencode($options['wa']);
        $playLabel = ($post['kind'] === 'reel' ? 'Assistir ao reel no site' : 'Ver o carrossel no site') . ': ' . $post['title'];
        $summaryHtml = '';
        foreach ($post['summary'] as $paragraph) {
            $summaryHtml .= '<p>' . self::e($paragraph) . '</p>';
        }
        $intro = isset($options['intro']) && $options['intro'] !== '' ? '<p class="ig-embed-intro">' . self::e($options['intro']) . '</p>' : '';

        return '<figure class="ig-embed ig-embed--' . self::e($post['kind']) . '" data-ig-embed="' . self::e($embedId) . '" data-ig-permalink="' . self::e($post['permalink']) . '">'
            . $intro
            . '<div class="ig-embed-frame" style="--ig-w:' . (int) $post['width'] . ';--ig-h:' . (int) $post['height'] . '">'
            . '<button type="button" class="ig-embed-play" aria-label="' . self::e($playLabel) . '" data-section="' . self::e($section) . '" data-button="Instagram Embed Play ' . self::e($key) . '">'
            . '<img src="' . self::e($cover) . '-360w.webp" srcset="' . self::e($cover) . '-360w.webp 360w, ' . self::e($cover) . '-720w.webp 720w" sizes="360px" width="' . (int) $post['width'] . '" height="' . (int) $post['height'] . '" loading="lazy" decoding="async" alt="' . self::e($post['alt']) . '" />'
            . '<span class="ig-embed-badge">' . self::e($post['label']) . '</span>'
            . '<span class="ig-embed-cta-play" aria-hidden="true"><span class="ig-embed-icon">▶</span> Assistir no site</span>'
            . '</button>'
            . '</div>'
            . '<figcaption class="ig-embed-caption"><strong>' . self::e($post['title']) . '</strong> '
            . '<a href="' . self::e($post['permalink']) . '" target="_blank" rel="noopener" data-section="' . self::e($section) . '" data-button="Instagram Embed Ver no Instagram ' . self::e($key) . '">Ver no Instagram @izaiasdev ↗</a></figcaption>'
            . '<details class="ig-embed-summary"><summary>Resumo do post</summary>' . $summaryHtml . '</details>'
            . '<div class="ig-embed-wa"><p>' . self::e($options['cta']) . '</p>'
            . '<a class="btn btn-primary" href="' . self::e($waUrl) . '" target="_blank" rel="noopener" data-section="' . self::e($section) . '" data-button="WhatsApp Embed ' . self::e($key) . '">Falar no WhatsApp</a></div>'
            . '</figure>';
    }

    /** True quando o artigo tem colocação configurada. */
    public static function hasPlacement(string $slug): bool
    {
        return isset(self::PLACEMENTS[$slug]);
    }

    /**
     * Insere os embeds configurados no corpo (já sanitizado) do artigo.
     * Preserva o HTML original byte a byte: só insere strings em posições calculadas.
     */
    public static function inject(string $slug, string $contentHtml, string $trackingPrefix): string
    {
        foreach (self::PLACEMENTS[$slug] ?? [] as $placement) {
            if (str_contains($contentHtml, 'data-ig-embed="' . $placement['embed'] . '"')) {
                continue; // idempotente
            }
            $headings = [];
            if (preg_match_all('~<h2\b[^>]*>(.*?)</h2>~isu', $contentHtml, $matches, PREG_OFFSET_CAPTURE)) {
                foreach ($matches[0] as $i => $full) {
                    $text = mb_strtolower(trim(html_entity_decode(strip_tags($matches[1][$i][0]), ENT_QUOTES | ENT_HTML5, 'UTF-8')), 'UTF-8');
                    $headings[] = ['text' => $text, 'start' => $full[1], 'end' => $full[1] + strlen($full[0])];
                }
            }
            $anchor = mb_strtolower($placement['anchor'], 'UTF-8');
            $found = null;
            foreach ($headings as $heading) {
                if (str_contains($heading['text'], $anchor)) {
                    $found = $heading;
                    break;
                }
            }
            if ($found === null) {
                continue;
            }
            $block = self::render($placement['embed'], '../../', $trackingPrefix . '-ig-embed', $placement);
            if ($placement['mode'] === 'before_h2') {
                $position = $found['start'];
            } else {
                $position = $found['end'];
                $rest = substr($contentHtml, $found['end']);
                $nextHeading = preg_match('~<h[23]\b~i', $rest, $next, PREG_OFFSET_CAPTURE) ? $next[0][1] : strlen($rest);
                $closing = stripos(substr($rest, 0, $nextHeading), '</p>');
                if ($closing !== false) {
                    $position = $found['end'] + $closing + 4;
                }
            }
            $contentHtml = substr($contentHtml, 0, $position) . $block . substr($contentHtml, $position);
        }
        return $contentHtml;
    }

    /** Bloco "Dicas em vídeo" da home (3 posts), pronto para colar no index.html. */
    public static function renderHome(): string
    {
        $items = '';
        foreach (self::HOME as $item) {
            $items .= self::render($item['embed'], '', 'instagram-embeds', $item);
        }
        return '<div class="ig-embeds-home" id="dicas-em-video" aria-labelledby="igEmbedsTitle">'
            . '<h3 class="ig-embeds-title" id="igEmbedsTitle">Dicas em vídeo</h3>'
            . '<p class="ig-embeds-sub">Assista sem sair do site. O vídeo só carrega quando você clicar.</p>'
            . '<div class="ig-embeds-grid">' . $items . '</div>'
            . '</div>';
    }
}
