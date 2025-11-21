<?php
/**
 * XML Sitemap Generator
 *
 * Generates XML sitemaps with images for better SEO
 *
 * @package WPTravel
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register sitemap rewrite rules
 */
function wptravel_sitemap_rewrite_rules() {
    add_rewrite_rule('^sitemap\.xml$', 'index.php?wptravel_sitemap=main', 'top');
    add_rewrite_rule('^sitemap-posts\.xml$', 'index.php?wptravel_sitemap=posts', 'top');
    add_rewrite_rule('^sitemap-pages\.xml$', 'index.php?wptravel_sitemap=pages', 'top');
    add_rewrite_rule('^sitemap-categories\.xml$', 'index.php?wptravel_sitemap=categories', 'top');
}
add_action('init', 'wptravel_sitemap_rewrite_rules');

/**
 * Add query vars for sitemap
 */
function wptravel_sitemap_query_vars($vars) {
    $vars[] = 'wptravel_sitemap';
    return $vars;
}
add_filter('query_vars', 'wptravel_sitemap_query_vars');

/**
 * Handle sitemap requests
 */
function wptravel_handle_sitemap_request() {
    $sitemap_type = get_query_var('wptravel_sitemap');

    if (!$sitemap_type) {
        return;
    }

    // Set headers
    header('Content-Type: application/xml; charset=utf-8');
    header('X-Robots-Tag: noindex, follow');

    // Generate appropriate sitemap
    switch ($sitemap_type) {
        case 'main':
            wptravel_generate_sitemap_index();
            break;
        case 'posts':
            wptravel_generate_posts_sitemap();
            break;
        case 'pages':
            wptravel_generate_pages_sitemap();
            break;
        case 'categories':
            wptravel_generate_categories_sitemap();
            break;
    }

    exit;
}
add_action('template_redirect', 'wptravel_handle_sitemap_request');

/**
 * Generate main sitemap index
 */
function wptravel_generate_sitemap_index() {
    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $xml .= '<?xml-stylesheet type="text/xsl" href="' . esc_url(WPTRAVEL_THEME_URI . '/assets/css/sitemap.xsl') . '"?>' . "\n";
    $xml .= '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

    // Posts sitemap
    $posts_count = wp_count_posts('post');
    if ($posts_count->publish > 0) {
        $xml .= "\t<sitemap>\n";
        $xml .= "\t\t<loc>" . esc_url(home_url('/sitemap-posts.xml')) . "</loc>\n";
        $xml .= "\t\t<lastmod>" . get_lastpostmodified('gmt', 'post') . "</lastmod>\n";
        $xml .= "\t</sitemap>\n";
    }

    // Pages sitemap
    $pages_count = wp_count_posts('page');
    if ($pages_count->publish > 0) {
        $xml .= "\t<sitemap>\n";
        $xml .= "\t\t<loc>" . esc_url(home_url('/sitemap-pages.xml')) . "</loc>\n";
        $xml .= "\t\t<lastmod>" . get_lastpostmodified('gmt', 'page') . "</lastmod>\n";
        $xml .= "\t</sitemap>\n";
    }

    // Categories sitemap
    $categories = get_terms(['taxonomy' => 'category', 'hide_empty' => true]);
    if (!empty($categories) && !is_wp_error($categories)) {
        $xml .= "\t<sitemap>\n";
        $xml .= "\t\t<loc>" . esc_url(home_url('/sitemap-categories.xml')) . "</loc>\n";
        $xml .= "\t\t<lastmod>" . current_time('c') . "</lastmod>\n";
        $xml .= "\t</sitemap>\n";
    }

    $xml .= '</sitemapindex>';

    echo $xml;
}

/**
 * Generate posts sitemap with images
 */
function wptravel_generate_posts_sitemap() {
    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $xml .= '<?xml-stylesheet type="text/xsl" href="' . esc_url(WPTRAVEL_THEME_URI . '/assets/css/sitemap.xsl') . '"?>' . "\n";
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" ';
    $xml .= 'xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";

    // Get all published posts
    $posts = get_posts([
        'post_type' => 'post',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => 'modified',
        'order' => 'DESC'
    ]);

    foreach ($posts as $post) {
        setup_postdata($post);

        $xml .= "\t<url>\n";
        $xml .= "\t\t<loc>" . esc_url(get_permalink($post->ID)) . "</loc>\n";
        $xml .= "\t\t<lastmod>" . get_the_modified_date('c', $post->ID) . "</lastmod>\n";
        $xml .= "\t\t<changefreq>monthly</changefreq>\n";
        $xml .= "\t\t<priority>0.8</priority>\n";

        // Add featured image
        if (has_post_thumbnail($post->ID)) {
            $image_url = get_the_post_thumbnail_url($post->ID, 'full');
            $image_title = get_the_title($post->ID);

            $xml .= "\t\t<image:image>\n";
            $xml .= "\t\t\t<image:loc>" . esc_url($image_url) . "</image:loc>\n";
            $xml .= "\t\t\t<image:title>" . esc_xml($image_title) . "</image:title>\n";
            $xml .= "\t\t</image:image>\n";
        }

        // Add content images
        $content = get_post_field('post_content', $post->ID);
        preg_match_all('/<img[^>]+src=["\']([^"\']+)["\'][^>]*>/i', $content, $matches);

        if (!empty($matches[1])) {
            $content_images = array_slice(array_unique($matches[1]), 0, 5); // Max 5 images per post

            foreach ($content_images as $img_url) {
                $xml .= "\t\t<image:image>\n";
                $xml .= "\t\t\t<image:loc>" . esc_url($img_url) . "</image:loc>\n";
                $xml .= "\t\t</image:image>\n";
            }
        }

        $xml .= "\t</url>\n";
    }

    wp_reset_postdata();

    $xml .= '</urlset>';

    echo $xml;
}

/**
 * Generate pages sitemap
 */
function wptravel_generate_pages_sitemap() {
    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

    // Get all published pages
    $pages = get_posts([
        'post_type' => 'page',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => 'modified',
        'order' => 'DESC'
    ]);

    // Add homepage
    $xml .= "\t<url>\n";
    $xml .= "\t\t<loc>" . esc_url(home_url('/')) . "</loc>\n";
    $xml .= "\t\t<lastmod>" . get_lastpostmodified('gmt') . "</lastmod>\n";
    $xml .= "\t\t<changefreq>daily</changefreq>\n";
    $xml .= "\t\t<priority>1.0</priority>\n";
    $xml .= "\t</url>\n";

    foreach ($pages as $page) {
        $xml .= "\t<url>\n";
        $xml .= "\t\t<loc>" . esc_url(get_permalink($page->ID)) . "</loc>\n";
        $xml .= "\t\t<lastmod>" . get_the_modified_date('c', $page->ID) . "</lastmod>\n";
        $xml .= "\t\t<changefreq>monthly</changefreq>\n";
        $xml .= "\t\t<priority>0.6</priority>\n";
        $xml .= "\t</url>\n";
    }

    $xml .= '</urlset>';

    echo $xml;
}

/**
 * Generate categories sitemap
 */
function wptravel_generate_categories_sitemap() {
    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

    $categories = get_terms([
        'taxonomy' => 'category',
        'hide_empty' => true
    ]);

    if (!empty($categories) && !is_wp_error($categories)) {
        foreach ($categories as $category) {
            $xml .= "\t<url>\n";
            $xml .= "\t\t<loc>" . esc_url(get_term_link($category)) . "</loc>\n";
            $xml .= "\t\t<lastmod>" . current_time('c') . "</lastmod>\n";
            $xml .= "\t\t<changefreq>weekly</changefreq>\n";
            $xml .= "\t\t<priority>0.7</priority>\n";
            $xml .= "\t</url>\n";
        }
    }

    $xml .= '</urlset>';

    echo $xml;
}

/**
 * Add sitemap to robots.txt
 */
function wptravel_add_sitemap_to_robots($output) {
    $output .= "\n# XML Sitemap\n";
    $output .= 'Sitemap: ' . esc_url(home_url('/sitemap.xml')) . "\n";
    return $output;
}
add_filter('robots_txt', 'wptravel_add_sitemap_to_robots', 10, 1);

/**
 * Flush rewrite rules on theme activation
 */
function wptravel_sitemap_activation() {
    wptravel_sitemap_rewrite_rules();
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'wptravel_sitemap_activation');

/**
 * Helper function to escape XML special characters
 */
function esc_xml($string) {
    return htmlspecialchars($string, ENT_XML1 | ENT_QUOTES, 'UTF-8');
}

/**
 * Ping search engines when content is published
 */
function wptravel_ping_search_engines($post_id) {
    $post = get_post($post_id);

    // Only ping for published posts
    if ($post->post_status !== 'publish' || $post->post_type !== 'post') {
        return;
    }

    $sitemap_url = home_url('/sitemap.xml');

    // Ping Google
    $google_ping_url = 'https://www.google.com/ping?sitemap=' . urlencode($sitemap_url);
    wp_remote_get($google_ping_url, ['timeout' => 5, 'blocking' => false]);

    // Ping Bing
    $bing_ping_url = 'https://www.bing.com/ping?sitemap=' . urlencode($sitemap_url);
    wp_remote_get($bing_ping_url, ['timeout' => 5, 'blocking' => false]);
}
add_action('publish_post', 'wptravel_ping_search_engines');
add_action('publish_page', 'wptravel_ping_search_engines');

/**
 * Cache sitemap for better performance
 */
function wptravel_clear_sitemap_cache($post_id) {
    delete_transient('wptravel_sitemap_posts');
    delete_transient('wptravel_sitemap_pages');
    delete_transient('wptravel_sitemap_categories');
}
add_action('save_post', 'wptravel_clear_sitemap_cache');
add_action('delete_post', 'wptravel_clear_sitemap_cache');
