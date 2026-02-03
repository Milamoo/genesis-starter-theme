<?php
/**
 * Block: Call to Action Section
 *
 * @package GenesisStarter
 */

$heading          = get_sub_field( 'cta_heading' );
$description      = get_sub_field( 'cta_description' );
$primary_button_text = get_sub_field( 'cta_primary_button_text' );
$primary_button_link = get_sub_field( 'cta_primary_button_link' );
$secondary_button_text = get_sub_field( 'cta_secondary_button_text' );
$secondary_button_link = get_sub_field( 'cta_secondary_button_link' );
$background_image = get_sub_field( 'cta_background_image' );
$background_color = get_sub_field( 'cta_background_color' ) ?: 'primary';
$text_color       = get_sub_field( 'cta_text_color' ) ?: 'white';
$overlay_opacity  = get_sub_field( 'cta_overlay_opacity' ) ?: 0.7;

$style = '';
if ( $background_image ) {
	$style = 'background-image: url(' . esc_url( $background_image['url'] ) . ');';
}
?>

<section class="cta-section cta-bg-<?php echo esc_attr( $background_color ); ?> cta-text-<?php echo esc_attr( $text_color ); ?>">
	<?php if ( $background_image ) : ?>
		<div class="cta-background" style="<?php echo esc_attr( $style ); ?>"></div>
		<div class="cta-overlay" style="opacity: <?php echo esc_attr( $overlay_opacity ); ?>;"></div>
	<?php endif; ?>
	
	<div class="wrap">
		<div class="cta-content">
			<?php if ( $heading ) : ?>
				<h2 class="cta-heading"><?php echo esc_html( $heading ); ?></h2>
			<?php endif; ?>
			
			<?php if ( $description ) : ?>
				<div class="cta-description">
					<?php echo wp_kses_post( $description ); ?>
				</div>
			<?php endif; ?>
			
			<?php if ( $primary_button_text || $secondary_button_text ) : ?>
				<div class="cta-buttons">
					<?php if ( $primary_button_text && $primary_button_link ) : ?>
						<a href="<?php echo esc_url( $primary_button_link ); ?>" class="button button-large cta-button-primary">
							<?php echo esc_html( $primary_button_text ); ?>
						</a>
					<?php endif; ?>
					
					<?php if ( $secondary_button_text && $secondary_button_link ) : ?>
						<a href="<?php echo esc_url( $secondary_button_link ); ?>" class="button button-outline button-large cta-button-secondary">
							<?php echo esc_html( $secondary_button_text ); ?>
						</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
