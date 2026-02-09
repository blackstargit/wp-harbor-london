<?php
/**
 * Plugin Name: Custom Video Blocks
 * Description: Adds custom ACF video blocks for YouTube embeds.
 * Version: 1.2.5
 * Author:  BrainsDev
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

// ADD THIS BLOCK REGISTRATION CODE:
add_action('init', 'my_plugin_acf_init_video_blocks', 20);
function my_plugin_acf_init_video_blocks() {

    // Check if ACF's block registration function exists
    if (function_exists('acf_register_block_type')) {

        // Block 1: Double Video
        acf_register_block_type(array(
            'name'              => 'double-video-unique', // Unique machine-readable name
            'title'             => __('Double Video Unique'), // User-friendly title in editor
            'description'       => __('Displays two YouTube videos side by side.'),
            'render_template'   => plugin_dir_path(__FILE__) . 'template-parts/blocks/double-video.php',
            'category'          => 'common', // Category in the block inserter
            'icon'              => 'video-alt3', // WordPress Dashicon name or SVG
            'keywords'          => array('video', 'youtube', 'double', 'embed'), // Search terms
            'mode'              => 'edit', // Show ACF fields in the editor sidebar or directly
            'supports'          => array( 'align' => false ), // Optional: disable default Gutenberg alignment
        ));

       // Block 2: Text Top Video Bottom
        acf_register_block_type(array(
            'name'              => 'text-top-video-bottom-unique',
            'title'             => __('Text Top Video Bottom Unique'),
            'description'       => __('Text content above a single video.'),
            'render_template'   => plugin_dir_path(__FILE__) . 'template-parts/blocks/text-top-video-bottom.php',
            'category'          => 'media',
            'icon'              => 'editor-alignleft',
            'keywords'          => array('video', 'youtube', 'text', 'layout'),
            'mode'              => 'edit',
        ));

        // Block 3: Text Bottom Video Top
        acf_register_block_type(array(
            'name'              => 'text-bottom-video-top-unique',
            'title'             => __('Text Bottom Video Top Unique'),
            'description'       => __('A single video with text content below it.'),
            'render_template'   => plugin_dir_path(__FILE__) . 'template-parts/blocks/text-bottom-video-top.php',
            'category'          => 'media',
            'icon'              => 'editor-alignleft', // Change icon as needed
            'keywords'          => array('video', 'youtube', 'text', 'layout'),
            'mode'              => 'edit',
        ));

        // Block 4: Text Right Video Left
        acf_register_block_type(array(
            'name'              => 'text-right-video-left-unique',
            'title'             => __('Text Right, Video Left Unique'),
            'description'       => __('Video on the left, text on the right.'),
            'render_template'   => plugin_dir_path(__FILE__) . 'template-parts/blocks/text-right-video-left.php',
            'category'          => 'media',
            'icon'              => 'align-pull-left', // Example icon
            'keywords'          => array('video', 'youtube', 'text', 'columns'),
            'mode'              => 'edit',
        ));

        // Block 5: Text on Left Video on Right
        acf_register_block_type(array(
            'name'              => 'text-left-video-right-unique',
            'title'             => __('Text Left, Video Right Unique'),
            'description'       => __('Text on the left, video on the right.'),
            'render_template'   => plugin_dir_path(__FILE__) . 'template-parts/blocks/text-left-video-right.php',
            'category'          => 'media',
            'icon'              => 'align-pull-right', // Example icon
            'keywords'          => array('video', 'youtube', 'text', 'columns'),
            'mode'              => 'edit',
        ));

        // You can add registrations for any other blocks here,
        // following the same pattern and ensuring the 'name' is unique
        // and 'render_template' path is correct.
        
        // Add this temporarily for debugging:
	add_filter( 'allowed_block_types_all', 'my_plugin_log_allowed_blocks', 9999, 2 );
	function my_plugin_log_allowed_blocks( $allowed_block_types, $editor_context ) {
    // Check if it's an array; if true, all blocks are allowed.
    if ( true === $allowed_block_types ) {
        error_log( 'All block types are allowed.' );
        return $allowed_block_types;
    }

    // If it's an array of block names
    if ( is_array( $allowed_block_types ) ) {
        error_log( 'Allowed block types list: ' . print_r( $allowed_block_types, true ) );
        // Check specifically for one of your blocks
        if ( ! in_array( 'acf/double-video-unique', $allowed_block_types ) ) {
            error_log( '!!! CUSTOM BLOCK acf/double-video-unique IS NOT in the allowed list by the theme!!!' );
        }
    } else {
        error_log( 'Allowed block types is not an array or true: ' . gettype($allowed_block_types) );
    }
    return $allowed_block_types;
}
    }
}

function my_plugin_add_custom_blocks_to_allowed_list( $allowed_block_types, $editor_context ) {
    // Define the list of your custom block names (ensure these match your 'name' parameters exactly)
    $my_custom_blocks = array(
        'acf/double-video-unique',
        'acf/text-top-video-bottom-unique',
        'acf/text-bottom-video-top-unique',
        'acf/text-right-video-left-unique',
        'acf/text-left-video-right-unique',
        // Add any other custom block names from your plugin here
    );

    // Check if the theme is returning a specific array of allowed blocks
    // (which your debug log confirms it is)
    if ( is_array( $allowed_block_types ) ) {
        // Merge your custom blocks into the theme's allowed list
        // array_unique ensures no duplicates if by some chance one was already there
        $allowed_block_types = array_unique( array_merge( $allowed_block_types, $my_custom_blocks ) );
        // error_log('[My Plugin] Modified allowed blocks. New list: ' . print_r($allowed_block_types, true)); // For debugging this function
    }
    // If $allowed_block_types was true (all blocks allowed), we don't need to do anything.
    // If it was false (no blocks allowed), this approach wouldn't help anyway.

    return $allowed_block_types;
}
// Use a very late priority to try and run AFTER the theme has set its list.
// The editor_context check makes sure we only modify for block editor, not widget screen if it behaves differently
if ( isset( $editor_context->post ) ) { // Check if we are in a post editor context
     add_filter( 'allowed_block_types_all', 'my_plugin_add_custom_blocks_to_allowed_list', 99999, 2 );
} else { // For widget editor or other contexts, you might need a different check or apply more broadly
     add_filter( 'allowed_block_types_all', 'my_plugin_add_custom_blocks_to_allowed_list', 99999, 2 );
}

/**
 * Enqueue block assets for both frontend and editor.
 */
function my_plugin_video_blocks_enqueue_assets() {
    // Enqueue the stylesheet
    wp_enqueue_style(
        'my-acf-video-blocks-style', // Unique handle for the stylesheet
        plugin_dir_url(__FILE__) . 'css/acf-video-blocks-style.css', // Path to the CSS file
        array(), // Dependencies (e.g., if it depended on another stylesheet)
        filemtime(plugin_dir_path(__FILE__) . 'css/acf-video-blocks-style.css') // Version number (uses file modification time to bust cache)
    );
}
// Hook to load assets on both frontend and in the block editor
add_action('enqueue_block_assets', 'my_plugin_video_blocks_enqueue_assets');
?>