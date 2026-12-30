<?php
/**
 * Plugin Name:       KQ Events Manager
 * Description:       Adds an Event post type and a shortcode that lists upcoming events.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Author:            Dawood Mehmood
 * License:           GPL-2.0-or-later
 * Text Domain:       kq-events-manager
 *
 * @package KQ_Events_Manager
 */

// Stop if this file is opened directly instead of being loaded by WordPress.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the Event post type.
 *
 * This lives in a plugin, not the theme, so events stay in the admin
 * when the theme is changed.
 */
function kq_events_register_post_type() {
	$labels = array(
		'name'               => __( 'Events', 'kq-events-manager' ),
		'singular_name'      => __( 'Event', 'kq-events-manager' ),
		'add_new_item'       => __( 'Add New Event', 'kq-events-manager' ),
		'edit_item'          => __( 'Edit Event', 'kq-events-manager' ),
		'new_item'           => __( 'New Event', 'kq-events-manager' ),
		'view_item'          => __( 'View Event', 'kq-events-manager' ),
		'all_items'          => __( 'All Events', 'kq-events-manager' ),
		'search_items'       => __( 'Search Events', 'kq-events-manager' ),
		'not_found'          => __( 'No events found.', 'kq-events-manager' ),
		'not_found_in_trash' => __( 'No events found in Trash.', 'kq-events-manager' ),
	);

	$args = array(
		'labels'       => $labels,
		'public'       => true,
		'has_archive'  => false, // The Events page does this job.
		'show_in_rest' => false, // Use the classic edit screen, so the date field can be required.
		'menu_icon'    => 'dashicons-calendar-alt',
		'supports'     => array( 'title', 'editor', 'thumbnail' ),
		'rewrite'      => array( 'slug' => 'event' ), // "events" is the page's own address.
	);

	register_post_type( 'event', $args );
}
add_action( 'init', 'kq_events_register_post_type' );

/**
 * On activation, register the post type and rebuild the permalinks,
 * so links to single events work straight away.
 */
function kq_events_activate() {
	kq_events_register_post_type();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'kq_events_activate' );

/**
 * On deactivation, remove the event links from the permalinks.
 * The events themselves stay in the database.
 */
function kq_events_deactivate() {
	unregister_post_type( 'event' );
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'kq_events_deactivate' );

/**
 * Add the "Event details" box to the event edit screen.
 */
function kq_events_add_meta_box() {
	add_meta_box(
		'kq_event_details',
		__( 'Event details', 'kq-events-manager' ),
		'kq_events_render_meta_box',
		'event',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes_event', 'kq_events_add_meta_box' );

/**
 * Print the date and location fields.
 *
 * @param WP_Post $post The event being edited.
 */
function kq_events_render_meta_box( $post ) {
	$date     = get_post_meta( $post->ID, '_kq_event_date', true );
	$location = get_post_meta( $post->ID, '_kq_event_location', true );

	// Hidden security token, checked again when the form is saved.
	wp_nonce_field( 'kq_events_save', 'kq_events_nonce' );
	?>
	<p>
		<label for="kq_event_date"><strong><?php esc_html_e( 'Event date (required)', 'kq-events-manager' ); ?></strong></label><br>
		<input type="date" id="kq_event_date" name="kq_event_date" value="<?php echo esc_attr( $date ); ?>" required>
	</p>
	<p>
		<label for="kq_event_location"><strong><?php esc_html_e( 'Location', 'kq-events-manager' ); ?></strong></label><br>
		<input type="text" id="kq_event_location" name="kq_event_location" value="<?php echo esc_attr( $location ); ?>" class="regular-text">
	</p>
	<?php
}

/**
 * Check that the form was really sent from our edit screen.
 *
 * @return bool True when the security token is valid.
 */
function kq_events_nonce_is_valid() {
	return isset( $_POST['kq_events_nonce'] )
		&& wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['kq_events_nonce'] ) ), 'kq_events_save' );
}

/**
 * Get the submitted date, but only if it is a real date.
 *
 * Call this only after kq_events_nonce_is_valid().
 *
 * @return string Date as YYYY-MM-DD, or an empty string if it is missing or wrong.
 */
function kq_events_get_submitted_date() {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Checked by the calling function.
	$value = isset( $_POST['kq_event_date'] ) ? sanitize_text_field( wp_unslash( $_POST['kq_event_date'] ) ) : '';
	$date  = DateTime::createFromFormat( 'Y-m-d', $value );

	// PHP turns 2027-02-31 into 3 March, so compare the result with what was typed.
	if ( $date && $date->format( 'Y-m-d' ) === $value ) {
		return $value;
	}

	return '';
}

/**
 * Save the date and location.
 *
 * @param int $post_id The event being saved.
 */
function kq_events_save_details( $post_id ) {
	// 1. Did the request come from our form?
	if ( ! kq_events_nonce_is_valid() ) {
		return;
	}

	// 2. Skip autosaves: they do not send our fields.
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	// 3. Is this user allowed to edit this event?
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	// 4. Clean the values, then save them.
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Checked in step 1.
	$location = isset( $_POST['kq_event_location'] ) ? sanitize_text_field( wp_unslash( $_POST['kq_event_location'] ) ) : '';

	update_post_meta( $post_id, '_kq_event_date', kq_events_get_submitted_date() );
	update_post_meta( $post_id, '_kq_event_location', $location );
}
add_action( 'save_post_event', 'kq_events_save_details' );

/**
 * Keep an event as a draft if it is published without a valid date.
 *
 * The "required" attribute only works in the browser, so check on the server too.
 *
 * @param array $data The post data about to be saved.
 * @return array The post data, with the status changed if needed.
 */
function kq_events_require_date( $data ) {
	$is_going_live = in_array( $data['post_status'], array( 'publish', 'future', 'private' ), true );

	if ( 'event' === $data['post_type'] && $is_going_live && kq_events_nonce_is_valid() && '' === kq_events_get_submitted_date() ) {
		$data['post_status'] = 'draft';
	}

	return $data;
}
add_filter( 'wp_insert_post_data', 'kq_events_require_date' );

/**
 * Tell the editor when a saved event has no date.
 */
function kq_events_missing_date_notice() {
	$screen = get_current_screen();
	$post   = get_post();

	if ( 'event' !== $screen->id || ! $post || 'auto-draft' === $post->post_status ) {
		return;
	}

	if ( ! get_post_meta( $post->ID, '_kq_event_date', true ) ) {
		echo '<div class="notice notice-error"><p>' . esc_html__( 'Please add a valid event date. An event cannot be published without one.', 'kq-events-manager' ) . '</p></div>';
	}
}
add_action( 'admin_notices', 'kq_events_missing_date_notice' );

/**
 * Load the card styles.
 *
 * The file is very small, so it loads on every page. That keeps it in the
 * page head and avoids a flash of unstyled cards.
 */
function kq_events_enqueue_styles() {
	wp_enqueue_style( 'kq-events', plugins_url( 'assets/events.css', __FILE__ ), array(), '1.0.0' );
}
add_action( 'wp_enqueue_scripts', 'kq_events_enqueue_styles' );

/**
 * Turn a saved date (2027-02-10) into the site's own date format.
 *
 * @param string $date Date as YYYY-MM-DD.
 * @return string Date for display, for example "February 10, 2027".
 */
function kq_events_format_date( $date ) {
	// Use the site's timezone, so the date never shows a day early or late.
	$datetime = date_create( $date, wp_timezone() );

	return $datetime ? wp_date( get_option( 'date_format' ), $datetime->getTimestamp() ) : '';
}

/**
 * Shortcode: [upcoming_events count="6"]
 *
 * @param array|string $atts Shortcode attributes.
 * @return string The event cards, or a message when there are none.
 */
function kq_events_upcoming_shortcode( $atts ) {
	$atts  = shortcode_atts( array( 'count' => 6 ), $atts, 'upcoming_events' );
	$count = absint( $atts['count'] );

	// Fall back to 6 if count is zero or not a number.
	if ( 0 === $count ) {
		$count = 6;
	}

	$events = new WP_Query(
		array(
			'post_type'      => 'event',
			'post_status'    => 'publish',
			'posts_per_page' => $count,
			'no_found_rows'  => true, // No page numbers needed, so skip counting.
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Needed to filter by date; the list is small.
			'meta_query'     => array(
				'event_date' => array(
					'key'     => '_kq_event_date',
					'value'   => wp_date( 'Y-m-d' ), // Today, in the site's timezone.
					'compare' => '>=',
					'type'    => 'DATE',
				),
			),
			'orderby'        => 'event_date', // The name of the rule above.
			'order'          => 'ASC',
		)
	);

	if ( ! $events->have_posts() ) {
		return '<p class="kq-events-empty">' . esc_html__( 'There are no upcoming events right now. Please check back soon.', 'kq-events-manager' ) . '</p>';
	}

	// A shortcode must return its HTML, so collect the output instead of printing it.
	ob_start();
	?>
	<ul class="kq-events">
		<?php
		while ( $events->have_posts() ) :
			$events->the_post();
			$date     = get_post_meta( get_the_ID(), '_kq_event_date', true );
			$location = get_post_meta( get_the_ID(), '_kq_event_location', true );
			?>
			<li class="kq-event-card">
				<?php the_post_thumbnail( 'medium_large', array( 'class' => 'kq-event-image' ) ); ?>
				<div class="kq-event-body">
					<h3 class="kq-event-title">
						<a href="<?php the_permalink(); ?>"><?php echo esc_html( get_the_title() ); ?></a>
					</h3>
					<p class="kq-event-date">
						<time datetime="<?php echo esc_attr( $date ); ?>"><?php echo esc_html( kq_events_format_date( $date ) ); ?></time>
					</p>
					<?php if ( $location ) : ?>
						<p class="kq-event-location"><?php echo esc_html( $location ); ?></p>
					<?php endif; ?>
				</div>
			</li>
		<?php endwhile; ?>
	</ul>
	<?php
	// Give the page its own post back after our loop.
	wp_reset_postdata();

	return ob_get_clean();
}
add_shortcode( 'upcoming_events', 'kq_events_upcoming_shortcode' );
