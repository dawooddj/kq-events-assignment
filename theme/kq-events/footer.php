<?php
/**
 * The bottom of every page: site name and current year.
 *
 * @package KQ_Events
 */

?>
</main>

<footer class="site-footer">
	<div class="container">
		<p><?php bloginfo( 'name' ); ?> &copy; <?php echo esc_html( wp_date( 'Y' ) ); ?></p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
