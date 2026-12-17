<?php

/**
 * Plugin Name: AMpratas public URL
 * Description: Quando a loja é aberta por um túnel HTTPS (ngrok ou Cloudflare), gera links e arquivos no mesmo endereço público. Sem isso o WordPress aponta CSS e imagens para https://localhost:8091, que o navegador não carrega.
 */

if (! defined('ABSPATH')) {
    exit;
}

function ampratas_public_base(): string
{
    $host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
    if ($host === '' || $host === 'localhost' || str_starts_with($host, 'localhost:') || $host === '127.0.0.1' || str_starts_with($host, '127.0.0.1:')) {
        return '';
    }

    $allowed = str_ends_with($host, '.ngrok-free.dev')
        || str_ends_with($host, '.ngrok-free.app')
        || str_ends_with($host, '.ngrok.app')
        || str_ends_with($host, '.trycloudflare.com');

    if (! $allowed) {
        return '';
    }

    return 'https://'.$host;
}

function ampratas_rewrite_public_url(string $url): string
{
    $base = ampratas_public_base();
    if ($base === '' || $url === '') {
        return $url;
    }

    $parts = wp_parse_url($url);
    if (! is_array($parts)) {
        return $url;
    }

    $path = $parts['path'] ?? '';
    $query = isset($parts['query']) ? '?'.$parts['query'] : '';
    $fragment = isset($parts['fragment']) ? '#'.$parts['fragment'] : '';

    return $base.$path.$query.$fragment;
}

add_filter('home_url', 'ampratas_rewrite_public_url');
add_filter('site_url', 'ampratas_rewrite_public_url');
add_filter('content_url', 'ampratas_rewrite_public_url');
add_filter('plugins_url', 'ampratas_rewrite_public_url');
add_filter('theme_file_uri', 'ampratas_rewrite_public_url');
add_filter('style_loader_src', 'ampratas_rewrite_public_url');
add_filter('script_loader_src', 'ampratas_rewrite_public_url');
add_filter('wp_get_attachment_url', 'ampratas_rewrite_public_url');

/**
 * O HTML ainda pode sair com URLs de localhost em srcset, fontes e scripts.
 * No túnel público, troca essas URLs pelo endereço HTTPS da requisição.
 */
function ampratas_rewrite_public_html(string $html): string
{
    $base = ampratas_public_base();
    if ($base === '' || $html === '') {
        return $html;
    }

    $escaped = str_replace('/', '\\/', $base);

    return str_replace(
        [
            'https://localhost:8091',
            'http://localhost:8091',
            'https:\\/\\/localhost:8091',
            'http:\\/\\/localhost:8091',
        ],
        [$base, $base, $escaped, $escaped],
        $html
    );
}

function ampratas_start_public_html_rewrite(): void
{
    if (ampratas_public_base() === '') {
        return;
    }

    ob_start('ampratas_rewrite_public_html');
}

add_action('template_redirect', 'ampratas_start_public_html_rewrite', 0);
add_action('admin_init', 'ampratas_start_public_html_rewrite', 0);
