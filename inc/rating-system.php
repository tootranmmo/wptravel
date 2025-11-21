<?php
/**
 * 5-Star Rating System
 *
 * Allows users to rate posts and displays aggregate ratings
 *
 * @package WPTravel
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Display star rating for a post
 */
function wptravel_get_star_rating($post_id = null) {
    if (!$post_id) {
        $post_id = get_the_ID();
    }

    $rating = get_post_meta($post_id, 'wptravel_rating', true) ?: 0;
    $rating_count = get_post_meta($post_id, 'wptravel_rating_count', true) ?: 0;

    // Get user's rating from cookie if exists
    $user_rating = isset($_COOKIE['wptravel_rating_' . $post_id]) ? intval($_COOKIE['wptravel_rating_' . $post_id]) : 0;

    ob_start();
    ?>
    <div class="wptravel-rating-wrapper" data-post-id="<?php echo esc_attr($post_id); ?>">
        <div class="star-rating" role="img" aria-label="<?php printf(esc_attr__('Rated %s out of 5 stars', 'wptravel'), number_format($rating, 1)); ?>">
            <?php for ($i = 1; $i <= 5; $i++) : ?>
                <svg
                    class="star <?php echo $i <= round($rating) ? 'filled' : 'empty'; ?> <?php echo $user_rating >= $i ? 'user-rated' : ''; ?>"
                    data-rating="<?php echo esc_attr($i); ?>"
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="currentColor"
                    width="20"
                    height="20"
                    role="button"
                    tabindex="0"
                    aria-label="<?php printf(esc_attr__('Rate %d stars', 'wptravel'), $i); ?>"
                >
                    <path d="M12 .587l3.668 7.568 8.332 1.151-6.064 5.828 1.48 8.279-7.416-3.967-7.417 3.967 1.481-8.279-6.064-5.828 8.332-1.151z"/>
                </svg>
            <?php endfor; ?>
        </div>
        <div class="rating-info text-sm text-gray-600 dark:text-gray-400 mt-1">
            <span class="rating-value font-semibold"><?php echo number_format($rating, 1); ?></span>
            <span class="rating-separator">/</span>
            <span class="rating-max">5</span>
            <?php if ($rating_count > 0) : ?>
                <span class="rating-count ml-2">
                    (<?php printf(_n('%s rating', '%s ratings', $rating_count, 'wptravel'), number_format($rating_count)); ?>)
                </span>
            <?php endif; ?>
        </div>
        <?php if ($user_rating > 0) : ?>
            <p class="user-rating-notice text-xs text-gray-500 dark:text-gray-500 mt-1">
                <?php printf(esc_html__('You rated this %d stars', 'wptravel'), $user_rating); ?>
            </p>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}

/**
 * AJAX handler for rating submission
 */
function wptravel_submit_rating() {
    // Verify nonce
    check_ajax_referer('wptravel_nonce', 'nonce');

    // Get parameters
    $post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;
    $rating = isset($_POST['rating']) ? intval($_POST['rating']) : 0;

    // Validate
    if (!$post_id || $rating < 1 || $rating > 5) {
        wp_send_json_error(['message' => __('Invalid rating data', 'wptravel')]);
    }

    // Check if user already rated (using cookie)
    $cookie_name = 'wptravel_rating_' . $post_id;
    $user_ip = $_SERVER['REMOTE_ADDR'];
    $rating_key = 'wptravel_user_ratings_' . $post_id;

    // Get existing user ratings (stored as transient to prevent spam)
    $user_ratings = get_transient($rating_key) ?: [];

    // Check if user already rated within last 24 hours
    if (isset($user_ratings[$user_ip]) && (time() - $user_ratings[$user_ip]['time']) < DAY_IN_SECONDS) {
        // Update existing rating
        $old_rating = $user_ratings[$user_ip]['rating'];

        // Get current stats
        $current_rating = get_post_meta($post_id, 'wptravel_rating', true) ?: 0;
        $rating_count = get_post_meta($post_id, 'wptravel_rating_count', true) ?: 0;

        // Calculate new average (remove old rating, add new one)
        $total_rating = ($current_rating * $rating_count) - $old_rating + $rating;
        $new_rating = $total_rating / $rating_count;

        // Update rating
        update_post_meta($post_id, 'wptravel_rating', $new_rating);

        // Update user rating record
        $user_ratings[$user_ip] = [
            'rating' => $rating,
            'time' => time()
        ];
        set_transient($rating_key, $user_ratings, DAY_IN_SECONDS);

        // Set cookie
        setcookie($cookie_name, $rating, time() + (365 * DAY_IN_SECONDS), '/');

        wp_send_json_success([
            'message' => __('Your rating has been updated', 'wptravel'),
            'rating' => number_format($new_rating, 1),
            'rating_count' => $rating_count,
        ]);
    } else {
        // New rating
        $current_rating = get_post_meta($post_id, 'wptravel_rating', true) ?: 0;
        $rating_count = get_post_meta($post_id, 'wptravel_rating_count', true) ?: 0;

        // Calculate new average
        $total_rating = ($current_rating * $rating_count) + $rating;
        $new_rating_count = $rating_count + 1;
        $new_rating = $total_rating / $new_rating_count;

        // Update post meta
        update_post_meta($post_id, 'wptravel_rating', $new_rating);
        update_post_meta($post_id, 'wptravel_rating_count', $new_rating_count);

        // Store user rating
        $user_ratings[$user_ip] = [
            'rating' => $rating,
            'time' => time()
        ];
        set_transient($rating_key, $user_ratings, DAY_IN_SECONDS);

        // Set cookie
        setcookie($cookie_name, $rating, time() + (365 * DAY_IN_SECONDS), '/');

        wp_send_json_success([
            'message' => __('Thank you for rating!', 'wptravel'),
            'rating' => number_format($new_rating, 1),
            'rating_count' => $new_rating_count,
        ]);
    }
}
add_action('wp_ajax_wptravel_submit_rating', 'wptravel_submit_rating');
add_action('wp_ajax_nopriv_wptravel_submit_rating', 'wptravel_submit_rating');

/**
 * Display top-rated posts
 */
function wptravel_get_top_rated_posts($limit = 5) {
    $args = [
        'post_type' => 'post',
        'posts_per_page' => $limit,
        'post_status' => 'publish',
        'meta_key' => 'wptravel_rating',
        'orderby' => 'meta_value_num',
        'order' => 'DESC',
        'meta_query' => [
            [
                'key' => 'wptravel_rating_count',
                'value' => 1,
                'compare' => '>=',
                'type' => 'NUMERIC'
            ]
        ]
    ];

    return new WP_Query($args);
}

/**
 * Shortcode for displaying rating
 */
function wptravel_rating_shortcode($atts) {
    $atts = shortcode_atts([
        'post_id' => get_the_ID(),
    ], $atts);

    return wptravel_get_star_rating($atts['post_id']);
}
add_shortcode('wptravel_rating', 'wptravel_rating_shortcode');

/**
 * Add rating to REST API response
 */
function wptravel_add_rating_to_rest_api() {
    register_rest_field('post', 'rating', [
        'get_callback' => function($post) {
            return [
                'rating' => get_post_meta($post['id'], 'wptravel_rating', true) ?: 0,
                'rating_count' => get_post_meta($post['id'], 'wptravel_rating_count', true) ?: 0,
            ];
        },
        'schema' => [
            'description' => __('Post rating information', 'wptravel'),
            'type' => 'object',
        ],
    ]);
}
add_action('rest_api_init', 'wptravel_add_rating_to_rest_api');

/**
 * Widget for displaying top-rated posts
 */
class WPTravel_Top_Rated_Widget extends WP_Widget {
    public function __construct() {
        parent::__construct(
            'wptravel_top_rated',
            __('Top Rated Posts', 'wptravel'),
            ['description' => __('Display top-rated travel posts', 'wptravel')]
        );
    }

    public function widget($args, $instance) {
        echo $args['before_widget'];

        if (!empty($instance['title'])) {
            echo $args['before_title'] . apply_filters('widget_title', $instance['title']) . $args['after_title'];
        }

        $limit = !empty($instance['limit']) ? absint($instance['limit']) : 5;
        $query = wptravel_get_top_rated_posts($limit);

        if ($query->have_posts()) {
            echo '<ul class="space-y-4">';
            while ($query->have_posts()) {
                $query->the_post();
                ?>
                <li class="border-b border-gray-200 dark:border-gray-700 pb-3">
                    <a href="<?php the_permalink(); ?>" class="text-gray-900 dark:text-gray-100 hover:text-primary-600 dark:hover:text-primary-400 font-medium">
                        <?php the_title(); ?>
                    </a>
                    <div class="mt-1">
                        <?php echo wptravel_get_star_rating(get_the_ID()); ?>
                    </div>
                </li>
                <?php
            }
            echo '</ul>';
            wp_reset_postdata();
        } else {
            echo '<p class="text-gray-600 dark:text-gray-400">' . esc_html__('No rated posts yet.', 'wptravel') . '</p>';
        }

        echo $args['after_widget'];
    }

    public function form($instance) {
        $title = !empty($instance['title']) ? $instance['title'] : __('Top Rated', 'wptravel');
        $limit = !empty($instance['limit']) ? $instance['limit'] : 5;
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Title:', 'wptravel'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>">
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('limit')); ?>"><?php esc_html_e('Number of posts:', 'wptravel'); ?></label>
            <input class="tiny-text" id="<?php echo esc_attr($this->get_field_id('limit')); ?>" name="<?php echo esc_attr($this->get_field_name('limit')); ?>" type="number" step="1" min="1" value="<?php echo esc_attr($limit); ?>" size="3">
        </p>
        <?php
    }

    public function update($new_instance, $old_instance) {
        $instance = [];
        $instance['title'] = !empty($new_instance['title']) ? sanitize_text_field($new_instance['title']) : '';
        $instance['limit'] = !empty($new_instance['limit']) ? absint($new_instance['limit']) : 5;
        return $instance;
    }
}

// Register widget
function wptravel_register_top_rated_widget() {
    register_widget('WPTravel_Top_Rated_Widget');
}
add_action('widgets_init', 'wptravel_register_top_rated_widget');
