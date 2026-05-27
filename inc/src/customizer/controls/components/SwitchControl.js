/**
 * React Switch Control Component
 * 
 * @package SaykoAI
 */

import { useState, useEffect } from '@wordpress/element';
import { __ } from '@wordpress/i18n';

/**
 * Switch Control Component
 * 
 * @param {Object} props Component props
 * @returns {JSX.Element} Component
 */
const SwitchControl = ({ 
    controlId, 
    value: initialValue,
    label,
    description
}) => {
    const [isChecked, setIsChecked] = useState(initialValue === '1');
    
    // Handle switch change
    const handleSwitchChange = () => {
        const newValue = !isChecked;
        setIsChecked(newValue);
        updateHiddenInput(newValue ? '1' : '0');
    };
    
    // Update the hidden input value
    const updateHiddenInput = (newValue) => {
        const input = document.getElementById(`_customize-input-${controlId}`);
        if (input) {
            input.value = newValue;
            
            // Trigger change event to notify WordPress Customizer
            const event = new Event('change', { bubbles: true });
            input.dispatchEvent(event);
        }
    };
    
    // Initialize with the value from WordPress
    useEffect(() => {
        if (initialValue !== undefined) {
            setIsChecked(initialValue === '1');
        }
    }, [initialValue]);
    
    return (
        <div className="saykoai-react-switch-control w-full mb-2">
            <div className="flex justify-between items-center mb-2">
                {label && (
                    <div className="text-sm font-medium text-gray-800 dark:text-gray-300">{label}</div>
                )}
                
                <div className="relative inline-block w-9">
                    <input
                        type="checkbox"
                        checked={isChecked}
                        onChange={handleSwitchChange}
                        className="opacity-0 w-0 h-0"
                    />
                    <span 
                        className={`absolute cursor-pointer h-[20px] top-0 left-0 right-0 bottom-0 transition-all duration-[400ms] rounded-full ${
                            isChecked ? 'bg-[#66c71c]' : 'bg-gray-400'
                        }`}
                        onClick={handleSwitchChange}
                    >
                        <span className={`absolute h-[17px] w-[17px] bottom-[0.08rem] bg-white shadow-xl transition-all duration-[400ms] rounded-full ${
                            isChecked ? 'left-[18px]' : 'left-[1px] '
                        }`}></span>
                    </span>
                </div>
            </div>
            
            {description && (
                <div className="text-xs text-gray-500 mt-1 dark:text-gray-400">{description}</div>
            )}
        </div>
    );
};

export default SwitchControl; 