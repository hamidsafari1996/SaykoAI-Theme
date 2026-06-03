/**
 * React Slider Control Component
 * 
 * @package SaykoAI
 */

import { useState, useEffect, useRef } from '@wordpress/element';
import { __ } from '@wordpress/i18n';

// Custom SVG icons for unit selector
const LinkIcon = () => (
    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M24,12c0,3.9-3.2,7.1-7.1,7.1h-2.2v-2.1h2.2c2.8,0,5.1-2.3,5.1-5.1s-2.3-5.1-5.1-5.1h-2.2V4.9h2.2 C20.8,4.9,24,8.1,24,12z M2.1,12c0-2.8,2.3-5.1,5.1-5.1h2.2V4.9H7.1C3.2,4.9,0,8.1,0,12s3.2,7.1,7.1,7.1h2.2v-2.1H7.1 C4.3,17.1,2.1,14.8,2.1,12z M8.3,13h7.3V11H8.3V13z"></path></svg>
);

/**
 * Slider Control Component
 * 
 * @param {Object} props Component props
 * @returns {JSX.Element} Component
 */
const SliderControl = ({ 
    controlId, 
    value: initialValue, 
    min = 0, 
    max = 100, 
    step = 1, 
    unit = '', 
    units = null, // Array of available units
    label,
    description,
    isRtl = false,
    hideLabel = false,
    onChange: externalOnChange,
    onUnitChange = null // Callback for unit change
}) => {
    // Ensure min, max, and step are valid numbers
    const safeMin = parseFloat(min);
    const safeMax = parseFloat(max);
    const safeStep = parseFloat(step) || 1;
    
    // Available units
    const availableUnits = units || (unit ? [unit] : []);
    
    // Parse the initial value
    const parseInitialValue = () => {
        // Default structure with a value for each unit
        const defaultValue = {
            unit: unit || (availableUnits.length > 0 ? availableUnits[0] : ''),
            values: {}
        };
        
        // Initialize with default value for each unit
        availableUnits.forEach(unitKey => {
            // Don't set default values to safeMin automatically as this may be causing the reset
            // Only set default values if they don't exist in the initialValue
            defaultValue.values[unitKey] = undefined;
        });
        
        // If initialValue is an object, it might already contain unit-specific values
        if (typeof initialValue === 'object' && initialValue !== null) {
            // Make sure we have the right structure
            const mergedValues = { ...defaultValue };
            
            // If initialValue has a unit property, use it
            if (initialValue.unit && availableUnits.includes(initialValue.unit)) {
                mergedValues.unit = initialValue.unit;
            }
            
            // If initialValue has values, merge them with defaults
            if (initialValue.values && typeof initialValue.values === 'object') {
                // Only copy values for units that exist in availableUnits
                availableUnits.forEach(unitKey => {
                    if (initialValue.values[unitKey] !== undefined) {
                        mergedValues.values[unitKey] = parseFloat(initialValue.values[unitKey]);
                        
                        // Ensure the value is within range
                        if (!isNaN(mergedValues.values[unitKey])) {
                            mergedValues.values[unitKey] = Math.max(safeMin, Math.min(safeMax, mergedValues.values[unitKey]));
                        } else {
                            mergedValues.values[unitKey] = safeMin;
                        }
                    }
                });
            }
            
            // Fill in any missing values with safeMin
            availableUnits.forEach(unitKey => {
                if (mergedValues.values[unitKey] === undefined) {
                    mergedValues.values[unitKey] = safeMin;
                }
            });
            
            return mergedValues;
        }
        
        // If initialValue is a string with a unit, extract value and unit
        if (typeof initialValue === 'string') {
            const numericValue = parseFloat(initialValue);
            if (!isNaN(numericValue)) {
                // Try to extract the unit from the string
                const unitMatch = initialValue.match(/[a-z%]+$/i);
                const extractedUnit = unitMatch && unitMatch[0];
                
                if (extractedUnit && availableUnits.includes(extractedUnit)) {
                    defaultValue.unit = extractedUnit;
                    defaultValue.values[extractedUnit] = Math.max(safeMin, Math.min(safeMax, numericValue));
                } else if (!isNaN(numericValue)) {
                    // No unit or unrecognized unit, use the default unit
                    const defaultUnit = defaultValue.unit;
                    defaultValue.values[defaultUnit] = Math.max(safeMin, Math.min(safeMax, numericValue));
                }
            }
        } else if (typeof initialValue === 'number') {
            // If initialValue is a number, use it for the default unit
            const defaultUnit = defaultValue.unit;
            defaultValue.values[defaultUnit] = Math.max(safeMin, Math.min(safeMax, initialValue));
        }
        
        // Fill in any missing values with safeMin
        availableUnits.forEach(unitKey => {
            if (defaultValue.values[unitKey] === undefined) {
                defaultValue.values[unitKey] = safeMin;
            }
        });
        
        return defaultValue;
    };
    
    // Initialize state
    const [sliderState, setSliderState] = useState(parseInitialValue());
    const [isDragging, setIsDragging] = useState(false);
    const [unitMenuOpen, setUnitMenuOpen] = useState(false);
    const debounceTimer = useRef(null);
    const isInternalUpdate = useRef(false);
    
    // Current value based on selected unit
    const currentValue = sliderState && sliderState.values && sliderState.unit && sliderState.values[sliderState.unit] !== undefined 
        ? sliderState.values[sliderState.unit] 
        : safeMin;
    
    // Handle slider change
    const handleSliderChange = (e) => {
        const newValue = parseFloat(e.target.value);
        
        // Ensure the value is within the valid range
        const validValue = Math.max(safeMin, Math.min(safeMax, newValue));
        
        setIsDragging(true);
        
        // Update the value for the current unit
        setSliderState(prev => ({
            ...prev,
            values: {
                ...prev.values,
                [prev.unit]: validValue
            }
        }));
        
        // Clear any existing timer
        if (debounceTimer.current) {
            clearTimeout(debounceTimer.current);
        }
        
        // Set a new timer to update the setting after a short delay
        debounceTimer.current = setTimeout(() => {
            updateValue(validValue);
            setIsDragging(false);
        }, 100);
    };
    
    // Handle input change (direct number input)
    const handleInputChange = (e) => {
        const inputValue = e.target.value;
        
        if (inputValue === '') {
            // Update the value for the current unit to empty string temporarily
            setSliderState(prev => ({
                ...prev,
                values: {
                    ...prev.values,
                    [prev.unit]: ''
                }
            }));
            return;
        }
        
        const newValue = parseFloat(inputValue);
        if (!isNaN(newValue)) {
            // Don't constrain the value yet to allow typing
            setSliderState(prev => ({
                ...prev,
                values: {
                    ...prev.values,
                    [prev.unit]: newValue
                }
            }));
            
            // Clear any existing timer
            if (debounceTimer.current) {
                clearTimeout(debounceTimer.current);
            }
            
            // Debounce the update to allow typing
            debounceTimer.current = setTimeout(() => {
                // Now constrain the value
                const validValue = Math.max(safeMin, Math.min(safeMax, newValue));
                
                setSliderState(prev => ({
                    ...prev,
                    values: {
                        ...prev.values,
                        [prev.unit]: validValue
                    }
                }));
                
                updateValue(validValue);
            }, 500);
        }
    };
    
    // Handle unit change
    const changeUnit = (newUnit) => {
        // Ensure the new unit has a value
        const unitValue = sliderState.values[newUnit] !== undefined 
            ? sliderState.values[newUnit] 
            : safeMin;
            
        setSliderState(prev => ({
            ...prev,
            unit: newUnit,
            values: {
                ...prev.values,
                [newUnit]: unitValue
            }
        }));
        
        setUnitMenuOpen(false);
        
        if (onUnitChange && typeof onUnitChange === 'function') {
            onUnitChange(newUnit);
        }
        
        // Update the customizer with the full state
        updateCustomizerSetting(unitValue);
    };
    
    // Handle input blur to ensure value is within constraints
    const handleInputBlur = () => {
        const currentUnitValue = sliderState.values[sliderState.unit];
        
        if (currentUnitValue === '') {
            const defaultValue = safeMin;
            
            setSliderState(prev => ({
                ...prev,
                values: {
                    ...prev.values,
                    [prev.unit]: defaultValue
                }
            }));
            
            updateValue(defaultValue);
            return;
        }
        
        // Ensure value is within min/max constraints
        const constrainedValue = Math.max(safeMin, Math.min(safeMax, currentUnitValue));
        
        if (constrainedValue !== currentUnitValue) {
            setSliderState(prev => ({
                ...prev,
                values: {
                    ...prev.values,
                    [prev.unit]: constrainedValue
                }
            }));
        }
        
        updateValue(constrainedValue);
    };
    
    // Update value - either via external onChange or customizer setting
    const updateValue = (newValue) => {
        // Prevent infinite loops
        if (isInternalUpdate.current) return;
        isInternalUpdate.current = true;
        
        // Update the value for the current unit
        const updatedState = {
            ...sliderState,
            values: {
                ...sliderState.values,
                [sliderState.unit]: newValue
            }
        };
        
        // If this is being used inside a responsive control, call the external onChange
        if (typeof externalOnChange === 'function') {
            externalOnChange(updatedState);
        } else {
            // Otherwise update the customizer setting directly
            updateCustomizerSetting(newValue);
        }
        
        // Reset the flag after a short delay
        setTimeout(() => {
            isInternalUpdate.current = false;
        }, 50);
    };
    
    // Update the customizer setting
    const updateCustomizerSetting = (newValue) => {
        const input = document.getElementById(`_customize-input-${controlId}`);
        if (input) {
            // Store the full state as JSON
            const fullState = {
                ...sliderState,
                values: {
                    ...sliderState.values,
                    [sliderState.unit]: newValue
                }
            };
            
            const jsonValue = JSON.stringify(fullState);
            input.value = jsonValue;
            
            if (typeof wp !== 'undefined' && wp.customize && wp.customize(controlId)) {
                wp.customize(controlId).set(jsonValue);
            }
            
            if (window.jQuery) {
                window.jQuery(input).trigger('change');
            } else {
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        }
    };
    
    // Update state when initialValue changes from WordPress customizer
    useEffect(() => {
        // Skip if we're currently dragging or if it's an internal update
        if (isDragging || isInternalUpdate.current) return;
        
        // Only bind to WordPress customizer if this is not being used inside a responsive control
        if (!externalOnChange && typeof wp !== 'undefined' && wp.customize && wp.customize(controlId)) {
            const setting = wp.customize(controlId);
            
            const update = () => {
                try {
                    const settingValue = setting.get();
                    
                    // Try to parse as JSON first
                    try {
                        const parsedValue = JSON.parse(settingValue);
                        
                        // Validate the parsed value has the expected structure
                        if (parsedValue && typeof parsedValue === 'object') {
                            // Create a new state with current values (not defaults)
                            const newState = {
                                unit: parsedValue.unit || sliderState.unit,
                                values: { ...sliderState.values } // Keep existing values
                            };
                            
                            // Only use the unit if it's in the available units
                            if (!availableUnits.includes(newState.unit)) {
                                newState.unit = availableUnits.length > 0 ? availableUnits[0] : '';
                            }
                            
                            // Copy over values from parsed state
                            if (parsedValue.values && typeof parsedValue.values === 'object') {
                                availableUnits.forEach(unitKey => {
                                    if (parsedValue.values[unitKey] !== undefined) {
                                        const val = parseFloat(parsedValue.values[unitKey]);
                                        if (!isNaN(val)) {
                                            newState.values[unitKey] = Math.max(safeMin, Math.min(safeMax, val));
                                        }
                                    }
                                });
                            }
                            
                            setSliderState(newState);
                        } else {
                            // If parsed value is not an object, handle it carefully
                            // Don't reinitialize completely to avoid losing values
                            const currentValues = { ...sliderState };
                            const newValues = parseInitialValue();
                            
                            // Merge with current values to avoid resetting
                            setSliderState({
                                unit: currentValues.unit || newValues.unit,
                                values: { ...currentValues.values, ...newValues.values }
                            });
                        }
                    } catch (e) {
                        // If not valid JSON, handle as string or number
                        if (typeof settingValue === 'string') {
                            const numericValue = parseFloat(settingValue);
                            
                            if (!isNaN(numericValue)) {
                                // Extract unit if present
                                const unitMatch = settingValue.match(/[a-z%]+$/i);
                                const extractedUnit = unitMatch && unitMatch[0];
                                
                                // Create a new state with current values (not defaults)
                                const newState = {
                                    unit: sliderState.unit,
                                    values: { ...sliderState.values }
                                };
                                
                                if (extractedUnit && availableUnits.includes(extractedUnit)) {
                                    newState.unit = extractedUnit;
                                    newState.values[extractedUnit] = Math.max(safeMin, Math.min(safeMax, numericValue));
                                } else {
                                    // No unit or unrecognized unit
                                    newState.values[newState.unit] = Math.max(safeMin, Math.min(safeMax, numericValue));
                                }
                                
                                setSliderState(newState);
                            }
                        } else if (typeof settingValue === 'number') {
                            // Handle numeric value
                            const newState = {
                                unit: sliderState.unit,
                                values: { ...sliderState.values }
                            };
                            
                            newState.values[newState.unit] = Math.max(safeMin, Math.min(safeMax, settingValue));
                            setSliderState(newState);
                        }
                    }
                } catch (error) {
                    console.error('Error updating slider from customizer:', error);
                }
            };
            
            update(); // Initial
            setting.bind(update); // Subscribe
            
            return () => {
                setting.unbind(update); // Cleanup
            };
        } else if (initialValue !== undefined && initialValue !== null) {
            // If being used as a controlled component, update when initialValue changes
            // Don't completely reset the state, merge with existing values
            const currentValues = { ...sliderState };
            const newValues = parseInitialValue();
            
            setSliderState({
                unit: newValues.unit || currentValues.unit,
                values: { ...currentValues.values, ...newValues.values }
            });
        }
    }, [controlId, initialValue, externalOnChange, isDragging, safeMin, safeMax, availableUnits]);
    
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
    
    // Cleanup debounce timer on unmount
    useEffect(() => {
        return () => {
            if (debounceTimer.current) {
                clearTimeout(debounceTimer.current);
            }
        };
    }, []);
    
    return (
        <div className="w-full">
            {!hideLabel && label && (
                <div className="flex justify-between items-center mb-2">
                    <span className="font-medium text-neutral-900">{label}</span>
                    <div className="flex items-center">
                        <input
                            type="number"
                            value={currentValue}
                            onChange={handleInputChange}
                            onBlur={handleInputBlur}
                            className="w-16 h-8 text-center !border-0 !rounded-none mr-1"
                            min={safeMin}
                            max={safeMax}
                            step={safeStep}
                            style={{ 
                                WebkitAppearance: 'none',
                                MozAppearance: 'textfield',
                                appearance: 'textfield'
                            }}
                        />
                        
                        {availableUnits.length > 0 && (
                            <div className="unit-menu-container flex items-center justify-center link-button transition-colors" style={{ position: 'relative' }}>
                                <button 
                                    type="button"
                                    className='flex items-center w-[30px] h-[30px] justify-center px-2 py-1 text-xs cursor-pointer relative bg-white'
                                    onClick={() => setUnitMenuOpen(!unitMenuOpen)}
                                >
                                    {sliderState.unit}
                                </button>
                                
                                {unitMenuOpen && (
                                    <div className='absolute top-0 right-0 mt-1 bg-white z-10 border-0'>
                                        <div className="grid grid-cols-2 gap-1">
                                        {availableUnits.map(unitOption => (
                                            <div 
                                                key={unitOption}
                                                className={`text-center cursor-pointer hover:bg-blue-50 p-1`}
                                                onClick={() => changeUnit(unitOption)}
                                            >
                                                {unitOption}
                                            </div>
                                        ))}
                                        </div>
                                    </div>
                                )}
                            </div>
                        )}
                    </div>
                </div>
            )}
            
            <div className="flex items-center">
                {/* Custom slider container with progressive fill */}
                <div className="w-full relative !h-[20px]">
                    {/* Background track */}
                    <div 
                        className="absolute w-full bg-gray-300 rounded-full h-[2px] top-[50%] left-0 transform -translate-y-1/2"
                    ></div>
                    
                    {/* Filled track */}
                    <div 
                        className="absolute bg-[#66c71c] rounded-full transition-all duration-150 ease-out h-[2px] top-[50%] left-0 transform -translate-y-1/2"
                        style={{ 
                            width: `${((currentValue - safeMin) / (safeMax - safeMin)) * 100}%`
                        }}
                    ></div>
                    
                    {/* Range input overlay */}
                    <input
                        type="range"
                        value={currentValue}
                        onChange={handleSliderChange}
                        className="absolute w-full cursor-pointer h-[20px] top-0 left-0 bg-transparent outline-none"
                        style={{
                            WebkitAppearance: 'none',
                            MozAppearance: 'none',
                            appearance: 'none'
                        }}
                        min={safeMin}
                        max={safeMax}
                        step={safeStep}
                        dir={isRtl ? 'rtl' : 'ltr'}
                    />
                    
                    
                </div>
                
                {hideLabel && (
                    <div className="flex items-center ml-2 bg-white border-[1px] border-gray-200 dark:bg-[#4d4e51] dark:border-[#7e7f82]">
                        <input
                            type="number"
                            value={currentValue}
                            onChange={handleInputChange}
                            onBlur={handleInputBlur}
                            className="!w-[40px] h-[30px] text-center !border-0 !rounded-none mr-1 text-[11px] bg-transparent !border-r !border-gray-200 dark:bg-[#4d4e51] dark:text-gray-300 dark:border-none"
                            min={safeMin}
                            max={safeMax}
                            step={safeStep}
                            style={{ 
                                WebkitAppearance: 'none',
                                MozAppearance: 'textfield',
                                appearance: 'textfield'
                            }}
                        />
                        
                        {availableUnits.length > 0 && (
                            <div className="unit-menu-container flex items-center justify-center link-button" style={{ position: 'relative' }}>
                                <button 
                                    type="button"
                                    className='flex items-center w-[30px] h-[30px] justify-center px-2 py-1 text-xs cursor-pointer relative dark:bg-[#4d4e51] dark:text-gray-300 dark:border-none'
                                    onClick={() => setUnitMenuOpen(!unitMenuOpen)}
                                >
                                    {sliderState.unit}
                                </button>
                                
                                {unitMenuOpen && (
                                    <div className='absolute top-0 right-0 mt-1 w-14 z-10 border-0 bg-white dark:bg-[#4d4e51] dark:border-none dark:text-gray-300'>
                                        <div className="grid grid-cols-2 gap-1">
                                        {availableUnits.map(unitOption => (
                                            <div 
                                                key={unitOption}
                                                className={`text-center cursor-pointer p-1 font-medium dark:hover:text-[#66c71c]`}
                                                onClick={() => changeUnit(unitOption)}
                                            >
                                                {unitOption}
                                            </div>
                                        ))}
                                        </div>
                                    </div>
                                )}
                            </div>
                        )}
                    </div>
                )}
            </div>
        </div>
    );
};

export default SliderControl; 