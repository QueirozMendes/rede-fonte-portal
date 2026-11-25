  <section data-server-time="<?= $scheduleNow->getTimestamp() ?>" data-schedule="<?= e(json_encode($scheduleEvents, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)) ?>" class="broadcast-schedule section" id="programacao" aria-labelledby="schedule-title"><div class="container"><div class="section-heading">
      <h2 id="schedule-title">Horários da semana</h2>
      <a class="text-link" href="<?= e(page_url('inicio', 'programacao')) ?>">Ver programas <span aria-hidden="true">↗</span></a>
    </div>
    <?php require __DIR__ . '/schedule-days.php'; ?>
    <div id="schedule-entries" class="schedule-entries" aria-live="polite"></div>
  </div></section>
