<?php
/**
 * The template for displaying search results
 *
 * @package WPTravel
 * @since 1.0.0
 */

get_header();
?>

<div class="container mx-auto px-4 py-8">
    <div class="max-w-6xl mx-auto">
        <!-- Search Header -->
        <header class="page-header bg-gradient-to-r from-primary-600 to-primary-800 dark:from-primary-800 dark:to-primary-950 text-white rounded-lg p-8 md:p-12 mb-12">
            <h1 class="page-title text-4xl md:text-5xl font-bold mb-4">
                <?php
                printf(
                    esc_html__('Search Results for: %s', 'wptravel'),
                    '<span class="search-query">' . get_search_query() . '</span>'
                );
                ?>
            </h1>

            <!-- Search Form -->
            <form role="search" method="get" class="search-form mt-6" action="<?php echo esc_url(home_url('/')); ?>">
                <label for="search-again" class="sr-only"><?php esc_html_e('Search again', 'wptravel'); ?></label>
                <div class="relative max-w-2xl">
                    <input
                        type="search"
                        id="search-again"
                        name="s"
                        class="w-full px-4 py-3 pr-12 rounded-lg border-0 text-gray-900 focus:ring-2 focus:ring-white"
                        placeholder="<?php esc_attr_e('Try a different search...', 'wptravel'); ?>"
                        value="<?php echo get_search_query(); ?>"
                    />
                    <button
                        type="submit"
                        class="absolute right-2 top-1/2 -translate-y-1/2 bg-primary-600 hover:bg-primary-700 text-white p-2 rounded-md transition-colors"
                        aria-label="<?php esc_attr_e('Submit search', 'wptravel'); ?>"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </button>
                </div>
            </form>

            <!-- Results Count -->
            <div class="mt-6 text-sm text-gray-200">
                <?php
                global $wp_query;
                if ($wp_query->found_posts > 0) {
                    printf(
                        esc_html(_n('Found %d result', 'Found %d results', $wp_query->found_posts, 'wptravel')),
                        $wp_query->found_posts
                    );
                } else {
                    esc_html_e('No results found', 'wptravel');
                }
                ?>
            </div>
        </header>

        <?php if (have_posts()) : ?>
            <div class="space-y-6">
                <?php while (have_posts()) : the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class('post-card'); ?>>
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex-1">
                                <!-- Post Type Badge -->
                                <div class="mb-2">
                                    <span class="inline-flex items-center px-2 py-1 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400 text-xs rounded uppercase font-semibold">
                                        <?php echo esc_html(get_post_type()); ?>
                                    </span>
                                </div>

                                <h2 class="mb-2">
                                    <a href="<?php the_permalink(); ?>" class="post-title">
                                        <?php the_title(); ?>
                                    </a>
                                </h2>

                                <div class="post-meta mb-3">
                                    <?php echo wptravel_post_meta(get_the_ID()); ?>
                                </div>

                                <div class="post-excerpt mb-3">
                                    <?php
                                    // Highlight search terms in excerpt
                                    $excerpt = get_the_excerpt();
                                    $search_query = get_search_query();

                                    if ($search_query) {
                                        $excerpt = preg_replace(
                                            '/(' . preg_quote($search_query, '/') . ')/i',
                                            '<mark class="bg-yellow-200 dark:bg-yellow-800">$1</mark>',
                                            $excerpt
                                        );
                                    }

                                    echo wp_kses_post($excerpt);
                                    ?>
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
                                <a href="<?php the_permalink(); ?>" class="inline-flex items-center px-4 py-2 bg-primary-600 hover:bg-primary-700 dark:bg-primary-500 dark:hover:bg-primary-600 text-white rounded-md transition-colors font-medium" aria-label="<?php echo esc_attr(sprintf(__('Read more about %s', 'wptravel'), get_the_title())); ?>">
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
            <nav class="pagination mt-12" role="navigation" aria-label="<?php esc_attr_e('Search results navigation', 'wptravel'); ?>">
                <div class="flex justify-center gap-2">
                    <?php
                    $pagination = paginate_links([
                        'type' => 'array',
                        'prev_text' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>',
                        'next_text' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>',
                    ]);

                    if ($pagination) {
                        foreach ($pagination as $page) {
                            if (strpos($page, 'current') !== false) {
                                echo '<span class="px-4 py-2 bg-primary-600 text-white rounded-md font-semibold">' . $page . '</span>';
                            } else {
                                echo '<span class="px-4 py-2 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-md transition-colors">' . $page . '</span>';
                            }
                        }
                    }
                    ?>
                </div>
            </nav>

        <?php else : ?>
            <!-- No Results Found -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-12 text-center">
                <svg class="w-24 h-24 mx-auto mb-6 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>

                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">
                    <?php esc_html_e('No results found', 'wptravel'); ?>
                </h2>

                <p class="text-gray-600 dark:text-gray-400 mb-8 max-w-md mx-auto">
                    <?php esc_html_e('Sorry, we couldn\'t find any posts matching your search. Try using different keywords or browse our categories.', 'wptravel'); ?>
                </p>

                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="inline-flex items-center justify-center px-6 py-3 bg-primary-600 hover:bg-primary-700 text-white rounded-lg font-semibold transition-colors">
                        <?php esc_html_e('Back to Homepage', 'wptravel'); ?>
                    </a>
                    <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>" class="inline-flex items-center justify-center px-6 py-3 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-900 dark:text-white rounded-lg font-semibold transition-colors">
                        <?php esc_html_e('Browse All Posts', 'wptravel'); ?>
                    </a>
                </div>

                <!-- Popular Search Terms (Optional) -->
                <?php
                $popular_terms = get_terms([
                    'taxonomy' => 'post_tag',
                    'number' => 10,
                    'orderby' => 'count',
                    'order' => 'DESC',
                    'hide_empty' => true,
                ]);

                if (!empty($popular_terms) && !is_wp_error($popular_terms)) :
                ?>
                    <div class="mt-12">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                            <?php esc_html_e('Popular Topics:', 'wptravel'); ?>
                        </h3>
                        <div class="flex flex-wrap justify-center gap-2">
                            <?php foreach ($popular_terms as $term) : ?>
                                <a href="<?php echo esc_url(get_term_link($term)); ?>" class="inline-flex items-center px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-sm rounded-full hover:bg-primary-100 dark:hover:bg-primary-900 transition-colors">
                                    <?php echo esc_html($term->name); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
get_footer();
