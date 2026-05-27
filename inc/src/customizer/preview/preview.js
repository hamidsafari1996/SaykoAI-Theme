/**
 * Customizer Preview entrypoint (modular bindings).
 * 
 * @package SaykoAI
 */

import { PreviewBindingRegistry } from './lib/PreviewBindingRegistry.js';
import { TypographyService } from './services/TypographyService.js';
import { registerCoreLayoutPreview } from './bindings/core-layout.js';
import { registerCursorPreview } from './bindings/cursor.js';
import { registerColorsSitePreview } from './bindings/colors-site.js';
import { registerTypographyControlsPreview } from './bindings/typography-controls.js';
import { registerButtonsPreview } from './bindings/buttons.js';
import { registerNotificationsPreview } from './bindings/notifications.js';
import { registerUiChromePreview } from './bindings/ui-chrome.js';
import { registerHeaderFooterPreview } from './bindings/header-footer.js';
import { registerSinglePostPreview } from './bindings/single-post.js';
import { registerArchivesTaxonomiesPreview } from './bindings/archives-taxonomies.js';
import { registerSearchResultsPreview } from './bindings/search-results.js';
import { registerBlogIndexPreview } from './bindings/blog-index.js';
import { registerPagesSidebarPreview } from './bindings/pages-sidebar.js';
import { registerLlmSingleChatPreview } from './bindings/llm-single-chat.js';

// Initialize live preview when customizer preview is ready
// The script is loaded with 'customize-preview' dependency, so wp.customize should be available
(function () {
    'use strict';
    
    let initialized = false;
    
    // Use WordPress standard pattern for customizer preview initialization
    function init() {
        if (typeof wp === 'undefined' || !wp.customize) {
            // Retry if wp.customize not ready yet (max 20 attempts = 1 second)
            if (init.retries === undefined) {
                init.retries = 0;
            }
            if (init.retries < 20) {
                init.retries++;
                setTimeout(init, 50);
            } else {
                console.error('[SaykoAI Preview] wp.customize not available after retries');
            }
            return;
        }
        
        // Check if customizer is already ready
        let isReady = false;
        try {
            if (wp.customize.state && wp.customize.state('ready')) {
                isReady = wp.customize.state('ready').get();
            }
        } catch (e) {
            // State API might not be available, that's okay
        }
        
        if (isReady && !initialized) {
            // Already ready, initialize immediately
            try {
                initLivePreview();
                initialized = true;
            } catch (error) {
                console.error('[SaykoAI Preview] Error initializing live preview:', error);
            }
        } else if (!initialized) {
            // Not ready yet, wait for ready event
            wp.customize.bind('ready', function () {
                if (!initialized) {
                    try {
                        initLivePreview();
                        initialized = true;
                    } catch (error) {
                        console.error('[SaykoAI Preview] Error initializing live preview:', error);
                    }
                }
            });
            
            // Fallback: if ready event doesn't fire within 1 second, try to initialize anyway
            setTimeout(function () {
                if (!initialized) {
                    try {
                        initLivePreview();
                        initialized = true;
                    } catch (error) {
                        console.error('[SaykoAI Preview] Error initializing live preview (timeout):', error);
                    }
                }
            }, 1000);
        }
    }
    
    // Start initialization immediately
    // In preview iframe, wp.customize should be available, but we wait for ready event
    init();
})();

/**
 * Initialize live preview
 */
function initLivePreview() {
    const typography = new TypographyService(wp);
    const registry = new PreviewBindingRegistry(wp, { typography });

    registry
        .register('layout', ({ wp: wpApi }) => registerCoreLayoutPreview(wpApi))
        .register('cursor', ({ wp: wpApi }) => registerCursorPreview(wpApi))
        .register('colors', ({ wp: wpApi }) => registerColorsSitePreview(wpApi))
        .register('typography', ({ wp: wpApi, typography: typographyService }) =>
            registerTypographyControlsPreview(wpApi, typographyService)
        )
        .register('buttons', ({ wp: wpApi }) => registerButtonsPreview(wpApi))
        .register('notifications', ({ wp: wpApi }) => registerNotificationsPreview(wpApi))
        .register('ui-chrome', ({ wp: wpApi }) => registerUiChromePreview(wpApi))
        .register('header-footer', ({ wp: wpApi }) => registerHeaderFooterPreview(wpApi))
        .register('single-post', ({ wp: wpApi }) => registerSinglePostPreview(wpApi))
        .register('archives', ({ wp: wpApi }) => registerArchivesTaxonomiesPreview(wpApi))
        .register('search', ({ wp: wpApi }) => registerSearchResultsPreview(wpApi))
        .register('blog', ({ wp: wpApi }) => registerBlogIndexPreview(wpApi))
        .register('pages-sidebar', ({ wp: wpApi }) => registerPagesSidebarPreview(wpApi))
        .register('llm-single-chat', ({ wp: wpApi }) => registerLlmSingleChatPreview(wpApi));

    registry.run();
}
