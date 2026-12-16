<?php
/**
 * Plugin Name:       Random Scripture – Bible Verse of the Day
 * Plugin URI:        https://randomscripture.org/bible-verse-widget/
 * Description:       Show the Bible verse of the day, a random verse, or a verse on a topic from Random Scripture, in the BSB, KJV or WEB. Add it with a block, a shortcode or a widget.
 * Version:           1.0.0
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Author:            Random Scripture
 * Author URI:        https://randomscripture.org/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       random-scripture-bible-verse-of-the-day
 *
 * @package RandomScripture
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'RANDOM_SCRIPTURE_VERSION', '1.0.0' );
define( 'RANDOM_SCRIPTURE_FILE', __FILE__ );
define( 'RANDOM_SCRIPTURE_DIR', plugin_dir_path( __FILE__ ) );

require_once RANDOM_SCRIPTURE_DIR . 'includes/data.php';
require_once RANDOM_SCRIPTURE_DIR . 'includes/render.php';
require_once RANDOM_SCRIPTURE_DIR . 'includes/class-random-scripture-widget.php';

/**
 * Registers the stylesheet, the block and the shortcode.
 */
function random_scripture_init() {
	wp_register_style(
		'random-scripture',
		plugins_url( 'assets/random-scripture.css', RANDOM_SCRIPTURE_FILE ),
		array(),
		RANDOM_SCRIPTURE_VERSION
	);
	register_block_type( RANDOM_SCRIPTURE_DIR . 'block' );
	add_shortcode( 'random_scripture', 'random_scripture_shortcode' );
}
add_action( 'init', 'random_scripture_init' );

/**
 * Registers the classic widget.
 */
function random_scripture_register_widget() {
	register_widget( 'Random_Scripture_Widget' );
}
add_action( 'widgets_init', 'random_scripture_register_widget' );

/**
 * The shortcode: [random_scripture mode="today|random|topic" topic="hope" translation="bsb|kjv|web"].
 *
 * @param array|string $atts Shortcode attributes.
 * @return string The verse as HTML, or an empty string when no verse can be shown.
 */
function random_scripture_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'mode'        => 'today',
			'topic'       => 'hope',
			'translation' => 'bsb',
		),
		$atts,
		'random_scripture'
	);
	return random_scripture_render( $atts );
}

/**
 * Gives the block's settings panel the list of topics.
 */
function random_scripture_editor_data() {
	$topics = array();
	foreach ( random_scripture_topics() as $slug => $name ) {
		$topics[] = array(
			'value' => $slug,
			'label' => $name,
		);
	}
	wp_add_inline_script(
		generate_block_asset_handle( 'random-scripture/verse', 'editorScript' ),
		'window.randomScriptureEditor = ' . wp_json_encode( array( 'topics' => $topics ) ) . ';',
		'before'
	);
}
add_action( 'enqueue_block_editor_assets', 'random_scripture_editor_data' );
