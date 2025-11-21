<?php
/**
 * Schema.org Structured Data
 *
 * Implements 7 types of Schema.org markup:
 * 1. Organization
 * 2. WebSite
 * 3. BlogPosting/Article
 * 4. Person (Author)
 * 5. Review/Rating
 * 6. FAQPage
 * 7. TravelAction
 *
 * @package WPTravel
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * 1. Organization Schema
 */
function wptravel_organization_schema() {
    if (!is_home() && !is_front_page()) {
        return;
    }

    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => get_bloginfo('name'),
        'description' => get_bloginfo('description'),
        'url' => home_url('/'),
        'logo' => [
            '@type' => 'ImageObject',
            'url' => get_theme_mod('custom_logo') ? wp_get_attachment_image_url(get_theme_mod('custom_logo'), 'full') : WPTRAVEL_THEME_URI . '/assets/images/logo.png',
        ],
        'sameAs' => array_filter([
            get_theme_mod('wptravel_facebook_url'),
            get_theme_mod('wptravel_twitter_url'),
            get_theme_mod('wptravel_instagram_url'),
            get_theme_mod('wptravel_linkedin_url'),
        ])
    ];

    echo "\n" . '<script type="application/ld+json">' . "\n";
    echo wp_json_encode($schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    echo "\n" . '</script>' . "\n";
}
add_action('wp_head', 'wptravel_organization_schema', 10);

/**
 * 2. WebSite Schema with SearchAction
 */
function wptravel_website_schema() {
    if (!is_home() && !is_front_page()) {
        return;
    }

    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => get_bloginfo('name'),
        'description' => get_bloginfo('description'),
        'url' => home_url('/'),
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => [
                '@type' => 'EntryPoint',
                'urlTemplate' => home_url('/?s={search_term_string}')
            ],
            'query-input' => 'required name=search_term_string'
        ],
        'publisher' => [
            '@type' => 'Organization',
            'name' => get_bloginfo('name'),
            'logo' => [
                '@type' => 'ImageObject',
                'url' => get_theme_mod('custom_logo') ? wp_get_attachment_image_url(get_theme_mod('custom_logo'), 'full') : WPTRAVEL_THEME_URI . '/assets/images/logo.png',
            ]
        ]
    ];

    echo "\n" . '<script type="application/ld+json">' . "\n";
    echo wp_json_encode($schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    echo "\n" . '</script>' . "\n";
}
add_action('wp_head', 'wptravel_website_schema', 10);

/**
 * 3. BlogPosting/Article Schema
 */
function wptravel_article_schema() {
    if (!is_singular('post')) {
        return;
    }

    global $post;
    setup_postdata($post);

    $author = get_the_author();
    $author_url = get_author_posts_url(get_the_author_meta('ID'));

    $image_url = has_post_thumbnail()
        ? get_the_post_thumbnail_url($post->ID, 'full')
        : WPTRAVEL_THEME_URI . '/assets/images/default-og.jpg';

    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        'headline' => get_the_title(),
        'description' => get_the_excerpt(),
        'image' => [
            '@type' => 'ImageObject',
            'url' => $image_url,
            'width' => 1200,
            'height' => 630
        ],
        'datePublished' => get_the_date('c'),
        'dateModified' => get_the_modified_date('c'),
        'author' => [
            '@type' => 'Person',
            'name' => $author,
            'url' => $author_url
        ],
        'publisher' => [
            '@type' => 'Organization',
            'name' => get_bloginfo('name'),
            'logo' => [
                '@type' => 'ImageObject',
                'url' => get_theme_mod('custom_logo') ? wp_get_attachment_image_url(get_theme_mod('custom_logo'), 'full') : WPTRAVEL_THEME_URI . '/assets/images/logo.png',
            ]
        ],
        'mainEntityOfPage' => [
            '@type' => 'WebPage',
            '@id' => get_permalink()
        ],
        'articleBody' => wp_strip_all_tags(get_the_content()),
        'wordCount' => str_word_count(wp_strip_all_tags(get_the_content())),
    ];

    // Add keywords from tags
    $tags = get_the_tags();
    if ($tags) {
        $keywords = array_map(function($tag) {
            return $tag->name;
        }, $tags);
        $schema['keywords'] = implode(', ', $keywords);
    }

    // Add article section from category
    $categories = get_the_category();
    if ($categories) {
        $schema['articleSection'] = $categories[0]->name;
    }

    // Add rating if exists
    $rating = get_post_meta($post->ID, 'wptravel_rating', true);
    $rating_count = get_post_meta($post->ID, 'wptravel_rating_count', true);

    if ($rating && $rating_count) {
        $schema['aggregateRating'] = [
            '@type' => 'AggregateRating',
            'ratingValue' => $rating,
            'reviewCount' => $rating_count,
            'bestRating' => 5,
            'worstRating' => 1
        ];
    }

    echo "\n" . '<script type="application/ld+json">' . "\n";
    echo wp_json_encode($schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    echo "\n" . '</script>' . "\n";

    wp_reset_postdata();
}
add_action('wp_head', 'wptravel_article_schema', 10);

/**
 * 4. Person (Author) Schema
 */
function wptravel_author_schema() {
    if (!is_singular('post')) {
        return;
    }

    $author_id = get_the_author_meta('ID');
    $author_name = get_the_author();
    $author_url = get_author_posts_url($author_id);
    $author_description = get_the_author_meta('description');

    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'Person',
        'name' => $author_name,
        'url' => $author_url,
        'description' => $author_description ?: sprintf(__('%s is a travel blogger and contributor.', 'wptravel'), $author_name),
    ];

    // Add social profiles if available
    $author_website = get_the_author_meta('user_url');
    if ($author_website) {
        $schema['sameAs'] = [$author_website];
    }

    echo "\n" . '<script type="application/ld+json">' . "\n";
    echo wp_json_encode($schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    echo "\n" . '</script>' . "\n";
}
add_action('wp_head', 'wptravel_author_schema', 10);

/**
 * 5. Review/Rating Schema
 */
function wptravel_review_schema() {
    if (!is_singular('post')) {
        return;
    }

    global $post;
    $rating = get_post_meta($post->ID, 'wptravel_rating', true);
    $rating_count = get_post_meta($post->ID, 'wptravel_rating_count', true);

    if (!$rating || !$rating_count) {
        return;
    }

    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'Review',
        'itemReviewed' => [
            '@type' => 'TouristDestination',
            'name' => get_the_title(),
            'description' => get_the_excerpt(),
        ],
        'reviewRating' => [
            '@type' => 'Rating',
            'ratingValue' => $rating,
            'bestRating' => 5,
            'worstRating' => 1
        ],
        'author' => [
            '@type' => 'Person',
            'name' => get_the_author()
        ],
        'reviewBody' => wp_trim_words(get_the_excerpt(), 50),
        'datePublished' => get_the_date('c')
    ];

    echo "\n" . '<script type="application/ld+json">' . "\n";
    echo wp_json_encode($schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    echo "\n" . '</script>' . "\n";
}
add_action('wp_head', 'wptravel_review_schema', 10);

/**
 * 6. FAQPage Schema
 */
function wptravel_faq_schema($faqs) {
    if (empty($faqs)) {
        return '';
    }

    $faq_items = [];
    foreach ($faqs as $faq) {
        $faq_items[] = [
            '@type' => 'Question',
            'name' => $faq['question'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $faq['answer']
            ]
        ];
    }

    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $faq_items
    ];

    return '<script type="application/ld+json">' . wp_json_encode($schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . '</script>';
}

/**
 * 7. TravelAction Schema for destinations
 */
function wptravel_travel_action_schema() {
    if (!is_singular('post')) {
        return;
    }

    global $post;
    $destination = get_post_meta($post->ID, 'wptravel_destination', true);
    $duration = get_post_meta($post->ID, 'wptravel_duration', true);

    if (!$destination) {
        return;
    }

    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'TravelAction',
        'name' => sprintf(__('Travel to %s', 'wptravel'), $destination),
        'agent' => [
            '@type' => 'Person',
            'name' => get_the_author()
        ],
        'target' => [
            '@type' => 'TouristDestination',
            'name' => $destination,
            'description' => get_the_excerpt()
        ],
        'result' => [
            '@type' => 'Review',
            'reviewRating' => [
                '@type' => 'Rating',
                'ratingValue' => get_post_meta($post->ID, 'wptravel_rating', true) ?: 5,
                'bestRating' => 5
            ],
            'author' => [
                '@type' => 'Person',
                'name' => get_the_author()
            ]
        ]
    ];

    if ($duration) {
        $schema['duration'] = $duration;
    }

    echo "\n" . '<script type="application/ld+json">' . "\n";
    echo wp_json_encode($schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    echo "\n" . '</script>' . "\n";
}
add_action('wp_head', 'wptravel_travel_action_schema', 10);

/**
 * Helper function to get all schema types for a page
 */
function wptravel_get_all_schemas() {
    $schemas = [];

    if (is_home() || is_front_page()) {
        $schemas[] = 'organization';
        $schemas[] = 'website';
    }

    if (is_singular('post')) {
        $schemas[] = 'article';
        $schemas[] = 'author';
        $schemas[] = 'review';
        $schemas[] = 'travel_action';
    }

    return $schemas;
}
