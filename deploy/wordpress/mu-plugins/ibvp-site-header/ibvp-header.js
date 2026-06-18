(function () {
	'use strict';

	document.addEventListener('DOMContentLoaded', function () {
		var header = document.querySelector('.ibvp-header');
		if (!header) {
			return;
		}

		var toggle = header.querySelector('.ibvp-header__toggle');
		var nav = header.querySelector('.ibvp-header__nav');
		if (!toggle || !nav) {
			return;
		}

		function setOpen(open) {
			header.classList.toggle('is-menu-open', open);
			nav.classList.toggle('is-open', open);
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			toggle.setAttribute(
				'aria-label',
				open ? 'Cerrar menú' : 'Abrir menú'
			);
		}

		toggle.addEventListener('click', function () {
			setOpen(!header.classList.contains('is-menu-open'));
		});

		nav.querySelectorAll('a').forEach(function (link) {
			link.addEventListener('click', function () {
				setOpen(false);
			});
		});

		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape') {
				setOpen(false);
			}
		});

		window.addEventListener('resize', function () {
			if (window.innerWidth > 767) {
				setOpen(false);
			}
		});
	});
})();
