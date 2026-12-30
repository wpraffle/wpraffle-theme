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
