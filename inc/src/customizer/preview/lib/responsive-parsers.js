/**
 * Parse responsive customizer values (SliderControl shapes, plain numbers, etc.)
 *
 * @package SaykoAI
 */

/**
 * @param {*} raw
 * @param {string} [fallbackUnit='px']
 * @returns {number}
 */
export function extractResponsiveValue(raw, fallbackUnit = 'px') {
    if (raw == null) {
        return NaN;
    }
    if (typeof raw === 'number' && !isNaN(raw)) {
        return raw;
    }
    if (typeof raw === 'object') {
        if (raw.values && typeof raw.values === 'object') {
            const unit = raw.unit || fallbackUnit;
            if (unit && raw.values[unit] != null) {
                return parseFloat(raw.values[unit]);
            }
            for (const k of ['px', 'vw', 'vh', '%', 'em', 'rem', 'pt']) {
                if (raw.values[k] != null) {
                    return parseFloat(raw.values[k]);
                }
            }
            const first = Object.values(raw.values).find((v) => !isNaN(parseFloat(v)));
            return first != null ? parseFloat(first) : NaN;
        }
        return parseFloat(raw.value ?? raw.val ?? raw.v ?? raw);
    }
    return parseFloat(raw);
}

/**
 * @param {*} raw
 * @param {string} [fallback='px']
 * @returns {string}
 */
export function extractResponsiveUnit(raw, fallback = 'px') {
    if (raw && typeof raw === 'object' && raw.unit) {
        return raw.unit;
    }
    return fallback;
}
