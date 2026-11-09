'use strict';

// Camada visual progressiva. Não altera rolagem, reprodução ou conteúdo editorial.
(() => {
  const root = document.documentElement;
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
  const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)');
  const hero = document.querySelector('.cinematic-hero');
  const feature = document.querySelector('.program-banner');
  const header = document.querySelector('.site-header');
  const animations = new Set();
  let enabled = false;
  let frame = null;
  let pointerFrame = null;
  let pointer = null;
  let activeCard = null;

  function animate(element, frames, options) {
    if (!enabled || !element.animate) return;
    const animation = element.animate(frames, options);
    animations.add(animation);
    animation.finished.catch(() => {}).finally(() => animations.delete(animation));
  }
  function resetCard() {
    if (!activeCard) return;
    activeCard.style.removeProperty('--tilt-x');
    activeCard.style.removeProperty('--tilt-y');
    activeCard.classList.remove('is-tilting');
    activeCard = null;
  }
  function updateScroll() {
    frame = null;
    if (!enabled || document.hidden) return;
    header?.classList.toggle('is-scrolled', window.scrollY > 24);
    if (!finePointer.matches || window.innerWidth < 900) return;
    if (hero) {
      const bounds = hero.getBoundingClientRect();
      if (bounds.bottom > 0 && bounds.top < window.innerHeight) {
        const progress = Math.max(0, Math.min(1, -bounds.top / bounds.height));
        hero.style.setProperty('--cinema-depth', `${(progress * 38).toFixed(2)}px`);
        hero.style.setProperty('--copy-lift', `${(-progress * 32).toFixed(2)}px`);
      }
    }
    if (feature) {
      const bounds = feature.getBoundingClientRect();
      if (bounds.bottom > 0 && bounds.top < window.innerHeight) {
        const progress = Math.max(0, Math.min(1, (window.innerHeight - bounds.top) / (window.innerHeight * .7)));
        feature.style.setProperty('--feature-scale', (.965 + progress * .035).toFixed(4));
      }
    }
  }
  function queueScroll() {
    if (enabled && frame === null) frame = requestAnimationFrame(updateScroll);
  }
  function updateMotion() {
    const next = !root.classList.contains('reduce-motion') && (!reduced.matches || root.classList.contains('motion-user-opt-in'));
    const changed = next !== enabled;
    enabled = next;
    if (root.classList.contains('motion-enabled') !== enabled) root.classList.toggle('motion-enabled', enabled);
    if (!enabled) {
      animations.forEach((animation) => animation.cancel());
      animations.clear();
      if (frame !== null) cancelAnimationFrame(frame);
      if (pointerFrame !== null) cancelAnimationFrame(pointerFrame);
      frame = pointerFrame = null;
      pointer = null;
      resetCard();
      hero?.style.removeProperty('--cinema-depth');
      hero?.style.removeProperty('--copy-lift');
      feature?.style.removeProperty('--feature-scale');
    } else if (changed) queueScroll();
  }
  updateMotion();

  // As palavras continuam sendo texto selecionável, com a mesma leitura para leitores de tela.
  const headings = document.querySelectorAll('main .section-heading h2, .commercial-home h2, .institutional-hero h1');
  headings.forEach((heading) => {
    const walker = document.createTreeWalker(heading, NodeFilter.SHOW_TEXT);
    const nodes = [];
    while (walker.nextNode()) nodes.push(walker.currentNode);
    nodes.forEach((node) => {
      const fragment = document.createDocumentFragment();
      node.textContent.split(/(\s+)/).forEach((part) => {
        if (!part || /^\s+$/.test(part)) fragment.append(document.createTextNode(part));
        else {
          const word = document.createElement('span'); word.className = 'motion-word'; word.textContent = part;
          fragment.append(word);
        }
      });
      node.replaceWith(fragment);
    });
  });

  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        const element = entry.target;
        observer.unobserve(element);
        if (!enabled) return;
        const words = element.querySelectorAll('.motion-word');
        if (words.length) {
          words.forEach((word, index) => animate(word,
            [{ opacity: 0, transform: 'translate3d(0, 24px, 0) rotateX(-12deg)' }, { opacity: 1, transform: 'none' }],
            { duration: 780, delay: Math.min(index * 35, 240), easing: 'cubic-bezier(.16,1,.3,1)', fill: 'backwards' }));
        } else animate(element,
          [{ opacity: .15, transform: 'translate3d(0, 30px, 0)' }, { opacity: 1, transform: 'none' }],
          { duration: 850, delay: Number(element.dataset.motionOrder || 0) * 70, easing: 'cubic-bezier(.16,1,.3,1)', fill: 'backwards' });
      });
    }, { threshold: .12 });
    headings.forEach((element) => observer.observe(element));
    document.querySelectorAll('.on-air-card, .home-purpose-grid article, .purpose-card, .rf-news-brand, .history-visual, .commercial-home > .container > div, .contact-details, .contact-compose').forEach((element, index) => {
      element.dataset.motionOrder = String(index % 3);
      observer.observe(element);
    });
  }

  const intro = document.querySelectorAll('.cinematic-hero .broadcast-copy > .eyebrow, .cinematic-hero .broadcast-copy > h1, .cinematic-hero .broadcast-copy > p:not(.eyebrow), .cinematic-actions');
  intro.forEach((element, index) => animate(element,
    [{ opacity: 0, transform: 'translate3d(0, 22px, 0)' }, { opacity: 1, transform: 'none' }],
    { duration: 1000, delay: 100 + index * 100, easing: 'cubic-bezier(.16,1,.3,1)', fill: 'backwards' }));

  // Um único frame para a luz e a inclinação, só em dispositivos com mouse.
  const cardSelector = '.on-air-card, .broadcast-program, .catalog-program, .home-purpose-grid article';
  document.querySelectorAll(cardSelector).forEach((card) => card.classList.add('motion-card'));
  document.addEventListener('pointermove', (event) => {
    if (!enabled || !finePointer.matches || event.pointerType === 'touch') return;
    const card = event.target.closest(cardSelector);
    if (!card) { resetCard(); return; }
    if (card !== activeCard) { resetCard(); activeCard = card; card.classList.add('is-tilting'); }
    pointer = { x: event.clientX, y: event.clientY };
    if (pointerFrame !== null) return;
    pointerFrame = requestAnimationFrame(() => {
      pointerFrame = null;
      if (!activeCard || !pointer || !enabled) return;
      const bounds = activeCard.getBoundingClientRect();
      const x = Math.max(0, Math.min(1, (pointer.x - bounds.left) / bounds.width));
      const y = Math.max(0, Math.min(1, (pointer.y - bounds.top) / bounds.height));
      activeCard.style.setProperty('--glow-x', `${(x * 100).toFixed(2)}%`);
      activeCard.style.setProperty('--glow-y', `${(y * 100).toFixed(2)}%`);
      activeCard.style.setProperty('--tilt-x', `${((.5 - y) * 2.2).toFixed(2)}deg`);
      activeCard.style.setProperty('--tilt-y', `${((x - .5) * 2.2).toFixed(2)}deg`);
    });
  }, { passive: true });
  document.addEventListener('pointerleave', resetCard);
  window.addEventListener('blur', resetCard);
  window.addEventListener('scroll', queueScroll, { passive: true });
  window.addEventListener('resize', queueScroll, { passive: true });
  document.addEventListener('visibilitychange', () => { if (document.hidden) resetCard(); else queueScroll(); });
  reduced.addEventListener('change', updateMotion);
  finePointer.addEventListener('change', () => { resetCard(); queueScroll(); });
  new MutationObserver(updateMotion).observe(root, { attributes: true, attributeFilter: ['class'] });
  window.addEventListener('pagehide', () => {
    if (frame !== null) cancelAnimationFrame(frame);
    if (pointerFrame !== null) cancelAnimationFrame(pointerFrame);
    frame = pointerFrame = null;
    resetCard();
  });
  window.addEventListener('pageshow', queueScroll);
  queueScroll();
})();
