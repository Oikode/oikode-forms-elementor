<?php
/**
 * Autoloader: Oikode\FormsElementor\<Name> -> includes/class-okfe-<name>.php
 * Oikode\FormsElementor\Widgets\<Name> -> includes/widgets/class-okfe-<name>.php
 *
 * @package Oikode\FormsElementor
 */

defined( 'ABSPATH' ) || exit;

spl_autoload_register( function ( string $class ) {
	$prefix = 'Oikode\\FormsElementor\\';
	if ( strpos( $class, $prefix ) !== 0 ) {
		return;
	}

	$relative = substr( $class, strlen( $prefix ) );
	$parts    = explode( '\\', $relative );
	$name     = array_pop( $parts );

	$base = OKFE_DIR . 'includes/';
	if ( $parts ) {
		$base .= strtolower( implode( '/', $parts ) ) . '/';
	}

	$kebab = strtolower( (string) preg_replace( '/(?<!^)[A-Z]/', '-$0', $name ) );
	$kebab = str_replace( '_', '-', $kebab );

	$file = $base . 'class-okfe-' . $kebab . '.php';
	if ( is_readable( $file ) ) {
		require_once $file;
	}
} );
