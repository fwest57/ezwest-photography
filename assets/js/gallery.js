(function () {
	'use strict';
	const grid = document.querySelector('[data-ez-gallery-grid]');
	const toolbar = document.querySelector('[data-ez-gallery-toolbar]');
	const lightbox = document.querySelector('[data-ez-lightbox]');
	if (!grid) return;

	let items = Array.from(grid.querySelectorAll('[data-ez-gallery-item]'));
	const count = document.querySelector('[data-ez-gallery-count]');
	const buttons = toolbar ? Array.from(toolbar.querySelectorAll('[data-ez-filter]')) : [];
	let visibleOpeners = [];
	let currentIndex = 0;
	let previousFocus = null;

	function updateVisibleOpeners() {
		items = Array.from(grid.querySelectorAll('[data-ez-gallery-item]'));
		visibleOpeners = items.filter(item => !item.hidden).map(item => item.querySelector('[data-ez-lightbox-open]')).filter(Boolean);
		if (count) count.textContent = visibleOpeners.length + (visibleOpeners.length === 1 ? ' photograph' : ' photographs');
	}

	buttons.forEach(button => button.addEventListener('click', function () {
		const filter = button.dataset.ezFilter;
		buttons.forEach(other => { other.classList.toggle('is-active', other === button); other.setAttribute('aria-pressed', String(other === button)); });
		items.forEach(item => {
			const categories = (item.dataset.categories || '').split(/\s+/);
			item.hidden = filter !== 'all' && !categories.includes(filter);
		});
		updateVisibleOpeners();
	}));

	function render(opener) {
		if (!lightbox || !opener) return;
		const image = lightbox.querySelector('[data-ez-lightbox-image]');
		image.src = opener.dataset.full || '';
		image.alt = opener.dataset.alt || '';
		lightbox.querySelector('[data-ez-lightbox-title]').textContent = opener.dataset.title || '';
		lightbox.querySelector('[data-ez-lightbox-caption]').textContent = opener.dataset.caption || '';
	}

	function openLightbox(opener) {
		if (!lightbox) return;
		updateVisibleOpeners();
		currentIndex = Math.max(0, visibleOpeners.indexOf(opener));
		previousFocus = document.activeElement;
		render(visibleOpeners[currentIndex]);
		lightbox.hidden = false;
		document.body.classList.add('ez-lightbox-open');
		lightbox.querySelector('[data-ez-lightbox-close]').focus();
	}

	function closeLightbox() {
		if (!lightbox) return;
		lightbox.hidden = true;
		document.body.classList.remove('ez-lightbox-open');
		const image = lightbox.querySelector('[data-ez-lightbox-image]');
		image.src = '';
		if (previousFocus) previousFocus.focus();
	}

	function move(direction) {
		if (!visibleOpeners.length) return;
		currentIndex = (currentIndex + direction + visibleOpeners.length) % visibleOpeners.length;
		render(visibleOpeners[currentIndex]);
	}

	grid.addEventListener('click', event => {
		const opener = event.target.closest('[data-ez-lightbox-open]');
		if (opener) openLightbox(opener);
	});

	if (lightbox) {
		lightbox.addEventListener('click', event => {
			if (event.target.closest('[data-ez-lightbox-close]')) closeLightbox();
			if (event.target.closest('[data-ez-lightbox-prev]')) move(-1);
			if (event.target.closest('[data-ez-lightbox-next]')) move(1);
		});
		document.addEventListener('keydown', event => {
			if (lightbox.hidden) return;
			if (event.key === 'Escape') closeLightbox();
			if (event.key === 'ArrowLeft') move(-1);
			if (event.key === 'ArrowRight') move(1);
		});
	}

	document.addEventListener('ezwest:gallery-updated', updateVisibleOpeners);
	updateVisibleOpeners();
}());
