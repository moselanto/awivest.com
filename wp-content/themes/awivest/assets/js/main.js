/**
 * AWIVEST theme script (no dependencies, deferred).
 * - Mobile navigation toggle with Escape-to-close and focus return.
 * - Sub-menu toggles for touch devices.
 */
(function () {
	'use strict';

	var toggle = document.querySelector('.nav-toggle');
	var nav = document.getElementById('primary-nav');
	if (!toggle || !nav) {
		return;
	}

	function setOpen(open) {
		toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		document.body.classList.toggle('nav-open', open);
	}

	toggle.addEventListener('click', function () {
		setOpen(toggle.getAttribute('aria-expanded') !== 'true');
	});

	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape' && document.body.classList.contains('nav-open')) {
			setOpen(false);
			toggle.focus();
		}
	});

	nav.querySelectorAll('.menu-item-has-children > a').forEach(function (link) {
		var btn = document.createElement('button');
		btn.type = 'button';
		btn.className = 'submenu-toggle';
		btn.setAttribute('aria-expanded', 'false');
		btn.setAttribute('aria-label', 'Open sub-menu: ' + link.textContent.trim());
		link.insertAdjacentElement('afterend', btn);
		btn.addEventListener('click', function () {
			var open = btn.getAttribute('aria-expanded') !== 'true';
			btn.setAttribute('aria-expanded', open ? 'true' : 'false');
			btn.parentElement.classList.toggle('is-open', open);
		});
	});
})();
