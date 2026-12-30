/* Category filters, property tabs and photo thumbnails for the full designs. */
(function () {
	document.addEventListener('click', function (e) {
		var filter = e.target.closest('[data-wprt-filter]');
		if (filter) {
			var wrap = filter.closest('[data-wprt-list]');
			if (!wrap) { return; }
			var want = filter.getAttribute('data-wprt-filter');
			wrap.querySelectorAll('[data-wprt-filter]').forEach(function (b) { b.setAttribute('aria-pressed', String(b === filter)); });
			wrap.querySelectorAll('[data-cats]').forEach(function (item) {
				item.hidden = want !== '' && item.getAttribute('data-cats').split(' ').indexOf(want) === -1;
			});
			return;
		}
		var tab = e.target.closest('[data-wprt-tabs] [role="tab"]');
		if (tab) {
			var tabs = tab.closest('[data-wprt-tabs]');
			tabs.querySelectorAll('[role="tab"]').forEach(function (b) { b.setAttribute('aria-selected', String(b === tab)); });
			tabs.querySelectorAll('[role="tabpanel"]').forEach(function (p) { p.hidden = p.id !== tab.getAttribute('aria-controls'); });
			return;
		}
		var thumb = e.target.closest('[data-wprt-thumb]');
		if (thumb) {
			var main = document.querySelector('.raffle-image-card img');
			if (!main) { return; }
			main.src = thumb.getAttribute('data-wprt-thumb');
			thumb.parentNode.querySelectorAll('[data-wprt-thumb]').forEach(function (b) { b.setAttribute('aria-pressed', String(b === thumb)); });
		}
	});
}());

/* Competition page: put the entry form in the order each design draws it. */
(function () {
	var t = window.wprtDesign;
	var box = document.querySelector('.raffle-container');
	if (!t || !box) { return; }
	var q = function (s, from) { return (from || box).querySelector(s); };
	var make = function (tag, cls, text) { var el = document.createElement(tag); if (cls) { el.className = cls; } if (text) { el.textContent = text; } return el; };
	var clock = q('#raffle-countdown-inline');
	var progress = q('.raffle-progress-box-custom');
	if (clock && progress) {
		progress.parentNode.insertBefore(clock, progress);
		var expired = q('#raffle-countdown-expired-inline');
		if (expired) { progress.parentNode.insertBefore(expired, progress); }
	}
	var online = q('#tab-online');
	var button = q('#raffle-enter-comp-submit-btn');
	if (online && button) {
		var quick = q('.raffle-quick-select-qty', online);
		var stepper = q('.raffle-slider-qty-selector', online);
		var question = q('.raffle-question-wrapper', online);
		var heading = quick && q('.raffle-qty-heading', quick);
		if (heading) { heading.textContent = t.heading; }
		if (quick) { online.insertBefore(quick, online.firstChild); }
		if (stepper) {
			var controls = q('.raffle-slider-controls', stepper);
			var field = q('.raffle-manual-qty-input-wrap', stepper);
			var plus = q('.raffle-slider-btn.plus', stepper);
			if (controls && field && plus) {
				field.appendChild(make('span', '', t.qty));
				controls.insertBefore(field, plus);
			}
			if (question) { stepper.parentNode.insertBefore(question, stepper.nextSibling); }
		}
		var action = button.parentNode;
		var odds = q('#raffle-odds-box');
		if (odds) { action.insertBefore(odds, button); }
		button.textContent = t.add;
	}
	var postal = q('#tab-postal .raffle-postal-info-card');
	if (postal) {
		var back = make('button', 'wprt-back', t.back);
		back.type = 'button';
		back.addEventListener('click', function () { var tab = q('.raffle-tab-btn[data-tab="online"]'); if (tab) { tab.click(); } });
		postal.appendChild(back);
	}
	var after = q('.raffle-trust');
	if (after) {
		var notes = make('div', 'wprt-notes');
		var add = function (title, body) { var d = make('details'); d.appendChild(make('summary', '', title)); d.appendChild(body); notes.appendChild(d); };
		if (postal) { var copy = postal.querySelector('p'); if (copy) { add(t.postal, copy.cloneNode(true)); } }
		var list = make('ol');
		(t.steps || []).forEach(function (step) { list.appendChild(make('li', '', step)); });
		add(t.how, list);
		box.appendChild(notes);
	}
}());
