(() => {
	const toggle = document.querySelector('.nav-toggle');
	if (!toggle) return;

	const nav = document.getElementById(toggle.getAttribute('aria-controls'));
	const mobile = window.matchMedia('(max-width: 47.99rem)');

	function setExpanded(expanded) {
		nav.hidden = mobile.matches && !expanded;
		toggle.setAttribute('aria-expanded', String(expanded));
	}

	function syncLayout() {
		toggle.hidden = !mobile.matches;
		setExpanded(false);
	}

	toggle.addEventListener('click', () => setExpanded(nav.hidden));
	toggle.parentElement.addEventListener('keydown', (event) => {
		if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
			setExpanded(false);
			toggle.focus();
		}
	});
	nav.addEventListener('click', (event) => {
		if (mobile.matches && event.target.closest('a')) {
			setExpanded(false);
			toggle.focus();
		}
	});
	mobile.addEventListener('change', syncLayout);
	syncLayout();
})();

(() => {
	const catalog = document.querySelector('.catalog-menu');
	if (!catalog) return;

	const summary = catalog.querySelector('summary');
	const close = catalog.querySelector('.catalog-close');
	close.hidden = false;

	function closeCatalog(restoreFocus) {
		catalog.open = false;
		if (restoreFocus) summary.focus();
	}

	close.addEventListener('click', () => closeCatalog(true));
	document.addEventListener('click', (event) => {
		if (catalog.open && !catalog.contains(event.target)) {
			closeCatalog(catalog.contains(document.activeElement));
		}
	});
	document.addEventListener('keydown', (event) => {
		if (event.key === 'Escape' && catalog.open) {
			event.preventDefault();
			closeCatalog(catalog.contains(document.activeElement));
		}
	});
})();

(() => {
	const panel = document.querySelector('.catalog-filter-panel');
	if (!panel) return;

	const mobile = window.matchMedia('(max-width: 47.99rem)');
	const syncPanel = () => { panel.open = !mobile.matches; };
	mobile.addEventListener('change', syncPanel);
	syncPanel();
})();
