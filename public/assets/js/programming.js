'use strict';
// Funções puras compartilhadas pelo navegador e pelos testes de troca de horário.
(function (root) {
  const select = (events, now) => ({
    current: events.find((entry) => entry.start <= now && now < entry.end) || null,
    next: events.find((entry) => entry.start > now) || null,
  });
  const nextDelay = (events, now) => {
    const boundary = Math.min(...events.flatMap((entry) => [entry.start, entry.end]).filter((time) => time > now));
    return Math.max(100, Math.min(60000, (boundary - now) * 1000 + 50));
  };
  const shouldRotate = (state) => !state.current && !state.paused && !state.hovered && !state.focused && !state.reduced && !state.hidden && state.count > 1;
  const api = { select, nextDelay, shouldRotate };
  if (typeof module !== 'undefined' && module.exports) module.exports = api;
  else root.FonteProgramming = api;
})(typeof window === 'undefined' ? {} : window);

if (typeof document !== 'undefined') {
  const banner = document.querySelector('[data-program-banner]');
  if (banner) {
    const programs = Array.from(document.querySelectorAll('[data-detail-index]'));
    const image = banner.querySelector('[data-banner-image]');
    const title = banner.querySelector('h2');
    const description = banner.querySelector('[data-banner-description]');
    const label = banner.querySelector('[data-banner-label]');
    const controls = banner.querySelector('[data-banner-controls]');
    const pause = banner.querySelector('[data-banner-pause]');
    const previous = banner.querySelector('[data-banner-previous]');
    const next = banner.querySelector('[data-banner-next]');
    const mode = banner.querySelector('[data-banner-mode]');
    const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
    let index = Math.max(0, programs.findIndex((item) => item.dataset.title === title.textContent));
    let currentEvent = null;
    let paused = false;
    let hovered = false;
    let focusInside = false;
    let changeToken = 0;
    let timer = null;
    const reduced = () => document.documentElement.classList.contains('reduce-motion') || (motion.matches && !document.documentElement.classList.contains('motion-user-opt-in'));
    function updateControls() {
      controls.hidden = false;
      const stopped = paused || reduced();
      pause.textContent = currentEvent ? 'Acompanhando a grade' : reduced() ? 'Troca manual' : stopped ? 'Retomar banners' : 'Pausar banners';
      pause.setAttribute('aria-pressed', String(stopped));
      pause.disabled = Boolean(currentEvent) || reduced();
      previous.disabled = next.disabled = Boolean(currentEvent);
      banner.querySelector('[data-banner-counter]').textContent = `${index + 1} / ${programs.length}`;
    }
    function showProgram(position, event = null) {
      index = (position + programs.length) % programs.length;
      const item = programs[index];
      const source = item.querySelector('[data-banner-source]') || item.querySelector('img');
      const token = ++changeToken;
      // Carrega antes da troca e evita que uma imagem lenta substitua o banner seguinte.
      const commit = (url) => {
        if (token !== changeToken) return;
        banner.querySelectorAll('.banner-outgoing').forEach((layer) => layer.remove());
        if (!reduced() && !image.hidden && image.getAttribute('src') && image.src !== url) {
          const outgoing = image.cloneNode();
          outgoing.removeAttribute('data-banner-image');
          outgoing.className = 'banner-outgoing';
          outgoing.alt = '';
          outgoing.setAttribute('aria-hidden', 'true');
          image.parentElement.append(outgoing);
          outgoing.addEventListener('animationend', () => outgoing.remove(), { once: true });
        }
        image.hidden = !url;
        if (url) { image.src = url; image.alt = 'Capa de ' + item.dataset.title; } else image.removeAttribute('src');
        banner.querySelector('[data-banner-art-note]').hidden = Boolean(url);
        title.textContent = item.dataset.title;
        label.textContent = event ? 'NA PROGRAMAÇÃO AGORA' : 'CONHEÇA NOSSOS PROGRAMAS';
        description.textContent = event ? `${event.label} · horário de Brasília. ${item.dataset.synopsis || 'Acompanhe a programação da Fonte TV.'}` : item.dataset.synopsis || 'Programa do catálogo da Fonte TV. Horários e detalhes de exibição aguardam confirmação da grade oficial.';
        banner.classList.remove('banner-enter');
        if (!reduced()) { void banner.offsetWidth; banner.classList.add('banner-enter'); }
      };
      if (source) {
        const preload = new Image(); preload.onload = () => commit(source.src); preload.onerror = () => commit(null); preload.src = source.src;
      } else commit(null);
      mode.textContent = event ? 'Banner sincronizado com a grade aprovada da Fonte TV.' : 'Vitrine de programas · a exibição dos banners não representa a ordem da grade.';
      updateControls();
    }
    function scheduleRotation() {
      clearTimeout(timer);
      if (!FonteProgramming.shouldRotate({ current: currentEvent, paused, hovered, focused: focusInside, reduced: reduced(), hidden: document.hidden, count: programs.length })) return;
      timer = setTimeout(() => { showProgram(index + 1); scheduleRotation(); }, 8000);
    }
    previous.addEventListener('click', () => { paused = true; showProgram(index - 1); scheduleRotation(); });
    next.addEventListener('click', () => { paused = true; showProgram(index + 1); scheduleRotation(); });
    pause.addEventListener('click', () => { paused = !paused; focusInside = false; updateControls(); scheduleRotation(); });
    banner.addEventListener('mouseenter', () => { hovered = true; scheduleRotation(); });
    banner.addEventListener('mouseleave', () => { hovered = false; scheduleRotation(); });
    banner.addEventListener('focusin', () => { focusInside = true; scheduleRotation(); });
    banner.addEventListener('focusout', (event) => { if (!banner.contains(event.relatedTarget)) { focusInside = false; scheduleRotation(); } });
    banner.querySelector('[data-banner-details]').addEventListener('click', (event) => {
      const opener = Array.from(document.querySelectorAll('.broadcast-program')).find((card) => card.dataset.programIndex === programs[index].dataset.detailIndex);
      if (opener) { event.preventDefault(); opener.click(); }
    });
    document.addEventListener('fonte:on-air', (event) => {
      const entry = event.detail.current;
      const matching = programs.findIndex((item) => item.dataset.title === entry?.program);
      const changed = currentEvent?.start !== entry?.start || currentEvent?.program !== entry?.program;
      currentEvent = matching >= 0 ? entry : null;
      if (currentEvent && changed) showProgram(matching, currentEvent);
      else if (changed) showProgram(index);
      updateControls(); scheduleRotation();
    });
    document.addEventListener('visibilitychange', scheduleRotation);
    motion.addEventListener('change', () => { updateControls(); scheduleRotation(); });
    const observer = new MutationObserver(() => { updateControls(); scheduleRotation(); });
    observer.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
    window.addEventListener('pagehide', () => clearTimeout(timer));
    showProgram(index); scheduleRotation();
  }
}
