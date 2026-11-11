<?php
namespace CamilaOliveira\Models;

/** Sanitiza e prepara links ou códigos iframe de serviços externos. */
final class MediaEmbed
{
    public static function sanitizeInput(string $value): string
    {
        $value = trim($value);
        if (preg_match('~^https://~i', $value)) {
            return esc_url_raw($value, ['https']);
        }

        return self::sanitize($value);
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
            return [
                'html' => self::sanitize((string) wp_oembed_get($value)),
                'url' => $value,
            ];
        }

        return ['html' => self::sanitize($value), 'url' => ''];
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
}
