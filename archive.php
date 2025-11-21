<?php
/**
 * The template for displaying archive pages
 *
 * @package WPTravel
 * @since 1.0.0
 */

get_header();
?>

<div class="container mx-auto px-4 py-8">
    <div class="max-w-6xl mx-auto">
        <!-- Archive Header -->
        <header class="page-header bg-gradient-to-r from-primary-600 to-primary-800 dark:from-primary-800 dark:to-primary-950 text-white rounded-lg p-8 md:p-12 mb-12">
            <?php
            the_archive_title('<h1 class="page-title text-4xl md:text-5xl font-bold mb-4">', '</h1>');
            the_archive_description('<div class="archive-description text-xl text-gray-100 max-w-3xl">', '</div>');
            ?>

            <!-- Archive Stats -->
            <div class="mt-6 text-sm text-gray-200">
                <?php
                global $wp_query;
                printf(
                    esc_html__('Showing %d of %d articles', 'wptravel'),
                    $wp_query->post_count,
                    $wp_query->found_posts
                );
                ?>
            </div>
        </header>

        <?php if (have_posts()) : ?>
            <div class="space-y-6">
                <?php while (have_posts()) : the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class('post-card'); ?>>
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex-1">
                                <h2 class="mb-2">
                                    <a href="<?php the_permalink(); ?>" class="post-title">
                                        <?php the_title(); ?>
                                    </a>
                                </h2>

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
            <nav class="pagination mt-12" role="navigation" aria-label="<?php esc_attr_e('Posts navigation', 'wptravel'); ?>">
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
            <!-- No Posts Found -->
            <div class="text-center py-16">
                <svg class="w-24 h-24 mx-auto mb-6 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">
                    <?php esc_html_e('No posts found', 'wptravel'); ?>
                </h2>
                <p class="text-gray-600 dark:text-gray-400 mb-8">
                    <?php esc_html_e('Sorry, but nothing matched your selection. Please try again with different criteria.', 'wptravel'); ?>
                </p>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="inline-flex items-center px-6 py-3 bg-primary-600 hover:bg-primary-700 text-white rounded-lg font-semibold transition-colors">
                    <?php esc_html_e('Back to Homepage', 'wptravel'); ?>
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
get_footer();
