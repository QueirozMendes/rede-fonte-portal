<?php
// Marca e navegação simplificadas conforme a reunião de 30/10/2026.
?>
<header class="site-header">
  <div class="container header-inner">
    <a class="brand brand-official" href="<?= e(page_url()) ?>" aria-label="Rede Fonte — início"><img src="assets/images/brand/rede-fonte-logo.png" alt="Rede Fonte" width="163" height="50"></a>
    <button class="menu-toggle" type="button" aria-controls="navigation" aria-expanded="false" hidden>Menu <span aria-hidden="true">☰</span></button>
    <nav id="navigation" aria-label="Navegação principal">
      <a href="<?= e(page_url()) ?>" <?= $page === 'inicio' ? 'aria-current="page"' : '' ?>>Início</a>
      <a href="<?= e(page_url('rede')) ?>" <?= $page === 'rede' ? 'aria-current="page"' : '' ?>>A Rede Fonte</a>
      <a href="<?= e(page_url('tv')) ?>" <?= $page === 'tv' ? 'aria-current="page"' : '' ?>>Fonte TV</a>
      <a href="<?= e(page_url('grade')) ?>" <?= $page === 'grade' ? 'aria-current="page"' : '' ?>>Programação</a>
      <a href="https://redefontenews.com.br/" target="_blank" rel="noopener noreferrer">Rede Fonte News <span aria-hidden="true">↗</span></a>
      <a href="<?= e(page_url('anuncie')) ?>" <?= $page === 'anuncie' ? 'aria-current="page"' : '' ?>>Anuncie</a>
      <a href="<?= e(page_url('contato')) ?>" <?= $page === 'contato' ? 'aria-current="page"' : '' ?>>Contato</a>
    </nav>
    <a class="button radio-toggle" href="https://fontefm.com/" data-radio-toggle aria-label="Ouvir Fonte FM" aria-pressed="false"><span class="radio-icon" aria-hidden="true">▷</span><span data-radio-label>Ouvir Fonte FM</span></a>
  </div>
</header>
<audio id="radio-audio" preload="none" src="<?= e($media['radio_url']) ?>"></audio>
<p class="sr-only" id="media-announcement" role="status"></p>
