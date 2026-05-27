/**
 * Tests for SvgRadioButtonControl Component
 * 
 * @package SaykoAI
 */

import React from 'react';
import { render, screen, waitFor } from '@testing-library/react';
import userEvent from '@testing-library/user-event';
import SvgRadioButtonControl from '../../components/SvgRadioButtonControl';

describe('SvgRadioButtonControl', () => {
	let mockInput;
	let mockSetting;
	let bindCallback;

	const defaultOptions = [
		{
			value: 'option1',
			label: 'Option 1',
			svg: '<svg width="24" height="24" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/></svg>',
			tooltip: 'First option'
		},
		{
			value: 'option2',
			label: 'Option 2',
			svg: '<svg width="24" height="24" viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20"/></svg>',
			tooltip: 'Second option'
		},
		{
			value: 'option3',
			label: 'Option 3',
			svg: '<svg width="24" height="24" viewBox="0 0 24 24"><path d="M12 2L2 7v10l10 5 10-5V7z"/></svg>'
		}
	];

	const defaultValue = { selected: '' };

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
			customize: jest.fn((controlId, callback) => {
				if (controlId === 'test-control-id' && callback) {
					callback(mockSetting);
				}
				return controlId === 'test-control-id' ? mockSetting : null;
			})
		};

		// Mock window.wp
		window.wp = global.wp;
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
		it('renders with label', () => {
			render(
				<SvgRadioButtonControl
					controlId="test-control-id"
					options={defaultOptions}
					default={defaultValue}
					label="Select Option"
				/>
			);

			expect(screen.getByText('Select Option')).toBeInTheDocument();
		});

		it('renders all options', () => {
			render(
				<SvgRadioButtonControl
					controlId="test-control-id"
					options={defaultOptions}
					default={defaultValue}
				/>
			);

			expect(screen.getByText('Option 1')).toBeInTheDocument();
			expect(screen.getByText('Option 2')).toBeInTheDocument();
			expect(screen.getByText('Option 3')).toBeInTheDocument();
		});

		it('renders options without labels', () => {
			const optionsWithoutLabels = [
				{
					value: 'option1',
					svg: '<svg width="24" height="24"><circle cx="12" cy="12" r="10"/></svg>'
				}
			];

			render(
				<SvgRadioButtonControl
					controlId="test-control-id"
					options={optionsWithoutLabels}
					default={defaultValue}
				/>
			);

			// Should still render the option button
			const button = screen.getByTitle('option1');
			expect(button).toBeInTheDocument();
		});

		it('renders SVG content', () => {
			const { container } = render(
				<SvgRadioButtonControl
					controlId="test-control-id"
					options={defaultOptions}
					default={defaultValue}
				/>
			);

			// Check that SVG elements are rendered
			const svgs = container.querySelectorAll('svg');
			expect(svgs.length).toBeGreaterThan(0);
		});

		it('renders without label', () => {
			render(
				<SvgRadioButtonControl
					controlId="test-control-id"
					options={defaultOptions}
					default={defaultValue}
				/>
			);

			// Component should still render
			expect(screen.getByText('Option 1')).toBeInTheDocument();
		});
	});

	describe('Option Selection', () => {
		it('selects an option when clicked', async () => {
			const user = userEvent.setup();
			
			render(
				<SvgRadioButtonControl
					controlId="test-control-id"
					options={defaultOptions}
					default={defaultValue}
				/>
			);

			const option2Button = screen.getByTitle('Second option');
			
			// Initially no option should be selected (empty string)
			expect(option2Button).not.toHaveClass('bg-saykoai-green');

			// Click option 2
			await user.click(option2Button);

			// Wait for debounced update
			await waitFor(() => {
				expect(option2Button).toHaveClass('bg-saykoai-green');
			}, { timeout: 200 });
		});

		it('deselects previous option when selecting a new one', async () => {
			const user = userEvent.setup();
			
			render(
				<SvgRadioButtonControl
					controlId="test-control-id"
					options={defaultOptions}
					default={defaultValue}
					value={JSON.stringify({ selected: 'option1' })}
				/>
			);

			const option1Button = screen.getByTitle('First option');
			const option2Button = screen.getByTitle('Second option');

			// Option 1 should be selected initially
			expect(option1Button).toHaveClass('bg-saykoai-green');

			// Click option 2
			await user.click(option2Button);

			// Wait for update
			await waitFor(() => {
				expect(option2Button).toHaveClass('bg-saykoai-green');
				expect(option1Button).not.toHaveClass('bg-saykoai-green');
			}, { timeout: 200 });
		});

		it('updates hidden input value when option is selected', async () => {
			const user = userEvent.setup();
			
			render(
				<SvgRadioButtonControl
					controlId="test-control-id"
					options={defaultOptions}
					default={defaultValue}
				/>
			);

			const option2Button = screen.getByTitle('Second option');
			await user.click(option2Button);

			// Wait for debounced update
			await waitFor(() => {
				const updatedValue = JSON.parse(mockInput.value);
				expect(updatedValue.selected).toBe('option2');
			}, { timeout: 200 });
		});

		it('dispatches change event on hidden input when option is selected', async () => {
			const user = userEvent.setup();
			const dispatchEventSpy = jest.spyOn(mockInput, 'dispatchEvent');
			
			render(
				<SvgRadioButtonControl
					controlId="test-control-id"
					options={defaultOptions}
					default={defaultValue}
				/>
			);

			const option2Button = screen.getByTitle('Second option');
			await user.click(option2Button);

			// Wait for debounced update
			await waitFor(() => {
				expect(dispatchEventSpy).toHaveBeenCalled();
			}, { timeout: 200 });

			// Verify the event properties
			const eventCall = dispatchEventSpy.mock.calls[dispatchEventSpy.mock.calls.length - 1][0];
			expect(eventCall.type).toBe('change');
			expect(eventCall.bubbles).toBe(true);

			dispatchEventSpy.mockRestore();
		});

		it('calls external onChange callback when provided', async () => {
			const user = userEvent.setup();
			const onChange = jest.fn();
			
			render(
				<SvgRadioButtonControl
					controlId="test-control-id"
					options={defaultOptions}
					default={defaultValue}
					onChange={onChange}
				/>
			);

			const option2Button = screen.getByTitle('Second option');
			await user.click(option2Button);

			// Wait for debounced update
			await waitFor(() => {
				expect(onChange).toHaveBeenCalled();
			}, { timeout: 200 });

			// Verify callback was called with correct value
			const callArgs = onChange.mock.calls[onChange.mock.calls.length - 1][0];
			expect(callArgs.selected).toBe('option2');
		});
	});

	describe('Value Parsing', () => {
		it('initializes with default value when value is empty', () => {
			render(
				<SvgRadioButtonControl
					controlId="test-control-id"
					options={defaultOptions}
					default={defaultValue}
				/>
			);

			// No option should be selected
			const option1Button = screen.getByTitle('First option');
			expect(option1Button).not.toHaveClass('bg-saykoai-green');
		});

		it('parses JSON string value correctly', () => {
			render(
				<SvgRadioButtonControl
					controlId="test-control-id"
					options={defaultOptions}
					default={defaultValue}
					value={JSON.stringify({ selected: 'option2' })}
				/>
			);

			const option2Button = screen.getByTitle('Second option');
			expect(option2Button).toHaveClass('bg-saykoai-green');
		});

		it('parses object value correctly', () => {
			render(
				<SvgRadioButtonControl
					controlId="test-control-id"
					options={defaultOptions}
					default={defaultValue}
					value={{ selected: 'option3' }}
				/>
			);

			const option3Button = screen.getByTitle('Option 3');
			expect(option3Button).toHaveClass('bg-saykoai-green');
		});

		it('merges parsed value with default value', () => {
			const customDefault = { selected: '', customProp: 'test' };
			
			render(
				<SvgRadioButtonControl
					controlId="test-control-id"
					options={defaultOptions}
					default={customDefault}
					value={{ selected: 'option1' }}
				/>
			);

			// Should merge default with value
			const option1Button = screen.getByTitle('First option');
			expect(option1Button).toHaveClass('bg-saykoai-green');
		});

		it('handles invalid JSON gracefully', () => {
			const consoleSpy = jest.spyOn(console, 'error').mockImplementation(() => {});

			render(
				<SvgRadioButtonControl
					controlId="test-control-id"
					options={defaultOptions}
					default={defaultValue}
					value="invalid-json{{{"
				/>
			);

			// Should fall back to default
			const option1Button = screen.getByTitle('First option');
			expect(option1Button).not.toHaveClass('bg-saykoai-green');

			consoleSpy.mockRestore();
		});
	});

	describe('Grid Layout', () => {
		it('applies correct grid classes for 1 column', () => {
			const { container } = render(
				<SvgRadioButtonControl
					controlId="test-control-id"
					options={defaultOptions}
					default={defaultValue}
					columns={1}
				/>
			);

			const grid = container.querySelector('.grid');
			expect(grid).toHaveClass('grid-cols-1');
		});

		it('applies correct grid classes for 2 columns', () => {
			const { container } = render(
				<SvgRadioButtonControl
					controlId="test-control-id"
					options={defaultOptions}
					default={defaultValue}
					columns={2}
				/>
			);

			const grid = container.querySelector('.grid');
			expect(grid).toHaveClass('grid-cols-2');
		});

		it('applies correct grid classes for 3 columns (default)', () => {
			const { container } = render(
				<SvgRadioButtonControl
					controlId="test-control-id"
					options={defaultOptions}
					default={defaultValue}
					columns={3}
				/>
			);

			const grid = container.querySelector('.grid');
			expect(grid).toHaveClass('grid-cols-2');
			expect(grid).toHaveClass('sm:grid-cols-3');
		});

		it('applies correct grid classes for 4 columns', () => {
			const { container } = render(
				<SvgRadioButtonControl
					controlId="test-control-id"
					options={defaultOptions}
					default={defaultValue}
					columns={4}
				/>
			);

			const grid = container.querySelector('.grid');
			expect(grid).toHaveClass('grid-cols-2');
			expect(grid).toHaveClass('sm:grid-cols-4');
		});

		it('applies default grid classes for invalid column count', () => {
			const { container } = render(
				<SvgRadioButtonControl
					controlId="test-control-id"
					options={defaultOptions}
					default={defaultValue}
					columns={99}
				/>
			);

			const grid = container.querySelector('.grid');
			// Should default to 3 columns
			expect(grid).toHaveClass('grid-cols-2');
			expect(grid).toHaveClass('sm:grid-cols-3');
		});
	});

	describe('Tooltips', () => {
		it('renders tooltip from tooltip property', () => {
			render(
				<SvgRadioButtonControl
					controlId="test-control-id"
					options={defaultOptions}
					default={defaultValue}
				/>
			);

			const option1Button = screen.getByTitle('First option');
			expect(option1Button).toHaveAttribute('title', 'First option');
		});

		it('uses label as tooltip when tooltip is not provided', () => {
			const optionsWithLabelOnly = [
				{
					value: 'option1',
					label: 'Option Label',
					svg: '<svg width="24" height="24"><circle cx="12" cy="12" r="10"/></svg>'
				}
			];

			render(
				<SvgRadioButtonControl
					controlId="test-control-id"
					options={optionsWithLabelOnly}
					default={defaultValue}
				/>
			);

			const button = screen.getByTitle('Option Label');
			expect(button).toBeInTheDocument();
		});

		it('uses value as tooltip when neither tooltip nor label is provided', () => {
			const optionsWithValueOnly = [
				{
					value: 'option1',
					svg: '<svg width="24" height="24"><circle cx="12" cy="12" r="10"/></svg>'
				}
			];

			render(
				<SvgRadioButtonControl
					controlId="test-control-id"
					options={optionsWithValueOnly}
					default={defaultValue}
				/>
			);

			const button = screen.getByTitle('option1');
			expect(button).toBeInTheDocument();
		});

		it('renders tooltip element in DOM', () => {
			const { container } = render(
				<SvgRadioButtonControl
					controlId="test-control-id"
					options={defaultOptions}
					default={defaultValue}
				/>
			);

			// Tooltip elements should be present (even if hidden)
			const tooltips = container.querySelectorAll('.opacity-0');
			expect(tooltips.length).toBeGreaterThan(0);
		});
	});

	describe('WordPress Customizer Integration', () => {
		it('updates WordPress customizer setting when option is selected', async () => {
			const user = userEvent.setup();
			
			render(
				<SvgRadioButtonControl
					controlId="test-control-id"
					options={defaultOptions}
					default={defaultValue}
				/>
			);

			const option2Button = screen.getByTitle('Second option');
			await user.click(option2Button);

			// Wait for debounced update
			await waitFor(() => {
				expect(mockSetting.set).toHaveBeenCalled();
			}, { timeout: 200 });

			// Verify the value passed to set
			const setCall = mockSetting.set.mock.calls[mockSetting.set.mock.calls.length - 1][0];
			expect(setCall.selected).toBe('option2');
		});

		it('handles missing wp.customize gracefully', async () => {
			const user = userEvent.setup();
			delete window.wp;
			
			render(
				<SvgRadioButtonControl
					controlId="test-control-id"
					options={defaultOptions}
					default={defaultValue}
				/>
			);

			const option2Button = screen.getByTitle('Second option');
			
			// Should not throw error
			await expect(user.click(option2Button)).resolves.not.toThrow();
		});
	});

	describe('Debouncing', () => {
		it('debounces rapid consecutive clicks', async () => {
			jest.useFakeTimers();
			const user = userEvent.setup({ delay: null });
			const onChange = jest.fn();
			
			render(
				<SvgRadioButtonControl
					controlId="test-control-id"
					options={defaultOptions}
					default={defaultValue}
					onChange={onChange}
				/>
			);

			const option1Button = screen.getByTitle('First option');
			const option2Button = screen.getByTitle('Second option');

			// Rapidly click multiple options
			await user.click(option1Button);
			await user.click(option2Button);
			await user.click(option1Button);

			// onChange should not be called yet (debounced)
			expect(onChange).not.toHaveBeenCalled();

			// Fast-forward past debounce delay
			jest.advanceTimersByTime(100);

			// Now onChange should have been called (only once for the last click)
			await waitFor(() => {
				expect(onChange).toHaveBeenCalledTimes(1);
			});

			jest.useRealTimers();
		});

		it('prevents multiple simultaneous updates', async () => {
			jest.useFakeTimers();
			const user = userEvent.setup({ delay: null });
			const onChange = jest.fn();
			
			render(
				<SvgRadioButtonControl
					controlId="test-control-id"
					options={defaultOptions}
					default={defaultValue}
					onChange={onChange}
				/>
			);

			const option1Button = screen.getByTitle('First option');
			const option2Button = screen.getByTitle('Second option');

			// Click option 1
			await user.click(option1Button);
			
			// Immediately click option 2 (before debounce completes)
			await user.click(option2Button);

			// Fast-forward past debounce delay
			jest.advanceTimersByTime(100);

			// Should only call onChange once (for the last click)
			await waitFor(() => {
				expect(onChange).toHaveBeenCalledTimes(1);
				expect(onChange).toHaveBeenCalledWith({ selected: 'option2' });
			});

			jest.useRealTimers();
		});
	});

	describe('Custom Events', () => {
		it('listens for saykoai-svg-radio-update events', async () => {
			render(
				<SvgRadioButtonControl
					controlId="test-control-id"
					options={defaultOptions}
					default={defaultValue}
				/>
			);

			const option1Button = screen.getByTitle('First option');
			const option2Button = screen.getByTitle('Second option');

			// Initially no selection
			expect(option1Button).not.toHaveClass('bg-saykoai-green');

			// Dispatch custom event
			const event = new CustomEvent('saykoai-svg-radio-update', {
				detail: {
					controlId: 'test-control-id',
					value: { selected: 'option2' }
				},
				bubbles: true
			});
			document.dispatchEvent(event);

			// Wait for state update
			await waitFor(() => {
				expect(option2Button).toHaveClass('bg-saykoai-green');
			});
		});

		it('ignores events for different control IDs', async () => {
			render(
				<SvgRadioButtonControl
					controlId="test-control-id"
					options={defaultOptions}
					default={defaultValue}
				/>
			);

			const option2Button = screen.getByTitle('Second option');

			// Dispatch event for different control
			const event = new CustomEvent('saykoai-svg-radio-update', {
				detail: {
					controlId: 'different-control-id',
					value: { selected: 'option2' }
				},
				bubbles: true
			});
			document.dispatchEvent(event);

			// Should not update
			await new Promise(resolve => setTimeout(resolve, 50));
			expect(option2Button).not.toHaveClass('bg-saykoai-green');
		});

		it('ignores events with same value', async () => {
			render(
				<SvgRadioButtonControl
					controlId="test-control-id"
					options={defaultOptions}
					default={defaultValue}
					value={JSON.stringify({ selected: 'option2' })}
				/>
			);

			const option2Button = screen.getByTitle('Second option');

			// Dispatch event with same value
			const event = new CustomEvent('saykoai-svg-radio-update', {
				detail: {
					controlId: 'test-control-id',
					value: { selected: 'option2' }
				},
				bubbles: true
			});
			document.dispatchEvent(event);

			// Should remain selected (no unnecessary update)
			expect(option2Button).toHaveClass('bg-saykoai-green');
		});
	});

	describe('Cleanup', () => {
		it('cleans up debounce timer on unmount', () => {
			jest.useFakeTimers();
			const clearTimeoutSpy = jest.spyOn(global, 'clearTimeout');
			
			const { unmount } = render(
				<SvgRadioButtonControl
					controlId="test-control-id"
					options={defaultOptions}
					default={defaultValue}
				/>
			);

			unmount();

			// clearTimeout should have been called for cleanup
			expect(clearTimeoutSpy).toHaveBeenCalled();

			clearTimeoutSpy.mockRestore();
			jest.useRealTimers();
		});

		it('removes event listener on unmount', () => {
			const removeEventListenerSpy = jest.spyOn(document, 'removeEventListener');
			
			const { unmount } = render(
				<SvgRadioButtonControl
					controlId="test-control-id"
					options={defaultOptions}
					default={defaultValue}
				/>
			);

			unmount();

			// Should remove event listener
			expect(removeEventListenerSpy).toHaveBeenCalledWith(
				'saykoai-svg-radio-update',
				expect.any(Function)
			);

			removeEventListenerSpy.mockRestore();
		});
	});

	describe('Edge Cases', () => {
		it('handles empty options array', () => {
			render(
				<SvgRadioButtonControl
					controlId="test-control-id"
					options={[]}
					default={defaultValue}
				/>
			);

			// Component should render without errors
			const container = document.querySelector('.space-y-4');
			expect(container).toBeInTheDocument();
		});

		it('handles options without SVG', () => {
			const optionsWithoutSvg = [
				{
					value: 'option1',
					label: 'Option 1'
				}
			];

			render(
				<SvgRadioButtonControl
					controlId="test-control-id"
					options={optionsWithoutSvg}
					default={defaultValue}
				/>
			);

			// Should still render
			expect(screen.getByText('Option 1')).toBeInTheDocument();
		});

		it('handles missing hidden input gracefully', async () => {
			const user = userEvent.setup();
			
			// Remove the mock input
			if (mockInput.parentNode) {
				mockInput.parentNode.removeChild(mockInput);
			}

			render(
				<SvgRadioButtonControl
					controlId="test-control-id"
					options={defaultOptions}
					default={defaultValue}
				/>
			);

			const option2Button = screen.getByTitle('Second option');
			
			// Should not throw error
			await expect(user.click(option2Button)).resolves.not.toThrow();
		});

		it('handles rapid option switching', async () => {
			const user = userEvent.setup();
			
			render(
				<SvgRadioButtonControl
					controlId="test-control-id"
					options={defaultOptions}
					default={defaultValue}
				/>
			);

			const option1Button = screen.getByTitle('First option');
			const option2Button = screen.getByTitle('Second option');
			const option3Button = screen.getByTitle('Option 3');

			// Rapidly switch between options
			await user.click(option1Button);
			await user.click(option2Button);
			await user.click(option3Button);
			await user.click(option1Button);

			// Wait for final update
			await waitFor(() => {
				expect(option1Button).toHaveClass('bg-saykoai-green');
			}, { timeout: 300 });
		});
	});
});

