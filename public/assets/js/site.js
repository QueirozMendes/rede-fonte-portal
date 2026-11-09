'use strict';

// Navegação móvel: funciona como uma lista de links mesmo sem JavaScript.
const menu = document.querySelector('.menu-toggle');
const navigation = document.querySelector('#navigation');
if (menu && navigation) {
  menu.hidden = false;
  const closeMenu = () => {
    menu.setAttribute('aria-expanded', 'false');
    navigation.classList.remove('is-open');
  };
  menu.addEventListener('click', () => {
    const expanded = menu.getAttribute('aria-expanded') !== 'true';
    menu.setAttribute('aria-expanded', String(expanded));
    navigation.classList.toggle('is-open', expanded);
  });
  navigation.addEventListener('click', (event) => {
    if (event.target.closest('a')) closeMenu();
  });
  document.addEventListener('click', (event) => {
    if (!event.target.closest('.site-header')) closeMenu();
  });
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && menu.getAttribute('aria-expanded') === 'true') {
      closeMenu();
      menu.focus();
    }
  });
  window.matchMedia('(min-width: 1101px)').addEventListener('change', closeMenu);
}

// A seleção é compartilhada com a grade aprovada; sem dados, mantém o catálogo.
const days = Array.from(document.querySelectorAll('[data-day]'));
const selectedDay = document.querySelector('#schedule-day');
function selectDay(button) {
  days.forEach((day) => {
    const selected = day === button;
    day.classList.toggle('selected', selected);
    day.setAttribute('aria-pressed', String(selected));
  });
  if (selectedDay) selectedDay.textContent = button.dataset.day;
  document.dispatchEvent(new CustomEvent('fonte:day', { detail: days.indexOf(button) + 1 }));
}
days.forEach((button, index) => {
  button.addEventListener('click', () => selectDay(button));
  button.addEventListener('keydown', (event) => {
    let next;
    if (event.key === 'ArrowRight') next = (index + 1) % days.length;
    if (event.key === 'ArrowLeft') next = (index - 1 + days.length) % days.length;
    if (event.key === 'Home') next = 0;
    if (event.key === 'End') next = days.length - 1;
    if (next === undefined) return;
    event.preventDefault();
    days[next].focus();
    selectDay(days[next]);
  });
});

// O sistema define o padrão; uma escolha explícita vale somente neste site.
const motionMedia = window.matchMedia('(prefers-reduced-motion: reduce)');
const motionToggle = document.querySelector('.motion-toggle');
let motionChoice = null;
try {
  const saved = localStorage.getItem('fonte-motion-choice');
  motionChoice = saved === 'on' || saved === 'off' ? saved : localStorage.getItem('fonte-reduce-motion') === 'true' ? 'off' : null;
} catch (_) { /* Armazenamento opcional. */ }
const updateMotion = () => {
  const reduced = motionChoice === 'off' || (motionMedia.matches && motionChoice !== 'on');
  document.documentElement.classList.toggle('motion-user-opt-in', motionChoice === 'on');
  document.documentElement.classList.toggle('reduce-motion', reduced);
  if (motionToggle) {
    motionToggle.setAttribute('aria-pressed', String(reduced));
    motionToggle.textContent = reduced ? 'Ativar efeitos visuais' : 'Reduzir movimento';
    motionToggle.disabled = false;
  }
};
if (motionToggle) {
  motionToggle.hidden = false;
  motionToggle.addEventListener('click', () => {
    motionChoice = document.documentElement.classList.contains('reduce-motion') ? 'on' : 'off';
    try { localStorage.setItem('fonte-motion-choice', motionChoice); } catch (_) { /* Sem persistência. */ }
    updateMotion();
  });
}
motionMedia.addEventListener('change', updateMotion);
updateMotion();

if ('IntersectionObserver' in window) {
  const reveals = document.querySelectorAll('.section-heading, .highlight, .program-card, .reveal, .news-lead, .news-mini, .period-card');
  const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) return;
      entry.target.classList.add('is-visible');
      revealObserver.unobserve(entry.target);
    });
  }, { threshold: .08 });
  reveals.forEach((element) => {
    element.classList.add('reveal');
    revealObserver.observe(element);
  });
}
if (window.matchMedia('(pointer: fine)').matches) {
  document.querySelectorAll('.highlight, .program-card, .purpose-card').forEach((card) => {
    card.addEventListener('pointermove', (event) => {
      if (document.documentElement.classList.contains('reduce-motion')) return;
      const rect = card.getBoundingClientRect();
      card.style.setProperty('--pointer-x', `${event.clientX - rect.left}px`);
      card.style.setProperty('--pointer-y', `${event.clientY - rect.top}px`);
    });
  });
}

// Pesquisa local: somente nomes listados na página oficial da TV.
const programSearch = document.querySelector('#program-search');
if (programSearch) {
  programSearch.closest('label').hidden = false;
  const cards = Array.from(document.querySelectorAll('[data-program]'));
  const normalize = (value) => value.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();
  programSearch.addEventListener('input', () => {
    const query = normalize(programSearch.value);
    let count = 0;
    cards.forEach((card) => {
      const match = normalize(card.dataset.program).includes(query);
      card.hidden = !match;
      if (match) count++;
    });
    document.querySelector('.catalog-empty').hidden = count !== 0;
    document.querySelector('.search-status').textContent = `${count} programa${count === 1 ? '' : 's'} encontrado${count === 1 ? '' : 's'}.`;
  });
}

// Apenas prepara um rascunho no aplicativo de e-mail. Não há envio ou armazenamento.
const contactForm = document.querySelector('#contact-form');
if (contactForm) {
  contactForm.querySelector('.contact-submit').hidden = false;
  contactForm.addEventListener('submit', (event) => {
    event.preventDefault();
    if (!contactForm.reportValidity()) return;
    const data = new FormData(contactForm);
    const body = `Nome: ${data.get('name')}\nE-mail: ${data.get('email')}\nTelefone: ${data.get('phone') || 'Não informado'}\n\n${data.get('message')}`;
    const subject = encodeURIComponent(String(data.get('subject')));
    const draftUrl = `mailto:contato@redefonte.com?subject=${subject}&body=${encodeURIComponent(body)}`;
    contactForm.querySelector('.form-status').textContent = 'Abra seu aplicativo de e-mail para revisar e enviar. Se ele não abrir, use o endereço de contato ao lado.';
    window.location.href = draftUrl;
  });
}

// Progressão da leitura; atualização agrupada sem bloquear a rolagem.
let readingScheduled = false;
function updateReadingProgress() {
  const remaining = document.documentElement.scrollHeight - window.innerHeight;
  const progress = remaining > 0 ? Math.max(0, Math.min(1, window.scrollY / remaining)) : 0;
  document.documentElement.style.setProperty('--read-progress', String(progress));
  readingScheduled = false;
}
window.addEventListener('scroll', () => {
  if (readingScheduled) return;
  readingScheduled = true;
  window.requestAnimationFrame(updateReadingProgress);
}, { passive: true });
window.addEventListener('resize', updateReadingProgress);
updateReadingProgress();
