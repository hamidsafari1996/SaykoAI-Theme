/**
 * Jest setup file for React Testing Library
 * This file runs before each test file
 */

// Import jest-dom matchers
import '@testing-library/jest-dom';

// Mock WordPress customizer API
global.wp = {
	customize: {
		bind: jest.fn((event, callback) => {
			if (typeof callback === 'function') {
				callback();
			}
		}),
		get: jest.fn(() => ({
			bind: jest.fn()
		}))
	},
	apiRequest: {
		use: jest.fn(),
		createNonceMiddleware: jest.fn(),
		createRootURLMiddleware: jest.fn(),
		createPreloadingMiddleware: jest.fn()
	}
};

// Store the original getElementById
const originalGetElementById = document.getElementById.bind(document);

// Mock getElementById to check for real elements first, then return mock
global.document.getElementById = jest.fn((id) => {
	// First check if a real element exists in the DOM
	const realElement = originalGetElementById(id);
	if (realElement) {
		return realElement;
	}
	// If not found, return a mock object
	return {
		id,
		value: '',
		dispatchEvent: jest.fn(),
		addEventListener: jest.fn(),
		removeEventListener: jest.fn()
	};
});

// Store the original querySelector
const originalQuerySelector = document.querySelector.bind(document);
global.document.querySelector = jest.fn((selector) => {
	const realElement = originalQuerySelector(selector);
	return realElement || null;
});

// Store the original querySelectorAll
const originalQuerySelectorAll = document.querySelectorAll.bind(document);
global.document.querySelectorAll = jest.fn((selector) => {
	const realElements = originalQuerySelectorAll(selector);
	return realElements.length > 0 ? realElements : [];
});

// Mock window.location
delete window.location;
window.location = { href: 'http://localhost' };

// Mock Event constructor - use real Event if available, otherwise create mock
if (typeof Event !== 'undefined' && typeof window.Event !== 'undefined') {
	// Use real Event constructor
	global.Event = window.Event;
} else {
	// Create a mock Event that can be dispatched
	global.Event = class MockEvent {
		constructor(type, options = {}) {
			this.type = type;
			this.bubbles = options.bubbles || false;
			this.cancelable = options.cancelable || false;
			this.preventDefault = jest.fn();
			this.stopPropagation = jest.fn();
		}
	};
}

