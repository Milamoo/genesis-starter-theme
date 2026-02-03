<?php
/**
 * Theme Setup & Page Creation
 *
 * This file handles automatic page creation when the theme is activated.
 * It creates essential pages with the Flexible Content template applied.
 *
 * @package GenesisStarter
 */

/**
 * Define pages to create on theme activation
 *
 * Edit this array to define which pages should be created automatically.
 * Remove or comment out pages you don't need.
 */
function genesis_starter_get_default_pages() {
	return array(
		// Home page
		array(
			'post_title'   => 'Home',
			'post_name'    => 'home',
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'template'     => 'page-templates/flexible-content.php',
			'set_as_front' => true,  // Set as front page
			'menu_order'   => 1,
		),
		
		// About page
		array(
			'post_title'  => 'About',
			'post_name'   => 'about',
			'post_status' => 'publish',
			'post_type'   => 'page',
			'template'    => 'page-templates/flexible-content.php',
			'menu_order'  => 2,
		),
		
		// Services page
		array(
			'post_title'  => 'Services',
			'post_name'   => 'services',
			'post_status' => 'publish',
			'post_type'   => 'page',
			'template'    => 'page-templates/flexible-content.php',
			'menu_order'  => 3,
		),
		
		// Blog page
		array(
			'post_title'   => 'Blog',
			'post_name'    => 'blog',
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'template'     => '',  // Use default Genesis template
			'set_as_blog'  => true,  // Set as posts page
			'menu_order'   => 4,
		),
		
		// Contact page
		array(
			'post_title'  => 'Contact',
			'post_name'   => 'contact',
			'post_status' => 'publish',
			'post_type'   => 'page',
			'template'    => 'page-templates/flexible-content.php',
			'menu_order'  => 5,
		),
		
		// Privacy Policy page (required by WordPress)
		array(
			'post_title'   => 'Privacy Policy',
			'post_name'    => 'privacy-policy',
			'post_status'  => 'draft',  // Created as draft for user to customize
			'post_type'    => 'page',
			'post_content' => 'Add your privacy policy content here.',
			'menu_order'   => 99,
		),
	);
}

/**
 * Create default pages on theme activation
 */
function genesis_starter_create_default_pages() {
	// Check if we've already created pages
	$pages_created = get_option( 'genesis_starter_pages_created' );
	
	if ( $pages_created ) {
		return; // Pages already created
	}
	
	$pages = genesis_starter_get_default_pages();
	$created_pages = array();
	
	foreach ( $pages as $page ) {
		// Check if page already exists by slug
		$existing_page = get_page_by_path( $page['post_name'] );
		
		if ( $existing_page ) {
			// Page exists, store its ID
			$created_pages[ $page['post_name'] ] = $existing_page->ID;
			continue;
		}
		
		// Extract custom fields
		$template = isset( $page['template'] ) ? $page['template'] : '';
		$set_as_front = isset( $page['set_as_front'] ) ? $page['set_as_front'] : false;
		$set_as_blog = isset( $page['set_as_blog'] ) ? $page['set_as_blog'] : false;
		
		// Remove custom fields from page data
		unset( $page['template'], $page['set_as_front'], $page['set_as_blog'] );
		
		// Create the page
		$page_id = wp_insert_post( $page );
		
		if ( $page_id && ! is_wp_error( $page_id ) ) {
			// Set page template
			if ( $template ) {
				update_post_meta( $page_id, '_wp_page_template', $template );
			}
			
			// Store page ID
			$created_pages[ $page['post_name'] ] = $page_id;
			
			// Set as front page
			if ( $set_as_front ) {
				update_option( 'page_on_front', $page_id );
				update_option( 'show_on_front', 'page' );
			}
			
			// Set as blog page
			if ( $set_as_blog ) {
				update_option( 'page_for_posts', $page_id );
			}
		}
	}
	
	// Store created page IDs
	update_option( 'genesis_starter_created_pages', $created_pages );
	
	// Mark that we've created the pages
	update_option( 'genesis_starter_pages_created', true );
}

/**
 * Create navigation menus on theme activation
 */
function genesis_starter_create_default_menus() {
	// Check if we've already created menus
	$menus_created = get_option( 'genesis_starter_menus_created' );
	
	if ( $menus_created ) {
		return; // Menus already created
	}
	
	// Register menu locations (already done in functions.php via Genesis)
	// But we'll create the actual menus
	
	// Create Primary Navigation menu
	$primary_menu_id = wp_create_nav_menu( 'Primary Navigation' );
	
	if ( ! is_wp_error( $primary_menu_id ) ) {
		// Get created pages
		$created_pages = get_option( 'genesis_starter_created_pages', array() );
		
		// Add pages to menu in order
		$menu_items = array( 'home', 'about', 'services', 'blog', 'contact' );
		$menu_order = 1;
		
		foreach ( $menu_items as $page_slug ) {
			if ( isset( $created_pages[ $page_slug ] ) ) {
				wp_update_nav_menu_item( $primary_menu_id, 0, array(
					'menu-item-object-id'   => $created_pages[ $page_slug ],
					'menu-item-object'      => 'page',
					'menu-item-type'        => 'post_type',
					'menu-item-status'      => 'publish',
					'menu-item-position'    => $menu_order,
				) );
				$menu_order++;
			}
		}
		
		// Assign menu to Primary Navigation location
		$locations = get_theme_mod( 'nav_menu_locations' );
		$locations['primary'] = $primary_menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}
	
	// Mark that we've created the menus
	update_option( 'genesis_starter_menus_created', true );
}

/**
 * Run setup on theme activation
 */
function genesis_starter_theme_activation() {
	genesis_starter_create_default_pages();
	genesis_starter_create_default_menus();
	
	// Flush rewrite rules
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'genesis_starter_theme_activation' );

/**
 * Add admin notice after theme activation
 */
function genesis_starter_activation_notice() {
	// Check if we just created pages
	$pages_created = get_option( 'genesis_starter_pages_created' );
	$notice_dismissed = get_option( 'genesis_starter_activation_notice_dismissed' );
	
	if ( $pages_created && ! $notice_dismissed ) {
		?>
		<div class="notice notice-success is-dismissible genesis-starter-notice">
			<h3><?php esc_html_e( 'Genesis Starter Theme Activated!', 'genesis-starter' ); ?></h3>
			<p><?php esc_html_e( 'Welcome! The following has been set up for you:', 'genesis-starter' ); ?></p>
			<ul style="list-style: disc; margin-left: 20px;">
				<li><?php esc_html_e( 'Essential pages created (Home, About, Services, Blog, Contact)', 'genesis-starter' ); ?></li>
				<li><?php esc_html_e( 'Home page set as front page', 'genesis-starter' ); ?></li>
				<li><?php esc_html_e( 'Blog page set as posts page', 'genesis-starter' ); ?></li>
				<li><?php esc_html_e( 'Primary navigation menu created', 'genesis-starter' ); ?></li>
			</ul>
			<p>
				<strong><?php esc_html_e( 'Next steps:', 'genesis-starter' ); ?></strong>
			</p>
			<ol style="margin-left: 20px;">
				<li><?php esc_html_e( 'Customize your branding in branding-config.php', 'genesis-starter' ); ?></li>
				<li><?php esc_html_e( 'Install ACF PRO and import the flexible content fields', 'genesis-starter' ); ?></li>
				<li><?php esc_html_e( 'Edit your pages and add flexible content sections', 'genesis-starter' ); ?></li>
				<li><?php esc_html_e( 'Run "npm install" and "npm start" in the theme directory', 'genesis-starter' ); ?></li>
			</ol>
			<p>
				<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=page' ) ); ?>" class="button button-primary">
					<?php esc_html_e( 'View Pages', 'genesis-starter' ); ?>
				</a>
				<a href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>" class="button">
					<?php esc_html_e( 'Edit Menus', 'genesis-starter' ); ?>
				</a>
			</p>
		</div>
		<script>
		jQuery(document).ready(function($) {
			$(document).on('click', '.genesis-starter-notice .notice-dismiss', function() {
				$.post(ajaxurl, {
					action: 'genesis_starter_dismiss_notice'
				});
			});
		});
		</script>
		<?php
	}
}
add_action( 'admin_notices', 'genesis_starter_activation_notice' );

/**
 * Handle notice dismissal
 */
function genesis_starter_dismiss_notice() {
	update_option( 'genesis_starter_activation_notice_dismissed', true );
	wp_die();
}
add_action( 'wp_ajax_genesis_starter_dismiss_notice', 'genesis_starter_dismiss_notice' );

/**
 * Reset pages (for development/testing)
 * 
 * Uncomment and visit any page on your site to reset.
 * Remember to comment it back out after resetting!
 */
/*
function genesis_starter_reset_pages() {
	delete_option( 'genesis_starter_pages_created' );
	delete_option( 'genesis_starter_created_pages' );
	delete_option( 'genesis_starter_menus_created' );
	delete_option( 'genesis_starter_activation_notice_dismissed' );
	
	// Optionally delete created pages
	// $created_pages = get_option( 'genesis_starter_created_pages', array() );
	// foreach ( $created_pages as $page_id ) {
	//     wp_delete_post( $page_id, true );
	// }
	
	echo 'Reset complete. Theme can now recreate pages on next activation.';
}
add_action( 'init', 'genesis_starter_reset_pages' );
*/
