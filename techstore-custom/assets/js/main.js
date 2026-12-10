/**
 * TechStore Custom — front-end behaviour.
 * Vanilla JS, no dependencies.
 */
(function () {
	'use strict';

	/* ------------------------------------------------------------------
	 * Mobile navigation drawer
	 * ---------------------------------------------------------------- */
	var toggle = document.querySelector('.ts-nav-toggle');
	var drawer = document.getElementById('ts-mobile-nav');

	if (toggle && drawer) {
		toggle.addEventListener('click', function () {
			var open = drawer.classList.toggle('is-open');
			toggle.classList.toggle('is-open', open);
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		});

		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && drawer.classList.contains('is-open')) {
				drawer.classList.remove('is-open');
				toggle.classList.remove('is-open');
				toggle.setAttribute('aria-expanded', 'false');
				toggle.focus();
			}
		});

		// Close drawer when clicking a link (single-page style navigation).
		drawer.addEventListener('click', function (e) {
			if (e.target.closest('a')) {
				drawer.classList.remove('is-open');
				toggle.classList.remove('is-open');
				toggle.setAttribute('aria-expanded', 'false');
			}
		});
	}

	/* ------------------------------------------------------------------
	 * Live product search
	 * ---------------------------------------------------------------- */
	var forms = document.querySelectorAll('.js-ts-search');
	var ajaxCfg = window.techstoreAjax || {};
	var searchTimer = null;
	var activeItem = null;

	function closeResults(form) {
		var box = form.querySelector('.js-ts-search-results');
		if (box) {
			box.hidden = true;
			box.innerHTML = '';
		}
		activeItem = null;
	}

	function openResults(form, html) {
		var box = form.querySelector('.js-ts-search-results');
		if (!box) {
			return;
		}
		box.innerHTML = html;
		box.hidden = false;
	}

	forms.forEach(function (form) {
		var input = form.querySelector('.js-ts-search-input');
		if (!input || !ajaxCfg.url) {
			return;
		}

		input.addEventListener('input', function () {
			var term = input.value.trim();

			clearTimeout(searchTimer);

			if (term.length < 2) {
				closeResults(form);
				return;
			}

			searchTimer = setTimeout(function () {
				var url = ajaxCfg.url
					+ '?action=ts_product_search&nonce=' + encodeURIComponent(ajaxCfg.nonce)
					+ '&term=' + encodeURIComponent(term);

				fetch(url, { credentials: 'same-origin' })
					.then(function (res) { return res.json(); })
					.then(function (json) {
						if (json && json.success && json.data && typeof json.data.html === 'string') {
							openResults(form, json.data.html);
						} else {
							closeResults(form);
						}
					})
					.catch(function () { closeResults(form); });
			}, 250);
		});

		input.addEventListener('keydown', function (e) {
			var box = form.querySelector('.js-ts-search-results');
			var items = box ? Array.prototype.slice.call(box.querySelectorAll('.ts-search__item')) : [];

			if (e.key === 'Escape') {
				closeResults(form);
				return;
			}

			if (!items.length) {
				return;
			}

			if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
				e.preventDefault();
				var idx = items.indexOf(activeItem);
				var next;
				if (e.key === 'ArrowDown') {
					next = items[idx + 1] || items[0];
				} else {
					next = items[idx - 1] || items[items.length - 1];
				}
				if (activeItem) {
					activeItem.classList.remove('is-active');
				}
				next.classList.add('is-active');
				next.focus();
				activeItem = next;
			}
		});

		// Close on outside click.
		document.addEventListener('click', function (e) {
			if (!form.contains(e.target)) {
				closeResults(form);
			}
		});
	});
})();
