<?php
require '/var/www/html/wp-load.php';
global $wpdb;

echo "siteurl=" . get_option('siteurl') . "\n";
echo "admin_email=" . get_option('admin_email') . "\n";

$plugins = get_option('active_plugins');
$mail = [];
foreach ((array)$plugins as $p) {
	if (stripos($p, 'mail') !== false || stripos($p, 'smtp') !== false) {
		$mail[] = $p;
	}
}
echo "mail_plugins=" . (count($mail) ? implode(',', $mail) : 'none') . "\n";
echo "wp_mail_smtp=" . (file_exists(ABSPATH . 'wp-content/plugins/wp-mail-smtp/wp_mail_smtp.php') ? 'installed' : 'no') . "\n";
echo "ibvp_smtp_secrets=" . (is_readable(ABSPATH . 'wp-content/mu-plugins/ibvp-smtp-secrets.php') ? 'yes' : 'no') . "\n";

$project = Brizy_Editor_Project::get();
$raw = get_post_meta($project->getWpPostId(), 'brizy-project', true);
if (is_array($raw) && !empty($raw['forms'])) {
	echo "forms_count=" . count($raw['forms']) . "\n";
	foreach ($raw['forms'] as $id => $form) {
		$email = 'n/a';
		foreach ((array)($form['integrations'] ?? []) as $int) {
			if (!empty($int['emailTo'])) {
				$email = $int['emailTo'];
			}
		}
		echo "  form $id emailTo=$email completed=" . json_encode($form['integrations'][0]['completed'] ?? null) . "\n";
	}
} else {
	echo "forms_count=0\n";
}

$form = null;
if (class_exists('Brizy_Editor_Forms_FormManager')) {
	$manager = new Brizy_Editor_Forms_FormManager($project);
	$form = $manager->getForm('bMqnwaRe8URe');
}
if ($form) {
	echo "form_bMqnwaRe8URe=found integrations=" . count($form->getIntegrations()) . "\n";
	foreach ($form->getIntegrations() as $integration) {
		if (method_exists($integration, 'getEmailTo')) {
			echo "  emailTo=" . $integration->getEmailTo() . " completed=" . json_encode($integration->isCompleted()) . "\n";
		}
	}
} else {
	echo "form_bMqnwaRe8URe=missing\n";
}
