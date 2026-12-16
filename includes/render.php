<?php
/**
 * Turns a verse into HTML, the same for the block, the shortcode and the widget.
 *
 * @package RandomScripture
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The translations, as offered in the settings.
 *
 * @return array Code => full name.
 */
function random_scripture_translations() {
	return array(
		'bsb' => 'Berean Standard Bible',
		'kjv' => 'King James Version',
		'web' => 'World English Bible',
	);
}

/**
 * HTML that comes with each verse from the service (the reference link and the credit line), made safe:
 * only links, only https, and only to randomscripture.org. Anything else stays as plain text.
 *
 * @param string $html HTML from a verse file.
 * @return string
 */
function random_scripture_service_html( $html ) {
	$html = wp_kses(
		$html,
		array(
			'a' => array(
				'href'   => true,
				'target' => true,
				'rel'    => true,
			),
		),
		array( 'https' )
	);
	$tags = new WP_HTML_Tag_Processor( $html );
	while ( $tags->next_tag( 'a' ) ) {
		$href = $tags->get_attribute( 'href' );
		if ( ! is_string( $href ) || 0 !== strpos( $href, 'https://randomscripture.org/' ) ) {
			$tags->remove_attribute( 'href' );
			$tags->remove_attribute( 'target' );
			$tags->remove_attribute( 'rel' );
		}
	}
	return $tags->get_updated_html();
}

/**
 * The verse as HTML.
 *
 * @param array $args  mode (today, random or topic), topic (a topic slug) and translation (bsb, kjv or web).
 * @param bool  $block Whether this is the block, which adds the block's wrapper attributes.
 * @return string HTML, or an empty string when no verse can be shown.
 */
function random_scripture_render( $args, $block = false ) {
	$args = wp_parse_args(
		(array) $args,
		array(
			'mode'        => 'today',
			'topic'       => 'hope',
			'translation' => 'bsb',
		)
	);
	foreach ( array( 'mode', 'topic', 'translation' ) as $key ) {
		$args[ $key ] = is_scalar( $args[ $key ] ) ? (string) $args[ $key ] : '';
	}
	$mode         = in_array( $args['mode'], array( 'today', 'random', 'topic' ), true ) ? $args['mode'] : 'today';
	$translations = random_scripture_translations();
	$tr           = isset( $translations[ $args['translation'] ] ) ? $args['translation'] : 'bsb';

	if ( 'topic' === $mode ) {
		$slug  = sanitize_key( $args['topic'] );
		$verse = '' === $slug ? null : random_scripture_topic( $slug );
	} elseif ( 'random' === $mode ) {
		$verse = random_scripture_random();
	} else {
		$verse = random_scripture_today();
	}
	if ( ! random_scripture_valid_verse( $verse ) ) {
		return '';
	}
	// A few verses are left out of the KJV or WEB (later manuscripts); those show in the BSB.
	if ( ! isset( $verse['t'][ $tr ] ) || ! is_string( $verse['t'][ $tr ] ) || '' === $verse['t'][ $tr ] ) {
		$tr = 'bsb';
	}

	$ref    = ( isset( $verse['ref_html'] ) && is_string( $verse['ref_html'] ) ) ? random_scripture_service_html( $verse['ref_html'] ) : esc_html( $verse['ref'] );
	$credit = ( isset( $verse['credit_html'] ) && is_string( $verse['credit_html'] ) ) ? random_scripture_service_html( $verse['credit_html'] ) : '';

	/**
	 * Filters whether the plugin's small stylesheet is loaded. Return false to style the verse in your theme.
	 *
	 * @param bool $load Whether to load it.
	 */
	if ( apply_filters( 'random_scripture_load_css', true ) ) {
		wp_enqueue_style( 'random-scripture' );
	}

	$class      = 'random-scripture random-scripture--' . $mode;
	$attributes = $block ? get_block_wrapper_attributes( array( 'class' => $class ) ) : 'class="' . esc_attr( $class ) . '"';

	$html  = '<div ' . $attributes . '>';
	$html .= '<blockquote class="random-scripture__quote">';
	$html .= '<p class="random-scripture__text">' . esc_html( $verse['t'][ $tr ] ) . '</p>';
	$html .= '<p class="random-scripture__ref">' . $ref . ' <span class="random-scripture__tr" title="' . esc_attr( $translations[ $tr ] ) . '">&middot; ' . esc_html( strtoupper( $tr ) ) . '</span></p>';
	$html .= '</blockquote>';
	if ( '' !== $credit ) {
		$html .= '<p class="random-scripture__credit">' . $credit . '</p>';
	}
	$html .= '</div>';
	return $html;
}
