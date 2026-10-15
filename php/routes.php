<?php
declare(strict_types=1);

// Lista fechada: nenhum caminho recebido do visitante é usado em includes.
// O servidor de desenvolvimento pode encaminhar caminhos inexistentes para index.php.
// Esses caminhos devem responder 404, em vez de mostrar a home com status 200.
$hasUnknownPath = PHP_SAPI !== 'cli' && !empty($_SERVER['PATH_INFO']);
$requestedPage = $hasUnknownPath ? '' : ($_GET['pagina'] ?? 'inicio');
$page = is_string($requestedPage) ? $requestedPage : '';
if (!isset($pages[$page])) {
    http_response_code(404);
    $page = '404';
}
require __DIR__ . '/pages/' . ($page === 'inicio' ? 'home.php' : 'institutional.php');
