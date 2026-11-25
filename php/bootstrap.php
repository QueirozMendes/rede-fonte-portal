<?php
declare(strict_types=1);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$content = require __DIR__ . '/data/content.php';
$media = require __DIR__ . '/config/media.php';
$programDetails = require __DIR__ . '/data/programs.php';
$institutional = require __DIR__ . '/data/institutional.php';
require_once __DIR__ . '/services/schedule.php';
$schedule = require __DIR__ . '/data/schedule.php';
$scheduleNow = new DateTimeImmutable('now', new DateTimeZone('America/Sao_Paulo'));
$scheduleEvents = schedule_events($schedule, $content['catalog'], $scheduleNow);
$onAir = on_air_programs($scheduleEvents, $scheduleNow->getTimestamp());

$hasTvSource = filter_var($media['tv_url'], FILTER_VALIDATE_URL) && parse_url($media['tv_url'], PHP_URL_SCHEME) === 'https';
require_once __DIR__ . '/services/news.php';
$news = latest_news();
$whatsappNumber = preg_replace('/\D/', '', (string) $media['commercial_whatsapp']);
$commercialWhatsapp = preg_match('/^55[1-9][0-9]{9,10}$/', $whatsappNumber) ? 'https://wa.me/' . $whatsappNumber : '';

function page_url(string $page = 'inicio', string $anchor = ''): string
{
    return 'index.php' . ($page === 'inicio' ? '' : '?pagina=' . rawurlencode($page)) . ($anchor !== '' ? '#' . rawurlencode($anchor) : '');
}

$pages = [
    'inicio' => 'Rede Fonte | Bem-vindo à nossa rede',
    'rede' => 'A Rede Fonte | Informação, inspiração e valores',
    'grade' => 'Grade de programação | Rede Fonte',
    'tv' => 'Fonte TV | Informação, educação e fé',
    'anuncie' => 'Anuncie | Conecte sua marca à Fonte TV',
    'contato' => 'Contato | Converse com a Rede Fonte',
];
