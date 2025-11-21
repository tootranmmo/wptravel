<?php
/**
 * The template for displaying single posts
 *
 * @package WPTravel
 * @since 1.0.0
 */

get_header();

// Track post views
wptravel_track_post_views(get_the_ID());
?>

<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <?php
        while (have_posts()) :
            the_post();
        ?>
            <!-- Breadcrumbs -->
            <?php wptravel_breadcrumbs(); ?>

            <article id="post-<?php the_ID(); ?>" <?php post_class('bg-white dark:bg-gray-800 rounded-lg shadow-lg p-8 md:p-12'); ?>>
                <header class="entry-header mb-8">
                    <!-- Title -->
                    <h1 class="text-4xl md:text-5xl font-bold text-gray-900 dark:text-white mb-6">
                        <?php the_title(); ?>
                    </h1>

                    <!-- Meta Information -->
                    <div class="entry-meta flex flex-wrap items-center gap-4 mb-6">
                        <?php echo wptravel_post_meta(get_the_ID()); ?>
                    </div>

                    <!-- Categories and Tags -->
                    <div class="flex flex-wrap gap-4 mb-6">
                        <?php
                        $categories = get_the_category();
                        if ($categories) :
                        ?>
                            <div class="flex flex-wrap gap-2">
                                <?php foreach ($categories as $category) : ?>
                                    <a href="<?php echo esc_url(get_category_link($category->term_id)); ?>" class="inline-flex items-center px-3 py-1 bg-primary-100 dark:bg-primary-900 text-primary-700 dark:text-primary-300 text-sm rounded-full hover:bg-primary-200 dark:hover:bg-primary-800 transition-colors">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                        </svg>
                                        <?php echo esc_html($category->name); ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Rating -->
                    <div class="mb-8">
                        <?php echo wptravel_get_star_rating(get_the_ID()); ?>
                    </div>

                    <!-- Featured Image -->
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="featured-image mb-8 rounded-lg overflow-hidden">
                            <?php
                            the_post_thumbnail('full', [
                                'class' => 'w-full h-auto',
                                'alt' => get_the_title(),
                                'loading' => 'eager', // Don't lazy load featured image
                            ]);
                            ?>
                            <?php if (get_the_post_thumbnail_caption()) : ?>
                                <figcaption class="text-sm text-gray-600 dark:text-gray-400 mt-2 text-center italic">
                                    <?php echo wp_kses_post(get_the_post_thumbnail_caption()); ?>
                                </figcaption>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </header>

                <!-- Content -->
                <div class="entry-content prose dark:prose-dark max-w-none">
                    <?php
                    the_content(sprintf(
                        wp_kses(
                            __('Continue reading<span class="screen-reader-text"> "%s"</span>', 'wptravel'),
                            ['span' => ['class' => []]]
                        ),
                        get_the_title()
                    ));
                    ?>
                </div>

                <!-- Post Footer -->
                <footer class="entry-footer mt-12 pt-8 border-t border-gray-200 dark:border-gray-700">
                    <!-- Tags -->
                    <?php
                    $tags = get_the_tags();
                    if ($tags) :
                    ?>
                        <div class="mb-6">
                            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">
                                <?php esc_html_e('Tags:', 'wptravel'); ?>
                            </h3>
                            <div class="flex flex-wrap gap-2">
                                <?php foreach ($tags as $tag) : ?>
                                    <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>" class="inline-flex items-center px-3 py-1 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-sm rounded-full hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                                        #<?php echo esc_html($tag->name); ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Author Bio -->
                    <div class="author-bio bg-gray-50 dark:bg-gray-900 rounded-lg p-6">
                        <div class="flex items-start gap-4">
                            <div class="flex-shrink-0">
                                <?php echo get_avatar(get_the_author_meta('ID'), 80, '', '', ['class' => 'rounded-full']); ?>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">
                                    <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>" class="hover:text-primary-600 dark:hover:text-primary-400">
                                        <?php echo esc_html(get_the_author()); ?>
                                    </a>
                                </h3>
                                <?php if (get_the_author_meta('description')) : ?>
                                    <p class="text-gray-700 dark:text-gray-300 text-sm leading-relaxed">
                                        <?php echo wp_kses_post(get_the_author_meta('description')); ?>
                                    </p>
                                <?php endif; ?>
                                <div class="mt-3">
                                    <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>" class="text-primary-600 dark:text-primary-400 hover:underline text-sm font-medium">
                                        <?php esc_html_e('View all posts by', 'wptravel'); ?> <?php echo esc_html(get_the_author()); ?> →
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Share Buttons -->
                    <div class="share-buttons mt-8">
                        <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">
                            <?php esc_html_e('Share this article:', 'wptravel'); ?>
                        </h3>
                        <div class="flex flex-wrap gap-3">
                            <?php
                            $share_url = urlencode(get_permalink());
                            $share_title = urlencode(get_the_title());
                            ?>

                            <!-- Facebook -->
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $share_url; ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md transition-colors" aria-label="<?php esc_attr_e('Share on Facebook', 'wptravel'); ?>">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                </svg>
                            </a>

                            <!-- Twitter -->
                            <a href="https://twitter.com/intent/tweet?url=<?php echo $share_url; ?>&text=<?php echo $share_title; ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center px-4 py-2 bg-sky-500 hover:bg-sky-600 text-white rounded-md transition-colors" aria-label="<?php esc_attr_e('Share on Twitter', 'wptravel'); ?>">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                                </svg>
                            </a>

                            <!-- LinkedIn -->
                            <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo $share_url; ?>&title=<?php echo $share_title; ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white rounded-md transition-colors" aria-label="<?php esc_attr_e('Share on LinkedIn', 'wptravel'); ?>">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </footer>
            </article>

            <!-- Post Navigation -->
            <?php wptravel_post_navigation(); ?>

            <!-- Comments -->
            <?php
            if (comments_open() || get_comments_number()) :
                comments_template();
            endif;
            ?>

        <?php endwhile; ?>
    </div>

    <!-- Sidebar with related posts -->
    <?php if (is_active_sidebar('sidebar-1')) : ?>
        <aside class="mt-12">
            <div class="max-w-4xl mx-auto">
                <?php dynamic_sidebar('sidebar-1'); ?>
            </div>
        </aside>
    <?php endif; ?>
</div>

<?php
get_footer();
