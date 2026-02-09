<?php

/**
 * Block Template: Double Video
 * Path: template-parts/blocks/double-video.php
 *
 * Displays two YouTube videos side by side.
 * Each video has the static "A window into our world" text and
 * "Take a Tour" button overlay with a configurable URL.
 *
 * Required ACF Fields:
 * - youtube_url_1 (URL)
 * - youtube_url_2 (URL)
 * - button_url_1 (URL) - For the first video's button
 * - button_url_2 (URL) - For the second video's button
 */

// Get field values from ACF
$video_url_1 = get_field('youtube_url_1');
$video_url_2 = get_field('youtube_url_2');
$button_url_1 = get_field('button_url_1') ?: '#'; // Default to # if empty
$button_url_2 = get_field('button_url_2') ?: '#'; // Default to # if empty

$block_id = 'double-video-' . esc_attr($block['id']);
$classes = 'acf-custom-video-block-section acf-block-double-video';
if (!empty($block['className'])) {
    $classes .= ' ' . esc_attr($block['className']);
}
?>
<div id="<?php echo esc_attr($block_id); ?>" class="<?php echo esc_attr($classes); ?>">
    <div class="block-inner-content">
        <div class="video-columns-container">
            <div class="video-column video-column-1">
                <div class="video-embed-container">
                    <?php if ($video_url_1) : ?>
                        <?php echo wp_oembed_get(esc_url($video_url_1)); ?>
                    <?php elseif ($is_preview) : ?>
                        <div class="acf-placeholder video-placeholder-for-overlay">Enter URL for first video.</div>
                    <?php endif; ?>
                    <div class="video-overlay-content video-section-header">
                        <h3 class="video-section-title">A window into our world: Harbor Home</h3>
                        <a href="<?php echo esc_url($button_url_1); ?>" class="acf-block-button">Take a Tour &rarr;</a>
                    </div>
                </div>
            </div>
            <div class="video-column video-column-2">
                <div class="video-embed-container">
                    <?php if ($video_url_2) : ?>
                        <?php echo wp_oembed_get(esc_url($video_url_2)); ?>
                    <?php elseif ($is_preview) : ?>
                        <div class="acf-placeholder video-placeholder-for-overlay">Enter URL for second video.</div>
                    <?php endif; ?>
                    <div class="video-overlay-content video-section-header">
                        <h3 class="video-section-title">A window into our world: Harbor Home</h3>
                        <a href="<?php echo esc_url($button_url_2); ?>" class="acf-block-button">Take a Tour &rarr;</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>