<?php
/**
 * 404 template.
 *
 * @package EZWest_Photography
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="primary" class="site-main ez-error-page">
	<section class="ez-section">
		<div class="ez-container ez-error-page__content">
			<p class="ez-eyebrow"><?php esc_html_e( '404 Error', 'ezwest-photography' ); ?></p>
			<h1><?php esc_html_e( 'This frame is empty.', 'ezwest-photography' ); ?></h1>
			<p><?php esc_html_e( 'The page may have moved, or the address may be incorrect. Return home or explore recent photography projects.', 'ezwest-photography' ); ?></p>
			<div class="ez-error-page__actions">
				<a class="ez-button" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php esc_html_e( 'Return Home', 'ezwest-photography' ); ?>
				</a>
				<a class="ez-button ez-button--secondary" href="<?php echo esc_url( get_post_type_archive_link( 'ez_portfolio' ) ); ?>">
					<?php esc_html_e( 'Explore Portfolio', 'ezwest-photography' ); ?>
				</a>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
