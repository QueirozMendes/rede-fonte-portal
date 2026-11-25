<?php
declare(strict_types=1);

/** Não exibe eventos sem validade editorial, título conhecido ou horário válido. */
function schedule_events(array $schedule, array $catalog, DateTimeImmutable $now): array
{
    $zone = new DateTimeZone('America/Sao_Paulo');
    $now = $now->setTimezone($zone);
    $from = $schedule['valid_from'] ?? '';
    $until = $schedule['valid_until'] ?? '';
    foreach ([$from, $until] as $date) {
        if (!is_string($date) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) return [];
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date, $zone);
        if (!$parsed || $parsed->format('Y-m-d') !== $date) return [];
    }
    if ($from > $until) return [];
    $approvedTitles = array_merge($catalog, $schedule['additional_titles'] ?? []);
    $events = [];
    for ($offset = -1; $offset <= 7; $offset++) {
        $day = $now->setTime(0, 0)->modify(($offset >= 0 ? '+' : '') . $offset . ' days');
        $date = $day->format('Y-m-d');
        if ($date < $from || $date > $until) continue;
        foreach ($schedule['days'][(int) $day->format('N')] ?? [] as $entry) {
            if (!in_array($entry['program'] ?? null, $approvedTitles, true)) continue;
            if (!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $entry['start'] ?? '') || !preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $entry['end'] ?? '')) continue;
            if ($entry['start'] === $entry['end']) continue;
            $start = new DateTimeImmutable($date . ' ' . $entry['start'], $zone);
            $end = new DateTimeImmutable($date . ' ' . $entry['end'], $zone);
            if ($end < $start) $end = $end->modify('+1 day');
            $events[] = ['program' => $entry['program'], 'day' => (int) $day->format('N'), 'date' => $date, 'start' => $start->getTimestamp(), 'end' => $end->getTimestamp(), 'label' => $entry['start'] . ' – ' . $entry['end']];
        }
    }
    usort($events, static fn ($a, $b) => $a['start'] <=> $b['start']);
    // Uma grade ambígua não pode identificar o programa no ar.
    for ($i = 1; $i < count($events); $i++) if ($events[$i]['start'] < $events[$i - 1]['end']) return [];
    return $events;
}

function on_air_programs(array $events, int $timestamp): array
{
    $current = null; $next = null;
    foreach ($events as $event) {
        if ($event['start'] <= $timestamp && $timestamp < $event['end']) $current = $event;
        if ($event['start'] > $timestamp && $next === null) $next = $event;
    }
    return ['current' => $current, 'next' => $next];
}
