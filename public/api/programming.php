<?php
declare(strict_types=1);
require dirname(__DIR__, 2) . '/php/services/schedule.php';
$content = require dirname(__DIR__, 2) . '/php/data/content.php';
$schedule = require dirname(__DIR__, 2) . '/php/data/schedule.php';
$now = new DateTimeImmutable('now', new DateTimeZone('America/Sao_Paulo'));
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
echo json_encode(['server_time' => $now->getTimestamp(), 'events' => schedule_events($schedule, $content['catalog'], $now)], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
