/**
 * Font Family Picker Component
 *
 * A dedicated full-page view for selecting a font family, with search
 * and a back button to return to Font Settings.
 *
 * @package SaykoAI
 */

import { useState, useEffect } from '@wordpress/element';
import { __ } from '@wordpress/i18n';

/**
 * Font Family Picker
 *
 * @param {Object}   props
 * @param {Object}   props.fontFamilies    All available fonts { value: label }
 * @param {string}   props.selectedFont    Currently selected font family
 * @param {Function} props.onSelect        Called when a font is selected
 * @param {Function} props.onBack          Called when Back is clicked
 */
const FontFamilyPicker = ({ fontFamilies = {}, selectedFont = '', onSelect, onBack }) => {
    const [searchTerm, setSearchTerm] = useState('');
    const [filteredFonts, setFilteredFonts] = useState(fontFamilies);

    // Sync when fontFamilies prop changes
    useEffect(() => {
        setFilteredFonts(fontFamilies);
    }, [fontFamilies]);

    // Filter fonts based on search
    useEffect(() => {
        const term = (searchTerm || '').trim().toLowerCase();

        if (!term) {
            setFilteredFonts(fontFamilies);
            return;
        }

        const entries = Object.entries(fontFamilies);
        const matched = entries.filter(([value, label]) => {
            const valueText = (value || '').toString().toLowerCase();
            const labelText = (label || '').toString().toLowerCase();
            return valueText.includes(term) || labelText.includes(term);
        });

        // Keep selected font in list if it doesn't match
        if (selectedFont && !matched.find(([value]) => value === selectedFont)) {
            const existing = entries.find(([value]) => value === selectedFont);
            if (existing) {
                matched.unshift(existing);
            }
        }

        // Keep System Default at top
        const idx = matched.findIndex(([value]) => value === 'System Default');
        if (idx > 0) {
            const [entry] = matched.splice(idx, 1);
            matched.unshift(entry);
        }

        setFilteredFonts(Object.fromEntries(matched));
    }, [searchTerm, fontFamilies, selectedFont]);

    const handleSelect = (value) => {
        onSelect(value);
        onBack();
    };

    return (
        <div className="saykoai-font-family-picker flex flex-col min-h-[260px]">
            {/* Header with Back button */}
            <div className="flex items-center gap-3 px-1 py-3 border-b border-gray-200 dark:border-[#7e7f82] flex-shrink-0">
                <button
                    type="button"
                    onClick={onBack}
                    className="flex items-center gap-1 text-sm font-medium text-gray-700 dark:text-[#dcdee0] hover:text-gray-900 dark:hover:text-white transition-colors"
                    aria-label={__('Back to Font Settings', 'saykoai')}
                >
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" className="flex-shrink-0">
                        <path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/>
                    </svg>
                    {__('Back', 'saykoai')}
                </button>
                <span className="text-sm font-medium text-gray-900 dark:text-[#dcdee0]">
                    {__('Choose Font', 'saykoai')}
                </span>
            </div>

            {/* Search */}
            <div className="px-1 py-3 flex-shrink-0">
                <input
                    type="text"
                    value={searchTerm}
                    onChange={(e) => setSearchTerm(e.target.value)}
                    placeholder={__('Search fonts…', 'saykoai')}
                    className="w-full px-3 py-2 text-sm border-[1px] border-gray-200 dark:border-[#7e7f82] bg-white dark:bg-[#4d4e51] text-gray-700 dark:text-gray-300 focus:outline-none focus:ring-1 focus:ring-[#66c71c]"
                    autoFocus
                />
            </div>

            {/* Font list */}
            <div className="flex-1 overflow-y-auto min-h-[120px] max-h-[280px] -mx-1">
                {Object.entries(filteredFonts).map(([value, label]) => (
                    <button
                        key={value}
                        type="button"
                        onClick={() => handleSelect(value)}
                        className={`w-full px-4 py-3 text-left text-sm hover:bg-gray-100 dark:hover:bg-[#4d4e51] transition-colors dark:text-white ${selectedFont === value ? 'bg-gray-100 dark:bg-[#4d4e51] font-medium' : ''}`}
                        style={{ fontFamily: value !== 'System Default' ? `"${value}", sans-serif` : 'inherit' }}
                    >
                        {label}
                    </button>
                ))}
                {Object.keys(filteredFonts).length === 0 && (
                    <div className="px-4 py-12 text-sm text-gray-500 dark:text-[#9ca3af] text-center">
                        {__('No fonts match your search.', 'saykoai')}
                    </div>
                )}
            </div>
        </div>
    );
};

export default FontFamilyPicker;
