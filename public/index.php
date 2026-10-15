<?php
declare(strict_types=1);

// Única entrada pública: inicialização e roteamento ficam fora da raiz web.
require_once dirname(__DIR__) . '/php/bootstrap.php';
require dirname(__DIR__) . '/php/routes.php';
