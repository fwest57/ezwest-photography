(function () {
	'use strict';
	const gallery = document.querySelector('[data-ez-client-gallery]');
	if (!gallery) return;
	const galleryId = gallery.dataset.ezClientGallery;
	const storageKey = 'ezwest-gallery-favorites-' + galleryId;
	const cards = Array.from(gallery.querySelectorAll('[data-image-id]'));
	const count = gallery.querySelector('[data-ez-favorite-count]');
	const toggle = gallery.querySelector('[data-ez-show-favorites]');
	let favorites = [];
	try { favorites = JSON.parse(localStorage.getItem(storageKey) || '[]').map(String); } catch (error) { favorites = []; }

	function save() {
		try { localStorage.setItem(storageKey, JSON.stringify(favorites)); } catch (error) {}
	}
	function refresh() {
		cards.forEach(card => {
			const active = favorites.includes(String(card.dataset.imageId));
			const button = card.querySelector('[data-ez-favorite]');
			if (button) {
				button.classList.toggle('is-favorite', active);
				button.setAttribute('aria-pressed', String(active));
				button.querySelector('[aria-hidden]').textContent = active ? '♥' : '♡';
			}
			card.hidden = toggle && toggle.getAttribute('aria-pressed') === 'true' && !active;
		});
		if (count) count.textContent = String(favorites.length);
		document.dispatchEvent(new CustomEvent('ezwest:gallery-updated'));
	}
	gallery.addEventListener('click', event => {
		const button = event.target.closest('[data-ez-favorite]');
		if (!button) return;
		const card = button.closest('[data-image-id]');
		const id = String(card.dataset.imageId);
		favorites = favorites.includes(id) ? favorites.filter(item => item !== id) : favorites.concat(id);
		save();
		refresh();
	});
	if (toggle) toggle.addEventListener('click', function () {
		const pressed = toggle.getAttribute('aria-pressed') === 'true';
		toggle.setAttribute('aria-pressed', String(!pressed));
		toggle.classList.toggle('is-active', !pressed);
		refresh();
	});
	refresh();
}());
