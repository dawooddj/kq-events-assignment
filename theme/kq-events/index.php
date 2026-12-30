<?php
/**
 * Fallback for anything without its own template, such as search results.
 *
 * @package KQ_Events
 */

get_header();
?>

<div class="container page-content">
	<?php if ( have_posts() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article>
				<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
				<?php the_excerpt(); ?>
			</article>
		<?php endwhile; ?>
	<?php else : ?>
		<h1><?php esc_html_e( 'Nothing found', 'kq-events' ); ?></h1>
		<p><?php esc_html_e( 'Sorry, we could not find that page.', 'kq-events' ); ?></p>
	<?php endif; ?>
</div>

<?php
get_footer();
