/**
 * Tests for ToggleButtonGroupControl Component
 * 
 * @package SaykoAI
 */

import React from 'react';
import { render, screen } from '@testing-library/react';
import userEvent from '@testing-library/user-event';
import ToggleButtonGroupControl from '../../components/ToggleButtonGroupControl';

describe('ToggleButtonGroupControl', () => {
	let mockSetting;
	let mockInput;
	let bindCallback;

	// Setup mocks before each test
	beforeEach(() => {
		// Create a mock hidden input element
		mockInput = document.createElement('input');
		mockInput.type = 'hidden';
		mockInput.id = '_customize-input-test-control-id';
		mockInput.value = JSON.stringify({
			desktop: 'visible',
			tablet: 'visible',
			mobile: 'visible',
			_is_responsive: true
		});
		document.body.appendChild(mockInput);

		// Setup mock WordPress customizer setting
		bindCallback = null;
		mockSetting = {
			get: jest.fn(() => mockInput.value),
			set: jest.fn((value) => {
				mockInput.value = value;
			}),
			bind: jest.fn((callback) => {
				bindCallback = callback;
			}),
			unbind: jest.fn()
		};

		// Mock wp.customize
		global.wp = {
			customize: jest.fn((controlId) => {
				if (controlId === 'test-control-id') {
					return mockSetting;
				}
				return null;
			})
		};
	});

	afterEach(() => {
		// Clean up mock elements
		if (mockInput && mockInput.parentNode) {
			mockInput.parentNode.removeChild(mockInput);
		}
		jest.clearAllMocks();
	});

	describe('Basic Rendering', () => {
		it('renders with label', () => {
			render(
				<ToggleButtonGroupControl
					controlId="test-control-id"
					value={JSON.stringify({
						desktop: 'visible',
						tablet: 'visible',
						mobile: 'visible',
						_is_responsive: true
					})}
					label="Visibility Control"
					isResponsive={true}
				/>
			);

			expect(screen.getByText('Visibility Control')).toBeInTheDocument();
		});

		it('renders with description', () => {
			render(
				<ToggleButtonGroupControl
					controlId="test-control-id"
					value={JSON.stringify({
						desktop: 'visible',
						tablet: 'visible',
						mobile: 'visible',
						_is_responsive: true
					})}
					label="Visibility Control"
					description="Control element visibility across devices"
					isResponsive={true}
				/>
			);

			expect(screen.getByText('Control element visibility across devices')).toBeInTheDocument();
		});

		it('renders without label or description', () => {
			render(
				<ToggleButtonGroupControl
					controlId="test-control-id"
					value={JSON.stringify({
						desktop: 'visible',
						tablet: 'visible',
						mobile: 'visible',
						_is_responsive: true
					})}
					isResponsive={true}
				/>
			);

			// Component should still render
			const container = document.querySelector('.saykoai-toggle-button-group-control');
			expect(container).toBeInTheDocument();
		});
	});

	describe('Responsive Mode', () => {
		it('renders device selector buttons when isResponsive is true', () => {
			render(
				<ToggleButtonGroupControl
					controlId="test-control-id"
					value={JSON.stringify({
						desktop: 'visible',
						tablet: 'visible',
						mobile: 'visible',
						_is_responsive: true
					})}
					isResponsive={true}
					showDeviceSelector={true}
				/>
			);

			// Should render three device buttons
			const desktopButton = screen.getByTitle('Desktop');
			const tabletButton = screen.getByTitle('Tablet');
			const mobileButton = screen.getByTitle('Mobile');

			expect(desktopButton).toBeInTheDocument();
			expect(tabletButton).toBeInTheDocument();
			expect(mobileButton).toBeInTheDocument();
		});

		it('does not render device selector when isResponsive is false', () => {
			render(
				<ToggleButtonGroupControl
					controlId="test-control-id"
					value="visible"
					isResponsive={false}
				/>
			);

			// Device buttons should not be present
			expect(screen.queryByTitle('Desktop')).not.toBeInTheDocument();
			expect(screen.queryByTitle('Tablet')).not.toBeInTheDocument();
			expect(screen.queryByTitle('Mobile')).not.toBeInTheDocument();
		});

		it('does not render device selector when showDeviceSelector is false', () => {
			render(
				<ToggleButtonGroupControl
					controlId="test-control-id"
					value={JSON.stringify({
						desktop: 'visible',
						tablet: 'visible',
						mobile: 'visible',
						_is_responsive: true
					})}
					isResponsive={true}
					showDeviceSelector={false}
				/>
			);

			// Device buttons should not be present
			expect(screen.queryByTitle('Desktop')).not.toBeInTheDocument();
		});

		it('shows active state for visible devices', () => {
			const testValue = JSON.stringify({
				desktop: 'visible',
				tablet: 'hidden',
				mobile: 'visible',
				_is_responsive: true
			});
			mockInput.value = testValue;
			
			render(
				<ToggleButtonGroupControl
					controlId="test-control-id"
					value={testValue}
					isResponsive={true}
					showDeviceSelector={true}
				/>
			);

			const desktopButton = screen.getByTitle('Desktop');
			const tabletButton = screen.getByTitle('Tablet');
			const mobileButton = screen.getByTitle('Mobile');

			// Desktop and mobile should be pressed (visible), tablet should not
			expect(desktopButton).toHaveAttribute('aria-pressed', 'true');
			expect(tabletButton).toHaveAttribute('aria-pressed', 'false');
			expect(mobileButton).toHaveAttribute('aria-pressed', 'true');
		});
	});

	describe('Device Toggle Functionality', () => {
		it('toggles device visibility when clicked', async () => {
			const user = userEvent.setup();
			
			render(
				<ToggleButtonGroupControl
					controlId="test-control-id"
					value={JSON.stringify({
						desktop: 'visible',
						tablet: 'visible',
						mobile: 'visible',
						_is_responsive: true
					})}
					isResponsive={true}
					showDeviceSelector={true}
				/>
			);

			const tabletButton = screen.getByTitle('Tablet');
			
			// Initially visible
			expect(tabletButton).toHaveAttribute('aria-pressed', 'true');

			// Click to toggle off
			await user.click(tabletButton);

			// Should now be hidden
			expect(tabletButton).toHaveAttribute('aria-pressed', 'false');
		});

		it('prevents turning off the last visible device', async () => {
			const user = userEvent.setup();
			const testValue = JSON.stringify({
				desktop: 'visible',
				tablet: 'hidden',
				mobile: 'hidden',
				_is_responsive: true
			});
			mockInput.value = testValue;
			
			render(
				<ToggleButtonGroupControl
					controlId="test-control-id"
					value={testValue}
					isResponsive={true}
					showDeviceSelector={true}
				/>
			);

			const desktopButton = screen.getByTitle('Desktop');
			
			// Desktop is the only visible device
			expect(desktopButton).toHaveAttribute('aria-pressed', 'true');

			// Try to toggle off
			await user.click(desktopButton);

			// Should remain visible (last device protection)
			expect(desktopButton).toHaveAttribute('aria-pressed', 'true');
		});

		it('allows toggling when multiple devices are visible', async () => {
			const user = userEvent.setup();
			
			render(
				<ToggleButtonGroupControl
					controlId="test-control-id"
					value={JSON.stringify({
						desktop: 'visible',
						tablet: 'visible',
						mobile: 'visible',
						_is_responsive: true
					})}
					isResponsive={true}
					showDeviceSelector={true}
				/>
			);

			const desktopButton = screen.getByTitle('Desktop');
			const tabletButton = screen.getByTitle('Tablet');
			const mobileButton = screen.getByTitle('Mobile');

			// All devices are visible
			expect(desktopButton).toHaveAttribute('aria-pressed', 'true');
			expect(tabletButton).toHaveAttribute('aria-pressed', 'true');
			expect(mobileButton).toHaveAttribute('aria-pressed', 'true');

			// Toggle desktop off
			await user.click(desktopButton);
			expect(desktopButton).toHaveAttribute('aria-pressed', 'false');

			// Toggle tablet off
			await user.click(tabletButton);
			expect(tabletButton).toHaveAttribute('aria-pressed', 'false');

			// Mobile should still be visible (last one)
			expect(mobileButton).toHaveAttribute('aria-pressed', 'true');
		});

		it('updates hidden input value when device is toggled', async () => {
			const user = userEvent.setup();
			
			render(
				<ToggleButtonGroupControl
					controlId="test-control-id"
					value={JSON.stringify({
						desktop: 'visible',
						tablet: 'visible',
						mobile: 'visible',
						_is_responsive: true
					})}
					isResponsive={true}
					showDeviceSelector={true}
				/>
			);

			const tabletButton = screen.getByTitle('Tablet');
			
			// Toggle tablet off
			await user.click(tabletButton);

			// Wait for state update
			await new Promise(resolve => setTimeout(resolve, 0));

			// Check that hidden input was updated
			const updatedValue = JSON.parse(mockInput.value);
			expect(updatedValue.desktop).toBe('visible');
			expect(updatedValue.tablet).toBe('hidden');
			expect(updatedValue.mobile).toBe('visible');
			expect(updatedValue._is_responsive).toBe(true);
		});

		it('dispatches change event on hidden input when toggled', async () => {
			const user = userEvent.setup();
			const dispatchEventSpy = jest.spyOn(mockInput, 'dispatchEvent');
			
			render(
				<ToggleButtonGroupControl
					controlId="test-control-id"
					value={JSON.stringify({
						desktop: 'visible',
						tablet: 'visible',
						mobile: 'visible',
						_is_responsive: true
					})}
					isResponsive={true}
					showDeviceSelector={true}
				/>
			);

			const tabletButton = screen.getByTitle('Tablet');
			await user.click(tabletButton);

			// Wait for state update
			await new Promise(resolve => setTimeout(resolve, 0));

			// Verify that dispatchEvent was called
			expect(dispatchEventSpy).toHaveBeenCalled();
			
			// Verify the event has correct properties
			const eventCall = dispatchEventSpy.mock.calls[dispatchEventSpy.mock.calls.length - 1][0];
			expect(eventCall.type).toBe('change');
			expect(eventCall.bubbles).toBe(true);

			dispatchEventSpy.mockRestore();
		});

		it('updates WordPress customizer setting when device is toggled', async () => {
			const user = userEvent.setup();
			
			render(
				<ToggleButtonGroupControl
					controlId="test-control-id"
					value={JSON.stringify({
						desktop: 'visible',
						tablet: 'visible',
						mobile: 'visible',
						_is_responsive: true
					})}
					isResponsive={true}
					showDeviceSelector={true}
				/>
			);

			const tabletButton = screen.getByTitle('Tablet');
			await user.click(tabletButton);

			// Wait for state update
			await new Promise(resolve => setTimeout(resolve, 0));

			// Verify that setting.set was called
			expect(mockSetting.set).toHaveBeenCalled();
			
			// Verify the value passed to set
			const setCall = mockSetting.set.mock.calls[mockSetting.set.mock.calls.length - 1][0];
			const setValue = JSON.parse(setCall);
			expect(setValue.tablet).toBe('hidden');
		});
	});

	describe('Initial Value Parsing', () => {
		it('initializes with default values when value is empty', () => {
			render(
				<ToggleButtonGroupControl
					controlId="test-control-id"
					value=""
					isResponsive={true}
					showDeviceSelector={true}
				/>
			);

			// All devices should be visible by default
			const desktopButton = screen.getByTitle('Desktop');
			const tabletButton = screen.getByTitle('Tablet');
			const mobileButton = screen.getByTitle('Mobile');

			expect(desktopButton).toHaveAttribute('aria-pressed', 'true');
			expect(tabletButton).toHaveAttribute('aria-pressed', 'true');
			expect(mobileButton).toHaveAttribute('aria-pressed', 'true');
		});

		it('parses JSON string value correctly', () => {
			const testValue = JSON.stringify({
				desktop: 'hidden',
				tablet: 'visible',
				mobile: 'hidden',
				_is_responsive: true
			});
			mockInput.value = testValue;
			
			render(
				<ToggleButtonGroupControl
					controlId="test-control-id"
					value={testValue}
					isResponsive={true}
					showDeviceSelector={true}
				/>
			);

			const desktopButton = screen.getByTitle('Desktop');
			const tabletButton = screen.getByTitle('Tablet');
			const mobileButton = screen.getByTitle('Mobile');

			expect(desktopButton).toHaveAttribute('aria-pressed', 'false');
			expect(tabletButton).toHaveAttribute('aria-pressed', 'true');
			expect(mobileButton).toHaveAttribute('aria-pressed', 'false');
		});

		it('converts non-responsive value to responsive format', () => {
			render(
				<ToggleButtonGroupControl
					controlId="test-control-id"
					value="visible"
					isResponsive={true}
					showDeviceSelector={true}
				/>
			);

			// All devices should be visible (converted from single value)
			const desktopButton = screen.getByTitle('Desktop');
			const tabletButton = screen.getByTitle('Tablet');
			const mobileButton = screen.getByTitle('Mobile');

			expect(desktopButton).toHaveAttribute('aria-pressed', 'true');
			expect(tabletButton).toHaveAttribute('aria-pressed', 'true');
			expect(mobileButton).toHaveAttribute('aria-pressed', 'true');
		});

		it('handles object value correctly', () => {
			const testValue = {
				desktop: 'visible',
				tablet: 'hidden',
				mobile: 'visible',
				_is_responsive: true
			};
			mockInput.value = JSON.stringify(testValue);
			
			render(
				<ToggleButtonGroupControl
					controlId="test-control-id"
					value={testValue}
					isResponsive={true}
					showDeviceSelector={true}
				/>
			);

			const desktopButton = screen.getByTitle('Desktop');
			const tabletButton = screen.getByTitle('Tablet');
			const mobileButton = screen.getByTitle('Mobile');

			expect(desktopButton).toHaveAttribute('aria-pressed', 'true');
			expect(tabletButton).toHaveAttribute('aria-pressed', 'false');
			expect(mobileButton).toHaveAttribute('aria-pressed', 'true');
		});

		it('handles invalid JSON gracefully', () => {
			// Suppress console.error for this test
			const consoleSpy = jest.spyOn(console, 'error').mockImplementation(() => {});

			render(
				<ToggleButtonGroupControl
					controlId="test-control-id"
					value="invalid-json{{{"
					isResponsive={true}
					showDeviceSelector={true}
				/>
			);

			// Should default to all visible
			const desktopButton = screen.getByTitle('Desktop');
			expect(desktopButton).toHaveAttribute('aria-pressed', 'true');

			consoleSpy.mockRestore();
		});
	});

	describe('WordPress Customizer Integration', () => {
		it('subscribes to customizer setting changes', () => {
			render(
				<ToggleButtonGroupControl
					controlId="test-control-id"
					value={JSON.stringify({
						desktop: 'visible',
						tablet: 'visible',
						mobile: 'visible',
						_is_responsive: true
					})}
					isResponsive={true}
				/>
			);

			// Verify that bind was called to subscribe to changes
			expect(mockSetting.bind).toHaveBeenCalled();
			expect(typeof bindCallback).toBe('function');
		});

		it('updates state when customizer setting changes', () => {
			const { rerender } = render(
				<ToggleButtonGroupControl
					controlId="test-control-id"
					value={JSON.stringify({
						desktop: 'visible',
						tablet: 'visible',
						mobile: 'visible',
						_is_responsive: true
					})}
					isResponsive={true}
					showDeviceSelector={true}
				/>
			);

			// Trigger the bind callback with a new value
			mockInput.value = JSON.stringify({
				desktop: 'hidden',
				tablet: 'visible',
				mobile: 'visible',
				_is_responsive: true
			});

			// Simulate setting change by calling the callback
			if (bindCallback) {
				bindCallback();
			}

			// Re-render to trigger useEffect
			rerender(
				<ToggleButtonGroupControl
					controlId="test-control-id"
					value={JSON.stringify({
						desktop: 'hidden',
						tablet: 'visible',
						mobile: 'visible',
						_is_responsive: true
					})}
					isResponsive={true}
					showDeviceSelector={true}
				/>
			);

			const desktopButton = screen.getByTitle('Desktop');
			expect(desktopButton).toHaveAttribute('aria-pressed', 'false');
		});

		it('cleans up subscription on unmount', () => {
			const { unmount } = render(
				<ToggleButtonGroupControl
					controlId="test-control-id"
					value={JSON.stringify({
						desktop: 'visible',
						tablet: 'visible',
						mobile: 'visible',
						_is_responsive: true
					})}
					isResponsive={true}
				/>
			);

			unmount();

			// Verify that unbind was called
			expect(mockSetting.unbind).toHaveBeenCalled();
		});
	});

	describe('Non-Responsive Mode', () => {
		it('renders correctly in non-responsive mode', () => {
			render(
				<ToggleButtonGroupControl
					controlId="test-control-id"
					value="visible"
					isResponsive={false}
					label="Non-Responsive Control"
				/>
			);

			expect(screen.getByText('Non-Responsive Control')).toBeInTheDocument();
			expect(screen.queryByTitle('Desktop')).not.toBeInTheDocument();
		});

		it('handles non-responsive value updates', async () => {
			const user = userEvent.setup();
			mockInput.value = 'visible';
			
			render(
				<ToggleButtonGroupControl
					controlId="test-control-id"
					value="visible"
					isResponsive={false}
				/>
			);

			// In non-responsive mode, there are no buttons to click
			// But the component should still render
			const container = document.querySelector('.saykoai-toggle-button-group-control');
			expect(container).toBeInTheDocument();
		});
	});

	describe('Complex Scenarios', () => {
		it('handles multiple rapid toggles correctly', async () => {
			const user = userEvent.setup();
			
			render(
				<ToggleButtonGroupControl
					controlId="test-control-id"
					value={JSON.stringify({
						desktop: 'visible',
						tablet: 'visible',
						mobile: 'visible',
						_is_responsive: true
					})}
					isResponsive={true}
					showDeviceSelector={true}
				/>
			);

			const desktopButton = screen.getByTitle('Desktop');
			const tabletButton = screen.getByTitle('Tablet');
			const mobileButton = screen.getByTitle('Mobile');

			// Rapidly toggle devices
			await user.click(desktopButton);
			await user.click(tabletButton);
			await user.click(mobileButton);
			await user.click(desktopButton); // Toggle back

			// Wait for all state updates
			await new Promise(resolve => setTimeout(resolve, 0));

			// Verify final state
			const finalValue = JSON.parse(mockInput.value);
			expect(finalValue._is_responsive).toBe(true);
			// At least one device should be visible
			const visibleCount = ['desktop', 'tablet', 'mobile'].filter(
				d => finalValue[d] === 'visible'
			).length;
			expect(visibleCount).toBeGreaterThanOrEqual(1);
		});

		it('maintains correct state when only one device is visible', () => {
			const testValue = JSON.stringify({
				desktop: 'visible',
				tablet: 'hidden',
				mobile: 'hidden',
				_is_responsive: true
			});
			mockInput.value = testValue;
			
			render(
				<ToggleButtonGroupControl
					controlId="test-control-id"
					value={testValue}
					isResponsive={true}
					showDeviceSelector={true}
				/>
			);

			const desktopButton = screen.getByTitle('Desktop');
			const tabletButton = screen.getByTitle('Tablet');
			const mobileButton = screen.getByTitle('Mobile');

			expect(desktopButton).toHaveAttribute('aria-pressed', 'true');
			expect(tabletButton).toHaveAttribute('aria-pressed', 'false');
			expect(mobileButton).toHaveAttribute('aria-pressed', 'false');
		});
	});
});

