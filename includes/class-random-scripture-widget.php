<?php
/**
 * The classic widget, for themes with widget areas.
 *
 * @package RandomScripture
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Shows a verse in a widget area.
 */
class Random_Scripture_Widget extends WP_Widget {

	/**
	 * Sets up the widget.
	 */
	public function __construct() {
		parent::__construct(
			'random_scripture',
			__( 'Bible Verse (Random Scripture)', 'random-scripture-bible-verse-of-the-day' ),
			array(
				'description'                 => __( 'The verse of the day, a random Bible verse, or a verse on a topic.', 'random-scripture-bible-verse-of-the-day' ),
				'customize_selective_refresh' => true,
				'show_instance_in_rest'       => true,
			)
		);
	}

	/**
	 * The settings a new widget starts with.
	 *
	 * @return array
	 */
	private function defaults() {
		return array(
			'title'       => '',
			'mode'        => 'today',
			'topic'       => 'hope',
			'translation' => 'bsb',
		);
	}

	/**
	 * Shows the widget.
	 *
	 * @param array $args     Widget area markup.
	 * @param array $instance Settings.
	 */
	public function widget( $args, $instance ) {
		$instance = wp_parse_args( (array) $instance, $this->defaults() );
		$verse    = random_scripture_render( $instance );
		if ( '' === $verse ) {
			return;
		}
		/** This filter is documented in wp-includes/widgets/class-wp-widget-pages.php */
		$title = apply_filters( 'widget_title', $instance['title'], $instance, $this->id_base );

		echo wp_kses_post( $args['before_widget'] );
		if ( '' !== (string) $title ) {
			echo wp_kses_post( $args['before_title'] . esc_html( $title ) . $args['after_title'] );
		}
		echo wp_kses_post( $verse );
		echo wp_kses_post( $args['after_widget'] );
	}

	/**
	 * The settings form.
	 *
	 * @param array $instance Settings.
	 * @return string
	 */
	public function form( $instance ) {
		$instance = wp_parse_args( (array) $instance, $this->defaults() );
		$modes    = array(
			'today'  => __( 'Verse of the day', 'random-scripture-bible-verse-of-the-day' ),
			'random' => __( 'A random verse (changes about every hour)', 'random-scripture-bible-verse-of-the-day' ),
			'topic'  => __( 'A verse on a topic (changes every day)', 'random-scripture-bible-verse-of-the-day' ),
		);
		?>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title:', 'random-scripture-bible-verse-of-the-day' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $instance['title'] ); ?>">
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'mode' ) ); ?>"><?php esc_html_e( 'Show:', 'random-scripture-bible-verse-of-the-day' ); ?></label>
			<select class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'mode' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'mode' ) ); ?>">
				<?php foreach ( $modes as $value => $label ) : ?>
					<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $instance['mode'], $value ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'topic' ) ); ?>"><?php esc_html_e( 'Topic (when showing a verse on a topic):', 'random-scripture-bible-verse-of-the-day' ); ?></label>
			<select class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'topic' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'topic' ) ); ?>">
				<?php foreach ( random_scripture_topics() as $value => $label ) : ?>
					<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $instance['topic'], $value ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'translation' ) ); ?>"><?php esc_html_e( 'Translation:', 'random-scripture-bible-verse-of-the-day' ); ?></label>
			<select class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'translation' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'translation' ) ); ?>">
				<?php foreach ( random_scripture_translations() as $value => $label ) : ?>
					<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $instance['translation'], $value ); ?>><?php echo esc_html( $label . ' (' . strtoupper( $value ) . ')' ); ?></option>
				<?php endforeach; ?>
			</select>
		</p>
		<?php
		return '';
	}

	/**
	 * Saves the settings.
	 *
	 * @param array $new_instance New settings.
	 * @param array $old_instance Previous settings.
	 * @return array
	 */
	public function update( $new_instance, $old_instance ) {
		$new_instance = (array) $new_instance;
		$instance     = $this->defaults();
		if ( isset( $new_instance['title'] ) && is_string( $new_instance['title'] ) ) {
			$instance['title'] = sanitize_text_field( $new_instance['title'] );
		}
		if ( isset( $new_instance['mode'] ) && in_array( $new_instance['mode'], array( 'today', 'random', 'topic' ), true ) ) {
			$instance['mode'] = $new_instance['mode'];
		}
		if ( isset( $new_instance['topic'] ) && is_string( $new_instance['topic'] ) && '' !== sanitize_key( $new_instance['topic'] ) ) {
			$instance['topic'] = sanitize_key( $new_instance['topic'] );
		}
		if ( isset( $new_instance['translation'] ) && is_string( $new_instance['translation'] ) && array_key_exists( $new_instance['translation'], random_scripture_translations() ) ) {
			$instance['translation'] = $new_instance['translation'];
		}
		return $instance;
	}
}
