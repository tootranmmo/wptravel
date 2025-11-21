<?php
/**
 * WP Travel Blog Theme Functions
 *
 * @package WPTravel
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Theme constants
define('WPTRAVEL_VERSION', '1.0.0');
define('WPTRAVEL_THEME_DIR', get_template_directory());
define('WPTRAVEL_THEME_URI', get_template_directory_uri());

/**
 * Theme Setup
 */
function wptravel_setup() {
    // Make theme available for translation
    load_theme_textdomain('wptravel', WPTRAVEL_THEME_DIR . '/languages');

    // Add default posts and comments RSS feed links to head
    add_theme_support('automatic-feed-links');

    // Let WordPress manage the document title
    add_theme_support('title-tag');

    // Enable support for Post Thumbnails
    add_theme_support('post-thumbnails');
    set_post_thumbnail_size(1200, 630, true); // For Open Graph images

    // Register navigation menus
    register_nav_menus([
        'primary' => esc_html__('Primary Menu', 'wptravel'),
        'footer' => esc_html__('Footer Menu', 'wptravel'),
    ]);

    // Switch default core markup for search form, comment form, and comments
    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ]);

    // Add theme support for selective refresh for widgets
    add_theme_support('customize-selective-refresh-widgets');

    // Add support for core custom logo
    add_theme_support('custom-logo', [
        'height' => 60,
        'width' => 250,
        'flex-height' => true,
        'flex-width' => true,
    ]);

    // Add support for wide and full alignment
    add_theme_support('align-wide');

    // Add support for editor styles
    add_theme_support('editor-styles');
    add_editor_style('assets/css/editor-style.css');

    // Add support for responsive embeds
    add_theme_support('responsive-embeds');
}
add_action('after_setup_theme', 'wptravel_setup');

/**
 * Set the content width in pixels
 */
function wptravel_content_width() {
    $GLOBALS['content_width'] = apply_filters('wptravel_content_width', 1200);
}
add_action('after_setup_theme', 'wptravel_content_width', 0);

/**
 * Enqueue scripts and styles
 */
function wptravel_scripts() {
    // Tailwind CSS (compiled)
    wp_enqueue_style(
        'wptravel-style',
        WPTRAVEL_THEME_URI . '/assets/css/style.css',
        [],
        WPTRAVEL_VERSION
    );

    // Dark Mode script (vanilla JS, no jQuery)
    wp_enqueue_script(
        'wptravel-dark-mode',
        WPTRAVEL_THEME_URI . '/assets/js/dark-mode.js',
        [],
        WPTRAVEL_VERSION,
        true
    );

    // Main theme script
    wp_enqueue_script(
        'wptravel-main',
        WPTRAVEL_THEME_URI . '/assets/js/main.js',
        [],
        WPTRAVEL_VERSION,
        true
    );

    // Star Rating script
    wp_enqueue_script(
        'wptravel-rating',
        WPTRAVEL_THEME_URI . '/assets/js/rating.js',
        [],
        WPTRAVEL_VERSION,
        true
    );

    // Localize script for AJAX
    wp_localize_script('wptravel-rating', 'wptravel', [
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('wptravel_nonce'),
    ]);

    // Comment reply script
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'wptravel_scripts');

/**
 * Add resource hints for performance
 */
function wptravel_resource_hints($urls, $relation_type) {
    if ('preconnect' === $relation_type) {
        $urls[] = [
            'href' => 'https://fonts.googleapis.com',
            'crossorigin',
        ];
        $urls[] = [
            'href' => 'https://fonts.gstatic.com',
            'crossorigin',
        ];
    }

    if ('dns-prefetch' === $relation_type) {
        $urls[] = 'https://fonts.googleapis.com';
        $urls[] = 'https://fonts.gstatic.com';
    }

    return $urls;
}
add_filter('wp_resource_hints', 'wptravel_resource_hints', 10, 2);

/**
 * Add critical CSS inline
 */
function wptravel_critical_css() {
    // Critical CSS for above-the-fold content
    $critical_css = "
    body{margin:0;font-family:system-ui,-apple-system,sans-serif}
    .hero-section{background:linear-gradient(135deg,#0284c7,#0369a1);color:#fff;padding:4rem 1rem}
    .search-bar{max-width:48rem;margin:0 auto;background:#fff;border-radius:0.5rem;box-shadow:0 25px 50px -12px rgba(0,0,0,0.25)}
    @media(prefers-color-scheme:dark){body{background:#111827;color:#f3f4f6}}
    ";

    echo '<style id="wptravel-critical-css">' . wp_strip_all_tags($critical_css) . '</style>';
}
add_action('wp_head', 'wptravel_critical_css', 1);

/**
 * Register widget areas
 */
function wptravel_widgets_init() {
    register_sidebar([
        'name' => esc_html__('Sidebar', 'wptravel'),
        'id' => 'sidebar-1',
        'description' => esc_html__('Add widgets here.', 'wptravel'),
        'before_widget' => '<section id="%1$s" class="widget %2$s bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6 mb-6">',
        'after_widget' => '</section>',
        'before_title' => '<h2 class="widget-title text-xl font-bold text-gray-900 dark:text-gray-100 mb-4">',
        'after_title' => '</h2>',
    ]);

    register_sidebar([
        'name' => esc_html__('Footer Column 1', 'wptravel'),
        'id' => 'footer-1',
        'description' => esc_html__('Add widgets here.', 'wptravel'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h3 class="widget-title text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">',
        'after_title' => '</h3>',
    ]);

    register_sidebar([
        'name' => esc_html__('Footer Column 2', 'wptravel'),
        'id' => 'footer-2',
        'description' => esc_html__('Add widgets here.', 'wptravel'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h3 class="widget-title text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">',
        'after_title' => '</h3>',
    ]);

    register_sidebar([
        'name' => esc_html__('Footer Column 3', 'wptravel'),
        'id' => 'footer-3',
        'description' => esc_html__('Add widgets here.', 'wptravel'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h3 class="widget-title text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">',
        'after_title' => '</h3>',
    ]);
}
add_action('widgets_init', 'wptravel_widgets_init');

/**
 * Include required files
 */
require_once WPTRAVEL_THEME_DIR . '/inc/seo.php';
require_once WPTRAVEL_THEME_DIR . '/inc/schema.php';
require_once WPTRAVEL_THEME_DIR . '/inc/performance.php';
require_once WPTRAVEL_THEME_DIR . '/inc/rating-system.php';
require_once WPTRAVEL_THEME_DIR . '/inc/sitemap.php';
require_once WPTRAVEL_THEME_DIR . '/inc/github-updater.php';
require_once WPTRAVEL_THEME_DIR . '/inc/template-functions.php';

/**
 * Custom post meta for travel-specific features
 */
function wptravel_register_meta() {
    register_post_meta('post', 'wptravel_destination', [
        'type' => 'string',
        'description' => 'Travel destination',
        'single' => true,
        'show_in_rest' => true,
    ]);

    register_post_meta('post', 'wptravel_duration', [
        'type' => 'string',
        'description' => 'Trip duration',
        'single' => true,
        'show_in_rest' => true,
    ]);

    register_post_meta('post', 'wptravel_rating', [
        'type' => 'number',
        'description' => 'Post rating',
        'single' => true,
        'show_in_rest' => true,
        'default' => 0,
    ]);

    register_post_meta('post', 'wptravel_rating_count', [
        'type' => 'number',
        'description' => 'Number of ratings',
        'single' => true,
        'show_in_rest' => true,
        'default' => 0,
    ]);
}
add_action('init', 'wptravel_register_meta');

/**
 * Add custom image sizes for WebP conversion
 */
add_image_size('wptravel-large', 1200, 630, true);
add_image_size('wptravel-medium', 800, 600, true);
add_image_size('wptravel-thumbnail', 400, 300, true);

/**
 * Add body classes for better styling control
 */
function wptravel_body_classes($classes) {
    if (!is_singular()) {
        $classes[] = 'hfeed';
    }

    if (is_home() || is_front_page()) {
        $classes[] = 'homepage';
    }

    return $classes;
}
add_filter('body_class', 'wptravel_body_classes');

/**
 * Custom excerpt length
 */
function wptravel_excerpt_length($length) {
    return 30;
}
add_filter('excerpt_length', 'wptravel_excerpt_length', 999);

/**
 * Custom excerpt more text
 */
function wptravel_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'wptravel_excerpt_more');

/**
 * Add async/defer to scripts for performance
 */
function wptravel_script_loader_tag($tag, $handle, $src) {
    $async_scripts = ['wptravel-dark-mode', 'wptravel-main', 'wptravel-rating'];

    if (in_array($handle, $async_scripts)) {
        return str_replace(' src', ' defer src', $tag);
    }

    return $tag;
}
add_filter('script_loader_tag', 'wptravel_script_loader_tag', 10, 3);

/**
 * Remove jQuery migrate for performance (if not needed)
 */
function wptravel_remove_jquery_migrate($scripts) {
    if (!is_admin() && isset($scripts->registered['jquery'])) {
        $script = $scripts->registered['jquery'];

        if ($script->deps) {
            $script->deps = array_diff($script->deps, ['jquery-migrate']);
        }
    }
}
add_action('wp_default_scripts', 'wptravel_remove_jquery_migrate');

/**
 * Disable emoji scripts for performance
 */
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('admin_print_scripts', 'print_emoji_detection_script');
remove_action('admin_print_styles', 'print_emoji_styles');
