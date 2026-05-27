 /**
 * React Toggle Button Group Control Component for Visibility Features
 * 
 * @package SaykoAI
 */

import { useState, useEffect } from '@wordpress/element';
import { __ } from '@wordpress/i18n';

// Visibility icons
const EyeIcon = () => (
    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
        <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
    </svg>
);

const EyeOffIcon = () => (
    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
        <path d="M12 7c2.76 0 5 2.24 5 5 0 .65-.13 1.26-.36 1.83l2.92 2.92c1.51-1.26 2.7-2.89 3.43-4.75-1.73-4.39-6-7.5-11-7.5-1.4 0-2.74.25-3.98.7l2.16 2.16C10.74 7.13 11.35 7 12 7zM2 4.27l2.28 2.28.46.46C3.08 8.3 1.78 10.02 1 12c1.73 4.39 6 7.5 11 7.5 1.55 0 3.03-.3 4.38-.84l.42.42L19.73 22 21 20.73 3.27 3 2 4.27zM7.53 9.8l1.55 1.55c-.05.21-.08.43-.08.65 0 1.66 1.34 3 3 3 .22 0 .44-.03.65-.08l1.55 1.55c-.67.33-1.41.53-2.2.53-2.76 0-5-2.24-5-5 0-.79.2-1.53.53-2.2zm4.31-.78l3.15 3.15.02-.16c0-1.66-1.34-3-3-3l-.17.01z"/>
    </svg>
);

const DesktopIcon = () => (
    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
        <path d="M21,2H3C1.9,2,1,2.9,1,4v12c0,1.1,0.9,2,2,2h7v2H8v2h8v-2h-2v-2h7c1.1,0,2-0.9,2-2V4C23,2.9,22.1,2,21,2z M21,16H3V4h18V16z"/>
    </svg>
);

const TabletIcon = () => (
    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
        <path d="M19,2H5C3.9,2,3,2.9,3,4v16c0,1.1,0.9,2,2,2h14c1.1,0,2-0.9,2-2V4C21,2.9,20.1,2,19,2z M19,20H5V4h14V20z M12,18c0.55,0,1-0.45,1-1s-0.45-1-1-1s-1,0.45-1,1S11.45,18,12,18z"/>
    </svg>
);

const MobileIcon = () => (
    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
        <path d="M17,2H7C5.9,2,5,2.9,5,4v16c0,1.1,0.9,2,2,2h10c1.1,0,2-0.9,2-2V4C19,2.9,18.1,2,17,2z M17,20H7V4h10V20z M12,18c0.55,0,1-0.45,1-1s-0.45-1-1-1s-1,0.45-1,1S11.45,18,12,18z"/>
    </svg>
);

/**
 * Toggle Button Group Control Component
 * 
 * @param {Object} props Component props
 * @returns {JSX.Element} Component
 */
const ToggleButtonGroupControl = ({ 
    controlId, 
    value: initialValue,
    label,
    description,
    options = [],
    isResponsive = false,
    showDeviceSelector = true
}) => {
    // Default structure for responsive values
    const defaultValue = {
        desktop: 'visible',
        tablet: 'visible',
        mobile: 'visible',
        _is_responsive: true
    };
    
    // Parse the initial value
    const parseInitialValue = () => {
        if (!initialValue) return isResponsive ? defaultValue : 'visible';
        
        try {
            // If it's a string (from customizer), parse it
            if (typeof initialValue === 'string') {
                const parsed = JSON.parse(initialValue);
                
                // Check if it's already in responsive format
                if (parsed && typeof parsed === 'object' && parsed._is_responsive) {
                    return parsed;
                }
                
                // If not responsive, return the string value
                if (!isResponsive) {
                    return parsed;
                }
                
                // If responsive, convert it to responsive format
                return {
                    ...defaultValue,
                    desktop: parsed,
                    tablet: parsed,
                    mobile: parsed
                };
            }
            
            // If it's already an object
            if (typeof initialValue === 'object') {
                // Check if it's already in responsive format
                if (initialValue._is_responsive) {
                    return initialValue;
                }
                
                // If not responsive, return the object value
                if (!isResponsive) {
                    return initialValue;
                }
                
                // If responsive, convert it to responsive format
                return {
                    ...defaultValue,
                    desktop: initialValue,
                    tablet: initialValue,
                    mobile: initialValue
                };
            }
            
            // If it's a primitive value
            if (!isResponsive) {
                return initialValue;
            }
            
            return {
                ...defaultValue,
                desktop: initialValue,
                tablet: initialValue,
                mobile: initialValue
            };
        } catch (e) {
            console.error('Error parsing toggle button group value:', e);
            return isResponsive ? defaultValue : 'visible';
        }
    };
    
    // Initialize state
    const [value, setValue] = useState(parseInitialValue());
    const [activeDevice, setActiveDevice] = useState('desktop');
    

    
    // Handle device change (kept for compatibility, not used in this UI)
    const handleDeviceChange = (device) => {
        setActiveDevice(device);
    };

    // Toggle a device visibility (ensure at least one remains active)
    const handleDeviceToggle = (device) => {
        if (!isResponsive) return;

        const current = (value && value[device]) === 'visible';
        const activeCount = ['desktop', 'tablet', 'mobile'].filter(d => (value && value[d]) === 'visible').length;

        // Prevent turning off the last active device
        if (current && activeCount === 1) {
            return;
        }

        const updatedValue = {
            ...value,
            [device]: current ? 'hidden' : 'visible'
        };
        setValue(updatedValue);
        updateCustomizerSetting(updatedValue);
    };
    
    // Update the customizer setting
    const updateCustomizerSetting = (newValue) => {
        if (typeof wp !== 'undefined' && wp.customize && wp.customize(controlId)) {
            const setting = wp.customize(controlId);
            if (setting) {
                try {
                    const jsonValue = isResponsive ? JSON.stringify(newValue) : newValue;
                    const currentValue = setting.get();
                    
                    // Only update if the value has actually changed
                    if (jsonValue !== currentValue) {
                        setting.set(jsonValue);
                        
                        // Update hidden input if it exists
                        const input = document.getElementById(`_customize-input-${controlId}`);
                        if (input) {
                            input.value = jsonValue;
                            input.dispatchEvent(new Event('change', { bubbles: true }));
                        }
                    }
                } catch (err) {
                    console.error('Customizer set error:', err);
                }
            }
        }
    };
    
    // Update state when initialValue changes from WordPress customizer
    useEffect(() => {
        if (typeof wp !== 'undefined' && wp.customize && wp.customize(controlId)) {
            const setting = wp.customize(controlId);
            
            const update = () => {
                try {
                    let value = setting.get();
                    
                    // If it's a string, try to parse it
                    if (typeof value === 'string') {
                        value = JSON.parse(value);
                    }
                    
                    // If responsive and not in responsive format, convert it
                    if (isResponsive && value && !value._is_responsive) {
                        value = {
                            ...defaultValue,
                            desktop: value,
                            tablet: value,
                            mobile: value
                        };
                    }
                    
                    // Only update if the value has actually changed
                    if (JSON.stringify(value) !== JSON.stringify(parseInitialValue())) {
                        setValue(value);
                    }
                } catch (e) {
                    console.error('Error updating toggle button group value from customizer:', e);
                }
            };
            
            update(); // Initial
            setting.bind(update); // Subscribe
            
            return () => {
                setting.unbind(update); // Cleanup
            };
        }
    }, [controlId, isResponsive]);
    
    // Listen for WordPress device changes
    useEffect(() => {
        if (isResponsive && showDeviceSelector) {
            try {
                if (wp.customize && wp.customize.previewedDevice) {
                    const updateFromWP = (device) => {
                        if (typeof device === 'object' && typeof device.get === 'function') {
                            setActiveDevice(device.get());
                        } else if (typeof device === 'string') {
                            setActiveDevice(device);
                        }
                    };
                    
                    // Get initial device
                    if (typeof wp.customize.previewedDevice.get === 'function') {
                        setActiveDevice(wp.customize.previewedDevice.get());
                    }
                    
                    // Subscribe to changes
                    wp.customize.previewedDevice.bind(updateFromWP);
                    
                    return () => {
                        if (typeof wp.customize.previewedDevice.unbind === 'function') {
                            wp.customize.previewedDevice.unbind(updateFromWP);
                        }
                    };
                }
            } catch (error) {
                // Listener setup failed; non-critical.
            }
            
            // Listen for custom events from device selectors
            const handleCustomEvent = (event) => {
                if (event.detail && event.detail.device) {
                    setActiveDevice(event.detail.device);
                }
            };
            
            document.addEventListener('saykoai-device-changed', handleCustomEvent);
            
            return () => {
                document.removeEventListener('saykoai-device-changed', handleCustomEvent);
            };
        }
    }, [isResponsive, showDeviceSelector]);
    
    // Get the current value for the active device or the single value
    const currentValue = isResponsive ? value[activeDevice] : value;
    

    
    return (
        <div className="saykoai-toggle-button-group-control w-full mb-4">
            {/* Label */}
            {label && (
                <div className="text-sm font-medium text-gray-700 mb-3 dark:text-gray-300">{label}</div>
            )}
            
            {/* Device toggles - three independent buttons with icons only */}
            {isResponsive && showDeviceSelector && (
                <div className="mb-3">
                    <div className="inline-flex overflow-hidden border border-gray-300 dark:border-saykoai-dark-gray-3 w-full justify-between">
                        {/* Desktop */}
                        <button
                            type="button"
                            className={`w-full px-6 py-2 flex items-center justify-center text-sm font-medium transition-colors ${
                                (value && value.desktop) === 'visible'
                                    ? 'bg-saykoai-green text-gray-50 dark:text-saykoai-dark-gray-2'
                                    : 'bg-white text-gray-700 hover:bg-gray-50 dark:bg-saykoai-dark-gray dark:text-gray-300'
                            }`}
                            onClick={() => handleDeviceToggle('desktop')}
                            title={__('Desktop', 'saykoai')}
                            aria-pressed={(value && value.desktop) === 'visible'}
                        >
                            <DesktopIcon />
                        </button>
                        {/* Divider */}
                        <div className="w-px bg-gray-300" />
                        {/* Tablet */}
                        <button
                            type="button"
                            className={`w-full px-6 py-2 flex items-center justify-center text-sm font-medium transition-colors ${
                                (value && value.tablet) === 'visible'
                                    ? 'bg-saykoai-green text-gray-50 dark:text-saykoai-dark-gray-2'
                                    : 'bg-white text-gray-700 hover:bg-gray-50 dark:bg-saykoai-dark-gray dark:text-gray-300'
                            }`}
                            onClick={() => handleDeviceToggle('tablet')}
                            title={__('Tablet', 'saykoai')}
                            aria-pressed={(value && value.tablet) === 'visible'}
                        >
                            <TabletIcon />
                        </button>
                        {/* Divider */}
                        <div className="w-px bg-gray-300" />
                        {/* Mobile */}
                        <button
                            type="button"
                            className={`w-full px-6 py-2 flex items-center justify-center text-sm font-medium transition-colors ${
                                (value && value.mobile) === 'visible'
                                    ? 'bg-saykoai-green text-gray-50 dark:text-saykoai-dark-gray-2'
                                    : 'bg-white text-gray-700 hover:bg-gray-50 dark:bg-saykoai-dark-gray dark:text-gray-300'
                            }`}
                            onClick={() => handleDeviceToggle('mobile')}
                            title={__('Mobile', 'saykoai')}
                            aria-pressed={(value && value.mobile) === 'visible'}
                        >
                            <MobileIcon />
                        </button>
                    </div>
                </div>
            )}
            

            
            {/* Description */}
            {description && (
                <div className="text-xs text-gray-500 mt-2">{description}</div>
            )}
        </div>
    );
};

export default ToggleButtonGroupControl;