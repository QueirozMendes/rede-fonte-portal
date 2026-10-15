<header class="site-header">
  <div class="container header-inner">
    <a class="brand brand-official" href="<?= e(page_url()) ?>" aria-label="Rede Fonte — início"><img src="assets/images/brand/rede-fonte-logo.png" alt="Rede Fonte" width="163" height="50"><span class="brand-context">TV & INSTITUCIONAL</span></a>
    <button class="menu-toggle" type="button" aria-controls="navigation" aria-expanded="false" hidden>Menu <span aria-hidden="true">☰</span></button>
    <nav id="navigation" aria-label="Navegação principal">
      <a href="<?= e(page_url()) ?>" <?= $page === 'inicio' ? 'aria-current="page"' : '' ?>>Início</a>
      <div class="nav-group">
        <a href="<?= e(page_url('rede')) ?>" <?= $page === 'rede' ? 'aria-current="page"' : '' ?>>A Rede Fonte</a>
        <button class="mega-toggle" type="button" aria-label="Explorar a Rede Fonte" aria-controls="institutional-menu" aria-expanded="false" hidden><span aria-hidden="true">⌄</span></button>
        <div class="mega-panel" id="institutional-menu" hidden>
          <div class="mega-intro"><p class="eyebrow">CONEXÕES COM PROPÓSITO</p><strong>Uma rede.<br>Muitos encontros.</strong><p>Conheça quem somos e o que nos move.</p></div>
          <div class="mega-links"><a href="<?= e(page_url('rede')) ?>"><span>01</span><div><strong>Quem somos</strong><small>A essência da Rede Fonte</small></div><b aria-hidden="true">↗</b></a><a href="<?= e(page_url('rede','proposito')) ?>"><span>02</span><div><strong>Nosso propósito</strong><small>Missão, visão e valores</small></div><b aria-hidden="true">↗</b></a><a href="<?= e(page_url('anuncie')) ?>"><span>03</span><div><strong>Para a sua marca</strong><small>Fale com o comercial</small></div><b aria-hidden="true">↗</b></a></div>
        </div>
      </div>
      <a href="<?= e(page_url('tv')) ?>" <?= $page === 'tv' ? 'aria-current="page"' : '' ?>>Fonte TV</a>
      <a href="<?= e(page_url('inicio','noticias')) ?>">Notícias</a>
      <a href="<?= e(page_url('anuncie')) ?>" <?= $page === 'anuncie' ? 'aria-current="page"' : '' ?>>Anuncie</a>
      <a href="<?= e(page_url('contato')) ?>" <?= $page === 'contato' ? 'aria-current="page"' : '' ?>>Contato</a>
    </nav>
    <a class="button live-button" href="<?= e(page_url('inicio','ao-vivo')) ?>"><span class="triangle" aria-hidden="true"></span> Ao vivo</a>
  </div>
</header>
