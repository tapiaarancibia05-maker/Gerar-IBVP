<?php

/**

 * Plugin Name: IBVP Contact Forms

 * Description: Registra los formularios Brizy de contacto, valida campos y envía correo.

 * Version: 1.2.1

 */



if (!defined('ABSPATH')) {

	exit;

}



final class IBVP_Contact_Forms {

	private const EMAIL_SUBJECT = 'Nuevo contacto desde iglesiabiblicadevalparaiso.org';

	private const DEFAULT_EMAIL_TO = 'iglesiabiblicavalpo@gmail.com';

	private const ASSETS_VERSION = '1.2.1';



	/** @var string[] */

	private const FORM_IDS = [

		'mLdb1yRrcjF0', // Home

		'guYUqsz53s2L', // Quiénes somos

		'bMqnwaRe8URe', // Distintivos

		'vDng_kiS1W1F', // Artículos distintivo

	];



	public static function boot(): void {

		self::load_secrets();

		add_action('init', [self::class, 'ensure_forms_registered'], 25);

		add_action('wp_enqueue_scripts', [self::class, 'enqueue_assets']);

		add_filter('the_content', [self::class, 'localize_form_messages'], 98);

		add_filter('brizy_content', [self::class, 'localize_form_messages'], 98);

		add_filter('brizy_form', [self::class, 'prepare_form'], 10);

		add_filter('brizy_form_submit_data', [self::class, 'validate_submission'], 5, 2);

		add_filter('brizy_form_email_to', [self::class, 'email_to'], 10, 3);

		add_filter('brizy_form_email_subject', [self::class, 'email_subject'], 10, 3);

	}



	private static function load_secrets(): void {

		$secrets = ABSPATH . 'wp-content/mu-plugins/ibvp-smtp-secrets.php';

		if (is_readable($secrets)) {

			require_once $secrets;

		}

	}



	private static function destination_email(): string {

		if (defined('IBVP_CONTACT_EMAIL_TO') && is_string(IBVP_CONTACT_EMAIL_TO) && IBVP_CONTACT_EMAIL_TO !== '') {

			return IBVP_CONTACT_EMAIL_TO;

		}



		return self::DEFAULT_EMAIL_TO;

	}



	public static function enqueue_assets(): void {

		if (!is_singular() && !is_front_page()) {

			return;

		}



		$base = plugin_dir_url(__FILE__) . 'ibvp-site-header/';



		wp_enqueue_style(

			'ibvp-contact-form',

			$base . 'ibvp-contact-form.css',

			[],

			self::ASSETS_VERSION

		);



		wp_enqueue_script(

			'ibvp-contact-form',

			$base . 'ibvp-contact-form.js',

			[],

			self::ASSETS_VERSION,

			true

		);

	}



	public static function localize_form_messages(string $content): string {

		if (strpos($content, 'brz-forms2') === false) {

			return $content;

		}



		$has_contact_form = false;

		foreach (self::FORM_IDS as $form_id) {

			if (strpos($content, 'data-brz-form-id="' . $form_id . '"') !== false) {

				$has_contact_form = true;

				break;

			}

		}



		if (!$has_contact_form) {

			return $content;

		}



		$replacements = [

			'data-brz-empty="Please fill in the required fields"' => 'data-brz-empty="Complete todos los campos obligatorios."',

			'data-brz-translatable-default-empty="Please fill in the required fields"' => 'data-brz-translatable-default-empty="Complete todos los campos obligatorios."',

			'data-brz-translatable-default-invalid="Please check your entry and try again"' => 'data-brz-translatable-default-invalid="Revise los datos ingresados e intente nuevamente."',

			'data-brz-translatable-default-invalid-email="Please enter a valid email address (e.g., name@example.com)"' => 'data-brz-translatable-default-invalid-email="Ingrese un correo electrónico válido."',

			'novalidate=""' => '',

			' novalidate' => '',

		];



		$content = str_replace(array_keys($replacements), array_values($replacements), $content);

		// Brizy Tel: pattern inválido en navegadores modernos (guion en clase de caracteres).
		$content = preg_replace(
			'/\s*pattern="(?:%5B)?\[0-9\(\)#&\*\+\-=?\.\](?:%5D)?\+?"/i',
			'',
			$content
		) ?? $content;

		$content = preg_replace(
			'/\s*pattern="%5B0-9\(\)#&(?:amp;)?\*\+-=?\.\]%5D\+"/i',
			'',
			$content
		) ?? $content;

		return $content;

	}



	public static function ensure_forms_registered(): void {

		if (!class_exists('Brizy_Editor_Forms_FormManager')

			|| !class_exists('Brizy_Editor_Forms_Form')

			|| !class_exists('Brizy_Editor_Project')) {

			return;

		}



		$manager = new Brizy_Editor_Forms_FormManager(Brizy_Editor_Project::get());

		$changed = false;



		foreach (self::FORM_IDS as $form_id) {

			$existing = $manager->getForm($form_id);

			if ($existing !== null && self::form_has_valid_integration($existing)) {

				continue;

			}



			if ($existing !== null) {

				$manager->deleteFormById($form_id);

			}



			$form = Brizy_Editor_Forms_Form::createFromSerializedData(self::form_config($form_id));

			$manager->addForm($form);

			$changed = true;

		}



		if ($changed) {

			error_log('IBVP: formularios de contacto registrados en proyecto Brizy.');

		}

	}



	public static function prepare_form($form) {

		if (!$form || !method_exists($form, 'getIntegrations')) {

			return $form;

		}



		if (!self::is_contact_form($form)) {

			return $form;

		}



		$integrations = $form->getIntegrations();

		if (count($integrations) === 0) {

			return $form;

		}



		foreach ($integrations as $integration) {

			if (!is_a($integration, 'Brizy_Editor_Forms_WordpressIntegration')) {

				continue;

			}



			$integration->setCompleted(true);

			$integration->setEmailTo(self::destination_email());



			if (!$integration->getSubject()) {

				$integration->setSubject(self::EMAIL_SUBJECT);

			}

		}



		return $form;

	}



	public static function validate_submission($fields, $form) {

		if (!$form || !self::is_contact_form($form)) {

			return $fields;

		}



		$values = self::extract_field_values($fields);

		$error = self::validation_error($values);

		if ($error !== null) {

			throw new Exception($error);

		}



		return $fields;

	}



	public static function email_to($email_to, $fields, $form) {

		if ($form && self::is_contact_form($form)) {

			return self::destination_email();

		}



		return $email_to;

	}



	public static function email_subject($subject, $fields, $form) {

		if ($form && self::is_contact_form($form)) {

			return self::EMAIL_SUBJECT;

		}



		if (!is_string($subject) || trim($subject) === '') {

			return self::EMAIL_SUBJECT;

		}



		return $subject;

	}



	private static function is_contact_form($form): bool {

		if (!method_exists($form, 'getId')) {

			return false;

		}



		return in_array($form->getId(), self::FORM_IDS, true);

	}



	/**

	 * @param array<int, object> $fields

	 * @return array<string, string>

	 */

	private static function extract_field_values($fields): array {

		$values = [

			'name' => '',

			'email' => '',

			'phone' => '',

			'comments' => '',

		];



		foreach ((array) $fields as $field) {

			if (is_array($field)) {

				$field = (object) $field;

			}



			if (!is_object($field)) {

				continue;

			}



			$label = isset($field->label) ? self::normalize_label((string) $field->label) : '';

			$value = isset($field->value) ? trim((string) $field->value) : '';

			$type = isset($field->type) ? (string) $field->type : '';



			if ($type === 'Email' || $label === 'correo electronico') {

				$values['email'] = $value;

			} elseif ($type === 'Tel' || $label === 'telefono o celular') {

				$values['phone'] = $value;

			} elseif ($type === 'Paragraph' || $label === 'comentarios') {

				$values['comments'] = $value;

			} elseif ($type === 'Text' || $label === 'nombre y apellido') {

				$values['name'] = $value;

			}

		}



		return $values;

	}



	private static function normalize_label(string $label): string {

		// stripslashes() sobre JSON escapa \u00f3 → u00f3 y rompe remove_accents().

		$label = preg_replace_callback(

			'/u([0-9a-f]{4})/i',

			static function (array $matches): string {

				return mb_chr((int) hexdec($matches[1]), 'UTF-8');

			},

			$label

		) ?? $label;



		$label = remove_accents($label);

		$label = strtolower(trim($label));



		return preg_replace('/\s+/', ' ', $label) ?? $label;

	}



	/**

	 * @param array<string, string> $values

	 */

	private static function validation_error(array $values): ?string {

		if (!self::is_valid_name($values['name'])) {

			return 'Ingrese su nombre y apellido (mínimo nombre y apellido).';

		}



		if (!self::is_valid_email($values['email'])) {

			return 'Ingrese un correo electrónico válido.';

		}



		if (!self::is_valid_phone($values['phone'])) {

			return 'Ingrese un teléfono o celular válido (mínimo 8 dígitos).';

		}



		if (!self::is_valid_comments($values['comments'])) {

			return 'Escriba sus comentarios (mínimo 15 caracteres).';

		}



		return null;

	}



	private static function is_valid_name(string $value): bool {

		$value = trim(preg_replace('/\s+/u', ' ', $value) ?? '');

		if (strlen($value) < 5) {

			return false;

		}



		if (!preg_match('/[A-Za-zÁÉÍÓÚáéíóúÑñ]/u', $value)) {

			return false;

		}



		$parts = preg_split('/\s+/u', $value) ?: [];

		if (count($parts) < 2) {

			return false;

		}



		foreach ($parts as $part) {

			if (strlen($part) < 2 || !preg_match('/[A-Za-zÁÉÍÓÚáéíóúÑñ]/u', $part)) {

				return false;

			}

		}



		return true;

	}



	private static function is_valid_email(string $value): bool {

		$value = trim($value);



		return $value !== '' && (bool) filter_var($value, FILTER_VALIDATE_EMAIL);

	}



	private static function is_valid_phone(string $value): bool {

		$digits = preg_replace('/\D+/', '', $value) ?? '';



		return strlen($digits) >= 8 && strlen($digits) <= 15;

	}



	private static function is_valid_comments(string $value): bool {

		$value = trim($value);

		if (strlen($value) < 15) {

			return false;

		}



		return !preg_match('/^(.)\1+$/u', $value);

	}



	private static function form_has_valid_integration($form): bool {

		if (!method_exists($form, 'getIntegrations')) {

			return false;

		}



		foreach ($form->getIntegrations() as $integration) {

			if (!is_a($integration, 'Brizy_Editor_Forms_WordpressIntegration')) {

				continue;

			}



			if ($integration->isCompleted() && $integration->getEmailTo() === self::destination_email()) {

				return true;

			}

		}



		return false;

	}



	private static function form_config(string $form_id): array {

		return [

			'id' => $form_id,

			'hasEmailTemplate' => false,

			'emailTemplate' => null,

			'integrations' => [

				[

					'id' => 'wordpress',

					'completed' => true,

					'emailTo' => self::destination_email(),

					'subject' => self::EMAIL_SUBJECT,

					'fromEmail' => null,

					'fromName' => null,

					'replayTo' => null,

					'cc' => null,

					'bcc' => null,

					'metaData' => null,

				],

			],

		];

	}

}



IBVP_Contact_Forms::boot();

