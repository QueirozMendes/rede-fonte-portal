<dialog class="broadcast-dialog" id="tv-dialog" aria-labelledby="tv-dialog-title">
  <div class="dialog-top"><div><p class="eyebrow">TRANSMISSÃO</p><h2 id="tv-dialog-title">Fonte TV</h2></div><button type="button" data-close-tv aria-label="Fechar transmissão">✕</button></div>
  <div id="tv-dialog-dock"></div>
  <p class="dialog-help">O som da rádio é pausado ao abrir a TV. Pressione Esc para fechar.</p>
</dialog>
<dialog class="program-dialog" id="program-dialog" data-program-schedule="<?= e(json_encode($scheduleEvents, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)) ?>" aria-labelledby="program-dialog-title">
  <button class="program-dialog-close" type="button" data-close-program aria-label="Fechar detalhes do programa">✕</button>
  <div class="program-dialog-layout"><div class="program-dialog-art"><span class="program-symbol brand-symbol" aria-hidden="true"><img src="assets/images/brand/rede-fonte-logo.png" alt="" width="163" height="50"></span><img data-program-detail-image alt="" hidden></div><div class="program-dialog-copy">
  <p class="eyebrow">PROGRAMAÇÃO FONTE TV</p><h2 id="program-dialog-title"></h2><span class="program-dialog-line" aria-hidden="true"></span><dl><dt>Sobre o programa</dt><dd data-program-synopsis>Sinopse oficial em atualização.</dd><dt>Apresentação</dt><dd data-program-presenter>Informação em atualização.</dd><dt>Na programação</dt><dd data-program-times>Horários em atualização.</dd></dl><a class="text-link" href="<?= e(page_url('inicio','ao-vivo')) ?>" data-program-watch>Assistir à Fonte TV <span aria-hidden="true">↗</span></a>
  </div></div>
  <div class="program-data" hidden><?php foreach ($content['catalog'] as $index => $title): $detail = $programDetails[$index] ?? []; ?><span data-detail-index="<?= $index ?>" data-title="<?= e($title) ?>" data-synopsis="<?= e($detail['synopsis'] ?? '') ?>" data-presenter="<?= e($detail['presenter'] ?? '') ?>"><?php if (!empty($detail['image'])): ?><img src="<?= e($detail['image']) ?>" alt="" width="<?= (int) ($detail['width'] ?? 720) ?>" height="<?= (int) ($detail['height'] ?? 900) ?>" loading="lazy"><?php if (!empty($detail['banner_image'])): ?><img data-banner-source src="<?= e($detail['banner_image']) ?>" alt="" loading="lazy"><?php endif; ?><?php endif; ?></span><?php endforeach; ?></div>
</dialog>
