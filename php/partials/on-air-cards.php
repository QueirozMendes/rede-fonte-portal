<div class="on-air-grid">
<?php foreach (['current' => 1, 'next' => 21] as $type => $fallbackIndex):
    $entry = $onAir[$type];
    $index = $entry ? array_search($entry['program'], $content['catalog'], true) : $fallbackIndex;
    $detail = $index !== false ? ($programDetails[$index] ?? []) : [];
    $title = $entry['program'] ?? $content['catalog'][$fallbackIndex];
    $image = $detail['banner_image'] ?? $detail['image'] ?? '';
    $label = $entry ? ($type === 'current' ? 'ASSISTA AGORA' : 'PRÓXIMO PROGRAMA') : ($type === 'current' ? 'EM DESTAQUE' : 'CONHEÇA TAMBÉM');
?>
  <article class="on-air-card <?= $type === 'current' ? 'now-card' : 'next-card' ?> reveal" data-on-air-card="<?= e($type) ?>" data-fallback-title="<?= e($content['catalog'][$fallbackIndex]) ?>">
    <figure class="on-air-art"><img data-<?= e($type) ?>-image src="<?= e($image ?: 'assets/images/brand/rede-fonte-logo.png') ?>" alt="<?= e($image !== '' ? 'Banner de ' . $title : 'Rede Fonte · capa em atualização') ?>" width="1280" height="720" loading="lazy"></figure>
    <div class="on-air-content"><span class="small-tag" data-card-label><?= e($label) ?></span><h3 data-<?= e($type) ?>-title><?= e($title) ?></h3><p data-<?= e($type) ?>-time><?= $entry ? e($entry['label'] . ' · horário de Brasília') : 'Programa do catálogo da Fonte TV. Horários de exibição em atualização.' ?></p>
    <?php if ($type === 'current'): ?><a href="#ao-vivo" class="text-link" data-open-tv>Ampliar transmissão <span aria-hidden="true">⛶</span></a><?php else: ?><a class="text-link" href="<?= e(page_url('grade')) ?>">Explorar a grade <span aria-hidden="true">↗</span></a><?php endif; ?></div>
  </article>
<?php endforeach; ?>
</div>
