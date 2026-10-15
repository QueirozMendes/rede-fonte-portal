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
foreach ($checks as $name => $passed) {
    echo ($passed ? 'PASS ' : 'FAIL ') . $name . PHP_EOL;
}
exit(in_array(false, $checks, true) ? 1 : 0);
