(function () {
	'use strict';
	const app = document.querySelector('[data-ez-portfolio-app]');
	if (!app || !window.ezwestPortfolio) return;
	const grid = app.querySelector('[data-ez-portfolio-grid]');
	const status = app.querySelector('[data-ez-portfolio-status]');
	const empty = app.querySelector('[data-ez-portfolio-empty]');
	const more = app.querySelector('[data-ez-portfolio-more]');
	const filters = Array.from(app.querySelectorAll('[data-ez-portfolio-filter]'));
	let category = new URL(window.location.href).searchParams.get('portfolio-category') || 'all';
	let page = 1;
	let busy = false;

	function setActive() {
		filters.forEach(button => {
			const active = button.dataset.ezPortfolioFilter === category;
			button.classList.toggle('is-active', active);
			button.setAttribute('aria-pressed', String(active));
		});
	}

	async function request(append) {
		if (busy) return;
		busy = true;
		grid.setAttribute('aria-busy', 'true');
		app.classList.add('is-loading');
		if (more) more.disabled = true;
		const body = new URLSearchParams({action:'ezwest_portfolio', nonce:window.ezwestPortfolio.nonce, category, page:String(page)});
		try {
			const response = await fetch(window.ezwestPortfolio.ajaxUrl, {method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded; charset=UTF-8'}, body:body.toString()});
			const payload = await response.json();
			if (!payload.success) throw new Error('Request failed');
			if (append) grid.insertAdjacentHTML('beforeend', payload.data.html); else grid.innerHTML = payload.data.html;
			empty.hidden = payload.data.total !== 0;
			status.textContent = payload.data.total + (payload.data.total === 1 ? ' project' : ' projects');
			if (more) more.hidden = !payload.data.hasMore;
			document.dispatchEvent(new CustomEvent('ezwest:gallery-updated'));
		} catch (error) {
			status.textContent = window.ezwestPortfolio.errorText;
		} finally {
			busy = false; grid.setAttribute('aria-busy', 'false'); app.classList.remove('is-loading'); if (more) more.disabled = false;
		}
	}

	filters.forEach(button => button.addEventListener('click', () => {
		category = button.dataset.ezPortfolioFilter; page = 1; setActive();
		const url = new URL(window.location.href);
		if (category === 'all') url.searchParams.delete('portfolio-category'); else url.searchParams.set('portfolio-category', category);
		window.history.replaceState({}, '', url);
		request(false);
	}));
	if (more) more.addEventListener('click', () => { page += 1; request(true); });
	setActive();
	if (category !== 'all') request(false);
}());
