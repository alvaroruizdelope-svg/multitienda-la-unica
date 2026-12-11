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

(() => {
	const carousel = document.querySelector('[data-hero-carousel]');
	if (!carousel) return;

	const slides = [...carousel.querySelectorAll('.hero')];
	const dots = [...carousel.querySelectorAll('[data-hero-dot]')];
	const pause = carousel.querySelector('.hero-pause');
	const status = carousel.querySelector('[data-hero-status]');
	const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
	const surface = carousel.querySelector('.hero-slides');
	let current = 0;
	let timer;
	let hovered = false;
	let paused = false;
	let touch;

	function schedule() {
		window.clearTimeout(timer);
		if (!paused && !hovered && !touch && !reduced.matches && !document.hidden && !carousel.contains(document.activeElement)) {
			timer = window.setTimeout(() => show(current + 1), 6000);
		}
	}

	function show(index, announce = false) {
		current = (index + slides.length) % slides.length;
		slides.forEach((slide, position) => {
			slide.hidden = position !== current;
			dots[position].setAttribute('aria-current', String(position === current));
		});
		if (announce) status.textContent = dots[current].getAttribute('aria-label');
		schedule();
	}

	carousel.querySelector('.hero-previous').addEventListener('click', () => show(current - 1, true));
	carousel.querySelector('.hero-next').addEventListener('click', () => show(current + 1, true));
	dots.forEach((dot, index) => dot.addEventListener('click', () => show(index, true)));
	pause.addEventListener('click', () => {
		paused = !paused;
		pause.setAttribute('aria-label', paused ? pause.dataset.playLabel : pause.dataset.pauseLabel);
		pause.querySelector('.hero-icon-pause').toggleAttribute('hidden', paused);
		pause.querySelector('.hero-icon-play').toggleAttribute('hidden', !paused);
		schedule();
	});
	carousel.addEventListener('pointerenter', (event) => {
		if (event.pointerType === 'mouse') hovered = true;
		schedule();
	});
	carousel.addEventListener('pointerleave', () => { hovered = false; schedule(); });
	carousel.addEventListener('focusin', schedule);
	carousel.addEventListener('focusout', () => window.queueMicrotask(schedule));
	surface.addEventListener('touchstart', (event) => {
		touch = event.touches.length === 1 ? event.touches[0] : null;
		schedule();
	}, { passive: true });
	surface.addEventListener('touchend', (event) => {
		if (!touch) return;
		const end = event.changedTouches[0];
		const dx = end.clientX - touch.clientX;
		const dy = end.clientY - touch.clientY;
		touch = null;
		if (Math.abs(dx) > 48 && Math.abs(dx) > Math.abs(dy)) {
			// Una diapositiva oculta no debe conservar el foco.
			if (surface.contains(document.activeElement)) dots[current].focus();
			show(current + (dx < 0 ? 1 : -1), true);
		}
		schedule();
	}, { passive: true });
	surface.addEventListener('touchcancel', () => { touch = null; schedule(); });
	function syncMotion() {
		pause.hidden = reduced.matches;
		schedule();
	}
	reduced.addEventListener('change', syncMotion);
	document.addEventListener('visibilitychange', schedule);
	carousel.querySelector('.hero-controls').hidden = false;
	carousel.classList.add('is-ready');
	show(0);
	syncMotion();
})();
