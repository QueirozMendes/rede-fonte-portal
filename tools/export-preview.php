<?php
declare(strict_types=1);

// Exporta a apresentação navegável. Áudio e links externos continuam exigindo internet.
if (PHP_SAPI !== 'cli' || empty($argv[1])) {
    fwrite(STDERR, "Uso: php tools/export-preview.php /caminho/fonte-tv-apresentacao.html\n"); exit(1);
}
$root = dirname(__DIR__);
$outputDirectory = dirname($argv[1]);
if (!is_dir($outputDirectory)) { fwrite(STDERR, "A pasta de destino não existe.\n"); exit(1); }
function presentation_asset(string $file): string
{
    $mime = match (strtolower(pathinfo($file, PATHINFO_EXTENSION))) { 'webp' => 'image/webp', 'png' => 'image/png', 'jpg', 'jpeg' => 'image/jpeg', 'svg' => 'image/svg+xml', default => 'application/octet-stream' };
    $bytes = file_get_contents($file);
    if ($bytes === false) throw new RuntimeException('Asset não encontrado: ' . $file);
    return 'data:' . $mime . ';base64,' . base64_encode($bytes);
}
require_once $root . '/php/bootstrap.php';
// A apresentação usa o snapshot local, para incorporar também as fotos sem depender do cache do servidor.
$news = json_decode((string) file_get_contents($root . '/php/data/news-snapshot.json'), true);
$exportPaths = ['inicio' => basename($argv[1]), 'rede' => 'rede.html', 'tv' => 'tv.html', 'grade' => 'grade.html', 'anuncie' => 'anuncie.html', 'contato' => 'contato.html'];
foreach ($exportPaths as $pageKey => $filename) {
    $_GET['pagina'] = $pageKey;
    ob_start(); require $root . '/public/index.php'; $html = ob_get_clean();
    $html = str_replace('<html lang="pt-BR">', '<html lang="pt-BR" data-offline-preview="true">', $html);
    $html = preg_replace('/<link rel="preload"[^>]+>/', '', $html);
    $html = preg_replace_callback('/<link rel="stylesheet" href="(assets\/css\/[^\"]+)">/', static function ($match) use ($root) {
        $file = $root . '/public/' . $match[1];
        $css = file_get_contents($file);
        $css = preg_replace_callback('/url\([\'\"]?([^\)\'\"]+)[\'\"]?\)/', static function ($url) use ($file) {
            if (str_starts_with($url[1], 'data:') || str_starts_with($url[1], 'http')) return $url[0];
            return 'url("' . presentation_asset(dirname($file) . '/' . $url[1]) . '")';
        }, $css);
        return '<style>' . $css . '</style>';
    }, $html);
    $html = preg_replace_callback('/((?:src|href)=")((?:assets\/images\/)[^\"]+)(")/', static fn ($match) => $match[1] . presentation_asset($root . '/public/' . $match[2]) . $match[3], $html);
    $scripts = '';
    $html = preg_replace_callback('/<script src="(assets\/js\/[^\"]+)" defer><\/script>/', static function ($match) use ($root, &$scripts) {
        $scripts .= '<script>' . str_ireplace('</script', '<\/script', file_get_contents($root . '/public/' . $match[1])) . '</script>';
        return '';
    }, $html);
    $html = str_replace('</body>', $scripts . '</body>', $html);
    foreach ($exportPaths as $targetKey => $targetFile) {
        if ($targetKey !== 'inicio') $html = str_replace('href="index.php?pagina=' . $targetKey, 'href="' . $targetFile, $html);
    }
    $html = str_replace('href="index.php', 'href="' . $exportPaths['inicio'], $html);
    if (file_put_contents($outputDirectory . DIRECTORY_SEPARATOR . $filename, $html) === false) throw new RuntimeException('Falha ao salvar a apresentação.');
    echo 'Página criada: ' . $filename . PHP_EOL;
}
