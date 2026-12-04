(() => {
	const picker = document.querySelector('[data-lau-picker]');
	if (!picker) return;
	const query = picker.querySelector('input[type="search"]');
	const results = picker.querySelector('[data-lau-results]');
	const chosen = picker.querySelector('[data-lau-chosen]');
	const status = picker.querySelector('[data-lau-search-status]');
	const searchButton = picker.querySelector('[data-lau-search]');

	async function search() {
		const term = query.value.trim();
		results.replaceChildren();
		if (term.length < 2) {
			status.textContent = 'Escribe al menos dos caracteres.';
			return;
		}
		searchButton.disabled = true;
		status.textContent = 'Buscando productos…';
		try {
			const url = new URL(lauPromoSearch.url);
			url.search = new URLSearchParams({ action: 'lau_promo_products', _ajax_nonce: lauPromoSearch.nonce, term });
			const response = await fetch(url);
			const { success, data } = await response.json();
			if (!response.ok || !success) throw new Error();
			status.textContent = data.length ? 'Selecciona los productos que quieras añadir.' : 'Sin resultados.';
			for (const product of data) {
				const item = document.createElement('li');
				const button = document.createElement('button');
				button.type = 'button';
				button.className = 'button';
				button.textContent = `Añadir ${product.name}`;
				button.addEventListener('click', () => {
					if (Array.from(chosen.querySelectorAll('input')).some(input => input.value === String(product.id))) {
						status.textContent = 'Ese producto ya está seleccionado.';
						return;
					}
					const row = picker.querySelector('[data-lau-item]').content.cloneNode(true);
					row.querySelector('input').value = product.id;
					row.querySelector('span').textContent = product.name;
					chosen.append(row);
					status.textContent = `${product.name} añadido.`;
				});
				item.append(button);
				results.append(item);
			}
		} catch {
			status.textContent = 'No se pudo buscar. Vuelve a intentarlo.';
		} finally {
			searchButton.disabled = false;
		}
	}
	searchButton.addEventListener('click', search);
	query.addEventListener('keydown', event => {
		if (event.key === 'Enter') {
			event.preventDefault();
			if (!searchButton.disabled) search();
		}
	});
	chosen.addEventListener('click', event => {
		const button = event.target.closest('button');
		if (!button) return;
		const row = button.closest('li');
		if ('lauRemove' in button.dataset) {
			const focus = row.nextElementSibling || row.previousElementSibling;
			row.remove();
			(focus?.querySelector('[data-lau-remove]') || query).focus();
			return;
		}
		const up = button.dataset.lauMove === '-1';
		const sibling = up ? row.previousElementSibling : row.nextElementSibling;
		if (sibling) {
			up ? sibling.before(row) : sibling.after(row);
			button.focus();
		}
	});
})();
