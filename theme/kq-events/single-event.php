<?php
/**
 * A single event. The event cards link here.
 *
 * WordPress only uses this file when the events plugin is active,
 * so it is safe to use the plugin's date function.
 *
 * @package KQ_Events
 */

get_header();

while ( have_posts() ) :
	the_post();
	$kq_date     = get_post_meta( get_the_ID(), '_kq_event_date', true );
	$kq_location = get_post_meta( get_the_ID(), '_kq_event_location', true );
	?>
	<article class="container page-content">
		<h1><?php the_title(); ?></h1>

		<?php if ( $kq_date ) : ?>
			<p>
				<strong><?php esc_html_e( 'Date:', 'kq-events' ); ?></strong>
				<time datetime="<?php echo esc_attr( $kq_date ); ?>"><?php echo esc_html( kq_events_format_date( $kq_date ) ); ?></time>
			</p>
		<?php endif; ?>

		<?php if ( $kq_location ) : ?>
			<p>
				<strong><?php esc_html_e( 'Location:', 'kq-events' ); ?></strong>
				<?php echo esc_html( $kq_location ); ?>
			</p>
		<?php endif; ?>

		<?php the_post_thumbnail( 'large' ); ?>
		<?php the_content(); ?>
	</article>
	<?php
endwhile;

get_footer();
