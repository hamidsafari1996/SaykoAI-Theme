/**
 * Tests for SwitchControl Component
 * 
 * @package SaykoAI
 */

import React from 'react';
import { render, screen } from '@testing-library/react';
import userEvent from '@testing-library/user-event';
import SwitchControl from '../../components/SwitchControl';

describe('SwitchControl', () => {
	// Setup a mock hidden input element before each test
	beforeEach(() => {
		// Create a mock hidden input that the component will try to find
		const mockInput = document.createElement('input');
		mockInput.type = 'hidden';
		mockInput.id = '_customize-input-test-control-id';
		mockInput.value = '0';
		document.body.appendChild(mockInput);
	});

	afterEach(() => {
		// Clean up mock elements
		const mockInput = document.getElementById('_customize-input-test-control-id');
		if (mockInput) {
			document.body.removeChild(mockInput);
		}
	});

	it('renders with label', () => {
		render(
			<SwitchControl
				controlId="test-control-id"
				value="0"
				label="Test Switch"
			/>
		);

		expect(screen.getByText('Test Switch')).toBeInTheDocument();
	});

	it('renders with description', () => {
		render(
			<SwitchControl
				controlId="test-control-id"
				value="0"
				label="Test Switch"
				description="This is a test description"
			/>
		);

		expect(screen.getByText('This is a test description')).toBeInTheDocument();
	});

	it('initializes with unchecked state when value is "0"', () => {
		render(
			<SwitchControl
				controlId="test-control-id"
				value="0"
				label="Test Switch"
			/>
		);

		const checkbox = screen.getByRole('checkbox');
		expect(checkbox).not.toBeChecked();
	});

	it('initializes with checked state when value is "1"', () => {
		render(
			<SwitchControl
				controlId="test-control-id"
				value="1"
				label="Test Switch"
			/>
		);

		const checkbox = screen.getByRole('checkbox');
		expect(checkbox).toBeChecked();
	});

	it('toggles state when clicked', async () => {
		const user = userEvent.setup();
		render(
			<SwitchControl
				controlId="test-control-id"
				value="0"
				label="Test Switch"
			/>
		);

		const checkbox = screen.getByRole('checkbox');
		expect(checkbox).not.toBeChecked();

		// Click the checkbox
		await user.click(checkbox);

		expect(checkbox).toBeChecked();
	});

	it('updates hidden input value when toggled', async () => {
		const user = userEvent.setup();
		const mockInput = document.getElementById('_customize-input-test-control-id');

		render(
			<SwitchControl
				controlId="test-control-id"
				value="0"
				label="Test Switch"
			/>
		);

		const checkbox = screen.getByRole('checkbox');
		
		// Initially unchecked
		expect(mockInput.value).toBe('0');

		// Click to toggle
		await user.click(checkbox);

		// Should update hidden input
		expect(mockInput.value).toBe('1');

		// Click again to toggle back
		await user.click(checkbox);

		// Should update hidden input back
		expect(mockInput.value).toBe('0');
	});

	it('dispatches change event on hidden input when toggled', async () => {
		const user = userEvent.setup();
		const mockInput = document.getElementById('_customize-input-test-control-id');
		const dispatchEventSpy = jest.spyOn(mockInput, 'dispatchEvent');

		render(
			<SwitchControl
				controlId="test-control-id"
				value="0"
				label="Test Switch"
			/>
		);

		const checkbox = screen.getByRole('checkbox');
		await user.click(checkbox);

		// Verify that dispatchEvent was called
		expect(dispatchEventSpy).toHaveBeenCalled();
		
		// Verify the event has correct properties
		const eventCall = dispatchEventSpy.mock.calls[0][0];
		expect(eventCall.type).toBe('change');
		expect(eventCall.bubbles).toBe(true);

		dispatchEventSpy.mockRestore();
	});

	it('updates state when value prop changes', () => {
		const { rerender } = render(
			<SwitchControl
				controlId="test-control-id"
				value="0"
				label="Test Switch"
			/>
		);

		let checkbox = screen.getByRole('checkbox');
		expect(checkbox).not.toBeChecked();

		// Update value prop
		rerender(
			<SwitchControl
				controlId="test-control-id"
				value="1"
				label="Test Switch"
			/>
		);

		checkbox = screen.getByRole('checkbox');
		expect(checkbox).toBeChecked();
	});

	it('renders without label or description', () => {
		render(
			<SwitchControl
				controlId="test-control-id"
				value="0"
			/>
		);

		// Should still render the switch control
		const checkbox = screen.getByRole('checkbox');
		expect(checkbox).toBeInTheDocument();
	});
});

