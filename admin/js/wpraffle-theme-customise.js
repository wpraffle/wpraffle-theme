/* Control Center: live preview of unpublished choices. */
(function ($) {
	'use strict';
	var form = document.querySelector('.wprt-cc');
	if (!form) { return; }
	var frame = form.querySelector('iframe');
	var stage = form.querySelector('.wprt-cc__stage');
	var status = form.querySelector('.wprt-cc__status');
	var page = form.querySelector('[data-wprt-page]');
	var list = form.querySelector('.wprt-cc__sections');
	var defaultFont = form.dataset.defaultFont;
	var token = '', timer = 0, sequence = 0, dirty = false;

	function field(name) { return form.querySelector('[name="wpr_settings[' + name + ']"]'); }
	function theme() { return form.querySelector('[name="wpr_settings[preset]"]:checked'); }

	function show() {
		if (!token) { return; }
		var url = new URL(page.value, window.location.href);
		url.searchParams.set('wprt_preview', token);
		// The preview is a signed-in page, so it has to stay on this site's address.
		if (url.origin !== window.location.origin) { url = new URL(url.pathname + url.search, window.location.origin); }
		frame.src = url.href;
	}

	function refresh() {
		var mine = ++sequence;
		var body = new FormData(form);
		body.delete('_wpnonce'); body.delete('look_name'); body.delete('_wp_http_referer');
		body.set('action', 'wprt_preview'); body.set('nonce', form.dataset.nonce);
		status.textContent = 'Updating preview…';
		fetch(window.ajaxurl, { method: 'POST', credentials: 'same-origin', body: body })
			.then(function (r) { if (!r.ok) { throw new Error(); } return r.json(); })
			.then(function (result) {
				if (mine !== sequence) { return; }
				if (!result.success) { throw new Error(); }
				token = new URL(result.data.url, window.location.href).searchParams.get('wprt_preview');
				show();
				status.textContent = dirty ? 'You have unpublished changes.' : 'No unpublished changes.';
			})
			.catch(function () { if (mine === sequence) { status.textContent = 'Could not update the preview. Reload this screen and try again.'; } });
	}

	function check() {
		var chosen = theme(), warn = form.querySelector('[data-wprt-warn]');
		if (!chosen) { warn.hidden = true; return; }
		function light(hex) {
			var c = [1, 3, 5].map(function (i) {
				var v = parseInt(hex.substr(i, 2), 16) / 255;
				return v <= 0.04045 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4);
			});
			return 0.2126 * c[0] + 0.7152 * c[1] + 0.0722 * c[2];
		}
		var a = light(field('accent').value), b = light(chosen.dataset.bg);
		// Only the full designs put the accent straight on a known background.
		warn.hidden = !chosen.dataset.design || (Math.max(a, b) + 0.05) / (Math.min(a, b) + 0.05) >= 1.6;
		var design = !!chosen.dataset.design;
		form.querySelector('[data-wprt-fonts]').hidden = !design;
	}

	function changed() {
		dirty = true;
		check();
		status.textContent = 'You have unpublished changes.';
		clearTimeout(timer);
		timer = setTimeout(refresh, 600);
	}

	function renumber() {
		list.querySelectorAll('[data-order]').forEach(function (input, i) { input.value = i + 1; });
	}

	function themeDefaults() {
		var chosen = theme();
		if (!chosen) { return; }
		field('accent').value = chosen.dataset.accent;
		field('accent_2').value = chosen.dataset.second;
		field('heading_font').value = defaultFont;
		field('body_font').value = defaultFont;
	}

	function load(state) {
		var radio = form.querySelector('[name="wpr_settings[preset]"][value="' + state.preset + '"]');
		if (radio) { radio.checked = true; themeDefaults(); }
		['accent', 'accent_2', 'heading_font', 'body_font'].forEach(function (key) {
			if (state[key]) { field(key).value = state[key]; }
		});
		if (state.sections) {
			Object.keys(state.sections).sort(function (a, b) { return state.sections[a].order - state.sections[b].order; }).forEach(function (key) {
				var box = form.querySelector('[name="wpr_settings[sections][' + key + '][enabled]"]');
				if (!box) { return; }
				box.checked = !!state.sections[key].enabled;
				list.appendChild(box.closest('li'));
			});
			renumber();
		}
		if (state.card_fields) {
			form.querySelectorAll('[type="checkbox"][name="wpr_settings[card_fields][]"]').forEach(function (box) {
				box.checked = state.card_fields.indexOf(box.value) !== -1;
			});
		}
		changed();
	}

	function size() {
		var phone = stage.dataset.device === 'phone';
		var width = phone ? 390 : 1280;
		var scale = Math.min(1, stage.clientWidth / width);
		var height = stage.clientHeight;
		frame.style.width = width + 'px';
		frame.style.height = (height / scale) + 'px';
		frame.style.transform = 'scale(' + scale + ')';
		frame.style.left = Math.max(0, (stage.clientWidth - width * scale) / 2) + 'px';
	}

	form.addEventListener('change', function (event) {
		if (event.target === page) { show(); return; }
		if (event.target.name === 'look_name') { return; }
		if (event.target.name === 'wpr_settings[preset]') { themeDefaults(); }
		changed();
	});
	form.addEventListener('input', function (event) {
		if (event.target.type === 'color') { changed(); }
	});
	// Enter in the name box saves the look; it must never publish.
	form.addEventListener('keydown', function (event) {
		if (event.key === 'Enter' && event.target.name === 'look_name') {
			event.preventDefault();
			form.querySelector('[value="save_look"]').click();
		}
	});
	form.addEventListener('click', function (event) {
		var move = event.target.closest('[data-move]');
		var device = event.target.closest('button[data-device]');
		var look = event.target.closest('[data-wprt-look]');
		if (move) {
			var row = move.closest('li');
			var other = move.dataset.move === 'up' ? row.previousElementSibling : row.nextElementSibling;
			if (other) {
				list.insertBefore(move.dataset.move === 'up' ? row : other, move.dataset.move === 'up' ? other : row);
				renumber(); move.focus(); changed();
			}
		} else if (device) {
			stage.dataset.device = device.dataset.device;
			form.querySelectorAll('button[data-device]').forEach(function (b) { b.setAttribute('aria-pressed', b === device ? 'true' : 'false'); });
			size();
		} else if (look) {
			load(JSON.parse(look.dataset.wprtLook));
		} else if (event.target.closest('[data-wprt-reset]')) {
			themeDefaults(); changed();
		}
	});
	form.addEventListener('submit', function () { dirty = false; });
	window.addEventListener('beforeunload', function (event) {
		if (dirty) { event.preventDefault(); event.returnValue = ''; }
	});
	window.addEventListener('resize', size);
	$(list).sortable({ handle: '.dashicons-menu', axis: 'y', update: function () { renumber(); changed(); } });

	check();
	size();
	refresh();
})(window.jQuery);
