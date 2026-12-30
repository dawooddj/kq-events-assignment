<?php
/**
 * The top of every page: head, skip link, site name and menu.
 *
 * @package KQ_Events
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'kq-events' ); ?></a>

<header class="site-header">
	<div class="container site-header-inner">
		<a class="site-name" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>

		<button type="button" class="menu-toggle" aria-expanded="false" aria-controls="site-nav">
			<?php esc_html_e( 'Menu', 'kq-events' ); ?>
		</button>

		<nav id="site-nav" class="site-nav" aria-label="<?php esc_attr_e( 'Main menu', 'kq-events' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'menu',
					'depth'          => 1,
					'fallback_cb'    => false,
				)
			);
			?>
		</nav>
	</div>
</header>

<main id="main" tabindex="-1">
