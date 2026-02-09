<?php

/**
 * Block Template: Text Left, Video Right (Text Left, Video Right)
 * Path: template-parts/blocks/text-left-video-right.php
 *
 * Static Text (intro & main heading/content) on left,
 * Video (with static intro/button (configurable URL)) on right.
 *
 * Required ACF Fields:
 * - youtube_url (URL)
 * - button_url (URL) - For the video's button
 */

// Get field values from ACF
$video_url = get_field('youtube_url');
$button_url = get_field('button_url') ?: '#'; // Default to # if empty

// Static Content
$static_intro_line = get_field('intro_line') ?: "How we work";
$static_main_heading = get_field('main_heading') ?: "Find the life you want, right here";
$static_text_content = get_field('text_content') ?: "At Harbor, we believe in treating the whole person. This means considering the mental and physical aspects of your health - and from there, providing a holistic route to optimal wellness.";

$block_id = 'text-left-video-right-' . esc_attr($block['id']);
$classes = 'acf-custom-video-block-section acf-block-text-left-video-right';
if (!empty($block['className'])) {
    $classes .= ' ' . esc_attr($block['className']);
}
?>
<div id="<?php echo esc_attr($block_id); ?>" class="<?php echo esc_attr($classes); ?>">
    <div class="block-inner-content-flex-wrapper">
        <div class="text-column-flex">
            <h5 class="intro-text-line"><?php echo nl2br(esc_html($static_intro_line)); ?></h5>
            <h3 class="block-main-heading"><?php echo esc_html($static_main_heading); ?></h3>
            <div class="text-content-area">
                <p><?php echo nl2br(esc_html($static_text_content)); ?></p>
            </div>
        </div>
        <div class="video-column-flex">
            <?php if ($video_url || $is_preview) : ?>
                <div class="video-embed-container-wrapper">
                    <div class="video-embed-container">
                        <?php if ($video_url) : ?>
                            <?php echo wp_oembed_get(esc_url($video_url)); ?>
                        <?php elseif ($is_preview) : ?>
                            <div class="acf-placeholder video-placeholder-for-overlay">Enter YouTube URL (right column).</div>
                        <?php endif; ?>
                        <div class="video-overlay-content video-section-header">
                            <h3 class="video-section-title">A window into our world: Harbor Home</h3>
                            <a href="<?php echo esc_url($button_url); ?>" class="acf-block-button">Take a Tour &rarr;</a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>