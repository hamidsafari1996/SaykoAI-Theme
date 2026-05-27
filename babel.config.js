/**
 * Babel configuration for Jest and build process
 * Jest will use this configuration
 */

module.exports = {
	presets: [
		'@babel/preset-env',
		['@babel/preset-react', { runtime: 'automatic' }]
	]
};

