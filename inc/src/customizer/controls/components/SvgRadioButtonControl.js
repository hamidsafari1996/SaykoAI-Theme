/**
 * SVG Radio Button Control Component
 * 
 * @package SaykoAI
 */

import { useState, useEffect, useRef } from '@wordpress/element';
import { __ } from '@wordpress/i18n';

/**
 * SVG Radio Button Control Component
 * 
 * @param {Object} props Component props
 * @returns {JSX.Element} Component
 */
const SvgRadioButtonControl = ({ 
    controlId, 
    value: initialValue, 
    default: defaultValue,
    options = [],
    label,
    description,
    columns = 3, // New prop for column count
    onChange: externalOnChange
}) => {
    // Parse the initial value
    const parseInitialValue = () => {
        if (!initialValue) return defaultValue;
        
        try {
            // If it's a string (from customizer), parse it
            if (typeof initialValue === 'string') {
                const parsed = JSON.parse(initialValue);
                return { ...defaultValue, ...parsed };
            }
            
            // If it's already an object
            if (typeof initialValue === 'object') {
                return { ...defaultValue, ...initialValue };
            }
            
            return defaultValue;
        } catch (e) {
            console.error('Error parsing SVG radio button value:', e);
            return defaultValue;
        }
    };
    
    // Initialize state
    const [selectedValue, setSelectedValue] = useState(parseInitialValue());
    const isUpdating = useRef(false);
    const debounceTimer = useRef(null);
    
    // Handle option selection
    const handleOptionSelect = (value) => {
        const newValue = {
            ...selectedValue,
            selected: value
        };
        setSelectedValue(newValue);
        updateCustomizerSetting(newValue);
    };
    
    // Update customizer setting
    const updateCustomizerSetting = (newValue) => {
        // Prevent rapid consecutive updates
        if (isUpdating.current) {
            return;
        }
        
        isUpdating.current = true;
        
        // Clear existing timer
        if (debounceTimer.current) {
            clearTimeout(debounceTimer.current);
        }
        
        // Debounce the update
        debounceTimer.current = setTimeout(() => {
            try {
                // Update the hidden input - look for the input with the correct ID format
                const input = document.getElementById(`_customize-input-${controlId}`);
                if (input) {
                    input.value = JSON.stringify(newValue);
                    
                    // Trigger the change event
                    const event = new Event('change', { bubbles: true });
                    input.dispatchEvent(event);
                }
                
                // Call external onChange if provided
                if (externalOnChange) {
                    externalOnChange(newValue);
                }
                
                // Trigger customizer preview update
                if (window.wp && window.wp.customize) {
                    window.wp.customize(controlId, (setting) => {
                        setting.set(newValue);
                    });
                }
                
            } catch (error) {
                console.error('Error updating SVG radio button:', error);
            } finally {
                isUpdating.current = false;
            }
        }, 100);
    };
    
    // Listen for external changes
    useEffect(() => {
        const handleCustomEvent = (event) => {
            if (event.detail && event.detail.controlId === controlId) {
                const newValue = event.detail.value;
                if (newValue && JSON.stringify(newValue) !== JSON.stringify(selectedValue)) {
                    setSelectedValue(newValue);
                }
            }
        };
        
        document.addEventListener('saykoai-svg-radio-update', handleCustomEvent);
        
        return () => {
            document.removeEventListener('saykoai-svg-radio-update', handleCustomEvent);
        };
    }, [controlId, selectedValue]);
    
    // Cleanup on unmount
    useEffect(() => {
        return () => {
            if (debounceTimer.current) {
                clearTimeout(debounceTimer.current);
            }
        };
    }, []);
    
    // Generate responsive grid classes based on columns
    const getGridClasses = (cols) => {
        const gridMap = {
            1: 'grid-cols-1',
            2: 'grid-cols-2',
            3: 'grid-cols-2 sm:grid-cols-3',
            4: 'grid-cols-2 sm:grid-cols-4',
            5: 'grid-cols-2 sm:grid-cols-3 lg:grid-cols-5',
            6: 'grid-cols-2 sm:grid-cols-3 lg:grid-cols-6'
        };
        return gridMap[cols] || gridMap[3];
    };
    
    return (
        <div className="space-y-4 pt-3">
            {label && (
                <div className="mb-3">
                    <h4 className="font-medium text-neutral-900 dark:text-gray-300">{label}</h4>
                </div>
            )}
            
            {/* SVG Radio Button Options */}
            <div className={`grid ${getGridClasses(columns)} gap-2`}>
                {options.map((option) => {
                    const isSelected = selectedValue.selected === option.value;
                    const tooltipText = option.tooltip || option.label || option.value;
                    
                    return (
                        <button
                            key={option.value}
                            type="button"
                            className={`flex flex-col items-center justify-center p-1 border border-gray-200 dark:border-saykoai-dark-gray-3 rounded-none transition-colors relative group ${
                                isSelected 
                                    ? 'bg-saykoai-green text-gray-50 dark:text-saykoai-dark-gray-2' 
                                    : 'bg-white text-gray-700 hover:bg-gray-50 dark:bg-saykoai-dark-gray dark:text-gray-300'
                            }`}
                            onClick={() => handleOptionSelect(option.value)}
                            title={tooltipText}
                        >
                            {/* SVG Container */}
                            <div 
                                className="w-full h-full flex items-end justify-center"
                                dangerouslySetInnerHTML={{ __html: option.svg }}
                            />
                            {/* Label */}
                            {option.label && (
                                <span className="text-xs font-medium text-center">
                                    {option.label}
                                </span>
                            )}
                            
                            {/* Tooltip */}
                            {tooltipText && (
                                <div className="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 px-2 py-1 bg-gray-900 text-white text-xs rounded opacity-0 group-hover:opacity-100 transition-opacity duration-200 pointer-events-none whitespace-nowrap z-10">
                                    {tooltipText}
                                    <div className="absolute top-full left-1/2 transform -translate-x-1/2 w-0 h-0 border-l-4 border-r-4 border-t-4 border-transparent border-t-gray-900"></div>
                                </div>
                            )}
                        </button>
                    );
                })}
            </div>
        </div>
    );
};

export default SvgRadioButtonControl; 