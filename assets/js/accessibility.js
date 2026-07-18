(function () {
	'use strict';

	const navToggle = document.querySelector('[data-ez-nav-toggle]');
	const navigation = document.querySelector('[data-ez-navigation]');
	let lastFocused = null;

	function getFocusable(container) {
		return Array.prototype.slice.call(container.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'));
	}

	function closeNavigation() {
		if (!navToggle || !navigation) return;
		navToggle.setAttribute('aria-expanded', 'false');
		navigation.classList.remove('is-open');
		if (lastFocused) lastFocused.focus();
	}

	if (navToggle && navigation) {
		navToggle.addEventListener('click', function () {
			const willOpen = navToggle.getAttribute('aria-expanded') !== 'true';
			if (willOpen) {
				lastFocused = navToggle;
				window.setTimeout(function () {
					const links = getFocusable(navigation);
					if (links.length) links[0].focus();
				}, 0);
			}
		});

		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape' && navToggle.getAttribute('aria-expanded') === 'true') {
				closeNavigation();
			}
		});
	}

	document.querySelectorAll('a[target="_blank"]').forEach(function (link) {
		const rel = new Set((link.getAttribute('rel') || '').split(/\s+/).filter(Boolean));
		rel.add('noopener');
		rel.add('noreferrer');
		link.setAttribute('rel', Array.from(rel).join(' '));
	});

	// Make hash navigation focus the destination for keyboard and screen-reader users.
	document.addEventListener('click', function (event) {
		const link = event.target.closest('a[href^="#"]');
		if (!link || link.getAttribute('href') === '#') return;
		let target;
		try { target = document.querySelector(link.getAttribute('href')); } catch (error) { return; }
		if (!target) return;
		window.setTimeout(function () {
			if (!target.hasAttribute('tabindex')) target.setAttribute('tabindex', '-1');
			target.focus({ preventScroll: true });
		}, 350);
	});
}());
