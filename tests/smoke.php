<?php
declare(strict_types=1);
ob_start(); require dirname(__DIR__) . '/public/index.php'; $html = ob_get_clean();
$checks = [
    'Idioma definido' => str_contains($html, 'lang="pt-BR"'),
    'Escape de conteúdo' => e('<script>"&') === '&lt;script&gt;&quot;&amp;',
    'Abertura da reunião' => str_contains($html, 'Bem-vindo à') && str_contains($html, '24 horas por dia'),
    'Rádio autorizada sem autoplay sonoro' => str_contains($html, 'id="radio-audio" preload="none"') && !preg_match('/<audio[^>]*autoplay/', $html),
    'Uma única TV' => substr_count($html, 'id="tv-video"') === 1,
    'Abas disponíveis na home' => substr_count($html, 'data-day=') === 7,
    'Grade fora da home' => !str_contains($html, 'id="schedule-entries"'),
    'Catálogo único com 27 programas' => substr_count($html, 'data-program-open=') === 27,
    'Institucional no final' => strpos($html, 'id="institucional"') > strpos($html, 'id="noticias"'),
    'Blocos duplicados removidos' => !str_contains($html, 'id="destaques"') && !str_contains($html, 'class="quick-strip"') && !str_contains($html, 'beliefs-ribbon'),
    'Notícias reais com fonte' => count($news['items']) === 2 && str_contains($html, $news['items'][0]['url']),
    'Sem metadados de demonstração na abertura' => !str_contains($html, 'NOVA EXPERIÊNCIA DIGITAL') && !str_contains($html, 'TV & INSTITUCIONAL'),
];
$renderedPages = ['inicio' => $html];
foreach (['rede', 'tv', 'grade', 'anuncie', 'contato'] as $route) {
    $_GET['pagina'] = $route;
    ob_start(); require dirname(__DIR__) . '/public/index.php'; $renderedPages[$route] = ob_get_clean();
    $checks['Página ' . $route . ' renderiza'] = str_contains($renderedPages[$route], '<main id="conteudo">');
}
$checks['Sete dias na grade'] = substr_count($renderedPages['grade'], 'data-day=') === 7;
$checks['Assets, IDs e links entre páginas'] = true;
foreach ($renderedPages as $name => $rendered) {
    preg_match_all('/\bid="([^"]+)"/', $rendered, $ids);
    if (count($ids[1]) !== count(array_unique($ids[1]))) $checks['Assets, IDs e links entre páginas'] = false;
    preg_match_all('/(?:href|src)="(assets\/[^"?#]+)"/', $rendered, $assets);
    foreach ($assets[1] as $asset) if (!is_file(dirname(__DIR__) . '/public/' . $asset)) $checks['Assets, IDs e links entre páginas'] = false;
    preg_match_all('/href="((?:index\.php|#)[^"]*)"/', $rendered, $links);
    foreach ($links[1] as $link) {
        $parts = parse_url(html_entity_decode($link, ENT_QUOTES, 'UTF-8')); parse_str($parts['query'] ?? '', $query);
        $target = str_starts_with($link, '#') ? $name : ($query['pagina'] ?? 'inicio');
        if (!isset($renderedPages[$target]) || (isset($parts['fragment']) && !str_contains($renderedPages[$target], 'id="' . $parts['fragment'] . '"'))) $checks['Assets, IDs e links entre páginas'] = false;
    }
}
$checks['Capas oficiais e fallback identificados'] = substr_count($html, 'class="broadcast-cover cover-') === 27 && substr_count($html, 'has-official-cover') === 26 && str_contains($html, 'ARTE PROVISÓRIA');
$checks['Arte do Fonte Notícias nas duas páginas do catálogo'] = str_contains($html, 'fonte-noticias.jpg') && str_contains($renderedPages['tv'], 'fonte-noticias.jpg');
$checks['Artes do Jornal da Fonte no catálogo'] = str_contains($html, 'jornal-da-fonte.jpg') && str_contains($renderedPages['tv'], 'jornal-da-fonte-banner.jpg');
$checks['História preparada sem inventar fatos'] = str_contains($renderedPages['rede'], 'id="historia"') && str_contains($renderedPages['rede'], 'Conteúdo histórico em atualização.');
$checks['Página TV abre detalhes de todos os programas'] = substr_count($renderedPages['tv'], 'data-program-open=') === 27;
$checks['Banner de vitrine sem horário inventado'] = str_contains($html, 'data-program-banner') && ($onAir['current'] ? str_contains($html, e($onAir['current']['program'])) : str_contains($html, 'CONHEÇA NOSSOS PROGRAMAS'));
$checks['Comercial oficial preservado'] = str_contains($renderedPages['anuncie'], 'comercial@sistemafonte.com.br');
$checks['Menu simplificado'] = !str_contains($html, 'institutional-menu') && str_contains($html, 'Rede Fonte News');
$fixture = [['id' => 1, 'link' => 'https://redefontenews.com.br/teste/', 'title' => ['rendered' => '<b>Teste &amp; notícia</b>'], '_embedded' => ['wp:featuredmedia' => [['source_url' => 'https://evil.example/imagem.jpg']]]], ['link' => 'https://evil.example/', 'title' => ['rendered' => 'Fora da origem']]];
$sanitized = normalize_news($fixture);
$checks['Feed rejeita origem externa e remove HTML'] = count($sanitized) === 1 && $sanitized[0]['title'] === 'Teste & notícia' && $sanitized[0]['image'] === '';
$_GET['pagina'] = '../php/config/media.php'; ob_start(); require dirname(__DIR__) . '/public/index.php'; $invalidPage = ob_get_clean();
$checks['Rota desconhecida retorna 404'] = http_response_code() === 404 && str_contains($invalidPage, 'Página não encontrada');
unset($_GET['pagina']); http_response_code(200);
foreach ($checks as $name => $passed) echo ($passed ? 'PASS ' : 'FAIL ') . $name . PHP_EOL;
exit(in_array(false, $checks, true) ? 1 : 0);
