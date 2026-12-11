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
let previewPaused = false;
let tvMediaRecoveries = 0;
let tvConnectionTimer = null;
const heroPreview = document.querySelector('.cinematic-hero');
const previewToggle = document.querySelector('[data-preview-toggle]');
function updatePreviewUI() {
  if (!heroPreview || !tvVideo) return;
  const playing = !tvVideo.paused && tvVideo.readyState >= 2 && !tvDialog?.open;
  tvVideo.setAttribute('aria-hidden', String(!tvDialog?.open));
  heroPreview.classList.toggle('has-live-preview', playing);
  const status = heroPreview.querySelector('[data-hero-status]');
  status.textContent = tvStage?.classList.contains('is-unavailable') ? 'Sinal indisponível' : tvDialog?.open ? 'Assistindo à TV' : playing ? 'Ao vivo · prévia sem áudio' : tvVideo.readyState >= 2 ? 'Prévia pausada' : 'Conectando transmissão';
  if (previewToggle) {
    const unavailable = tvStage?.classList.contains('is-unavailable');
    const canResume = previewPaused || tvVideo.readyState >= 2;
    previewToggle.textContent = playing ? 'Pausar vídeo' : unavailable ? 'Tentar novamente' : canResume ? 'Retomar vídeo' : 'Conectando…';
    previewToggle.disabled = !playing && !unavailable && !canResume;
    previewToggle.setAttribute('aria-pressed', String(playing));
  }
}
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
  clearTimeout(tvConnectionTimer);
  if (!tvStage) return;
  tvStage.classList.add('is-unavailable');
  const idle = tvStage.querySelector('.tv-idle');
  if (idle) idle.hidden = false;
  tvStage.querySelector('[data-tv-status]').textContent = 'Sinal indisponível';
  tvStage.querySelector('[data-tv-message]').textContent = message;
  if (tvVideo) { tvVideo.pause(); tvVideo.hidden = true; }
  updatePreviewUI();
}
function tryTvPreview() {
  if (!tvVideo || !tvStage || !tvStage.dataset.source || tvDialog?.open || previewPaused || document.hidden || (radioAudio && !radioAudio.paused)) return;
  tvVideo.muted = true;
  tvVideo.play().catch((error) => {
    if (error.name === 'AbortError') return;
    previewPaused = true;
    tvStage.querySelector('[data-tv-caption]').textContent = 'Use o play para assistir';
    updatePreviewUI();
  });
}
function connectTv(retry = false) {
  const source = tvStage?.dataset.source;
  if (!tvVideo || !source) return;
  clearTimeout(tvConnectionTimer);
  tvConnectionTimer = setTimeout(() => {
    if (tvVideo.readyState < 2) showTvUnavailable('A conexão demorou mais que o esperado. Tente conectar novamente.');
  }, 18000);
  tvVideo.preload = 'auto';
  if (retry) {
    if (hlsPlayer) { hlsPlayer.destroy(); hlsPlayer = null; }
    tvMediaRecoveries = 0;
    tvStage.classList.remove('is-unavailable');
    tvVideo.hidden = false;
    tvStage.querySelector('[data-tv-status]').textContent = 'Conectando transmissão';
    tvStage.querySelector('[data-tv-message]').textContent = 'Conectando à Fonte TV…';
  }
    if (/\.m3u8(?:\?|$)/i.test(source) && window.Hls && Hls.isSupported()) {
      if (window.Hls && Hls.isSupported()) {
        hlsPlayer = new Hls({ enableWorker: true, maxBufferLength: 20 });
        hlsPlayer.loadSource(source);
        hlsPlayer.attachMedia(tvVideo);
        hlsPlayer.on(Hls.Events.MANIFEST_PARSED, tryTvPreview);
        hlsPlayer.on(Hls.Events.ERROR, (_event, data) => {
          if (!data.fatal) return;
          if (data.type === Hls.ErrorTypes.MEDIA_ERROR && tvMediaRecoveries++ < 1) { hlsPlayer.recoverMediaError(); return; }
          showTvUnavailable('A transmissão está temporariamente indisponível. Você pode tentar novamente pelo play.');
          hlsPlayer.destroy(); hlsPlayer = null;
        });
      } else showTvUnavailable('Este navegador não suporta o formato da transmissão.');
    } else {
      tvVideo.addEventListener('loadedmetadata', tryTvPreview, { once: true });
      tvVideo.src = source;
      tvVideo.load();
      tryTvPreview();
    }
  updatePreviewUI();
}
if (previewToggle && tvVideo && tvStage?.dataset.source) {
  previewToggle.hidden = false;
  previewToggle.addEventListener('click', () => {
    if (!tvVideo.paused) { previewPaused = true; tvVideo.pause(); }
    else {
      previewPaused = false;
      if (radioAudio) { radioRequest++; radioPending = false; radioAudio.pause(); updateRadio(); }
      if (tvStage.classList.contains('is-unavailable')) connectTv(true);
      tryTvPreview();
    }
    updatePreviewUI();
  });
  ['playing', 'pause', 'loadeddata', 'waiting', 'error'].forEach((event) => tvVideo.addEventListener(event, updatePreviewUI));
  document.addEventListener('visibilitychange', () => { if (document.hidden && !tvDialog?.open) tvVideo.pause(); else if (!document.hidden) tryTvPreview(); });
}
if (tvVideo && tvStage) {
  const source = tvStage.dataset.source;
  if (source) {
    tvVideo.addEventListener('error', () => showTvUnavailable('Não foi possível conectar ao sinal. Tente novamente mais tarde.'));
    tvVideo.addEventListener('loadeddata', () => {
      clearTimeout(tvConnectionTimer);
      tvStage.classList.remove('is-unavailable');
      tvVideo.hidden = false;
      tvStage.querySelector('.tv-idle').hidden = true;
      tvStage.querySelector('[data-tv-status]').textContent = 'Sinal conectado';
    });
    connectTv();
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
      updatePreviewUI();
      if (tvVideo && tvStage.dataset.source) {
        if (tvStage.classList.contains('is-unavailable')) connectTv(true);
        tvVideo.controls = true;
        tvVideo.removeAttribute('tabindex');
        tvVideo.muted = false;
        tvVideo.play().catch(() => announceMedia('Use o controle de reprodução para iniciar a TV.'));
      }
    });
  });
  tvDialog.querySelector('[data-close-tv]').addEventListener('click', () => tvDialog.close());
  tvDialog.addEventListener('click', (event) => { if (event.target === tvDialog) tvDialog.close(); });
  tvDialog.addEventListener('close', () => {
    if (tvVideo) { tvVideo.controls = false; tvVideo.setAttribute('tabindex', '-1'); tvVideo.muted = true; tvVideo.pause(); }
    tvHomeDock.append(tvStage);
    if (!tvHomeDock.hidden) tryTvPreview();
    updatePreviewUI();
    if (tvOpener) tvOpener.focus({ preventScroll: true });
  });
}

// Um único carrossel e um único diálogo, sem duplicar a programação.
const programCarousel = document.querySelector('#program-carousel');
const catalogCards = Array.from(programCarousel?.querySelectorAll('[data-program-open]') ?? []);
let carouselSchedule = null;
if (programCarousel) {
  document.querySelectorAll('[data-carousel-step]').forEach((button) => {
    button.hidden = false;
    button.addEventListener('click', () => {
      const width = programCarousel.querySelector('.broadcast-program:not([hidden])').getBoundingClientRect().width + 22;
      programCarousel.scrollBy({ left: Number(button.dataset.carouselStep) * width, behavior: document.documentElement.classList.contains('reduce-motion') ? 'auto' : 'smooth' });
    });
  });
}
const scheduleSection = document.querySelector('[data-schedule]');
let programmingClockOffset = scheduleSection && location.protocol !== 'file:' && document.documentElement.dataset.offlinePreview !== 'true' ? Number(scheduleSection.dataset.serverTime) * 1000 - Date.now() : 0;
if (!Number.isFinite(programmingClockOffset)) programmingClockOffset = 0;
const programmingNow = () => Date.now() + programmingClockOffset;
let programmingTimer = null;
let approvedSchedule = [];
try { approvedSchedule = JSON.parse(scheduleSection?.dataset.schedule || document.querySelector('[data-program-schedule]')?.dataset.programSchedule || '[]'); } catch (_) { /* Sem grade confirmada. */ }
if (document.documentElement.dataset.offlinePreview === 'true') {
  const weekly = new Map();
  approvedSchedule.forEach(e => weekly.set(`${e.day}|${e.program}|${e.label}`, e));
  const rebuildWeekly = () => {
    const now = new Date(Date.now() - 3 * 3600000);
    const midnight = Date.UTC(now.getUTCFullYear(), now.getUTCMonth(), now.getUTCDate()) / 1000 + 10800;
    approvedSchedule = [];
    for (let offset = -1; offset <= 7; offset++) {
      const base = midnight + offset * 86400;
      const day = new Date((base - 10800) * 1000).getUTCDay() || 7;
      for (const e of weekly.values()) if (e.day === day) {
        const [start, end] = e.label.split(' – ');
        const seconds = t => Number(t.slice(0, 2)) * 3600 + Number(t.slice(3)) * 60;
        const a = base + seconds(start), b = base + seconds(end);
        approvedSchedule.push({...e, date: new Date((base - 10800) * 1000).toISOString().slice(0, 10), start: a, end: b <= a ? b + 86400 : b});
      }
    }
    approvedSchedule.sort((a,b) => a.start-b.start);
  };
  rebuildWeekly();
  setInterval(rebuildWeekly, 60000);
}
const programDialog = document.querySelector('#program-dialog');
if (programDialog && typeof programDialog.showModal === 'function') {
  let programOpener = null;
  document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-program-open]');
    if (!button) return;
    event.preventDefault();
    programOpener = button;
    programDialog.querySelector('#program-dialog-title').textContent = button.dataset.programOpen;
    const metadata = programDialog.querySelector(`[data-detail-index="${Number(button.dataset.programIndex)}"]`);
    const image = programDialog.querySelector('[data-program-detail-image]');
    const source = metadata?.querySelector('img');
    programDialog.classList.toggle('landscape-program', Boolean(source && source.width > source.height));
    image.hidden = !source;
    if (source) { image.src = source.src; image.alt = 'Capa de ' + button.dataset.programOpen; } else image.removeAttribute('src');
    programDialog.querySelector('.program-symbol').hidden = Boolean(source);
    programDialog.querySelector('[data-program-synopsis]').textContent = metadata?.dataset.synopsis || 'Sinopse oficial em atualização.';
    programDialog.querySelector('[data-program-presenter]').textContent = metadata?.dataset.presenter || 'Informação em atualização.';
    const slots = approvedSchedule.filter((entry) => entry.program === button.dataset.programOpen && entry.end * 1000 > programmingNow());
    programDialog.querySelector('[data-program-times]').textContent = slots.length ? slots.map((entry) => new Date(entry.start * 1000).toLocaleDateString('pt-BR', { weekday: 'long', timeZone: 'America/Sao_Paulo' }) + ' · ' + entry.label).join(' / ') + ' (Brasília)' : 'Horários em atualização.';
    programDialog.showModal();
  });
  programDialog.querySelector('[data-program-watch]').addEventListener('click', (event) => {
    const opener = document.querySelector('[data-open-tv]');
    if (!opener) return;
    event.preventDefault(); programDialog.close(); opener.click();
  });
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
if (newsList) { refreshNews(); setInterval(refreshNews, 30000); }
document.addEventListener('visibilitychange', () => { if (!document.hidden) refreshNews(); });
window.addEventListener('pagehide', () => { if (radioAudio) radioAudio.pause(); if (tvVideo) tvVideo.pause(); });

// Grade editorial: somente eventos aprovados, dentro da validade e sem sobreposições.
function renderScheduleDay(day) {
  const list = document.querySelector('#schedule-entries');
  const selectedDate = document.querySelectorAll('[data-day]')[day - 1]?.dataset.dayDate;
  const rows = approvedSchedule.filter((entry) => entry.date === selectedDate);
  if (programCarousel) renderProgramCards(rows);
  scheduleSection.querySelector('.schedule-subtitle').textContent = rows.length ? ' · horário de Brasília' : ' · horários em atualização';
  scheduleSection.querySelector('.schedule-summary > span').textContent = rows.length ? 'Programas previstos para este dia' : 'Conheça o catálogo da emissora';
  if (!list) return;
  list.replaceChildren();
  rows.forEach((entry) => {
    const program = Array.from(document.querySelectorAll('[data-detail-index]')).find((item) => item.dataset.title === entry.program);
    const button = document.createElement(program ? 'button' : 'div');
    button.className = 'schedule-row';
    const time = document.createElement('span'); time.textContent = entry.label;
    const title = document.createElement('strong'); title.textContent = entry.program;
    button.append(time, title);
    if (program) {
      button.type = 'button';
      button.dataset.programOpen = entry.program;
      button.dataset.programIndex = program.dataset.detailIndex;
      const arrow = document.createElement('span');
      arrow.textContent = '↗';
      arrow.setAttribute('aria-hidden', 'true');
      button.append(arrow);
    }
    list.append(button);
  });
}
function renderProgramCards(rows) {
  const signature = JSON.stringify(rows.map(({ program, label }) => [program, label]));
  if (signature === carouselSchedule) return;
  carouselSchedule = signature;
  const cards = new Map(catalogCards.map((card) => [card.dataset.programOpen, card]));
  const scheduledCards = rows.map(({ program: title, label }) => {
    let card = cards.get(title)?.cloneNode(true);
    if (!card) {
      card = document.createElement('article');
      card.className = 'broadcast-program';
      const cover = document.createElement('div');
      cover.className = 'broadcast-cover cover-2';
      cover.setAttribute('aria-hidden', 'true');
      const artworkTitle = document.createElement('strong');
      artworkTitle.textContent = title;
      cover.append(artworkTitle);
      const copy = document.createElement('div');
      copy.className = 'broadcast-program-copy';
      const heading = document.createElement('h3');
      heading.textContent = title;
      const hours = document.createElement('p');
      hours.className = 'program-times';
      hours.dataset.cardTimes = '';
      copy.append(heading, hours);
      card.append(cover, copy);
    }
    const hours = card.querySelector('[data-card-times]');
    hours.textContent = label;
    hours.hidden = false;
    return card;
  });
  programCarousel.replaceChildren(...(scheduledCards.length ? scheduledCards : catalogCards));
  programCarousel.scrollLeft = 0;
}
function refreshOnAir() {
  if (!scheduleSection) return;
  const timestamp = programmingNow() / 1000;
  const { current, next } = FonteProgramming.select(approvedSchedule, timestamp);
  document.dispatchEvent(new CustomEvent('fonte:on-air', { detail: { current, next } }));
  [['current', current], ['next', next]].forEach(([type, entry]) => {
    const title = document.querySelector(`[data-${type}-title]`);
    const time = document.querySelector(`[data-${type}-time]`);
    const image = document.querySelector(`[data-${type}-image]`);
    const card = document.querySelector(`[data-on-air-card="${type}"]`);
    if (!card || !title || !time || !image) return;
    const programTitle = entry?.program || card.dataset.fallbackTitle;
    title.textContent = programTitle;
    time.textContent = entry ? new Date(entry.start * 1000).toLocaleDateString('pt-BR', { day: '2-digit', month: '2-digit', timeZone: 'America/Sao_Paulo' }) + ' · ' + entry.label + ' (Brasília)' : 'Programa do catálogo da Fonte TV. Horários de exibição em atualização.';
    card.querySelector('[data-card-label]').textContent = entry ? (type === 'current' ? 'ASSISTA AGORA' : 'PRÓXIMO PROGRAMA') : (type === 'current' ? 'EM DESTAQUE' : 'CONHEÇA TAMBÉM');
    const metadata = Array.from(document.querySelectorAll('[data-detail-index]')).find((node) => node.dataset.title === programTitle);
    const source = metadata?.querySelector('[data-banner-source]') || metadata?.querySelector('img');
    const url = source?.src || document.querySelector('.brand img').src;
    image.hidden = false;
    if (image.src !== url) image.src = url;
    image.alt = source ? 'Banner de ' + programTitle : 'Rede Fonte · capa em atualização';
  });
  // Recalcula as datas no fuso da emissora, inclusive se a aba ficar aberta à meia-noite.
  const localDate = new Intl.DateTimeFormat('en-CA', { timeZone: 'America/Sao_Paulo', year: 'numeric', month: '2-digit', day: '2-digit' }).format(new Date(programmingNow()));
  const dateParts = localDate.split('-').map(Number);
  const calendarDate = new Date(Date.UTC(dateParts[0], dateParts[1] - 1, dateParts[2]));
  const weekday = (calendarDate.getUTCDay() + 6) % 7;
  document.querySelectorAll('[data-day]').forEach((button, index) => {
    const target = new Date(calendarDate); target.setUTCDate(target.getUTCDate() + (index - weekday + 7) % 7);
    button.dataset.dayDate = target.toISOString().slice(0, 10);
  });
  const selected = document.querySelector('[data-day][aria-pressed="true"]');
  renderScheduleDay(Array.from(document.querySelectorAll('[data-day]')).indexOf(selected) + 1);
}
document.addEventListener('fonte:day', (event) => renderScheduleDay(event.detail));
function scheduleProgrammingUpdate() {
  clearTimeout(programmingTimer);
  if (!scheduleSection || document.hidden) return;
  refreshOnAir();
  programmingTimer = setTimeout(scheduleProgrammingUpdate, FonteProgramming.nextDelay(approvedSchedule, programmingNow() / 1000));
}
let programmingRequest = false;
async function syncProgramming() {
  if (!scheduleSection || document.hidden || programmingRequest || location.protocol === 'file:' || document.documentElement.dataset.offlinePreview === 'true') return;
  programmingRequest = true;
  const controller = new AbortController(); const timeout = setTimeout(() => controller.abort(), 6000);
  try {
    const response = await fetch('api/programming.php', { cache: 'no-store', credentials: 'same-origin', signal: controller.signal });
    if (!response.ok) return;
    const data = await response.json();
    if (!Number.isFinite(data.server_time) || !Array.isArray(data.events) || !data.events.every((item, index) => Number.isFinite(item.start) && Number.isFinite(item.end) && item.start < item.end && typeof item.program === 'string' && item.program.trim() !== '' && /^\d{4}-\d{2}-\d{2}$/.test(item.date) && (index === 0 || item.start >= data.events[index - 1].end))) return;
    approvedSchedule = data.events;
    programmingClockOffset = data.server_time * 1000 - Date.now();
    scheduleProgrammingUpdate();
  } catch (_) { /* Preserva a grade já validada, sem prolongar nenhum evento além do seu fim. */ }
  finally { clearTimeout(timeout); programmingRequest = false; }
}
scheduleProgrammingUpdate();
if (scheduleSection) { syncProgramming(); setInterval(syncProgramming, 60000); }
document.addEventListener('visibilitychange', () => { scheduleProgrammingUpdate(); if (!document.hidden) syncProgramming(); });
window.addEventListener('pageshow', () => { scheduleProgrammingUpdate(); syncProgramming(); });
window.addEventListener('pagehide', () => clearTimeout(programmingTimer));
