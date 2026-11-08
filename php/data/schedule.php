<?php
declare(strict_types=1);

// Publicar somente a grade aprovada. Dias ISO: 1 = segunda, 7 = domingo.
// Cada entrada: ['program' => título exato do catálogo, 'start' => 'HH:MM', 'end' => 'HH:MM'].
// Fim menor que início representa término no dia seguinte. Não usar dados de exemplo em produção.
return [
    'timezone' => 'America/Sao_Paulo',
    'valid_from' => null,
    'valid_until' => null,
    'days' => [1 => [], 2 => [], 3 => [], 4 => [], 5 => [], 6 => [], 7 => []],
];
