<?php
/**
 * Block: Latest Blog Posts Section
 *
 * @package GenesisStarter
 */

$heading       = get_sub_field( 'blog_heading' );
$description   = get_sub_field( 'blog_description' );
$posts_count   = get_sub_field( 'blog_posts_count' ) ?: 3;
$button_text   = get_sub_field( 'blog_button_text' );
$button_link   = get_sub_field( 'blog_button_link' );
$show_excerpt  = get_sub_field( 'blog_show_excerpt' );
$show_date     = get_sub_field( 'blog_show_date' );
$show_author   = get_sub_field( 'blog_show_author' );
$background_color = get_sub_field( 'blog_background_color' ) ?: 'light';

// Query latest posts
$args = array(
	'post_type'      => 'post',
	'posts_per_page' => $posts_count,
	'post_status'    => 'publish',
	'orderby'        => 'date',
	'order'          => 'DESC',
);

$blog_posts = new WP_Query( $args );
?>

<section class="blog-section blog-bg-<?php echo esc_attr( $background_color ); ?>">
	<div class="wrap">
		<?php if ( $heading || $description ) : ?>
			<div class="blog-header">
				<?php if ( $heading ) : ?>
					<h2 class="blog-heading"><?php echo esc_html( $heading ); ?></h2>
				<?php endif; ?>
				
				<?php if ( $description ) : ?>
					<div class="blog-description">
						<?php echo wp_kses_post( $description ); ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>
		
		<?php if ( $blog_posts->have_posts() ) : ?>
			<div class="blog-posts-grid">
				<?php while ( $blog_posts->have_posts() ) : $blog_posts->the_post(); ?>
					<article class="blog-post-item">
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="blog-post-thumbnail">
								<a href="<?php the_permalink(); ?>">
									<?php the_post_thumbnail( 'featured-image', array( 'class' => 'blog-post-image' ) ); ?>
								</a>
							</div>
						<?php endif; ?>
						
						<div class="blog-post-content">
							<?php if ( $show_date || $show_author ) : ?>
								<div class="blog-post-meta">
									<?php if ( $show_date ) : ?>
										<span class="blog-post-date">
											<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
												<?php echo esc_html( get_the_date() ); ?>
											</time>
										</span>
									<?php endif; ?>
									
									<?php if ( $show_author ) : ?>
										<span class="blog-post-author">
											<?php echo esc_html( 'By ' . get_the_author() ); ?>
										</span>
									<?php endif; ?>
								</div>
							<?php endif; ?>
							
							<h3 class="blog-post-title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h3>
							
							<?php if ( $show_excerpt ) : ?>
								<div class="blog-post-excerpt">
									<?php echo wp_kses_post( wp_trim_words( get_the_excerpt(), 20, '...' ) ); ?>
								</div>
							<?php endif; ?>
							
							<a href="<?php the_permalink(); ?>" class="blog-post-link">
								Read More <span class="blog-post-link-arrow">→</span>
							</a>
						</div>
					</article>
				<?php endwhile; ?>
				<?php wp_reset_postdata(); ?>
			</div>
		<?php else : ?>
			<p class="no-posts">No blog posts found.</p>
		<?php endif; ?>
		
		<?php if ( $button_text && $button_link ) : ?>
			<div class="blog-button-wrapper">
				<a href="<?php echo esc_url( $button_link ); ?>" class="button blog-button">
					<?php echo esc_html( $button_text ); ?>
				</a>
			</div>
		<?php endif; ?>
	</div>
</section>
