// Spotted: filter the server-rendered grid in place. Every filter is a real link, so
// without JS the page reloads with ?spotted=rhino&mode=museum and PHP does the filtering.
for (const root of document.querySelectorAll('[data-spotted]')) {
	const chips = [...root.querySelectorAll('.spotted__chip')];
	const modes = [...root.querySelectorAll('.spotted__mode a')];
	const runs = [...root.querySelectorAll('.spotted__run')].map((run) => [run, [...run.querySelectorAll('li')]]);
	const status = root.querySelector('.spotted__status');
	const by = Object.fromEntries(chips.map((c) => [c.dataset.slug, c]));
	const on = (list) => list.find((a) => a.hasAttribute('aria-current')) || list[0];
	const count = (slug, m) => +by[slug].dataset[m];
	// "1 photo" / "27 photos", in the site's language (from PHP).
	const photos = (n) => root.dataset[n === 1 ? 'one' : 'many'].replace('%d', n);
	const mark = (el, yes) => (yes ? el.setAttribute('aria-current', 'true') : el.removeAttribute('aria-current'));
	// The page's own address, from PHP, so links stay right with plain permalinks (/?page_id=12) and no
	// other query arguments are carried along.
	const base = new URL(root.dataset.base, location.href);
	if (base.origin !== location.origin) continue;
	let animal = on(chips).dataset.slug;
	// Without the switch there is only one mode: the one every photo has.
	let mode = (on(modes) || root.querySelector('.spotted__grid li')).dataset.mode;
	let frame = 0;
	const href = (a, m) => {
		const url = new URL(base);
		if (a !== 'all') url.searchParams.set('spotted', a);
		if (m === 'museum') url.searchParams.set('mode', m);
		return url.pathname + url.search;
	};

	const apply = () => {
		if (animal !== 'all' && count(animal, mode) < 2) animal = 'all';
		let shown = 0;
		for (const [run, items] of runs) {
			let here = 0;
			for (const li of items) {
				const show = li.dataset.mode === mode && (animal === 'all' || li.dataset.animals.split(' ').includes(animal));
				here += show;
				if (li.hidden === show) li.hidden = !show;
			}
			if (run.hidden === !!here) run.hidden = !here;
			shown += here;
		}
		for (const c of chips) {
			const slug = c.dataset.slug;
			const n = count(slug, mode);
			c.parentNode.hidden = slug !== 'all' && n < 2;
			c.querySelector('.spotted__n').textContent = n;
			c.querySelector('.spotted__sr').textContent = ', ' + photos(n);
			c.href = href(slug, mode);
			mark(c, slug === animal);
		}
		for (const a of modes) {
			const m = a.dataset.mode;
			a.href = href(animal !== 'all' && count(animal, m) >= 2 ? animal : 'all', m);
			mark(a, m === mode);
		}
		status.textContent = photos(shown);
		// Update the address after the next paint: replaceState forces a style and layout pass,
		// which would otherwise land inside the tap.
		const url = href(animal, mode);
		cancelAnimationFrame(frame);
		frame = requestAnimationFrame(() => setTimeout(() => history.replaceState(history.state, '', url)));
	};

	root.addEventListener('click', (e) => {
		const a = e.target.closest('.spotted__chip, .spotted__mode a');
		if (!a || e.button || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
		e.preventDefault();
		if (a.dataset.slug) animal = a.dataset.slug;
		else mode = a.dataset.mode;
		apply();
	});
}
