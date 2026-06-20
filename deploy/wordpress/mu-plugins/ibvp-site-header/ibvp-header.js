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

		var submenuItems = header.querySelectorAll('.ibvp-header__menu-item--has-submenu');

		function setOpen(open) {
			header.classList.toggle('is-menu-open', open);
			nav.classList.toggle('is-open', open);
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			toggle.setAttribute(
				'aria-label',
				open ? 'Cerrar menú' : 'Abrir menú'
			);

			if (!open) {
				closeSubmenus();
			}
		}

		function closeSubmenus(except) {
			submenuItems.forEach(function (item) {
				if (except && item === except) {
					return;
				}

				item.classList.remove('is-open');
				var button = item.querySelector('.ibvp-header__submenu-toggle');
				if (button) {
					button.setAttribute('aria-expanded', 'false');
				}
			});
		}

		function toggleSubmenu(item) {
			var isOpen = item.classList.contains('is-open');
			closeSubmenus();
			if (!isOpen) {
				item.classList.add('is-open');
				var button = item.querySelector('.ibvp-header__submenu-toggle');
				if (button) {
					button.setAttribute('aria-expanded', 'true');
				}
			}
		}

		toggle.addEventListener('click', function () {
			setOpen(!header.classList.contains('is-menu-open'));
		});

		submenuItems.forEach(function (item) {
			var submenuToggle = item.querySelector('.ibvp-header__submenu-toggle');
			if (!submenuToggle) {
				return;
			}

			submenuToggle.addEventListener('click', function () {
				if (window.innerWidth <= 767) {
					toggleSubmenu(item);
					return;
				}

				toggleSubmenu(item);
			});
		});

		nav.querySelectorAll('a').forEach(function (link) {
			link.addEventListener('click', function () {
				setOpen(false);
			});
		});

		document.addEventListener('click', function (event) {
			if (!header.contains(event.target)) {
				closeSubmenus();
			}
		});

		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape') {
				setOpen(false);
				closeSubmenus();
			}
		});

		window.addEventListener('resize', function () {
			if (window.innerWidth > 767) {
				setOpen(false);
				closeSubmenus();
			}
		});
	});
})();
