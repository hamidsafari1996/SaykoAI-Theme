/**
 * Customizer Controls with React
 * 
 * @package SaykoAI
 */

import { createRoot } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import TabsControl from './components/TabsControl';
import SliderControl from './components/SliderControl';
import SwitchControl from './components/SwitchControl';
import NumberInputControl from './components/NumberInputControl';
import SpacingControl from './components/SpacingControl';
import ResponsiveControl from './components/ResponsiveControl';
import ColorButtonControl from './components/ColorButtonControl';
import FontSelectorControl from './components/FontSelectorControl';
import SvgRadioButtonControl from './components/SvgRadioButtonControl';
import ToggleButtonGroupControl from './components/ToggleButtonGroupControl';
import SelectBoxControl from './components/SelectBoxControl';
import GlobalPaletteControl from './components/GlobalPaletteControl';
import GlobalColorPicker from './components/GlobalColorPicker';
import BackgroundControl from './components/BackgroundControl';

// Wait for the customizer to be ready
wp.customize.bind('ready', () => {
    // Initialize all React-based controls
    initReactControls();
    initCategoryLayoutDependentControls();

    // Robustly inject Light/Dark mode toggle and remove "Hide Controls" label
    const tryInjectToggle = () => {
        const collapseBtn = document.querySelector('.collapse-sidebar');
        const header = document.querySelector('.wp-full-overlay-header');
        if (!collapseBtn && !header) return false;
        const labelEl = collapseBtn ? collapseBtn.querySelector('.collapse-sidebar-label') : null;
        if (labelEl) {
            labelEl.style.display = 'none';
        }
        if (document.getElementById('saykoai-dark-mode-toggle')) return true;

        const toggleBtn = document.createElement('button');
        toggleBtn.id = 'saykoai-dark-mode-toggle';
        toggleBtn.type = 'button';
        toggleBtn.setAttribute('aria-label', 'Toggle light/dark mode');
        toggleBtn.className = 'saykoai-dark-toggle h-full top-0';

        // Icons
        const moonSvg = '<svg width="14" height="14" viewBox="0 0 30 30" aria-hidden="true" fill="#656a6f" focusable="false"><path d="M29.6,18.6C27.9,25.2,22,30,15,30C6.7,30,0,23.3,0,15C0,8,4.8,2.1,11.4,0.4c1-0.2,2-0.4,3-0.4c-0.4,1.3-0.7,2.6-0.7,4.1c0,6.8,5.5,12.3,12.3,12.3c1.4,0,2.8-0.2,4.1-0.7C30,16.7,29.8,17.7,29.6,18.6z"></path></svg>';
        const sunSvg = '<svg width="20" height="20" viewBox="0 0 30 30" aria-hidden="true" fill="#e5e7eb" focusable="false"><path d="M15,6.9c-4.5,0-8.1,3.6-8.1,8.1c0,4.5,3.6,8.1,8.1,8.1s8.1-3.6,8.1-8.1C23.1,10.5,19.5,6.9,15,6.9z M15,4.6c0.6,0,1.2-0.5,1.2-1.2V1.2C16.2,0.5,15.6,0,15,0c-0.6,0-1.2,0.5-1.2,1.2v2.3C13.8,4.1,14.4,4.6,15,4.6z M15,25.4c-0.6,0-1.2,0.5-1.2,1.2v2.3c0,0.6,0.5,1.2,1.2,1.2c0.6,0,1.2-0.5,1.2-1.2v-2.3C16.2,25.9,15.6,25.4,15,25.4z M24,7.7L25.6,6c0.5-0.5,0.5-1.2,0-1.6c-0.5-0.5-1.2-0.5-1.6,0L22.3,6c-0.5,0.5-0.5,1.2,0,1.6C22.8,8.1,23.5,8.1,24,7.7z M6,22.3L4.4,24c-0.5,0.5-0.5,1.2,0,1.6c0.5,0.5,1.2,0.5,1.6,0L7.7,24c0.5-0.5,0.5-1.2,0-1.6C7.2,21.9,6.5,21.9,6,22.3z M4.6,15c0-0.6-0.5-1.2-1.2-1.2H1.2C0.5,13.8,0,14.4,0,15c0,0.6,0.5,1.2,1.2,1.2h2.3C4.1,16.2,4.6,15.6,4.6,15z M28.8,13.8h-2.3c-0.6,0-1.2,0.5-1.2,1.2c0,0.6,0.5,1.2,1.2,1.2h2.3c0.6,0,1.2-0.5,1.2-1.2C30,14.4,29.5,13.8,28.8,13.8z M6,7.7c0.5,0.5,1.2,0.5,1.6,0c0.5-0.5,0.5-1.2,0-1.6L6,4.4c-0.5-0.5-1.2-0.5-1.6,0C3.9,4.8,3.9,5.6,4.4,6L6,7.7z M24,22.3c-0.5-0.5-1.2-0.5-1.6,0c-0.5,0.5-0.5,1.2,0,1.6l1.6,1.6c0.5,0.5,1.2,0.5,1.6,0c0.5-0.5,0.5-1.2,0-1.6L24,22.3z"></path></svg>';

        const current = (localStorage.getItem('saykoai_customizer_dark_mode') || 'light');
        const isDark = current === 'dark';
        document.body.classList.toggle('saykoai-dark', isDark);
        toggleBtn.innerHTML = isDark ? sunSvg : moonSvg;
        toggleBtn.title = isDark ? 'Switch to light mode' : 'Switch to dark mode';
        toggleBtn.setAttribute('aria-label', toggleBtn.title);

        toggleBtn.addEventListener('click', () => {
            const nowDark = !document.body.classList.contains('saykoai-dark');
            document.body.classList.toggle('saykoai-dark', nowDark);
            localStorage.setItem('saykoai_customizer_dark_mode', nowDark ? 'dark' : 'light');
            toggleBtn.innerHTML = nowDark ? sunSvg : moonSvg;
            toggleBtn.title = nowDark ? 'Switch to light mode' : 'Switch to dark mode';
            toggleBtn.setAttribute('aria-label', toggleBtn.title);
        });

        if (collapseBtn) {
            collapseBtn.insertAdjacentElement('afterend', toggleBtn);
        } else if (header) {
            header.appendChild(toggleBtn);
        }
        return true;
    };

    // Attempt immediate injection; if controls header not ready yet, observe DOM
    if (!tryInjectToggle()) {
        const observer = new MutationObserver(() => {
            if (tryInjectToggle()) {
                observer.disconnect();
            }
        });
        observer.observe(document.body, { childList: true, subtree: true });
    }
});

// MUI example function removed

/**
 * Initialize all React-based controls
 */
function initReactControls() {
    // Initialize tab controls
    initTabControls();
    
    // Initialize slider controls
    initSliderControls();
    
    // Initialize switch controls
    initSwitchControls();
    
    // Initialize number input controls
    initNumberInputControls();
    
    // Initialize spacing controls
    initSpacingControls();
    
    // Initialize responsive controls
    initResponsiveControls();
    
    // Initialize color button controls
    initColorButtonControls();
    
    // Initialize font selector controls
    initFontSelectorControls();
    
    // Initialize SVG radio button controls
    initSvgRadioButtonControls();
    
    // Initialize toggle button group controls
    initToggleButtonGroupControls();
    
    // Initialize select box controls
    initSelectBoxControls();
    initGlobalPaletteControls();
    initBackgroundControls();
}

// Expose initColorButtonControls globally for live updates
window.initColorButtonControls = initColorButtonControls;

/**
 * Show "Layout Template" only when Category Layout is Gutenberg (Customizer active state is not re-bound to JSON settings).
 */
function initCategoryLayoutDependentControls() {
    const parseLayout = (raw) => {
        try {
            const data = typeof raw === 'string' ? JSON.parse(raw) : raw;
            return data && data.selected ? data.selected : 'normal';
        } catch (e) {
            return 'normal';
        }
    };

    const bindLayoutTemplateControl = (layoutSettingId, templateControlId) => {
        const sync = () => {
        const control = wp.customize.control(templateControlId);
        if (!control || !control.container) {
            return;
        }
            const setting = wp.customize(layoutSettingId);
            if (!setting) {
                return;
            }
            const layout = parseLayout(setting.get());
        control.container.toggle(layout === 'gutenberg');
    };

        wp.customize(layoutSettingId, (setting) => {
        setting.bind(sync);
    });
    sync();
    };

    bindLayoutTemplateControl('categories_layout', 'saykoai_active_category_layout');
    bindLayoutTemplateControl('blog_layout', 'saykoai_active_blog_layout');
    bindLayoutTemplateControl('author_layout', 'saykoai_active_author_layout');
    bindLayoutTemplateControl('search_layout', 'saykoai_active_search_layout');
}

/**
 * Initialize tab controls
 */
function initTabControls() {
    // Find all tab controls
    const tabControls = document.querySelectorAll('.saykoai-react-tabs-control');
    
    tabControls.forEach(container => {
        const controlId = container.dataset.controlId;
        const sectionId = container.dataset.section;
        const availableTabs = container.dataset.availableTabs ? container.dataset.availableTabs.split(',') : [];
        const activeTab = container.dataset.activeTab || (availableTabs.length > 0 ? availableTabs[0] : '');
        const isRtl = container.dataset.isRtl === 'true';
        
        if (!controlId) return;
        
        // Get the tabs configuration from the data attribute
        let tabsConfig = [];
        try {
            tabsConfig = JSON.parse(container.dataset.tabs || '[]');
        } catch (e) {
            console.error('Error parsing tabs configuration:', e);
            return;
        }
        
        // Render the React component
        const root = createRoot(container);
        root.render(
            <TabsControl
                controlId={controlId}
                sectionId={sectionId}
                tabs={tabsConfig}
                activeTab={activeTab}
                availableTabs={availableTabs}
                isRtl={isRtl}
            />
        );
    });
}

/**
 * Initialize slider controls
 */
function initSliderControls() {
    // Find all slider controls
    const sliderControls = document.querySelectorAll('.saykoai-react-slider-control');
    
    sliderControls.forEach(container => {
        const controlId = container.dataset.controlId;
        const value = container.dataset.value;
        const min = parseFloat(container.dataset.min || 0);
        const max = parseFloat(container.dataset.max || 100);
        const step = parseFloat(container.dataset.step || 1);
        const unit = container.dataset.unit || '';
        const label = container.dataset.label || '';
        const description = container.dataset.description || '';
        const isRtl = document.dir === 'rtl' || document.body.classList.contains('rtl');
        
        if (!controlId) return;
        
        // Render the React component
        const root = createRoot(container.querySelector('.saykoai-react-slider-container'));
        root.render(
            <SliderControl
                controlId={controlId}
                value={value}
                min={min}
                max={max}
                step={step}
                unit={unit}
                label={label}
                description={description}
                isRtl={isRtl}
            />
        );
    });
}

/**
 * Initialize switch controls
 */
function initSwitchControls() {
    // Find all switch controls
    const switchControls = document.querySelectorAll('.saykoai-react-switch-control');
    
    switchControls.forEach(container => {
        const controlId = container.dataset.controlId;
        const value = container.dataset.value;
        const label = container.dataset.label || '';
        const description = container.dataset.description || '';
        const isRtl = document.dir === 'rtl' || document.body.classList.contains('rtl');
        
        if (!controlId) return;
        
        // Render the React component
        const root = createRoot(container.querySelector('.saykoai-react-switch-container'));
        root.render(
            <SwitchControl
                controlId={controlId}
                value={value}
                label={label}
                description={description}
                isRtl={isRtl}
            />
        );
    });
}



/**
 * Initialize number input controls
 */
function initNumberInputControls() {
    // Find all number input controls
    const numberInputControls = document.querySelectorAll('.saykoai-react-number-input-control');
    
    numberInputControls.forEach(container => {
        const controlId = container.dataset.controlId;
        const value = container.dataset.value;
        const min = parseFloat(container.dataset.min || 0);
        const max = parseFloat(container.dataset.max || 100);
        const step = parseFloat(container.dataset.step || 1);
        const defaultValue = parseFloat(container.dataset.default || 0);
        const unit = container.dataset.unit || '';
        const label = container.dataset.label || '';
        const description = container.dataset.description || '';
        const isRtl = container.dataset.isRtl === 'true' || document.dir === 'rtl' || document.body.classList.contains('rtl');
        
        if (!controlId) return;
        
        // Ensure we have a valid container
        const renderContainer = container.querySelector('.saykoai-react-number-input-container');
        if (!renderContainer) return;
        
        // Get the hidden input
        const hiddenInput = document.getElementById(`_customize-input-${controlId}`);
        if (!hiddenInput) {
            console.error('Hidden input not found for number input control:', controlId);
            return;
        }
        
        // Helper: safely parse a number (ignores JSON/object-like strings)
        const safelyParseNumber = (raw) => {
            if (raw === null || raw === undefined) return NaN;
            const str = String(raw).trim();
            // If looks like JSON/object/array, ignore
            if (str.startsWith('{') || str.startsWith('[')) return NaN;
            const num = parseFloat(str);
            return Number.isNaN(num) ? NaN : num;
        };
        
        // Helper: clamp to [min, max] respecting step precision
        const clampNumber = (num) => {
            let clamped = Math.max(min, Math.min(max, num));
            const stepStr = String(step);
            const precision = stepStr.includes('.') ? stepStr.split('.')[1].length : 0;
            if (precision > 0) {
                clamped = parseFloat(parseFloat(clamped).toFixed(precision));
            }
            return clamped;
        };
        
        // Determine initial value (prefer hidden input which is linked to the setting)
        let parsedValue;
        try {
            // Try hidden input first
            parsedValue = safelyParseNumber(hiddenInput.value);
            
            // If hidden input is unusable, try Customizer setting
            if (Number.isNaN(parsedValue) && wp.customize && wp.customize(controlId)) {
                const settingValue = wp.customize(controlId).get();
                parsedValue = safelyParseNumber(settingValue);
            }
            
            // If still NaN, use data-value
            if (Number.isNaN(parsedValue)) {
                parsedValue = safelyParseNumber(value);
            }
            
            // Fallback to default if needed
            if (Number.isNaN(parsedValue)) {
                parsedValue = safelyParseNumber(defaultValue);
            }
            
            // Final fallback to min if everything failed
            if (Number.isNaN(parsedValue)) {
                parsedValue = min;
            }
            
            // Clamp and normalize precision
            parsedValue = clampNumber(parsedValue);
            
            // Sync hidden input to match
            hiddenInput.value = String(parsedValue);
        } catch (e) {
            parsedValue = clampNumber(min);
            console.error('Error parsing number input value:', e);
        }
        
        // Render helper so we can re-render on external setting changes
        const renderControl = (currentValue) => {
            // Avoid double-mount
            if (!renderContainer._reactRoot) {
                renderContainer._reactRoot = createRoot(renderContainer);
            }
            renderContainer._reactRoot.render(
                <NumberInputControl
                    key={controlId}
                    controlId={controlId}
                    value={currentValue}
                    min={min}
                    max={max}
                    step={step}
                    unit={unit}
                    label={label}
                    description={description}
                    isRtl={isRtl}
                />
            );
        };
        
        // Initial render
        renderControl(parsedValue);
        
        // Listen for WordPress Customizer setting changes and keep UI in sync
        try {
            if (wp.customize && wp.customize(controlId)) {
                wp.customize(controlId).bind(newValue => {
                    const numValue = safelyParseNumber(newValue);
                    if (!Number.isNaN(numValue)) {
                        const clamped = clampNumber(numValue);
                        // Update hidden input and re-render component
                        hiddenInput.value = String(clamped);
                        renderControl(clamped);
                    }
                });
            }
        } catch (error) {
            console.error('Error binding to Customizer for number input control:', controlId, error);
        }
    });
}

/**
 * Initialize spacing controls
 */
function initSpacingControls() {
    const spacingControls = document.querySelectorAll('.saykoai-react-spacing-control');

    spacingControls.forEach(container => {
        const controlId = container.dataset.controlId;
        let value;

        try {
            // Get the value from WordPress setting first if available
            if (wp.customize && wp.customize(controlId)) {
                const settingValue = wp.customize(controlId).get();
                if (settingValue) {
                    value = typeof settingValue === 'string' ? JSON.parse(settingValue) : settingValue;
                } else {
                    // Fallback to the data attribute
                    value = JSON.parse(container.dataset.value);
                }
            } else {
                // Fallback to the data attribute
                value = JSON.parse(container.dataset.value);
            }
        } catch (e) {
            console.error('Invalid spacing value for controlId:', controlId, e);
            // Default simple value without responsive
            value = {
                top: 0,
                right: 0,
                bottom: 0,
                left: 0,
                linked: true,
                unit: 'px',
            };
        }

        const label = container.dataset.label || '';
        const description = container.dataset.description || '';
        const isRtl = document.dir === 'rtl' || document.body.classList.contains('rtl');

        let units = ['px', '%', 'em', 'rem', 'pt'];
        try {
            if (container.dataset.units) {
                units = JSON.parse(container.dataset.units);
            }
        } catch (e) {
            console.error('Error parsing units:', e);
        }

        if (!controlId) return;

        // Mark that we're in initialization to prevent unnecessary dirty state
        if (wp.customize && wp.customize(controlId)) {
            wp.customize(controlId)._initializing = true;
            
            // Remove the initializing flag after a short delay
            setTimeout(() => {
                if (wp.customize(controlId)) {
                    wp.customize(controlId)._initializing = false;
                }
            }, 500);
        }

        const root = createRoot(container.querySelector('.saykoai-react-spacing-container'));
        root.render(
            <SpacingControl
                controlId={controlId}
                value={value}
                units={units}
                label={label}
                description={description}
                isRtl={isRtl}
            />
        );
    });
}

/**
 * Initialize responsive controls
 */
function initResponsiveControls() {
    const responsiveControls = document.querySelectorAll('.saykoai-react-responsive-control');

    responsiveControls.forEach(container => {
        const controlId = container.dataset.controlId;
        let value;

        try {
            // Get the value from WordPress setting first if available
            if (wp.customize && wp.customize(controlId)) {
                const settingValue = wp.customize(controlId).get();
                if (settingValue) {
                    value = typeof settingValue === 'string' ? JSON.parse(settingValue) : settingValue;
                } else {
                    // Fallback to the data attribute
                    value = JSON.parse(container.dataset.value);
                }
            } else {
                // Fallback to the data attribute
                value = JSON.parse(container.dataset.value);
            }
        } catch (e) {
            console.error('Invalid responsive value for controlId:', controlId, e);
            // Default responsive value
            value = {
                desktop: null,
                tablet: null,
                mobile: null,
                _is_responsive: true
            };
        }

        const label = container.dataset.label || '';
        const description = container.dataset.description || '';
        const childType = container.dataset.childType || '';
        const isRtl = document.dir === 'rtl' || document.body.classList.contains('rtl');

        let childOptions = {};
        try {
            if (container.dataset.childOptions) {
                childOptions = JSON.parse(container.dataset.childOptions);
            }
        } catch (e) {
            console.error('Error parsing child options:', e);
        }

        if (!controlId) return;

        // Mark that we're in initialization to prevent unnecessary dirty state
        if (wp.customize && wp.customize(controlId)) {
            wp.customize(controlId)._initializing = true;
            
            // Remove the initializing flag after a short delay
            setTimeout(() => {
                if (wp.customize(controlId)) {
                    wp.customize(controlId)._initializing = false;
                }
            }, 500);
        }

        const renderContainer = container.querySelector('.saykoai-react-responsive-container');
        if (!renderContainer) return;

        const root = createRoot(renderContainer);
        
        // Render different child controls based on child_type
        root.render(
            <ResponsiveControl
                controlId={controlId}
                value={value}
                label={label}
                description={description}
                isRtl={isRtl}
                renderControl={(currentValue, onChange, onUnitChange) => {
                    // Render the appropriate child control based on childType
                    switch (childType) {
                        case 'slider':
                            return (
                                <SliderControl
                                    controlId={`${controlId}-device`}
                                    value={currentValue}
                                    min={childOptions.min || 0}
                                    max={childOptions.max || 100}
                                    step={childOptions.step || 1}
                                    unit={childOptions.unit || ''}
                                    units={childOptions.units || null}
                                    onChange={onChange}
                                    onUnitChange={onUnitChange}
                                    hideLabel={true}
                                />
                            );
                        case 'number':
                            return (
                                <NumberInputControl
                                    controlId={`${controlId}-device`}
                                    value={currentValue}
                                    min={childOptions.min || 0}
                                    max={childOptions.max || 100}
                                    step={childOptions.step || 1}
                                    unit={childOptions.unit || ''}
                                    units={childOptions.units || null}
                                    onChange={onChange}
                                    onUnitChange={onUnitChange}
                                    hideLabel={true}
                                />
                            );
                        case 'spacing':
                            return (
                                <SpacingControl
                                    controlId={`${controlId}-device`}
                                    value={currentValue}
                                    units={childOptions.units || ['px', '%', 'em', 'rem']}
                                    onChange={onChange}
                                    hideLabel={true}
                                />
                            );
                        default:
                            return <div>Unsupported control type: {childType}</div>;
                    }
                }}
            />
        );
    });
}



/**
 * Initialize color button controls
 */
function initColorButtonControls(rootEl) {
    // Get current global palette colors
    const getGlobalPaletteColors = () => {
        const globalColors = [];
        for (let i = 1; i <= 8; i++) {
            const settingId = `global_palette_${i}`;
            const setting = window.wp && window.wp.customize && window.wp.customize(settingId);
            if (setting) {
                globalColors.push(setting.get() || '#3B82F6');
            }
        }
        return globalColors.length > 0 ? globalColors : [
            '#3B82F6', '#1E40AF', '#374151', '#1F2937',
            '#9CA3AF', '#D1D5DB', '#FFFFFF', '#F9FAFB'
        ];
    };
    const scope = rootEl && rootEl.querySelectorAll ? rootEl : document;
    const colorButtonControls = scope.querySelectorAll('.saykoai-react-color-button-control');

    colorButtonControls.forEach(container => {
        const controlId = container.dataset.controlId;
        
        // Get the value from WordPress setting first if available
        let value;
        try {
            if (wp.customize && wp.customize(controlId)) {
                const settingValue = wp.customize(controlId).get();
                if (settingValue !== null && settingValue !== undefined && settingValue !== '') {
                    value = settingValue;
                } else {
                    // Fallback to the data attribute
                    value = container.dataset.value;
                }
            } else {
                // Fallback to the data attribute
                value = container.dataset.value;
            }
        } catch (e) {
            console.error('Error getting color value for controlId:', controlId, e);
            value = container.dataset.value;
        }
        
        // Final fallback to default color
        if (!value) {
            value = '#3B82F6';
        }
        
        const label = container.dataset.label || '';
        const description = container.dataset.description || '';
        const size = parseInt(container.dataset.size) || 40;
        const showLabel = container.dataset.showLabel === 'true';
        const showDescription = container.dataset.showDescription === 'true';
        const isRtl = document.dir === 'rtl' || document.body.classList.contains('rtl');

        let defaultColors = getGlobalPaletteColors();

        let defaultGradients = [
            'linear-gradient(135deg, #667eea 0%, #764ba2 100%)', // Purple to Blue
            'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)', // Pink to Red
            'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)', // Blue to Cyan
            'linear-gradient(135deg, #43e97b 0%, #38f9d7 100%)', // Green to Teal
            'linear-gradient(135deg, #fa709a 0%, #fee140 100%)', // Pink to Yellow
            'linear-gradient(135deg, #a8edea 0%, #fed6e3 100%)', // Mint to Pink
            'linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%)', // Coral to Pink
            'linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%)', // Peach to Orange
            'linear-gradient(135deg, #ff9a9e 0%, #fad0c4 100%)', // Coral to Peach
            'linear-gradient(135deg, #a18cd1 0%, #fbc2eb 100%)', // Lavender to Pink
            'linear-gradient(135deg, #fad0c4 0%, #ffd1ff 100%)', // Peach to Lavender
            'linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%)'  // Cream to Orange
        ];

        let showOpacity = true;
        let showColorCode = true;
        let showSwatches = true;
        let showGradients = true;
        let showImage = false;
        let imageSettings = {};

        try {
            if (container.dataset.defaultColors) {
                defaultColors = JSON.parse(container.dataset.defaultColors);
            }
            if (container.dataset.defaultGradients) {
                defaultGradients = JSON.parse(container.dataset.defaultGradients);
            }
            if (container.dataset.showOpacity !== undefined) {
                showOpacity = container.dataset.showOpacity === 'true';
            }
            if (container.dataset.showColorCode !== undefined) {
                showColorCode = container.dataset.showColorCode === 'true';
            }
            if (container.dataset.showSwatches !== undefined) {
                showSwatches = container.dataset.showSwatches === 'true';
            }
            if (container.dataset.showGradients !== undefined) {
                showGradients = container.dataset.showGradients === 'true';
            }
            if (container.dataset.showImage !== undefined) {
                showImage = container.dataset.showImage === 'true';
            }
            if (container.dataset.imageSettings) {
                imageSettings = JSON.parse(container.dataset.imageSettings);
            }
        } catch (e) {
            console.error('Error parsing color button control data:', e);
        }

        if (!controlId) return;

        // Ensure we have a valid container
        const renderContainer = container.querySelector('.saykoai-react-color-button-container');
        if (!renderContainer) return;

        // Get the hidden input
        const hiddenInput = document.getElementById(`_customize-input-${controlId}`);
        if (!hiddenInput) {
            console.error('Hidden input not found for color button control:', controlId);
            return;
        }

        // If already initialized, skip re-initialization to avoid flicker
        if (renderContainer._reactRoot || container.dataset.initialized === 'true') {
            return;
        }

        // Render the React component
        try {
            const root = createRoot(renderContainer);
            renderContainer._reactRoot = root;
            root.render(
                <ColorButtonControl
                    controlId={controlId}
                    value={value}
                    label={label}
                    description={description}
                    size={size}
                    showLabel={showLabel}
                    showDescription={showDescription}
                    defaultColors={defaultColors}
                    defaultGradients={defaultGradients}
                    showOpacity={showOpacity}
                    showColorCode={showColorCode}
                    showSwatches={showSwatches}
                    showGradients={showGradients}
                    showImage={showImage}
                    imageSettings={imageSettings}
                    isRtl={isRtl}
                />
            );
            container.dataset.initialized = 'true';

            // Set up a listener for WordPress Customizer changes
            if (wp.customize && wp.customize(controlId)) {
                wp.customize(controlId).bind(newValue => {
                    if (newValue) {
                        // The setting was changed externally, update the hidden input
                        hiddenInput.value = newValue;
                    }
                });
            }
        } catch (error) {
            console.error('Error initializing color button control:', controlId, error);
        }
    });
}

/**
 * Initialize font selector controls
 */
function initFontSelectorControls() {
    const fontSelectorControls = document.querySelectorAll('.saykoai-react-font-selector-control');

    fontSelectorControls.forEach(container => {
        const controlId = container.dataset.controlId;
        let value;

        try {
            // Get the value from WordPress setting first if available
            if (wp.customize && wp.customize(controlId)) {
                const settingValue = wp.customize(controlId).get();
                if (settingValue) {
                    value = typeof settingValue === 'string' ? JSON.parse(settingValue) : settingValue;
                } else {
                    // Fallback to the data attribute
                    value = JSON.parse(container.dataset.value);
                }
            } else {
                // Fallback to the data attribute
                value = JSON.parse(container.dataset.value);
            }
        } catch (e) {
            console.error('Invalid font selector value for controlId:', controlId, e);
            // Default font selector value
            value = {
                font_family: 'System Default',
                font_weight: '400',
                font_style: 'normal',
                font_size: {
                    desktop: 16,
                    tablet: 16,
                    mobile: 16,
                    unit: 'px',
                    _is_responsive: true,
                },
                line_height: {
                    desktop: 1.6,
                    tablet: 1.6,
                    mobile: 1.6,
                    unit: '',
                    _is_responsive: true,
                },
                letter_spacing: {
                    desktop: 0,
                    tablet: 0,
                    mobile: 0,
                    unit: 'em',
                    _is_responsive: true,
                },
                text_transform: {
                    group1: 'none',
                    group2: 'none'
                },
            };
        }

        const label = container.dataset.label || '';
        const description = container.dataset.description || '';
        const isRtl = document.dir === 'rtl' || document.body.classList.contains('rtl');

        let fontFamilies = {};
        let fontWeights = {};
        let textTransforms = {};
        let fontSizeOptions = {};
        let lineHeightOptions = {};
        let letterSpacingOptions = {};

        try {
            if (container.dataset.fontFamilies) {
                fontFamilies = JSON.parse(container.dataset.fontFamilies);
            }
            if (container.dataset.fontWeights) {
                fontWeights = JSON.parse(container.dataset.fontWeights);
            }
            if (container.dataset.textTransforms) {
                textTransforms = JSON.parse(container.dataset.textTransforms);
            }
            if (container.dataset.fontSizeOptions) {
                fontSizeOptions = JSON.parse(container.dataset.fontSizeOptions);
            }
            if (container.dataset.lineHeightOptions) {
                lineHeightOptions = JSON.parse(container.dataset.lineHeightOptions);
            }
            if (container.dataset.letterSpacingOptions) {
                letterSpacingOptions = JSON.parse(container.dataset.letterSpacingOptions);
            }
        } catch (e) {
            console.error('Error parsing font selector control data:', e);
        }

        if (!controlId) return;

        // Ensure we have a valid container
        const renderContainer = container.querySelector('.saykoai-react-font-selector-container');
        if (!renderContainer) return;

        // Get the hidden input
        const hiddenInput = document.getElementById(`_customize-input-${controlId}`);
        if (!hiddenInput) {
            console.error('Hidden input not found for font selector control:', controlId);
            return;
        }

        // Render the React component
        try {
            const root = createRoot(renderContainer);
            root.render(
                <FontSelectorControl
                    controlId={controlId}
                    value={value}
                    default={value}
                    fontFamilies={fontFamilies}
                    fontWeights={fontWeights}
                    textTransforms={textTransforms}
                    fontSizeOptions={fontSizeOptions}
                    lineHeightOptions={lineHeightOptions}
                    letterSpacingOptions={letterSpacingOptions}
                    label={label}
                    description={description}
                    isRtl={isRtl}
                />
            );

            // Set up a listener for WordPress Customizer changes
            if (wp.customize && wp.customize(controlId)) {
                wp.customize(controlId).bind(newValue => {
                    if (newValue) {
                        try {
                            const parsedValue = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                            // The setting was changed externally, update the hidden input
                            hiddenInput.value = JSON.stringify(parsedValue);
                        } catch (e) {
                            console.error('Error parsing external font selector value:', e);
                        }
                    }
                });
            }
        } catch (error) {
            console.error('Error initializing font selector control:', controlId, error);
        }
    });
}

/**
 * Initialize SVG radio button controls
 */
function initSvgRadioButtonControls() {
    // Find all SVG radio button controls
    const svgRadioControls = document.querySelectorAll('.saykoai-svg-radio-button-control');
    
    svgRadioControls.forEach(container => {
        const controlId = container.dataset.controlId;
        const value = container.dataset.value;
        const defaultValue = container.dataset.default;
        const options = container.dataset.options;
        const label = container.dataset.label || '';
        const description = container.dataset.description || '';
        const columns = parseInt(container.dataset.columns) || 3;
        
        if (!controlId) return;
        
        // Parse the data
        let parsedValue = {};
        let parsedDefault = {};
        let parsedOptions = [];
        
        try {
            if (value) {
                parsedValue = JSON.parse(value);
            }
            if (defaultValue) {
                parsedDefault = JSON.parse(defaultValue);
            }
            if (options) {
                parsedOptions = JSON.parse(options);
            }
        } catch (e) {
            console.error('Error parsing SVG radio button control data:', e);
        }
        
        // Get the hidden input
        const hiddenInput = document.getElementById(`_customize-input-${controlId}`);
        if (!hiddenInput) {
            console.error('Hidden input not found for SVG radio button control:', controlId);
            return;
        }
        
        // Render the React component
        try {
            const root = createRoot(container);
            root.render(
                <SvgRadioButtonControl
                    controlId={controlId}
                    value={parsedValue}
                    default={parsedDefault}
                    options={parsedOptions}
                    label={label}
                    description={description}
                    columns={columns}
                />
            );
            
            // Set up a listener for WordPress Customizer changes
            if (wp.customize && wp.customize(controlId)) {
                wp.customize(controlId).bind(newValue => {
                    if (newValue) {
                        try {
                            const parsedNewValue = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                            // The setting was changed externally, update the hidden input
                            hiddenInput.value = JSON.stringify(parsedNewValue);
                        } catch (e) {
                            console.error('Error parsing external SVG radio button value:', e);
                        }
                    }
                });
            }
        } catch (error) {
            console.error('Error initializing SVG radio button control:', controlId, error);
        }
    });
}

/**
 * Initialize toggle button group controls
 */
function initToggleButtonGroupControls() {
    const toggleButtonGroupControls = document.querySelectorAll('.saykoai-toggle-button-group-control');

    toggleButtonGroupControls.forEach(container => {
        const controlId = container.dataset.controlId;
        let value;

        try {
            // Get the value from WordPress setting first if available
            if (wp.customize && wp.customize(controlId)) {
                const settingValue = wp.customize(controlId).get();
                if (settingValue) {
                    value = typeof settingValue === 'string' ? JSON.parse(settingValue) : settingValue;
                } else {
                    // Fallback to the data attribute
                    value = JSON.parse(container.dataset.value);
                }
            } else {
                // Fallback to the data attribute
                value = JSON.parse(container.dataset.value);
            }
        } catch (e) {
            console.error('Invalid toggle button group value for controlId:', controlId, e);
            // Default value
            value = 'visible';
        }

        const label = container.dataset.label || '';
        const description = container.dataset.description || '';
        const isResponsive = container.dataset.isResponsive === 'true';
        const showDeviceSelector = container.dataset.showDeviceSelector !== 'false';
        const isRtl = document.dir === 'rtl' || document.body.classList.contains('rtl');

        let options = [];
        try {
            if (container.dataset.options) {
                options = JSON.parse(container.dataset.options);
            }
        } catch (e) {
            console.error('Error parsing toggle button group options:', e);
        }

        if (!controlId) return;

        // Ensure we have a valid container
        const renderContainer = container.querySelector('.saykoai-toggle-button-group-container');
        if (!renderContainer) return;

        // Get the hidden input
        const hiddenInput = document.getElementById(`_customize-input-${controlId}`);
        if (!hiddenInput) {
            console.error('Hidden input not found for toggle button group control:', controlId);
            return;
        }

        // Render the React component
        try {
            const root = createRoot(renderContainer);
            root.render(
                <ToggleButtonGroupControl
                    controlId={controlId}
                    value={value}
                    label={label}
                    description={description}
                    options={options}
                    isResponsive={isResponsive}
                    showDeviceSelector={showDeviceSelector}
                    isRtl={isRtl}
                />
            );

            // Set up a listener for WordPress Customizer changes
            if (wp.customize && wp.customize(controlId)) {
                wp.customize(controlId).bind(newValue => {
                    if (newValue) {
                        try {
                            const parsedValue = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                            // The setting was changed externally, update the hidden input
                            hiddenInput.value = JSON.stringify(parsedValue);
                        } catch (e) {
                            console.error('Error parsing external toggle button group value:', e);
                        }
                    }
                });
            }
        } catch (error) {
            console.error('Error initializing toggle button group control:', controlId, error);
        }
    });
}

/**
 * Initialize select box controls
 */
function initSelectBoxControls() {
    const selectBoxControls = document.querySelectorAll('.saykoai-react-select-box-control');

    selectBoxControls.forEach(container => {
        const controlId = container.dataset.controlId;
        const value = container.dataset.value || '';
        const label = container.dataset.label || '';
        const description = container.dataset.description || '';
        const isRtl = container.dataset.isRtl === 'true';

        let choices = [];
        try {
            if (container.dataset.choices) {
                choices = JSON.parse(container.dataset.choices);
            }
        } catch (e) {
            console.error('Error parsing select box choices:', e);
        }

        if (!controlId) return;

        // Render the React component
        try {
            const root = createRoot(container);
            root.render(
                <SelectBoxControl
                    controlId={controlId}
                    value={value}
                    choices={choices}
                    label={label}
                    description={description}
                    isRtl={isRtl}
                />
            );
        } catch (error) {
            console.error('Error initializing select box control:', controlId, error);
        }
    });
}

/**
 * Initialize global palette controls
 */
function initGlobalPaletteControls() {
    const controls = document.querySelectorAll('.saykoai-global-palette-control');
    controls.forEach(container => {
        const payloadStr = container.dataset.payload || '{}';
        let payload = {};
        try { payload = JSON.parse(payloadStr); } catch (e) {}
        const mount = container.querySelector('.saykoai-global-palette-container');
        if (!mount) return;
        const root = createRoot(mount);
        root.render(<GlobalPaletteControl payload={payload} />);
    });
}

/**
 * Initialize background controls (Color | Gradient | Image)
 */
function initBackgroundControls() {
    const controls = document.querySelectorAll('.saykoai-background-control');
    controls.forEach(container => {
        const mount = container.querySelector('.saykoai-background-container');
        if (!mount) return;

        const props = {
            label: container.dataset.label || '',
            description: container.dataset.description || '',
            colorId: container.dataset.colorId || '',
            gradientId: container.dataset.gradientId || '',
            imageId: container.dataset.imageId || '',
            modeId: container.dataset.modeId || '',
            valueColor: container.dataset.valueColor || '',
            valueGradient: container.dataset.valueGradient || '',
            valueImage: container.dataset.valueImage || '',
            valueMode: container.dataset.valueMode || 'color',
        };

        const root = createRoot(mount);
        root.render(<BackgroundControl {...props} />);
    });
}