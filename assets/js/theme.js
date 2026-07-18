(function () {
	'use strict';
	const root = document.documentElement;
	const header = document.querySelector('[data-ez-header]');
	const toggle = document.querySelector('[data-ez-nav-toggle]');
	const nav = document.querySelector('[data-ez-navigation]');
	const topButton = document.querySelector('[data-ez-back-to-top]');
	const themeButton = document.querySelector('[data-ez-theme-toggle]');
	const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');

	function setHeader() {
		if (header) header.classList.toggle('is-scrolled', window.scrollY > 12);
	}
	function closeNav() {
		if (toggle && nav) {
			toggle.setAttribute('aria-expanded', 'false');
			nav.classList.remove('is-open');
		}
	}
	function syncThemeButton() {
		if (!themeButton) return;
		const light = root.dataset.theme === 'light';
		themeButton.setAttribute('aria-pressed', String(light));
		themeButton.setAttribute('aria-label', light ? 'Switch to dark theme' : 'Switch to light theme');
	}
	if (themeButton) {
		syncThemeButton();
		themeButton.addEventListener('click', function () {
			const next = root.dataset.theme === 'light' ? 'dark' : 'light';
			root.dataset.theme = next;
			try { window.localStorage.setItem('ezwest-theme', next); } catch (error) {}
			syncThemeButton();
		});
	}
	if (toggle && nav) {
		toggle.addEventListener('click', function () {
			const open = toggle.getAttribute('aria-expanded') === 'true';
			toggle.setAttribute('aria-expanded', String(!open));
			nav.classList.toggle('is-open', !open);
		});
		nav.addEventListener('click', function (event) { if (event.target.closest('a')) closeNav(); });
		document.addEventListener('keydown', function (event) { if (event.key === 'Escape') closeNav(); });
	}
	document.addEventListener('click', function (event) {
		const link = event.target.closest('a[href^="#"]');
		if (!link) return;
		let target;
		try { target = document.querySelector(link.getAttribute('href')); } catch (error) { return; }
		if (!target) return;
		event.preventDefault();
		target.scrollIntoView({ behavior: reduced.matches ? 'auto' : 'smooth', block: 'start' });
	});
	if (topButton) topButton.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: reduced.matches ? 'auto' : 'smooth' }); });
	setHeader();
	window.addEventListener('scroll', setHeader, { passive: true });

	const slides = Array.prototype.slice.call(document.querySelectorAll('.ez-hero__slide'));
	if (slides.length > 1 && !reduced.matches) {
		let current = 0;
		window.setInterval(function () {
			slides[current].classList.remove('is-active');
			current = (current + 1) % slides.length;
			slides[current].classList.add('is-active');
		}, 6500);
	}
}());
