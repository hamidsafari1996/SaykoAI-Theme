/**
 * Simplified Color Picker for Global Palette
 * A streamlined version that works immediately without complex state management
 */
import { useState, useEffect, useRef } from '@wordpress/element';
import { __ } from '@wordpress/i18n';

// Convert Hex to HSL helper function
const hexToHsl = (hex) => {
    const result = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(hex);
    if (!result) return { h: 0, s: 0, l: 0 };
    
    const r = parseInt(result[1], 16) / 255;
    const g = parseInt(result[2], 16) / 255;
    const b = parseInt(result[3], 16) / 255;
    
    const max = Math.max(r, g, b);
    const min = Math.min(r, g, b);
    let h, s, l = (max + min) / 2;
    
    if (max === min) {
        h = s = 0;
    } else {
        const d = max - min;
        s = l > 0.5 ? d / (2 - max - min) : d / (max + min);
        
        switch (max) {
            case r: h = (g - b) / d + (g < b ? 6 : 0); break;
            case g: h = (b - r) / d + 2; break;
            case b: h = (r - g) / d + 4; break;
        }
        h /= 6;
    }
    
    return {
        h: Math.round(h * 360),
        s: Math.round(s * 100),
        l: Math.round(l * 100)
    };
};

const GlobalColorPicker = ({ 
    controlId, 
    value: initialValue,
    onColorChange
}) => {
    // Initialize HSL values from the initial color
    const getInitialHSL = () => {
        const color = initialValue || '#3B82F6';
        return hexToHsl(color);
    };
    
    const initialHSL = getInitialHSL();
    const [color, setColor] = useState(initialValue || '#3B82F6');
    const [isPaletteOpen, setIsPaletteOpen] = useState(false);
    const [hue, setHue] = useState(initialHSL.h);
    const [saturation, setSaturation] = useState(initialHSL.s);
    const [lightness, setLightness] = useState(initialHSL.l);
    const [opacity, setOpacity] = useState(1);
    const [popupPosition, setPopupPosition] = useState({ right: '0px' });
    
    const paletteRef = useRef(null);
    const buttonRef = useRef(null);
    
    // Convert HSL to Hex
    const hslToHex = (h, s, l) => {
        h = h % 360;
        s = Math.max(0, Math.min(100, s)) / 100;
        l = Math.max(0, Math.min(100, l)) / 100;
        
        const c = (1 - Math.abs(2 * l - 1)) * s;
        const x = c * (1 - Math.abs((h / 60) % 2 - 1));
        const m = l - c / 2;
        
        let r = 0, g = 0, b = 0;
        
        if (h >= 0 && h < 60) {
            r = c; g = x; b = 0;
        } else if (h >= 60 && h < 120) {
            r = x; g = c; b = 0;
        } else if (h >= 120 && h < 180) {
            r = 0; g = c; b = x;
        } else if (h >= 180 && h < 240) {
            r = 0; g = x; b = c;
        } else if (h >= 240 && h < 300) {
            r = x; g = 0; b = c;
        } else if (h >= 300 && h < 360) {
            r = c; g = 0; b = x;
        }
        
        const rHex = Math.round((r + m) * 255).toString(16).padStart(2, '0');
        const gHex = Math.round((g + m) * 255).toString(16).padStart(2, '0');
        const bHex = Math.round((b + m) * 255).toString(16).padStart(2, '0');
        
        return `#${rHex}${gHex}${bHex}`;
    };
    
    // Initialize from value only once on mount
    useEffect(() => {
        if (initialValue) {
            let hexColor = initialValue;
            let initialOpacity = 1;
            
            // Handle rgba values
            if (initialValue.startsWith('rgba(')) {
                const rgbaMatch = initialValue.match(/rgba?\(\s*(\d{1,3})\s*,\s*(\d{1,3})\s*,\s*(\d{1,3})\s*(?:,\s*(0|1|0?\.\d+))?\s*\)/i);
                if (rgbaMatch) {
                    const r = parseInt(rgbaMatch[1]);
                    const g = parseInt(rgbaMatch[2]);
                    const b = parseInt(rgbaMatch[3]);
                    initialOpacity = rgbaMatch[4] ? parseFloat(rgbaMatch[4]) : 1;
                    hexColor = `#${r.toString(16).padStart(2, '0')}${g.toString(16).padStart(2, '0')}${b.toString(16).padStart(2, '0')}`;
                }
            }
            
            const hsl = hexToHsl(hexColor);
            setHue(hsl.h);
            setSaturation(hsl.s);
            setLightness(hsl.l);
            setOpacity(initialOpacity);
            setColor(initialValue);
        }
    }, []); // Empty dependency array - only run once on mount
    
    // Update color when HSL or opacity changes
    useEffect(() => {
        const baseColor = hslToHex(hue, saturation, lightness);
        let colorWithOpacity;
        
        if (opacity < 1) {
            // Convert hex to RGB for rgba format
            const r = parseInt(baseColor.slice(1, 3), 16);
            const g = parseInt(baseColor.slice(3, 5), 16);
            const b = parseInt(baseColor.slice(5, 7), 16);
            colorWithOpacity = `rgba(${r}, ${g}, ${b}, ${opacity})`;
        } else {
            colorWithOpacity = baseColor;
        }
        
        setColor(colorWithOpacity);
        // Only update the hidden input when the palette is open and user is actively changing colors
        if (isPaletteOpen) {
            updateHiddenInput(colorWithOpacity);
        }
    }, [hue, saturation, lightness, opacity, isPaletteOpen]);
    
    // Update hidden input and WordPress customizer
    const updateHiddenInput = (newColor) => {
        const input = document.getElementById(`_customize-input-${controlId}`);
        if (input) {
            // Only update if the value actually changed
            if (input.value !== newColor) {
                input.value = newColor;
                if (window.wp && window.wp.customize) {
                    const setting = window.wp.customize(controlId);
                    if (setting && setting.get() !== newColor) {
                        setting.set(newColor);
                        
                        // Trigger live update of other color pickers that use global palette colors
                        setTimeout(() => {
                            updateGlobalPalettePresets();
                        }, 50);
                    }
                }
                const changeEvent = new Event('change', { bubbles: true });
                input.dispatchEvent(changeEvent);
            }
        }
        if (onColorChange) {
            onColorChange(newColor);
        }
    };
    
    // Update global palette presets in other color pickers
    const updateGlobalPalettePresets = () => {
        // Get all current global palette colors
        const globalColors = [];
        for (let i = 1; i <= 8; i++) {
            const settingId = `global_palette_${i}`;
            const setting = window.wp && window.wp.customize && window.wp.customize(settingId);
            if (setting) {
                globalColors.push(setting.get() || '#3B82F6');
            }
        }
        
        // Force re-initialization of all color button controls with new global colors
        setTimeout(() => {
            if (window.initColorButtonControls) {
                window.initColorButtonControls();
            }
        }, 100);
    };
    
    // Position the popup to stay within sidebar bounds
    useEffect(() => {
        if (isPaletteOpen && buttonRef.current) {
            const sidebar = document.querySelector('.wp-full-overlay-sidebar');
            const buttonRect = buttonRef.current.getBoundingClientRect();
            const sidebarRect = sidebar ? sidebar.getBoundingClientRect() : null;
            
            if (sidebarRect) {
                const popupWidth = 265; // matches w-[265px]
                const margin = 10;
                
                // Calculate available space on both sides
                const spaceOnRight = sidebarRect.right - buttonRect.right;
                const spaceOnLeft = buttonRect.left - sidebarRect.left;
                
                // Try to position on the right first
                if (spaceOnRight >= popupWidth + margin) {
                    setPopupPosition({ left: '0px' });
                } 
                // If not enough space on right, try left
                else if (spaceOnLeft >= popupWidth + margin) {
                    setPopupPosition({ right: '0px' });
                } 
                // If not enough space on either side, center it within the sidebar
                else {
                    // Calculate centered position relative to sidebar
                    const buttonCenterX = buttonRect.left + (buttonRect.width / 2);
                    const sidebarCenterX = sidebarRect.left + (sidebarRect.width / 2);
                    const popupCenterX = popupWidth / 2;
                    
                    // Position to center the popup in the sidebar
                    const leftOffset = (sidebarRect.width / 2) - popupCenterX;
                    const maxLeft = sidebarRect.width - popupWidth - margin;
                    const finalLeft = Math.max(margin, Math.min(leftOffset, maxLeft));
                    
                    setPopupPosition({ 
                        left: `${finalLeft - (buttonRect.left - sidebarRect.left)}px` 
                    });
                }
            }
        }
    }, [isPaletteOpen]);

    // Close palette when clicking outside
    useEffect(() => {
        const handleClickOutside = (event) => {
            if (paletteRef.current && !paletteRef.current.contains(event.target) &&
                buttonRef.current && !buttonRef.current.contains(event.target)) {
                setIsPaletteOpen(false);
            }
        };
        
        if (isPaletteOpen) {
            document.addEventListener('mousedown', handleClickOutside);
        }
        
        return () => {
            document.removeEventListener('mousedown', handleClickOutside);
        };
    }, [isPaletteOpen]);
    
    // Simple drag handlers for color area
    const handleColorAreaMouseDown = (e) => {
        e.preventDefault();
        const rect = e.currentTarget.getBoundingClientRect();
        const updateColor = (clientX, clientY) => {
            const x = Math.max(0, Math.min(1, (clientX - rect.left) / rect.width));
            const y = Math.max(0, Math.min(1, (clientY - rect.top) / rect.height));
            setSaturation(Math.round(x * 100));
            setLightness(Math.round((1 - y) * 100));
        };
        
        updateColor(e.clientX, e.clientY);
        
        const handleMouseMove = (e) => {
            updateColor(e.clientX, e.clientY);
        };
        
        const handleMouseUp = () => {
            document.removeEventListener('mousemove', handleMouseMove);
            document.removeEventListener('mouseup', handleMouseUp);
        };
        
        document.addEventListener('mousemove', handleMouseMove);
        document.addEventListener('mouseup', handleMouseUp);
    };
    
    // Simple drag handlers for hue slider
    const handleHueMouseDown = (e) => {
        e.preventDefault();
        const rect = e.currentTarget.getBoundingClientRect();
        const updateHue = (clientX) => {
            const x = Math.max(0, Math.min(1, (clientX - rect.left) / rect.width));
            setHue(Math.round(x * 360));
        };
        
        updateHue(e.clientX);
        
        const handleMouseMove = (e) => {
            updateHue(e.clientX);
        };
        
        const handleMouseUp = () => {
            document.removeEventListener('mousemove', handleMouseMove);
            document.removeEventListener('mouseup', handleMouseUp);
        };
        
        document.addEventListener('mousemove', handleMouseMove);
        document.addEventListener('mouseup', handleMouseUp);
    };
    
    // Simple drag handlers for opacity slider
    const handleOpacityMouseDown = (e) => {
        e.preventDefault();
        const rect = e.currentTarget.getBoundingClientRect();
        const updateOpacity = (clientX) => {
            const x = Math.max(0, Math.min(1, (clientX - rect.left) / rect.width));
            setOpacity(x);
        };
        
        updateOpacity(e.clientX);
        
        const handleMouseMove = (e) => {
            updateOpacity(e.clientX);
        };
        
        const handleMouseUp = () => {
            document.removeEventListener('mousemove', handleMouseMove);
            document.removeEventListener('mouseup', handleMouseUp);
        };
        
        document.addEventListener('mousemove', handleMouseMove);
        document.addEventListener('mouseup', handleMouseUp);
    };
    
    // Copy color code to clipboard
    const copyToClipboard = (e) => {
        e.preventDefault();
        e.stopPropagation();
        
        // Ensure we have a valid color to copy
        const colorToCopy = color || '#000000';
        
        // Try modern clipboard API first
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(colorToCopy).then(() => {
                showCopySuccess();
            }).catch(err => {
                console.error('Clipboard API failed:', err);
                // Fallback to older method
                fallbackCopyToClipboard(colorToCopy);
            });
        } else {
            // Fallback for older browsers
            fallbackCopyToClipboard(colorToCopy);
        }
    };
    
    // Fallback copy method for older browsers
    const fallbackCopyToClipboard = (text) => {
        const textArea = document.createElement('textarea');
        textArea.value = text;
        textArea.style.position = 'fixed';
        textArea.style.left = '-999999px';
        textArea.style.top = '-999999px';
        document.body.appendChild(textArea);
        textArea.focus();
        textArea.select();
        
        try {
            const successful = document.execCommand('copy');
            if (successful) {
                showCopySuccess();
            } else {
                console.error('Fallback copy failed');
            }
        } catch (err) {
            console.error('Fallback copy error:', err);
        }
        
        document.body.removeChild(textArea);
    };
    
    // Show copy success feedback
    const showCopySuccess = () => {
        const copyBtn = document.querySelector(`#copy-${controlId}`);
        if (copyBtn) {
            const originalText = copyBtn.innerHTML;
            copyBtn.innerHTML = '✓';
            copyBtn.classList.add('text-green-500');
            setTimeout(() => {
                copyBtn.innerHTML = originalText;
                copyBtn.classList.remove('text-green-500');
            }, 1000);
        }
    };
    
    return (
        <div className="relative">
            {/* Color Button */}
            <div className={`relative w-[26px] h-[26px] rounded-full ${opacity < 1 ? 'bg-checkerboard' : ''}`}>
                <button
                    ref={buttonRef}
                    onClick={() => setIsPaletteOpen(!isPaletteOpen)}
                    type="button"
                    className="absolute inset-0 w-full h-full rounded-full shadow-sm hover:shadow-md transition-all duration-200"
                    style={{ backgroundColor: color }}
                    title={color}
                />
            </div>
            
                         {/* Color Palette Popup */}
             {isPaletteOpen && (
                 <div 
                     ref={paletteRef}
                     className="absolute z-50 mt-2 p-4 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 shadow-xl w-[275px]"
                     style={popupPosition}
                 >
                    {/* Color Selection Area */}
                    <div
                        className="relative w-full h-48 cursor-crosshair rounded-lg border border-gray-300 dark:border-gray-700 mb-4"
                        style={{
                            background: `linear-gradient(to top, #000, transparent), linear-gradient(to right, #fff, hsl(${hue}, 100%, 50%))`
                        }}
                        onMouseDown={handleColorAreaMouseDown}
                    >
                        <div
                            className="absolute w-4 h-4 border-2 border-white rounded-full shadow-lg pointer-events-none -translate-x-1/2 -translate-y-1/2"
                            style={{
                                left: `${saturation}%`,
                                top: `${100 - lightness}%`
                            }}
                        />
                    </div>
                    
                                         {/* Hue Slider */}
                     <div
                         className="relative w-full h-5 cursor-pointer rounded-full border border-gray-300 dark:border-gray-700 mb-4"
                         style={{
                             background: 'linear-gradient(to right, #ff0000 0%, #ffff00 17%, #00ff00 33%, #00ffff 50%, #0000ff 67%, #ff00ff 83%, #ff0000 100%)'
                         }}
                         onMouseDown={handleHueMouseDown}
                     >
                         <div
                             className="absolute w-4 h-4 border-2 border-white rounded-full shadow-lg pointer-events-none -translate-x-1/2 -translate-y-1/2"
                             style={{
                                 left: `${(hue / 360) * 100}%`,
                                 top: '50%'
                             }}
                         />
                     </div>
                     
                     {/* Opacity Slider */}
                     <div className="relative w-full h-5 rounded-full cursor-pointer border border-gray-300 dark:border-gray-700 mb-4 bg-checkerboard-large">
                         <div
                             className="absolute inset-0 rounded-full"
                             style={{
                                 background: `linear-gradient(to right, rgba(0,0,0,0), ${hslToHex(hue, saturation, lightness)})`
                             }}
                             onMouseDown={handleOpacityMouseDown}
                         />
                         <div
                             className="absolute w-4 h-4 border-2 border-white rounded-full shadow-lg pointer-events-none -translate-x-1/2 -translate-y-1/2"
                             style={{
                                 left: `${opacity * 100}%`,
                                 top: '50%'
                             }}
                         />
                     </div>

                    {/* Color Code */}
                    <div className="text-center">
                        <div className="relative">
                            <input
                                type="text"
                                value={color}
                                onChange={(e) => {
                                    const newColor = e.target.value;
                                    // Handle hex colors
                                    if (/^#[0-9A-F]{6}$/i.test(newColor)) {
                                        const hsl = hexToHsl(newColor);
                                        setHue(hsl.h);
                                        setSaturation(hsl.s);
                                        setLightness(hsl.l);
                                        setOpacity(1);
                                        setColor(newColor);
                                        updateHiddenInput(newColor);
                                    }
                                    // Handle rgba colors
                                    else if (/^rgba?\(/i.test(newColor)) {
                                        const rgbaMatch = newColor.match(/rgba?\((\d+),\s*(\d+),\s*(\d+)(?:,\s*([\d.]+))?\)/i);
                                        if (rgbaMatch) {
                                            const r = parseInt(rgbaMatch[1]);
                                            const g = parseInt(rgbaMatch[2]);
                                            const b = parseInt(rgbaMatch[3]);
                                            const a = rgbaMatch[4] ? parseFloat(rgbaMatch[4]) : 1;
                                            
                                            const hex = `#${r.toString(16).padStart(2, '0')}${g.toString(16).padStart(2, '0')}${b.toString(16).padStart(2, '0')}`;
                                            const hsl = hexToHsl(hex);
                                            setHue(hsl.h);
                                            setSaturation(hsl.s);
                                            setLightness(hsl.l);
                                            setOpacity(a);
                                            setColor(newColor);
                                            updateHiddenInput(newColor);
                                        }
                                    }
                                }}
                                className="w-full px-3 py-2 pr-8 border border-gray-300 dark:border-gray-700 rounded font-mono text-[10px]"
                            />
                            <button
                                id={`copy-${controlId}`}
                                onClick={copyToClipboard}
                                type="button"
                                className="absolute right-2 top-1/2 transform -translate-y-1/2 p-1 text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 transition-colors"
                                title={__('Copy to clipboard', 'saykoai')}
                            >
                                <svg width="12" height="12" fill="currentColor" viewBox="0 0 24 24"><path d="M20.7 7.6h-9.8c-1.8 0-3.3 1.5-3.3 3.3v9.8c0 1.8 1.5 3.3 3.3 3.3h9.8c1.8 0 3.3-1.5 3.3-3.3v-9.8c0-1.8-1.5-3.3-3.3-3.3zm1.1 13.1c0 .6-.5 1.1-1.1 1.1h-9.8c-.6 0-1.1-.5-1.1-1.1v-9.8c0-.6.5-1.1 1.1-1.1h9.8c.6 0 1.1.5 1.1 1.1v9.8zM5.5 15.3c0 .6-.5 1.1-1.1 1.1H3.3c-1.8 0-3.3-1.5-3.3-3.3V3.3C0 1.5 1.5 0 3.3 0h9.8c1.8 0 3.3 1.5 3.3 3.3v1.1c0 .6-.5 1.1-1.1 1.1-.6 0-1.1-.5-1.1-1.1V3.3c0-.6-.5-1.1-1.1-1.1H3.3c-.6 0-1.1.5-1.1 1.1v9.8c0 .6.5 1.1 1.1 1.1h1.1c.6 0 1.1.5 1.1 1.1z"></path></svg>
                            </button>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
};

export default GlobalColorPicker;