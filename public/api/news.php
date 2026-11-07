<?php
declare(strict_types=1);
require dirname(__DIR__, 2) . '/php/services/news.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: public, max-age=60');
header('X-Content-Type-Options: nosniff');
echo json_encode(latest_news(true), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
