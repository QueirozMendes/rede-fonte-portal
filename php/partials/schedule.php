  <section data-server-time="<?= $scheduleNow->getTimestamp() ?>" data-schedule="<?= e(json_encode($scheduleEvents, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)) ?>" class="broadcast-schedule section" id="programacao" aria-labelledby="schedule-title"><div class="container"><div class="section-heading">
      <h2 id="schedule-title">Horários da semana</h2>
      <a class="text-link" href="<?= e(page_url('inicio', 'programacao')) ?>">Ver programas <span aria-hidden="true">↗</span></a>
    </div>
    <div class="day-picker" role="group" aria-label="Escolher dia da programação"><?php foreach ($content['days'] as $index => $day): ?><button type="button" class="day<?= $index === $today ? ' selected' : '' ?>" aria-pressed="<?= $index === $today ? 'true' : 'false' ?>" data-day="<?= e($day) ?>" data-day-date="<?= e($scheduleNow->modify('+' . (($index - $today + 7) % 7) . ' days')->format('Y-m-d')) ?>"><?= e($day) ?></button><?php endforeach; ?></div>
    <div class="schedule-summary" aria-live="polite"><h3><span id="schedule-day"><?= e($content['days'][$today]) ?></span><span class="schedule-subtitle"> · horários em atualização</span></h3><span>Conheça o catálogo da emissora</span></div>
    <div id="schedule-entries" class="schedule-entries" aria-live="polite"></div>
  </div></section>
