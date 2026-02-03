<?php
/**
 * Block: Services Section
 *
 * @package GenesisStarter
 */
$heading          = get_sub_field( 'services_heading' );
$description      = get_sub_field( 'services_description' );
$services         = get_sub_field( 'services_items' );
$columns          = get_sub_field( 'services_columns' ) ?: 3;
$background_color = get_sub_field( 'services_background_color' ) ?: 'light';
$button_text      = get_sub_field( 'button_text' );
$button_link      = get_sub_field( 'button_link' );
?>
<section class="services-section services-bg-<?php echo esc_attr( $background_color ); ?>">
	<div class="wrap">
		<?php if ( $heading || $description ) : ?>
			<div class="services-header">
				<?php if ( $heading ) : ?>
					<h2 class="services-heading"><?php echo esc_html( $heading ); ?></h2>
				<?php endif; ?>
				
				<?php if ( $description ) : ?>
					<div class="services-description">
						<?php echo wp_kses_post( $description ); ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>
		
		<?php if ( $services ) : ?>
			<div class="services-grid services-columns-<?php echo esc_attr( $columns ); ?>">
				<?php foreach ( $services as $service ) : ?>
					<div class="service-item">
						<?php if ( $service['icon'] ) : ?>
							<div class="service-icon">
								<img src="<?php echo esc_url( $service['icon']['url'] ); ?>" 
								     alt="<?php echo esc_attr( $service['title'] ); ?>">
							</div>
						<?php endif; ?>
						
						<?php if ( $service['title'] ) : ?>
							<h3 class="service-title"><?php echo esc_html( $service['title'] ); ?></h3>
						<?php endif; ?>
						
						<?php if ( $service['description'] ) : ?>
							<div class="service-description">
								<?php echo wp_kses_post( $service['description'] ); ?>
							</div>
						<?php endif; ?>
						
						<?php if ( $service['link'] ) : ?>
							<a href="<?php echo esc_url( $service['link']['url'] ); ?>" 
							   class="service-link"
							   <?php echo $service['link']['target'] ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
								<?php echo esc_html( $service['link']['title'] ?: 'Learn More' ); ?>
								<span class="service-link-arrow">→</span>
							</a>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		
		<?php if ( $button_text && $button_link ) : ?>
			<div class="services-footer">
				<a href="<?php echo esc_url( $button_link ); ?>" class="button button--primary services-button">
					<?php echo esc_html( $button_text ); ?>
				</a>
			</div>
		<?php endif; ?>
	</div>
</section>