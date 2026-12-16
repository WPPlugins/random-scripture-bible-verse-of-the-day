<?php
/**
 * Gets the verse files from randomscripture.org and keeps copies.
 *
 * Every file is cached in a transient: the verse of the day until midnight in the site's time zone, a topic's
 * verses and the index for a day, the random verse for an hour. The last copy that worked is kept as well
 * (in one option, not autoloaded) and shown while the service can't be reached. After a failed request, that
 * kind of verse isn't asked for again for ten minutes, so an unreachable service can't slow down page views.
 *
 * @package RandomScripture
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Where the verse files are.
 *
 * @return string Base URL, ending in a slash.
 */
function random_scripture_data_url() {
	/**
	 * Filters the address of the Random Scripture verse files, for example to test against a copy.
	 *
	 * @param string $url Base URL, ending in a slash.
	 */
	return trailingslashit( (string) apply_filters( 'random_scripture_data_url', 'https://randomscripture.org/data/widget/v1/' ) );
}

/**
 * Fetches one JSON file.
 *
 * @param string $path File path under the data URL, for example "day/2027-01-01.json".
 * @return array|int The decoded file, or the HTTP status code (0 when there was no answer or it wasn't JSON).
 */
function random_scripture_fetch( $path ) {
	$response = wp_safe_remote_get(
		random_scripture_data_url() . $path,
		array(
			'timeout'     => 3,
			'redirection' => 2,
			'user-agent'  => 'RandomScripture-WordPress/' . RANDOM_SCRIPTURE_VERSION,
			'headers'     => array( 'Accept' => 'application/json' ),
		)
	);
	if ( is_wp_error( $response ) ) {
		return 0;
	}
	$code = (int) wp_remote_retrieve_response_code( $response );
	if ( 200 !== $code ) {
		return $code;
	}
	$data = json_decode( wp_remote_retrieve_body( $response ), true );
	return is_array( $data ) ? $data : 0;
}

/**
 * Whether a verse has what the plugin shows: a reference and the BSB text.
 *
 * @param mixed $verse A verse from a verse file.
 * @return bool
 */
function random_scripture_valid_verse( $verse ) {
	return is_array( $verse )
		&& isset( $verse['ref'], $verse['t'] )
		&& is_string( $verse['ref'] )
		&& is_array( $verse['t'] )
		&& isset( $verse['t']['bsb'] )
		&& is_string( $verse['t']['bsb'] )
		&& '' !== $verse['t']['bsb'];
}

/**
 * The last copy that worked.
 *
 * @param string $slot Which kind: "today", "random", "index" or "topic-<slug>".
 * @return array|null
 */
function random_scripture_last( $slot ) {
	$last = get_option( 'random_scripture_last' );
	return ( is_array( $last ) && isset( $last[ $slot ] ) && is_array( $last[ $slot ] ) ) ? $last[ $slot ] : null;
}

/**
 * Keeps a copy that worked. Called only after a download, so about once an hour for the random verse and once a
 * day for the others.
 *
 * @param string $slot Which kind, as for random_scripture_last().
 * @param array  $data What to keep.
 */
function random_scripture_remember( $slot, $data ) {
	$last = get_option( 'random_scripture_last' );
	if ( ! is_array( $last ) ) {
		$last = array();
	}
	$last[ $slot ] = $data;
	update_option( 'random_scripture_last', $last, false );
}

/**
 * Whether a request for this kind of verse failed in the last ten minutes.
 *
 * @param string $slot Which kind, as for random_scripture_last().
 * @return bool
 */
function random_scripture_waiting( $slot ) {
	return (bool) get_transient( 'random_scripture_wait_' . $slot );
}

/**
 * Notes a failed request, so the next ten minutes use the kept copy instead of asking again.
 *
 * @param string $slot Which kind, as for random_scripture_last().
 */
function random_scripture_wait( $slot ) {
	set_transient( 'random_scripture_wait_' . $slot, 1, 10 * MINUTE_IN_SECONDS );
}

/**
 * Seconds until the next midnight in the site's time zone (Settings > General).
 *
 * @return int
 */
function random_scripture_seconds_to_midnight() {
	$now      = new DateTimeImmutable( 'now', wp_timezone() );
	$midnight = new DateTimeImmutable( 'tomorrow', wp_timezone() );
	return max( MINUTE_IN_SECONDS, $midnight->getTimestamp() - $now->getTimestamp() );
}

/**
 * Today's date in the site's time zone as a day count, so a topic's verse changes once a day.
 *
 * @return int
 */
function random_scripture_day_number() {
	$today = new DateTimeImmutable( 'today', wp_timezone() );
	return intdiv( $today->getTimestamp() + $today->getOffset(), DAY_IN_SECONDS );
}

/**
 * The verse of the day for the site's own date.
 *
 * @return array|null
 */
function random_scripture_today() {
	$today  = wp_date( 'Y-m-d' );
	$cached = get_transient( 'random_scripture_day' );
	if ( is_array( $cached ) && isset( $cached['day'], $cached['verse'] ) && $today === $cached['day'] && random_scripture_valid_verse( $cached['verse'] ) ) {
		return $cached['verse'];
	}
	if ( random_scripture_waiting( 'today' ) ) {
		return random_scripture_last( 'today' );
	}
	$verse = random_scripture_fetch( 'day/' . $today . '.json' );
	if ( 404 === $verse ) {
		// A date the schedule doesn't reach yet (a clock far off): the last day there is.
		$verse = random_scripture_fetch( 'day/latest.json' );
	}
	if ( ! random_scripture_valid_verse( $verse ) ) {
		random_scripture_wait( 'today' );
		return random_scripture_last( 'today' );
	}
	set_transient(
		'random_scripture_day',
		array(
			'day'   => $today,
			'verse' => $verse,
		),
		random_scripture_seconds_to_midnight()
	);
	random_scripture_remember( 'today', $verse );
	return $verse;
}

/**
 * The index: how many random verses there are and which topics.
 *
 * @return array|null
 */
function random_scripture_index() {
	$cached = get_transient( 'random_scripture_index' );
	if ( is_array( $cached ) ) {
		return $cached;
	}
	if ( random_scripture_waiting( 'index' ) ) {
		return random_scripture_last( 'index' );
	}
	$index = random_scripture_fetch( 'index.json' );
	if ( ! is_array( $index ) || ! isset( $index['version'] ) ) {
		random_scripture_wait( 'index' );
		return random_scripture_last( 'index' );
	}
	set_transient( 'random_scripture_index', $index, DAY_IN_SECONDS );
	random_scripture_remember( 'index', $index );
	return $index;
}

/**
 * A random verse. It changes about once an hour (pages are often cached anyway).
 *
 * @return array|null
 */
function random_scripture_random() {
	$cached = get_transient( 'random_scripture_random' );
	if ( random_scripture_valid_verse( $cached ) ) {
		return $cached;
	}
	if ( random_scripture_waiting( 'random' ) ) {
		return random_scripture_last( 'random' );
	}
	$index = random_scripture_index();
	$count = ( is_array( $index ) && isset( $index['random'] ) ) ? (int) $index['random'] : 0;
	$verse = $count > 0 ? random_scripture_fetch( 'r/' . wp_rand( 0, $count - 1 ) . '.json' ) : 0;
	if ( ! random_scripture_valid_verse( $verse ) ) {
		random_scripture_wait( 'random' );
		return random_scripture_last( 'random' );
	}
	set_transient( 'random_scripture_random', $verse, HOUR_IN_SECONDS );
	random_scripture_remember( 'random', $verse );
	return $verse;
}

/**
 * Whether a topic file has at least one verse the plugin can show.
 *
 * @param mixed $file A topic file.
 * @return bool
 */
function random_scripture_valid_topic( $file ) {
	return is_array( $file )
		&& isset( $file['v'] )
		&& is_array( $file['v'] )
		&& array() !== array_filter( $file['v'], 'random_scripture_valid_verse' );
}

/**
 * Today's verse from a topic: the topic's verses in turn, one a day.
 *
 * @param string $slug Topic, for example "hope".
 * @return array|null
 */
function random_scripture_topic( $slug ) {
	$slot  = 'topic-' . $slug;
	$fresh = false;
	$file  = get_transient( 'random_scripture_' . $slot );
	if ( ! random_scripture_valid_topic( $file ) ) {
		if ( random_scripture_waiting( $slot ) ) {
			return random_scripture_last( $slot );
		}
		$file = random_scripture_fetch( 'topic/' . $slug . '.json' );
		if ( ! random_scripture_valid_topic( $file ) ) {
			random_scripture_wait( $slot );
			return random_scripture_last( $slot );
		}
		set_transient( 'random_scripture_' . $slot, $file, DAY_IN_SECONDS );
		$fresh = true;
	}
	$verses = array_values( array_filter( $file['v'], 'random_scripture_valid_verse' ) );
	$verse  = $verses[ random_scripture_day_number() % count( $verses ) ];
	if ( isset( $file['credit_html'] ) && is_string( $file['credit_html'] ) ) {
		$verse['credit_html'] = $file['credit_html'];
	}
	if ( $fresh ) {
		random_scripture_remember( $slot, $verse );
	}
	return $verse;
}

/**
 * The topics there are, slug => name, for the block and widget settings.
 *
 * @return array
 */
function random_scripture_topics() {
	$index  = random_scripture_index();
	$topics = array();
	if ( is_array( $index ) && isset( $index['topics'] ) && is_array( $index['topics'] ) ) {
		foreach ( $index['topics'] as $slug => $topic ) {
			if ( is_string( $slug ) && preg_match( '/^[a-z0-9-]+$/', $slug ) && is_array( $topic ) && isset( $topic['name'] ) && is_string( $topic['name'] ) ) {
				$topics[ $slug ] = $topic['name'];
			}
		}
	}
	return $topics ? $topics : random_scripture_default_topics();
}

/**
 * The topics as of version 1.0.0, for when the index can't be fetched.
 *
 * @return array
 */
function random_scripture_default_topics() {
	return array(
		'love'           => 'Love',
		'strength'       => 'Strength',
		'encouragement'  => 'Encouragement',
		'anxiety'        => 'Anxiety',
		'comfort'        => 'Comfort',
		'hope'           => 'Hope',
		'peace'          => 'Peace',
		'healing'        => 'Healing',
		'forgiveness'    => 'Forgiveness',
		'grief'          => 'Grief',
		'faith'          => 'Faith',
		'fear'           => 'Fear',
		'gratitude'      => 'Gratitude',
		'depression'     => 'Depression',
		'stress'         => 'Stress',
		'loneliness'     => 'Loneliness',
		'joy'            => 'Joy',
		'christmas'      => 'Christmas',
		'new-year'       => 'New Year',
		'valentines-day' => "Valentine's Day",
		'lent'           => 'Lent',
		'easter'         => 'Easter',
	);
}
