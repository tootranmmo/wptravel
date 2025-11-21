/**
 * 5-Star Rating System
 * Vanilla JavaScript (no jQuery)
 *
 * @package WPTravel
 * @since 1.0.0
 */

(function() {
    'use strict';

    // Initialize rating system
    function initRatingSystem() {
        const ratingWrappers = document.querySelectorAll('.wptravel-rating-wrapper');

        ratingWrappers.forEach(function(wrapper) {
            const stars = wrapper.querySelectorAll('.star');
            const postId = wrapper.dataset.postId;

            stars.forEach(function(star, index) {
                // Click handler
                star.addEventListener('click', function() {
                    handleRating(postId, index + 1, wrapper);
                });

                // Keyboard support
                star.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        handleRating(postId, index + 1, wrapper);
                    }
                });

                // Hover effect
                star.addEventListener('mouseenter', function() {
                    highlightStars(stars, index + 1);
                });

                star.addEventListener('focus', function() {
                    highlightStars(stars, index + 1);
                });
            });

            // Reset on mouse leave
            wrapper.addEventListener('mouseleave', function() {
                resetStars(wrapper);
            });
        });
    }

    // Highlight stars on hover
    function highlightStars(stars, rating) {
        stars.forEach(function(star, index) {
            if (index < rating) {
                star.classList.add('filled');
                star.classList.remove('empty');
            } else {
                star.classList.remove('filled');
                star.classList.add('empty');
            }
        });
    }

    // Reset stars to current rating
    function resetStars(wrapper) {
        const stars = wrapper.querySelectorAll('.star');
        const filledCount = wrapper.querySelectorAll('.star.user-rated').length;

        if (filledCount > 0) {
            // User has rated, show their rating
            stars.forEach(function(star, index) {
                if (star.classList.contains('user-rated')) {
                    star.classList.add('filled');
                    star.classList.remove('empty');
                } else {
                    star.classList.remove('filled');
                    star.classList.add('empty');
                }
            });
        } else {
            // Show average rating
            const ratingValue = parseFloat(wrapper.querySelector('.rating-value').textContent);
            const roundedRating = Math.round(ratingValue);

            stars.forEach(function(star, index) {
                if (index < roundedRating) {
                    star.classList.add('filled');
                    star.classList.remove('empty');
                } else {
                    star.classList.remove('filled');
                    star.classList.add('empty');
                }
            });
        }
    }

    // Handle rating submission
    function handleRating(postId, rating, wrapper) {
        // Show loading state
        wrapper.classList.add('rating-loading');

        // Prepare data
        const formData = new FormData();
        formData.append('action', 'wptravel_submit_rating');
        formData.append('post_id', postId);
        formData.append('rating', rating);
        formData.append('nonce', wptravel.nonce);

        // Send AJAX request
        fetch(wptravel.ajax_url, {
            method: 'POST',
            credentials: 'same-origin',
            body: formData
        })
        .then(function(response) {
            return response.json();
        })
        .then(function(data) {
            wrapper.classList.remove('rating-loading');

            if (data.success) {
                // Update UI
                updateRatingDisplay(wrapper, rating, data.data.rating, data.data.rating_count);

                // Show success message
                showMessage(wrapper, data.data.message, 'success');

                // Mark stars as user-rated
                const stars = wrapper.querySelectorAll('.star');
                stars.forEach(function(star, index) {
                    if (index < rating) {
                        star.classList.add('user-rated');
                    } else {
                        star.classList.remove('user-rated');
                    }
                });
            } else {
                showMessage(wrapper, data.data.message || 'An error occurred', 'error');
            }
        })
        .catch(function(error) {
            wrapper.classList.remove('rating-loading');
            console.error('Rating error:', error);
            showMessage(wrapper, 'Failed to submit rating. Please try again.', 'error');
        });
    }

    // Update rating display
    function updateRatingDisplay(wrapper, userRating, averageRating, ratingCount) {
        const ratingValue = wrapper.querySelector('.rating-value');
        const ratingCountEl = wrapper.querySelector('.rating-count');
        const userNotice = wrapper.querySelector('.user-rating-notice');

        if (ratingValue) {
            ratingValue.textContent = averageRating;
        }

        if (ratingCountEl) {
            const plural = ratingCount === 1 ? 'rating' : 'ratings';
            ratingCountEl.textContent = `(${ratingCount.toLocaleString()} ${plural})`;
        }

        // Update or create user notice
        if (userNotice) {
            userNotice.textContent = `You rated this ${userRating} stars`;
        } else {
            const notice = document.createElement('p');
            notice.className = 'user-rating-notice text-xs text-gray-500 dark:text-gray-500 mt-1';
            notice.textContent = `You rated this ${userRating} stars`;
            wrapper.appendChild(notice);
        }
    }

    // Show message
    function showMessage(wrapper, message, type) {
        // Remove existing message
        const existingMsg = wrapper.querySelector('.rating-message');
        if (existingMsg) {
            existingMsg.remove();
        }

        // Create new message
        const messageEl = document.createElement('div');
        messageEl.className = `rating-message text-sm mt-2 ${type === 'success' ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'}`;
        messageEl.textContent = message;
        messageEl.setAttribute('role', 'alert');

        wrapper.appendChild(messageEl);

        // Auto-remove after 3 seconds
        setTimeout(function() {
            messageEl.style.transition = 'opacity 0.3s';
            messageEl.style.opacity = '0';
            setTimeout(function() {
                messageEl.remove();
            }, 300);
        }, 3000);
    }

    // Animate rating on page load
    function animateRating() {
        const ratingWrappers = document.querySelectorAll('.wptravel-rating-wrapper');

        ratingWrappers.forEach(function(wrapper) {
            const stars = wrapper.querySelectorAll('.star');
            const ratingValue = parseFloat(wrapper.querySelector('.rating-value').textContent);
            const roundedRating = Math.round(ratingValue);

            stars.forEach(function(star, index) {
                if (index < roundedRating) {
                    setTimeout(function() {
                        star.classList.add('filled');
                        star.style.animation = 'rating-pop 0.3s ease-out';
                    }, index * 50);
                }
            });
        });
    }

    // Add CSS animation
    function addAnimationStyles() {
        if (document.getElementById('rating-animation-styles')) {
            return;
        }

        const style = document.createElement('style');
        style.id = 'rating-animation-styles';
        style.textContent = `
            @keyframes rating-pop {
                0% {
                    transform: scale(0.8);
                    opacity: 0;
                }
                50% {
                    transform: scale(1.2);
                }
                100% {
                    transform: scale(1);
                    opacity: 1;
                }
            }

            .rating-loading {
                opacity: 0.6;
                pointer-events: none;
            }

            .star {
                transition: all 0.2s ease;
                cursor: pointer;
            }

            .star:hover {
                transform: scale(1.1);
            }

            .star:focus {
                outline: 2px solid currentColor;
                outline-offset: 2px;
            }
        `;

        document.head.appendChild(style);
    }

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            addAnimationStyles();
            initRatingSystem();
            animateRating();
        });
    } else {
        addAnimationStyles();
        initRatingSystem();
        animateRating();
    }

    // Expose for debugging
    window.wptravelRating = {
        init: initRatingSystem
    };
})();
