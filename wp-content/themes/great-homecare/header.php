<?php
/**
 * Site header.
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="ghc-skip-link ghc-sr-only ghc-sr-only--focusable" href="#ghc-main">
	<?php esc_html_e( 'Skip to main content', 'great-homecare' ); ?>
</a>

<header class="ghc-site-header" data-ghc-header>
	<div class="ghc-container ghc-site-header__inner">

		<?php ghc_component( 'logo', array( 'surface' => 'light' ) ); ?>

		<nav
			class="ghc-site-nav"
			id="ghc-primary-nav"
			data-ghc-nav
			aria-label="<?php esc_attr_e( 'Primary', 'great-homecare' ); ?>"
		>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'ghc-site-nav__list',
					'depth'          => 1,
					/*
					 * No fallback_cb: without an assigned menu this renders
					 * nothing at all, rather than dumping every published page
					 * into the header. A missing menu should look missing.
					 */
					'fallback_cb'    => false,
				)
			);
			?>
		</nav>

		<div class="ghc-site-header__actions">

			<?php
			ghc_component(
				'phone-link',
				array(
					'class' => 'ghc-site-header__phone',
					'size'  => '',
				)
			);
			?>

			<?php
			ghc_component(
				'button',
				array(
					'label' => ghc_brand( 'cta.primary_label' ),
					'url'   => home_url( '/contact/' ),
				)
			);
			?>

			<button
				class="ghc-nav-toggle"
				type="button"
				data-ghc-nav-toggle
				aria-expanded="false"
				aria-controls="ghc-primary-nav"
			>
				<span class="ghc-nav-toggle__open"><?php ghc_icon( 'menu' ); ?></span>
				<span class="ghc-nav-toggle__close"><?php ghc_icon( 'close' ); ?></span>
				<span class="ghc-sr-only"><?php esc_html_e( 'Menu', 'great-homecare' ); ?></span>
			</button>

		</div>

	</div>
</header>

<main class="ghc-main" id="ghc-main">
