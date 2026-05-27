/**
 * Jest configuration for SaykoAI Theme
 */

const path = require('path');

module.exports = {
	// Test environment
	testEnvironment: 'jsdom',

	// Root directory for tests (current theme directory)
	rootDir: __dirname,

	// Test file patterns - only in inc/src/customizer/controls/__tests__
	testMatch: [
		'<rootDir>/inc/src/**/__tests__/**/*.test.js',
		'<rootDir>/inc/src/**/__tests__/**/*.test.jsx'
	],

	// Ignore patterns to avoid running tests from other projects
	testPathIgnorePatterns: [
		'/node_modules/',
		'/build/',
		'/inc/build/',
		'^.*/Desktop/',
		'^.*/AppData/',
		'^.*\\.cursor/',
		'^.*\\.trae/',
		'^.*\\.vscode/',
		'^.*/Desktop/APP/',
	],
	
	// Only look for tests in the project directory
	roots: ['<rootDir>'],

	// Transform files
	transform: {
		'^.+\\.(js|jsx)$': 'babel-jest'
	},

	// Module file extensions
	moduleFileExtensions: ['js', 'jsx', 'json'],

	// Setup files
	setupFilesAfterEnv: ['<rootDir>/inc/src/customizer/controls/__tests__/setup.js'],

	// Module name mapping for WordPress packages
	moduleNameMapper: {
		'^@wordpress/(.*)$': '<rootDir>/inc/src/customizer/controls/__tests__/mocks/wordpress/$1.js',
		'^react$': '<rootDir>/node_modules/react',
		'^react-dom$': '<rootDir>/node_modules/react-dom',
		'\\.(css|scss|sass)$': 'identity-obj-proxy'
	},

	// Coverage configuration
	collectCoverageFrom: [
		'inc/src/**/*.{js,jsx}',
		'!inc/src/**/*.test.{js,jsx}',
		'!inc/build/**',
		'!**/node_modules/**'
	],

	// Coverage thresholds (optional - can be adjusted)
	coverageThreshold: {
		global: {
			branches: 0,
			functions: 0,
			lines: 0,
			statements: 0
		}
	},

	// Clear mocks between tests
	clearMocks: true,

	// Restore mocks after each test
	restoreMocks: true
};

