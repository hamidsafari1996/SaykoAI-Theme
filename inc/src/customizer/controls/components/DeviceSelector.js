/**
 * React Device Selector Component for Responsive Customizer Preview
 * 
 * @package SaykoAI
 */

import { useState, useEffect } from '@wordpress/element';
import { __ } from '@wordpress/i18n';

// Custom SVG icons for devices
const DesktopIcon = () => (
    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
        <path d="M21,2H3C1.9,2,1,2.9,1,4v12c0,1.1,0.9,2,2,2h7v2H8v2h8v-2h-2v-2h7c1.1,0,2-0.9,2-2V4C23,2.9,22.1,2,21,2z M21,16H3V4h18V16z"/>
    </svg>
);

const TabletIcon = () => (
    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
        <path d="M19,2H5C3.9,2,3,2.9,3,4v16c0,1.1,0.9,2,2,2h14c1.1,0,2-0.9,2-2V4C21,2.9,20.1,2,19,2z M19,20H5V4h14V20z M12,18c0.55,0,1-0.45,1-1s-0.45-1-1-1s-1,0.45-1,1S11.45,18,12,18z"/>
    </svg>
);

const MobileIcon = () => (
    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
        <path d="M17,2H7C5.9,2,5,2.9,5,4v16c0,1.1,0.9,2,2,2h10c1.1,0,2-0.9,2-2V4C19,2.9,18.1,2,17,2z M17,20H7V4h10V20z M12,18c0.55,0,1-0.45,1-1s-0.45-1-1-1s-1,0.45-1,1S11.45,18,12,18z"/>
    </svg>
);

/**
 * Device Selector Component
 * 
 * @param {Object} props Component props
 * @returns {JSX.Element} Component
 */
const DeviceSelector = ({ activeDevice: propActiveDevice, onChange }) => {
    const [activeDevice, setActiveDevice] = useState(propActiveDevice || 'desktop');
    
    // Update internal state when prop changes
    useEffect(() => {
        if (propActiveDevice && propActiveDevice !== activeDevice) {
            setActiveDevice(propActiveDevice);
        }
    }, [propActiveDevice]);
    
    // Handle device change
    const handleDeviceChange = (device) => {
        setActiveDevice(device);
        
        // Call the onChange prop if provided
        if (typeof onChange === 'function') {
            onChange(device);
        }
        
        // Try to update the WordPress preview if available
        try {
            if (wp.customize && wp.customize.previewedDevice && typeof wp.customize.previewedDevice.set === 'function') {
                wp.customize.previewedDevice.set(device);
            }
        } catch (error) {
            // Preview device update failed; non-critical.
        }
        
        // Add a class to the body for CSS targeting
        document.body.classList.remove('preview-desktop', 'preview-tablet', 'preview-mobile');
        document.body.classList.add(`preview-${device}`);
        
        // Trigger an event for other components to listen to
        const event = new CustomEvent('saykoai-device-changed', { 
            detail: { device } 
        });
        document.dispatchEvent(event);
    };
    
    // Listen for WordPress device changes
    useEffect(() => {
        try {
            if (wp.customize && wp.customize.previewedDevice && typeof wp.customize.previewedDevice.bind === 'function') {
                const updateFromWP = (device) => {
                    if (typeof device === 'object' && typeof device.get === 'function') {
                        setActiveDevice(device.get());
                    } else if (typeof device === 'string') {
                        setActiveDevice(device);
                    }
                };
                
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
        
        // Listen for custom events from other device selectors
        const handleCustomEvent = (event) => {
            if (event.detail && event.detail.device) {
                setActiveDevice(event.detail.device);
                if (typeof onChange === 'function') {
                    onChange(event.detail.device);
                }
            }
        };
        
        document.addEventListener('saykoai-device-changed', handleCustomEvent);
        return () => {
            document.removeEventListener('saykoai-device-changed', handleCustomEvent);
        };
    }, [onChange]);
    
    return (
        <div className="device-selector">
            <div className="flex items-center justify-end">
            <div className="flex space-x-1">
                <button
                    type="button"
                    className={`rounded-md transition-colors duration-200 ${activeDevice === 'desktop' ? 'text-[#66c71c]' : 'text-gray-300'}`}
                    onClick={() => handleDeviceChange('desktop')}
                    title={__('Desktop Preview', 'saykoai')}
                    aria-label={__('Desktop Preview', 'saykoai')}
                >
                    <DesktopIcon />
                </button>
                
                <button
                    type="button"
                    className={`rounded-md transition-colors duration-200 ${activeDevice === 'tablet' ? 'text-[#66c71c]' : 'text-gray-300'}`}
                    onClick={() => handleDeviceChange('tablet')}
                    title={__('Tablet Preview', 'saykoai')}
                    aria-label={__('Tablet Preview', 'saykoai')}
                >
                    <TabletIcon />
                </button>
                
                <button
                    type="button"
                    className={`rounded-md transition-colors duration-200 ${activeDevice === 'mobile' ? 'text-[#66c71c]' : 'text-gray-300'}`}
                    onClick={() => handleDeviceChange('mobile')}
                    title={__('Mobile Preview', 'saykoai')}
                    aria-label={__('Mobile Preview', 'saykoai')}
                >
                    <MobileIcon />
                </button>
            </div>
        </div>
        </div>
    );
};

export default DeviceSelector; 