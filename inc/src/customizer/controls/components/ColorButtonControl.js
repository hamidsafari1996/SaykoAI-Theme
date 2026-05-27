/**
 * Color Button Control Component for WordPress Customizer
 * 
 * @package SaykoAI
 */

import { useState, useEffect, useRef, useLayoutEffect } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import GlobalColorPicker from './GlobalColorPicker';

/**
 * Color Button Control Component
 * 
 * @param {Object} props Component props
 * @returns {JSX.Element} Component
 */
const ColorButtonControl = ({ 
    controlId, 
    value: initialValue,
    label,
    description,
    size = 40, // Default size in pixels
    showLabel = true,
    showDescription = true,
    defaultColors = [
        '#3B82F6', // Blue
        '#1E40AF', // Dark Blue
        '#374151', // Charcoal Grey
        '#1F2937', // Dark Blue-Grey
        '#9CA3AF', // Light Grey
        '#D1D5DB', // Lighter Grey
        '#FFFFFF', // White
        '#F9FAFB'  // Off White
    ],
    defaultGradients = [
        'linear-gradient(135deg, #667eea 0%, #764ba2 100%)', // Purple to Blue
        'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)', // Pink to Red
        'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)', // Blue to Cyan
        'linear-gradient(135deg, #43e97b 0%, #38f9d7 100%)', // Green to Teal
        'linear-gradient(135deg, #fa709a 0%, #fee140 100%)', // Pink to Yellow
        'linear-gradient(135deg, #a8edea 0%, #fed6e3 100%)', // Mint to Pink
        'linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%)', // Coral to Pink
        'linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%)', // Peach to Orange
        'linear-gradient(135deg, #ff9a9e 0%, #fad0c4 100%)', // Coral to Peach
        'linear-gradient(135deg, #a18cd1 0%, #fbc2eb 100%)', // Lavender to Pink
        'linear-gradient(135deg, #fad0c4 0%, #ffd1ff 100%)', // Peach to Lavender
        'linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%)'  // Cream to Orange
    ],
    showOpacity = true,
    showColorCode = true,
    showSwatches = true,
    showGradients = true,
    showImage = false,
    imageSettings = {}
}) => {
    const [color, setColor] = useState(initialValue || defaultColors[0] || '#3B82F6');
    const [isPaletteOpen, setIsPaletteOpen] = useState(false);
    const [hue, setHue] = useState(210);
    const [saturation, setSaturation] = useState(100);
    const [lightness, setLightness] = useState(50);
    const [opacity, setOpacity] = useState(1);
    const [isDragging, setIsDragging] = useState(false);
    const [isHueDragging, setIsHueDragging] = useState(false);
    const [isOpacityDragging, setIsOpacityDragging] = useState(false);
    const [selectedSwatch, setSelectedSwatch] = useState(0);
    const [selectedGradient, setSelectedGradient] = useState(-1);
    const [isGradient, setIsGradient] = useState(false);
    const [popupLeft, setPopupLeft] = useState(0); // left in px
    const [popupTop, setPopupTop] = useState(0); // top in px
    const [useFixed, setUseFixed] = useState(false);
    const [activeTab, setActiveTab] = useState(showGradients ? 'colors' : (showImage ? 'image' : 'colors'));
    const [gradientColor1, setGradientColor1] = useState('#667eea');
    const [gradientColor2, setGradientColor2] = useState('#764ba2');
    const [selectedGradientColor, setSelectedGradientColor] = useState(null); // 'color1' or 'color2'
    const [selectedGradientStyle, setSelectedGradientStyle] = useState(0); // 0-4 for the 5 styles
    const [showGradientColorPicker, setShowGradientColorPicker] = useState(false);
    const [isInitialized, setIsInitialized] = useState(false);
    
    // Helper to extract a raw URL from css value (url('...') or plain URL)
    const extractImageUrl = (val) => {
        if (!val || typeof val !== 'string') return '';
        const m = val.match(/url\((['"]?)(.*?)\1\)/i);
        if (m && m[2]) return m[2];
        if (/^https?:\/\//i.test(val)) return val;
        return '';
    };

    // Convert rgb/rgba/hex to hex (#rrggbb) for <input type="color">
    const toHex = (val, fallback = '#000000') => {
        if (!val || typeof val !== 'string') return fallback;
        const s = val.trim();
        if (/^#([0-9a-f]{6}|[0-9a-f]{3})$/i.test(s)) return s.length === 4
            ? `#${s[1]}${s[1]}${s[2]}${s[2]}${s[3]}${s[3]}`
            : s;
        const rgb = s.match(/^rgba?\((\d{1,3})\s*,\s*(\d{1,3})\s*,\s*(\d{1,3})/i);
        if (rgb) {
            const r = Math.max(0, Math.min(255, parseInt(rgb[1], 10)));
            const g = Math.max(0, Math.min(255, parseInt(rgb[2], 10)));
            const b = Math.max(0, Math.min(255, parseInt(rgb[3], 10)));
            const hx = (n) => n.toString(16).padStart(2, '0');
            return `#${hx(r)}${hx(g)}${hx(b)}`;
        }
        return fallback;
    };
 
    // Track selected image url (for preview/button background)
    const [imageUrl, setImageUrl] = useState(() => {
        // try from initial value first
        const fromValue = extractImageUrl(initialValue);
        if (fromValue) return fromValue;
        // then from Customizer setting if provided
        try {
            if (imageSettings && imageSettings.image && window.wp && window.wp.customize(imageSettings.image)) {
                return window.wp.customize(imageSettings.image).get() || '';
            }
        } catch (e) {}
        return '';
    });
    // Image tab extra option states (initialized from Customizer if available)
    const [bgRepeat, setBgRepeat] = useState(() => {
        try {
            if (imageSettings && imageSettings.repeat && window.wp && window.wp.customize(imageSettings.repeat)) {
                return window.wp.customize(imageSettings.repeat).get() || 'no-repeat';
            }
        } catch (e) {}
        return 'no-repeat';
    });
    const [bgSize, setBgSize] = useState(() => {
        try {
            if (imageSettings && imageSettings.size && window.wp && window.wp.customize(imageSettings.size)) {
                return window.wp.customize(imageSettings.size).get() || 'cover';
            }
        } catch (e) {}
        return 'cover';
    });
    const [bgAttachment, setBgAttachment] = useState(() => {
        try {
            if (imageSettings && imageSettings.attachment && window.wp && window.wp.customize(imageSettings.attachment)) {
                return window.wp.customize(imageSettings.attachment).get() || 'scroll';
            }
        } catch (e) {}
        return 'scroll';
    });
    const [overlayEnabled, setOverlayEnabled] = useState(() => {
        try {
            if (imageSettings && imageSettings.overlay_enabled && window.wp && window.wp.customize(imageSettings.overlay_enabled)) {
                return !!window.wp.customize(imageSettings.overlay_enabled).get();
            }
        } catch (e) {}
        return false;
    });
    const [overlayColor, setOverlayColor] = useState(() => {
        try {
            if (imageSettings && imageSettings.overlay_color && window.wp && window.wp.customize(imageSettings.overlay_color)) {
                const v = window.wp.customize(imageSettings.overlay_color).get() || 'rgba(0,0,0,0.4)';
                return toHex(v, '#000000');
            }
        } catch (e) {}
        return '#000000';
    });
    const [backgroundColor, setBackgroundColor] = useState(() => {
        try {
            if (imageSettings && imageSettings.background_color && window.wp && window.wp.customize(imageSettings.background_color)) {
                const v = window.wp.customize(imageSettings.background_color).get() || '#000000';
                return toHex(v, '#000000');
            }
        } catch (e) {}
        return '#000000';
    });
    
    const colorAreaRef = useRef(null);
    const hueSliderRef = useRef(null);
    const opacitySliderRef = useRef(null);
    const paletteRef = useRef(null);
    const buttonRef = useRef(null);
    const pendingDragRef = useRef(false);
    const openedViaMouseDownRef = useRef(false);
    
    // Convert HSL to Hex
    const hslToHex = (h, s, l) => {
        // Normalize values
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
    
    // Convert Hex to HSL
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
    
    // Initialize color from value
    useEffect(() => {
        if (initialValue) {
            // Handle background image value
            if (typeof initialValue === 'string' && initialValue.trim().startsWith('url(')) {
                setIsGradient(false);
                setActiveTab('image');
                setColor(initialValue);
                setImageUrl(extractImageUrl(initialValue));
            } else if (initialValue.includes('linear-gradient') || initialValue.includes('radial-gradient')) {
                setIsGradient(true);
                setActiveTab('gradients');
                setColor(initialValue);
                
                // Try to extract colors from gradient
                const colorMatches = initialValue.match(/#[a-fA-F0-9]{6}/g);
                if (colorMatches && colorMatches.length >= 2) {
                    setGradientColor1(colorMatches[0]);
                    setGradientColor2(colorMatches[1]);
                }
                
                // Detect gradient style
                let detectedStyle = 0;
                if (initialValue.includes('90deg')) detectedStyle = 0;
                else if (initialValue.includes('180deg')) detectedStyle = 1;
                else if (initialValue.includes('135deg')) detectedStyle = 2;
                else if (initialValue.includes('radial-gradient(at 50% 50%')) detectedStyle = 3;
                else if (initialValue.includes('radial-gradient(at 0% 0%')) detectedStyle = 4;
                setSelectedGradientStyle(detectedStyle);
                
                // Find if it matches any default gradient
                const gradientIndex = defaultGradients.findIndex(gradient => gradient === initialValue);
                setSelectedGradient(gradientIndex >= 0 ? gradientIndex : -1);
                setSelectedSwatch(-1);
            } else {
                setIsGradient(false);
                setActiveTab('colors');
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
                
                // Find if it matches any default color
                const colorIndex = defaultColors.findIndex(color => color === initialValue);
                setSelectedSwatch(colorIndex >= 0 ? colorIndex : 0);
                setSelectedGradient(-1);
            }
        } else {
            // No initial value - set default color
            const defaultColor = defaultColors[0] || '#3B82F6';
            setIsGradient(false);
            setActiveTab('colors');
            
            const hsl = hexToHsl(defaultColor);
            setHue(hsl.h);
            setSaturation(hsl.s);
            setLightness(hsl.l);
            setOpacity(1);
            setColor(defaultColor);
            setSelectedSwatch(0);
            setSelectedGradient(-1);
            
            // Save the default color immediately
            setTimeout(() => {
                updateHiddenInput(defaultColor);
            }, 0);
        }
        setIsInitialized(true);
    }, [initialValue, defaultColors, defaultGradients]);
    
    // Ensure color is always set properly and button displays correctly
    useEffect(() => {
        if (isInitialized && color) {
            // Force update the hidden input with the current color
            updateHiddenInput(color);
            // keep imageUrl in sync when color is set to url('...')
            const u = extractImageUrl(color);
            if (u) setImageUrl(u);
        }
    }, [isInitialized, color, isGradient]);
    
    // Update color when HSL or opacity changes (but not on initial load)
    useEffect(() => {
        if (!isInitialized) return;
        
        // Only update colors when actively changing them
        if (activeTab === 'gradients' && isGradient && showGradientColorPicker && selectedGradientColor) {
            // Update gradient color only when actively editing a gradient color
            updateGradientColor();
        } else if (activeTab === 'colors' && !isGradient && !showGradientColorPicker && !selectedGradientColor) {
            // Update solid color only when in solid color mode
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
            updateHiddenInput(colorWithOpacity);
        }
    }, [hue, saturation, lightness, opacity, isInitialized, isGradient, selectedGradientColor, showGradientColorPicker, activeTab]);
    

    
    // Update the hidden input value (throttled)
    const updateHiddenInput = (newColor) => {
        // Prevent rapid-fire updates and ensure we have a valid color
        if (!newColor || updateHiddenInput.lastColor === newColor) return;
        updateHiddenInput.lastColor = newColor;
        
        // Throttle DOM updates to the next animation frame to avoid layout thrash
        if (updateHiddenInput.rafId) {
            cancelAnimationFrame(updateHiddenInput.rafId);
        }
        updateHiddenInput.rafId = requestAnimationFrame(() => {
            const input = document.getElementById(`_customize-input-${controlId}`);
            if (input) {
                input.value = newColor;
                if (window.wp && window.wp.customize) {
                    const setting = window.wp.customize(controlId);
                    if (setting) {
                        setting.set(newColor);
                        if (setting._dirty !== undefined) {
                            setting._dirty = true;
                        }
                        // Do NOT force previewer.refresh() here; it can cause sidebar reflow
                    }
                }
                const changeEvent = new Event('change', { bubbles: true });
                const inputEvent = new Event('input', { bubbles: true });
                input.dispatchEvent(changeEvent);
                input.dispatchEvent(inputEvent);
                if (window.jQuery) {
                    window.jQuery(input).trigger('change').trigger('input');
                }
            }
        });
    };
    
    // Toggle palette visibility
    const togglePalette = (e) => {
        e.preventDefault();
        e.stopPropagation();
        if (openedViaMouseDownRef.current) {
            // Suppress the click that follows our mousedown open
            openedViaMouseDownRef.current = false;
            return;
        }
        setIsPaletteOpen(!isPaletteOpen);
    };

    // Open palette on mouse down and prepare to start drag on first move
    const openPaletteForDrag = (e) => {
        e.preventDefault();
        e.stopPropagation();
        if (!isPaletteOpen) {
            setIsPaletteOpen(true);
            pendingDragRef.current = true;
            openedViaMouseDownRef.current = true;
        }
    };
    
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

    // Align popup within the Customizer sidebar (pre-paint to avoid flicker)
    useLayoutEffect(() => {
        // Do not reposition while the user is interacting with the UI; it causes visible jumps
        const isInteracting = isDragging || isHueDragging || isOpacityDragging || showGradientColorPicker;
        if (!isPaletteOpen || isInteracting) return;
        const measure = () => {
            try {
                const sidebar = document.querySelector('.wp-full-overlay-sidebar');
                if (!buttonRef.current || !sidebar) return;
                const btnRect = buttonRef.current.getBoundingClientRect();
                const side = sidebar.getBoundingClientRect();
                const popupWidth = 275; // matches w-[275px]
                const popupHeightOffset = 8;
                const margin = 12;
                let left = btnRect.left + (btnRect.width / 2) - (popupWidth / 2);
                const minLeft = side.left + margin;
                const maxLeft = side.right - margin - popupWidth;
                if (left < minLeft) left = minLeft;
                if (left > maxLeft) left = maxLeft;
                // Estimate popup height; if available, use actual rendered height
                let popupHeight = 0;
                if (paletteRef.current) {
                    popupHeight = paletteRef.current.offsetHeight || 0;
                }
                if (!popupHeight) {
                    // Fallback estimate (color area + controls + paddings)
                    popupHeight = 330;
                }
                // Decide to open below or above based on available space
                const spaceBelow = (side.bottom - margin) - btnRect.bottom;
                let top;
                if (spaceBelow < popupHeight + popupHeightOffset) {
                    // Open upwards
                    top = Math.round(btnRect.top - popupHeight - popupHeightOffset);
                } else {
                    // Open downwards
                    top = Math.round(btnRect.bottom + popupHeightOffset);
                }
                // Clamp within sidebar
                const minTop = side.top + margin;
                const maxTop = side.bottom - margin - popupHeight;
                if (top < minTop) top = Math.round(minTop);
                if (top > maxTop) top = Math.round(maxTop);
                setUseFixed(true);
                setPopupLeft(Math.round(left));
                setPopupTop(top);
            } catch (e) {}
        };
        // Measure once on open
        measure();
        // Reposition on window resize and scroll for robustness
        const onResize = () => {
            // Skip reposition during interaction
            if (isDragging || isHueDragging || isOpacityDragging || showGradientColorPicker) return;
            measure();
        };
        const onScroll = onResize;
        window.addEventListener('resize', onResize);
        window.addEventListener('scroll', onScroll, true);
        return () => {
            window.removeEventListener('resize', onResize);
            window.removeEventListener('scroll', onScroll, true);
        };
    }, [isPaletteOpen, controlId, isDragging, isHueDragging, isOpacityDragging, showGradientColorPicker]);
    
    // Handle color area mouse events
    const handleColorAreaMouseDown = (e) => {
        e.preventDefault();
        e.stopPropagation();
        
        // Capture the pointer so moves outside the element still update
        const native = e.nativeEvent || e;
        if (e.currentTarget && e.currentTarget.setPointerCapture && native.pointerId !== undefined) {
            try { e.currentTarget.setPointerCapture(native.pointerId); } catch (_) {}
        }
        
        setIsDragging(true);
        handleColorAreaMouseMove(e);
    };
    
    const getClientXY = (e) => {
        if (e.touches && e.touches.length) {
            return { x: e.touches[0].clientX, y: e.touches[0].clientY };
        }
        if (e.changedTouches && e.changedTouches.length) {
            return { x: e.changedTouches[0].clientX, y: e.changedTouches[0].clientY };
        }
        return { x: e.clientX, y: e.clientY };
    };

    const handleColorAreaMouseMove = (e) => {
        const isGlobal = typeof controlId === 'string' && controlId.indexOf('global_palette_') === 0;
        
        // Auto-enable dragging if mouse button is pressed
        if (e.buttons === 1 && !isDragging) setIsDragging(true);
        
        // For global controls, always allow interaction when mouse is pressed; for regular controls, require dragging state
        if (!colorAreaRef.current) return;
        if (isGlobal) {
            // Global palette: allow interaction as long as mouse button is pressed
            if (e.buttons !== 1) return;
        } else {
            // Regular controls: require dragging state
            if (!isDragging) return;
        }
        
        const { x: clientX, y: clientY } = getClientXY(e);
        const rect = colorAreaRef.current.getBoundingClientRect();
        const x = Math.max(0, Math.min(1, (clientX - rect.left) / rect.width));
        const y = Math.max(0, Math.min(1, (clientY - rect.top) / rect.height));
        
        setSaturation(Math.round(x * 100));
        setLightness(Math.round((1 - y) * 100));
    };
    
    const handleColorAreaMouseUp = () => {
        setIsDragging(false);
    };
    
    // Handle hue slider events
    const handleHueMouseDown = (e) => {
        e.preventDefault();
        e.stopPropagation();
        
        const native = e.nativeEvent || e;
        if (e.currentTarget && e.currentTarget.setPointerCapture && native.pointerId !== undefined) {
            try { e.currentTarget.setPointerCapture(native.pointerId); } catch (_) {}
        }
        
        setIsHueDragging(true);
        handleHueMouseMove(e);
    };
    
    const handleHueMouseMove = (e) => {
        const isGlobal = typeof controlId === 'string' && controlId.indexOf('global_palette_') === 0;
        
        // Auto-enable dragging if mouse button is pressed
        if (e.buttons === 1 && !isHueDragging) setIsHueDragging(true);
        
        // For global controls, always allow interaction when mouse is pressed; for regular controls, require dragging state
        if (!hueSliderRef.current) return;
        if (isGlobal) {
            // Global palette: allow interaction as long as mouse button is pressed
            if (e.buttons !== 1) return;
        } else {
            // Regular controls: require dragging state
            if (!isHueDragging) return;
        }
        
        const { x: clientX } = getClientXY(e);
        const rect = hueSliderRef.current.getBoundingClientRect();
        const x = Math.max(0, Math.min(1, (clientX - rect.left) / rect.width));
        const newHue = Math.round(x * 360);
        setHue(newHue);
    };
    
    const handleHueMouseUp = () => {
        setIsHueDragging(false);
    };
    
    // Handle opacity slider events
    const handleOpacityMouseDown = (e) => {
        e.preventDefault();
        e.stopPropagation();
        
        const native = e.nativeEvent || e;
        if (e.currentTarget && e.currentTarget.setPointerCapture && native.pointerId !== undefined) {
            try { e.currentTarget.setPointerCapture(native.pointerId); } catch (_) {}
        }
        
        setIsOpacityDragging(true);
        handleOpacityMouseMove(e);
    };
    
    const handleOpacityMouseMove = (e) => {
        const isGlobal = typeof controlId === 'string' && controlId.indexOf('global_palette_') === 0;
        
        // Auto-enable dragging if mouse button is pressed
        if (e.buttons === 1 && !isOpacityDragging) setIsOpacityDragging(true);
        
        // For global controls, always allow interaction when mouse is pressed; for regular controls, require dragging state
        if (!opacitySliderRef.current) return;
        if (isGlobal) {
            // Global palette: allow interaction as long as mouse button is pressed
            if (e.buttons !== 1) return;
        } else {
            // Regular controls: require dragging state
            if (!isOpacityDragging) return;
        }
        
        const { x: clientX } = getClientXY(e);
        const rect = opacitySliderRef.current.getBoundingClientRect();
        const x = Math.max(0, Math.min(1, (clientX - rect.left) / rect.width));
        setOpacity(x);
    };
    
    const handleOpacityMouseUp = () => {
        setIsOpacityDragging(false);
    };
    
    // Handle color code input
    const handleColorCodeChange = (e) => {
        const newColor = e.target.value;
        
        // Handle gradients
        if (newColor.includes('linear-gradient') || newColor.includes('radial-gradient')) {
            setIsGradient(true);
            setActiveTab('gradients');
            setSelectedGradient(-1);
            setSelectedSwatch(-1);
            setShowGradientColorPicker(false);
            setSelectedGradientColor(null);
            
            // Extract colors from gradient
            const colorMatches = newColor.match(/#[a-fA-F0-9]{6}/g);
            if (colorMatches && colorMatches.length >= 2) {
                setGradientColor1(colorMatches[0]);
                setGradientColor2(colorMatches[1]);
            }
            
            setColor(newColor);
            updateHiddenInput(newColor);
        }
        // Handle hex colors
        else if (/^#[0-9A-F]{6}$/i.test(newColor)) {
            setIsGradient(false);
            setActiveTab('colors');
            setShowGradientColorPicker(false);
            setSelectedGradientColor(null);
            setSelectedSwatch(-1);
            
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
            setIsGradient(false);
            setActiveTab('colors');
            setShowGradientColorPicker(false);
            setSelectedGradientColor(null);
            setSelectedSwatch(-1);
            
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
    };
    
    // Handle swatch selection
    const handleSwatchClick = (index, e) => {
        e.preventDefault();
        e.stopPropagation();
        
        // Switch to solid color mode completely
        setIsGradient(false);
        setActiveTab('colors');
        setSelectedSwatch(index);
        setSelectedGradient(-1);
        setShowGradientColorPicker(false);
        setSelectedGradientColor(null);
        
        const newColor = defaultColors[index];
        let hexColor = newColor;
        let newOpacity = 1;
        
        // Handle rgba colors
        if (newColor.startsWith('rgba(')) {
            const rgbaMatch = newColor.match(/rgba?\(\s*(\d{1,3})\s*,\s*(\d{1,3})\s*,\s*(\d{1,3})\s*(?:,\s*(0|1|0?\.\d+))?\s*\)/i);
            if (rgbaMatch) {
                const r = parseInt(rgbaMatch[1]);
                const g = parseInt(rgbaMatch[2]);
                const b = parseInt(rgbaMatch[3]);
                newOpacity = rgbaMatch[4] ? parseFloat(rgbaMatch[4]) : 1;
                hexColor = `#${r.toString(16).padStart(2, '0')}${g.toString(16).padStart(2, '0')}${b.toString(16).padStart(2, '0')}`;
            }
        }
        
        const hsl = hexToHsl(hexColor);
        setHue(hsl.h);
        setSaturation(hsl.s);
        setLightness(hsl.l);
        setOpacity(newOpacity);
        setColor(newColor);
        
        // Force immediate update
        setTimeout(() => {
            updateHiddenInput(newColor);
        }, 0);
    };
    
    // Handle gradient selection (kept for compatibility but not used in new interface)
    const handleGradientClick = (index, e) => {
        e.preventDefault();
        e.stopPropagation();
        setSelectedGradient(index);
        setSelectedSwatch(-1);
        setIsGradient(true);
        setActiveTab('gradients');
        const newGradient = defaultGradients[index];
        
        // Extract colors from the selected gradient
        const colorMatches = newGradient.match(/#[a-fA-F0-9]{6}/g);
        if (colorMatches && colorMatches.length >= 2) {
            setGradientColor1(colorMatches[0]);
            setGradientColor2(colorMatches[1]);
        }
        
        setColor(newGradient);
        updateHiddenInput(newGradient);
    };

    // Handle gradient color selection
    const handleGradientColorClick = (colorType, e) => {
        e.preventDefault();
        e.stopPropagation();
        
        // Ensure we're in gradient mode
        setIsGradient(true);
        setSelectedSwatch(-1);
        
        setSelectedGradientColor(colorType);
        setShowGradientColorPicker(true);
        
        // Set the color picker to the current gradient color
        const currentColor = colorType === 'color1' ? gradientColor1 : gradientColor2;
        const hsl = hexToHsl(currentColor);
        setHue(hsl.h);
        setSaturation(hsl.s);
        setLightness(hsl.l);
        setOpacity(1);
    };

    // Update gradient when HSL changes (only if we're in gradient mode and a gradient color is selected)
    const updateGradientColor = () => {
        if (!selectedGradientColor) return;
        
        const newColor = hslToHex(hue, saturation, lightness);
        if (selectedGradientColor === 'color1') {
            setGradientColor1(newColor);
        } else {
            setGradientColor2(newColor);
        }
        
        // Update the gradient string with the current style
        const color1 = selectedGradientColor === 'color1' ? newColor : gradientColor1;
        const color2 = selectedGradientColor === 'color2' ? newColor : gradientColor2;
        const gradientString = generateGradientString(color1, color2, selectedGradientStyle);
        setColor(gradientString);
        updateHiddenInput(gradientString);
    };

    // Generate gradient string based on style
    const generateGradientString = (color1, color2, style = 0) => {
        const gradientStyles = [
            `linear-gradient(90deg, ${color1} 0%, ${color2} 100%)`,     // 90 degrees
            `linear-gradient(180deg, ${color1} 0%, ${color2} 100%)`,    // 180 degrees  
            `linear-gradient(135deg, ${color1} 0%, ${color2} 100%)`,    // 135 degrees
            `radial-gradient(at 50% 50%, ${color1} 0%, ${color2} 100%)`, // radial center
            `radial-gradient(at 0% 0%, ${color1} 0%, ${color2} 100%)`    // radial top-left
        ];
        return gradientStyles[style] || gradientStyles[0];
    };

    // Handle gradient style selection
    const handleGradientStyleClick = (styleIndex, e) => {
        e.preventDefault();
        e.stopPropagation();
        setSelectedGradientStyle(styleIndex);
        
        // Update the gradient with the new style
        const gradientString = generateGradientString(gradientColor1, gradientColor2, styleIndex);
        setColor(gradientString);
        updateHiddenInput(gradientString);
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
    
    // Add global mouse event listeners
    useEffect(() => {
        const isGlobal = typeof controlId === 'string' && controlId.indexOf('global_palette_') === 0;
        
        const handleGlobalMouseMove = (e) => {
            if (pendingDragRef.current && isPaletteOpen) {
                // Begin dragging immediately after opening on mousedown
                pendingDragRef.current = false;
                setIsDragging(true);
                handleColorAreaMouseMove(e);
                return;
            }
            if (isDragging) {
                handleColorAreaMouseMove(e);
            } else if (isHueDragging) {
                handleHueMouseMove(e);
            } else if (isOpacityDragging) {
                handleOpacityMouseMove(e);
            }
        };
        
        const handleGlobalMouseUp = () => {
            setIsDragging(false);
            setIsHueDragging(false);
            setIsOpacityDragging(false);
            pendingDragRef.current = false;
        };
        
        // For global palette controls, always listen when palette is open
        // For regular controls, only listen when dragging
        const shouldListen = isGlobal ? (isPaletteOpen && (isDragging || isHueDragging || isOpacityDragging)) : (isDragging || isHueDragging || isOpacityDragging);
        
        if (shouldListen) {
            // listen to both mouse and pointer to cover all inputs
            document.addEventListener('mousemove', handleGlobalMouseMove);
            document.addEventListener('mouseup', handleGlobalMouseUp);
            document.addEventListener('pointermove', handleGlobalMouseMove);
            document.addEventListener('pointerup', handleGlobalMouseUp);
        }
        
        return () => {
            document.removeEventListener('mousemove', handleGlobalMouseMove);
            document.removeEventListener('mouseup', handleGlobalMouseUp);
            document.removeEventListener('pointermove', handleGlobalMouseMove);
            document.removeEventListener('pointerup', handleGlobalMouseUp);
        };
    }, [isDragging, isHueDragging, isOpacityDragging, isPaletteOpen, controlId]);
    
    
    // Generate color area gradient
    const colorAreaStyle = {
        background: `linear-gradient(to top, #000, transparent), linear-gradient(to right, #fff, hsl(${hue}, 100%, 50%))`
    };
    
    // Generate hue slider gradient
    const hueSliderStyle = {
        background: 'linear-gradient(to right, #ff0000 0%, #ffff00 17%, #00ff00 33%, #00ffff 50%, #0000ff 67%, #ff00ff 83%, #ff0000 100%)'
    };
    
    // Generate opacity slider gradient
    const opacitySliderStyle = {
        background: `linear-gradient(to right, rgba(0,0,0,0), ${color})`
    };
    
    const tooltipId = `tooltip-${controlId}`;
    
    // Refs for embedded color pickers
    const overlayPickerRef = useRef(null);
    const bgPickerRef = useRef(null);
    useEffect(() => {
        if (activeTab !== 'image') return;
        try {
            if (window.initColorButtonControls) {
                const root = paletteRef.current || document;
                // Initialize immediately, then once more after DOM settles to ensure mounts
                window.initColorButtonControls(root);
                if (typeof window.requestAnimationFrame === 'function') {
                    requestAnimationFrame(() => {
                        try { window.initColorButtonControls(root); } catch(e) {}
                    });
                }
                setTimeout(() => { try { window.initColorButtonControls(root); } catch(e) {} }, 50);
            }
        } catch (e) {}
    }, [activeTab]);
    
    return (
        <div className="saykoai-react-color-button-control flex items-center justify-between w-full mb-4 relative">
            {showLabel && label && (
                <div className="text-xs font-medium dark:text-[#dcdee0]">{label}</div>
            )}
            
            {/* Color Button */}
            <div className="flex items-center gap-3">
                <div 
                    className={`relative group rounded-full transition-all duration-200 shadow-sm hover:shadow-md focus-within:ring-2 focus-within:ring-blue-500 focus-within:ring-offset-2 w-[26px] h-[26px] ${opacity < 1 && !isGradient ? 'bg-checkerboard' : ''}`}
                >
                    <button
                        ref={buttonRef}
                        onMouseDown={openPaletteForDrag}
                        onClick={togglePalette}
                        type="button"
                        className="absolute inset-0 rounded-full transition-all duration-200 focus:outline-none shadow-inner"
                        data-control-id={controlId}
                        style={imageUrl ? {
                            backgroundImage: `url('${imageUrl}')`,
                            backgroundSize: 'cover',
                            backgroundPosition: 'center'
                        } : (isGradient ? {
                            background: color,
                            backgroundColor: 'transparent'
                        } : {
                            backgroundColor: color
                        })}
                        title={null}
                        aria-label={label ? String(label) : __('Color picker', 'saykoai')}
                        aria-describedby={label ? tooltipId : undefined}
                    />
                    {label && (
                        <div
                            id={tooltipId}
                            role="tooltip"
                            className="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-50"
                        >
                            <div className="px-2 py-2 rounded text-xs text-white bg-gray-900 shadow-lg whitespace-nowrap text-center">
                                {String(label)}
                            </div>
                            <div className="w-2 h-2 bg-gray-900 rotate-45 mx-auto -mt-1"></div>
                        </div>
                    )}
                </div>
                
                {/* {showDescription && description && (
                    <div className="text-xs text-gray-500">{description}</div>
                )} */}
            </div>
            
            {/* Color Palette Popup */}
            {isPaletteOpen && (
                <div 
                    ref={paletteRef}
                    className={`${useFixed ? 'fixed' : 'absolute'} z-50 ${useFixed ? '' : 'mt-2 px-8'} p-4 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 shadow-xl w-[275px] ${useFixed ? '' : 'top-full'}`}
                    style={useFixed ? { left: `${popupLeft}px`, top: `${popupTop}px` } : { left: `${popupLeft}px` }}
                >
                    {/* Tab Navigation - Above Everything */}
                    {(showSwatches || showGradients || showImage) && (
                        <div className="flex border-b border-gray-200 dark:border-gray-700 mb-4">
                            {showSwatches && (
                                <button
                                    type="button"
                                    onClick={() => {
                                        setActiveTab('colors');
                                        setIsGradient(false);
                                        setShowGradientColorPicker(false);
                                        setSelectedGradientColor(null);
                                        setSelectedGradient(-1);
                                        
                                        // Ensure we have a solid color set
                                        if (!color || color.includes('gradient')) {
                                            const defaultColor = defaultColors[0] || '#3B82F6';
                                            const hsl = hexToHsl(defaultColor);
                                            setHue(hsl.h);
                                            setSaturation(hsl.s);
                                            setLightness(hsl.l);
                                            setOpacity(1);
                                            setColor(defaultColor);
                                            setSelectedSwatch(0);
                                            updateHiddenInput(defaultColor);
                                        }
                                    }}
                                    className={`px-3 py-2 text-xs font-medium transition-colors ${
                                        activeTab === 'colors'
                                            ? 'text-saykoai-green border-b-2 border-saykoai-green'
                                            : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300'
                                    }`}
                                >
                                    {__('Solid Colors', 'saykoai')}
                                </button>
                            )}
                            {showGradients && (
                                <button
                                    type="button"
                                    onClick={() => {
                                        setActiveTab('gradients');
                                        setIsGradient(true);
                                        setSelectedSwatch(-1);
                                        setShowGradientColorPicker(false);
                                        setSelectedGradientColor(null);
                                        
                                        // Ensure we have a gradient set
                                        if (!color || !color.includes('gradient')) {
                                            const defaultGradient = generateGradientString(gradientColor1, gradientColor2, selectedGradientStyle);
                                            setColor(defaultGradient);
                                            updateHiddenInput(defaultGradient);
                                        }
                                    }}
                                    className={`px-3 py-2 text-xs font-medium transition-colors ${
                                        activeTab === 'gradients'
                                            ? 'text-saykoai-green border-b-2 border-saykoai-green'
                                            : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300'
                                    }`}
                                >
                                    {__('Gradients', 'saykoai')}
                                </button>
                            )}
                            {showImage && (
                                <button
                                    type="button"
                                    onClick={() => {
                                        setActiveTab('image');
                                        setIsGradient(false);
                                        setShowGradientColorPicker(false);
                                        setSelectedGradientColor(null);
                                        setSelectedGradient(-1);
                                    }}
                                    className={`px-3 py-2 text-xs font-medium transition-colors ${
                                        activeTab === 'image'
                                            ? 'text-saykoai-green border-b-2 border-saykoai-green'
                                            : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300'
                                    }`}
                                >
                                    {__('Image', 'saykoai')}
                                </button>
                            )}
                        </div>
                    )}
                    
                    {/* Solid Colors Tab Content (always show picker; presets optional) */}
                    {activeTab === 'colors' && (
                        <>
                            {/* Main Color Selection Area */}
                            <div className="mb-4">
                                <div
                                    ref={colorAreaRef}
                                    className="relative w-full h-48 cursor-crosshair rounded-lg border border-gray-300 dark:border-gray-700"
                                    style={{
                                        ...colorAreaStyle,
                                        touchAction: 'none',
                                        WebkitUserSelect: 'none',
                                        userSelect: 'none'
                                    }}
                                    onMouseDown={handleColorAreaMouseDown}
                                    onMouseMove={handleColorAreaMouseMove}
                                    onMouseUp={handleColorAreaMouseUp}
                                    onPointerDown={handleColorAreaMouseDown}
                                    onPointerMove={handleColorAreaMouseMove}
                                    onPointerUp={handleColorAreaMouseUp}
                                    onPointerEnter={(e) => {
                                        const isGlobal = typeof controlId === 'string' && controlId.indexOf('global_palette_') === 0;
                                        if (isGlobal && e.buttons === 1 && !isDragging && isPaletteOpen) {
                                            setIsDragging(true);
                                            handleColorAreaMouseMove(e);
                                        }
                                    }}
                                >
                                    {/* Color picker indicator */}
                                    <div
                                        className="absolute w-4 h-4 border-white rounded-full border-2 shadow-lg pointer-events-none -translate-x-1/2 -translate-y-1/2"
                                        style={{
                                            left: `${saturation}%`,
                                            top: `${100 - lightness}%`
                                        }}
                                    />
                                </div>
                            </div>
                            
                            {/* Hue Slider */}
                            <div className="mb-4">
                                <div
                                    ref={hueSliderRef}
                                    className="relative w-full h-5 cursor-pointer rounded-full border border-gray-300 dark:border-gray-700"
                                    style={{
                                        ...hueSliderStyle,
                                        touchAction: 'none',
                                        WebkitUserSelect: 'none',
                                        userSelect: 'none'
                                    }}
                                    onMouseDown={handleHueMouseDown}
                                    onMouseMove={handleHueMouseMove}
                                    onMouseUp={handleHueMouseUp}
                                    onPointerDown={handleHueMouseDown}
                                    onPointerMove={handleHueMouseMove}
                                    onPointerUp={handleHueMouseUp}
                                    onPointerEnter={(e) => {
                                        const isGlobal = typeof controlId === 'string' && controlId.indexOf('global_palette_') === 0;
                                        if (isGlobal && e.buttons === 1 && !isHueDragging && isPaletteOpen) {
                                            setIsHueDragging(true);
                                            handleHueMouseMove(e);
                                        }
                                    }}
                                >
                                    {/* Hue slider indicator */}
                                    <div
                                        className="absolute w-4 h-4 border-2 border-white shadow-lg rounded-full pointer-events-none -translate-x-1/2 -translate-y-1/2"
                                        style={{
                                            left: `${(hue / 360) * 100}%`,
                                            top: '50%'
                                        }}
                                    />
                                </div>
                            </div>
                            
                            {/* Opacity Slider */}
                            {showOpacity && (
                                <div className="mb-4">
                                    <div
                                        ref={opacitySliderRef}
                                        className="relative w-full h-5 rounded-full cursor-pointer border border-gray-300 dark:border-gray-700 bg-checkerboard-large"
                                        onMouseDown={handleOpacityMouseDown}
                                        onMouseMove={handleOpacityMouseMove}
                                        onMouseUp={handleOpacityMouseUp}
                                        onPointerDown={handleOpacityMouseDown}
                                        onPointerMove={handleOpacityMouseMove}
                                        onPointerUp={handleOpacityMouseUp}
                                        onPointerEnter={(e) => {
                                            const isGlobal = typeof controlId === 'string' && controlId.indexOf('global_palette_') === 0;
                                            if (isGlobal && e.buttons === 1 && !isOpacityDragging && isPaletteOpen) {
                                                setIsOpacityDragging(true);
                                                handleOpacityMouseMove(e);
                                            }
                                        }}
                                    >
                                        <div
                                            className="absolute inset-0 rounded-full"
                                            style={{
                                                ...opacitySliderStyle,
                                                touchAction: 'none',
                                                WebkitUserSelect: 'none',
                                                userSelect: 'none'
                                            }}
                                        />
                                        {/* Opacity slider indicator */}
                                        <div
                                            className="absolute w-4 h-4 border-2 border-white rounded-full shadow-lg pointer-events-none -translate-x-1/2 -translate-y-1/2"
                                            style={{
                                                left: `${opacity * 100}%`,
                                                top: '50%'
                                            }}
                                        />
                                    </div>
                                </div>
                            )}
                            
                            {/* Color Code Input */}
                            {showColorCode && (
                                <div className="mb-4">
                                    <div className="relative">
                                        <input
                                            type="text"
                                            value={color}
                                            onChange={handleColorCodeChange}
                                            className="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded font-mono text-[10px]"
                                            placeholder="#000000"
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
                            )}
                            
                            {/* Solid Color Swatches (optional) */}
                            {showSwatches && defaultColors && defaultColors.length > 0 && (
                                <div className="mb-3">
                                    <div className="text-xs font-medium text-gray-700 dark:text-gray-300 mb-2">{__('Color Presets', 'saykoai')}</div>
                                    <div className="flex gap-2 flex-wrap justify-between">
                                        {defaultColors.map((swatchColor, index) => {
                                            // Check if this color has transparency
                                            const hasTransparency = swatchColor.startsWith('rgba(') && swatchColor.includes(',') && !swatchColor.includes(', 1)') && !swatchColor.includes(',1)');
                                            
                                            return (
                                            <div 
                                                key={index}
                                                className={`relative w-6 h-6 rounded-full ${hasTransparency ? 'bg-checkerboard' : ''}`}
                                            >
                                                <button
                                                    onClick={(e) => handleSwatchClick(index, e)}
                                                    type="button"
                                                    className={`absolute inset-0 w-full h-full rounded-full transition-all border-2 ${
                                                        selectedSwatch === index 
                                                            ? 'border-saykoai-green scale-110' 
                                                            : 'border-gray-300 dark:border-gray-700 hover:border-gray-400 dark:hover:text-gray-300'
                                                    }`}
                                                    style={{ backgroundColor: swatchColor }}
                                                    title={swatchColor}
                                                >
                                                {selectedSwatch === index && (
                                                    <svg className="w-4 h-4 text-white mx-auto" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fillRule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clipRule="evenodd"/>
                                                    </svg>
                                                )}
                                            </button>
                                            </div>
                                            );
                                        })}
                                    </div>
                                </div>
                            )}
                        </>
                    )}
                    
                    {/* Gradients Tab Content */}
                    {activeTab === 'gradients' && showGradients && (
                        <>
                            {/* Gradient Color Selection */}
                            <div className="mb-4">
                                <div className="text-xs font-medium text-gray-700 mb-3">{__('Gradient colors', 'saykoai')}</div>
                                <div className="flex items-center gap-4">
                                    {/* Color 1 */}
                                    <button
                                        type="button"
                                        onClick={(e) => handleGradientColorClick('color1', e)}
                                        className={`relative w-10 h-10 rounded-full border-2 transition-all ${
                                            selectedGradientColor === 'color1' 
                                                ? 'border-saykoai-green ring-2 ring-saykoai-green' 
                                                : 'border-gray-300 dark:border-gray-700 hover:border-gray-400 dark:hover:border-gray-300'
                                        }`}
                                        style={{ backgroundColor: gradientColor1 }}
                                        title={gradientColor1}
                                    >
                                        {selectedGradientColor === 'color1' && (
                                            <div className="absolute inset-0 rounded-full border-2 border-white shadow-inner" />
                                        )}
                                    </button>

                                    {/* Color 2 */}
                                    <button
                                        type="button"
                                        onClick={(e) => handleGradientColorClick('color2', e)}
                                        className={`relative w-10 h-10 rounded-full border-2 transition-all ${
                                            selectedGradientColor === 'color2' 
                                                ? 'border-saykoai-green ring-2 ring-saykoai-green' 
                                                : 'border-gray-300 dark:border-gray-700 hover:border-gray-400 dark:hover:border-gray-300'
                                        }`}
                                        style={{ backgroundColor: gradientColor2 }}
                                        title={gradientColor2}
                                    >
                                        {selectedGradientColor === 'color2' && (
                                            <div className="absolute inset-0 rounded-full border-2 border-white shadow-inner" />
                                        )}
                                    </button>
                                </div>
                            </div>

                            {/* Color Picker for Selected Gradient Color */}
                            {showGradientColorPicker && selectedGradientColor && (
                                <>
                                    {/* Main Color Selection Area */}
                                    <div className="mb-4">
                                        <div
                                            ref={colorAreaRef}
                                            className="relative w-full h-48 rounded-lg cursor-crosshair border border-gray-300 dark:border-gray-700"
                                            style={colorAreaStyle}
                                            onMouseDown={handleColorAreaMouseDown}
                                            onMouseMove={handleColorAreaMouseMove}
                                            onMouseUp={handleColorAreaMouseUp}
                                        >
                                            {/* Color picker indicator */}
                                            <div
                                                className="absolute w-4 h-4 border-2 border-white rounded-full shadow-lg pointer-events-none -translate-x-1/2 -translate-y-1/2"
                                                style={{
                                                    left: `${saturation}%`,
                                                    top: `${100 - lightness}%`
                                                }}
                                            />
                                        </div>
                                    </div>
                                    
                                    {/* Hue Slider */}
                                    <div className="mb-4">
                                        <div
                                            ref={hueSliderRef}
                                            className="relative w-full h-5 rounded-full cursor-pointer border border-gray-300 dark:border-gray-700"
                                            style={hueSliderStyle}
                                            onMouseDown={handleHueMouseDown}
                                            onMouseMove={handleHueMouseMove}
                                            onMouseUp={handleHueMouseUp}
                                        >
                                            {/* Hue slider indicator */}
                                            <div
                                                className="absolute w-4 h-4 border-2 border-white rounded-full shadow-lg pointer-events-none -translate-x-1/2 -translate-y-1/2"
                                                style={{
                                                    left: `${(hue / 360) * 100}%`,
                                                    top: '50%'
                                                }}
                                            />
                                        </div>
                                    </div>

                                    {/* Done Button */}
                                    <div className="mb-4">
                                        <button
                                            type="button"
                                            onClick={() => {
                                                setShowGradientColorPicker(false);
                                                setSelectedGradientColor(null);
                                                // Update the final gradient
                                                const finalGradient = generateGradientString(gradientColor1, gradientColor2, selectedGradientStyle);
                                                setColor(finalGradient);
                                                updateHiddenInput(finalGradient);
                                            }}
                                            className="w-full px-3 py-2 bg-saykoai-green text-white text-xs rounded hover:bg-saykoai-green transition-colors"
                                        >
                                            {__('Done', 'saykoai')}
                                        </button>
                                    </div>
                                </>
                            )}
                            
                            {/* Gradient Style Options */}
                            <div className="mb-3">
                                <div className="text-xs font-medium text-gray-700 dark:text-gray-300 mb-2">{__('Style', 'saykoai')}</div>
                                <div className="flex gap-2 flex-wrap">
                                    {[
                                        { label: '90°', style: 0 },
                                        { label: '180°', style: 1 },
                                        { label: '135°', style: 2 },
                                        { label: 'Radial Center', style: 3 },
                                        { label: 'Radial Corner', style: 4 }
                                    ].map((item, index) => (
                                        <button
                                            key={index}
                                            onClick={(e) => handleGradientStyleClick(item.style, e)}
                                            type="button"
                                            className={`w-12 h-8 rounded border-2 transition-all ${
                                                selectedGradientStyle === item.style 
                                                    ? 'border-blue-600 ring-2 ring-blue-200' 
                                                    : 'border-gray-300 hover:border-gray-400'
                                            }`}
                                            style={{ 
                                                background: generateGradientString(gradientColor1, gradientColor2, item.style)
                                            }}
                                            title={item.label}
                                        />
                                    ))}
                                </div>
                            </div>

                            {/* Gradient Code Display */}
                            {showColorCode && (
                                <div className="mb-4">
                                    <div className="text-xs font-medium text-gray-700 dark:text-gray-300 mb-2">{__('CSS Code', 'saykoai')}</div>
                                    <div className="relative">
                                        <input
                                            type="text"
                                            value={color}
                                            onChange={handleColorCodeChange}
                                            className="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded font-mono text-[10px]"
                                            placeholder="linear-gradient(135deg, #667eea 0%, #764ba2 100%)"
                                        />
                                        <button
                                            id={`copy-${controlId}`}
                                            onClick={copyToClipboard}
                                            type="button"
                                            className="absolute right-2 top-1/2 transform -translate-y-1/2 p-1 text-gray-500 hover:text-gray-700 transition-colors"
                                            title={__('Copy to clipboard', 'saykoai')}
                                        >
                                            <svg width="12" height="12" fill="currentColor" viewBox="0 0 24 24"><path d="M20.7 7.6h-9.8c-1.8 0-3.3 1.5-3.3 3.3v9.8c0 1.8 1.5 3.3 3.3 3.3h9.8c1.8 0 3.3-1.5 3.3-3.3v-9.8c0-1.8-1.5-3.3-3.3-3.3zm1.1 13.1c0 .6-.5 1.1-1.1 1.1h-9.8c-.6 0-1.1-.5-1.1-1.1v-9.8c0-.6.5-1.1 1.1-1.1h9.8c.6 0 1.1.5 1.1 1.1v9.8zM5.5 15.3c0 .6-.5 1.1-1.1 1.1H3.3c-1.8 0-3.3-1.5-3.3-3.3V3.3C0 1.5 1.5 0 3.3 0h9.8c1.8 0 3.3 1.5 3.3 3.3v1.1c0 .6-.5 1.1-1.1 1.1-.6 0-1.1-.5-1.1-1.1V3.3c0-.6-.5-1.1-1.1-1.1H3.3c-.6 0-1.1.5-1.1 1.1v9.8c0 .6.5 1.1 1.1 1.1h1.1c.6 0 1.1.5 1.1 1.1z"></path></svg>
                                        </button>
                                    </div>
                                </div>
                            )}
                        </>
                    )}

                    {activeTab === 'image' && showImage && (
                        <div className="mb-2 max-h-96 overflow-y-auto px-2">
                            <div className="flex items-center gap-3 mb-3">
                                <button
                                    type="button"
                                    onClick={() => {
                                        if (!window.wp || !wp.media) return;
                                        const frame = wp.media({ title: __('Select Background Image', 'saykoai'), button: { text: __('Use image', 'saykoai') }, multiple: false });
                                        frame.on('select', () => {
                                            const attachment = frame.state().get('selection').first().toJSON();
                                            const url = attachment.url;
                                            setIsGradient(false);
                                            setColor(`url('${url}')`);
                                            setImageUrl(url);
                                            updateHiddenInput(`url('${url}')`);
                                            // persist to individual settings if provided
                                            try {
                                                if (window.wp && window.wp.customize && imageSettings.image) {
                                                    const s = wp.customize(imageSettings.image); s && s.set(url);
                                                }
                                            } catch(e) {}
                                        });
                                        frame.open();
                                    }}
                                    className="w-full px-3 py-2 text-xs bg-saykoai-green text-white hover:bg-saykoai-green transition-colors my-4"
                                >
                                    {__('Select Image', 'saykoai')}
                                </button>
                            </div>

                            {/* Image preview */}
                            <div className="mb-3 w-full h-28 rounded border border-gray-300 dark:border-gray-700 bg-gray-100" style={imageUrl ? { backgroundImage: `url('${imageUrl}')`, backgroundSize: 'cover', backgroundPosition: 'center' } : {}} />

                            {/* Background Repeat */}
                            <div className="my-12">
                                <div className="text-xs font-medium mb-2 dark:text-[#dcdee0]">{__('Background Repeat','saykoai')}</div>
                                <div className="flex justify-between gap-1">
                                    {[
                                        { 
                                            value: 'no-repeat', 
                                            label: __('No Repeat', 'saykoai'),
                                            icon: <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><rect x="8" y="8" width="8" height="8" rx="1"/></svg>
                                        },
                                        { 
                                            value: 'repeat', 
                                            label: __('Repeat', 'saykoai'),
                                            icon: <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><rect x="2" y="2" width="6" height="6" rx="1"/><rect x="10" y="2" width="6" height="6" rx="1"/><rect x="18" y="2" width="6" height="6" rx="1"/><rect x="2" y="10" width="6" height="6" rx="1"/><rect x="10" y="10" width="6" height="6" rx="1"/><rect x="18" y="10" width="6" height="6" rx="1"/><rect x="2" y="18" width="6" height="6" rx="1"/><rect x="10" y="18" width="6" height="6" rx="1"/><rect x="18" y="18" width="6" height="6" rx="1"/></svg>
                                        },
                                        { 
                                            value: 'repeat-x', 
                                            label: __('Repeat Horizontally', 'saykoai'),
                                            icon: <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><rect x="2" y="8" width="6" height="8" rx="1"/><rect x="10" y="8" width="6" height="8" rx="1"/><rect x="18" y="8" width="6" height="8" rx="1"/></svg>
                                        },
                                        { 
                                            value: 'repeat-y', 
                                            label: __('Repeat Vertically', 'saykoai'),
                                            icon: <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><rect x="8" y="2" width="8" height="6" rx="1"/><rect x="8" y="10" width="8" height="6" rx="1"/><rect x="8" y="18" width="8" height="6" rx="1"/></svg>
                                        }
                                    ].map(opt => (
                                        <div key={opt.value} className="relative group flex-1">
                                            <button 
                                                type="button" 
                                                onClick={()=>{
                                                    setBgRepeat(opt.value);
                                                    try { if (imageSettings.repeat && wp.customize(imageSettings.repeat)) wp.customize(imageSettings.repeat).set(opt.value); } catch(e) {}
                                                }} 
                                                className={`w-full p-2 flex items-center justify-center border border-gray-300 dark:border-gray-700 rounded transition-all ${bgRepeat===opt.value?'bg-saykoai-green text-white border-saykoai-green':'hover:bg-gray-100 dark:hover:bg-gray-600'}`}
                                            >
                                                {opt.icon}
                                            </button>
                                            <div className="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-50">
                                                <div className="px-2 py-1 rounded text-xs text-white bg-gray-900 shadow-lg whitespace-nowrap text-center">
                                                    {opt.label}
                                                </div>
                                                <div className="w-2 h-2 bg-gray-900 rotate-45 mx-auto -mt-1"></div>
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            </div>

                            {/* Background Size */}
                            <div className="my-12">
                                <div className="text-xs font-medium mb-2 dark:text-[#dcdee0]">{__('Background Size','saykoai')}</div>
                                <div className="flex justify-between">
                                    {['auto','cover','contain'].map(opt => (
                                        <button key={opt} type="button" onClick={()=>{
                                            setBgSize(opt);
                                            try { if (imageSettings.size && wp.customize(imageSettings.size)) wp.customize(imageSettings.size).set(opt); } catch(e) {}
                                        }} className={`px-2 py-2 w-full text-xs ${bgSize===opt?'bg-saykoai-green text-white':'bg-gray-300 dark:text-white dark:bg-gray-700'}`}>{opt}</button>
                                    ))}
                                </div>
                            </div>

                            {/* Background Attachment */}
                            <div className="my-12">
                                <div className="text-xs font-medium mb-2 dark:text-[#dcdee0]">{__('Background Attachment','saykoai')}</div>
                                <div className="flex justify-between">
                                    {['scroll','fixed','inherit'].map(opt => (
                                        <button key={opt} type="button" onClick={()=>{
                                            setBgAttachment(opt);
                                            try { if (imageSettings.attachment && wp.customize(imageSettings.attachment)) wp.customize(imageSettings.attachment).set(opt); } catch(e) {}
                                        }} className={`px-2 py-2 text-xs w-full ${bgAttachment===opt?'bg-saykoai-green text-white':'bg-gray-300 dark:text-white dark:bg-gray-700'}`}>{opt}</button>
                                    ))}
                                </div>
                            </div>

                            {/* Image Overlay */}
                            <div className="my-12">
                                <div className="text-xs font-medium mb-2 dark:text-[#dcdee0]">{__('Image Overlay','saykoai')}</div>
                                <div className="flex justify-between">
                                    <button type="button" onClick={()=>{ setOverlayEnabled(false); try { if (imageSettings.overlay_enabled && wp.customize(imageSettings.overlay_enabled)) wp.customize(imageSettings.overlay_enabled).set(false); } catch(e) {} }} className={`px-2 py-2 text-xs w-full ${!overlayEnabled?'bg-saykoai-green text-white':'bg-gray-300 dark:text-white dark:bg-gray-700 dark:border-gray-700'}`}>{__('Disabled','saykoai')}</button>
                                    <button type="button" onClick={()=>{ setOverlayEnabled(true); try { if (imageSettings.overlay_enabled && wp.customize(imageSettings.overlay_enabled)) wp.customize(imageSettings.overlay_enabled).set(true); } catch(e) {} }} className={`px-2 py-2 text-xs w-full ${overlayEnabled?'bg-saykoai-green text-white':'bg-gray-300 dark:text-white dark:bg-gray-700 dark:border-gray-700'}`}>{__('Enabled','saykoai')}</button>
                                </div>
                            </div>

                            {/* Image Overlay Color */}
                            <div className="mb-4 flex justify-between items-center">
                                <div className="text-xs font-medium mb-2 dark:text-[#dcdee0]">{__('Image Overlay Color','saykoai')}</div>
                                <div className="flex items-start gap-2">
                                    <div className="flex-shrink-0">
                                        <GlobalColorPicker
                                            controlId={imageSettings.overlay_color || `${controlId}-overlay-temp`}
                                            value={overlayColor}
                                            onColorChange={(newColor) => {
                                                setOverlayColor(newColor);
                                                try {
                                                    if (imageSettings.overlay_color && wp.customize(imageSettings.overlay_color)) {
                                                        wp.customize(imageSettings.overlay_color).set(newColor);
                                                    }
                                                } catch(e) {}
                                            }}
                                        />
                                    </div>
                                </div>
                            </div>
 
                            {/* Background Color */}
                            <div className="mb-4 flex justify-between items-center">
                                <div className="text-xs font-medium mb-2 dark:text-[#dcdee0]">{__('Background Color','saykoai')}</div>
                                <div className="flex items-start gap-2">
                                    <div className="flex-shrink-0">
                                        <GlobalColorPicker
                                            controlId={imageSettings.background_color || `${controlId}-bg-temp`}
                                            value={backgroundColor}
                                            onColorChange={(newColor) => {
                                                setBackgroundColor(newColor);
                                                try {
                                                    if (imageSettings.background_color && wp.customize(imageSettings.background_color)) {
                                                        wp.customize(imageSettings.background_color).set(newColor);
                                                    }
                                                } catch(e) {}
                                            }}
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>
                    )}
                </div>
            )}
        </div>
    );
};

export default ColorButtonControl; 