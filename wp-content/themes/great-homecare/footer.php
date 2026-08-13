<?php
/**
 * Site footer.
 *
 * Every business fact here comes from ghc_brand(). The brief requires the NAP
 * block to be byte-identical everywhere it appears, and this is the copy search
 * engines are most likely to read.
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;
?>

</main><!-- .ghc-main -->

<footer class="ghc-site-footer ghc-surface-inverse">
	<div class="ghc-container">

		<div class="ghc-site-footer__grid">

			<div class="ghc-site-footer__brand">
				<?php ghc_component( 'logo', array( 'surface' => 'dark' ) ); ?>

				<p class="ghc-site-footer__tagline">
					<?php ghc_brand_e( 'team_size' ); ?>
				</p>
			</div>

			<div>
				<h2 class="ghc-site-footer__heading"><?php esc_html_e( 'Explore', 'great-homecare' ); ?></h2>

				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'ghc-site-footer__menu',
						'depth'          => 1,
						'fallback_cb'    => false,
					)
				);
				?>
			</div>

			<div>
				<h2 class="ghc-site-footer__heading"><?php esc_html_e( 'Office hours', 'great-homecare' ); ?></h2>
				<?php ghc_component( 'hours' ); ?>
			</div>

			<div>
				<h2 class="ghc-site-footer__heading"><?php esc_html_e( 'Contact', 'great-homecare' ); ?></h2>

				<ul class="ghc-contact-list">

					<li class="ghc-contact-list__item">
						<span class="ghc-contact-list__icon"><?php ghc_icon( 'phone' ); ?></span>
						<span>
							<span class="ghc-contact-list__label"><?php esc_html_e( 'Phone', 'great-homecare' ); ?></span>
							<a class="ghc-contact-list__value" href="<?php echo esc_url( ghc_brand( 'phone.link' ) ); ?>">
								<?php ghc_brand_e( 'phone.display' ); ?>
							</a>
						</span>
					</li>

					<li class="ghc-contact-list__item">
						<span class="ghc-contact-list__icon"><?php ghc_icon( 'mail' ); ?></span>
						<span>
							<span class="ghc-contact-list__label"><?php esc_html_e( 'Email', 'great-homecare' ); ?></span>
							<a class="ghc-contact-list__value" href="mailto:<?php echo esc_attr( ghc_brand( 'email.general' ) ); ?>">
								<?php ghc_brand_e( 'email.general' ); ?>
							</a>
						</span>
					</li>

					<li class="ghc-contact-list__item">
						<span class="ghc-contact-list__icon"><?php ghc_icon( 'map-pin' ); ?></span>
						<span>
							<span class="ghc-contact-list__label"><?php esc_html_e( 'Address', 'great-homecare' ); ?></span>
							<address class="ghc-contact-list__value"><?php ghc_brand_e( 'address.full' ); ?></address>
						</span>
					</li>

				</ul>
			</div>

		</div>

		<div class="ghc-site-footer__bottom">

			<p class="ghc-site-footer__copyright">
				<?php
				/*
				 * The legal name already ends in "Ltd.", so the sentence must
				 * not add its own full stop -- otherwise it renders "Ltd..".
				 * rtrim keeps this correct if the name is ever changed to one
				 * that does not end in an abbreviation.
				 */
				printf(
					/* translators: 1: current year, 2: legal business name. */
					esc_html__( '© %1$s %2$s. All rights reserved.', 'great-homecare' ),
					esc_html( gmdate( 'Y' ) ),
					esc_html( rtrim( ghc_brand( 'legal_name' ), '.' ) )
				);
				?>
			</p>

			<?php
			/*
			 * Legal links live in the footer only, per the brief. Rendered
			 * from their own menu location so they cannot leak into the
			 * primary navigation.
			 */
			wp_nav_menu(
				array(
					'theme_location' => 'legal',
					'container'      => 'nav',
					'container_class' => 'ghc-legal-nav',
					'container_aria_label' => __( 'Legal', 'great-homecare' ),
					'menu_class'     => 'ghc-legal-menu',
					'depth'          => 1,
					'fallback_cb'    => false,
				)
			);
			?>

		</div>

	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
