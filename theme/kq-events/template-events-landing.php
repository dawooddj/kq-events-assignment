<?php
/**
 * Template Name: Events Landing
 *
 * The comment above makes this template selectable for any page.
 *
 * @package KQ_Events
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<section class="hero">
		<div class="container hero-inner">
			<div class="hero-text">
				<h1><?php the_title(); ?></h1>
				<?php the_content(); ?>
				<a class="button" href="#upcoming-events"><?php esc_html_e( 'See events', 'kq-events' ); ?></a>
			</div>

			<?php if ( has_post_thumbnail() ) : ?>
				<div class="hero-image">
					<?php the_post_thumbnail( 'large' ); ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<section id="upcoming-events" class="events-section" aria-labelledby="upcoming-events-title">
		<div class="container">
			<h2 id="upcoming-events-title"><?php esc_html_e( 'Upcoming events', 'kq-events' ); ?></h2>
			<?php
			// The cards come from the plugin. Skip them if the plugin is turned off.
			if ( shortcode_exists( 'upcoming_events' ) ) {
				echo do_shortcode( '[upcoming_events count="6"]' );
			}
			?>
		</div>
	</section>
	<?php
endwhile;

get_footer();
