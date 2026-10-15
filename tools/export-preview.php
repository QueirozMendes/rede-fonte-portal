<?php
declare(strict_types=1);

// Exporta as páginas da proposta para arquivos independentes de PHP e internet.
if (PHP_SAPI !== 'cli' || empty($argv[1])) {
    fwrite(STDERR, "Uso: php tools/export-preview.php /caminho/fonte-tv-apresentacao.html\n");
    exit(1);
}
$root = dirname(__DIR__);
$destination = $argv[1];
$outputDirectory = dirname($destination);
if (!is_dir($outputDirectory)) {
    fwrite(STDERR, "A pasta de destino não existe.\n");
    exit(1);
}
$image = 'data:image/webp;base64,' . base64_encode(file_get_contents($root . '/public/assets/images/hero/studio-conceito.webp'));
$logo = 'data:image/png;base64,' . base64_encode(file_get_contents($root . '/public/assets/images/brand/rede-fonte-logo.png'));
$css = file_get_contents($root . '/public/assets/css/site.css');
$experience = file_get_contents($root . '/public/assets/css/experience.css');
$css = str_replace('../images/hero/studio-conceito.webp', $image, $css);
$experience = str_replace('../images/hero/studio-conceito.webp', $image, $experience);
$js = file_get_contents($root . '/public/assets/js/site.js');
$exportPaths = ['inicio' => basename($destination), 'rede' => 'rede.html', 'tv' => 'tv.html', 'anuncie' => 'anuncie.html', 'contato' => 'contato.html'];
foreach ($exportPaths as $pageKey => $filename) {
    $_GET['pagina'] = $pageKey;
    ob_start();
    require $root . '/public/index.php';
    $html = ob_get_clean();
    $html = str_replace('assets/images/brand/rede-fonte-logo.png', $logo, $html);
    $html = str_replace('  <link rel="preload" as="image" href="assets/images/hero/studio-conceito.webp">', '', $html);
    $html = str_replace('<link rel="stylesheet" href="assets/css/site.css">', '<style>' . $css . '</style>', $html);
    $html = str_replace('<link rel="stylesheet" href="assets/css/experience.css">', '<style>' . $experience . '</style>', $html);
    $html = str_replace('<script src="assets/js/site.js" defer></script>', '', $html);
    $html = str_replace('</body>', '<script>' . $js . '</script></body>', $html);
    foreach ($exportPaths as $targetKey => $targetFile) {
        if ($targetKey !== 'inicio') {
            $html = str_replace('href="index.php?pagina=' . $targetKey, 'href="' . $targetFile, $html);
        }
    }
    $html = str_replace('href="index.php', 'href="' . $exportPaths['inicio'], $html);
    $outputPath = $outputDirectory . DIRECTORY_SEPARATOR . $filename;
    if (file_put_contents($outputPath, $html) === false) {
        fwrite(STDERR, "Não foi possível salvar " . $filename . ".\n");
        exit(1);
    }
    echo 'Página offline criada: ' . $filename . PHP_EOL;
}
