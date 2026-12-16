(() => {
	'use strict';
	const reduced = matchMedia('(prefers-reduced-motion: reduce)');
	function init(button) {
		if (button.dataset.hibbtInit) return;
		button.dataset.hibbtInit = '1';
		if (button.classList.contains('hibbt-preview')) {
			button.addEventListener('click', () => {
				button.style.setProperty('--hibbt-value', '100%');
				setTimeout(() => button.style.removeProperty('--hibbt-value'), 700);
			});
			return;
		}
		const ring = button.querySelector('.hibbt-ring');
		const contact = document.querySelector('[data-hibe-contact]');
		const {threshold, unit, idle, duration} = button.dataset;
		let queued = false;
		let hiding, motion, lift = 0;
		function place() {
			if (!contact) return;
			const rect = button.getBoundingClientRect();
			const other = contact.getBoundingClientRect();
			const overlaps = other.width && rect.right > other.left - 10 && rect.left < other.right + 10;
			lift = overlaps ? Math.max(0, Math.ceil(rect.bottom + lift - other.top + 12)) : 0;
			button.style.setProperty('--hibbt-lift', lift + 'px');
		}
		const resize = new ResizeObserver(() => { place(); queue(); });
		resize.observe(document.body);
		resize.observe(button);
		if (contact) resize.observe(contact);
		window.addEventListener('resize', place);
		document.addEventListener('hibe:bar', place);

		function focusStart() {
			const first = document.querySelector('main h1, h1, main') || document.body;
			if (!first.hasAttribute('tabindex')) {
				first.tabIndex = -1;
				first.addEventListener('blur', () => first.removeAttribute('tabindex'), {once: true});
			}
			first.focus({preventScroll: true});
		}
		function update() {
			queued = false;
			const distance = document.documentElement.scrollHeight - window.innerHeight;
			const fraction = distance > 0 ? Math.min(1, Math.max(0, (scrollY + 1) / distance)) : 0;
			const show = scrollY > 0 && (unit === 'percent' ? fraction * 100 : scrollY) >= Number(threshold);
			if (!show && document.activeElement === button) focusStart();
			button.classList.toggle('hibbt-shown', show);
			if (ring && show) ring.style.setProperty('--hibbt-value', (fraction * 100).toFixed(2) + '%');
			clearTimeout(hiding);
			if (show && Number(idle) && !button.matches(':focus, :hover')) {
				hiding = setTimeout(() => button.classList.remove('hibbt-shown'), Number(idle) * 1000);
			}
		}
		function queue() {
			if (!queued) requestAnimationFrame(update);
			queued = true;
		}
		for (const type of ['focus', 'blur', 'pointerenter', 'pointerleave']) button.addEventListener(type, queue);
		window.addEventListener('scroll', queue, {passive: true});
		window.addEventListener('resize', queue);
		window.addEventListener('pageshow', queue);
		button.addEventListener('click', () => {
			motion?.abort();
			motion = new AbortController();
			const {signal} = motion;
			const stop = () => motion.abort();
			for (const type of ['wheel', 'touchstart', 'pointerdown', 'keydown']) {
				window.addEventListener(type, stop, {signal, passive: true});
			}
			const y = window.scrollY;
			const start = performance.now();
			function frame(now) {
				if (signal.aborted) return;
				const t = reduced.matches || !Number(duration) ? 1 : Math.max(0, Math.min(1, (now - start) / Number(duration)));
				window.scrollTo({top: y * (1 - t) ** 3, behavior: 'instant'});
				if (t < 1) requestAnimationFrame(frame);
				else {
					stop();
					focusStart();
				}
			}
			requestAnimationFrame(frame);
		});
		update();
	}
	const initAll = () => document.querySelectorAll('button.hibbt').forEach(init);
	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initAll);
	else initAll();
	document.addEventListener('hibe:preview', initAll);
})();
