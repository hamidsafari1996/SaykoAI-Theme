/**
 * Responsive Control Wrapper Component
 * 
 * @package SaykoAI
 */

import { useState, useEffect, useRef } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import DeviceSelector from './DeviceSelector';

/**
 * Responsive Control Component that wraps other controls and manages device-specific values
 * 
 * @param {Object} props Component props
 * @returns {JSX.Element} Component
 */
const ResponsiveControl = ({ 
    controlId,
    value: initialValue,
    onChange,
    label,
    description,
    children,
    renderControl
}) => {
    // Default structure for responsive values
    const defaultValue = {
        desktop: null,
        tablet: null,
        mobile: null,
        _is_responsive: true
    };
    
    // Parse the initial value
    const parseInitialValue = () => {
        if (!initialValue) return defaultValue;
        
        try {
            // If it's a string (from customizer), parse it
            if (typeof initialValue === 'string') {
                const parsed = JSON.parse(initialValue);
                
                // Check if it's already in responsive format
                if (parsed && typeof parsed === 'object' && parsed._is_responsive) {
                    return parsed;
                }
                
                // If not, convert it to responsive format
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
                
                // If not, convert it to responsive format
                return {
                    ...defaultValue,
                    desktop: initialValue,
                    tablet: initialValue,
                    mobile: initialValue
                };
            }
            
            // If it's a primitive value
            return {
                ...defaultValue,
                desktop: initialValue,
                tablet: initialValue,
                mobile: initialValue
            };
        } catch (e) {
            console.error('Error parsing responsive value:', e);
            return defaultValue;
        }
    };
    
    // Initialize state
    const [responsiveValue, setResponsiveValue] = useState(parseInitialValue());
    const [activeDevice, setActiveDevice] = useState('desktop');
    const isUpdating = useRef(false);
    const debounceTimer = useRef(null);
    
    // Handle device change
    const handleDeviceChange = (device) => {
        setActiveDevice(device);
    };
    
    // Handle value change for the current device
    const handleValueChange = (newValue) => {
        // Prevent rapid consecutive updates
        if (isUpdating.current) {
            return;
        }
        
        isUpdating.current = true;
        
        // Clear any existing timer
        if (debounceTimer.current) {
            clearTimeout(debounceTimer.current);
        }
        
        const updatedValue = {
            ...responsiveValue,
            [activeDevice]: newValue
        };
        
        setResponsiveValue(updatedValue);
        
        // Debounce the update to the customizer
        debounceTimer.current = setTimeout(() => {
            // Call the onChange prop if provided
            if (typeof onChange === 'function') {
                onChange(updatedValue);
            }
            
            // Update the customizer setting
            updateCustomizerSetting(updatedValue);
            
            // Reset the updating flag
            isUpdating.current = false;
        }, 100);
    };
    
    // Handle unit change for the current device
    const handleUnitChange = (newUnit) => {
        // If the value is an object with a unit property, update it
        let currentDeviceValue = responsiveValue[activeDevice];
        let updatedDeviceValue;
        
        // Handle different value formats
        if (typeof currentDeviceValue === 'object' && currentDeviceValue !== null) {
            // If it's already an object, update the unit
            updatedDeviceValue = {
                ...currentDeviceValue,
                unit: newUnit
            };
        } else {
            // If it's a primitive value, create an object with the unit
            updatedDeviceValue = {
                value: currentDeviceValue,
                unit: newUnit
            };
        }
        
        // Update the responsive value
        const updatedValue = {
            ...responsiveValue,
            [activeDevice]: updatedDeviceValue
        };
        
        setResponsiveValue(updatedValue);
        
        // Update the customizer setting
        updateCustomizerSetting(updatedValue);
    };
    
    // Update the customizer setting
    const updateCustomizerSetting = (newValue) => {
        if (typeof wp !== 'undefined' && wp.customize && wp.customize(controlId)) {
            const setting = wp.customize(controlId);
            if (setting) {
                try {
                    const jsonValue = JSON.stringify(newValue);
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
                // Skip if we're currently updating
                if (isUpdating.current) return;
                
                try {
                    let value = setting.get();
                    
                    // If it's a string, try to parse it
                    if (typeof value === 'string') {
                        value = JSON.parse(value);
                    }
                    
                    // If it's not in responsive format, convert it
                    if (!value._is_responsive) {
                        value = {
                            ...defaultValue,
                            desktop: value,
                            tablet: value,
                            mobile: value
                        };
                    }
                    
                    // Only update if the value has actually changed
                    if (JSON.stringify(value) !== JSON.stringify(responsiveValue)) {
                        setResponsiveValue(value);
                    }
                } catch (e) {
                    console.error('Error updating responsive value from customizer:', e);
                }
            };
            
            update(); // Initial
            setting.bind(update); // Subscribe
            
            return () => {
                setting.unbind(update); // Cleanup
            };
        }
    }, [controlId, responsiveValue]);
    
    // Listen for WordPress device changes
    useEffect(() => {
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
    }, []);
    
    // Cleanup debounce timer on unmount
    useEffect(() => {
        return () => {
            if (debounceTimer.current) {
                clearTimeout(debounceTimer.current);
            }
        };
    }, []);
    
    // Get the current value for the active device
    const currentValue = responsiveValue[activeDevice];
    
    return (
        <div className="saykoai-responsive-control">
            <div className="w-full pt-5 flex flex-col mt-5 items-start border-t border-gray-300 dark:border-[#4d4e51]">
            {/* Label and Description */}
            {label && (
                <div className="w-full flex items-center justify-between mb-2">
                    <span className="font-medium text-neutral-900 dark:text-gray-300">{label}</span>
                    <DeviceSelector 
                        activeDevice={activeDevice} 
                        onChange={handleDeviceChange} 
                    />
                </div>
            )}
            
            {description && (
                <div className="text-xs text-neutral-500 mb-2">{description}</div>
            )}
            
            {/* Render the child control with the current device value */}
            {renderControl && renderControl(currentValue, handleValueChange, handleUnitChange)}
            
            {/* Or use children if provided */}
            {children && typeof children === 'function' && children(currentValue, handleValueChange, handleUnitChange)}
            </div>
        </div>
    );
};

export default ResponsiveControl; 