/**
 * React Number Input Control Component
 * 
 * @package SaykoAI
 */

import { useState, useEffect, useRef } from '@wordpress/element';

/**
 * Number Input Control Component
 * 
 * @param {Object} props Component props
 * @returns {JSX.Element} Component
 */
const NumberInputControl = ({ 
    controlId, 
    value: initialValue, 
    min = 0,
    max = 100,
    step = 1,
    label,
    isRtl = false
}) => {
    const inputRef = useRef(null);
    const containerRef = useRef(null);
    const hiddenInputRef = useRef(null);
    
    // Hold-to-increment/decrement timers
    const holdTimeoutRef = useRef(null);
    const holdIntervalRef = useRef(null);
    const isHoldingRef = useRef(false);

    // Track latest value in a ref for up-to-date boundary checks during holds
    const currentValueRef = useRef(null);
    
    // Parse and validate value with proper constraints
    const parseValue = (val) => {
        // Handle null, undefined, or empty string
        if (val === '' || val === undefined || val === null) {
            return min;
        }
        
        // Convert to number
        const parsed = parseFloat(val);
        if (isNaN(parsed)) {
            return min;
        }
        
        // Apply min/max constraints
        return Math.max(min, Math.min(max, parsed));
    };
    
    // Get precision from step for decimal handling
    const getStepPrecision = () => {
        const stepStr = String(step);
        if (stepStr.includes('.')) {
            return stepStr.split('.')[1].length;
        }
        return 0;
    };
    
    // Round to step precision
    const roundToPrecision = (val) => {
        const precision = getStepPrecision();
        return precision > 0 ? parseFloat(parseFloat(val).toFixed(precision)) : Math.round(val);
    };
    
    // Initialize state with parsed value
    const [value, setValue] = useState(() => parseValue(initialValue));
    const [displayValue, setDisplayValue] = useState(() => parseValue(initialValue));
    const [isTyping, setIsTyping] = useState(false);
    const [isFocused, setIsFocused] = useState(false);

    // Keep the ref in sync with latest value
    useEffect(() => {
        currentValueRef.current = value;
    }, [value]);
    
    // Update the hidden input and trigger WordPress customizer change
    const updateCustomizerValue = (newValue) => {
        // First try to find the hidden input using ref
        let input = hiddenInputRef.current;
        
        // If ref is not available, try to find by ID
        if (!input) {
            input = document.getElementById(`_customize-input-${controlId}`);
        }
        
        if (input) {
            const oldValue = input.value;
            const stringValue = String(newValue);
            
            // Only update if value actually changed
            if (oldValue !== stringValue) {
                input.value = stringValue;
                
                // Use jQuery trigger for better WordPress customizer compatibility
                if (window.jQuery) {
                    window.jQuery(input).trigger('change');
                    
                    // Force WordPress Customizer to recognize the change
                    if (window.wp && window.wp.customize) {
                        const setting = window.wp.customize(input.dataset.customizeSettingLink);
                        if (setting) {
                            setting.set(newValue);
                        }
                    }
                } else {
                    // Fallback to native event
                    const event = new Event('change', { bubbles: true });
                    input.dispatchEvent(event);
                }
            }
        }
    };

    // Clear any active hold timers
    const clearHoldTimers = () => {
        if (holdTimeoutRef.current) {
            clearTimeout(holdTimeoutRef.current);
            holdTimeoutRef.current = null;
        }
        if (holdIntervalRef.current) {
            clearInterval(holdIntervalRef.current);
            holdIntervalRef.current = null;
        }
        isHoldingRef.current = false;
        // Remove document listeners if any were attached
        document.removeEventListener('mouseup', stopHold, true);
        document.removeEventListener('touchend', stopHold, true);
        document.removeEventListener('mouseleave', stopHold, true);
    };

    // Stop hold handler
    const stopHold = () => {
        clearHoldTimers();
    };

    // Start hold given an action and a boundary check
    const startHold = (actionFn, isAtBoundaryFn) => {
        if (typeof actionFn !== 'function') return;
        if (typeof isAtBoundaryFn !== 'function') isAtBoundaryFn = () => false;
        
        // If already at boundary, do nothing
        if (isAtBoundaryFn()) return;
        
        // Clear any existing timers first
        clearHoldTimers();
        
        // Perform an immediate action for responsive feel
        actionFn();
        isHoldingRef.current = true;
        
        // After a short delay, start repeating
        holdTimeoutRef.current = setTimeout(() => {
            if (isHoldingRef.current) {
                holdIntervalRef.current = setInterval(() => {
                    if (!isHoldingRef.current || isAtBoundaryFn()) {
                        clearHoldTimers();
                        return;
                    }
                    actionFn();
                }, 100);
            }
        }, 400);
        
        // Ensure we stop if mouse/touch ends anywhere
        document.addEventListener('mouseup', stopHold, true);
        document.addEventListener('touchend', stopHold, true);
        document.addEventListener('mouseleave', stopHold, true);
    };

    // Handle mouse down for hold
    const handleMouseDown = (e, actionFn, isAtBoundaryFn) => {
        e.preventDefault();
        e.stopPropagation();
        startHold(actionFn, isAtBoundaryFn);
    };

    // Handle touch start for hold
    const handleTouchStart = (e, actionFn, isAtBoundaryFn) => {
        e.preventDefault();
        e.stopPropagation();
        startHold(actionFn, isAtBoundaryFn);
    };

    // Handle mouse up/leave for stop
    const handleMouseUp = (e) => {
        e.preventDefault();
        e.stopPropagation();
        stopHold();
    };

    // Handle touch end for stop
    const handleTouchEnd = (e) => {
        e.preventDefault();
        e.stopPropagation();
        stopHold();
    };

    // Cleanup timers on unmount
    useEffect(() => {
        return () => clearHoldTimers();
    }, []);
    
    // Handle direct input changes
    const handleChange = (e) => {
        const newValue = e.target.value;
        setIsTyping(true);
        setDisplayValue(newValue);
        
        // Allow empty input temporarily while typing
        if (newValue === '') {
            return;
        }
        
        // Validate input is numeric
        const parsed = parseFloat(newValue);
        if (!isNaN(parsed)) {
            setValue(parsed);
            // Update customizer value immediately to prevent sync issues
            updateCustomizerValue(parsed);
        }
    };
    
    // Handle input focus
    const handleFocus = () => {
        setIsTyping(true);
        setIsFocused(true);
        if (inputRef.current) {
            inputRef.current.select();
        }
    };
    
    // Handle blur to validate and apply final constraints
    const handleBlur = () => {
        setIsTyping(false);
        setIsFocused(false);
        
        // If empty or invalid, reset to current valid value or min
        if (displayValue === '' || isNaN(parseFloat(String(displayValue)))) {
            const newValue = min;
            setValue(newValue);
            setDisplayValue(newValue);
            updateCustomizerValue(newValue);
            return;
        }
        
        // Apply constraints and update
        const constrainedValue = parseValue(displayValue);
        const roundedValue = roundToPrecision(constrainedValue);
        setValue(roundedValue);
        setDisplayValue(roundedValue);
        updateCustomizerValue(roundedValue);
    };
    
    // Handle keydown for Enter key
    const handleKeyDown = (e) => {
        if (e.key === 'Enter') {
            e.target.blur();
        }
    };
    
    // Increment value
    const increment = () => {
        // Get current valid value
        const currentValue = value === '' || isNaN(parseFloat(String(value))) ? min : parseFloat(String(value));
        
        // Calculate new value with step
        const stepValue = parseFloat(step);
        let newValue = currentValue + stepValue;
        
        // Round to precision and apply max constraint
        newValue = roundToPrecision(Math.min(newValue, max));
        
        setValue(newValue);
        setDisplayValue(newValue);
        updateCustomizerValue(newValue);
        setIsTyping(false);
        
        // Focus the input after increment
        if (inputRef.current) {
            inputRef.current.focus();
            inputRef.current.select();
        }
    };
    
    // Decrement value
    const decrement = () => {
        // Get current valid value
        const currentValue = value === '' || isNaN(parseFloat(String(value))) ? min : parseFloat(String(value));
        
        // Calculate new value with step
        const stepValue = parseFloat(step);
        let newValue = currentValue - stepValue;
        
        // Round to precision and apply min constraint
        newValue = roundToPrecision(Math.max(newValue, min));
        
        setValue(newValue);
        setDisplayValue(newValue);
        updateCustomizerValue(newValue);
        setIsTyping(false);
        
        // Focus the input after decrement
        if (inputRef.current) {
            inputRef.current.focus();
            inputRef.current.select();
        }
    };
    
    // Find and store reference to the hidden input
    useEffect(() => {
        if (!hiddenInputRef.current) {
            const input = document.getElementById(`_customize-input-${controlId}`);
            if (input) {
                hiddenInputRef.current = input;
            }
        }
    }, [controlId]);
    
    // Update state when initialValue changes from WordPress customizer
    useEffect(() => {
        // Only update if the initialValue is different from current value
        const newValue = parseValue(initialValue);
        if (newValue !== value && !isTyping && !isFocused) {
            setValue(newValue);
            setDisplayValue(newValue);
        }
    }, [initialValue, isTyping, isFocused, value]);
    
    // Determine if buttons should be disabled
    const isDecrementDisabled = value <= min;
    const isIncrementDisabled = value >= max;
    
    return (
        <div className="flex justify-between items-center space-y-2">
            {label && (
                <label className="font-medium text-neutral-900 dark:text-gray-300">{label}</label>
            )}
            
            <div className="flex items-center w-2/4 justify-end">
                <div className="flex items-center bg-white dark:bg-saykoai-dark-gray shadow-sm overflow-hidden">
                    <button 
                        type="button"
                        className={`flex items-center justify-center w-8 h-8 text-gray-600 dark:text-gray-300 hover:text-gray-800 hover:bg-gray-50 transition-colors duration-150 ${
                            isDecrementDisabled ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer'
                        }`}
                        onMouseDown={(e) => handleMouseDown(e, decrement, () => (currentValueRef.current ?? value) <= min)}
                        onMouseUp={handleMouseUp}
                        onMouseLeave={handleMouseUp}
                        onTouchStart={(e) => handleTouchStart(e, decrement, () => (currentValueRef.current ?? value) <= min)}
                        onTouchEnd={handleTouchEnd}
                        aria-label="Decrease value"
                        disabled={isDecrementDisabled}
                    >
                        <span className="text-lg font-medium">−</span>
                    </button>
                    
                    <div className="flex-1 w-[50px]">
                        <input
                            ref={inputRef}
                            type="text"
                            inputMode="decimal"
                            className="w-full h-8 px-3 !text-center dark:bg-saykoai-dark-gray dark:text-gray-300 text-gray-900 bg-transparent !border-0 !rounded-none text-[11px] font-medium"
                            value={displayValue}
                            onChange={handleChange}
                            onFocus={handleFocus}
                            onBlur={handleBlur}
                            onKeyDown={handleKeyDown}
                            min={min}
                            max={max}
                            step={step}
                            aria-label={label || 'Number input'}
                        />
                    </div>
                    
                    <button 
                        type="button"
                        className={`flex items-center justify-center w-8 h-8 text-gray-600 dark:text-gray-300 hover:text-gray-800 hover:bg-gray-50 transition-colors duration-150 ${
                            isIncrementDisabled ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer'
                        }`}
                        onMouseDown={(e) => handleMouseDown(e, increment, () => (currentValueRef.current ?? value) >= max)}
                        onMouseUp={handleMouseUp}
                        onMouseLeave={handleMouseUp}
                        onTouchStart={(e) => handleTouchStart(e, increment, () => (currentValueRef.current ?? value) >= max)}
                        onTouchEnd={handleTouchEnd}
                        aria-label="Increase value"
                        disabled={isIncrementDisabled}
                    >
                        <span className="text-lg font-medium">+</span>
                    </button>
                </div>
                
            </div>
        </div>
    );
};

export default NumberInputControl; 