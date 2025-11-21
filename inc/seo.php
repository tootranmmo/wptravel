<?php
/**
 * SEO Functions
 *
 * Handles Open Graph, Twitter Cards, Canonical URLs, and Meta Robots
 *
 * @package WPTravel
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add Open Graph meta tags
 */
function wptravel_open_graph_tags() {
    if (is_singular()) {
        global $post;
        setup_postdata($post);

        $title = get_the_title();
        $description = get_the_excerpt() ?: wp_trim_words(strip_tags(get_the_content()), 30);
        $url = get_permalink();
        $site_name = get_bloginfo('name');
        $locale = get_locale();

        // Get featured image or fallback
        $image = '';
        if (has_post_thumbnail()) {
            $image = get_the_post_thumbnail_url($post->ID, 'wptravel-large');
        } else {
            $image = WPTRAVEL_THEME_URI . '/assets/images/default-og.jpg';
        }

        echo "\n<!-- Open Graph Meta Tags -->\n";
        echo '<meta property="og:type" content="article" />' . "\n";
        echo '<meta property="og:title" content="' . esc_attr($title) . '" />' . "\n";
        echo '<meta property="og:description" content="' . esc_attr($description) . '" />' . "\n";
        echo '<meta property="og:url" content="' . esc_url($url) . '" />' . "\n";
        echo '<meta property="og:site_name" content="' . esc_attr($site_name) . '" />' . "\n";
        echo '<meta property="og:locale" content="' . esc_attr($locale) . '" />' . "\n";
        echo '<meta property="og:image" content="' . esc_url($image) . '" />' . "\n";
        echo '<meta property="og:image:width" content="1200" />' . "\n";
        echo '<meta property="og:image:height" content="630" />' . "\n";
        echo '<meta property="article:published_time" content="' . esc_attr(get_the_date('c')) . '" />' . "\n";
        echo '<meta property="article:modified_time" content="' . esc_attr(get_the_modified_date('c')) . '" />' . "\n";
        echo '<meta property="article:author" content="' . esc_attr(get_the_author()) . '" />' . "\n";

        // Categories
        $categories = get_the_category();
        if ($categories) {
            foreach ($categories as $category) {
                echo '<meta property="article:section" content="' . esc_attr($category->name) . '" />' . "\n";
            }
        }

        // Tags
        $tags = get_the_tags();
        if ($tags) {
            foreach ($tags as $tag) {
                echo '<meta property="article:tag" content="' . esc_attr($tag->name) . '" />' . "\n";
            }
        }

        wp_reset_postdata();
    } else {
        // Homepage or archive
        $title = is_home() ? get_bloginfo('name') : wp_get_document_title();
        $description = get_bloginfo('description');
        $url = is_home() ? home_url('/') : get_permalink();
        $image = WPTRAVEL_THEME_URI . '/assets/images/default-og.jpg';

        echo "\n<!-- Open Graph Meta Tags -->\n";
        echo '<meta property="og:type" content="website" />' . "\n";
        echo '<meta property="og:title" content="' . esc_attr($title) . '" />' . "\n";
        echo '<meta property="og:description" content="' . esc_attr($description) . '" />' . "\n";
        echo '<meta property="og:url" content="' . esc_url($url) . '" />' . "\n";
        echo '<meta property="og:site_name" content="' . esc_attr(get_bloginfo('name')) . '" />' . "\n";
        echo '<meta property="og:image" content="' . esc_url($image) . '" />' . "\n";
    }
}
add_action('wp_head', 'wptravel_open_graph_tags', 5);

/**
 * Add Twitter Card meta tags
 */
function wptravel_twitter_card_tags() {
    if (is_singular()) {
        global $post;
        setup_postdata($post);

        $title = get_the_title();
        $description = get_the_excerpt() ?: wp_trim_words(strip_tags(get_the_content()), 30);
        $image = has_post_thumbnail()
            ? get_the_post_thumbnail_url($post->ID, 'wptravel-large')
            : WPTRAVEL_THEME_URI . '/assets/images/default-og.jpg';

        echo "\n<!-- Twitter Card Meta Tags -->\n";
        echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";
        echo '<meta name="twitter:title" content="' . esc_attr($title) . '" />' . "\n";
        echo '<meta name="twitter:description" content="' . esc_attr($description) . '" />' . "\n";
        echo '<meta name="twitter:image" content="' . esc_url($image) . '" />' . "\n";

        $twitter_username = get_theme_mod('wptravel_twitter_username');
        if ($twitter_username) {
            echo '<meta name="twitter:site" content="@' . esc_attr($twitter_username) . '" />' . "\n";
            echo '<meta name="twitter:creator" content="@' . esc_attr($twitter_username) . '" />' . "\n";
        }

        wp_reset_postdata();
    } else {
        $title = is_home() ? get_bloginfo('name') : wp_get_document_title();
        $description = get_bloginfo('description');
        $image = WPTRAVEL_THEME_URI . '/assets/images/default-og.jpg';

        echo "\n<!-- Twitter Card Meta Tags -->\n";
        echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";
        echo '<meta name="twitter:title" content="' . esc_attr($title) . '" />' . "\n";
        echo '<meta name="twitter:description" content="' . esc_attr($description) . '" />' . "\n";
        echo '<meta name="twitter:image" content="' . esc_url($image) . '" />' . "\n";
    }
}
add_action('wp_head', 'wptravel_twitter_card_tags', 5);

/**
 * Add canonical URL
 */
function wptravel_canonical_url() {
    if (is_singular()) {
        echo '<link rel="canonical" href="' . esc_url(get_permalink()) . '" />' . "\n";
    } elseif (is_category() || is_tag() || is_tax()) {
        echo '<link rel="canonical" href="' . esc_url(get_term_link(get_queried_object())) . '" />' . "\n";
    } elseif (is_author()) {
        echo '<link rel="canonical" href="' . esc_url(get_author_posts_url(get_the_author_meta('ID'))) . '" />' . "\n";
    } elseif (is_home() || is_front_page()) {
        echo '<link rel="canonical" href="' . esc_url(home_url('/')) . '" />' . "\n";
    }
}
add_action('wp_head', 'wptravel_canonical_url', 1);

/**
 * Add meta robots tag
 */
function wptravel_meta_robots() {
    $robots = [];

    if (is_singular()) {
        // Allow indexing of single posts by default
        $robots[] = 'index';
        $robots[] = 'follow';
        $robots[] = 'max-snippet:-1';
        $robots[] = 'max-image-preview:large';
        $robots[] = 'max-video-preview:-1';
    } elseif (is_archive() || is_home()) {
        // Allow indexing of archives
        $robots[] = 'index';
        $robots[] = 'follow';
    } elseif (is_search()) {
        // Don't index search results
        $robots[] = 'noindex';
        $robots[] = 'follow';
    } elseif (is_404()) {
        // Don't index 404 pages
        $robots[] = 'noindex';
        $robots[] = 'nofollow';
    }

    if (!empty($robots)) {
        echo '<meta name="robots" content="' . esc_attr(implode(', ', $robots)) . '" />' . "\n";
    }
}
add_action('wp_head', 'wptravel_meta_robots', 1);

/**
 * Add meta description
 */
function wptravel_meta_description() {
    $description = '';

    if (is_singular()) {
        global $post;
        $description = get_the_excerpt() ?: wp_trim_words(strip_tags(get_the_content()), 30);
    } elseif (is_category() || is_tag() || is_tax()) {
        $description = term_description();
    } elseif (is_home() || is_front_page()) {
        $description = get_bloginfo('description');
    }

    if ($description) {
        echo '<meta name="description" content="' . esc_attr(wp_strip_all_tags($description)) . '" />' . "\n";
    }
}
add_action('wp_head', 'wptravel_meta_description', 1);

/**
 * Add viewport meta tag for mobile responsiveness
 */
function wptravel_viewport_meta() {
    echo '<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />' . "\n";
}
add_action('wp_head', 'wptravel_viewport_meta', 0);

/**
 * Add theme color for mobile browsers
 */
function wptravel_theme_color() {
    echo '<meta name="theme-color" content="#0284c7" />' . "\n";
    echo '<meta name="theme-color" content="#1e293b" media="(prefers-color-scheme: dark)" />' . "\n";
}
add_action('wp_head', 'wptravel_theme_color', 1);

/**
 * Add structured data breadcrumbs
 */
function wptravel_breadcrumb_schema() {
    if (!is_singular() || is_front_page()) {
        return;
    }

    global $post;
    $breadcrumbs = [
        [
            'name' => get_bloginfo('name'),
            'url' => home_url('/')
        ]
    ];

    // Add categories
    $categories = get_the_category();
    if ($categories) {
        $category = $categories[0];
        $breadcrumbs[] = [
            'name' => $category->name,
            'url' => get_category_link($category->term_id)
        ];
    }

    // Add current post
    $breadcrumbs[] = [
        'name' => get_the_title(),
        'url' => get_permalink()
    ];

    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => []
    ];

    foreach ($breadcrumbs as $index => $crumb) {
        $schema['itemListElement'][] = [
            '@type' => 'ListItem',
            'position' => $index + 1,
            'name' => $crumb['name'],
            'item' => $crumb['url']
        ];
    }

    echo "\n" . '<script type="application/ld+json">' . "\n";
    echo wp_json_encode($schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    echo "\n" . '</script>' . "\n";
}
add_action('wp_head', 'wptravel_breadcrumb_schema', 10);
