// Where was this? One photo, four places. The tally lives in memory only.

// Only a post on this site: never a script address or another host.
const ours = (address) => {
	try {
		return new URL(address, location.href).origin === location.origin;
	} catch (e) {
		return false;
	}
};

// Start from the JSON script the theme prints, not from class names: contributors can use those in a
// post, but WordPress does not let them save a script tag.
for (const script of document.querySelectorAll('script.where__data[type="application/json"]')) {
	const root = script.parentElement;
	let data;
	try {
		data = JSON.parse(script.textContent);
	} catch (e) {}
	if (!data || !data.items.length || data.places.length < 4 || !data.places.every((p) => ours(p.u))) continue;

	const { places, items } = data;
	const $ = (s) => root.querySelector(s);
	const [frame, list, result, after, read, next, tally] = ['.where__frame', '.where__options', '.where__result', '.where__after', '.where__read', '.where__next', '.where__tally'].map($);
	const make = (tag, cls = '', text = '') => Object.assign(document.createElement(tag), { className: cls, textContent: text });
	const img = frame.appendChild(make('img'));
	const rand = (n) => Math.floor(Math.random() * n);
	const shuffle = (a) => {
		for (let i = a.length - 1; i > 0; i--) {
			const j = rand(i + 1);
			[a[i], a[j]] = [a[j], a[i]];
		}
		return a;
	};
	// The first photo is dealt here, not by the server, so a cached page does not show everyone the same one.
	let item;
	let seen = new Set();
	let upcoming;
	let right = 0;
	let played = 0;

	const pick = () => {
		if (seen.size >= items.length) seen = new Set(item ? [items.indexOf(item)] : []);
		if (seen.size >= items.length) return item;
		let i;
		do i = rand(items.length);
		while (seen.has(i));
		seen.add(i);
		return items[i];
	};
	// The answer and three other places, from the same group first (KZN or further away).
	const options = (p) => {
		const others = shuffle(places.map((x, i) => i).filter((i) => i !== p));
		others.sort((a, b) => (places[b].g === places[p].g) - (places[a].g === places[p].g));
		return shuffle([p, ...others.slice(0, 3)]);
	};
	const show = (it, focus) => {
		item = it;
		if (it.w) Object.assign(img, { width: it.w, height: it.h });
		else img.removeAttribute('width'), img.removeAttribute('height'); // prettier-ignore
		img.src = it.s;
		img.alt = it.q;
		list.replaceChildren(
			...options(it.p).map((i) => {
				const li = make('li');
				const b = li.appendChild(make('button', 'where__opt', places[i].n));
				b.type = 'button';
				b.value = i;
				return li;
			})
		);
		result.textContent = '';
		after.hidden = true;
		if (focus) list.querySelector('button').focus();
	};
	const choose = (b) => {
		const p = +b.value;
		const answer = places[item.p].n;
		played++;
		right += p === item.p;
		for (const o of list.querySelectorAll('button')) {
			o.disabled = true;
			if (+o.value === item.p) {
				o.classList.add('is-right');
				o.prepend(make('span', 'where__mark', '✓'));
				o.firstChild.setAttribute('aria-hidden', 'true');
			}
		}
		if (p !== item.p) b.classList.add('is-wrong');
		const said = p === item.p ? answer + '.' : data.not.replace('%1$s', answer).replace('%2$s', places[p].n);
		result.replaceChildren(make('span', 'where__sr', said + ' '), item.a || item.q + item.x); // the original alt text
		read.href = places[item.p].u;
		tally.textContent = `${right} / ${played}`;
		after.hidden = false;
		// The button is described by the result, so the answer is read with it even if the live region is cut off.
		next.focus();
		upcoming = pick();
		new Image().src = upcoming.s; // ready before "Another photo" is pressed
	};

	list.addEventListener('click', (e) => {
		const b = e.target.closest('.where__opt');
		if (b && !b.disabled && b.value) choose(b);
	});
	next.addEventListener('click', () => show(upcoming || pick(), true));
	show(pick(), false);
}
