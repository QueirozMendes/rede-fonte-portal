<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/bootstrap.php';
$requestedPage = $_GET['pagina'] ?? 'inicio';
$page = is_string($requestedPage) ? $requestedPage : '';
if (!isset($pages[$page])) {
    http_response_code(404);
    $page = '404';
}
if ($page !== 'inicio') {
    require dirname(__DIR__) . '/templates/institutional.php';
    return;
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#062b49">
  <meta name="description" content="Uma nova experiência Fonte TV. Transmissão, programação, notícias e programas reunidos em um só lugar. Proposta visual em apresentação.">
  <title>Fonte TV | A gente se encontra aqui</title>
  <link rel="icon" type="image/png" href="assets/images/rede-fonte-logo.png">
  <link rel="preload" as="image" href="assets/images/studio-conceito.webp">
  <link rel="stylesheet" href="assets/css/site.css">
  <link rel="stylesheet" href="assets/css/experience.css">
  <script src="assets/js/site.js" defer></script>
</head>
<body>
<a class="skip" href="#conteudo">Pular para o conteúdo</a>
<div class="edition"><div class="container"><span>REDE FONTE <span class="edition-divider">/</span> INFORMAÇÃO, EDUCAÇÃO E FÉ</span><span class="preview-label">PROPOSTA EM APRESENTAÇÃO</span></div></div>
<?php require dirname(__DIR__) . '/templates/header.php'; ?>
<main id="conteudo">
  <section class="hero" aria-labelledby="hero-title">
    <div class="hero-image" aria-hidden="true"></div>
    <div class="container hero-layout">
      <div class="hero-copy">
        <p class="eyebrow"><span class="line-mark" aria-hidden="true"></span> A FONTE TV, MAIS PERTO</p>
        <h1 id="hero-title">A gente<br>se encontra <em>aqui.</em></h1>
        <p>Novas histórias. Novas conexões.<br>Um novo espaço para acompanhar a Fonte TV.</p>
        <div class="hero-actions"><a class="button light" href="#ao-vivo"><span class="triangle" aria-hidden="true"></span> Ir para a transmissão</a><a class="hero-secondary" href="#programacao">Explorar programação <span aria-hidden="true">↗</span></a></div>
        <span class="hero-note">Player oficial em preparação</span>
      </div>
      <div class="hero-caption"><span class="caption-line" aria-hidden="true"></span><span>O ENCONTRO COMEÇA<br><strong>NA NOSSA TELA.</strong></span></div>
    </div>
    <div class="hero-bottom container"><span>01 <span class="hero-rule" aria-hidden="true"></span> NOVA EXPERIÊNCIA DIGITAL</span><span>Imagem conceitual · não representa instalações oficiais</span><a href="#ao-vivo" aria-label="Conhecer a transmissão"><span aria-hidden="true">↓</span></a></div>
  </section>

  <div class="quick-strip"><nav class="container quick-grid" aria-label="Explore o portal"><a href="#ao-vivo"><span class="quick-number">01</span><span><strong>Na nossa tela</strong><small>Espaço da transmissão</small></span><span class="arrow" aria-hidden="true">↗</span></a><a href="#programacao"><span class="quick-number">02</span><span><strong>No seu tempo</strong><small>Explore a programação</small></span><span class="arrow" aria-hidden="true">↗</span></a><a href="#programas"><span class="quick-number">03</span><span><strong>Do seu jeito</strong><small>Conheça os programas</small></span><span class="arrow" aria-hidden="true">↗</span></a></nav></div>

  <section class="brand-manifesto container section reveal" aria-labelledby="manifesto-title"><p class="eyebrow">A FORÇA DE UMA REDE. A PROXIMIDADE DE UM ENCONTRO.</p><h2 id="manifesto-title">Informar. Inspirar.<br><span>Fazer parte.</span></h2><div><p>Fundamentos cristãos, compromisso com a informação e espaço para novas conexões. Conheça a Rede Fonte e a essência que dá vida à nossa tela.</p><a class="text-link" href="<?= e(page_url('rede')) ?>">Conheça a Rede Fonte <span aria-hidden="true">↗</span></a></div></section>
  <div class="beliefs-ribbon" aria-hidden="true"><div class="beliefs-track"><span>INFORMAÇÃO <i>✳</i> EDUCAÇÃO <i>✳</i> FÉ <i>✳</i> CONEXÃO <i>✳</i></span><span>INFORMAÇÃO <i>✳</i> EDUCAÇÃO <i>✳</i> FÉ <i>✳</i> CONEXÃO <i>✳</i></span></div></div>
  <section class="container section live-section" id="ao-vivo" aria-labelledby="live-title">
    <div class="section-heading"><div><p class="eyebrow">DÊ O PLAY NO SEU DIA</p><h2 id="live-title">A Fonte TV na sua tela<span class="accent-dot">.</span></h2></div><span class="status"><span aria-hidden="true">●</span> Aguardando sinal oficial</span></div>
    <div class="live-layout" id="live-layout">
      <div class="player" role="region" aria-label="Espaço reservado para o player oficial">
        <div class="player-top"><span class="player-wordmark">FONTE <b>TV</b></span><span class="player-state">PRÉVIA DO PLAYER</span></div>
        <div class="player-center"><div class="play-symbol" aria-hidden="true"><span class="triangle"></span></div><h3>Nosso próximo encontro<br>tem lugar marcado.</h3><p>Player placeholder · aguardando URL oficial</p></div>
        <div class="player-bottom"><span class="player-label"><span aria-hidden="true">◇</span> Transmissão ainda não disponível</span><button type="button" class="theater-button" aria-controls="live-layout" aria-expanded="false" hidden><span aria-hidden="true">⛶</span> <span data-theater-label>Ampliar player</span></button></div>
      </div>
      <aside class="live-info"><span class="small-tag">NOSSA CONEXÃO</span><h3>A sua companhia.<br>Onde você estiver.</h3><p>Um espaço dedicado à transmissão da Fonte TV, pensado para acompanhar você em qualquer tela.</p><div class="next-show"><span>NA PROGRAMAÇÃO</span><strong>O que vem a seguir?</strong><p>A grade oficial será exibida assim que programas e horários forem confirmados.</p></div><a class="text-link" href="#programacao">Conhecer a programação <span aria-hidden="true">↗</span></a></aside>
    </div>
  </section>

  <section class="container section highlights-section" id="destaques" aria-labelledby="highlights-title">
    <div class="section-heading"><div><p class="eyebrow">ESPAÇO PARA NOVAS CONEXÕES</p><h2 id="highlights-title">Em destaque<span class="accent-dot">.</span></h2></div><span class="section-aside">Uma experiência. Vários encontros.</span></div>
    <div class="highlights">
      <article class="highlight feature-studio"><div class="feature-photo" aria-hidden="true"></div><div class="highlight-content"><p class="eyebrow">NA NOSSA TELA</p><h3>Mais perto.<br>Em cada conexão.</h3><p>O novo ponto de encontro digital com a Fonte TV.</p><a class="text-link" href="#ao-vivo">Explorar a transmissão <span aria-hidden="true">↗</span></a></div><span class="art-label">IMAGEM CONCEITUAL</span></article>
      <article class="highlight feature-program"><div class="feature-orbits" aria-hidden="true"><i></i><i></i><span>TV</span></div><div class="highlight-content"><p class="eyebrow">NO SEU TEMPO</p><h3>Seu dia.<br>Sua programação.</h3><p>Um jeito simples de descobrir o que acompanhar.</p><a class="text-link" href="#programacao">Explorar a grade <span aria-hidden="true">↗</span></a></div></article>
    </div>
  </section>

  <section class="schedule section" id="programacao" aria-labelledby="schedule-title"><div class="container">
    <div class="section-heading"><div><p class="eyebrow">ESCOLHA SEU PRÓXIMO ENCONTRO</p><h2 id="schedule-title">No ritmo do seu dia<span class="accent-dot">.</span></h2></div><span class="small-tag">GRADE OFICIAL EM PREPARAÇÃO</span></div>
    <p class="section-intro">Navegue pelos dias. Os programas e horários serão incluídos após confirmação oficial.</p>
    <div class="day-picker" role="group" aria-label="Escolher dia da programação">
      <?php foreach ($content['days'] as $index => $day): ?>
      <button type="button" class="day<?= $index === 0 ? ' selected' : '' ?>" aria-pressed="<?= $index === 0 ? 'true' : 'false' ?>" data-day="<?= e($day) ?>"><span><?= e($day) ?></span><span class="day-marker" aria-hidden="true"></span></button>
      <?php endforeach; ?>
    </div>
    <div class="schedule-summary" aria-live="polite"><h3><span id="schedule-day">Segunda</span><span class="schedule-subtitle"> · sua programação</span></h3><span>Horários a confirmar</span></div>
    <div class="schedule-periods">
      <?php foreach (['Manhã' => '☀', 'Tarde' => '◒', 'Noite' => '☾'] as $period => $symbol): ?>
      <article class="period-card"><span class="period-icon" aria-hidden="true"><?= e($symbol) ?></span><div><p class="eyebrow"><?= e($period) ?></p><h4>O próximo encontro<br> vem aí.</h4><p>Faixa reservada para a grade oficial.</p><span class="pending">Programas a confirmar</span></div></article>
      <?php endforeach; ?>
    </div>
    <noscript><p>A grade de todos os dias aguarda confirmação oficial.</p></noscript>
    <p class="schedule-footnote"><span aria-hidden="true">ⓘ</span> Estrutura demonstrativa. Nenhum programa ou horário está confirmado nesta proposta.</p>
  </div></section>

  <section class="container section" id="noticias" aria-labelledby="news-title">
    <div class="section-heading"><div><p class="eyebrow">NOVOS OLHARES. NOVAS HISTÓRIAS.</p><h2 id="news-title">Acontece na Fonte<span class="accent-dot">.</span></h2></div><span class="section-aside">Espaços editoriais · conteúdo a confirmar</span></div>
    <div class="news-layout">
      <article class="news-lead"><div class="news-art" aria-hidden="true"><span class="news-art-brand">FONTE <b>TV</b></span><div class="news-rings"></div><strong>Histórias que<br>nos conectam<span>.</span></strong><small>ARTE EDITORIAL CONCEITUAL</small></div><div class="news-lead-copy"><span class="eyebrow">ESPAÇO EDITORIAL · EM PREPARAÇÃO</span><h3>As próximas histórias ganham espaço aqui.</h3><p>Área reservada para notícias oficiais da Fonte TV. Nenhuma notícia foi publicada nesta versão.</p></div></article>
      <div class="news-side"><article class="news-mini"><div class="news-thumbnail thumb-studio" aria-hidden="true"><span>01</span></div><div><span class="eyebrow">ESPAÇO RESERVADO</span><h3>Notícias da emissora</h3><p>Título, imagem e texto aguardam conteúdo aprovado.</p><span class="pending">Conteúdo a confirmar</span></div></article><article class="news-mini"><div class="news-thumbnail thumb-shapes" aria-hidden="true"><span>02</span></div><div><span class="eyebrow">ESPAÇO RESERVADO</span><h3>Novidades da programação</h3><p>Este card receberá uma publicação oficial.</p><span class="pending">Conteúdo a confirmar</span></div></article><div class="editorial-note"><span aria-hidden="true">✳</span><p>Um espaço para informar.<br><strong>E criar novas conexões.</strong></p></div></div>
    </div>
  </section>

  <section class="programs-section section" id="programas" aria-labelledby="programs-title"><div class="container">
    <div class="section-heading"><div><p class="eyebrow">CADA PROGRAMA, UM NOVO ENCONTRO</p><h2 id="programs-title">Feitos para a sua tela<span class="accent-dot">.</span></h2></div><span class="section-aside">Programas da página oficial da Fonte TV</span></div>
    <div class="program-grid">
      <?php foreach ($content['programs'] as $program): $number = $program['number']; ?>
      <article class="program-card"><div class="program-art art-<?= e($number) ?>" aria-hidden="true"><div class="program-art-top"><span>FONTE TV</span><span><?= e($number) ?></span></div><div class="program-graphic"></div><strong><?= $number === '01' ? 'Novos<br>olhares.' : ($number === '02' ? 'Boas<br>conexões.' : 'Grandes<br>encontros.') ?></strong><small>ARTE CONCEITUAL · NÃO É NOME DE PROGRAMA</small></div><div class="program-copy"><span class="eyebrow">ESPAÇO DE PROGRAMA <?= e($number) ?></span><h3><?= e($program['title']) ?></h3><p>Programa listado pela emissora. Sinopse e horários aguardam confirmação.</p><a class="program-pending" href="<?= e(page_url('tv', 'programas')) ?>">Conhecer o catálogo <span aria-hidden="true">↗</span></a></div></article>
      <?php endforeach; ?>
    </div>
  </div></section>

  <section class="closing"><div class="container closing-layout"><div><p class="eyebrow">DE TELA EM TELA. DE PESSOA EM PESSOA.</p><h2>A conexão é o<br>nosso ponto de <em>partida.</em></h2><p>Fonte TV. Informação, educação e fé.</p><a class="button light" href="#ao-vivo">Ir para a transmissão <span aria-hidden="true">↗</span></a></div><div class="closing-art" aria-hidden="true"><span>TV</span><i></i><i></i></div></div></section>
</main>
<?php require dirname(__DIR__) . '/templates/footer.php'; ?>
</body>
</html>
