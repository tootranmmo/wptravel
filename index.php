<?php
/**
 * The main template file
 *
 * Homepage with Hero, Dashboard, Latest Posts, FAQ, and CTA
 *
 * @package WPTravel
 * @since 1.0.0
 */

get_header();
?>

<!-- Hero Section with Search Bar -->
<section class="hero-section">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 animate-fade-in">
            <?php
            $hero_title = get_theme_mod('wptravel_hero_title', __('Discover Amazing Travel Destinations', 'wptravel'));
            echo esc_html($hero_title);
            ?>
        </h1>

        <p class="text-xl md:text-2xl mb-12 text-gray-100 max-w-3xl mx-auto">
            <?php
            $hero_subtitle = get_theme_mod('wptravel_hero_subtitle', __('Explore guides, tips, and stories from travelers around the world', 'wptravel'));
            echo esc_html($hero_subtitle);
            ?>
        </p>

        <!-- Search Bar -->
        <form role="search" method="get" class="hero-search-form search-bar" action="<?php echo esc_url(home_url('/')); ?>">
            <label for="hero-search" class="sr-only"><?php esc_html_e('Search travel guides', 'wptravel'); ?></label>
            <div class="relative">
                <input
                    type="search"
                    id="hero-search"
                    name="s"
                    class="search-input"
                    placeholder="<?php esc_attr_e('Search destinations, guides, tips...', 'wptravel'); ?>"
                    value="<?php echo get_search_query(); ?>"
                />
                <button
                    type="submit"
                    class="search-button"
                    aria-label="<?php esc_attr_e('Submit search', 'wptravel'); ?>"
                >
                    <?php esc_html_e('Search', 'wptravel'); ?>
                </button>
            </div>
        </form>
    </div>
</section>

<!-- Dashboard Statistics -->
<section class="py-16 bg-gray-50 dark:bg-gray-900">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-gray-900 dark:text-white text-center mb-12">
            <?php esc_html_e('Our Travel Community', 'wptravel'); ?>
        </h2>

        <?php
        $stats = wptravel_get_site_stats();
        ?>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <!-- Total Posts -->
            <div class="stat-card text-center">
                <div class="stat-number"><?php echo number_format($stats['total_posts']); ?></div>
                <div class="stat-label"><?php esc_html_e('Travel Guides', 'wptravel'); ?></div>
            </div>

            <!-- Total Categories -->
            <div class="stat-card text-center">
                <div class="stat-number"><?php echo number_format($stats['total_categories']); ?></div>
                <div class="stat-label"><?php esc_html_e('Destinations', 'wptravel'); ?></div>
            </div>

            <!-- Total Comments -->
            <div class="stat-card text-center">
                <div class="stat-number"><?php echo number_format($stats['total_comments']); ?></div>
                <div class="stat-label"><?php esc_html_e('Reviews', 'wptravel'); ?></div>
            </div>

            <!-- Total Views -->
            <div class="stat-card text-center">
                <div class="stat-number"><?php echo number_format($stats['total_views']); ?></div>
                <div class="stat-label"><?php esc_html_e('Total Views', 'wptravel'); ?></div>
            </div>
        </div>
    </div>
</section>

<!-- Latest Posts (No Featured Images - Wikipedia Style) -->
<section class="py-16">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between mb-12">
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white">
                <?php esc_html_e('Latest Travel Guides', 'wptravel'); ?>
            </h2>
            <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>" class="text-primary-600 dark:text-primary-400 hover:underline font-semibold">
                <?php esc_html_e('View All →', 'wptravel'); ?>
            </a>
        </div>

        <?php
        $latest_posts = wptravel_get_latest_posts(10);

        if ($latest_posts->have_posts()) :
        ?>
            <div class="space-y-6">
                <?php while ($latest_posts->have_posts()) : $latest_posts->the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class('post-card'); ?>>
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex-1">
                                <h3 class="mb-2">
                                    <a href="<?php the_permalink(); ?>" class="post-title">
                                        <?php the_title(); ?>
                                    </a>
                                </h3>

                                <div class="post-meta mb-3">
                                    <?php echo wptravel_post_meta(get_the_ID()); ?>
                                </div>

                                <div class="post-excerpt mb-3">
                                    <?php echo esc_html(get_the_excerpt()); ?>
                                </div>

                                <!-- Categories -->
                                <?php
                                $categories = get_the_category();
                                if ($categories) :
                                ?>
                                    <div class="flex flex-wrap gap-2 mb-3">
                                        <?php foreach ($categories as $category) : ?>
                                            <a href="<?php echo esc_url(get_category_link($category->term_id)); ?>" class="inline-flex items-center px-3 py-1 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-sm rounded-full hover:bg-primary-100 dark:hover:bg-primary-900 transition-colors">
                                                <?php echo esc_html($category->name); ?>
                                            </a>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <!-- Rating -->
                                <?php
                                $rating = get_post_meta(get_the_ID(), 'wptravel_rating', true);
                                if ($rating) :
                                    echo wptravel_get_star_rating(get_the_ID());
                                endif;
                                ?>
                            </div>

                            <!-- Read More Button -->
                            <div class="flex-shrink-0">
                                <a href="<?php the_permalink(); ?>" class="inline-flex items-center px-4 py-2 bg-primary-600 hover:bg-primary-700 dark:bg-primary-500 dark:hover:bg-primary-600 text-white rounded-md transition-colors font-medium">
                                    <?php esc_html_e('Read More', 'wptravel'); ?>
                                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>

            <!-- Pagination -->
            <?php if ($latest_posts->max_num_pages > 1) : ?>
                <div class="mt-12 text-center">
                    <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>" class="inline-flex items-center px-8 py-3 bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 text-gray-900 dark:text-white rounded-lg font-semibold transition-colors">
                        <?php esc_html_e('Load More Articles', 'wptravel'); ?>
                    </a>
                </div>
            <?php endif; ?>

            <?php wp_reset_postdata(); ?>
        <?php else : ?>
            <div class="text-center py-12">
                <p class="text-gray-600 dark:text-gray-400 text-lg">
                    <?php esc_html_e('No posts found. Start creating your travel content!', 'wptravel'); ?>
                </p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- FAQ Section with Schema Markup -->
<section class="py-16 bg-gray-50 dark:bg-gray-900">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-gray-900 dark:text-white text-center mb-12">
            <?php esc_html_e('Frequently Asked Questions', 'wptravel'); ?>
        </h2>

        <?php
        $faqs = wptravel_get_faqs();

        if (!empty($faqs)) :
        ?>
            <div class="max-w-3xl mx-auto space-y-4">
                <?php foreach ($faqs as $index => $faq) : ?>
                    <div class="faq-item">
                        <button class="faq-question w-full text-left" id="faq-<?php echo esc_attr($index); ?>">
                            <?php echo esc_html($faq['question']); ?>
                        </button>
                        <div class="faq-answer" aria-labelledby="faq-<?php echo esc_attr($index); ?>">
                            <?php echo wp_kses_post($faq['answer']); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Output FAQ Schema -->
            <?php echo wptravel_faq_schema($faqs); ?>
        <?php endif; ?>
    </div>
</section>

<!-- Call to Action -->
<section class="py-16 bg-gradient-to-r from-primary-600 to-primary-800 dark:from-primary-800 dark:to-primary-950 text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-6">
            <?php
            $cta_title = get_theme_mod('wptravel_cta_title', __('Ready to Start Your Journey?', 'wptravel'));
            echo esc_html($cta_title);
            ?>
        </h2>

        <p class="text-xl mb-8 text-gray-100 max-w-2xl mx-auto">
            <?php
            $cta_subtitle = get_theme_mod('wptravel_cta_subtitle', __('Join thousands of travelers sharing their experiences. Start exploring now!', 'wptravel'));
            echo esc_html($cta_subtitle);
            ?>
        </p>

        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <?php
            $cta_button_text = get_theme_mod('wptravel_cta_button_text', __('Explore Destinations', 'wptravel'));
            $cta_button_url = get_theme_mod('wptravel_cta_button_url', get_permalink(get_option('page_for_posts')));
            ?>

            <a href="<?php echo esc_url($cta_button_url); ?>" class="cta-button">
                <?php echo esc_html($cta_button_text); ?>
            </a>

            <?php if (get_theme_mod('wptravel_cta_secondary_button_text')) : ?>
                <a href="<?php echo esc_url(get_theme_mod('wptravel_cta_secondary_button_url', '#')); ?>" class="inline-flex items-center justify-center bg-white hover:bg-gray-100 text-primary-600 font-semibold px-8 py-4 rounded-lg shadow-lg transition-all duration-200 hover:shadow-xl">
                    <?php echo esc_html(get_theme_mod('wptravel_cta_secondary_button_text')); ?>
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Popular/Top Rated Posts Sidebar (Optional) -->
<?php if (is_active_sidebar('sidebar-1')) : ?>
    <aside class="py-16 bg-white dark:bg-gray-900">
        <div class="container mx-auto px-4">
            <div class="max-w-md mx-auto">
                <?php dynamic_sidebar('sidebar-1'); ?>
            </div>
        </div>
    </aside>
<?php endif; ?>

<?php
get_footer();
