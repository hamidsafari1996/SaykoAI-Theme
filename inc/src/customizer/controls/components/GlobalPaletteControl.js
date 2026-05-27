/**
 * Global Palette React Control
 * Renders 8 compact color pickers with simplified interaction
 */
import { useEffect, useRef, useState } from '@wordpress/element';
import GlobalColorPicker from './GlobalColorPicker';

const GlobalPaletteControl = ({ payload }) => {
    const ids = payload.settingIds || [];
    const initialValues = payload.values || [];
    const [values, setValues] = useState(initialValues);

    // Sync from WP Customizer
    useEffect(() => {
        if (!window.wp || !window.wp.customize) return;
        const unsubs = ids.map((sid, idx) => {
            const setting = window.wp.customize(sid);
            if (!setting) return null;
            return setting.bind((newVal) => {
                setValues((prev) => {
                    const next = prev.slice();
                    next[idx] = newVal;
                    return next;
                });
            });
        });
        return () => {
            // WordPress customize API auto-unbinds when control unmounted
        };
    }, [ids.join('|')]);

    return (
        <div className="flex items-center gap-2 flex-wrap justify-between" style={{minHeight: '34px'}}>
            {ids.map((sid, index) => (
                <div key={sid} style={{ width: 28 }}>
                    <GlobalColorPicker
                        controlId={sid}
                        value={values[index] || '#3B82F6'}
                        onColorChange={(newColor) => {
                            setValues((prev) => {
                                const next = prev.slice();
                                next[index] = newColor;
                                return next;
                            });
                        }}
                    />
                </div>
            ))}
        </div>
    );
};

export default GlobalPaletteControl;