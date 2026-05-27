import { useEffect, useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';

const BackgroundControl = ({ label, description, colorId, gradientId, imageId, modeId, valueColor, valueGradient, valueImage, valueMode }) => {
    const [mode, setMode] = useState(valueMode || 'color');
    const [color, setColor] = useState(valueColor || '#ffffff');
    const [gradient, setGradient] = useState(valueGradient || '');
    const [image, setImage] = useState(valueImage || '');

    // Sync to Customizer settings
    useEffect(() => {
        if (window.wp && window.wp.customize) {
            const setIf = (id, val) => { try { const s = wp.customize(id); s && s.set(val); } catch(e) {} };
            setIf(modeId, mode);
            if (mode === 'color') setIf(colorId, color);
            if (mode === 'gradient') setIf(gradientId, gradient);
            if (mode === 'image') setIf(imageId, image);
        }
    }, [mode, color, gradient, image]);

    const openMedia = () => {
        if (!window.wp || !wp.media) return;
        const frame = wp.media({ title: __('Select Background Image', 'saykoai'), button: { text: __('Use image', 'saykoai') }, multiple: false });
        frame.on('select', () => {
            const attachment = frame.state().get('selection').first().toJSON();
            setImage(attachment.url);
        });
        frame.open();
    };

    return (
        <div className="saykoai-react-background-control w-full mb-4">
            {label && <div className="text-sm font-medium dark:text-[#dcdee0] mb-2">{label}</div>}
            <div className="flex gap-2 mb-3">
                <button type="button" className={`px-2 py-1 text-xs rounded border ${mode==='color'?'border-blue-500 text-blue-600':'border-gray-300 dark:border-gray-700'}`} onClick={() => setMode('color')}>{__('Color','saykoai')}</button>
                <button type="button" className={`px-2 py-1 text-xs rounded border ${mode==='gradient'?'border-blue-500 text-blue-600':'border-gray-300 dark:border-gray-700'}`} onClick={() => setMode('gradient')}>{__('Gradient','saykoai')}</button>
                <button type="button" className={`px-2 py-1 text-xs rounded border ${mode==='image'?'border-blue-500 text-blue-600':'border-gray-300 dark:border-gray-700'}`} onClick={() => setMode('image')}>{__('Image','saykoai')}</button>
            </div>

            {mode === 'color' && (
                <div className="flex items-center gap-3">
                    <input
                        className="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded font-mono text-[10px]"
                        value={color}
                        onChange={(e)=>setColor(e.target.value)}
                        placeholder="#ffffff"
                    />
                </div>
            )}

            {mode === 'gradient' && (
                <div>
                    <input
                        className="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded font-mono text-[10px] mb-2"
                        value={gradient}
                        onChange={(e)=>setGradient(e.target.value)}
                        placeholder="linear-gradient(135deg, #667eea 0%, #764ba2 100%)"
                    />
                    <div className="text-[11px] text-gray-500">{__('Tip: Paste a CSS gradient or use presets if available.', 'saykoai')}</div>
                </div>
            )}

            {mode === 'image' && (
                <div className="flex items-center gap-3">
                    <button type="button" className="px-3 py-2 text-xs rounded border border-gray-300 dark:border-gray-700" onClick={openMedia}>{__('Select Image', 'saykoai')}</button>
                    {image && <span className="text-xs truncate max-w-[200px]" title={image}>{image}</span>}
                </div>
            )}
        </div>
    );
};

export default BackgroundControl;


