<?php
declare(strict_types=1);
require dirname(__DIR__) . '/php/services/schedule.php';
$now = new DateTimeImmutable('2026-11-09 00:30:00', new DateTimeZone('America/Sao_Paulo'));
$catalog = ['Programa A', 'Programa B'];
$fixture = ['valid_from' => '2026-11-01', 'valid_until' => '2026-11-30', 'days' => [7 => [['program' => 'Programa A', 'start' => '23:00', 'end' => '01:00']], 1 => [['program' => 'Programa B', 'start' => '01:00', 'end' => '02:00']]]];
$events = schedule_events($fixture, $catalog, $now);
$state = on_air_programs($events, $now->getTimestamp());
$checks = ['Virada de domingo para segunda preserva programa no ar' => $state['current']['program'] === 'Programa A' && $state['next']['program'] === 'Programa B'];
$boundary = on_air_programs($events, $now->setTime(1, 0)->getTimestamp());
$checks['Troca de programa no minuto exato sem sobreposição'] = $boundary['current']['program'] === 'Programa B';
$expired = $fixture; $expired['valid_until'] = '2026-11-07';
$checks['Grade vencida não identifica programas'] = schedule_events($expired, $catalog, $now) === [];
$unapproved = $fixture; $unapproved['valid_from'] = null;
$checks['Grade sem aprovação não é publicada'] = schedule_events($unapproved, $catalog, $now) === [];
$invalid = $fixture; $invalid['days'][1][] = ['program' => 'Programa B', 'start' => '00:45', 'end' => '02:00'];
$checks['Sobreposição impede uma grade ambígua'] = schedule_events($invalid, $catalog, $now) === [];
$invalid = $fixture; $invalid['days'] = [1 => [['program' => 'Programa A', 'start' => '25:00', 'end' => '26:00'], ['program' => 'Desconhecido', 'start' => '01:00', 'end' => '02:00']]];
$checks['Horário inválido e título desconhecido são rejeitados'] = schedule_events($invalid, $catalog, $now) === [];
$invalid = $fixture; $invalid['valid_from'] = '2026-02-30';
$checks['Data impossível não é normalizada silenciosamente'] = schedule_events($invalid, $catalog, $now) === [];
$official = require dirname(__DIR__) . '/php/data/schedule.php';
$officialTitles = array_unique(array_column(array_merge(...array_values($official['days'])), 'program'));
foreach (range(1, 5) as $weekday) {
    $date = new DateTimeImmutable('2026-12-' . (6 + $weekday), new DateTimeZone('America/Sao_Paulo'));
    $actual = schedule_events($official, $officialTitles, $date);
    foreach (['12:59' => 'Momento de Fé', '13:00' => 'Jornal da Fonte', '13:29' => 'Jornal da Fonte', '13:30' => 'Fonte Esporte', '13:59' => 'Fonte Esporte'] as $time => $title) {
        [$hour, $minute] = array_map('intval', explode(':', $time));
        $selected = on_air_programs($actual, $date->setTime($hour, $minute)->getTimestamp());
        $checks['Grade oficial dia ' . $weekday . ' às ' . $time] = ($selected['current']['program'] ?? null) === $title;
    }
    $selected = on_air_programs($actual, $date->setTime(14, 0)->getTimestamp());
    $checks['Programa das 14h preservado no dia ' . $weekday] = ($selected['current']['program'] ?? null) !== 'Fonte Esporte' && $selected['current'] !== null;
}
foreach ($checks as $name => $passed) echo ($passed ? 'PASS ' : 'FAIL ') . $name . PHP_EOL;
exit(in_array(false, $checks, true) ? 1 : 0);
