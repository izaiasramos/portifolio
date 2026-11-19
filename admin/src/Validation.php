<?php

declare(strict_types=1);

namespace Portfolio\Cms;

final class Validation
{
    public const WA_INTENTS = [
        'site', 'sistema', 'automacao', 'geral', 'faq', 'agenda', 'blog', 'blog-preco',
        'blog-dev', 'blog-sp', 'blog-pronto-medida', 'blog-sistema-post', 'blog-gtm', 'blog-dominio',
    ];

    public static function post(array $input): array
    {
        $data = [];
        $errors = [];
        $textFields = [
            'title', 'seo_title', 'meta_description', 'hero_summary', 'category_label', 'index_summary',
            'og_title', 'og_description', 'og_image', 'twitter_title', 'twitter_description', 'twitter_image',
            'cta_title', 'cta_body', 'cta_secondary_href', 'cta_secondary_label', 'lead_magnet_icon',
            'lead_magnet_title', 'lead_magnet_description', 'lead_magnet_button_label',
        ];
        foreach ($textFields as $field) {
            $data[$field] = trim((string) ($input[$field] ?? ''));
        }

        $data['slug'] = self::slug((string) ($input['slug'] ?? $data['title']));
        $data['status'] = in_array(($input['status'] ?? ''), ['draft', 'published', 'archived'], true) ? $input['status'] : 'draft';
        $data['content_html'] = HtmlSanitizer::clean((string) ($input['content_html'] ?? ''));
        $data['reading_minutes'] = max(1, min(120, (int) ($input['reading_minutes'] ?? 1)));
        $data['author_name'] = trim((string) ($input['author_name'] ?? cms_config('site.author_name', 'Izaias Ramos')));
        $data['wa_intent_nav'] = (string) ($input['wa_intent_nav'] ?? 'blog');
        $data['wa_intent_cta'] = (string) ($input['wa_intent_cta'] ?? 'blog');
        $data['lead_magnet_enabled'] = isset($input['lead_magnet_enabled']) ? 1 : 0;
        $data['lead_magnet_type'] = in_array(($input['lead_magnet_type'] ?? null), ['checklist', 'brief'], true) ? $input['lead_magnet_type'] : null;
        $data['noindex'] = isset($input['noindex']) ? 1 : 0;
        $data['published_at'] = self::dateTime((string) ($input['published_at'] ?? ''));
        $data['modified_at'] = self::dateTime((string) ($input['modified_at'] ?? ''));
        $data['related_json'] = self::jsonArray((string) ($input['related_json'] ?? '[]'), 'Artigos relacionados', $errors);
        $data['faq_json'] = self::jsonArray((string) ($input['faq_json'] ?? '[]'), 'FAQ', $errors);

        foreach (['title', 'seo_title', 'meta_description', 'hero_summary', 'category_label', 'index_summary', 'content_html', 'cta_title', 'cta_body'] as $required) {
            if ($data[$required] === '') {
                $errors[$required] = 'Campo obrigatório.';
            }
        }
        if ($data['slug'] === '') {
            $errors['slug'] = 'Informe um slug válido.';
        }
        if (mb_strlen($data['seo_title']) > 255) {
            $errors['seo_title'] = 'Use no máximo 255 caracteres.';
        }
        if (mb_strlen($data['meta_description']) > 320) {
            $errors['meta_description'] = 'Use no máximo 320 caracteres.';
        }
        foreach (['og_image', 'twitter_image'] as $imageField) {
            if ($data[$imageField] !== '' && !self::safePublicUrl($data[$imageField])) {
                $errors[$imageField] = 'Use uma URL HTTPS ou um caminho público iniciado por /.';
            }
        }
        foreach (['wa_intent_nav', 'wa_intent_cta'] as $intentField) {
            if (!in_array($data[$intentField], self::WA_INTENTS, true)) {
                $errors[$intentField] = 'Intent não reconhecida pelo tracking atual.';
            }
        }
        if ($data['lead_magnet_enabled'] && $data['lead_magnet_type'] === null) {
            $errors['lead_magnet_type'] = 'Escolha checklist ou brief.';
        }
        if ($data['status'] === 'published' && $data['published_at'] === null) {
            $data['published_at'] = date('Y-m-d H:i:s');
        }
        if ($data['modified_at'] === null) {
            $data['modified_at'] = $data['published_at'] ?? date('Y-m-d H:i:s');
        }

        return [$data, $errors];
    }

    public static function slug(string $value): string
    {
        $value = trim(mb_strtolower($value));
        $ascii = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value);
        $value = $ascii !== false ? $ascii : $value;
        $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? '';
        return trim(substr($value, 0, 190), '-');
    }

    private static function dateTime(string $value): ?string
    {
        if ($value === '') return null;
        $timestamp = strtotime($value);
        return $timestamp === false ? null : date('Y-m-d H:i:s', $timestamp);
    }

    private static function jsonArray(string $json, string $label, array &$errors): string
    {
        try {
            $decoded = json_decode($json === '' ? '[]' : $json, true, 512, JSON_THROW_ON_ERROR);
            if (!is_array($decoded)) {
                throw new \JsonException();
            }
            return json_encode(array_values($decoded), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            $errors[strtolower($label)] = $label . ' precisa ser um JSON válido.';
            return '[]';
        }
    }

    private static function safePublicUrl(string $url): bool
    {
        return str_starts_with($url, '/') || (bool) filter_var($url, FILTER_VALIDATE_URL) && strtolower((string) parse_url($url, PHP_URL_SCHEME)) === 'https';
    }
}
