(function () {
	'use strict';

	var FORM_IDS = {
		mLdb1yRrcjF0: true,
		guYUqsz53s2L: true,
		bMqnwaRe8URe: true,
		vDng_kiS1W1F: true
	};

	var MSG = {
		generic: 'Complete todos los campos obligatorios con información válida.',
		name: 'Ingrese su nombre y apellido (mínimo nombre y apellido).',
		email: 'Ingrese un correo electrónico válido.',
		phone: 'Ingrese un teléfono o celular válido (mínimo 8 dígitos).',
		comments: 'Escriba sus comentarios (mínimo 15 caracteres).'
	};

	function digitsOnly(value) {
		return String(value || '').replace(/\D/g, '');
	}

	function isRepeatedChar(value) {
		return /^(.)\1+$/.test(String(value || '').trim());
	}

	function validateName(value) {
		var trimmed = String(value || '').trim().replace(/\s+/g, ' ');
		if (trimmed.length < 5) {
			return false;
		}
		if (!/[A-Za-zÁÉÍÓÚáéíóúÑñ]/.test(trimmed)) {
			return false;
		}
		var parts = trimmed.split(' ').filter(Boolean);
		if (parts.length < 2) {
			return false;
		}
		return parts.every(function (part) {
			return part.length >= 2 && /[A-Za-zÁÉÍÓÚáéíóúÑñ]/.test(part);
		});
	}

	function validateEmail(value) {
		var trimmed = String(value || '').trim();
		if (!trimmed) {
			return false;
		}
		return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(trimmed);
	}

	function validatePhone(value) {
		var digits = digitsOnly(value);
		return digits.length >= 8 && digits.length <= 15;
	}

	function validateComments(value) {
		var trimmed = String(value || '').trim();
		if (trimmed.length < 15) {
			return false;
		}
		return !isRepeatedChar(trimmed);
	}

	function fieldByType(form, type) {
		return form.querySelector('[data-brz-type="' + type + '"]');
	}

	function clearErrors(form) {
		form.querySelectorAll('.brz-forms2__item--error').forEach(function (item) {
			item.classList.remove('brz-forms2__item--error');
		});
		var messages = form.querySelector('.brz-forms2__messages');
		if (messages) {
			messages.innerHTML = '';
			messages.classList.remove('brz-forms2__messages--visible');
		}
	}

	function showError(form, message, field) {
		var messages = form.querySelector('.brz-forms2__messages');
		if (messages) {
			messages.innerHTML = '<div class="brz-forms2__message brz-forms2__message--error">' + message + '</div>';
			messages.classList.add('brz-forms2__messages--visible');
		}
		if (field) {
			var item = field.closest('.brz-forms2__item');
			if (item) {
				item.classList.add('brz-forms2__item--error');
			}
			field.focus();
		}
	}

	function validateForm(form) {
		var nameField = fieldByType(form, 'Text');
		var emailField = fieldByType(form, 'Email');
		var phoneField = fieldByType(form, 'Tel');
		var commentsField = fieldByType(form, 'Paragraph');

		if (!nameField || !emailField || !phoneField || !commentsField) {
			return { ok: false, message: MSG.generic, field: null };
		}

		if (!validateName(nameField.value)) {
			return { ok: false, message: MSG.name, field: nameField };
		}
		if (!validateEmail(emailField.value)) {
			return { ok: false, message: MSG.email, field: emailField };
		}
		if (!validatePhone(phoneField.value)) {
			return { ok: false, message: MSG.phone, field: phoneField };
		}
		if (!validateComments(commentsField.value)) {
			return { ok: false, message: MSG.comments, field: commentsField };
		}

		return { ok: true, message: '', field: null };
	}

	function bindForm(form) {
		var formId = form.getAttribute('data-brz-form-id');
		if (!FORM_IDS[formId]) {
			return;
		}

		form.removeAttribute('novalidate');
		form.setAttribute('data-ibvp-contact-form', '1');

		var phoneField = fieldByType(form, 'Tel');
		if (phoneField) {
			phoneField.removeAttribute('pattern');
		}

		form.addEventListener(
			'submit',
			function (event) {
				clearErrors(form);
				var result = validateForm(form);
				if (!result.ok) {
					event.preventDefault();
					event.stopPropagation();
					event.stopImmediatePropagation();
					showError(form, result.message, result.field);
				}
			},
			true
		);

		form.querySelectorAll('.brz-forms2__field').forEach(function (field) {
			field.addEventListener('input', function () {
				var item = field.closest('.brz-forms2__item');
				if (item) {
					item.classList.remove('brz-forms2__item--error');
				}
			});
		});
	}

	function init() {
		document.querySelectorAll('form.brz-form[data-brz-form-id]').forEach(bindForm);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
