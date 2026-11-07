<?php
declare(strict_types=1);

function normalize_news(array $posts): array
{
    $items = [];
    foreach (array_slice($posts, 0, 2) as $post) {
        if (!is_array($post)) continue;
        $url = (string) ($post['link'] ?? '');
        if (parse_url($url, PHP_URL_SCHEME) !== 'https' || parse_url($url, PHP_URL_HOST) !== 'redefontenews.com.br') continue;
        $image = (string) ($post['_embedded']['wp:featuredmedia'][0]['source_url'] ?? '');
        if (parse_url($image, PHP_URL_SCHEME) !== 'https' || parse_url($image, PHP_URL_HOST) !== 'redefontenews.com.br') $image = '';
        $title = trim(html_entity_decode(strip_tags((string) ($post['title']['rendered'] ?? '')), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        if ($title === '') continue;
        $items[] = ['id' => (int) ($post['id'] ?? 0), 'title' => $title, 'url' => $url, 'image' => $image, 'date' => (string) ($post['date'] ?? '')];
    }
    return $items;
}

function latest_news(bool $refresh = false): array
{
    $root = dirname(__DIR__, 2);
    $snapshot = json_decode((string) file_get_contents($root . '/php/data/news-snapshot.json'), true) ?: ['items' => [], 'fetched_at' => ''];
    $cacheFile = $root . '/var/cache/news.json';
    $cached = is_file($cacheFile) ? json_decode((string) file_get_contents($cacheFile), true) : null;
    $data = is_array($cached) && isset($cached['items']) ? $cached : $snapshot;
    $age = time() - (strtotime((string) ($data['fetched_at'] ?? '')) ?: 0);
    if (!$refresh || ($age >= 0 && $age < 300)) return $data;
    $context = stream_context_create(['http' => ['timeout' => 4, 'header' => "Accept: application/json\r\nUser-Agent: FonteTV-Portal/1.0\r\n", 'follow_location' => 0], 'ssl' => ['verify_peer' => true, 'verify_peer_name' => true]]);
    $raw = @file_get_contents('https://redefontenews.com.br/wp-json/wp/v2/posts?per_page=2&_embed=1', false, $context, 0, 1500000);
    $posts = $raw !== false ? json_decode($raw, true) : null;
    $items = is_array($posts) ? normalize_news($posts) : [];
    if (count($items) !== 2) return $data;
    $data = ['items' => $items, 'fetched_at' => gmdate('c')];
    $directory = dirname($cacheFile);
    if ((is_dir($directory) || @mkdir($directory, 0750, true)) && is_writable($directory)) {
        $temporary = tempnam($directory, 'news-');
        if ($temporary !== false) {
            $written = file_put_contents($temporary, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX);
            if ($written !== false) @rename($temporary, $cacheFile);
            if (is_file($temporary)) @unlink($temporary);
        }
    }
    return $data;
}
