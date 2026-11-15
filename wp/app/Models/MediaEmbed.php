<?php
namespace CamilaOliveira\Models;

/** Sanitiza e prepara links, iframes e o script de publicidade da UOL. */
final class MediaEmbed
{
    private const AFFILIATE_SCRIPT_HOST = 'conteudo.jsuol.com.br';
    private const AFFILIATE_SCRIPT_PATH = '/p/afiliados/adrequisitor/affiliatedAdCreative.js';

    public static function sanitizeInput(string $value): string
    {
        $value = trim($value);
        if (preg_match('~^https://~i', $value)) {
            return esc_url_raw($value, ['https']);
        }

        return self::sanitize($value);
    }

    public static function sanitizeAdInput(string $value): string
    {
        $value = trim($value);
        if (preg_match('~<\s*script\b~i', $value)) {
            $src = self::affiliateScriptSource($value);
            return $src === '' ? '' : self::affiliateScriptTag($src);
        }

        if (preg_match('~^https://~i', $value) && self::isAffiliateScriptUrl($value)) {
            return self::affiliateScriptTag($value);
        }

        return self::sanitizeInput($value);
    }

    public static function sanitize(string $html): string
    {
        return wp_kses($html, self::allowedHtml(), ['https']);
    }

    public static function prepare(string $value): array
    {
        $value = self::sanitizeInput($value);
        if ($value === '') {
            return ['html' => '', 'url' => ''];
        }

        if (preg_match('~^https://~i', $value)) {
            $playlistEmbed = self::youtubePlaylistEmbed($value);
            if ($playlistEmbed !== '') {
                return ['html' => self::sanitize($playlistEmbed), 'url' => $value];
            }

            return [
                'html' => self::sanitize((string) wp_oembed_get($value)),
                'url' => $value,
            ];
        }

        return ['html' => self::sanitize($value), 'url' => ''];
    }

    public static function prepareAd(string $value): array
    {
        $value = self::sanitizeAdInput($value);
        if (preg_match('~^<script\b~i', $value)) {
            $src = self::affiliateScriptSource($value);
            return ['html' => self::affiliateScriptIframe($src), 'url' => ''];
        }

        return self::prepare($value);
    }

    public static function allowedHtml(): array
    {
        return [
            'iframe' => [
                'src' => true,
                'width' => true,
                'height' => true,
                'title' => true,
                'frameborder' => true,
                'allow' => true,
                'allowfullscreen' => true,
                'loading' => true,
                'referrerpolicy' => true,
                'sandbox' => true,
            ],
        ];
    }

    public static function allowedAdHtml(): array
    {
        return [
            'iframe' => array_merge(self::allowedHtml()['iframe'], [
                'srcdoc' => true,
            ]),
        ];
    }

    private static function affiliateScriptIframe(string $src): string
    {
        $srcdoc = '<!doctype html><html><head><meta charset="utf-8"></head><body style="margin:0"><script id="affiliatedScript" language="JavaScript1.1" src="' . esc_url($src) . '"></script></body></html>';
        return '<iframe title="Publicidade UOL" width="728" height="90" loading="lazy" referrerpolicy="no-referrer-when-downgrade" sandbox="allow-scripts allow-popups allow-popups-to-escape-sandbox allow-top-navigation-by-user-activation" srcdoc="' . esc_attr($srcdoc) . '"></iframe>';
    }

    private static function affiliateScriptSource(string $html): string
    {
        if (preg_match_all('~<\s*script\b([^>]*)>.*?<\s*/\s*script\s*>~is', $html, $scripts) !== 1) {
            return '';
        }
        if (preg_match('~\bsrc\s*=\s*(["\'])(.*?)\1~is', $scripts[1][0], $source) !== 1) {
            return '';
        }

        $src = html_entity_decode($source[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return self::isAffiliateScriptUrl($src) ? $src : '';
    }

    private static function isAffiliateScriptUrl(string $url): bool
    {
        $parts = wp_parse_url($url);
        if (!is_array($parts)
            || strtolower((string) ($parts['scheme'] ?? '')) !== 'https'
            || strtolower((string) ($parts['host'] ?? '')) !== self::AFFILIATE_SCRIPT_HOST
            || ($parts['path'] ?? '') !== self::AFFILIATE_SCRIPT_PATH
            || isset($parts['user'])
            || isset($parts['pass'])
            || (isset($parts['port']) && (int) $parts['port'] !== 443)
            || isset($parts['fragment'])) {
            return false;
        }

        return esc_url_raw($url, ['https']) !== '';
    }

    private static function affiliateScriptTag(string $src): string
    {
        return '<script id="affiliatedScript" language="JavaScript1.1" src="' . esc_attr($src) . '"></script>';
    }

    private static function youtubePlaylistEmbed(string $url): string
    {
        $parts = wp_parse_url($url);
        if (!is_array($parts)
            || strtolower((string) ($parts['scheme'] ?? '')) !== 'https'
            || !in_array(strtolower((string) ($parts['host'] ?? '')), ['youtube.com', 'www.youtube.com'], true)
            || isset($parts['user'])
            || isset($parts['pass'])
            || (isset($parts['port']) && (int) $parts['port'] !== 443)
            || !in_array(rtrim((string) ($parts['path'] ?? ''), '/'), ['/playlist', '/watch', '/embed/videoseries'], true)) {
            return '';
        }

        parse_str((string) ($parts['query'] ?? ''), $query);
        $playlistId = $query['list'] ?? '';
        if (!is_string($playlistId) || !preg_match('~^[A-Za-z0-9_-]+$~D', $playlistId)) {
            return '';
        }

        $src = 'https://www.youtube-nocookie.com/embed/videoseries?list=' . rawurlencode($playlistId);
        return '<iframe title="Playlist do YouTube" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen src="' . esc_url($src) . '"></iframe>';
    }
}
