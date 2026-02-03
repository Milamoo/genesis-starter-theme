<?php
/**
 * Block: Hero Section
 *
 * @package GenesisStarter
 */

$heading        = get_sub_field( 'hero_heading' );
$subheading     = get_sub_field( 'hero_subheading' );
$description    = get_sub_field( 'hero_description' );
$button_text    = get_sub_field( 'hero_button_text' );
$button_link    = get_sub_field( 'hero_button_link' );
$background_image = get_sub_field( 'hero_background_image' );
$overlay_opacity = get_sub_field( 'hero_overlay_opacity' ) ?: 0.5;
$text_alignment = get_sub_field( 'hero_text_alignment' ) ?: 'center';
$min_height     = get_sub_field( 'hero_min_height' ) ?: '500px';

$style = '';
if ( $background_image ) {
	$style = 'background-image: url(' . esc_url( $background_image['url'] ) . ');';
}
?>

<section class="hero-section hero-align-<?php echo esc_attr( $text_alignment ); ?>" style="min-height: <?php echo esc_attr( $min_height ); ?>;">
	<?php if ( $background_image ) : ?>
		<div class="hero-background" style="<?php echo esc_attr( $style ); ?>"></div>
		<div class="hero-overlay" style="opacity: <?php echo esc_attr( $overlay_opacity ); ?>;"></div>
	<?php endif; ?>
	
	<div class="wrap">
		<div class="hero-content">
			<?php if ( $heading ) : ?>
				<h1 class="hero-heading"><?php echo esc_html( $heading ); ?></h1>
			<?php endif; ?>
			
			<?php if ( $subheading ) : ?>
				<h2 class="hero-subheading"><?php echo esc_html( $subheading ); ?></h2>
			<?php endif; ?>
			
			<?php if ( $description ) : ?>
				<div class="hero-description">
					<?php echo wp_kses_post( $description ); ?>
				</div>
			<?php endif; ?>
			
			<?php if ( $button_text && $button_link ) : ?>
				<a href="<?php echo esc_url( $button_link ); ?>" class="button button-large hero-button">
					<?php echo esc_html( $button_text ); ?>
				</a>
			<?php endif; ?>
		</div>
	</div>
</section>
