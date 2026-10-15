<?php
declare(strict_types=1);
require dirname(__DIR__) . '/app/bootstrap.php';
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Fonte TV: espaço para transmissão, programação, notícias e programas da emissora. Primeira versão em preparação.">
  <title>Fonte TV | Conecte-se à nossa tela</title>
  <link rel="stylesheet" href="assets/css/site.css">
  <script src="assets/js/site.js" defer></script>
</head>
<body>
<a class="skip" href="#conteudo">Pular para o conteúdo</a>
<div class="edition"><div class="container">FONTE TV <span>Uma nova experiência está chegando</span><span class="preview-label">VERSÃO EM PREPARAÇÃO</span></div></div>
<?php require dirname(__DIR__) . '/templates/header.php'; ?>
<main id="conteudo">
  <section class="hero" aria-labelledby="hero-title">
    <div class="container hero-layout">
      <div class="hero-copy"><p class="eyebrow">A FONTE TV, MAIS PERTO</p><h1 id="hero-title">Uma nova forma<br>de estar <em>junto.</em></h1><p>Sua conexão com a Fonte TV começa aqui. Explore o espaço da transmissão e acompanhe as próximas novidades da emissora.</p><a class="button light" href="#ao-vivo"><span aria-hidden="true">▷</span> Assistir à Fonte TV</a><span class="hero-note">Transmissão aguardando configuração oficial</span></div>
      <div class="hero-art" aria-hidden="true"><div class="orbit orbit-one"></div><div class="orbit orbit-two"></div><div class="screen-mark"><span>FONTE</span><strong>TV<span>↗</span></strong></div><span class="art-caption">CONEXÕES QUE APROXIMAM</span></div>
    </div>
  </section>
  <section class="container live-section" id="ao-vivo" aria-labelledby="live-title">
    <div class="section-heading"><div><p class="eyebrow">NOSSA TELA</p><h2 id="live-title">Fonte TV ao vivo</h2></div><span class="status"><span aria-hidden="true">●</span> Sinal ainda não configurado</span></div>
    <div class="live-layout"><div class="player" role="region" aria-label="Espaço reservado para o player oficial"><div class="play-symbol" aria-hidden="true">▷</div><h3>A transmissão estará aqui</h3><p>Player placeholder · aguardando URL oficial</p></div><aside class="live-info"><span class="small-tag">EM BREVE</span><h3>Aperte o play.<br> Aproxime-se.</h3><p>Este espaço receberá o sinal oficial da Fonte TV assim que a integração for disponibilizada.</p><div class="next-show"><span>NA PROGRAMAÇÃO</span><strong>Grade em preparação</strong><p>Sem horários confirmados no momento.</p></div><a class="text-link" href="#programacao">Explorar a programação <span aria-hidden="true">↗</span></a></aside></div>
  </section>
  <section class="container section" id="destaques" aria-labelledby="highlights-title"><div class="section-heading"><div><p class="eyebrow">EXPLORE A FONTE TV</p><h2 id="highlights-title">Em destaque</h2></div><span class="muted">Espaços da nova experiência</span></div><div class="highlights">
    <?php foreach ($content['highlights'] as $item): ?>
    <article class="highlight <?= e($item['style']) ?>"><div class="abstract-art" aria-hidden="true"><span></span><span></span><span></span></div><div class="highlight-content"><p class="eyebrow"><?= e($item['label']) ?></p><h3><?= e($item['title']) ?></h3><p><?= e($item['text']) ?></p><a class="text-link" href="<?= e($item['link']) ?>"><?= e($item['action']) ?> <span aria-hidden="true">↗</span></a></div></article>
    <?php endforeach; ?>
  </div></section>
  <section class="schedule section" id="programacao" aria-labelledby="schedule-title"><div class="container"><div class="section-heading"><div><p class="eyebrow">ORGANIZE O SEU DIA</p><h2 id="schedule-title">Na sua programação</h2></div><span class="small-tag">GRADE A CONFIRMAR</span></div><p class="section-intro">Selecione um dia para consultar o espaço reservado à grade oficial.</p><div class="day-picker" role="group" aria-label="Escolher dia da programação">
    <?php foreach ($content['days'] as $index => $day): ?><button type="button" class="day<?= $index === 0 ? ' selected' : '' ?>" aria-pressed="<?= $index === 0 ? 'true' : 'false' ?>" data-day="<?= e($day) ?>"><?= e($day) ?></button><?php endforeach; ?>
  </div><div class="schedule-empty" aria-live="polite"><span class="calendar-icon" aria-hidden="true">▦</span><div><h3><span id="schedule-day">Segunda</span> · programação em preparação</h3><p>Programas, horários e classificação indicativa aguardam confirmação oficial.</p></div><span class="pending">A confirmar</span></div><noscript><p>A grade de todos os dias aguarda confirmação oficial.</p></noscript></div></section>
  <section class="container section" id="noticias" aria-labelledby="news-title"><div class="section-heading"><div><p class="eyebrow">ACONTECE NA FONTE</p><h2 id="news-title">Últimas notícias</h2></div><span class="muted">Conteúdo editorial em preparação</span></div><div class="news-layout"><div class="news-art" aria-hidden="true"><span>FONTE</span><strong>Novos olhares.<br>Novas histórias.</strong><small>ARTE ILUSTRATIVA</small></div><article class="news-placeholder"><span class="small-tag">ESPAÇO EDITORIAL</span><h3>As próximas histórias<br>ganham espaço aqui.</h3><p>Esta área está reservada para notícias oficiais da Fonte TV. Nenhuma notícia foi publicada nesta versão.</p><span class="pending">Aguardando conteúdo aprovado</span></article></div></section>
  <section class="container section" id="programas" aria-labelledby="programs-title"><div class="section-heading"><div><p class="eyebrow">ENCONTRE SEU PRÓXIMO FAVORITO</p><h2 id="programs-title">Nossos programas</h2></div><span class="muted">Catálogo em preparação</span></div><div class="program-grid"><?php foreach ($content['programs'] as $number): ?><article class="program-card"><div class="program-art art-<?= e($number) ?>" aria-hidden="true"><span><?= e($number) ?></span><strong>FONTE<br>TV</strong><small>ARTE PROVISÓRIA</small></div><div class="program-copy"><span class="eyebrow">ESPAÇO RESERVADO</span><h3>Programa a confirmar</h3><p>Nome, apresentação e sinopse serão incluídos após aprovação oficial.</p></div></article><?php endforeach; ?></div></section>
  <section class="closing container"><p class="eyebrow">UMA NOVA EXPERIÊNCIA</p><h2>A mesma tela.<br><em>Novas possibilidades.</em></h2><a class="button" href="#ao-vivo">Ir para a transmissão <span aria-hidden="true">↗</span></a></section>
</main>
<?php require dirname(__DIR__) . '/templates/footer.php'; ?>
</body>
</html>
