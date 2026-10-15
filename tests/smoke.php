<?php
declare(strict_types=1);
ob_start();
require dirname(__DIR__) . '/public/index.php';
$html = ob_get_clean();
$checks = [
    'Idioma definido' => str_contains($html, 'lang="pt-BR"'),
    'Player identificado' => str_contains($html, 'Player placeholder'),
    'Sem player externo fictício' => !str_contains($html, '<iframe') && !str_contains($html, '<video'),
    'Sem rádio' => stripos($html, 'Fonte FM') === false,
    'Sete dias disponíveis' => substr_count($html, 'data-day=') === 7,
    'Sem notícias inventadas' => str_contains($html, 'Nenhuma notícia foi publicada'),
    'Escape de conteúdo' => e('<script>"&') === '&lt;script&gt;&quot;&amp;',
];
preg_match_all('/\bid="([^"]+)"/', $html, $ids);
preg_match_all('/href="#([^"]+)"/', $html, $anchors);
$checks['Âncoras válidas'] = count(array_diff($anchors[1], $ids[1])) === 0;
$checks['IDs únicos'] = count($ids[1]) === count(array_unique($ids[1]));
preg_match_all('/(?:href|src)="(assets\/[^"?#]+)"/', $html, $assets);
$checks['Arquivos locais presentes'] = true;
foreach ($assets[1] as $asset) {
    if (!is_file(dirname(__DIR__) . '/public/' . $asset)) {
        $checks['Arquivos locais presentes'] = false;
    }
}
$checks['Arte conceitual identificada'] = str_contains($html, 'não representa instalações oficiais');
$renderedPages = ['inicio' => $html];
foreach (['rede', 'tv', 'anuncie', 'contato'] as $route) {
    $_GET['pagina'] = $route;
    ob_start();
    require dirname(__DIR__) . '/public/index.php';
    $renderedPages[$route] = ob_get_clean();
    $checks['Página ' . $route . ' renderiza'] = str_contains($renderedPages[$route], '<main id="conteudo">') && !str_contains($renderedPages[$route], 'Fonte FM');
}
$checks['Links internos e âncoras entre páginas'] = true;
foreach ($renderedPages as $rendered) {
    preg_match_all('/href="(index\.php[^\"]*)"/', $rendered, $links);
    foreach ($links[1] as $link) {
        $parts = parse_url(html_entity_decode($link, ENT_QUOTES, 'UTF-8'));
        parse_str($parts['query'] ?? '', $query);
        $target = $query['pagina'] ?? 'inicio';
        if (!isset($renderedPages[$target]) || (isset($parts['fragment']) && !str_contains($renderedPages[$target], 'id="' . $parts['fragment'] . '"'))) {
            $checks['Links internos e âncoras entre páginas'] = false;
        }
    }
}
$checks['Catálogo oficial completo'] = substr_count($renderedPages['tv'], 'data-program=') === 25;
$checks['Contato correto'] = str_contains($renderedPages['contato'], 'tel:+556232541051');
$checks['Comercial correto'] = str_contains($renderedPages['anuncie'], 'comercial@sistemafonte.com.br') && str_contains($renderedPages['anuncie'], 'tel:+556232541024');
$checks['Logo oficial utilizada'] = str_contains($html, 'src="assets/images/brand/rede-fonte-logo.png"');
$_GET['pagina'] = '../config/database.php';
ob_start();
require dirname(__DIR__) . '/public/index.php';
$invalidPage = ob_get_clean();
$checks['Rota desconhecida retorna 404'] = http_response_code() === 404 && str_contains($invalidPage, 'Página não encontrada') && !str_contains($invalidPage, 'DB_PASSWORD');
unset($_GET['pagina']);
http_response_code(200);
foreach ($checks as $name => $passed) {
    echo ($passed ? 'PASS ' : 'FAIL ') . $name . PHP_EOL;
}
exit(in_array(false, $checks, true) ? 1 : 0);
