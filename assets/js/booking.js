(() => {
  'use strict';
  const select = document.querySelector('#package');
  const form = document.querySelector('#booking-form');
  const cards = [...document.querySelectorAll('[data-package-card]')];
  const buttons = [...document.querySelectorAll('[data-package-select]')];
  if (!select || !form) return;
  const setPackage = (value, shouldFocus = false) => {
    select.value = value;
    cards.forEach(card => card.classList.toggle('is-selected', card.dataset.packageCard === value));
    if (shouldFocus) {
      form.scrollIntoView({ behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth', block: 'start' });
      window.setTimeout(() => select.focus(), 350);
    }
  };
  buttons.forEach(button => button.addEventListener('click', () => setPackage(button.dataset.packageSelect, true)));
  select.addEventListener('change', () => setPackage(select.value));
  const preferred = document.querySelector('#preferred_date');
  const alternate = document.querySelector('#alternate_date');
  preferred?.addEventListener('change', () => {
    if (alternate) alternate.min = preferred.value || alternate.min;
    if (alternate?.value && preferred.value && alternate.value < preferred.value) alternate.value = '';
  });
})();
