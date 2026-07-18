<?php
/**
 * Production-readiness checks for the EZWest setup screen.
 *
 * @package EZWest_Photography
 */
defined( 'ABSPATH' ) || exit;

/** Return deployment checks. */
function ezwest_get_readiness_checks() {
	$pages = ezwest_setup_page_blueprint();
	$missing = array();
	foreach ( $pages as $key => $definition ) {
		if ( ! ezwest_setup_find_page( $key, $definition['slug'] ) ) {
			$missing[] = $definition['title'];
		}
	}
	$locations = get_nav_menu_locations();
	$checks = array(
		array( 'label' => __( 'Core pages', 'ezwest-photography' ), 'pass' => empty( $missing ), 'detail' => empty( $missing ) ? __( 'All managed pages exist.', 'ezwest-photography' ) : sprintf( __( 'Missing: %s', 'ezwest-photography' ), implode( ', ', $missing ) ) ),
		array( 'label' => __( 'Primary menu', 'ezwest-photography' ), 'pass' => ! empty( $locations['primary'] ), 'detail' => ! empty( $locations['primary'] ) ? __( 'Assigned.', 'ezwest-photography' ) : __( 'No primary menu is assigned.', 'ezwest-photography' ) ),
		array( 'label' => __( 'Homepage', 'ezwest-photography' ), 'pass' => 'page' === get_option( 'show_on_front' ) && (int) get_option( 'page_on_front' ) > 0, 'detail' => __( 'A static homepage should be assigned.', 'ezwest-photography' ) ),
		array( 'label' => __( 'Permalinks', 'ezwest-photography' ), 'pass' => (bool) get_option( 'permalink_structure' ), 'detail' => get_option( 'permalink_structure' ) ? __( 'Pretty permalinks are enabled.', 'ezwest-photography' ) : __( 'Choose a non-plain permalink structure.', 'ezwest-photography' ) ),
		array( 'label' => __( 'HTTPS', 'ezwest-photography' ), 'pass' => is_ssl(), 'detail' => is_ssl() ? __( 'WordPress detects HTTPS.', 'ezwest-photography' ) : __( 'HTTPS is not detected; verify Cloudflare proxy headers before launch.', 'ezwest-photography' ) ),
		array( 'label' => __( 'Legacy builder content', 'ezwest-photography' ), 'pass' => 0 === ezwest_count_legacy_pages(), 'detail' => sprintf( __( '%d page(s) still contain Novo/WPBakery shortcodes.', 'ezwest-photography' ), ezwest_count_legacy_pages() ) ),
		array( 'label' => __( 'Custom logo', 'ezwest-photography' ), 'pass' => (bool) get_theme_mod( 'custom_logo' ), 'detail' => get_theme_mod( 'custom_logo' ) ? __( 'Configured.', 'ezwest-photography' ) : __( 'Add the EZWest logo in the Customizer.', 'ezwest-photography' ) ),
	);
	return $checks;
}

/** Render readiness cards on setup screen. */
function ezwest_render_readiness_report() {
	$checks = ezwest_get_readiness_checks();
	$passed = count( array_filter( $checks, static function( $check ) { return $check['pass']; } ) );
	?>
	<section class="ezwest-setup-card" style="margin-top:20px">
		<h2><?php esc_html_e( 'Production readiness', 'ezwest-photography' ); ?></h2>
		<p><strong><?php echo esc_html( sprintf( __( '%1$d of %2$d checks passed', 'ezwest-photography' ), $passed, count( $checks ) ) ); ?></strong></p>
		<table class="widefat striped"><tbody>
		<?php foreach ( $checks as $check ) : ?>
		<tr><td style="width:28px" aria-label="<?php echo esc_attr( $check['pass'] ? __( 'Passed', 'ezwest-photography' ) : __( 'Needs attention', 'ezwest-photography' ) ); ?>"><?php echo $check['pass'] ? '✓' : '!' ; ?></td><th><?php echo esc_html( $check['label'] ); ?></th><td><?php echo esc_html( $check['detail'] ); ?></td></tr>
		<?php endforeach; ?>
		</tbody></table>
	</section>
	<?php
}
add_action( 'ezwest_setup_after_cards', 'ezwest_render_readiness_report' );
