/**
 * React Spacing Control Component
 * 
 * @package SaykoAI
 */

import { useState, useEffect } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import ResponsiveControl from './ResponsiveControl';

// Custom SVG icons instead of Material UI
const LinkIcon = () => (
    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M24,12c0,3.9-3.2,7.1-7.1,7.1h-2.2v-2.1h2.2c2.8,0,5.1-2.3,5.1-5.1s-2.3-5.1-5.1-5.1h-2.2V4.9h2.2 C20.8,4.9,24,8.1,24,12z M2.1,12c0-2.8,2.3-5.1,5.1-5.1h2.2V4.9H7.1C3.2,4.9,0,8.1,0,12s3.2,7.1,7.1,7.1h2.2v-2.1H7.1 C4.3,17.1,2.1,14.8,2.1,12z M8.3,13h7.3V11H8.3V13z"></path></svg>
);

const LinkOffIcon = () => (
    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M24,12c0,3.9-3.2,7.1-7.1,7.1h-2.2v-2.1h2.2c2.8,0,5.1-2.3,5.1-5.1s-2.3-5.1-5.1-5.1h-1.8L7.5,23.4l-1.2-0.6L8,19.1H7.1 C3.2,19.1,0,15.9,0,12s3.2-7.1,7.1-7.1h2.2v2.1H7.1C4.3,6.9,2,9.2,2,12s2.3,5.1,5.1,5.1h1.8l1.8-4H7.9V11h3.8l4.7-10.3l1.2,0.6 L16,4.9h0.9C20.8,4.9,24,8.1,24,12z"></path></svg>
);

/**
 * Base Spacing Control Component (without responsive functionality)
 * 
 * @param {Object} props Component props
 * @returns {JSX.Element} Component
 */
const BaseSpacingControl = ({ 
    value: initialValue, 
    units,
    onChange,
    hideLabel = false,
    controlId = null
}) => {
    // Default value structure
    const defaultValue = {
        top: 0,
        right: 0,
        bottom: 0,
        left: 0,
        unit: 'px',
        linked: true
    };
    
    // Parse the saved value or use defaults
    const parseInitialValue = () => {
        // Default structure with zero values
        const defaultStructure = {
            top: 0,
            right: 0,
            bottom: 0,
            left: 0,
            unit: 'px',
            linked: true
        };
        
        if (!initialValue) {
            return defaultStructure;
        }
        
        try {
            let parsedValue;
            
            // If it's a string (from customizer), parse it
            if (typeof initialValue === 'string') {
                try {
                    parsedValue = JSON.parse(initialValue);
                } catch (parseError) {
                    return defaultStructure;
                }
            } else {
                parsedValue = initialValue;
            }
            
            // If parsedValue is null or not an object, return default
            if (!parsedValue || typeof parsedValue !== 'object') {
                return defaultStructure;
            }
            
            // Handle responsive values
            if (parsedValue._is_responsive) {
                // This is a responsive value, we need to extract the current device value
                const deviceValue = parsedValue.desktop;
                
                if (typeof deviceValue === 'string') {
                    try {
                        parsedValue = JSON.parse(deviceValue);
                    } catch (e) {
                        return defaultStructure;
                    }
                } else if (typeof deviceValue === 'object' && deviceValue !== null) {
                    parsedValue = deviceValue;
                } else {
                    return defaultStructure;
                }
            }
            
            // Create a properly structured object with all required fields
            const result = {
                ...defaultStructure,
                // Only override with parsedValue properties if they exist and are valid
                top: typeof parsedValue.top !== 'undefined' ? parseFloat(parsedValue.top) || 0 : defaultStructure.top,
                right: typeof parsedValue.right !== 'undefined' ? parseFloat(parsedValue.right) || 0 : defaultStructure.right,
                bottom: typeof parsedValue.bottom !== 'undefined' ? parseFloat(parsedValue.bottom) || 0 : defaultStructure.bottom,
                left: typeof parsedValue.left !== 'undefined' ? parseFloat(parsedValue.left) || 0 : defaultStructure.left,
                unit: parsedValue.unit || defaultStructure.unit,
                linked: typeof parsedValue.linked === 'boolean' ? parsedValue.linked : defaultStructure.linked
            };
            
            return result;
        } catch (e) {
            return defaultStructure;
        }
    };
    
    // Initialize state
    const [spacing, setSpacing] = useState(parseInitialValue());
    const [unitMenuOpen, setUnitMenuOpen] = useState(false);
    const [isTyping, setIsTyping] = useState({});
    
    // Available units if not provided
    const availableUnits = units || ['px', '%', 'em', 'rem', 'pt'];
    
    // Parse and validate numeric value
    const parseNumericValue = (value) => {
        if (value === '' || value === null || value === undefined) {
            return 0;
        }
        // Use parseFloat instead of parseInt to preserve decimal values
        const parsed = parseFloat(value);
        return isNaN(parsed) ? 0 : Math.max(0, parsed);
    };
    
    // Update all sides with the same value when linked
    const updateLinkedValues = (newValue) => {
        const validatedValue = parseNumericValue(newValue);
        const updatedSpacing = {
            ...spacing,
            top: validatedValue,
            right: validatedValue,
            bottom: validatedValue,
            left: validatedValue
        };
        
        setSpacing(updatedSpacing);
        handleChange(updatedSpacing);
    };
    
    // Update a single side when not linked
    const updateSingleValue = (side, newValue) => {
        const validatedValue = parseNumericValue(newValue);
        const updatedSpacing = {
            ...spacing,
            [side]: validatedValue
        };
        
        setSpacing(updatedSpacing);
        handleChange(updatedSpacing);
    };
    
    // Handle input change for any side
    const handleInputChange = (side, e) => {
        const inputValue = e.target.value;
        setIsTyping(prev => ({ ...prev, [side]: true }));
        
        // Allow empty input temporarily while typing
        if (inputValue === '') {
            setSpacing(prev => ({ ...prev, [side]: '' }));
            return;
        }
        
        // Validate input is numeric - use parseFloat to preserve decimal values
        const parsed = parseFloat(inputValue);
        if (!isNaN(parsed) && parsed >= 0) {
            let updatedSpacing;
            
            if (spacing.linked) {
                updatedSpacing = {
                    ...spacing,
                    top: parsed,
                    right: parsed,
                    bottom: parsed,
                    left: parsed
                };
                
                setSpacing(updatedSpacing);
                
                // Call handleChange to update parent component
                handleChange(updatedSpacing);
            } else {
                updatedSpacing = { ...spacing, [side]: parsed };
                
                setSpacing(updatedSpacing);
                
                // Call handleChange to update parent component
                handleChange(updatedSpacing);
            }
        }
    };
    
    // Handle input blur
    const handleInputBlur = (side) => {
        setIsTyping(prev => ({ ...prev, [side]: false }));
        
        // If empty or invalid, reset to 0
        if (spacing[side] === '' || isNaN(parseFloat(String(spacing[side])))) {
            const newValue = 0;
            
            if (spacing.linked) {
                updateLinkedValues(newValue);
            } else {
                updateSingleValue(side, newValue);
            }
        } else {
            // Apply final validation and update
            const validatedValue = parseNumericValue(spacing[side]);
            
            if (spacing.linked) {
                updateLinkedValues(validatedValue);
            } else {
                updateSingleValue(side, validatedValue);
            }
        }
    };
    
    // Handle input focus
    const handleInputFocus = (side) => {
        setIsTyping(prev => ({ ...prev, [side]: true }));
    };
    
    // Handle keydown for Enter key
    const handleKeyDown = (side, e) => {
        if (e.key === 'Enter') {
            e.target.blur();
        }
    };
    
    // Toggle linked state
    const toggleLinked = () => {
        if (!spacing.linked) {
            // When enabling linked mode, set all sides to the top value
            const topValue = parseNumericValue(spacing.top);
            const updatedSpacing = {
                ...spacing,
                linked: true,
                top: topValue,
                right: topValue,
                bottom: topValue,
                left: topValue
            };
            
            setSpacing(updatedSpacing);
            handleChange(updatedSpacing);
        } else {
            // Just disable linked mode
            const updatedSpacing = {
                ...spacing,
                linked: false
            };
            
            setSpacing(updatedSpacing);
            handleChange(updatedSpacing);
        }
    };
    
    // Change unit
    const changeUnit = (unit) => {
        const updatedSpacing = {
            ...spacing,
            unit
        };
        
        setSpacing(updatedSpacing);
        handleChange(updatedSpacing);
        setUnitMenuOpen(false);
    };
    
    // Call onChange if provided (for responsive control)
    const handleChange = (newSpacing) => {
        if (typeof onChange === 'function') {
            // Make sure we have a valid object
            if (!newSpacing || typeof newSpacing !== 'object') {
                return;
            }
            
            // Ensure all numeric values are properly set before passing up
            const validatedSpacing = {
                top: typeof newSpacing.top !== 'undefined' ? parseFloat(newSpacing.top) || 0 : 0,
                right: typeof newSpacing.right !== 'undefined' ? parseFloat(newSpacing.right) || 0 : 0,
                bottom: typeof newSpacing.bottom !== 'undefined' ? parseFloat(newSpacing.bottom) || 0 : 0,
                left: typeof newSpacing.left !== 'undefined' ? parseFloat(newSpacing.left) || 0 : 0,
                unit: newSpacing.unit || 'px',
                linked: typeof newSpacing.linked === 'boolean' ? newSpacing.linked : true
            };
            
            onChange(validatedSpacing);
        }
    };
    
    // Update component when initialValue changes
    useEffect(() => {
        // Only update if initialValue exists
        if (initialValue) {
            const parsedValue = parseInitialValue();
            setSpacing(parsedValue);
        }
    }, [initialValue]); // Remove spacing from dependencies to avoid infinite loop
    
    // Close unit menu when clicking outside
    useEffect(() => {
        const handleClickOutside = (event) => {
            if (unitMenuOpen && !event.target.closest('.unit-menu-container')) {
                setUnitMenuOpen(false);
            }
        };
        
        document.addEventListener('mousedown', handleClickOutside);
        return () => document.removeEventListener('mousedown', handleClickOutside);
    }, [unitMenuOpen]);

    // We'll remove this effect as it's causing conflicts with our value handling
    // The updateHiddenInput and handleChange functions now handle all necessary updates
    
    
    
    return (
        <div className={hideLabel ? 'w-full' : 'w-full pt-5 flex flex-col mt-5 items-start border-t border-gray-300 dark:border-[#4d4e51]'}>
            <div className='w-full mb-4 flex items-start justify-center'>
                {/* Top Input */}
                <div className='w-full text-center transition-colors mx-[2px]'>
                    <input
                        type="number"
                        value={spacing.top}
                        onChange={(e) => handleInputChange('top', e)}
                        onFocus={() => handleInputFocus('top')}
                        onBlur={() => handleInputBlur('top')}
                        onKeyDown={(e) => handleKeyDown('top', e)}
                        className='h-[30px] text-[11px] text-center p-1.5 !border-[0.5px] !border-gray-50 !rounded-sm  outline-none dark:bg-[#4d4e51] dark:text-gray-300 dark:border-none'
                        min="0"
                        aria-label="Top spacing"
                    />
                    <span className='text-[8px] text-gray-500 mt-1 uppercase font-medium'>Top</span>
                </div>
                
                {/* Right Input */}
                <div className='w-full text-center transition-colors mx-[2px]'>
                    <input
                        type="number"
                        value={spacing.right}
                        onChange={(e) => handleInputChange('right', e)}
                        onFocus={() => handleInputFocus('right')}
                        onBlur={() => handleInputBlur('right')}
                        onKeyDown={(e) => handleKeyDown('right', e)}
                        className='h-[30px] text-[11px] text-center p-1.5 !border-[0.5px] !border-gray-50 !rounded-sm  outline-none dark:bg-[#4d4e51] dark:text-gray-300 dark:border-none'
                        min="0"
                        aria-label="Right spacing"
                    />
                    <span className='text-[8px] text-gray-500 mt-1 uppercase font-medium'>Right</span>
                </div>
                
                {/* Bottom Input */}
                <div className='w-full text-center transition-colors mx-[2px]'>
                    <input
                        type="number"
                        value={spacing.bottom}
                        onChange={(e) => handleInputChange('bottom', e)}
                        onFocus={() => handleInputFocus('bottom')}
                        onBlur={() => handleInputBlur('bottom')}
                        onKeyDown={(e) => handleKeyDown('bottom', e)}
                        className='h-[30px] text-[11px] text-center p-1.5 !border-[0.5px] !border-gray-50 !rounded-sm  outline-none dark:bg-[#4d4e51] dark:text-gray-300 dark:border-none'
                        min="0"
                        aria-label="Bottom spacing"
                    />
                    <span className='text-[8px] text-gray-500 mt-1 uppercase font-medium'>Bottom</span>
                </div>
                
                {/* Left Input */}
                <div className='w-full text-center transition-colors mx-[2px]'>
                    <input
                        type="number"
                        value={spacing.left}
                        onChange={(e) => handleInputChange('left', e)}
                        onFocus={() => handleInputFocus('left')}
                        onBlur={() => handleInputBlur('left')}
                        onKeyDown={(e) => handleKeyDown('left', e)}
                        className='h-[30px] text-[11px] text-center p-1.5 !border-[0.5px] !border-gray-50 !rounded-sm outline-none dark:bg-[#4d4e51] dark:text-gray-300 dark:border-none'
                        min="0"
                        aria-label="Left spacing"
                    />
                    <span className='text-[8px] text-gray-500 mt-1 uppercase font-medium'>Left</span>
                </div>
                <div className='flex justify-between items-center mb-2.5'>
                <button 
                    type="button" 
                    className={`w-[30px] h-[30px] flex items-center justify-center link-button transition-colors bg-white border-r border-gray-200 dark:bg-[#4d4e51] dark:border-none dark:text-gray-300`}
                    onClick={toggleLinked}
                    title={spacing.linked ? __('Unlink sides', 'saykoai') : __('Link sides', 'saykoai')}
                >
                    {spacing.linked ? <LinkIcon /> : <LinkOffIcon />}
                </button>
                
                <div className="unit-menu-container flex items-center justify-center link-button transition-colors" style={{ position: 'relative' }}>
                    <button 
                        type="button"
                        className='flex items-center w-[30px] h-[30px] justify-center px-2 py-1 text-xs cursor-pointer relative bg-white dark:bg-[#4d4e51] dark:border-none dark:text-gray-300'
                        onClick={() => setUnitMenuOpen(!unitMenuOpen)}
                    >
                        {spacing.unit}
                    </button>
                    
                    {unitMenuOpen && (
                        <div className='absolute top-0 right-0 mt-1 w-14 bg-white z-10 border-0 dark:bg-[#4d4e51] dark:border-none dark:text-gray-300'>
                            <div className="grid grid-cols-2 gap-1">
                            {availableUnits.map(unit => (
                                <div 
                                    key={unit}
                                    className={`text-center cursor-pointer p-1 text-[10px] font-medium dark:hover:text-[#66c71c]`}
                                    onClick={() => changeUnit(unit)}
                                >
                                    {unit}
                                </div>
                            ))}
                            </div>
                        </div>
                    )}
                </div>
            </div>
            </div>
        </div>
    );
};

/**
 * Spacing Control Component with responsive functionality
 * 
 * @param {Object} props Component props
 * @returns {JSX.Element} Component
 */
const SpacingControl = ({ 
    controlId, 
    value: initialValue, 
    units,
    label,
    description,
    responsive = true
}) => {
    // Parse the initial value for direct use
    const parseValue = (value) => {
        // Default structure
        const defaultStructure = {
            top: 0,
            right: 0,
            bottom: 0,
            left: 0,
            unit: 'px',
            linked: true
        };
        
        // If no value provided, return defaults
        if (!value) {
            return defaultStructure;
        }
        
        try {
            let parsedValue;
            
            // If it's a string, try to parse it
            if (typeof value === 'string') {
                try {
                    parsedValue = JSON.parse(value);
                } catch (e) {
                    return defaultStructure;
                }
            } else {
                parsedValue = value;
            }
            
            // Handle responsive values
            if (parsedValue && parsedValue._is_responsive) {
                // This is a responsive value, use the desktop value
                const deviceValue = parsedValue.desktop;
                
                if (typeof deviceValue === 'string') {
                    try {
                        parsedValue = JSON.parse(deviceValue);
                    } catch (e) {
                        parsedValue = defaultStructure;
                    }
                } else if (typeof deviceValue === 'object' && deviceValue !== null) {
                    parsedValue = deviceValue;
                } else {
                    parsedValue = defaultStructure;
                }
            }
            
            // Ensure the structure is valid and preserve actual numeric values
            const result = {
                top: (typeof parsedValue.top === 'number' && !isNaN(parsedValue.top)) ? Math.max(0, parsedValue.top) : 0,
                right: (typeof parsedValue.right === 'number' && !isNaN(parsedValue.right)) ? Math.max(0, parsedValue.right) : 0,
                bottom: (typeof parsedValue.bottom === 'number' && !isNaN(parsedValue.bottom)) ? Math.max(0, parsedValue.bottom) : 0,
                left: (typeof parsedValue.left === 'number' && !isNaN(parsedValue.left)) ? Math.max(0, parsedValue.left) : 0,
                unit: (typeof parsedValue.unit === 'string' && parsedValue.unit) ? parsedValue.unit : 'px',
                linked: typeof parsedValue.linked === 'boolean' ? parsedValue.linked : true
            };
            
            return result;
        } catch (e) {
            return defaultStructure;
        }
    };
    
    // Get the parsed initial value
    const parsedInitialValue = parseValue(initialValue);

    // Function to retrieve stored value from WordPress database
    const retrieveStoredValue = () => {
        if (!window.jQuery || !window.ajaxurl || !controlId) {
            return;
        }
        const nonce = (window.saykoai_nonce && window.saykoai_nonce.nonce) || '';
        if (!nonce) {
            return;
        }
        window.jQuery.ajax({
            url: window.ajaxurl,
            type: 'POST',
            data: {
                action: 'saykoai_get_spacing_value',
                control_id: controlId,
                nonce: nonce
            },
            success: function(response) {
                if (response.success && response.data) {
                    try {
                        let storedValue = response.data;
                        if (typeof storedValue === 'string') {
                            storedValue = JSON.parse(storedValue);
                        }
                        if (storedValue && typeof storedValue === 'object' && typeof storedValue.top !== 'undefined') {
                            const validValue = {
                                top: parseFloat(storedValue.top) || 0,
                                right: parseFloat(storedValue.right) || 0,
                                bottom: parseFloat(storedValue.bottom) || 0,
                                left: parseFloat(storedValue.left) || 0,
                                unit: storedValue.unit || 'px',
                                linked: typeof storedValue.linked === 'boolean' ? storedValue.linked : true
                            };
                        }
                    } catch (e) {
                        // Error parsing retrieved value
                    }
                }
            }
        });
    };
    
    // Retrieve stored value when component mounts
    useEffect(() => {
        if (controlId) {
            retrieveStoredValue();
        }
    }, [controlId]);
    
    // Update the hidden input value - completely rewritten for reliability
    const updateHiddenInput = (newSpacing) => {
        // Make sure we have a valid object
        if (!newSpacing || typeof newSpacing !== 'object') {
            return;
        }
        
        try {
            // Ensure all numeric values are properly set
            const validatedSpacing = {
                top: typeof newSpacing.top !== 'undefined' ? parseFloat(newSpacing.top) || 0 : 0,
                right: typeof newSpacing.right !== 'undefined' ? parseFloat(newSpacing.right) || 0 : 0,
                bottom: typeof newSpacing.bottom !== 'undefined' ? parseFloat(newSpacing.bottom) || 0 : 0,
                left: typeof newSpacing.left !== 'undefined' ? parseFloat(newSpacing.left) || 0 : 0,
                unit: newSpacing.unit || 'px',
                linked: typeof newSpacing.linked === 'boolean' ? newSpacing.linked : true
            };
            
            // Convert to JSON
            const jsonValue = JSON.stringify(validatedSpacing);
            
            // Get the hidden input element
            const input = document.getElementById(`_customize-input-${controlId}`);
            if (!input) {
                return;
            }
            
            // Set the value on the input
            input.value = jsonValue;
            
            // Direct WordPress Customizer API approach
            if (typeof wp !== 'undefined' && wp.customize) {
                const setting = wp.customize(controlId);
                if (setting) {
                    // Set the new value
                    setting.set(jsonValue);
                    
                    // Mark the setting as dirty
                    if (wp.customize.state) {
                        wp.customize.state('saved').set(false);
                    }
                    
                    // Directly save to theme_mod and backup
                    try {
                        // Use AJAX to directly save the value
                        if (window.jQuery && window.ajaxurl) {
                            const nonce = (window.saykoai_nonce && window.saykoai_nonce.nonce) || '';
                            const data = {
                                action: 'saykoai_update_theme_mod',
                                mod_name: controlId,
                                mod_value: jsonValue,
                                nonce: nonce
                            };

                            window.jQuery.post(window.ajaxurl, data);

                            // Also save directly to option via AJAX for extra backup
                            const backupData = {
                                action: 'saykoai_update_option',
                                option_name: 'saykoai_spacing_direct_' + controlId,
                                option_value: jsonValue,
                                nonce: nonce
                            };

                            window.jQuery.post(window.ajaxurl, backupData);
                        }
                    } catch (ajaxError) {
                        // Error saving theme_mod via AJAX
                    }
                }
            }
            
            // Trigger change events
            const changeEvent = new Event('change', { bubbles: true });
            input.dispatchEvent(changeEvent);
            
            // jQuery event if available
            if (window.jQuery) {
                window.jQuery(input).trigger('change');
            }
            
        } catch (err) {
            // Error in updateHiddenInput
        }
    };

    // If responsive is enabled, wrap with ResponsiveControl
    if (responsive) {
        return (
            <ResponsiveControl
                controlId={controlId}
                value={initialValue}
                label={label}
                description={description}
                renderControl={(value, onChange) => {
                    // Parse the value for each device to ensure it's valid
                    const parsedDeviceValue = parseValue(value);
                    
                    // Create a wrapper onChange handler to ensure proper updates
                    const handleDeviceChange = (newValue) => {
                        // Ensure we have valid numeric values
                        const validatedValue = {
                            top: typeof newValue.top !== 'undefined' ? parseFloat(newValue.top) || 0 : 0,
                            right: typeof newValue.right !== 'undefined' ? parseFloat(newValue.right) || 0 : 0,
                            bottom: typeof newValue.bottom !== 'undefined' ? parseFloat(newValue.bottom) || 0 : 0,
                            left: typeof newValue.left !== 'undefined' ? parseFloat(newValue.left) || 0 : 0,
                            unit: newValue.unit || 'px',
                            linked: typeof newValue.linked === 'boolean' ? newValue.linked : true
                        };
                        
                        // Always call the parent onChange with validated values
                        if (typeof onChange === 'function') {
                            onChange(validatedValue);
                        }
                    };
                    
                    return (
                        <BaseSpacingControl
                            value={parsedDeviceValue}
                            units={units}
                            onChange={handleDeviceChange}
                            hideLabel={true}
                            controlId={controlId}
                        />
                    );
                }}
            />
        );
    }
    
    // If not responsive, use the base control directly
    return (
        <BaseSpacingControl
            value={parsedInitialValue}
            units={units}
            onChange={updateHiddenInput}
            hideLabel={false}
            controlId={controlId}
        />
    );
};

export default SpacingControl;