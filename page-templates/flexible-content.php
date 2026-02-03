<?php
/**
 * Template Name: Flexible Content
 *
 * Full-width page template for use with ACF Flexible Content.
 *
 * @package GenesisStarter
 */

// Remove default Genesis loop
remove_action( 'genesis_loop', 'genesis_do_loop' );

// Remove ALL Genesis markup wrappers for flexible content pages
remove_action( 'genesis_before_content_sidebar_wrap', 'genesis_markup_open' );
remove_action( 'genesis_after_content_sidebar_wrap', 'genesis_markup_close' );
remove_action( 'genesis_before_content', 'genesis_markup_open' );
remove_action( 'genesis_after_content', 'genesis_markup_close' );

// Remove the structural wrap opening/closing
add_filter( 'genesis_structural_wrap-site-inner', '__return_empty_string', 99 );

// Add custom loop with flexible content - NO WRAPS
add_action( 'genesis_before_footer', 'genesis_starter_flexible_content_loop' );

/**
 * Custom loop for flexible content
 */
function genesis_starter_flexible_content_loop() {
	// Check if ACF flexible content field exists
	if ( have_rows( 'flexible_content' ) ) :
		while ( have_rows( 'flexible_content' ) ) : the_row();
			$layout = get_row_layout();
			
			// Include the appropriate block template
			get_template_part( 'template-parts/blocks/block', $layout );
		endwhile;
	else :
		// Fallback if no flexible content
		echo '<div style="max-width: 1200px; margin: 0 auto; padding: 60px 20px; text-align: center;">';
		echo '<h2>No content yet</h2>';
		echo '<p>Add sections using the Flexible Content field below.</p>';
		echo '</div>';
	endif;
}

// Run Genesis
genesis();