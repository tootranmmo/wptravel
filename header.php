<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <?php wp_head(); ?>
</head>

<body <?php body_class('antialiased'); ?>>
<?php wp_body_open(); ?>

<!-- Skip to main content (WCAG 2.1 AA) -->
<a href="#main-content" class="skip-to-main">
    <?php esc_html_e('Skip to main content', 'wptravel'); ?>
</a>

<div id="page" class="site min-h-screen flex flex-col">
    <header id="masthead" class="site-header bg-white dark:bg-gray-800 shadow-sm sticky top-0 z-50 transition-colors duration-200">
        <nav class="container mx-auto px-4 py-4" role="navigation" aria-label="<?php esc_attr_e('Main navigation', 'wptravel'); ?>">
            <div class="flex items-center justify-between">
                <!-- Logo -->
                <div class="site-branding">
                    <?php if (has_custom_logo()) : ?>
                        <?php the_custom_logo(); ?>
                    <?php else : ?>
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="text-2xl font-bold text-gray-900 dark:text-white hover:text-primary-600 dark:hover:text-primary-400 transition-colors" rel="home">
                            <?php bloginfo('name'); ?>
                        </a>
                    <?php endif; ?>

                    <?php if (get_bloginfo('description')) : ?>
                        <p class="site-description text-sm text-gray-600 dark:text-gray-400 mt-1">
                            <?php bloginfo('description'); ?>
                        </p>
                    <?php endif; ?>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-8">
                    <?php
                    wp_nav_menu([
                        'theme_location' => 'primary',
                        'menu_class' => 'flex items-center space-x-6',
                        'container' => false,
                        'fallback_cb' => false,
                        'link_before' => '<span>',
                        'link_after' => '</span>',
                        'walker' => null,
                    ]);
                    ?>

                    <!-- Search Icon -->
                    <button
                        id="search-toggle"
                        class="text-gray-700 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 transition-colors p-2"
                        aria-label="<?php esc_attr_e('Toggle search', 'wptravel'); ?>"
                        aria-expanded="false"
                        aria-controls="search-modal"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </button>
                </div>

                <!-- Mobile Menu Toggle -->
                <button
                    id="mobile-menu-toggle"
                    class="md:hidden p-2 text-gray-700 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400"
                    aria-label="<?php esc_attr_e('Toggle mobile menu', 'wptravel'); ?>"
                    aria-expanded="false"
                    aria-controls="mobile-menu"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden mt-4 pb-4">
                <?php
                wp_nav_menu([
                    'theme_location' => 'primary',
                    'menu_class' => 'space-y-3',
                    'container' => false,
                    'fallback_cb' => false,
                ]);
                ?>

                <!-- Mobile Search -->
                <form role="search" method="get" class="search-form mt-4" action="<?php echo esc_url(home_url('/')); ?>">
                    <label for="mobile-search" class="sr-only"><?php esc_html_e('Search', 'wptravel'); ?></label>
                    <div class="relative">
                        <input
                            type="search"
                            id="mobile-search"
                            name="s"
                            class="w-full px-4 py-2 pr-10 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                            placeholder="<?php esc_attr_e('Search travel guides...', 'wptravel'); ?>"
                            value="<?php echo get_search_query(); ?>"
                        />
                        <button
                            type="submit"
                            class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-500 dark:text-gray-400"
                            aria-label="<?php esc_attr_e('Submit search', 'wptravel'); ?>"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </nav>
    </header>

    <!-- Search Modal -->
    <div id="search-modal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="search-modal-title">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-2xl w-full p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 id="search-modal-title" class="text-xl font-bold text-gray-900 dark:text-white">
                    <?php esc_html_e('Search', 'wptravel'); ?>
                </h2>
                <button
                    id="close-search-modal"
                    class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200"
                    aria-label="<?php esc_attr_e('Close search', 'wptravel'); ?>"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
                <label for="modal-search" class="sr-only"><?php esc_html_e('Search', 'wptravel'); ?></label>
                <div class="relative">
                    <input
                        type="search"
                        id="modal-search"
                        name="s"
                        class="w-full px-4 py-3 pr-12 rounded-lg border-2 border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-lg"
                        placeholder="<?php esc_attr_e('Search travel guides...', 'wptravel'); ?>"
                        value="<?php echo get_search_query(); ?>"
                        autofocus
                    />
                    <button
                        type="submit"
                        class="absolute right-3 top-1/2 -translate-y-1/2 bg-primary-600 hover:bg-primary-700 text-white p-2 rounded-md transition-colors"
                        aria-label="<?php esc_attr_e('Submit search', 'wptravel'); ?>"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
    // Search modal functionality
    (function() {
        const searchToggle = document.getElementById('search-toggle');
        const searchModal = document.getElementById('search-modal');
        const closeModal = document.getElementById('close-search-modal');
        const modalInput = document.getElementById('modal-search');

        if (searchToggle && searchModal) {
            searchToggle.addEventListener('click', function() {
                searchModal.classList.remove('hidden');
                searchModal.classList.add('flex');
                searchToggle.setAttribute('aria-expanded', 'true');
                if (modalInput) modalInput.focus();
            });
        }

        if (closeModal && searchModal) {
            closeModal.addEventListener('click', function() {
                searchModal.classList.add('hidden');
                searchModal.classList.remove('flex');
                if (searchToggle) searchToggle.setAttribute('aria-expanded', 'false');
            });
        }

        // Close on escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && searchModal && !searchModal.classList.contains('hidden')) {
                closeModal.click();
            }
        });

        // Close on outside click
        if (searchModal) {
            searchModal.addEventListener('click', function(e) {
                if (e.target === searchModal) {
                    closeModal.click();
                }
            });
        }
    })();
    </script>

    <main id="main-content" class="site-main flex-grow" role="main">
