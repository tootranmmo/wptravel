<?php
/**
 * Template Helper Functions
 *
 * Common functions used across templates
 *
 * @package WPTravel
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Get site statistics for dashboard
 */
function wptravel_get_site_stats() {
    return [
        'total_posts' => wp_count_posts('post')->publish,
        'total_categories' => wp_count_terms(['taxonomy' => 'category', 'hide_empty' => false]),
        'total_comments' => wp_count_comments()->approved,
        'total_views' => get_option('wptravel_total_views', 0),
    ];
}

/**
 * Track post views
 */
function wptravel_track_post_views($post_id = null) {
    if (!$post_id) {
        $post_id = get_the_ID();
    }

    if (!$post_id || is_preview()) {
        return;
    }

    $views = get_post_meta($post_id, 'wptravel_views', true);
    $views = $views ? intval($views) + 1 : 1;

    update_post_meta($post_id, 'wptravel_views', $views);

    // Update total views
    $total_views = get_option('wptravel_total_views', 0);
    update_option('wptravel_total_views', intval($total_views) + 1);
}

/**
 * Get post views count
 */
function wptravel_get_post_views($post_id = null) {
    if (!$post_id) {
        $post_id = get_the_ID();
    }

    $views = get_post_meta($post_id, 'wptravel_views', true);
    return $views ? intval($views) : 0;
}

/**
 * Display post views
 */
function wptravel_display_post_views($post_id = null) {
    $views = wptravel_get_post_views($post_id);
    $text = sprintf(_n('%s view', '%s views', $views, 'wptravel'), number_format($views));

    return '<span class="post-views">' . esc_html($text) . '</span>';
}

/**
 * Get reading time estimate
 */
function wptravel_get_reading_time($post_id = null) {
    if (!$post_id) {
        $post_id = get_the_ID();
    }

    $content = get_post_field('post_content', $post_id);
    $word_count = str_word_count(strip_tags($content));
    $reading_time = ceil($word_count / 200); // Average reading speed: 200 words/minute

    return $reading_time;
}

/**
 * Display reading time
 */
function wptravel_display_reading_time($post_id = null) {
    $time = wptravel_get_reading_time($post_id);
    $text = sprintf(_n('%s min read', '%s min read', $time, 'wptravel'), $time);

    return '<span class="reading-time">' . esc_html($text) . '</span>';
}

/**
 * Display post meta information
 */
function wptravel_post_meta($post_id = null) {
    if (!$post_id) {
        $post_id = get_the_ID();
    }

    ob_start();
    ?>
    <div class="post-meta">
        <span class="post-author">
            <svg class="inline-block w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            <?php printf(
                esc_html__('By %s', 'wptravel'),
                '<a href="' . esc_url(get_author_posts_url(get_the_author_meta('ID'))) . '" class="hover:text-primary-600 dark:hover:text-primary-400">' . esc_html(get_the_author()) . '</a>'
            ); ?>
        </span>
        <span class="post-separator mx-2">•</span>
        <span class="post-date">
            <svg class="inline-block w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                <?php echo esc_html(get_the_date()); ?>
            </time>
        </span>
        <span class="post-separator mx-2">•</span>
        <span class="reading-time">
            <svg class="inline-block w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <?php echo wptravel_display_reading_time($post_id); ?>
        </span>
        <?php if (!is_singular()) : ?>
            <span class="post-separator mx-2">•</span>
            <span class="post-comments">
                <svg class="inline-block w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
                <?php comments_number(
                    esc_html__('No comments', 'wptravel'),
                    esc_html__('1 comment', 'wptravel'),
                    esc_html__('% comments', 'wptravel')
                ); ?>
            </span>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}

/**
 * Get popular posts
 */
function wptravel_get_popular_posts($limit = 5) {
    $args = [
        'post_type' => 'post',
        'posts_per_page' => $limit,
        'post_status' => 'publish',
        'meta_key' => 'wptravel_views',
        'orderby' => 'meta_value_num',
        'order' => 'DESC',
    ];

    return new WP_Query($args);
}

/**
 * Get latest posts for homepage
 */
function wptravel_get_latest_posts($limit = 10) {
    $args = [
        'post_type' => 'post',
        'posts_per_page' => $limit,
        'post_status' => 'publish',
        'orderby' => 'date',
        'order' => 'DESC',
    ];

    return new WP_Query($args);
}

/**
 * Display breadcrumbs
 */
function wptravel_breadcrumbs() {
    if (is_front_page()) {
        return;
    }

    $separator = '<span class="breadcrumb-separator mx-2">/</span>';

    echo '<nav class="breadcrumbs text-sm text-gray-600 dark:text-gray-400 mb-6" aria-label="' . esc_attr__('Breadcrumb', 'wptravel') . '">';
    echo '<ol class="flex flex-wrap items-center" itemscope itemtype="https://schema.org/BreadcrumbList">';

    // Home
    echo '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
    echo '<a href="' . esc_url(home_url('/')) . '" itemprop="item" class="hover:text-primary-600 dark:hover:text-primary-400">';
    echo '<span itemprop="name">' . esc_html__('Home', 'wptravel') . '</span>';
    echo '</a>';
    echo '<meta itemprop="position" content="1" />';
    echo '</li>';

    if (is_category() || is_single()) {
        echo $separator;

        $categories = get_the_category();
        if ($categories) {
            $category = $categories[0];
            echo '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
            echo '<a href="' . esc_url(get_category_link($category->term_id)) . '" itemprop="item" class="hover:text-primary-600 dark:hover:text-primary-400">';
            echo '<span itemprop="name">' . esc_html($category->name) . '</span>';
            echo '</a>';
            echo '<meta itemprop="position" content="2" />';
            echo '</li>';

            if (is_single()) {
                echo $separator;
                echo '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
                echo '<span itemprop="name" class="text-gray-900 dark:text-gray-100">' . esc_html(get_the_title()) . '</span>';
                echo '<meta itemprop="position" content="3" />';
                echo '</li>';
            }
        }
    } elseif (is_page()) {
        echo $separator;
        echo '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
        echo '<span itemprop="name" class="text-gray-900 dark:text-gray-100">' . esc_html(get_the_title()) . '</span>';
        echo '<meta itemprop="position" content="2" />';
        echo '</li>';
    } elseif (is_search()) {
        echo $separator;
        echo '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
        echo '<span itemprop="name" class="text-gray-900 dark:text-gray-100">' . sprintf(esc_html__('Search Results for "%s"', 'wptravel'), get_search_query()) . '</span>';
        echo '<meta itemprop="position" content="2" />';
        echo '</li>';
    }

    echo '</ol>';
    echo '</nav>';
}

/**
 * Display post navigation
 */
function wptravel_post_navigation() {
    if (!is_singular('post')) {
        return;
    }

    $prev_post = get_previous_post();
    $next_post = get_next_post();

    if (!$prev_post && !$next_post) {
        return;
    }

    ?>
    <nav class="post-navigation flex justify-between items-center gap-4 mt-12 pt-8 border-t border-gray-200 dark:border-gray-700" aria-label="<?php esc_attr_e('Post navigation', 'wptravel'); ?>">
        <?php if ($prev_post) : ?>
            <a href="<?php echo esc_url(get_permalink($prev_post)); ?>" class="flex-1 group">
                <span class="text-sm text-gray-600 dark:text-gray-400"><?php esc_html_e('Previous', 'wptravel'); ?></span>
                <h4 class="text-lg font-semibold text-gray-900 dark:text-gray-100 group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors">
                    <?php echo esc_html(get_the_title($prev_post)); ?>
                </h4>
            </a>
        <?php else : ?>
            <div class="flex-1"></div>
        <?php endif; ?>

        <?php if ($next_post) : ?>
            <a href="<?php echo esc_url(get_permalink($next_post)); ?>" class="flex-1 group text-right">
                <span class="text-sm text-gray-600 dark:text-gray-400"><?php esc_html_e('Next', 'wptravel'); ?></span>
                <h4 class="text-lg font-semibold text-gray-900 dark:text-gray-100 group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors">
                    <?php echo esc_html(get_the_title($next_post)); ?>
                </h4>
            </a>
        <?php else : ?>
            <div class="flex-1"></div>
        <?php endif; ?>
    </nav>
    <?php
}

/**
 * Get FAQ data for homepage
 */
function wptravel_get_faqs() {
    // This can be customized via WordPress customizer or options page
    $default_faqs = [
        [
            'question' => __('What is WP Travel Blog?', 'wptravel'),
            'answer' => __('WP Travel Blog is a modern WordPress theme designed specifically for travel bloggers and content creators who want to share their adventures with the world.', 'wptravel'),
        ],
        [
            'question' => __('Is this theme SEO-optimized?', 'wptravel'),
            'answer' => __('Yes! The theme includes enterprise-level SEO features including Schema.org markup, Open Graph tags, Twitter Cards, XML sitemaps with images, and more.', 'wptravel'),
        ],
        [
            'question' => __('Does it support dark mode?', 'wptravel'),
            'answer' => __('Absolutely! The theme features a built-in dark mode toggle that remembers user preferences using localStorage.', 'wptravel'),
        ],
        [
            'question' => __('Is the theme accessible?', 'wptravel'),
            'answer' => __('Yes, the theme is fully compliant with WCAG 2.1 AA accessibility standards, including proper ARIA labels, keyboard navigation, and screen reader support.', 'wptravel'),
        ],
        [
            'question' => __('How is the performance?', 'wptravel'),
            'answer' => __('The theme is highly optimized with WebP images (28% smaller), lazy loading, critical CSS inlining, resource hints, and more for excellent page load speeds.', 'wptravel'),
        ],
    ];

    return apply_filters('wptravel_faqs', $default_faqs);
}

/**
 * Sanitize SVG output
 */
function wptravel_svg($icon, $class = '') {
    $svgs = [
        'search' => '<svg class="' . esc_attr($class) . '" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>',
        'moon' => '<svg class="' . esc_attr($class) . '" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>',
        'sun' => '<svg class="' . esc_attr($class) . '" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>',
    ];

    return isset($svgs[$icon]) ? $svgs[$icon] : '';
}
