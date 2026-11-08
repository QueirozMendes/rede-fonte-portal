<?php
$bannerIndex = array_search($onAir['current']['program'] ?? '', $content['catalog'], true);
if ($bannerIndex === false) $bannerIndex = 1;
$bannerTitle = $content['catalog'][$bannerIndex];
$bannerImage = $programDetails[$bannerIndex]['image'] ?? '';
?>
<section class="program-banner container" aria-labelledby="program-banner-title" aria-roledescription="carrossel" data-program-banner>
  <div class="program-banner-art"><img data-banner-image src="<?= e($bannerImage ?: 'assets/images/brand/rede-fonte-logo.png') ?>" alt="<?= e('Capa de ' . $bannerTitle) ?>" width="720" height="900"><span class="banner-image-note" data-banner-art-note <?= $bannerImage !== '' ? 'hidden' : '' ?>>ARTE OFICIAL EM ATUALIZAÇÃO</span></div>
  <div class="program-banner-copy"><p class="eyebrow" data-banner-label><?= $onAir['current'] ? 'NA PROGRAMAÇÃO AGORA' : 'CONHEÇA NOSSOS PROGRAMAS' ?></p><h2 id="program-banner-title"><?= e($bannerTitle) ?></h2><p data-banner-description><?= $onAir['current'] ? e($onAir['current']['label'] . ' · horário de Brasília. Acompanhe a programação da Fonte TV.') : 'Conheça os programas da Fonte TV. Horários e detalhes de exibição aguardam confirmação da grade oficial.' ?></p><div class="program-banner-actions"><a class="button" href="<?= e(page_url('tv','programas')) ?>" data-banner-details>Conhecer programa <span aria-hidden="true">↗</span></a><a class="text-link" href="#ao-vivo" data-open-tv>Assistir à TV <span aria-hidden="true">⛶</span></a></div><div class="banner-controls" hidden data-banner-controls><button type="button" data-banner-previous aria-label="Banner anterior">←</button><button type="button" data-banner-pause aria-pressed="false">Pausar banners</button><button type="button" data-banner-next aria-label="Próximo banner">→</button><span data-banner-counter></span></div><p class="banner-mode-note" data-banner-mode>Vitrine de programas · a exibição dos banners não representa a ordem da grade.</p></div>
</section>
