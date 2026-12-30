<?php
/**
 * Simple pages: Home, About, Services and Contact.
 *
 * @package KQ_Events
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article class="container page-content">
		<h1><?php the_title(); ?></h1>
		<?php the_content(); ?>
	</article>
	<?php
endwhile;

get_footer();
