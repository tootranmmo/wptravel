/**
 * Main JavaScript
 * Vanilla JavaScript (no jQuery)
 *
 * @package WPTravel
 * @since 1.0.0
 */

(function() {
    'use strict';

    /**
     * Mobile Menu Toggle
     */
    function initMobileMenu() {
        const menuToggle = document.getElementById('mobile-menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');

        if (!menuToggle || !mobileMenu) return;

        menuToggle.addEventListener('click', function() {
            const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true';

            menuToggle.setAttribute('aria-expanded', !isExpanded);
            mobileMenu.classList.toggle('hidden');
            mobileMenu.classList.toggle('block');

            // Update icon
            const icon = menuToggle.querySelector('svg');
            if (icon) {
                if (isExpanded) {
                    icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>';
                } else {
                    icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>';
                }
            }
        });

        // Close menu on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !mobileMenu.classList.contains('hidden')) {
                menuToggle.click();
            }
        });

        // Close menu when clicking outside
        document.addEventListener('click', function(e) {
            if (!mobileMenu.contains(e.target) && !menuToggle.contains(e.target)) {
                if (!mobileMenu.classList.contains('hidden')) {
                    menuToggle.click();
                }
            }
        });
    }

    /**
     * FAQ Accordion
     */
    function initFAQAccordion() {
        const faqItems = document.querySelectorAll('.faq-item');

        faqItems.forEach(function(item) {
            const question = item.querySelector('.faq-question');
            const answer = item.querySelector('.faq-answer');

            if (!question || !answer) return;

            // Set initial state
            answer.style.display = 'none';
            answer.style.maxHeight = '0';
            answer.style.overflow = 'hidden';
            answer.style.transition = 'max-height 0.3s ease';

            const toggleIcon = document.createElement('svg');
            toggleIcon.className = 'w-5 h-5 transition-transform duration-200';
            toggleIcon.setAttribute('fill', 'none');
            toggleIcon.setAttribute('stroke', 'currentColor');
            toggleIcon.setAttribute('viewBox', '0 0 24 24');
            toggleIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>';

            question.appendChild(toggleIcon);

            question.addEventListener('click', function() {
                const isOpen = answer.style.display === 'block';

                if (isOpen) {
                    answer.style.maxHeight = '0';
                    setTimeout(function() {
                        answer.style.display = 'none';
                    }, 300);
                    toggleIcon.style.transform = 'rotate(0deg)';
                    question.setAttribute('aria-expanded', 'false');
                } else {
                    answer.style.display = 'block';
                    answer.style.maxHeight = answer.scrollHeight + 'px';
                    toggleIcon.style.transform = 'rotate(180deg)';
                    question.setAttribute('aria-expanded', 'true');
                }
            });

            // Keyboard support
            question.setAttribute('tabindex', '0');
            question.setAttribute('role', 'button');
            question.setAttribute('aria-expanded', 'false');

            question.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    question.click();
                }
            });
        });
    }

    /**
     * Search Form Enhancement
     */
    function initSearchForm() {
        const searchForm = document.querySelector('.hero-search-form');
        if (!searchForm) return;

        const searchInput = searchForm.querySelector('input[type="search"]');
        if (!searchInput) return;

        // Auto-focus on hero search
        if (window.innerWidth > 768) {
            searchInput.focus();
        }

        // Add search suggestions (if you want to implement)
        searchInput.addEventListener('input', function() {
            const query = this.value;
            if (query.length >= 3) {
                // You can implement AJAX search suggestions here
                console.log('Searching for:', query);
            }
        });
    }

    /**
     * Smooth Scroll
     */
    function initSmoothScroll() {
        const links = document.querySelectorAll('a[href^="#"]');

        links.forEach(function(link) {
            link.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (href === '#') return;

                const target = document.querySelector(href);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });

                    // Update URL without jumping
                    history.pushState(null, null, href);

                    // Set focus for accessibility
                    target.setAttribute('tabindex', '-1');
                    target.focus();
                }
            });
        });
    }

    /**
     * Back to Top Button
     */
    function initBackToTop() {
        const backToTopBtn = document.createElement('button');
        backToTopBtn.id = 'back-to-top';
        backToTopBtn.className = 'fixed bottom-24 right-6 bg-primary-600 hover:bg-primary-700 text-white p-3 rounded-full shadow-lg opacity-0 pointer-events-none transition-opacity duration-200 z-40';
        backToTopBtn.setAttribute('aria-label', 'Back to top');
        backToTopBtn.innerHTML = '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>';

        document.body.appendChild(backToTopBtn);

        // Show/hide based on scroll position
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                backToTopBtn.style.opacity = '1';
                backToTopBtn.style.pointerEvents = 'auto';
            } else {
                backToTopBtn.style.opacity = '0';
                backToTopBtn.style.pointerEvents = 'none';
            }
        });

        // Scroll to top on click
        backToTopBtn.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    /**
     * Lazy Load Images Enhancement
     */
    function enhanceLazyLoading() {
        // Add fade-in effect for lazy loaded images
        const images = document.querySelectorAll('img[loading="lazy"]');

        images.forEach(function(img) {
            img.style.opacity = '0';
            img.style.transition = 'opacity 0.3s';

            img.addEventListener('load', function() {
                this.style.opacity = '1';
            });

            // If already loaded
            if (img.complete) {
                img.style.opacity = '1';
            }
        });
    }

    /**
     * External Links
     */
    function handleExternalLinks() {
        const links = document.querySelectorAll('a[href^="http"]');

        links.forEach(function(link) {
            const href = link.getAttribute('href');

            // Check if it's an external link
            if (!href.includes(window.location.hostname)) {
                link.setAttribute('target', '_blank');
                link.setAttribute('rel', 'noopener noreferrer');

                // Add icon for external links
                if (!link.querySelector('.external-link-icon')) {
                    const icon = document.createElement('svg');
                    icon.className = 'external-link-icon inline-block w-4 h-4 ml-1';
                    icon.setAttribute('fill', 'none');
                    icon.setAttribute('stroke', 'currentColor');
                    icon.setAttribute('viewBox', '0 0 24 24');
                    icon.setAttribute('aria-hidden', 'true');
                    icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>';

                    link.appendChild(icon);
                }
            }
        });
    }

    /**
     * Copy Code Blocks
     */
    function initCodeCopy() {
        const codeBlocks = document.querySelectorAll('pre code');

        codeBlocks.forEach(function(codeBlock) {
            const pre = codeBlock.parentElement;
            const wrapper = document.createElement('div');
            wrapper.className = 'code-block-wrapper relative';

            const copyBtn = document.createElement('button');
            copyBtn.className = 'copy-code-btn absolute top-2 right-2 bg-gray-700 hover:bg-gray-600 text-white px-3 py-1 rounded text-sm transition-colors';
            copyBtn.textContent = 'Copy';
            copyBtn.setAttribute('aria-label', 'Copy code to clipboard');

            pre.parentNode.insertBefore(wrapper, pre);
            wrapper.appendChild(pre);
            wrapper.appendChild(copyBtn);

            copyBtn.addEventListener('click', function() {
                const code = codeBlock.textContent;

                navigator.clipboard.writeText(code).then(function() {
                    copyBtn.textContent = 'Copied!';
                    copyBtn.classList.add('bg-green-600');

                    setTimeout(function() {
                        copyBtn.textContent = 'Copy';
                        copyBtn.classList.remove('bg-green-600');
                    }, 2000);
                }).catch(function(err) {
                    console.error('Failed to copy:', err);
                });
            });
        });
    }

    /**
     * Accessibility: Skip to Main Content
     */
    function initSkipToMain() {
        const skipLink = document.querySelector('.skip-to-main');
        const mainContent = document.getElementById('main-content');

        if (!skipLink || !mainContent) return;

        skipLink.addEventListener('click', function(e) {
            e.preventDefault();
            mainContent.setAttribute('tabindex', '-1');
            mainContent.focus();
        });
    }

    /**
     * Initialize all functions
     */
    function init() {
        initMobileMenu();
        initFAQAccordion();
        initSearchForm();
        initSmoothScroll();
        initBackToTop();
        enhanceLazyLoading();
        handleExternalLinks();
        initCodeCopy();
        initSkipToMain();

        console.log('WP Travel Theme initialized');
    }

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    // Expose for debugging
    window.wptravelMain = {
        init: init
    };
})();
