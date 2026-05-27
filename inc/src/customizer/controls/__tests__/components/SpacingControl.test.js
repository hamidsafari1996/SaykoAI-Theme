/**
 * Tests for SpacingControl Component
 * 
 * @package SaykoAI
 */

import React from 'react';
import { render, screen, waitFor } from '@testing-library/react';
import userEvent from '@testing-library/user-event';
import SpacingControl from '../../components/SpacingControl';

describe('SpacingControl', () => {
	let mockInput;
	let mockSetting;
	let bindCallback;

	const defaultValue = {
		top: 0,
		right: 0,
		bottom: 0,
		left: 0,
		unit: 'px',
		linked: true
	};

	// Setup mocks before each test
	beforeEach(() => {
		// Create a mock hidden input element
		mockInput = document.createElement('input');
		mockInput.type = 'hidden';
		mockInput.id = '_customize-input-test-control-id';
		mockInput.value = JSON.stringify(defaultValue);
		document.body.appendChild(mockInput);

		// Setup mock WordPress customizer setting
		bindCallback = null;
		mockSetting = {
			get: jest.fn(() => mockInput.value),
			set: jest.fn((value) => {
				mockInput.value = typeof value === 'string' ? value : JSON.stringify(value);
			}),
			bind: jest.fn((callback) => {
				bindCallback = callback;
			}),
			unbind: jest.fn()
		};

		// Mock wp.customize
		global.wp = {
			customize: jest.fn((controlId) => {
				return controlId === 'test-control-id' ? mockSetting : null;
			}),
			state: jest.fn(() => ({
				set: jest.fn()
			}))
		};

		// Mock window.wp
		window.wp = global.wp;

		// Mock jQuery and ajaxurl
		window.jQuery = jest.fn((selector) => {
			if (selector === mockInput) {
				return {
					trigger: jest.fn(),
					post: jest.fn(),
					ajax: jest.fn()
				};
			}
			return {
				trigger: jest.fn(),
				post: jest.fn(),
				ajax: jest.fn()
			};
		});
		window.jQuery.post = jest.fn();
		window.jQuery.ajax = jest.fn();
		window.ajaxurl = '/wp-admin/admin-ajax.php';
	});

	afterEach(() => {
		// Clean up mock elements
		if (mockInput && mockInput.parentNode) {
			mockInput.parentNode.removeChild(mockInput);
		}
		jest.clearAllMocks();
		jest.useRealTimers();
	});

	describe('Basic Rendering', () => {
		it('renders all four input fields', () => {
			render(
				<SpacingControl
					controlId="test-control-id"
					value={defaultValue}
				/>
			);

			expect(screen.getByLabelText('Top spacing')).toBeInTheDocument();
			expect(screen.getByLabelText('Right spacing')).toBeInTheDocument();
			expect(screen.getByLabelText('Bottom spacing')).toBeInTheDocument();
			expect(screen.getByLabelText('Left spacing')).toBeInTheDocument();
		});

		it('renders with label when provided', () => {
			render(
				<SpacingControl
					controlId="test-control-id"
					value={defaultValue}
					label="Spacing"
				/>
			);

			expect(screen.getByText('Spacing')).toBeInTheDocument();
		});

		it('renders link/unlink button', () => {
			render(
				<SpacingControl
					controlId="test-control-id"
					value={defaultValue}
				/>
			);

			const linkButton = screen.getByTitle('Unlink sides');
			expect(linkButton).toBeInTheDocument();
		});

		it('renders unit selector button', () => {
			render(
				<SpacingControl
					controlId="test-control-id"
					value={defaultValue}
				/>
			);

			const unitButton = screen.getByText('px');
			expect(unitButton).toBeInTheDocument();
		});

		it('renders with custom units', () => {
			render(
				<SpacingControl
					controlId="test-control-id"
					value={defaultValue}
					units={['px', 'em', 'rem']}
				/>
			);

			const unitButton = screen.getByText('px');
			expect(unitButton).toBeInTheDocument();
		});
	});

	describe('Value Parsing', () => {
		it('initializes with default values when value is empty', () => {
			render(
				<SpacingControl
					controlId="test-control-id"
				/>
			);

			const topInput = screen.getByLabelText('Top spacing');
			const rightInput = screen.getByLabelText('Right spacing');
			const bottomInput = screen.getByLabelText('Bottom spacing');
			const leftInput = screen.getByLabelText('Left spacing');

			expect(topInput).toHaveValue(0);
			expect(rightInput).toHaveValue(0);
			expect(bottomInput).toHaveValue(0);
			expect(leftInput).toHaveValue(0);
		});

		it('parses JSON string value correctly', () => {
			const testValue = {
				top: 10,
				right: 20,
				bottom: 30,
				left: 40,
				unit: 'em',
				linked: false
			};

			render(
				<SpacingControl
					controlId="test-control-id"
					value={JSON.stringify(testValue)}
					responsive={false}
				/>
			);

			expect(screen.getByLabelText('Top spacing')).toHaveValue(10);
			expect(screen.getByLabelText('Right spacing')).toHaveValue(20);
			expect(screen.getByLabelText('Bottom spacing')).toHaveValue(30);
			expect(screen.getByLabelText('Left spacing')).toHaveValue(40);
		});

		it('parses object value correctly', () => {
			const testValue = {
				top: 15,
				right: 25,
				bottom: 35,
				left: 45,
				unit: 'rem',
				linked: false
			};

			render(
				<SpacingControl
					controlId="test-control-id"
					value={testValue}
					responsive={false}
				/>
			);

			expect(screen.getByLabelText('Top spacing')).toHaveValue(15);
			expect(screen.getByLabelText('Right spacing')).toHaveValue(25);
			expect(screen.getByLabelText('Bottom spacing')).toHaveValue(35);
			expect(screen.getByLabelText('Left spacing')).toHaveValue(45);
		});

		it('handles responsive values correctly', async () => {
			const responsiveValue = {
				_is_responsive: true,
				desktop: {
					top: 10,
					right: 20,
					bottom: 30,
					left: 40,
					unit: 'px',
					linked: false
				},
				tablet: {
					top: 5,
					right: 10,
					bottom: 15,
					left: 20,
					unit: 'px',
					linked: true
				},
				mobile: {
					top: 2,
					right: 4,
					bottom: 6,
					left: 8,
					unit: 'px',
					linked: true
				}
			};

			render(
				<SpacingControl
					controlId="test-control-id"
					value={responsiveValue}
					responsive={true}
				/>
			);

			// Should show desktop values by default (wait for ResponsiveControl to parse)
			await waitFor(() => {
				expect(screen.getByLabelText('Top spacing')).toHaveValue(10);
				expect(screen.getByLabelText('Right spacing')).toHaveValue(20);
			}, { timeout: 1000 });
		});

		it('handles invalid JSON gracefully', () => {
			const consoleSpy = jest.spyOn(console, 'error').mockImplementation(() => {});

			render(
				<SpacingControl
					controlId="test-control-id"
					value="invalid-json{{{"
				/>
			);

			// Should fall back to defaults
			expect(screen.getByLabelText('Top spacing')).toHaveValue(0);
			expect(screen.getByLabelText('Right spacing')).toHaveValue(0);

			consoleSpy.mockRestore();
		});

		it('handles null and undefined values', () => {
			render(
				<SpacingControl
					controlId="test-control-id"
					value={null}
				/>
			);

			expect(screen.getByLabelText('Top spacing')).toHaveValue(0);
		});

		it('handles partial values and fills defaults', () => {
			const partialValue = {
				top: 10,
				unit: 'em'
			};

			render(
				<SpacingControl
					controlId="test-control-id"
					value={partialValue}
					responsive={false}
				/>
			);

			expect(screen.getByLabelText('Top spacing')).toHaveValue(10);
			expect(screen.getByLabelText('Right spacing')).toHaveValue(0);
			expect(screen.getByLabelText('Bottom spacing')).toHaveValue(0);
			expect(screen.getByLabelText('Left spacing')).toHaveValue(0);
		});
	});

	describe('Input Handling', () => {
		it('updates top input value', async () => {
			const user = userEvent.setup();
			
			render(
				<SpacingControl
					controlId="test-control-id"
					value={defaultValue}
				/>
			);

			const topInput = screen.getByLabelText('Top spacing');
			await user.clear(topInput);
			await user.type(topInput, '15');

			expect(topInput).toHaveValue(15);
		});

		it('updates right input value', async () => {
			const user = userEvent.setup();
			
			render(
				<SpacingControl
					controlId="test-control-id"
					value={defaultValue}
				/>
			);

			const rightInput = screen.getByLabelText('Right spacing');
			await user.clear(rightInput);
			await user.type(rightInput, '25');

			expect(rightInput).toHaveValue(25);
		});

		it('updates bottom input value', async () => {
			const user = userEvent.setup();
			
			render(
				<SpacingControl
					controlId="test-control-id"
					value={defaultValue}
				/>
			);

			const bottomInput = screen.getByLabelText('Bottom spacing');
			await user.clear(bottomInput);
			await user.type(bottomInput, '35');

			expect(bottomInput).toHaveValue(35);
		});

		it('updates left input value', async () => {
			const user = userEvent.setup();
			
			render(
				<SpacingControl
					controlId="test-control-id"
					value={defaultValue}
				/>
			);

			const leftInput = screen.getByLabelText('Left spacing');
			await user.clear(leftInput);
			await user.type(leftInput, '45');

			expect(leftInput).toHaveValue(45);
		});

		it('handles decimal values', async () => {
			const user = userEvent.setup();
			
			render(
				<SpacingControl
					controlId="test-control-id"
					value={defaultValue}
				/>
			);

			const topInput = screen.getByLabelText('Top spacing');
			await user.clear(topInput);
			await user.type(topInput, '15.5');

			expect(topInput).toHaveValue(15.5);
		});

		it('prevents negative values', async () => {
			const user = userEvent.setup();
			
			render(
				<SpacingControl
					controlId="test-control-id"
					value={defaultValue}
				/>
			);

			const topInput = screen.getByLabelText('Top spacing');
			await user.clear(topInput);
			await user.type(topInput, '-10');
			await user.tab(); // Trigger blur

			// Should reset to 0 or the minimum value
			await waitFor(() => {
				expect(parseFloat(topInput.value) || 0).toBeGreaterThanOrEqual(0);
			});
		});

		it('handles empty input and resets to 0 on blur', async () => {
			const user = userEvent.setup();
			
			render(
				<SpacingControl
					controlId="test-control-id"
					value={{ ...defaultValue, top: 10 }}
				/>
			);

			const topInput = screen.getByLabelText('Top spacing');
			await user.clear(topInput);
			expect(topInput.value).toBe('');
			
			await user.tab(); // Trigger blur

			await waitFor(() => {
				expect(topInput).toHaveValue(0);
			});
		});

		it('handles Enter key to blur input', async () => {
			const user = userEvent.setup();
			
			render(
				<SpacingControl
					controlId="test-control-id"
					value={defaultValue}
				/>
			);

			const topInput = screen.getByLabelText('Top spacing');
			await user.clear(topInput);
			await user.type(topInput, '20');
			await user.keyboard('{Enter}');

			// Input should blur (value should be validated)
			await waitFor(() => {
				expect(topInput).toHaveValue(20);
			});
		});
	});

	describe('Linked Mode', () => {
		it('updates all sides when linked and one side changes', async () => {
			const user = userEvent.setup();
			
			render(
				<SpacingControl
					controlId="test-control-id"
					value={defaultValue}
				/>
			);

			const topInput = screen.getByLabelText('Top spacing');
			const rightInput = screen.getByLabelText('Right spacing');
			const bottomInput = screen.getByLabelText('Bottom spacing');
			const leftInput = screen.getByLabelText('Left spacing');

			await user.clear(topInput);
			await user.type(topInput, '20');
			await user.tab();

			await waitFor(() => {
				expect(rightInput).toHaveValue(20);
				expect(bottomInput).toHaveValue(20);
				expect(leftInput).toHaveValue(20);
			});
		});

		it('toggles linked state when link button is clicked', async () => {
			const user = userEvent.setup();
			
			render(
				<SpacingControl
					controlId="test-control-id"
					value={defaultValue}
				/>
			);

			const linkButton = screen.getByTitle('Unlink sides');
			await user.click(linkButton);

			// Button title should change
			await waitFor(() => {
				expect(screen.getByTitle('Link sides')).toBeInTheDocument();
			});
		});

		it('allows independent values when unlinked', async () => {
			const user = userEvent.setup();
			
			render(
				<SpacingControl
					controlId="test-control-id"
					value={{ ...defaultValue, linked: false }}
					responsive={false}
				/>
			);

			const topInput = screen.getByLabelText('Top spacing');
			const rightInput = screen.getByLabelText('Right spacing');

			await user.clear(topInput);
			await user.type(topInput, '10');
			await user.tab();

			await user.clear(rightInput);
			await user.type(rightInput, '20');
			await user.tab();

			await waitFor(() => {
				expect(topInput).toHaveValue(10);
				expect(rightInput).toHaveValue(20);
			});
		});

		it('syncs all sides to top value when linking is enabled', async () => {
			const user = userEvent.setup();
			
			render(
				<SpacingControl
					controlId="test-control-id"
					value={{
						top: 10,
						right: 20,
						bottom: 30,
						left: 40,
						unit: 'px',
						linked: false
					}}
					responsive={false}
				/>
			);

			const linkButton = screen.getByTitle('Link sides');
			await user.click(linkButton);

			await waitFor(() => {
				const rightInput = screen.getByLabelText('Right spacing');
				const bottomInput = screen.getByLabelText('Bottom spacing');
				const leftInput = screen.getByLabelText('Left spacing');
				
				expect(rightInput).toHaveValue(10);
				expect(bottomInput).toHaveValue(10);
				expect(leftInput).toHaveValue(10);
			});
		});
	});

	describe('Unit Selection', () => {
		it('displays current unit', () => {
			render(
				<SpacingControl
					controlId="test-control-id"
					value={{ ...defaultValue, unit: 'em' }}
					responsive={false}
				/>
			);

			expect(screen.getByText('em')).toBeInTheDocument();
		});

		it('opens unit menu when unit button is clicked', async () => {
			const user = userEvent.setup();
			
			render(
				<SpacingControl
					controlId="test-control-id"
					value={defaultValue}
					units={['px', 'em', 'rem']}
				/>
			);

			const unitButton = screen.getByText('px');
			await user.click(unitButton);

			await waitFor(() => {
				expect(screen.getByText('em')).toBeInTheDocument();
				expect(screen.getByText('rem')).toBeInTheDocument();
			});
		});

		it('changes unit when unit option is clicked', async () => {
			const user = userEvent.setup();
			
			render(
				<SpacingControl
					controlId="test-control-id"
					value={defaultValue}
					units={['px', 'em', 'rem']}
				/>
			);

			const unitButton = screen.getByText('px');
			await user.click(unitButton);

			const emOption = screen.getByText('em');
			await user.click(emOption);

			await waitFor(() => {
				expect(screen.getByText('em')).toBeInTheDocument();
			});
		});

		it('closes unit menu when clicking outside', async () => {
			const user = userEvent.setup();
			
			render(
				<SpacingControl
					controlId="test-control-id"
					value={defaultValue}
					units={['px', 'em', 'rem']}
				/>
			);

			const unitButton = screen.getByText('px');
			await user.click(unitButton);

			await waitFor(() => {
				expect(screen.getByText('em')).toBeInTheDocument();
			});

			// Click outside
			await user.click(document.body);

			await waitFor(() => {
				// Menu should close (em should not be visible as a clickable option)
				const emOptions = screen.queryAllByText('em');
				expect(emOptions.length).toBeLessThanOrEqual(1); // Only the button, not the menu
			});
		});
	});

	describe('WordPress Customizer Integration', () => {
		it('updates hidden input when value changes', async () => {
			const user = userEvent.setup();
			
			render(
				<SpacingControl
					controlId="test-control-id"
					value={defaultValue}
					responsive={false}
				/>
			);

			const topInput = screen.getByLabelText('Top spacing');
			await user.clear(topInput);
			await user.type(topInput, '15');
			await user.tab();

			await waitFor(() => {
				const updatedValue = JSON.parse(mockInput.value);
				expect(updatedValue.top).toBe(15);
			}, { timeout: 500 });
		});

		it('dispatches change event on hidden input', async () => {
			const user = userEvent.setup();
			const dispatchEventSpy = jest.spyOn(mockInput, 'dispatchEvent');
			
			render(
				<SpacingControl
					controlId="test-control-id"
					value={defaultValue}
				/>
			);

			const topInput = screen.getByLabelText('Top spacing');
			await user.clear(topInput);
			await user.type(topInput, '15');
			await user.tab();

			await waitFor(() => {
				expect(dispatchEventSpy).toHaveBeenCalled();
			}, { timeout: 500 });

			dispatchEventSpy.mockRestore();
		});

		it('updates WordPress customizer setting', async () => {
			const user = userEvent.setup();
			
			render(
				<SpacingControl
					controlId="test-control-id"
					value={defaultValue}
				/>
			);

			const topInput = screen.getByLabelText('Top spacing');
			await user.clear(topInput);
			await user.type(topInput, '15');
			await user.tab();

			await waitFor(() => {
				expect(mockSetting.set).toHaveBeenCalled();
			}, { timeout: 500 });
		});

		it('handles missing wp.customize gracefully', async () => {
			const user = userEvent.setup();
			delete window.wp;
			
			render(
				<SpacingControl
					controlId="test-control-id"
					value={defaultValue}
				/>
			);

			const topInput = screen.getByLabelText('Top spacing');
			
			// Should not throw error
			await expect(user.clear(topInput)).resolves.not.toThrow();
		});

		it('handles missing hidden input gracefully', async () => {
			const user = userEvent.setup();
			
			// Remove the mock input
			if (mockInput.parentNode) {
				mockInput.parentNode.removeChild(mockInput);
			}

			render(
				<SpacingControl
					controlId="test-control-id"
					value={defaultValue}
				/>
			);

			const topInput = screen.getByLabelText('Top spacing');
			
			// Should not throw error
			await expect(user.clear(topInput)).resolves.not.toThrow();
		});
	});

	describe('Responsive Mode', () => {
		it('renders in responsive mode when enabled', () => {
			render(
				<SpacingControl
					controlId="test-control-id"
					value={defaultValue}
					responsive={true}
					label="Spacing"
				/>
			);

			// Should still render inputs
			expect(screen.getByLabelText('Top spacing')).toBeInTheDocument();
		});

		it('renders in non-responsive mode when disabled', () => {
			render(
				<SpacingControl
					controlId="test-control-id"
					value={defaultValue}
					responsive={false}
				/>
			);

			expect(screen.getByLabelText('Top spacing')).toBeInTheDocument();
		});

		it('handles responsive value structure', async () => {
			const responsiveValue = {
				_is_responsive: true,
				desktop: {
					top: 10,
					right: 20,
					bottom: 30,
					left: 40,
					unit: 'px',
					linked: false
				}
			};

			render(
				<SpacingControl
					controlId="test-control-id"
					value={responsiveValue}
					responsive={true}
				/>
			);

			// Wait for ResponsiveControl to parse and pass the desktop value
			await waitFor(() => {
				expect(screen.getByLabelText('Top spacing')).toHaveValue(10);
				expect(screen.getByLabelText('Right spacing')).toHaveValue(20);
			}, { timeout: 1000 });
		});
	});

	describe('Edge Cases', () => {
		it('handles string numeric values', () => {
			const stringValue = {
				top: '10',
				right: '20',
				bottom: '30',
				left: '40',
				unit: 'px',
				linked: true
			};

			render(
				<SpacingControl
					controlId="test-control-id"
					value={stringValue}
					responsive={false}
				/>
			);

			expect(screen.getByLabelText('Top spacing')).toHaveValue(10);
			expect(screen.getByLabelText('Right spacing')).toHaveValue(20);
		});

		it('handles NaN values gracefully', () => {
			const nanValue = {
				top: NaN,
				right: NaN,
				bottom: NaN,
				left: NaN,
				unit: 'px',
				linked: true
			};

			render(
				<SpacingControl
					controlId="test-control-id"
					value={nanValue}
				/>
			);

			// Should default to 0
			expect(screen.getByLabelText('Top spacing')).toHaveValue(0);
		});

		it('handles very large numbers', async () => {
			const user = userEvent.setup();
			
			render(
				<SpacingControl
					controlId="test-control-id"
					value={defaultValue}
				/>
			);

			const topInput = screen.getByLabelText('Top spacing');
			await user.clear(topInput);
			await user.type(topInput, '999999');
			await user.tab();

			await waitFor(() => {
				expect(topInput).toHaveValue(999999);
			});
		});

		it('handles zero values correctly', () => {
			render(
				<SpacingControl
					controlId="test-control-id"
					value={{
						top: 0,
						right: 0,
						bottom: 0,
						left: 0,
						unit: 'px',
						linked: true
					}}
				/>
			);

			expect(screen.getByLabelText('Top spacing')).toHaveValue(0);
			expect(screen.getByLabelText('Right spacing')).toHaveValue(0);
		});

		it('handles missing unit property', () => {
			const valueWithoutUnit = {
				top: 10,
				right: 20,
				bottom: 30,
				left: 40,
				linked: true
			};

			render(
				<SpacingControl
					controlId="test-control-id"
					value={valueWithoutUnit}
				/>
			);

			// Should default to 'px'
			expect(screen.getByText('px')).toBeInTheDocument();
		});

		it('handles missing linked property', () => {
			const valueWithoutLinked = {
				top: 10,
				right: 20,
				bottom: 30,
				left: 40,
				unit: 'px'
			};

			render(
				<SpacingControl
					controlId="test-control-id"
					value={valueWithoutLinked}
				/>
			);

			// Should default to linked=true
			expect(screen.getByTitle('Unlink sides')).toBeInTheDocument();
		});
	});

	describe('Value Updates', () => {
		it('updates when initialValue prop changes', () => {
			const { rerender } = render(
				<SpacingControl
					controlId="test-control-id"
					value={defaultValue}
					responsive={false}
				/>
			);

			expect(screen.getByLabelText('Top spacing')).toHaveValue(0);

			const newValue = {
				top: 50,
				right: 60,
				bottom: 70,
				left: 80,
				unit: 'em',
				linked: false
			};

			rerender(
				<SpacingControl
					controlId="test-control-id"
					value={newValue}
					responsive={false}
				/>
			);

			expect(screen.getByLabelText('Top spacing')).toHaveValue(50);
			expect(screen.getByLabelText('Right spacing')).toHaveValue(60);
		});

		it('preserves values when switching between linked and unlinked', async () => {
			const user = userEvent.setup();
			
			render(
				<SpacingControl
					controlId="test-control-id"
					value={{
						top: 10,
						right: 20,
						bottom: 30,
						left: 40,
						unit: 'px',
						linked: false
					}}
					responsive={false}
				/>
			);

			const linkButton = screen.getByTitle('Link sides');
			await user.click(linkButton);

			// All should sync to top value (10)
			await waitFor(() => {
				expect(screen.getByLabelText('Right spacing')).toHaveValue(10);
			});
		});
	});
});

