<?php
/**
 * The block's output, made on the server.
 *
 * @package RandomScripture
 *
 * @var array $attributes The block's settings.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

echo wp_kses_post( random_scripture_render( $attributes, true ) );
