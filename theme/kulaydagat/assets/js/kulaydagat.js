/*
 * Kulaydagat: draggable stickers, work rows that slide as you scroll,
 * an endless ribbon and a copy-email button. No libraries.
 * Every feature is an enhancement: without this file the page still reads
 * and every link works.
 */
(() => {
	const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	/* 1. Stickers: drag with a pointer, or focus one and use the arrow keys.
	 *    Positions are kept for this visit only (sessionStorage). */
	let zTop = 30;
	document.querySelectorAll('.is-style-sticker').forEach((el, i) => {
		const img = el.querySelector('img');
		const key = 'kulaydagat-sticker-' + i;
		let x = 0;
		let y = 0;
		let start = null;

		el.tabIndex = 0;
		el.setAttribute('role', 'button');
		el.setAttribute('aria-roledescription', 'draggable sticker');
		el.setAttribute('aria-label', (img && img.alt ? img.alt : 'Sticker') + '. Drag it, or use the arrow keys to move it.');

		try {
			const saved = JSON.parse(sessionStorage.getItem(key));
			if (saved) [x, y] = saved;
		} catch (e) {}

		const apply = () => { el.style.translate = `${x}px ${y}px`; };
		const save = () => { try { sessionStorage.setItem(key, JSON.stringify([x, y])); } catch (e) {} };
		/* Keep at least half a sticker on screen horizontally. */
		const keepInView = () => {
			const r = el.getBoundingClientRect();
			const half = r.width / 2;
			if (r.left < -half) x += -half - r.left;
			if (r.right > innerWidth + half) x -= r.right - innerWidth - half;
			apply();
		};
		apply();

		el.addEventListener('pointerdown', (e) => {
			if (e.button !== 0) return;
			start = { id: e.pointerId, px: e.clientX - x, py: e.clientY - y };
			el.setPointerCapture(e.pointerId);
			el.classList.add('is-dragging');
			el.style.zIndex = ++zTop;
			e.preventDefault();
		});
		el.addEventListener('pointermove', (e) => {
			if (!start || e.pointerId !== start.id) return;
			x = e.clientX - start.px;
			y = e.clientY - start.py;
			apply();
		});
		const end = (e) => {
			if (!start || e.pointerId !== start.id) return;
			start = null;
			el.classList.remove('is-dragging');
			keepInView();
			save();
		};
		el.addEventListener('pointerup', end);
		el.addEventListener('pointercancel', end);
		el.addEventListener('keydown', (e) => {
			const step = e.shiftKey ? 48 : 16;
			const move = { ArrowLeft: [-step, 0], ArrowRight: [step, 0], ArrowUp: [0, -step], ArrowDown: [0, step] }[e.key];
			if (!move) return;
			e.preventDefault();
			x += move[0];
			y += move[1];
			el.style.zIndex = ++zTop;
			keepInView();
			save();
		});
	});

	/* 2. Work rows: as a row crosses the screen its cards slide sideways,
	 *    the second row the other way. Without motion the rows just scroll. */
	const rows = [...document.querySelectorAll('.kulaydagat-row')];
	if (rows.length && !reduce) {
		let queued = false;
		const update = () => {
			queued = false;
			rows.forEach((row) => {
				if (!row.classList.contains('is-moving')) return;
				const track = row.querySelector('.wp-block-post-template');
				const room = track.scrollWidth - row.clientWidth;
				if (room <= 0) { track.style.transform = ''; return; }
				const r = row.getBoundingClientRect();
				const p = Math.min(1, Math.max(0, (innerHeight - r.top) / (innerHeight + r.height)));
				const t = row.classList.contains('kulaydagat-row--reverse') ? 1 - p : p;
				track.style.transform = `translate3d(${(-t * room).toFixed(1)}px,0,0)`;
			});
		};
		const queue = () => { if (!queued) { queued = true; requestAnimationFrame(update); } };
		rows.forEach((row) => {
			row.classList.add('is-moving');
			/* Keyboard users: hand the row back to native scrolling so the
			 * focused card is always scrolled into view. */
			row.addEventListener('focusin', () => {
				if (!row.classList.contains('is-moving')) return;
				row.classList.remove('is-moving');
				row.querySelector('.wp-block-post-template').style.transform = '';
			});
			row.addEventListener('focusout', (e) => {
				if (row.contains(e.relatedTarget)) return;
				row.scrollLeft = 0;
				row.classList.add('is-moving');
				queue();
			});
		});
		addEventListener('scroll', queue, { passive: true });
		addEventListener('resize', queue);
		update();
	}

	/* 3. Ribbon: repeat the words once so the loop has no gap. */
	document.querySelectorAll('.kulaydagat-ribbon-list').forEach((list) => {
		[...list.children].forEach((li) => {
			const copy = li.cloneNode(true);
			copy.setAttribute('aria-hidden', 'true');
			list.appendChild(copy);
		});
	});

	/* 4. Footer email: add a copy button next to the address. */
	document.querySelectorAll('.kulaydagat-email a[href^="mailto:"]').forEach((a) => {
		if (!navigator.clipboard) return;
		const btn = document.createElement('button');
		btn.type = 'button';
		btn.className = 'kulaydagat-copy';
		btn.textContent = 'Copy email';
		const status = document.createElement('span');
		status.className = 'screen-reader-text';
		status.setAttribute('aria-live', 'polite');
		btn.addEventListener('click', async () => {
			try {
				await navigator.clipboard.writeText(a.href.replace('mailto:', ''));
				btn.textContent = 'Copied!';
				status.textContent = 'Email address copied';
			} catch (e) {
				btn.textContent = 'Copy failed';
			}
			setTimeout(() => { btn.textContent = 'Copy email'; status.textContent = ''; }, 2200);
		});
		a.after(btn, status);
	});
})();
