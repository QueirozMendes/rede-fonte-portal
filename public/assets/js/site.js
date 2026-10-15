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
  window.matchMedia('(min-width: 901px)').addEventListener('change', closeMenu);
}

// Os dias mudam somente o estado da interface; a grade oficial está pendente.
const days = Array.from(document.querySelectorAll('[data-day]'));
const selectedDay = document.querySelector('#schedule-day');
function selectDay(button) {
  days.forEach((day) => {
    const selected = day === button;
    day.classList.toggle('selected', selected);
    day.setAttribute('aria-pressed', String(selected));
  });
  if (selectedDay) selectedDay.textContent = button.dataset.day;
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

// Ampliação do espaço do player, sem simular reprodução ou sinal ao vivo.
const theater = document.querySelector('.theater-button');
const liveLayout = document.querySelector('#live-layout');
if (theater && liveLayout) {
  theater.hidden = false;
  const setTheater = (expanded) => {
    theater.setAttribute('aria-expanded', String(expanded));
    liveLayout.classList.toggle('is-theater', expanded);
    theater.querySelector('[data-theater-label]').textContent = expanded ? 'Reduzir player' : 'Ampliar player';
  };
  theater.addEventListener('click', () => setTheater(theater.getAttribute('aria-expanded') !== 'true'));
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && theater.getAttribute('aria-expanded') === 'true') {
      setTheater(false);
      theater.focus();
    }
  });
}

// Realça a área em leitura sem ocultar conteúdo ou exigir animações.
if ('IntersectionObserver' in window && navigation) {
  const observer = new IntersectionObserver((entries) => {
    const visible = entries.filter((entry) => entry.isIntersecting);
    if (!visible.length) return;
    const id = visible[visible.length - 1].target.id;
    navigation.querySelectorAll('a').forEach((link) => {
      if (link.getAttribute('href') === '#' + id) link.setAttribute('aria-current', 'location');
      else link.removeAttribute('aria-current');
    });
  }, { rootMargin: '-18% 0px -60% 0px', threshold: 0 });
  document.querySelectorAll('main section[id]').forEach((section) => observer.observe(section));
}
