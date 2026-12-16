<?php
/**
 * Removes what the plugin stored: the kept copies and the cached verse files.
 *
 * @package RandomScripture
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

$random_scripture_last   = get_option( 'random_scripture_last' );
$random_scripture_topics = array( 'love', 'strength', 'encouragement', 'anxiety', 'comfort', 'hope', 'peace', 'healing', 'forgiveness', 'grief', 'faith', 'fear', 'gratitude', 'depression', 'stress', 'loneliness', 'joy', 'christmas', 'new-year', 'valentines-day', 'lent', 'easter' );
if ( is_array( $random_scripture_last ) && isset( $random_scripture_last['index']['topics'] ) && is_array( $random_scripture_last['index']['topics'] ) ) {
	$random_scripture_topics = array_unique( array_merge( $random_scripture_topics, array_map( 'strval', array_keys( $random_scripture_last['index']['topics'] ) ) ) );
}

foreach ( array( 'today', 'random', 'index' ) as $random_scripture_slot ) {
	delete_transient( 'random_scripture_wait_' . $random_scripture_slot );
}
foreach ( $random_scripture_topics as $random_scripture_slug ) {
	delete_transient( 'random_scripture_topic-' . $random_scripture_slug );
	delete_transient( 'random_scripture_wait_topic-' . $random_scripture_slug );
}
delete_transient( 'random_scripture_day' );
delete_transient( 'random_scripture_random' );
delete_transient( 'random_scripture_index' );
delete_option( 'random_scripture_last' );
delete_option( 'widget_random_scripture' );

// Take this widget's instances out of the widget areas (keep every other widget).
$random_scripture_sidebars = get_option( 'sidebars_widgets' );
if ( is_array( $random_scripture_sidebars ) ) {
	foreach ( $random_scripture_sidebars as $random_scripture_area => $random_scripture_widgets ) {
		if ( is_array( $random_scripture_widgets ) ) {
			$random_scripture_sidebars[ $random_scripture_area ] = array_values(
				array_filter(
					$random_scripture_widgets,
					static function ( $random_scripture_widget ) {
						return 0 !== strpos( (string) $random_scripture_widget, 'random_scripture-' );
					}
				)
			);
		}
	}
	update_option( 'sidebars_widgets', $random_scripture_sidebars );
}
