<?php

function json_value($value): string
{
    return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG
        | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR);
}

function breadcrumb_schema(array $links): array
{
    $items = [];
    foreach ($links as $index => [$label, $path]) {
        $items[] = ['@type' => 'ListItem', 'position' => $index + 1, 'name' => $label, 'item' => absolute_url($path)];
    }
    return ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items];
}

function article_schema(array $item, string $heading, string $path, ?string $image): array
{
    $article = [
        '@context' => 'https://schema.org', '@type' => 'Article', 'headline' => $heading,
        'description' => $item['excerpt'], 'inLanguage' => 'vi',
        'author' => ['@type' => 'Organization', 'name' => 'Ban biên tập An Cư NOXH', 'url' => absolute_url('/gioi-thieu')],
        'mainEntityOfPage' => absolute_url($path), 'datePublished' => utc_iso($item['published_at']),
        'dateModified' => utc_iso(max($item['published_at'], $item['updated_at'])),
    ];
    if ($image) {
        $article['image'] = absolute_url($image);
    }
    return $article;
}

function utc_iso(string $stamp): string
{
    return (new DateTimeImmutable($stamp, new DateTimeZone('UTC')))->format(DATE_ATOM);
}

function content_image(?string $path): ?string
{
    return $path && preg_match('~^/?uploads/projects/[a-zA-Z0-9_-]+\.(?:webp|avif|jpe?g|png)$~D', $path)
        ? '/' . ltrim($path, '/') : null;
}

function http_link(?string $value): bool
{
    return $value !== null && (bool) filter_var($value, FILTER_VALIDATE_URL)
        && in_array(strtolower(parse_url($value, PHP_URL_SCHEME) ?? ''), ['https', 'http'], true);
}
