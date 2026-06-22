<?php
require '/var/www/html/wp-load.php';
global $wpdb;

$rows = $wpdb->get_results("SELECT post_id, meta_value FROM {$wpdb->postmeta} WHERE meta_key='brizy-project' AND meta_value LIKE '%bMqnwaRe8URe%'");
echo 'rows with bMqnwaRe8URe in project meta: ' . count($rows) . "\n";
foreach ($rows as $r) {
	$data = maybe_unserialize($r->meta_value);
	echo "post {$r->post_id}\n";
	if (is_array($data) && !empty($data['forms']['bMqnwaRe8URe'])) {
		echo json_encode($data['forms']['bMqnwaRe8URe'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
	}
}

// all forms in latest project
$project = Brizy_Editor_Project::get();
echo "\nactive project id=" . $project->getWpPostId() . " uid=" . $project->getId() . "\n";

// check wp mail config
echo "admin_email=" . get_option('admin_email') . "\n";
if (defined('SMTP_HOST') || file_exists(ABSPATH . 'wp-content/plugins/wp-mail-smtp/wp_mail_smtp.php')) {
	echo "wp-mail-smtp likely installed\n";
}
$plugins = get_option('active_plugins');
foreach ((array)$plugins as $p) {
	if (stripos($p, 'mail') !== false || stripos($p, 'smtp') !== false) echo "mail plugin: $p\n";
}
