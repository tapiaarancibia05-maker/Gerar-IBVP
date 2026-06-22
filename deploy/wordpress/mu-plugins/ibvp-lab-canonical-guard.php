<?php
/**
 * Lab EC2: evita redirect_canonical hacia una URL distinta al Host actual.
 * Tras cambiar IP, algunos navegadores cachean 301 antiguos; esto asegura
 * que WordPress no emita Location hacia otra IP si la petición ya llegó bien.
 */
add_filter('redirect_canonical', static function ($redirect_url, $requested_url) {
	if (!is_string($redirect_url) || $redirect_url === '') {
		return $redirect_url;
	}

	$host = isset($_SERVER['HTTP_HOST']) ? strtolower((string) $_SERVER['HTTP_HOST']) : '';
	if ($host === '') {
		return $redirect_url;
	}

	$target_host = strtolower((string) wp_parse_url($redirect_url, PHP_URL_HOST));
	if ($target_host !== '' && $target_host !== $host) {
		return false;
	}

	return $redirect_url;
}, 1, 2);
