/**
 * React Font Selector Control Component
 * 
 * @package SaykoAI
 */

import { useState, useEffect, useRef } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import DeviceSelector from './DeviceSelector';
import FontFamilyPicker from './FontFamilyPicker';

// Custom SVG icons
const FontIcon = () => (
    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
        <path d="M9 4v3h5v12h3V7h5V4H9zM3 12h3v7h3v-7h3V9H3v3z"/>
    </svg>
);

const WeightIcon = () => (
    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
    </svg>
);

const TransformIcon = () => (
    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
    </svg>
);

/**
 * Font Selector Control Component
 * 
 * @param {Object} props Component props
 * @returns {JSX.Element} Component
 */
const FontSelectorControl = ({ 
    controlId, 
    value: initialValue, 
    default: defaultValue,
    fontFamilies = {},
    fontWeights = {},
    textTransforms = {},
    fontSizeOptions = {},
    lineHeightOptions = {},
    letterSpacingOptions = {},
    label,
    description,
    onChange: externalOnChange
}) => {
    // Add state for expanded/collapsed view
    const [isExpanded, setIsExpanded] = useState(false);
    // Parse the initial value and ensure responsive structure
    const parseInitialValue = () => {
        let parsedValue = defaultValue;
        
        if (initialValue) {
            try {
                // If it's a string (from customizer), parse it
                if (typeof initialValue === 'string') {
                    const parsed = JSON.parse(initialValue);
                    parsedValue = { ...defaultValue, ...parsed };
                } else if (typeof initialValue === 'object') {
                    // If it's already an object
                    parsedValue = { ...defaultValue, ...initialValue };
                }
            } catch (e) {
                console.error('Error parsing font selector value:', e);
                parsedValue = defaultValue;
            }
        }
        
        // Ensure responsive fields have proper structure
        const responsiveFields = ['font_size', 'line_height', 'letter_spacing'];
        responsiveFields.forEach(field => {
            if (!parsedValue[field] || typeof parsedValue[field] !== 'object') {
                parsedValue[field] = {
                    desktop: defaultValue[field]?.desktop ?? 0,
                    tablet: defaultValue[field]?.tablet ?? 0,
                    mobile: defaultValue[field]?.mobile ?? 0,
                    unit: defaultValue[field]?.unit ?? (field === 'font_size' ? 'px' : field === 'line_height' ? '' : 'em'),
                    _is_responsive: true
                };
            } else {
                // Ensure all devices exist and preserve unit
                parsedValue[field] = {
                    desktop: parsedValue[field].desktop ?? defaultValue[field]?.desktop ?? 0,
                    tablet: parsedValue[field].tablet ?? defaultValue[field]?.tablet ?? 0,
                    mobile: parsedValue[field].mobile ?? defaultValue[field]?.mobile ?? 0,
                    unit: parsedValue[field].unit ?? defaultValue[field]?.unit ?? (field === 'font_size' ? 'px' : field === 'line_height' ? '' : 'em'),
                    _is_responsive: true
                };
            }
        });
        
        // Ensure text_transform has proper structure
        if (!parsedValue.text_transform || typeof parsedValue.text_transform !== 'object') {
            parsedValue.text_transform = {
                group1: defaultValue.text_transform || 'none',
                group2: 'none'
            };
        }

        // Ensure text_decoration has proper structure
        if (!parsedValue.text_decoration || typeof parsedValue.text_decoration !== 'string') {
            parsedValue.text_decoration = 'none';
        }
        
        return parsedValue;
    };
    
    // Initialize state
    const [fontValue, setFontValue] = useState(parseInitialValue());
    const [activeView, setActiveView] = useState('settings'); // 'settings' | 'font-picker'
    const [activeDevice, setActiveDevice] = useState('desktop');
    const isUpdating = useRef(false);
    const debounceTimer = useRef(null);
    

    
    // Handle device change
    const handleDeviceChange = (device) => {
        setActiveDevice(device);
        
        // Send device change to preview iframe using WordPress Customizer messaging
        if (window.wp && window.wp.customize && window.wp.customize.previewer) {
            window.wp.customize.previewer.send('saykoai-device-change', { device: device });
        }
        
        // Don't trigger customizer updates when just switching devices
        // The preview will handle the device-specific styling automatically
    };

    
    // Handle font family change
    const handleFontFamilyChange = (newFontFamily) => {
        const newValue = {
            ...fontValue,
            font_family: newFontFamily
        };
        setFontValue(newValue);
        updateCustomizerSetting(newValue);
    };
    
    // Handle font weight change
    const handleFontWeightChange = (newFontWeight) => {
        const newValue = {
            ...fontValue,
            font_weight: newFontWeight
        };
        setFontValue(newValue);
        updateCustomizerSetting(newValue);
    };
    
    // Handle font style change
    const handleFontStyleChange = (newFontStyle) => {
        const newValue = {
            ...fontValue,
            font_style: newFontStyle
        };
        setFontValue(newValue);
        updateCustomizerSetting(newValue);
    };
    
    // Handle text transform change
    const handleTextTransformChange = (newTextTransform) => {
        // Initialize text_transform as an object if it doesn't exist
        const currentTransform = fontValue.text_transform || defaultValue.text_transform || {};
        
        // Convert string to object if needed
        const currentTransformObj = typeof currentTransform === 'string' 
            ? { group1: currentTransform, group2: 'none' }
            : currentTransform;
        
        // Define transform group for this control (capitalize / uppercase)
        const group1 = ['capitalize', 'uppercase'];
        
        let newTransformObj = { ...currentTransformObj };
        
        // Toggle within transform group
        if (group1.includes(newTextTransform)) {
            newTransformObj.group1 = currentTransformObj.group1 === newTextTransform ? 'none' : newTextTransform;
        }
        
        const newValue = {
            ...fontValue,
            text_transform: newTransformObj
        };
        setFontValue(newValue);
        updateCustomizerSetting(newValue);
    };
    
    // Handle text decoration change
    const handleTextDecorationChange = (newDecoration) => {
        const valid = ['none', 'line-through', 'underline'];
        let next = valid.includes(newDecoration) ? newDecoration : 'none';
        // Toggle off if clicking the same active decoration
        if ((fontValue.text_decoration || 'none') === newDecoration) {
            next = 'none';
        }
        const newValue = {
            ...fontValue,
            text_decoration: next
        };
        setFontValue(newValue);
        updateCustomizerSetting(newValue);
    };

    // Handle responsive value change
    const handleResponsiveValueChange = (field, device, newValue, unit = null) => {
        // Get current field value or create new one
        const currentFieldValue = fontValue[field] || {};
        
        // Ensure we have all device values, preserving existing ones and current unit
        const newFieldValue = {
            desktop: currentFieldValue.desktop ?? defaultValue[field]?.desktop ?? (field === 'font_size' ? 16 : field === 'line_height' ? 1.6 : 0),
            tablet: currentFieldValue.tablet ?? defaultValue[field]?.tablet ?? (field === 'font_size' ? 16 : field === 'line_height' ? 1.6 : 0),
            mobile: currentFieldValue.mobile ?? defaultValue[field]?.mobile ?? (field === 'font_size' ? 16 : field === 'line_height' ? 1.6 : 0),
            unit: currentFieldValue.unit ?? defaultValue[field]?.unit ?? (field === 'font_size' ? 'px' : field === 'line_height' ? '' : 'em'),
            _is_responsive: true
        };
        
        // Update the specific device value
        newFieldValue[device] = parseFloat(newValue);
        
        // Update unit if provided
        if (unit !== null) {
            newFieldValue.unit = unit;
        }
        
        const newFontValue = {
            ...fontValue,
            [field]: newFieldValue
        };
        
        setFontValue(newFontValue);
        updateCustomizerSetting(newFontValue);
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
                // Update the hidden input
                const input = document.querySelector(`[data-customize-setting-link="${controlId}"]`);
                if (input) {
                    input.value = JSON.stringify(newValue);
                    
                    // Trigger the change event
                    const event = new Event('change', { bubbles: true });
                    input.dispatchEvent(event);
                }
                
                // Also update the WordPress customizer setting directly
                if (window.wp && window.wp.customize && window.wp.customize(controlId)) {
                    const setting = window.wp.customize(controlId);
                    if (setting) {
                        // Send the object directly, let WordPress handle JSON encoding
                        setting.set(newValue);
                    }
                }
                
                // Call external onChange if provided
                if (externalOnChange) {
                    externalOnChange(newValue);
                }
                
            } catch (error) {
                console.error('Error updating font selector:', error);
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
                if (newValue && JSON.stringify(newValue) !== JSON.stringify(fontValue)) {
                    setFontValue(newValue);
                }
            }
        };
        
        document.addEventListener('saykoai-font-selector-update', handleCustomEvent);
        
        return () => {
            document.removeEventListener('saykoai-font-selector-update', handleCustomEvent);
        };
    }, [controlId, fontValue]);
    
    // Cleanup on unmount
    useEffect(() => {
        return () => {
            if (debounceTimer.current) {
                clearTimeout(debounceTimer.current);
            }
        };
    }, []);
    
    // Get current responsive value for a field
    const getCurrentResponsiveValue = (field) => {
        // Helper function to extract numeric value from object or return the value directly
        const extractNumericValue = (value) => {
            if (typeof value === 'object' && value !== null) {
                // If it's an object with value property, extract the numeric value
                if (typeof value.value === 'number') {
                    return value.value;
                }
                // If it's an object with val property, extract the numeric value
                if (typeof value.val === 'number') {
                    return value.val;
                }
                // If it's an object with v property, extract the numeric value
                if (typeof value.v === 'number') {
                    return value.v;
                }
                // If it's a simple object, try to convert to number
                return parseFloat(value) || 0;
            }
            // If it's already a number, return it
            if (typeof value === 'number') {
                return value;
            }
            // If it's a string, try to parse it
            if (typeof value === 'string') {
                return parseFloat(value) || 0;
            }
            return 0;
        };

        // Check if the field exists in fontValue and has the active device value
        if (fontValue[field] && typeof fontValue[field] === 'object' && fontValue[field][activeDevice] !== undefined) {
            return extractNumericValue(fontValue[field][activeDevice]);
        }
        
        // Check if the field exists in defaultValue and has the active device value
        if (defaultValue[field] && typeof defaultValue[field] === 'object' && defaultValue[field][activeDevice] !== undefined) {
            return extractNumericValue(defaultValue[field][activeDevice]);
        }
        
        // Fallback based on field type and device
        const fallbackValues = {
            font_size: extractNumericValue(defaultValue.font_size?.[activeDevice]) || extractNumericValue(defaultValue.font_size?.desktop) || 16,
            line_height: extractNumericValue(defaultValue.line_height?.[activeDevice]) || extractNumericValue(defaultValue.line_height?.desktop) || 1.6,
            letter_spacing: extractNumericValue(defaultValue.letter_spacing?.[activeDevice]) || extractNumericValue(defaultValue.letter_spacing?.desktop) || 0
        };
        
        const fallbackValue = fallbackValues[field] ?? 0;
        return fallbackValue;
    };
    
    // Generate summary text for collapsed state
    const getFontSummary = () => {
        const fontFamily = fontValue.font_family || defaultValue.font_family;
        const fontSize = getCurrentResponsiveValue('font_size');
        const fontWeight = fontValue.font_weight || defaultValue.font_weight;
        const fontStyle = fontValue.font_style || defaultValue.font_style;
        
        let weightText = fontWeight;
        if (fontStyle === 'italic') {
            weightText += ' Italic';
        }
        
        const fontSizeUnit = fontValue.font_size?.unit || 'px';
        
        return `${fontFamily} / ${fontSize}${fontSizeUnit} / ${weightText}`;
    };
    
    // Render responsive slider
    const renderResponsiveSlider = (field, options, label) => {
        const currentValue = getCurrentResponsiveValue(field);
        const min = options.min || 0;
        const max = options.max || 100;
        const step = options.step || 1;
        
        // Get available units for this field
        const getUnitsForField = (fieldName) => {
            switch (fieldName) {
                case 'font_size':
                    return ['px', 'em', 'rem', 'vw', 'pt'];
                case 'line_height':
                    return ['', 'px', 'rem', 'em'];
                case 'letter_spacing':
                    return ['rem', 'px', 'em'];
                default:
                    return ['px'];
            }
        };
        
        const availableUnits = getUnitsForField(field);
        const currentUnit = fontValue[field]?.unit || availableUnits[0];
        
        return (
            <div className="space-y-3">
                <div className="flex items-center justify-between">
                    <label className="flex items-center gap-2 text-xs font-medium text-gray-700 dark:text-[#dcdee0]">
                        {label}
                    </label>
                    <div className="flex items-center gap-2">
                        <DeviceSelector
                            activeDevice={activeDevice}
                            onChange={handleDeviceChange}
                            showResponsive={true}
                        />
                    </div>
                </div>
                <div className="flex flex-col sm:flex-row items-center gap-2 sm:gap-3">
                    <input
                        key={`${field}-${activeDevice}`}
                        type="range"
                        min={min}
                        max={max}
                        step={step}
                        value={currentValue}
                        onChange={(e) => handleResponsiveValueChange(field, activeDevice, parseFloat(e.target.value))}
                        className="w-full sm:flex-1 h-[1px] bg-gray-200 rounded-lg appearance-none cursor-pointer focus:outline-none focus:ring-2 "
                        style={{
                            background: `linear-gradient(to right, #66c71c 0%, #66c71c ${((currentValue - min) / (max - min)) * 100}%, #E5E7EB ${((currentValue - min) / (max - min)) * 100}%, #E5E7EB 100%)`
                        }}
                    />
                    <div className="flex items-center ml-2 bg-white border-[1px] border-gray-200 dark:bg-[#4d4e51] dark:border-[#7e7f82]">
                        <input
                            key={`${field}-number-${activeDevice}`}
                            type="number"
                            min={min}
                            max={max}
                            step={step}
                            value={currentValue}
                            onChange={(e) => handleResponsiveValueChange(field, activeDevice, parseFloat(e.target.value))}
                            className="!w-[40px] h-[30px] !p-0 !text-center dark:text-[#dcdee0] !border-0 !rounded-none mr-1 text-[11px] !bg-transparent !border-r !border-gray-200 dark:bg-[#4d4e51] dark:!border-r-[#7e7f82]"

                        />
                        
                        {availableUnits.length > 0 && (
                            <div className="unit-menu-container flex items-center justify-center link-button" style={{ position: 'relative' }}>
                                <button 
                                    type="button"
                                    className='flex items-center w-[30px] h-[30px] dark:text-[#dcdee0] dark:border-[#38393c] justify-center px-2 py-1 text-xs cursor-pointer relative'
                                    onClick={() => handleResponsiveValueChange(field, activeDevice, currentValue, availableUnits[(availableUnits.indexOf(currentUnit) + 1) % availableUnits.length])}
                                >
                                    {currentUnit || '-'}
                                </button>
                            </div>
                        )}
                    </div>
                </div>
            </div>
        );
    };
    
    return (
        <div className="space-y-4 pt-3">
            {label && (
                <div className="">
                    <h4 className="text-[12px] font-medium text-gray-900 mb-1 dark:text-[#dcdee0]">{label}</h4>
                    {/* {description && (
                        <p className="text-xs text-gray-500">{description}</p>
                    )} */}
                </div>
            )}
            
            {/* Collapsed Summary View */}
            {!isExpanded && (
                <div 
                    className="w-full px-3 py-2 text-sm bg-white hover:bg-gray-50 dark:bg-[#4d4e51] dark:hover:bg-[#4d4e51] cursor-pointer transition-colors flex items-center justify-between"
                    onClick={() => setIsExpanded(true)}
                >
                    <span className="text-gray-700 dark:text-[#dcdee0] flex items-center gap-1 justify-evenly w-full">
                        <span className="text-gray-500 dark:text-[#dcdee0]">{fontValue.font_family || defaultValue.font_family}</span>
                        <span className=" text-gray-300"> / </span>
                        <span className="text-gray-500 dark:text-[#dcdee0]">{getCurrentResponsiveValue('font_size')} </span>
                        <span className=" text-gray-300"> / </span>
                        <span className="text-gray-500 dark:text-[#dcdee0]">{fontValue.font_weight || defaultValue.font_weight}</span>
                    </span>
                    <span className="text-gray-400">...</span>
                </div>
            )}
            
            {/* Expanded Detailed View */}
            {isExpanded && (
                <div className="bg-white dark:bg-[#4d4e51] p-3 min-h-[280px]">
                    {activeView === 'font-picker' ? (
                        <FontFamilyPicker
                            fontFamilies={fontFamilies || {}}
                            selectedFont={fontValue.font_family || defaultValue.font_family}
                            onSelect={handleFontFamilyChange}
                            onBack={() => setActiveView('settings')}
                        />
                    ) : (
                        <>
                    {/* Header with collapse button */}
                    <div className="flex items-center justify-between mb-4">
                        <span className="text-sm font-medium text-gray-700 dark:text-[#dcdee0]">{__('Font Settings', 'saykoai')}</span>
                        <button
                            type="button"
                            onClick={() => setIsExpanded(false)}
                            className="text-gray-400 dark:text-[#dcdee0] hover:text-gray-600 transition-colors"
                            title={__('Collapse', 'saykoai')}
                        >
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M19 13H5v-2h14v2z"/>
                            </svg>
                        </button>
                    </div>
                    
                    {/* Font Family and Weight Section */}
                    <div className="flex flex-col sm:flex-row gap-3 sm:gap-4 items-start space-y-4 sm:space-y-0">
                        <div className="flex-1 w-full">
                            <label className="flex items-center gap-2 text-xs font-medium text-gray-700 dark:text-[#dcdee0] mb-2">
                                <FontIcon />
                                {__('Font Family', 'saykoai')}
                            </label>
                            <button
                                type="button"
                                onClick={() => setActiveView('font-picker')}
                                className="w-full px-3 py-2 text-sm text-left border-[1px] border-gray-200 dark:border-[#7e7f82] dark:bg-[#4d4e51] dark:text-[#dcdee0] min-h-[30px] flex items-center justify-between hover:bg-gray-50 dark:hover:bg-[#3d3e41] transition-colors"
                            >
                                <span>{fontValue.font_family || defaultValue.font_family}</span>
                                <svg width="12" height="12" viewBox="0 0 12 12" fill="currentColor">
                                    <path d="M6 8L1 3h10L6 8z"/>
                                </svg>
                            </button>
                        </div>
                        
                        <div className="flex-1">
                            <label className="flex items-center gap-2 text-xs font-medium text-gray-700 dark:text-[#dcdee0] mb-2">
                                <WeightIcon />
                                {__('Font Weight', 'saykoai')}
                            </label>
                            <div className="flex gap-2">
                                <select
                                    value={fontValue.font_weight || defaultValue.font_weight}
                                    onChange={(e) => handleFontWeightChange(e.target.value)}
                                    className="flex-1 px-3 text-sm !border-[1px] !border-gray-200 rounded-none dark:text-[#dcdee0] dark:bg-[#4d4e51] dark:hover:bg-[#4d4e51] dark:hover:text-[#dcdee0] dark:focus:text-[#dcdee0] dark:!border-[#7e7f82] transition-colors appearance-none !min-h-[30px] !h-[30px]"
                                    style={{ backgroundImage: 'none' }}
                                >
                                    {Object.entries(fontWeights).map(([value, label]) => (
                                        <option key={value} value={value}>{label}</option>
                                    ))}
                                </select>
                                <button
                                    type="button"
                                    className={`px-3 text-sm !border-[1px] border-gray-200 rounded-none dark:text-[#dcdee0] dark:border-[#7e7f82] transition-colors italic ${fontValue.font_style === 'italic' ? 'bg-[#66c71c] border-[#66c71c] text-[#dcdee0]' : ''} !h-[30px]`}
                                    onClick={() => handleFontStyleChange(fontValue.font_style === 'italic' ? 'normal' : 'italic')}
                                    title={__('Toggle Italic', 'saykoai')}
                                >
                                    I
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    {/* Responsive Sliders */}
                    <div className="space-y-4">
                        {renderResponsiveSlider('font_size', fontSizeOptions, __('Font Size', 'saykoai'))}
                        {renderResponsiveSlider('line_height', lineHeightOptions, __('Line Height', 'saykoai'))}
                        {renderResponsiveSlider('letter_spacing', letterSpacingOptions, __('Letter Spacing', 'saykoai'))}
                    </div>
                    
                    {/* Text Transform Section */}
                    <div className="space-y-3">
                        <label className="flex items-center gap-2 text-xs font-medium text-gray-700 dark:text-[#dcdee0]">
                            {__('Text Transform', 'saykoai')}
                        </label>
                        <div className="grid grid-cols-2 sm:flex sm:gap-1 gap-2">
                            {Object.entries(textTransforms).map(([value, label]) => {
                                // Get current transform object
                                const currentTransform = fontValue.text_transform || defaultValue.text_transform || {};
                                const currentTransformObj = typeof currentTransform === 'string' 
                                    ? { group1: currentTransform, group2: 'none' }
                                    : currentTransform;
                                
                                // Determine which group this button belongs to
                                const group1 = ['capitalize', 'uppercase'];
                                const group2 = ['line-through', 'underline'];
                                const isGroup1 = group1.includes(value);
                                const isGroup2 = group2.includes(value);
                                
                                // Check if this button is selected
                                const isSelected = (isGroup1 && (currentTransformObj.group1 === value)) || 
                                                 (isGroup2 && (fontValue.text_decoration === value));
                                
                                return (
                                    <button
                                        key={value}
                                        type="button"
                                        className={`flex-1 px-3 text-sm text-gray-700 dark:text-[#dcdee0] !border-[1px] border-gray-200 dark:!border-[#7e7f82] rounded-none transition-colors font-medium ${isSelected ? 'bg-[#66c71c] border-[#66c71c] text-white dark:text-[#2e2f31]' : ''} !h-[30px]`}
                                        onClick={() => (isGroup1 ? handleTextTransformChange(value) : handleTextDecorationChange(value))}
                                        title={label}
                                    >
                                        {value === 'capitalize' ? 'Aa' : 
                                         value === 'uppercase' ? 'AA' : 
                                         value === 'line-through' ? <span style={{ textDecoration: 'line-through' }}>Aa</span> : 
                                         value === 'underline' ? <span style={{ textDecoration: 'underline' }}>Aa</span> : 'Aa'}
                                    </button>
                                );
                            })}
                        </div>
                    </div>
                        </>
                    )}
                </div>
            )}
        </div>
    );
};

export default FontSelectorControl; 