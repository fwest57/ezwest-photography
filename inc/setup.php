<?php
/**
 * EZWest setup and guided migration wizard.
 *
 * @package EZWest_Photography
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return the canonical page blueprint.
 *
 * @return array<string,array<string,string>>
 */
function ezwest_setup_page_blueprint() {
	return array(
		'home' => array(
			'title'    => __( 'Home', 'ezwest-photography' ),
			'slug'     => 'home',
			'template' => 'default',
			'content'  => '<!-- wp:paragraph --><p>' . esc_html__( 'Welcome to EZWest Photography.', 'ezwest-photography' ) . '</p><!-- /wp:paragraph -->',
		),
		'gallery' => array(
			'title'    => __( 'Gallery', 'ezwest-photography' ),
			'slug'     => 'gallery',
			'template' => 'templates/template-gallery.php',
			'content'  => '<!-- wp:heading --><h2>' . esc_html__( 'Photography that tells your story', 'ezwest-photography' ) . '</h2><!-- /wp:heading --><!-- wp:paragraph --><p>' . esc_html__( 'Explore graduation, portrait, lifestyle, event, and studio work from EZWest Photography.', 'ezwest-photography' ) . '</p><!-- /wp:paragraph -->',
		),
		'about' => array(
			'title'    => __( 'About Me', 'ezwest-photography' ),
			'slug'     => 'about-me',
			'template' => 'templates/template-about.php',
			'content'  => '<!-- wp:heading --><h2>' . esc_html__( 'My name is Frank. I’m a photographer.', 'ezwest-photography' ) . '</h2><!-- /wp:heading --><!-- wp:paragraph --><p>' . esc_html__( 'EZWest Photography was founded on a simple principle: storytelling through a refined lens. Based in Houston, Texas, I specialize in creating clean, natural photographs that preserve authentic moments.', 'ezwest-photography' ) . '</p><!-- /wp:paragraph -->',
		),
		'contact' => array(
			'title'    => __( 'Contact', 'ezwest-photography' ),
			'slug'     => 'contact',
			'template' => 'templates/template-contact.php',
			'content'  => '<!-- wp:paragraph --><p>' . esc_html__( 'Tell me what you are planning, the date, and the kind of photography you need. I will follow up with availability and next steps.', 'ezwest-photography' ) . '</p><!-- /wp:paragraph -->',
		),
		'booking' => array(
			'title'    => __( 'Booking', 'ezwest-photography' ),
			'slug'     => 'booking',
			'template' => 'templates/template-booking.php',
			'content'  => '<!-- wp:paragraph --><p>' . esc_html__( 'Request a photography session. If the legacy Booked calendar plugin is active, its calendar will appear below the native request form.', 'ezwest-photography' ) . '</p><!-- /wp:paragraph -->',
		),
		'blog' => array(
			'title'    => __( 'Blog', 'ezwest-photography' ),
			'slug'     => 'blog',
			'template' => 'default',
			'content'  => '',
		),
	);
}

/** Detect Novo/WPBakery shortcodes. */
function ezwest_content_has_legacy_builder_shortcodes( $content ) {
	return (bool) preg_match( '/\[(?:vc_|pt_|yprm_)[a-z0-9_-]*/i', (string) $content );
}

/** Return all usable page choices. */
function ezwest_migration_get_pages() {
	return get_pages(
		array(
			'post_status' => array( 'publish', 'draft', 'private' ),
			'sort_column' => 'post_title',
			'sort_order'  => 'ASC',
		)
	);
}

/** Score a page for a canonical role. */
function ezwest_migration_page_score( $page, $role ) {
	$title = sanitize_title( $page->post_title );
	$slug  = $page->post_name;
	$hay   = $title . ' ' . $slug;
	$terms = array(
		'home'    => array( 'home' => 70, 'freelancer' => 65, 'front-page' => 55, 'portfolio' => 20 ),
		'gallery' => array( 'gallery' => 80, 'portfolio' => 55, 'scattered' => 45 ),
		'about'   => array( 'about-me' => 80, 'about' => 70 ),
		'contact' => array( 'contact' => 80, 'contacts' => 75 ),
		'booking' => array( 'booking' => 90, 'booked' => 60 ),
		'blog'    => array( 'blog' => 75, 'posts-page' => 65 ),
	);
	$score = 0;
	foreach ( isset( $terms[ $role ] ) ? $terms[ $role ] : array() as $needle => $points ) {
		if ( false !== strpos( $hay, $needle ) ) {
			$score += $points;
		}
	}
	if ( 'home' === $role && (int) get_option( 'page_on_front' ) === (int) $page->ID ) {
		$score += 100;
	}
	if ( 'blog' === $role && (int) get_option( 'page_for_posts' ) === (int) $page->ID ) {
		$score += 100;
	}
	return $score;
}

/** Recommend a page ID for a role. */
function ezwest_migration_recommend_page( $role, $pages = null ) {
	$pages = is_array( $pages ) ? $pages : ezwest_migration_get_pages();
	$best_id = 0;
	$best_score = 0;
	foreach ( $pages as $page ) {
		$score = ezwest_migration_page_score( $page, $role );
		if ( $score > $best_score ) {
			$best_score = $score;
			$best_id = (int) $page->ID;
		}
	}
	return $best_id;
}

/** Find canonical or legacy page for compatibility/readiness checks. */
function ezwest_setup_find_page( $key, $slug ) {
	$mapped = (int) get_option( 'ezwest_page_' . $key, 0 );
	if ( $mapped ) {
		$page = get_post( $mapped );
		if ( $page instanceof WP_Post && 'page' === $page->post_type && 'trash' !== $page->post_status ) {
			return $page;
		}
	}
	$id = ezwest_migration_recommend_page( $key );
	return $id ? get_post( $id ) : null;
}

/** Create a clean page for a role. */
function ezwest_migration_create_page( $role ) {
	$blueprint = ezwest_setup_page_blueprint();
	if ( empty( $blueprint[ $role ] ) ) {
		return new WP_Error( 'invalid_role', __( 'Unknown page role.', 'ezwest-photography' ) );
	}
	$def = $blueprint[ $role ];
	return wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $def['title'],
			'post_name'    => $def['slug'],
			'post_content' => $def['content'],
		),
		true
	);
}

/** Apply native template and migration metadata without destroying source content. */
function ezwest_migration_prepare_page( $page_id, $role ) {
	$blueprint = ezwest_setup_page_blueprint();
	$page = get_post( $page_id );
	if ( ! $page instanceof WP_Post || empty( $blueprint[ $role ] ) ) {
		return false;
	}
	if ( ezwest_content_has_legacy_builder_shortcodes( $page->post_content ) && ! get_post_meta( $page_id, '_ezwest_legacy_content_backup', true ) ) {
		update_post_meta( $page_id, '_ezwest_legacy_content_backup', $page->post_content );
	}
	$template = $blueprint[ $role ]['template'];
	if ( 'default' === $template ) {
		delete_post_meta( $page_id, '_wp_page_template' );
	} else {
		update_post_meta( $page_id, '_wp_page_template', $template );
	}
	update_post_meta( $page_id, '_ezwest_managed_page', '1' );
	update_post_meta( $page_id, '_ezwest_page_role', $role );
	update_option( 'ezwest_page_' . $role, (int) $page_id );
	return true;
}

/** Rebuild the primary menu from mapped pages. */
function ezwest_migration_build_menu( $mapping ) {
	$name = __( 'EZWest Primary Menu', 'ezwest-photography' );
	$menu = wp_get_nav_menu_object( $name );
	$menu_id = $menu ? (int) $menu->term_id : wp_create_nav_menu( $name );
	if ( is_wp_error( $menu_id ) ) {
		return $menu_id;
	}
	$items = wp_get_nav_menu_items( $menu_id );
	if ( $items ) {
		foreach ( $items as $item ) {
			wp_delete_post( $item->ID, true );
		}
	}
	$order = array( 'home', 'gallery', 'about', 'blog', 'contact', 'booking' );
	foreach ( $order as $role ) {
		if ( empty( $mapping[ $role ] ) ) {
			continue;
		}
		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-object-id' => (int) $mapping[ $role ],
				'menu-item-object'    => 'page',
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
			)
		);
	}
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	$locations['primary'] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
	return $menu_id;
}

/** Identify likely Novo demo pages for optional archival. */
function ezwest_migration_demo_candidates( $pages = null ) {
	$pages = is_array( $pages ) ? $pages : ezwest_migration_get_pages();
	$candidates = array();
	$patterns = array( 'blog masonry', 'blog with sidebar', 'blog horizontal', 'before/after slider', 'home agency', 'home landing', 'home shop', 'home fullscreen', 'coming soon' );
	foreach ( $pages as $page ) {
		$title = strtolower( $page->post_title );
		foreach ( $patterns as $pattern ) {
			if ( false !== strpos( $title, $pattern ) ) {
				$candidates[] = $page;
				break;
			}
		}
	}
	return $candidates;
}

/** Count published/draft/private legacy pages. */
function ezwest_count_legacy_pages() {
	$count = 0;
	foreach ( ezwest_migration_get_pages() as $page ) {
		if ( ezwest_content_has_legacy_builder_shortcodes( $page->post_content ) ) {
			$count++;
		}
	}
	return $count;
}

/** Handle the guided mapping form. */
function ezwest_handle_migration_action() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to run migration.', 'ezwest-photography' ) );
	}
	check_admin_referer( 'ezwest_run_migration' );
	$blueprint = ezwest_setup_page_blueprint();
	$mapping = array();
	foreach ( array_keys( $blueprint ) as $role ) {
		$value = isset( $_POST['ezwest_map'][ $role ] ) ? sanitize_text_field( wp_unslash( $_POST['ezwest_map'][ $role ] ) ) : '';
		if ( 'create' === $value || ! $value ) {
			$page_id = ezwest_migration_create_page( $role );
			if ( is_wp_error( $page_id ) ) {
				continue;
			}
		} else {
			$page_id = absint( $value );
		}
		if ( $page_id && ezwest_migration_prepare_page( $page_id, $role ) ) {
			$mapping[ $role ] = $page_id;
		}
	}
	if ( ! empty( $mapping['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', (int) $mapping['home'] );
	}
	if ( ! empty( $mapping['blog'] ) ) {
		update_option( 'page_for_posts', (int) $mapping['blog'] );
	}
	ezwest_migration_build_menu( $mapping );

	$archive = isset( $_POST['ezwest_archive_pages'] ) ? array_map( 'absint', (array) wp_unslash( $_POST['ezwest_archive_pages'] ) ) : array();
	foreach ( $archive as $page_id ) {
		if ( in_array( $page_id, array_map( 'intval', $mapping ), true ) ) {
			continue;
		}
		wp_update_post( array( 'ID' => $page_id, 'post_status' => 'draft' ) );
		update_post_meta( $page_id, '_ezwest_archived_demo_page', '1' );
	}
	flush_rewrite_rules( false );
	update_option( 'ezwest_setup_completed', current_time( 'mysql' ) );
	update_option( 'ezwest_migration_mapping', $mapping );
	wp_safe_redirect( add_query_arg( 'ezwest-migration', 'complete', admin_url( 'themes.php?page=ezwest-setup' ) ) );
	exit;
}
add_action( 'admin_post_ezwest_run_migration', 'ezwest_handle_migration_action' );

/** Backwards-compatible one-click setup using recommendations. */
function ezwest_run_site_setup() {
	$pages = ezwest_migration_get_pages();
	$mapping = array();
	foreach ( array_keys( ezwest_setup_page_blueprint() ) as $role ) {
		$page_id = ezwest_migration_recommend_page( $role, $pages );
		if ( ! $page_id ) {
			$page_id = ezwest_migration_create_page( $role );
		}
		if ( ! is_wp_error( $page_id ) && ezwest_migration_prepare_page( $page_id, $role ) ) {
			$mapping[ $role ] = (int) $page_id;
		}
	}
	if ( ! empty( $mapping['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $mapping['home'] );
	}
	if ( ! empty( $mapping['blog'] ) ) {
		update_option( 'page_for_posts', $mapping['blog'] );
	}
	$menu = ezwest_migration_build_menu( $mapping );
	flush_rewrite_rules( false );
	update_option( 'ezwest_setup_completed', current_time( 'mysql' ) );
	return array( 'pages' => $mapping, 'menu' => $menu );
}

/** Register the setup page. */
function ezwest_register_setup_page() {
	add_theme_page( __( 'EZWest Setup', 'ezwest-photography' ), __( 'EZWest Setup', 'ezwest-photography' ), 'manage_options', 'ezwest-setup', 'ezwest_render_setup_page' );
}
add_action( 'admin_menu', 'ezwest_register_setup_page' );

/** Render a select field for a page role. */
function ezwest_render_migration_select( $role, $pages, $selected ) {
	?>
	<select name="ezwest_map[<?php echo esc_attr( $role ); ?>]" id="ezwest-map-<?php echo esc_attr( $role ); ?>" class="regular-text">
		<option value="create"><?php esc_html_e( 'Create a new native page', 'ezwest-photography' ); ?></option>
		<?php foreach ( $pages as $page ) : ?>
			<option value="<?php echo absint( $page->ID ); ?>" <?php selected( (int) $selected, (int) $page->ID ); ?>>
				<?php echo esc_html( $page->post_title . ' — /' . $page->post_name . '/ (' . $page->post_status . ')' ); ?>
			</option>
		<?php endforeach; ?>
	</select>
	<?php
}

/** Render migration/setup screen. */
function ezwest_render_setup_page() {
	$blueprint = ezwest_setup_page_blueprint();
	$pages = ezwest_migration_get_pages();
	$saved = get_option( 'ezwest_migration_mapping', array() );
	$demo_pages = ezwest_migration_demo_candidates( $pages );
	?>
	<div class="wrap ezwest-setup-wrap">
		<h1><?php esc_html_e( 'EZWest Migration Wizard', 'ezwest-photography' ); ?></h1>
		<p class="description"><?php esc_html_e( 'Map the restored Novo pages to the new native EZWest templates. Nothing is deleted, and original builder content is preserved for recovery.', 'ezwest-photography' ); ?></p>
		<?php if ( isset( $_GET['ezwest-migration'] ) && 'complete' === sanitize_key( wp_unslash( $_GET['ezwest-migration'] ) ) ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Migration mapping completed. Homepage, blog, templates, and primary menu were updated.', 'ezwest-photography' ); ?></p></div>
		<?php endif; ?>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="ezwest_run_migration">
			<?php wp_nonce_field( 'ezwest_run_migration' ); ?>
			<section class="ezwest-setup-card">
				<h2><?php esc_html_e( '1. Map your real pages', 'ezwest-photography' ); ?></h2>
				<p><?php printf( esc_html__( 'Found %d restorable pages. Recommended choices are preselected.', 'ezwest-photography' ), count( $pages ) ); ?></p>
				<table class="form-table" role="presentation"><tbody>
				<?php foreach ( $blueprint as $role => $def ) :
					$selected = isset( $saved[ $role ] ) ? (int) $saved[ $role ] : ezwest_migration_recommend_page( $role, $pages );
				?>
				<tr>
					<th scope="row"><label for="ezwest-map-<?php echo esc_attr( $role ); ?>"><?php echo esc_html( $def['title'] ); ?></label></th>
					<td><?php ezwest_render_migration_select( $role, $pages, $selected ); ?>
						<p class="description"><?php echo esc_html( 'home' === $role ? __( 'The restored “Freelancer” page is expected to be the best homepage match.', 'ezwest-photography' ) : sprintf( __( 'Will use the native %s template.', 'ezwest-photography' ), $def['title'] ) ); ?></p>
					</td>
				</tr>
				<?php endforeach; ?>
				</tbody></table>
			</section>

			<section class="ezwest-setup-card">
				<h2><?php esc_html_e( '2. Archive obvious Novo demo pages (optional)', 'ezwest-photography' ); ?></h2>
				<p><?php esc_html_e( 'Selected pages will be changed to Draft, not deleted. WooCommerce pages are never selected automatically.', 'ezwest-photography' ); ?></p>
				<?php if ( $demo_pages ) : ?>
					<div class="ezwest-demo-list">
					<?php foreach ( $demo_pages as $page ) : ?>
						<label><input type="checkbox" name="ezwest_archive_pages[]" value="<?php echo absint( $page->ID ); ?>"> <?php echo esc_html( $page->post_title ); ?> <code>/<?php echo esc_html( $page->post_name ); ?>/</code></label>
					<?php endforeach; ?>
					</div>
				<?php else : ?><p><?php esc_html_e( 'No obvious demo pages were detected.', 'ezwest-photography' ); ?></p><?php endif; ?>
			</section>

			<section class="ezwest-setup-card">
				<h2><?php esc_html_e( '3. Apply migration', 'ezwest-photography' ); ?></h2>
				<p><?php esc_html_e( 'This assigns native templates, sets the static homepage and posts page, and rebuilds the EZWest primary menu in the selected order.', 'ezwest-photography' ); ?></p>
				<?php submit_button( __( 'Apply Page Mapping and Rebuild Menu', 'ezwest-photography' ), 'primary', 'submit', false ); ?>
			</section>
		</form>

		<section class="ezwest-setup-card">
			<h2><?php esc_html_e( 'Migration scan', 'ezwest-photography' ); ?></h2>
			<p><?php printf( esc_html__( '%d page(s) still contain Novo or WPBakery shortcodes. Native templates can bypass those layouts while the original content remains stored.', 'ezwest-photography' ), ezwest_count_legacy_pages() ); ?></p>
			<table class="widefat striped"><thead><tr><th><?php esc_html_e( 'Page', 'ezwest-photography' ); ?></th><th><?php esc_html_e( 'Slug', 'ezwest-photography' ); ?></th><th><?php esc_html_e( 'Status', 'ezwest-photography' ); ?></th><th><?php esc_html_e( 'Legacy builder', 'ezwest-photography' ); ?></th></tr></thead><tbody>
			<?php foreach ( $pages as $page ) : ?><tr><td><a href="<?php echo esc_url( get_edit_post_link( $page->ID ) ); ?>"><?php echo esc_html( $page->post_title ); ?></a></td><td><code>/<?php echo esc_html( $page->post_name ); ?>/</code></td><td><?php echo esc_html( $page->post_status ); ?></td><td><?php echo ezwest_content_has_legacy_builder_shortcodes( $page->post_content ) ? esc_html__( 'Detected', 'ezwest-photography' ) : esc_html__( 'Clear', 'ezwest-photography' ); ?></td></tr><?php endforeach; ?>
			</tbody></table>
		</section>

		<?php do_action( 'ezwest_setup_after_cards' ); ?>
	</div>
	<style>
	.ezwest-setup-wrap{max-width:1150px}.ezwest-setup-card{background:#fff;border:1px solid #dcdcde;border-radius:8px;padding:22px;margin:22px 0;box-shadow:0 1px 2px rgba(0,0,0,.04)}.ezwest-setup-card h2{margin-top:0}.ezwest-demo-list{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.ezwest-demo-list label{padding:10px;border:1px solid #dcdcde;border-radius:4px}@media(max-width:782px){.ezwest-demo-list{grid-template-columns:1fr}.ezwest-setup-card{padding:16px}}
	</style>
	<?php
}

/** Admin notice after activation. */
function ezwest_setup_admin_notice() {
	if ( get_option( 'ezwest_setup_completed' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="notice notice-info"><p><?php esc_html_e( 'EZWest Photography is active.', 'ezwest-photography' ); ?> <a href="<?php echo esc_url( admin_url( 'themes.php?page=ezwest-setup' ) ); ?>"><?php esc_html_e( 'Open the migration wizard', 'ezwest-photography' ); ?></a></p></div>
	<?php
}
add_action( 'admin_notices', 'ezwest_setup_admin_notice' );
