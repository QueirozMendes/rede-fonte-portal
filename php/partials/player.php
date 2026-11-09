<?php
$tvUrl = (string) $media['tv_url'];
$tvConfigured = filter_var($tvUrl, FILTER_VALIDATE_URL) && parse_url($tvUrl, PHP_URL_SCHEME) === 'https';
?>
<div class="tv-stage <?= $tvConfigured ? 'is-configured' : 'is-unavailable' ?>" id="tv-stage" data-source="<?= $tvConfigured ? e($tvUrl) : '' ?>">
  <div class="tv-stage-top"><span>FONTE TV</span><span class="tv-signal" data-tv-status><?= $tvConfigured ? 'Conectando transmissão' : 'Sinal indisponível' ?></span></div>
  <video id="tv-video" playsinline muted preload="none" tabindex="-1" aria-label="Transmissão da Fonte TV" aria-hidden="<?= $page === 'inicio' ? 'true' : 'false' ?>" <?= $tvConfigured ? '' : 'hidden' ?>></video>
  <div class="tv-idle" <?= $tvConfigured ? 'hidden' : '' ?>><img src="assets/images/brand/rede-fonte-logo.png" width="163" height="50" alt=""><span class="tv-idle-rule" aria-hidden="true"></span><p data-tv-message><?= $tvConfigured ? 'Conectando à Fonte TV…' : 'O sinal da TV não está disponível no momento.' ?></p><span>Informação, educação e fé.</span></div>
  <div class="tv-stage-bottom"><span data-tv-caption><?= $tvConfigured ? 'Prévia sem áudio' : 'Fonte TV · transmissão pela internet' ?></span><button class="tv-expand" type="button" data-open-tv hidden aria-haspopup="dialog">Ampliar <span aria-hidden="true">⛶</span></button></div>
</div>
