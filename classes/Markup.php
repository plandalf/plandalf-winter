<?php

namespace Plandalf\Checkout\Classes;

final class Markup
{
    public const HOST = 'admin.plandalf.dev';
    public const HOST_ERROR = 'Enter a valid Plandalf host such as admin.plandalf.dev, without a protocol, port or path.';

    public static function validHost(mixed $host): bool
    {
        return is_string($host) && strlen($host) <= 253
            && preg_match('/\A(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+plandalf\.dev\z/i', $host) === 1;
    }

    public static function slug(mixed $value): string
    {
        $value = is_string($value) ? trim($value) : '';
        if (filter_var($value, FILTER_VALIDATE_URL) && preg_match('~^https?://~i', $value)) {
            $path = rtrim((string) parse_url($value, PHP_URL_PATH), '/');
            $value = substr($path, strrpos($path, '/') + 1);
        }
        return preg_match('/\A[a-zA-Z0-9_-]+\z/', $value) ? $value : '';
    }

    private static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function render(string $type, array $params, string $defaultMode): string
    {
        $params = array_filter($params, 'is_string');
        $slug = self::slug($params['slug'] ?? '');
        if ($slug === '') {
            return '';
        }

        $mode = $params['mode'] ?? '';
        if (!in_array($mode, ['live', 'test'], true)) {
            $mode = $defaultMode === 'test' ? 'test' : 'live';
        }

        $frame = $params['frame'] ?? '';
        $attrs = match ($type) {
            'checkout' => [
                'present' => $slug, 'mode' => $mode,
                'frame' => in_array($frame, ['modal', 'slideout', 'bottom', 'fullscreen'], true) ? $frame : 'modal',
                'size' => $params['size'] ?? '',
                'apply-promo' => self::slug($params['timer'] ?? ''),
            ],
            'embed' => ['mount' => $slug, 'mode' => $mode],
            'timer' => [
                'promo' => $slug,
                'frame' => in_array($frame, ['inline', 'bar', 'banner'], true) ? $frame : 'inline',
            ],
        };

        $html = '';
        foreach ($attrs as $key => $value) {
            if ($value !== '') {
                $html .= ' data-plandalf-'.$key.'="'.self::escape($value).'"';
            }
        }

        if ($type === 'checkout') {
            $class = trim($params['class'] ?? 'btn btn-primary');
            $class = $class !== '' ? ' class="'.self::escape($class).'"' : '';

            return '<button type="button"'.$class.$html.'>'.self::escape($params['label'] ?? 'Buy now').'</button>';
        }

        return '<div'.$html.'></div>';
    }

    public static function inject(string $html, mixed $host): string
    {
        if (!self::validHost($host)) {
            return $html;
        }

        if (!preg_match('/<(?:button|div)\b[^>]*\sdata-plandalf-(?:present|mount|promo)=/i', $html)) {
            return $html;
        }

        if (preg_match('~<script\b[^>]*\bsrc\s*=\s*["\']https://[\w.-]+\.plandalf\.dev/js/plandalf-sdk\.js\b~i', $html)) {
            return $html;
        }

        $script = '<script async src="https://'.self::escape($host).'/js/plandalf-sdk.js"></script>';
        $end = strripos($html, '</body>');

        return substr_replace($html, $script, $end === false ? strlen($html) : $end, 0);
    }
}
