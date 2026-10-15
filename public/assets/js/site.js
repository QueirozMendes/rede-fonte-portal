'use strict';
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
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && menu.getAttribute('aria-expanded') === 'true') {
      closeMenu();
      menu.focus();
    }
  });
}
document.querySelectorAll('[data-day]').forEach((button) => {
  button.addEventListener('click', () => {
    document.querySelectorAll('[data-day]').forEach((day) => {
      const selected = day === button;
      day.classList.toggle('selected', selected);
      day.setAttribute('aria-pressed', String(selected));
    });
    document.querySelector('#schedule-day').textContent = button.dataset.day;
  });
});
