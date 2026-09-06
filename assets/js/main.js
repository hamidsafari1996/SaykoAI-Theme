/**
 * SaykoAI Theme Main JavaScript
 * Enhanced interactions for Tailwind CSS components
 */

(function($) {
    'use strict';

    // DOM ready function
    function ready(fn) {
        if (document.readyState !== 'loading') {
            fn();
        } else {
            document.addEventListener('DOMContentLoaded', fn);
        }
    }

    // Initialize theme functionality
    ready(function() {
        initMobileMenu();
        initScrollAnimations();
        initLazyLoading();
        initSearchToggle();
        initSmoothScroll();
        initHeaderEffects();
        initStickyHeader();
        initHeaderVisibility();
    });

    /**
     * Mobile Menu Toggle
     */
    function initMobileMenu() {
        const mobileMenuButton = document.querySelector('.mobile-menu-button');
        const mobileNavigation = document.querySelector('.mobile-navigation');
        
        if (mobileMenuButton && mobileNavigation) {
            mobileMenuButton.addEventListener('click', function() {
                const isHidden = mobileNavigation.classList.contains('hidden');
                
                if (isHidden) {
                    mobileNavigation.classList.remove('hidden');
                    mobileNavigation.classList.add('animate-slide-down');
                    mobileMenuButton.setAttribute('aria-expanded', 'true');
                } else {
                    mobileNavigation.classList.add('hidden');
                    mobileNavigation.classList.remove('animate-slide-down');
                    mobileMenuButton.setAttribute('aria-expanded', 'false');
                }
            });
        }
    }

    /**
     * Scroll Animations
     */
    function initScrollAnimations() {
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fade-in');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        // Observe elements that should animate on scroll
        const animateElements = document.querySelectorAll('.card, .feature-card, .wp-block');
        animateElements.forEach(function(element) {
            observer.observe(element);
        });
    }

    /**
     * Lazy Loading for Images
     */
    function initLazyLoading() {
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.remove('opacity-0');
                        img.classList.add('opacity-100', 'transition-opacity', 'duration-300');
                        imageObserver.unobserve(img);
                    }
                });
            });

            const lazyImages = document.querySelectorAll('img[data-src]');
            lazyImages.forEach(function(img) {
                img.classList.add('opacity-0');
                imageObserver.observe(img);
            });
        }
    }

    /**
     * Search Toggle
     */
    function initSearchToggle() {
        const searchToggle = document.querySelector('.search-toggle');
        const searchForm = document.querySelector('.search-form');
        
        if (searchToggle && searchForm) {
            searchToggle.addEventListener('click', function(e) {
                e.preventDefault();
                searchForm.classList.toggle('hidden');
                
                if (!searchForm.classList.contains('hidden')) {
                    const searchField = searchForm.querySelector('.search-field');
                    if (searchField) {
                        searchField.focus();
                    }
                }
            });
        }
    }

    /**
     * Smooth Scroll for Anchor Links
     */
    function initSmoothScroll() {
        const anchorLinks = document.querySelectorAll('a[href^="#"]');
        
        anchorLinks.forEach(function(link) {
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
                }
            });
        });
    }

    /**
     * Form Enhancements
     */
    function initFormEnhancements() {
        // Add focus classes to form inputs
        const inputs = document.querySelectorAll('.input, .textarea, .select');
        
        inputs.forEach(function(input) {
            input.addEventListener('focus', function() {
                this.parentNode.classList.add('input-focused');
            });
            
            input.addEventListener('blur', function() {
                this.parentNode.classList.remove('input-focused');
            });
        });

        // Handle comment form submission
        const commentForm = document.querySelector('.comment-form');
        if (commentForm) {
            commentForm.addEventListener('submit', function() {
                const submitButton = this.querySelector('input[type="submit"]');
                if (submitButton) {
                    submitButton.disabled = true;
                    submitButton.value = 'Submitting...';
                    submitButton.classList.add('opacity-50', 'cursor-not-allowed');
                }
            });
        }
    }

    /**
     * Utility Functions
     */
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = function() {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    // Back to top button
    function initBackToTop() {
        const backToTop = document.getElementById('scroll-to-top');
        if (!backToTop) return;

        // Apply CSS variables and classes based on customizer settings
        function applyCustomizerSettings() {
            // Get alignment setting
            const alignment = getComputedStyle(document.documentElement).getPropertyValue('--theme-customizer-scroll-to-top-alignment').trim();
            if (alignment === 'left') {
                backToTop.classList.add('left');
            } else {
                backToTop.classList.remove('left');
            }

            // Get visibility settings
            const desktopVisible = getComputedStyle(document.documentElement).getPropertyValue('--theme-customizer-scroll-to-top-visibility-desktop').trim();
            const tabletVisible = getComputedStyle(document.documentElement).getPropertyValue('--theme-customizer-scroll-to-top-visibility-tablet').trim();
            const mobileVisible = getComputedStyle(document.documentElement).getPropertyValue('--theme-customizer-scroll-to-top-visibility-mobile').trim();

            // Remove existing visibility classes
            backToTop.classList.remove('hide-desktop', 'hide-tablet', 'hide-mobile');

            // Add visibility classes based on settings
            if (desktopVisible === '0') backToTop.classList.add('hide-desktop');
            if (tabletVisible === '0') backToTop.classList.add('hide-tablet');
            if (mobileVisible === '0') backToTop.classList.add('hide-mobile');
        }

        // Apply settings on load
        applyCustomizerSettings();

        // Listen for customizer changes
        document.addEventListener('customize-preview-ready', applyCustomizerSettings);

        const toggleVisibility = debounce(function() {
            if (window.pageYOffset > 300) {
                backToTop.classList.add('show');
            } else {
                backToTop.classList.remove('show');
            }
        }, 100);

        window.addEventListener('scroll', toggleVisibility);

        backToTop.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    // Initialize back to top button
    ready(initBackToTop);

    // Initialize form enhancements
    ready(initFormEnhancements);

    // Header Builder functionality
    const headerBuilder = {
        init: function() {
            this.stickyHeader();
            this.mobileMenu();
            this.searchToggle();
        },

        // Sticky Header
        stickyHeader: function() {
            const header = document.querySelector('.sticky-header');
            if (!header) return;

            let lastScrollTop = 0;
            const scrollThreshold = 50;

            window.addEventListener('scroll', function() {
                const currentScroll = window.pageYOffset || document.documentElement.scrollTop;
                
                // Show/hide header based on scroll direction
                if (currentScroll > lastScrollTop && currentScroll > scrollThreshold) {
                    // Scrolling down & past threshold
                    header.style.transform = 'translateY(-100%)';
                } else {
                    // Scrolling up or at top
                    header.style.transform = 'translateY(0)';
                }
                
                lastScrollTop = currentScroll <= 0 ? 0 : currentScroll;
            }, false);
        },

        // Mobile Menu Toggle
        mobileMenu: function() {
            // Default header menu is handled by navigation.js.
            if (document.querySelector('.sa-header-default .menu-toggle')) {
                return;
            }

            const menuToggle = document.querySelector('.menu-toggle');
            if (!menuToggle) return;

            menuToggle.addEventListener('click', function() {
                const navigation = this.closest('.main-navigation');
                navigation.classList.toggle('toggled');
                
                const expanded = navigation.classList.contains('toggled');
                this.setAttribute('aria-expanded', expanded);
                
                // Animate hamburger icon
                const lines = this.querySelectorAll('.line');
                if (expanded) {
                    lines[0].style.transform = 'rotate(45deg) translate(5px, 5px)';
                    lines[1].style.opacity = '0';
                    lines[2].style.transform = 'rotate(-45deg) translate(5px, -5px)';
                } else {
                    lines[0].style.transform = 'none';
                    lines[1].style.opacity = '1';
                    lines[2].style.transform = 'none';
                }
            });

            // Close menu when clicking outside
            document.addEventListener('click', function(event) {
                const navigation = document.querySelector('.main-navigation.toggled');
                const menuToggle = document.querySelector('.menu-toggle');
                
                if (navigation && !navigation.contains(event.target) && event.target !== menuToggle) {
                    navigation.classList.remove('toggled');
                    menuToggle.setAttribute('aria-expanded', 'false');
                    
                    // Reset hamburger icon
                    const lines = menuToggle.querySelectorAll('.line');
                    lines[0].style.transform = 'none';
                    lines[1].style.opacity = '1';
                    lines[2].style.transform = 'none';
                }
            });
        },

        // Search Toggle
        searchToggle: function() {
            const searchToggles = document.querySelectorAll('.search-toggle');
            if (!searchToggles.length) return;

            searchToggles.forEach(function(toggle) {
                toggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    const searchModal = document.querySelector('.search-modal');
                    searchModal.classList.add('active');
                    
                    // Focus search field
                    setTimeout(function() {
                        searchModal.querySelector('.search-field').focus();
                    }, 100);
                });
            });

            // Close search modal
            const closeButtons = document.querySelectorAll('.search-modal-close');
            closeButtons.forEach(function(button) {
                button.addEventListener('click', function() {
                    const searchModal = document.querySelector('.search-modal');
                    searchModal.classList.remove('active');
                });
            });

            // Close search modal on ESC key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    const searchModal = document.querySelector('.search-modal.active');
                    if (searchModal) {
                        searchModal.classList.remove('active');
                    }
                }
            });

            // Close search modal when clicking outside
            document.addEventListener('click', function(e) {
                const searchModal = document.querySelector('.search-modal.active');
                if (searchModal && e.target === searchModal) {
                    searchModal.classList.remove('active');
                }
            });
        }
    };

    /**
     * Initialize Header Effects
     */
    function initHeaderEffects() {
        const header = document.querySelector('#sa-masthead, .site-header');
        if (!header) return;

        const effect = header.getAttribute('data-effect');
        const animationSpeed = getComputedStyle(document.documentElement)
            .getPropertyValue('--theme-customizer-header-animation-speed')
            .replace('ms', '') || '300';

        // Apply effect-specific styles
        switch (effect) {
            case 'fade':
                header.style.transition = `opacity ${animationSpeed}ms ease`;
                break;
            case 'slide-down':
                header.style.transition = `transform ${animationSpeed}ms ease`;
                break;
            case 'auto-hide-show':
                header.style.transition = `transform ${animationSpeed}ms ease`;
                header.style.position = 'relative';
                header.style.zIndex = '1000';
                break;
        }
    }

    /**
     * Initialize Sticky Header
     */
    function initStickyHeader() {
        const header = document.querySelector('#sa-masthead, .site-header');
        if (!header || !header.hasAttribute('data-sticky')) return;

        let lastScrollTop = 0;
        let ticking = false;
        let headerHeight = 0;
        let isSticky = false;

        // Cache header height and recalculate on resize
        function updateHeaderHeight() {
            headerHeight = header.offsetHeight;
            // Set CSS variable for header height
            document.documentElement.style.setProperty('--header-height', headerHeight + 'px');
        }

        function updateHeader() {
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            const effect = header.getAttribute('data-effect');

            // Check visibility settings
            const desktopVisible = getComputedStyle(document.documentElement)
                .getPropertyValue('--theme-customizer-header-visibility-desktop')
                .trim();
            const tabletVisible = getComputedStyle(document.documentElement)
                .getPropertyValue('--theme-customizer-header-visibility-tablet')
                .trim();
            const mobileVisible = getComputedStyle(document.documentElement)
                .getPropertyValue('--theme-customizer-header-visibility-mobile')
                .trim();

            // Determine if sticky should be active based on screen size and visibility
            let shouldBeSticky = false;
            if (window.innerWidth > 1024 && desktopVisible === '1') {
                shouldBeSticky = true;
            } else if (window.innerWidth <= 1024 && window.innerWidth > 768 && tabletVisible === '1') {
                shouldBeSticky = true;
            } else if (window.innerWidth <= 768 && mobileVisible === '1') {
                shouldBeSticky = true;
            }

            // Only apply sticky behavior if visibility allows it
            if (shouldBeSticky) {
                // Add small offset to prevent jumpy behavior
                const stickyThreshold = headerHeight + 10;
                
                // Add sticky class when scrolled past header
                if (scrollTop > stickyThreshold && !isSticky) {
                    header.classList.add('sticky');
                    document.body.style.paddingTop = headerHeight + 'px';
                    isSticky = true;
                } else if (scrollTop <= stickyThreshold && isSticky) {
                    header.classList.remove('sticky');
                    document.body.style.paddingTop = '0px';
                    isSticky = false;
                }

                // Handle auto-hide-show effect
                if (effect === 'auto-hide-show') {
                    if (scrollTop > lastScrollTop && scrollTop > stickyThreshold) {
                        // Scrolling down - hide header
                        header.style.transform = 'translateY(-100%)';
                    } else {
                        // Scrolling up - show header
                        header.style.transform = 'translateY(0)';
                    }
                } else {
                    // Reset transform for other effects
                    header.style.transform = 'translateY(0)';
                }
            } else {
                // Remove sticky class if visibility doesn't allow it
                if (isSticky) {
                    header.classList.remove('sticky');
                    document.body.style.paddingTop = '0px';
                    isSticky = false;
                }
                header.style.transform = 'translateY(0)';
            }

            lastScrollTop = scrollTop;
            ticking = false;
        }

        function requestTick() {
            if (!ticking) {
                requestAnimationFrame(updateHeader);
                ticking = true;
            }
        }

        // Initialize header height
        updateHeaderHeight();
        
        window.addEventListener('scroll', requestTick, { passive: true });
        window.addEventListener('resize', function() {
            updateHeaderHeight();
            requestTick();
        }, { passive: true });
    }

    /**
     * Initialize Header Visibility
     */
    function initHeaderVisibility() {
        const header = document.querySelector('#sa-masthead, .site-header');
        if (!header) return;

        function updateVisibility() {
            // Get visibility values from CSS custom properties
            const desktopVisible = getComputedStyle(document.documentElement)
                .getPropertyValue('--theme-customizer-header-visibility-desktop')
                .trim();
            const tabletVisible = getComputedStyle(document.documentElement)
                .getPropertyValue('--theme-customizer-header-visibility-tablet')
                .trim();
            const mobileVisible = getComputedStyle(document.documentElement)
                .getPropertyValue('--theme-customizer-header-visibility-mobile')
                .trim();

            // Remove existing visibility classes
            header.classList.remove('hidden-tablet', 'hidden-mobile');

            // Apply visibility based on screen size
            if (window.innerWidth <= 1024 && tabletVisible === '0') {
                header.classList.add('hidden-tablet');
            }
            if (window.innerWidth <= 768 && mobileVisible === '0') {
                header.classList.add('hidden-mobile');
            }
        }

        // Update on load and resize
        updateVisibility();
        window.addEventListener('resize', updateVisibility);
    }

    /**
     * Initialize Sidebar Position
     */
    function initSidebarPosition() {
        const sidebarPosition = getComputedStyle(document.documentElement).getPropertyValue('--theme-customizer-sidebar-position').trim();
        
        // Apply data attributes to sidebar elements
        const sidebarElements = document.querySelectorAll('.sidebar, .widget-area, #secondary, .sidebar-container');
        sidebarElements.forEach(element => {
            element.setAttribute('data-position', sidebarPosition);
        });
        
        // Apply data attributes to content area
        const contentArea = document.querySelector('.content-area');
        if (contentArea) {
            contentArea.setAttribute('data-sidebar-position', sidebarPosition);
        }
    }

    // Initialize when DOM is ready
    $(document).ready(function() {
        headerBuilder.init();
        initSidebarPosition();
    });

})(jQuery); 
document.addEventListener('DOMContentLoaded', function() {
    const copyButtons = document.querySelectorAll('.copy-link-btn');
    copyButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const url = this.getAttribute('data-url');
            navigator.clipboard.writeText(url).then(() => {
                const originalText = this.innerHTML;
                this.innerHTML = '✅ ' + saykoaiCopy?.copiedText || 'Copied!';
                setTimeout(() => {
                    this.innerHTML = originalText;
                }, 2000);
            });
        });
    });
});