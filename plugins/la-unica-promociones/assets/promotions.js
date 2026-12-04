(() => {
	document.querySelectorAll('[data-lau-copy]').forEach(button => {
		button.hidden = false;
		button.addEventListener('click', async () => {
			const status = button.parentElement.querySelector('[role="status"]');
			const code = button.dataset.lauCopy;
			try {
				if (!navigator.clipboard) throw new Error();
				await navigator.clipboard.writeText(code);
				status.textContent = 'Código copiado.';
			} catch {
				const field = document.createElement('textarea');
				field.className = 'lau-promo-sr';
				field.value = code;
				button.parentElement.append(field);
				field.select();
				let copied = false;
				try { copied = document.execCommand('copy'); } catch { /* Clipboard may be blocked. */ }
				field.remove();
				button.focus();
				status.textContent = copied ? 'Código copiado.' : `Copia el código manualmente: ${code}`;
			}
		});
	});

	const dialog = document.querySelector('[data-lau-dialog]');
	if (!dialog || typeof dialog.showModal !== 'function') return;
	const templates = [...dialog.querySelectorAll('[data-lau-product]')];
	const buttons = [...dialog.querySelectorAll('[data-lau-index]')];
	const slide = dialog.querySelector('[data-lau-slide]');
	const status = dialog.querySelector('[data-lau-slide-status]');
	const preview = dialog.hasAttribute('data-preview');
	const key = dialog.dataset.session;
	let index = 0;
	let previousFocus;

	function select(position) {
		index = (position + templates.length) % templates.length;
		slide.replaceChildren(templates[index].content.cloneNode(true));
		buttons.forEach((button, i) => button.setAttribute('aria-current', i === index ? 'true' : 'false'));
		if (status) status.textContent = `Producto ${index + 1} de ${templates.length}. ${templates[index].dataset.name}`;
	}

	function show() {
		previousFocus = document.activeElement;
		select(0);
		dialog.showModal();
		dialog.querySelector('[data-lau-close]').focus();
	}
	dialog.querySelectorAll('[data-lau-close]').forEach(button => button.addEventListener('click', () => dialog.close()));
	dialog.addEventListener('close', () => {
		if (previousFocus?.isConnected && previousFocus !== document.body) {
			previousFocus.focus();
		} else {
			const main = document.querySelector('main');
			if (main) {
				const existing = main.hasAttribute('tabindex');
				if (!existing) main.tabIndex = -1;
				main.focus({ preventScroll: true });
				if (!existing) main.addEventListener('blur', () => main.removeAttribute('tabindex'), { once: true });
			}
		}
	});
	dialog.querySelector('[data-lau-back]')?.addEventListener('click', () => select(index - 1));
	dialog.querySelector('[data-lau-next]')?.addEventListener('click', () => select(index + 1));
	buttons.forEach((button, position) => button.addEventListener('click', () => select(position)));
	dialog.addEventListener('keydown', event => {
		if (buttons.length && ['ArrowLeft', 'ArrowRight'].includes(event.key)) {
			event.preventDefault();
			select(index + (event.key === 'ArrowRight' ? 1 : -1));
			buttons[index].focus();
		}
	});

	if (preview) {
		document.querySelector('[data-lau-preview]')?.addEventListener('click', show);
		return;
	}

	function claimSession() {
		if (document.cookie.split(';').some(cookie => cookie.trim() === `${key}=1`)) return;
		try {
			if (sessionStorage.getItem(key)) return;
		} catch { /* Session cookies can still be available. */ }
		const path = dialog.dataset.path.replace(/[;\r\n]/g, '');
		document.cookie = `${key}=1; path=${path}; SameSite=Lax${location.protocol === 'https:' ? '; Secure' : ''}`;
		try { sessionStorage.setItem(key, '1'); } catch { /* Session cookies are the primary marker. */ }
		show();
	}

	setTimeout(() => {
		if (navigator.locks) navigator.locks.request(key, claimSession).catch(claimSession);
		else claimSession();
	}, Number(dialog.dataset.delay) * 1000);
})();
