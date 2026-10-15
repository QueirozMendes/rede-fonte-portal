<?php
declare(strict_types=1);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$content = require __DIR__ . '/data/content.php';

function page_url(string $page = 'inicio', string $anchor = ''): string
{
    return 'index.php' . ($page === 'inicio' ? '' : '?pagina=' . rawurlencode($page)) . ($anchor !== '' ? '#' . rawurlencode($anchor) : '');
}

$pages = [
    'inicio' => 'Fonte TV | A gente se encontra aqui',
    'rede' => 'A Rede Fonte | Informação, inspiração e valores',
    'tv' => 'Fonte TV | Informação, educação e fé',
    'anuncie' => 'Anuncie | Conecte sua marca à Fonte TV',
    'contato' => 'Contato | Converse com a Rede Fonte',
];
