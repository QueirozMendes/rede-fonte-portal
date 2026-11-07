'use strict';

// TV e rádio compartilham um único foco de áudio; nenhuma reprodução sonora é automática.
const radioAudio = document.querySelector('#radio-audio');
const radioToggles = Array.from(document.querySelectorAll('[data-radio-toggle]'));
const mediaAnnouncement = document.querySelector('#media-announcement');
const tvVideo = document.querySelector('#tv-video');
const tvStage = document.querySelector('#tv-stage');
const tvDialog = document.querySelector('#tv-dialog');
const tvHomeDock = document.querySelector('#tv-home-dock');
const tvDialogDock = document.querySelector('#tv-dialog-dock');
let tvOpener = null;
let radioPending = false;
let radioRequest = 0;
let hlsPlayer = null;
function announceMedia(message) {
  if (mediaAnnouncement) mediaAnnouncement.textContent = message;
}
function updateRadio(label) {
  const playing = radioAudio && !radioAudio.paused && !radioAudio.ended;
  radioToggles.forEach((button) => {
    button.setAttribute('aria-pressed', String(playing));
    button.classList.toggle('is-playing', playing);
    button.setAttribute('aria-label', playing ? 'Pausar Fonte FM' : 'Ouvir Fonte FM');
    button.querySelector('[data-radio-label]').textContent = label || (playing ? 'Pausar Fonte FM' : 'Ouvir Fonte FM');
    button.querySelector('.radio-icon').textContent = playing ? 'Ⅱ' : '▷';
  });
}
if (radioAudio) {
  radioToggles.forEach((button) => {
    button.setAttribute('role', 'button');
    button.addEventListener('keydown', (event) => { if (event.key === ' ') { event.preventDefault(); button.click(); } });
  });
  radioToggles.forEach((button) => button.addEventListener('click', async (event) => {
    event.preventDefault();
    const request = ++radioRequest;
    if (radioPending || !radioAudio.paused) {
      radioPending = false;
      radioAudio.pause();
      updateRadio();
      announceMedia('Fonte FM pausada.');
      return;
    }
    if (tvVideo) { tvVideo.pause(); tvVideo.muted = true; }
    radioPending = true;
    updateRadio('Conectando…');
    try {
      await radioAudio.play();
      if (request !== radioRequest) return;
      if (!radioPending) radioAudio.pause();
      else announceMedia('Você está ouvindo a Fonte FM.');
    } catch (error) {
      if (request === radioRequest && error.name !== 'AbortError') announceMedia('Não foi possível conectar à Fonte FM. Tente novamente ou acesse fontefm.com.');
    } finally { if (request === radioRequest) { radioPending = false; updateRadio(); } }
  }));
  radioAudio.addEventListener('pause', () => updateRadio());
  radioAudio.addEventListener('playing', () => updateRadio());
  radioAudio.addEventListener('error', () => {
    radioPending = false;
    updateRadio();
    announceMedia('A conexão com a rádio está indisponível. Você pode tentar novamente.');
  });
}
function showTvUnavailable(message) {
  if (!tvStage) return;
  tvStage.classList.add('is-unavailable');
  const idle = tvStage.querySelector('.tv-idle');
  if (idle) idle.hidden = false;
  tvStage.querySelector('[data-tv-status]').textContent = 'Sinal indisponível';
  tvStage.querySelector('[data-tv-message]').textContent = message;
  if (tvVideo) { tvVideo.pause(); tvVideo.hidden = true; }
}
function tryTvPreview() {
  if (!tvVideo || !tvStage || !tvStage.dataset.source || tvDialog?.open || (radioAudio && !radioAudio.paused)) return;
  tvVideo.muted = true;
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || navigator.connection?.saveData) return;
  tvVideo.play().catch(() => {
    tvStage.querySelector('[data-tv-caption]').textContent = 'Clique em Ampliar para assistir';
  });
}
if (tvVideo && tvStage) {
  const source = tvStage.dataset.source;
  if (source) {
    tvVideo.addEventListener('error', () => showTvUnavailable('Não foi possível conectar ao sinal. Tente novamente mais tarde.'));
    tvVideo.addEventListener('loadeddata', () => {
      tvStage.classList.remove('is-unavailable');
      tvVideo.hidden = false;
      tvStage.querySelector('.tv-idle').hidden = true;
      tvStage.querySelector('[data-tv-status]').textContent = 'Sinal conectado';
    });
    if (/\.m3u8(?:\?|$)/i.test(source) && !tvVideo.canPlayType('application/vnd.apple.mpegurl')) {
      if (window.Hls && Hls.isSupported()) {
        hlsPlayer = new Hls({ enableWorker: true, maxBufferLength: 20 });
        hlsPlayer.loadSource(source);
        hlsPlayer.attachMedia(tvVideo);
        hlsPlayer.on(Hls.Events.MANIFEST_PARSED, tryTvPreview);
        hlsPlayer.on(Hls.Events.ERROR, (_event, data) => {
          if (data.fatal) { showTvUnavailable('A transmissão está temporariamente indisponível.'); hlsPlayer.destroy(); hlsPlayer = null; }
        });
      } else showTvUnavailable('Este navegador não suporta o formato da transmissão.');
    } else {
      tvVideo.src = source;
      tvVideo.addEventListener('loadedmetadata', tryTvPreview, { once: true });
    }
    tvVideo.addEventListener('play', () => {
      if (!tvVideo.muted && radioAudio) { radioRequest++; radioPending = false; radioAudio.pause(); updateRadio(); }
    });
    tvVideo.addEventListener('volumechange', () => {
      tvStage.querySelector('[data-tv-caption]').textContent = tvVideo.muted ? 'Prévia sem áudio' : 'Transmissão ao vivo';
      if (!tvVideo.muted && radioAudio && !tvVideo.paused) { radioRequest++; radioPending = false; radioAudio.pause(); updateRadio(); }
    });
  }
}
if (tvDialog && tvStage && tvHomeDock && tvDialogDock && typeof tvDialog.showModal === 'function') {
  document.querySelectorAll('[data-open-tv]').forEach((button) => {
    button.hidden = false;
    button.addEventListener('click', (event) => {
      event.preventDefault();
      tvOpener = button;
      if (radioAudio) { radioRequest++; radioPending = false; radioAudio.pause(); updateRadio(); }
      tvDialogDock.append(tvStage);
      tvDialog.showModal();
      if (tvVideo && tvStage.dataset.source && !tvStage.classList.contains('is-unavailable')) {
        tvVideo.controls = true;
        tvVideo.muted = false;
        tvVideo.play().catch(() => announceMedia('Use o controle de reprodução para iniciar a TV.'));
      }
    });
  });
  tvDialog.querySelector('[data-close-tv]').addEventListener('click', () => tvDialog.close());
  tvDialog.addEventListener('click', (event) => { if (event.target === tvDialog) tvDialog.close(); });
  tvDialog.addEventListener('close', () => {
    if (tvVideo) { tvVideo.controls = false; tvVideo.muted = true; tvVideo.pause(); }
    tvHomeDock.append(tvStage);
    if (!tvHomeDock.hidden) tryTvPreview();
    if (tvOpener) tvOpener.focus({ preventScroll: true });
  });
}

// Um único carrossel e um único diálogo, sem duplicar a programação.
const programCarousel = document.querySelector('#program-carousel');
if (programCarousel) {
  document.querySelectorAll('[data-carousel-step]').forEach((button) => {
    button.hidden = false;
    button.addEventListener('click', () => {
      const width = programCarousel.querySelector('.broadcast-program').getBoundingClientRect().width + 22;
      programCarousel.scrollBy({ left: Number(button.dataset.carouselStep) * width, behavior: document.documentElement.classList.contains('reduce-motion') ? 'auto' : 'smooth' });
    });
  });
}
const programDialog = document.querySelector('#program-dialog');
if (programDialog && typeof programDialog.showModal === 'function') {
  let programOpener = null;
  document.querySelectorAll('[data-program-open]').forEach((button) => button.addEventListener('click', (event) => {
    event.preventDefault();
    programOpener = button;
    programDialog.querySelector('#program-dialog-title').textContent = button.dataset.programOpen;
    programDialog.showModal();
  }));
  programDialog.querySelector('[data-close-program]').addEventListener('click', () => programDialog.close());
  programDialog.addEventListener('click', (event) => { if (event.target === programDialog) programDialog.close(); });
  programDialog.addEventListener('close', () => { if (programOpener) programOpener.focus({ preventScroll: true }); });
}

// Atualização por endpoint de mesma origem. HTML remoto nunca é inserido na página.
const newsList = document.querySelector('[data-news-list]');
function officialNewsUrl(value) {
  try { const url = new URL(value); return url.protocol === 'https:' && url.hostname === 'redefontenews.com.br' ? url.href : null; } catch (_) { return null; }
}
function renderNews(items) {
  const articles = items.map((item) => {
    const url = officialNewsUrl(item.url);
    if (!url || typeof item.title !== 'string') return null;
    const article = document.createElement('article'); article.className = 'rf-news-card';
    const link = () => { const a = document.createElement('a'); a.href = url; a.target = '_blank'; a.rel = 'noopener noreferrer'; return a; };
    const imageUrl = officialNewsUrl(item.image) || (/^assets\/images\/news\/[a-zA-Z0-9._-]+$/.test(item.image || '') ? item.image : null);
    if (imageUrl) {
      const a = link(); a.tabIndex = -1; a.setAttribute('aria-hidden', 'true');
      const img = document.createElement('img'); img.src = imageUrl; img.alt = ''; img.loading = 'lazy'; img.width = 220; img.height = 150; a.append(img); article.append(a);
    }
    const copy = document.createElement('div');
    const source = document.createElement('span'); source.className = 'eyebrow'; source.textContent = 'REDE FONTE NEWS';
    const title = document.createElement('h3'); const headline = link(); headline.textContent = item.title; title.append(headline);
    const more = link(); more.className = 'text-link'; more.textContent = 'Ler no portal ↗';
    copy.append(source, title, more); article.append(copy); return article;
  }).filter(Boolean);
  if (articles.length === 2) newsList.replaceChildren(...articles);
}
async function refreshNews() {
  if (!newsList || document.hidden || location.protocol === 'file:' || document.documentElement.dataset.offlinePreview === 'true') return;
  const controller = new AbortController(); const timeout = setTimeout(() => controller.abort(), 6500);
  try {
    const response = await fetch('api/news.php', { signal: controller.signal, credentials: 'same-origin' });
    if (!response.ok) return;
    const data = await response.json();
    if (!Array.isArray(data.items) || data.items.length !== 2 || !Number.isFinite(Date.parse(data.fetched_at))) return;
    renderNews(data.items);
    const note = document.querySelector('[data-news-sync]');
    if (note) note.textContent = 'Publicações consultadas em ' + new Date(data.fetched_at).toLocaleString('pt-BR', { timeZone: 'America/Sao_Paulo' }) + ' (Brasília).';
  } catch (_) { /* A última consulta real continua visível quando o portal está indisponível. */ }
  finally { clearTimeout(timeout); }
}
if (newsList) { refreshNews(); setInterval(refreshNews, 300000); }
window.addEventListener('pagehide', () => { if (radioAudio) radioAudio.pause(); if (tvVideo) tvVideo.pause(); });
