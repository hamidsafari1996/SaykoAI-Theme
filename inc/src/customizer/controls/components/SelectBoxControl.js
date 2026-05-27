/**
 * React Select Box Control Component
 * 
 * @package SaykoAI
 */

import { useState, useEffect, useRef } from '@wordpress/element';
import { __ } from '@wordpress/i18n';

/**
 * Select Box Control Component
 * 
 * @param {Object} props Component props
 * @param {string} props.controlId The control ID
 * @param {string} props.value The current value
 * @param {Array} props.choices Array of choice objects with value and label
 * @param {string} props.label The control label
 * @param {string} props.description Optional description text
 * @param {boolean} props.isRtl Whether the interface is RTL
 * @returns {JSX.Element} The rendered component
 */
const SelectBoxControl = ({
    controlId,
    value,
    choices = [],
    label,
    description,
    isRtl = false
}) => {
    const [selectedValue, setSelectedValue] = useState(value || '');
    const [isOpen, setIsOpen] = useState(false);
    const dropdownRef = useRef(null);

    useEffect(() => {
        setSelectedValue(value || '');
        
        // Ensure the hidden input is properly connected to WordPress customizer
        if (window.wp && window.wp.customize) {
            const setting = window.wp.customize(controlId);
            if (setting) {
                // Listen for changes from the customizer
                setting.bind((newValue) => {
                    setSelectedValue(newValue || '');
                });
            }
        }
    }, [value, controlId]);

    useEffect(() => {
        const handleClickOutside = (event) => {
            if (dropdownRef.current && !dropdownRef.current.contains(event.target)) {
                setIsOpen(false);
            }
        };

        if (isOpen) {
            document.addEventListener('mousedown', handleClickOutside);
        }

        return () => {
            document.removeEventListener('mousedown', handleClickOutside);
        };
    }, [isOpen]);

    const handleSelectChange = (newValue) => {
        setSelectedValue(newValue);
        setIsOpen(false);
        
        // Update the WordPress customizer setting
        if (window.wp && window.wp.customize) {
            const setting = window.wp.customize(controlId);
            if (setting) {
                setting.set(newValue);
            }
        }
        
        // Also update the hidden input for compatibility
        const input = document.querySelector(`[data-customize-setting-link="${controlId}"]`);
        if (input) {
            input.value = newValue;
            input.dispatchEvent(new Event('change', { bubbles: true }));
        }
    };

    const selectedChoice = choices.find(choice => String(choice.value) === String(selectedValue));
    const displayValue = selectedChoice ? selectedChoice.label : __('Select an option', 'saykoai');

    return (
        <div className="mb-6 pt-6" ref={dropdownRef}>
            <div className="flex justify-between items-center">
                {label && (
                    <div className="block">
                        <label className="font-medium text-neutral-900 dark:text-gray-300">
                            {label}
                        </label>
                    </div>
                )}
                
                <div className="relative w-[130px]">
                    <div 
                        className="flex items-center justify-between w-full h-[30px] px-3 py-2 bg-white dark:bg-saykoai-dark-gray border border-gray-300 dark:border-gray-600 cursor-pointer transition-all duration-200 hover:border-saykoai-green dark:hover:border-saykoai-green shadow-sm"
                        onClick={() => setIsOpen(!isOpen)}
                        role="button"
                        tabIndex={0}
                        onKeyDown={(e) => {
                            if (e.key === 'Enter' || e.key === ' ') {
                                e.preventDefault();
                                setIsOpen(!isOpen);
                            }
                        }}
                        aria-haspopup="listbox"
                        aria-expanded={isOpen}
                        aria-label={__('Select an option', 'saykoai')}
                    >
                        <span className="flex-1 text-left text-gray-900 dark:text-gray-100">
                            {displayValue}
                        </span>
                        <span className="ml-2 text-gray-400 dark:text-gray-300">
                            <svg 
                                width="20" 
                                height="20" 
                                viewBox="0 0 20 20" 
                                fill="currentColor"
                                className={`transition-transform duration-200 ${isOpen ? 'rotate-180' : 'rotate-0'}`}
                            >
                                <path d="M5 7l5 5 5-5z" />
                            </svg>
                        </span>
                    </div>
                    
                    {isOpen && (
                        <div className="absolute top-full left-0 right-0 z-50 mt-1 bg-white dark:bg-saykoai-dark-gray border border-gray-300 dark:border-gray-600 shadow-xl max-h-48 overflow-y-auto backdrop-blur-sm bg-opacity-95 dark:bg-opacity-95 transition-all duration-200 ease-out">
                            {choices.map((choice) => (
                                <div
                                    key={choice.value}
                                    className={`px-3 py-2 cursor-pointer transition-colors duration-150 hover:bg-gray-100 dark:hover:bg-saykoai-dark-gray-3 ${
                                        choice.value === selectedValue 
                                            ? 'bg-saykoai-green text-white dark:saykoai-green' 
                                            : 'text-gray-900 dark:text-gray-100'
                                    }`}
                                    onClick={() => handleSelectChange(choice.value)}
                                    role="option"
                                    aria-selected={choice.value === selectedValue}
                                >
                                    {choice.label}
                                </div>
                            ))}
                        </div>
                    )}
                </div>
            </div>
            {description && (
                <div className="text-xs text-gray-500 dark:text-gray-400 leading-relaxed mt-2">
                    {description}
                </div>
            )}
            {/* Hidden input for WordPress customizer */}
            <input
                type="hidden"
                id={`_customize-input-${controlId}`}
                data-customize-setting-link={controlId}
                value={selectedValue}
                onChange={(e) => {
                    // Update the WordPress customizer setting when input changes
                    if (window.wp && window.wp.customize) {
                        const setting = window.wp.customize(controlId);
                        if (setting) {
                            setting.set(e.target.value);
                        }
                    }
                }}
            />
        </div>
    );
};

export default SelectBoxControl;
