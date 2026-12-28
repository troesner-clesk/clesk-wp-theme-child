<?php
if (!defined('ABSPATH')) exit;
/**
 * Clesk WP Child Theme
 *
 * HOW TO USE THIS CHILD THEME:
 *
 * 1. DESIGN TOKENS
 *    Edit custom.css to override colors, fonts, spacing, etc.
 *    Every CSS variable you don't set inherits from the parent
 *    theme automatically. No build step needed.
 *
 * 2. COMPONENTS
 *    Choose the available components in the admin: Clesk WP Theme → Components.
 *
 * 3. COMPONENT OVERRIDES
 *    To modify a component's HTML, copy it from the parent:
 *      cp ../clesk-wp-theme/components/hero/hero.php components/hero/hero.php
 *    The child theme version will be used automatically.
 *
 * 4. CUSTOM FONTS
 *    Put the font files into this theme, add @font-face in custom.css and set
 *    --font-heading and --font-body. Files on your own server also spare your
 *    visitors a request to Google, which matters for the GDPR.
 *
 * 5. HEADER & FOOTER
 *    Choose variants in admin: Clesk WP Theme → Header & Footer.
 *    To override a header/footer template, copy from parent's template-parts/.
 *
 * @package Clesk_WP_Child_Theme
 */

/**
 * Load custom.css after the stylesheet of the parent theme
 */
function clesk_child_enqueue_styles() {
    $child_dir = get_stylesheet_directory();
    $child_uri = get_stylesheet_directory_uri();

    if (file_exists($child_dir . '/custom.css')) {
        wp_enqueue_style(
            'clesk-child-style',
            $child_uri . '/custom.css',
            array('clesk-style'),
            filemtime($child_dir . '/custom.css')
        );
    }
}
add_action('wp_enqueue_scripts', 'clesk_child_enqueue_styles', 20);

/*
 * Optional: preselect components for a new website.
 *
 * All 23 components are available from the start. Editors get a shorter list if
 * you switch off what the project does not need, either in the admin under
 * Clesk WP Theme → Components or here, before the first page is built:
 *
 * function clesk_child_set_active_components() {
 *     if (get_option('clesk_active_components') === false) {
 *         update_option('clesk_active_components', array('hero', 'text_image', 'features', 'cta'));
 *     }
 * }
 * add_action('after_switch_theme', 'clesk_child_set_active_components');
 *
 * Available: hero, text_image, cta, faq, features, text_block, testimonials,
 * logo_cloud, stats, spacer_divider, banner, cards_grid, team, steps, timeline,
 * video, gallery, blog_teaser, contact_form, newsletter, pricing, map, tabs
 */

/*
 * =====================================================
 * ADD YOUR CUSTOM FUNCTIONS BELOW
 * =====================================================
 *
 * Examples:
 *
 * // Add custom image sizes
 * function clesk_child_image_sizes() {
 *     add_image_size('card-thumbnail', 600, 400, true);
 * }
 * add_action('after_setup_theme', 'clesk_child_image_sizes');
 *
 * // Register a custom post type (better: use a separate plugin)
 */
