<?php
/**
 * Block: About Section
 *
 * @package GenesisStarter
 */

$heading        = get_sub_field( 'about_heading' );
$content        = get_sub_field( 'about_content' );
$image          = get_sub_field( 'about_image' );
$stats          = get_sub_field( 'about_stats' );
$button_text    = get_sub_field( 'about_button_text' );
$button_link    = get_sub_field( 'about_button_link' );
$background_color = get_sub_field( 'about_background_color' ) ?: 'white';
?>

<section class="about-section about-bg-<?php echo esc_attr( $background_color ); ?>">
	<div class="wrap">
		<div class="about-container">
			<?php if ( $image ) : ?>
				<div class="about-image-wrapper">
					<img src="<?php echo esc_url( $image['url'] ); ?>" 
					     alt="<?php echo esc_attr( $image['alt'] ?: $heading ); ?>" 
					     class="about-image">
				</div>
			<?php endif; ?>
			
			<div class="about-content-wrapper">
				<?php if ( $heading ) : ?>
					<h2 class="about-heading"><?php echo esc_html( $heading ); ?></h2>
				<?php endif; ?>
				
				<?php if ( $content ) : ?>
					<div class="about-content">
						<?php echo wp_kses_post( $content ); ?>
					</div>
				<?php endif; ?>
				
				<?php if ( $stats ) : ?>
					<div class="about-stats">
						<?php foreach ( $stats as $stat ) : ?>
							<div class="about-stat-item">
								<?php if ( $stat['number'] ) : ?>
									<div class="about-stat-number"><?php echo esc_html( $stat['number'] ); ?></div>
								<?php endif; ?>
								
								<?php if ( $stat['label'] ) : ?>
									<div class="about-stat-label"><?php echo esc_html( $stat['label'] ); ?></div>
								<?php endif; ?>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
				
				<?php if ( $button_text && $button_link ) : ?>
					<a href="<?php echo esc_url( $button_link ); ?>" class="button about-button">
						<?php echo esc_html( $button_text ); ?>
					</a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
