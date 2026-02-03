<?php
/**
 * Intro Section Block
 *
 * @package GenesisStarter
 */

// ACF fields are prefixed with 'intro_' in the field group
$heading = get_sub_field('intro_heading');
$content = get_sub_field('intro_content');
$image = get_sub_field('intro_image');
$image_position = get_sub_field('intro_image_position') ?: 'left';
$background_color = get_sub_field('intro_background_color') ?: 'white';
$button_text = get_sub_field('button_text');
$button_link = get_sub_field('button_link');

// Determine layout class
if ($image) {
    $layout_class = 'intro-section--with-image intro-section--image-' . $image_position;
} else {
    $layout_class = 'intro-section--centered';
}
?>

<section class="intro-section intro-section--<?php echo esc_attr($background_color); ?> <?php echo esc_attr($layout_class); ?>">
    <div class="wrap">
        
        <?php if ($image) : ?>
            <div class="intro-section__grid">
                <div class="intro-section__image">
                    <?php echo wp_get_attachment_image($image['id'], 'full'); ?>
                </div>
                <div class="intro-section__content">
                    <?php if ($heading) : ?>
                        <h2 class="intro-section__heading"><?php echo esc_html($heading); ?></h2>
                    <?php endif; ?>
                    
                    <?php if ($content) : ?>
                        <div class="intro-section__text">
                            <?php echo wp_kses_post($content); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($button_text && $button_link) : ?>
                        <a href="<?php echo esc_url($button_link); ?>" class="button button--primary intro-section__button">
                            <?php echo esc_html($button_text); ?>
                        </a>
                    <?php else : ?>
                        <div style="background: red; color: white; padding: 10px;">
                            BUTTON NOT SHOWING - Check fields above
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php else : ?>
            <div class="intro-section__centered-content">
                <?php if ($heading) : ?>
                    <h2 class="intro-section__heading"><?php echo esc_html($heading); ?></h2>
                <?php endif; ?>
                
                <?php if ($content) : ?>
                    <div class="intro-section__text">
                        <?php echo wp_kses_post($content); ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($button_text && $button_link) : ?>
                    <a href="<?php echo esc_url($button_link); ?>" class="button button--primary intro-section__button">
                        <?php echo esc_html($button_text); ?>
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</section>