<?php
/**
 * Genesis Starter Theme
 *
 * @package GenesisStarter
 * @author  Your Name
 * @license GPL-2.0-or-later
 * @link    https://yoursite.com
 */

// Start the Genesis engine.
require_once get_template_directory() . '/lib/init.php';

// Load branding configuration.
require_once get_stylesheet_directory() . '/branding-config.php';

// Load theme setup (automatic page creation).
require_once get_stylesheet_directory() . '/inc/theme-setup.php';

// Define child theme constants.
define( 'CHILD_THEME_NAME', 'Genesis Starter Theme' );
define( 'CHILD_THEME_URL', 'https://yoursite.com' );
define( 'CHILD_THEME_VERSION', '1.0.0' );

// Set Localization.
load_child_theme_textdomain( 'genesis-starter', get_stylesheet_directory() . '/languages' );

// Enqueue scripts and styles.
add_action( 'wp_enqueue_scripts', 'genesis_starter_enqueue_scripts_styles' );
/**
 * Enqueue theme scripts and styles.
 */
function genesis_starter_enqueue_scripts_styles() {
	// Enqueue main stylesheet.
	wp_enqueue_style(
		'genesis-starter-styles',
		get_stylesheet_directory_uri() . '/style.css',
		array(),
		CHILD_THEME_VERSION
	);

	// Enqueue custom scripts.
	wp_enqueue_script(
		'genesis-starter-scripts',
		get_stylesheet_directory_uri() . '/assets/js/scripts.min.js',
		array( 'jquery' ),
		CHILD_THEME_VERSION,
		true
	);
}

// Add HTML5 markup structure.
add_theme_support( 'html5', array(
	'search-form',
	'comment-form',
	'comment-list',
	'gallery',
	'caption',
	'script',
	'style',
) );

// Add viewport meta tag for mobile browsers.
add_theme_support( 'genesis-responsive-viewport' );

// Add support for custom header.
add_theme_support( 'custom-header', array(
	'width'           => 600,
	'height'          => 160,
	'header-selector' => '.site-title a',
	'header-text'     => false,
	'flex-height'     => true,
) );

// Add support for custom background.
add_theme_support( 'custom-background' );

// Add support for structural wraps.
add_theme_support( 'genesis-structural-wraps', array(
	'header',
	'menu-primary',
	'menu-secondary',
	'site-inner',
	'footer-widgets',
	'footer',
) );

// Set default layout to full-width-content (no sidebar).
genesis_set_default_layout( 'full-width-content' );

// Force full-width layout for pages (sidebar only on blog posts).
add_filter( 'genesis_pre_get_option_site_layout', 'genesis_starter_force_layout' );
/**
 * Force full-width layout for all content except single blog posts.
 *
 * @param string $layout Current layout.
 * @return string Modified layout.
 */
function genesis_starter_force_layout( $layout ) {
	// Keep sidebar for single blog posts
	if ( is_single() && get_post_type() === 'post' ) {
		return 'sidebar-content'; // or 'content-sidebar'
	}
	
	// Full-width for everything else
	return 'full-width-content';
}


// Add support for 3-column footer widgets.
add_theme_support( 'genesis-footer-widgets', 3 );

// Add support for after entry widget.
add_theme_support( 'genesis-after-entry-widget-area' );

// Unregister unused sidebar layouts.
genesis_unregister_layout( 'content-sidebar-sidebar' );
genesis_unregister_layout( 'sidebar-sidebar-content' );
genesis_unregister_layout( 'sidebar-content-sidebar' );

// Unregister unused sidebars.
unregister_sidebar( 'sidebar-alt' );

// Reposition primary navigation into header.
remove_action( 'genesis_after_header', 'genesis_do_nav' );
add_action( 'genesis_header', 'genesis_do_nav', 12 );

// Add support for editor styles.
add_theme_support( 'editor-styles' );
add_editor_style( 'assets/css/editor-style.css' );

// Add support for featured images.
add_theme_support( 'post-thumbnails' );

// Add image sizes.
add_image_size( 'featured-image', 720, 400, true );

// Hide block editor when using Flexible Content template.
// Hide editor when using Flexible Content template.
add_action( 'admin_head', 'genesis_starter_hide_editor_for_flexible_content' );
/**
 * Hide editor (both Gutenberg and Classic) for Flexible Content template.
 */
function genesis_starter_hide_editor_for_flexible_content() {
	global $post;
	
	if ( ! $post ) {
		return;
	}
	
	// Get the page template
	$template = get_page_template_slug( $post->ID );
	
	// Hide editor for Flexible Content template
	if ( 'page-templates/flexible-content.php' === $template ) {
		remove_post_type_support( 'page', 'editor' );
		echo '<style>
			#postdivrich { display: none; }
			.block-editor { display: none; }
		</style>';
	}
}

// Also disable Gutenberg for Flexible Content template
add_filter( 'use_block_editor_for_post', 'genesis_starter_disable_gutenberg_for_flexible_content', 10, 2 );
/**
 * Disable Gutenberg editor for Flexible Content template.
 */
function genesis_starter_disable_gutenberg_for_flexible_content( $use_block_editor, $post ) {
	if ( ! $post ) {
		return $use_block_editor;
	}
	
	$template = get_page_template_slug( $post->ID );
	
	if ( 'page-templates/flexible-content.php' === $template ) {
		return false;
	}
	
	return $use_block_editor;
}

