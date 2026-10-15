<?php
declare(strict_types=1);

// Gera uma apresentação independente de PHP, internet e servidor web.
if (PHP_SAPI !== 'cli' || empty($argv[1])) {
    fwrite(STDERR, "Uso: php tools/export-preview.php /caminho/apresentacao.html\n");
    exit(1);
}

$root = dirname(__DIR__);
ob_start();
require $root . '/public/index.php';
$html = ob_get_clean();
$css = file_get_contents($root . '/public/assets/css/site.css');
$js = file_get_contents($root . '/public/assets/js/site.js');
$image = 'data:image/webp;base64,' . base64_encode(file_get_contents($root . '/public/assets/images/studio-conceito.webp'));
$icon = 'data:image/svg+xml;base64,' . base64_encode(file_get_contents($root . '/public/assets/images/favicon.svg'));
$css = str_replace('../images/studio-conceito.webp', $image, $css);
$html = str_replace('href="assets/images/favicon.svg"', 'href="' . $icon . '"', $html);
$html = str_replace('  <link rel="preload" as="image" href="assets/images/studio-conceito.webp">', '', $html);
$html = str_replace('<link rel="stylesheet" href="assets/css/site.css">', '<style>' . $css . '</style>', $html);
$html = str_replace('<script src="assets/js/site.js" defer></script>', '', $html);
$html = str_replace('</body>', '<script>' . $js . '</script></body>', $html);
if (file_put_contents($argv[1], $html) === false) {
    fwrite(STDERR, "Não foi possível salvar a apresentação.\n");
    exit(1);
}
echo "Apresentação offline criada: " . $argv[1] . PHP_EOL;
