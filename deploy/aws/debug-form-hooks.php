<?php
require '/var/www/html/wp-load.php';

global $wp_filter;
if (isset($wp_filter['brizy_form_submit_data'])) {
	foreach ($wp_filter['brizy_form_submit_data']->callbacks as $prio => $cbs) {
		foreach ($cbs as $cb) {
			$name = 'unknown';
			if (is_array($cb['function'])) {
				$name = (is_object($cb['function'][0]) ? get_class($cb['function'][0]) : $cb['function'][0]) . '::' . $cb['function'][1];
			} elseif (is_string($cb['function'])) {
				$name = $cb['function'];
			}
			echo "prio=$prio $name\n";
		}
	}
}
