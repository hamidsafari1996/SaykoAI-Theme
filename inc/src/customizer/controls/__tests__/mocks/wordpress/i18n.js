/**
 * Mock for @wordpress/i18n
 * Provides translation function mocks
 */

export const __ = (text, domain) => text;
export const _x = (text, context, domain) => text;
export const _n = (single, plural, number, domain) => number === 1 ? single : plural;
export const _nx = (single, plural, number, context, domain) => number === 1 ? single : plural;
export const sprintf = (format, ...args) => {
	let i = 0;
	return format.replace(/%[sdj%]/g, (match) => {
		if (match === '%%') return '%';
		if (i >= args.length) return match;
		const arg = args[i++];
		if (match === '%s') return String(arg);
		if (match === '%d') return Number(arg);
		if (match === '%j') return JSON.stringify(arg);
		return match;
	});
};

