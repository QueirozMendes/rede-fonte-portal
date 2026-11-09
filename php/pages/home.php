<?php
$today = (int) (new DateTimeImmutable('now', new DateTimeZone('America/Sao_Paulo')))->format('N') - 1;
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="theme-color" content="#062b49">
  <meta name="description" content="Bem-vindo à Rede Fonte. TV, rádio e informação em um só lugar. Conheça a programação da Fonte TV e acompanhe o Rede Fonte News.">
  <title>Rede Fonte | Bem-vindo à nossa rede</title>
  <link rel="icon" type="image/png" href="assets/images/brand/rede-fonte-logo.png">
  <link rel="stylesheet" href="assets/css/site.css"><link rel="stylesheet" href="assets/css/experience.css"><link rel="stylesheet" href="assets/css/broadcast.css"><link rel="stylesheet" href="assets/css/motion.css">
  <?php if ($hasTvSource): ?><script src="assets/js/vendor/hls.min.js" defer></script><?php endif; ?><script src="assets/js/site.js" defer></script><script src="assets/js/programming.js" defer></script><script src="assets/js/broadcast.js" defer></script><script src="assets/js/motion.js" defer></script>
</head>
<body class="broadcast-home">
<a class="skip" href="#conteudo">Pular para o conteúdo</a>
<?php require __DIR__ . '/../partials/header.php'; ?>
<main id="conteudo">
  <section class="broadcast-hero cinematic-hero" id="ao-vivo" aria-labelledby="hero-title">
    <div class="hero-player-dock" id="tv-home-dock"><?php require __DIR__ . '/../partials/player.php'; ?></div>
    <div class="container cinematic-topline"><span class="hero-live-status"><span class="hero-signal-dot" aria-hidden="true"></span> FONTE TV <span aria-hidden="true">/</span> <span data-hero-status><?= $hasTvSource ? 'Conectando transmissão' : 'Sinal indisponível' ?></span></span><button class="preview-toggle" type="button" data-preview-toggle aria-pressed="false" hidden>Ativar prévia</button></div>
    <div class="container broadcast-hero-layout">
      <div class="broadcast-copy"><p class="eyebrow"><span class="line-mark" aria-hidden="true"></span> NOSSA REDE. A SUA COMPANHIA.</p><h1 id="hero-title">Bem-vindo à<br><em>Rede Fonte.</em></h1><p>Rádio, TV e internet.<br><strong>24 horas por dia.</strong></p><div class="cinematic-actions"><a class="button light" href="#programacao">Explorar programação <span aria-hidden="true">↓</span></a><button class="hero-watch" type="button" data-open-tv aria-haspopup="dialog" hidden><span class="hero-play-icon" aria-hidden="true">▶</span><span>Assistir ao vivo<small>Fonte TV</small></span></button></div></div>
    </div>
    <div class="container broadcast-hero-foot"><span>FONTE TV <span aria-hidden="true">/</span> INFORMAÇÃO, EDUCAÇÃO E FÉ</span><a href="https://fontefm.com/" target="_blank" rel="noopener noreferrer">Conheça a Fonte FM <span aria-hidden="true">↗</span></a></div>
  </section>

  <?php require __DIR__ . '/../partials/program-banner.php'; ?>

  <section id="na-tela" class="container on-air-section section" aria-labelledby="on-air-title"><div class="section-heading"><div><p class="eyebrow">NA NOSSA TELA</p><h2 id="on-air-title">O seu próximo encontro<span class="accent-dot">.</span></h2></div><a class="text-link" href="#programacao">Ver programação <span aria-hidden="true">↗</span></a></div>
    <?php require __DIR__ . '/../partials/on-air-cards.php'; ?>
  </section>

  <section data-server-time="<?= $scheduleNow->getTimestamp() ?>" data-schedule="<?= e(json_encode($scheduleEvents, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)) ?>" class="broadcast-schedule section" id="programacao" aria-labelledby="schedule-title"><div class="container"><div class="section-heading"><div><p class="eyebrow">PROGRAMAÇÃO COMPLETA</p><h2 id="schedule-title">Na Fonte, tem encontro marcado<span class="accent-dot">.</span></h2></div><div class="carousel-controls"><button type="button" data-carousel-step="-1" aria-controls="program-carousel" aria-label="Programas anteriores" hidden>←</button><button type="button" data-carousel-step="1" aria-controls="program-carousel" aria-label="Próximos programas" hidden>→</button></div></div>
    <div class="day-picker" role="group" aria-label="Escolher dia da programação"><?php foreach ($content['days'] as $index => $day): ?><button type="button" class="day<?= $index === $today ? ' selected' : '' ?>" aria-pressed="<?= $index === $today ? 'true' : 'false' ?>" data-day="<?= e($day) ?>" data-day-date="<?= e($scheduleNow->modify('+' . (($index - $today + 7) % 7) . ' days')->format('Y-m-d')) ?>"><?= e($day) ?></button><?php endforeach; ?></div>
    <div class="schedule-summary" aria-live="polite"><h3><span id="schedule-day"><?= e($content['days'][$today]) ?></span><span class="schedule-subtitle"> · horários em atualização</span></h3><span>Conheça o catálogo da emissora</span></div>
    <div id="schedule-entries" class="schedule-entries" aria-live="polite"></div>
    <div class="program-carousel" id="program-carousel" role="region" aria-label="Catálogo de programas da Fonte TV" tabindex="0"><?php foreach ($content['catalog'] as $index => $title): ?><a class="broadcast-program" href="<?= e(page_url('tv','programas')) ?>" data-program-open="<?= e($title) ?>" data-program-index="<?= $index ?>" aria-haspopup="dialog"><?php require __DIR__ . '/../partials/program-cover.php'; ?><div class="broadcast-program-copy"><h3><?= e($title) ?></h3><span>Conhecer programa <b aria-hidden="true">↗</b></span></div></a><?php endforeach; ?></div>
    <p class="schedule-notice">Capas do catálogo oficial da Fonte TV; eventuais artes provisórias estão identificadas. Horários, apresentadores e sinopses aguardam confirmação da emissora.</p>
  </div></section>

  <section class="container section rf-news-section" id="noticias" aria-labelledby="news-title"><div class="rf-news-grid"><div class="rf-news-brand reveal"><img src="assets/images/brand/rede-fonte-news.png" alt="Rede Fonte News" width="280" height="80" loading="lazy"><p class="eyebrow">FIQUE POR DENTRO</p><h2 id="news-title">Sua fonte de<br><em>informação.</em></h2><p>As últimas publicações do Rede Fonte News, com acesso à notícia completa no portal.</p><a class="button light" href="https://redefontenews.com.br/" target="_blank" rel="noopener noreferrer">Acessar o portal <span aria-hidden="true">↗</span></a></div><div class="rf-news-list" data-news-list><?php foreach ($news['items'] as $item): ?><article class="rf-news-card reveal"><?php if ($item['image'] !== ''): ?><a href="<?= e($item['url']) ?>" target="_blank" rel="noopener noreferrer" tabindex="-1" aria-hidden="true"><img src="<?= e($item['image']) ?>" alt="" loading="lazy" width="220" height="150"></a><?php endif; ?><div><span class="eyebrow">REDE FONTE NEWS</span><h3><a href="<?= e($item['url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($item['title']) ?></a></h3><a class="text-link" href="<?= e($item['url']) ?>" target="_blank" rel="noopener noreferrer">Ler no portal <span aria-hidden="true">↗</span></a></div></article><?php endforeach; ?></div></div><p class="news-sync-note" data-news-sync>Publicações consultadas em <?= e(date('d/m/Y H:i', strtotime($news['fetched_at']))) ?> UTC. A atualização depende da disponibilidade do portal.</p></section>

  <section class="commercial-home section"><div class="container"><div><p class="eyebrow">ANUNCIE NA REDE FONTE</p><h2>Sua marca.<br><em>Novas conexões.</em></h2></div><div><p>Conheça os espaços de anúncio e as possibilidades de parceria com a Rede Fonte.</p><?php if ($commercialWhatsapp !== ''): ?><a class="button light" href="<?= e($commercialWhatsapp) ?>" target="_blank" rel="noopener noreferrer">Falar no WhatsApp <span aria-hidden="true">↗</span></a><?php else: ?><a class="button light" href="<?= e(page_url('anuncie')) ?>">Fale com o comercial <span aria-hidden="true">↗</span></a><?php endif; ?></div></div></section>

  <section class="container section home-purpose" id="institucional" aria-labelledby="purpose-title"><div class="section-heading"><div><p class="eyebrow">A ESSÊNCIA DA NOSSA REDE</p><h2 id="purpose-title">O que nos conecta<span class="accent-dot">.</span></h2></div><a class="text-link" href="<?= e(page_url('rede')) ?>">Conheça a Rede Fonte <span aria-hidden="true">↗</span></a></div><div class="home-purpose-grid"><article class="reveal"><span>01 / MISSÃO</span><h3>Informar e inspirar.</h3><p>Promover valores da família, fé, informação e entretenimento por meio de uma atuação sustentável.</p></article><article class="reveal"><span>02 / VISÃO</span><h3>Olhar para o futuro.</h3><p>Ser referência em informação, inspiração, responsabilidade social e valores da família.</p></article><article class="reveal"><span>03 / VALORES</span><h3>Compromisso com pessoas.</h3><p>Excelência, inovação, respeito e compromisso com clientes, parceiros, colaboradores e sociedade.</p></article></div></section>
</main>
<?php require __DIR__ . '/../partials/footer.php'; require __DIR__ . '/../partials/dialogs.php'; ?>
</body>
</html>
