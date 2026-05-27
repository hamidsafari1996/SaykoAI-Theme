# Jest Tests for Customizer Controls

This directory contains Jest tests for the React components used in the WordPress customizer controls.

## Test Location

Tests are located in: `inc/src/customizer/controls/__tests__/components/`

Each component should have a corresponding test file named `ComponentName.test.js`.

## Running Tests

```bash
# Run all tests
npm test

# Run tests in watch mode
npm run test:watch

# Run tests with coverage
npm run test:coverage

# Run a specific test file
npx jest inc/src/customizer/controls/__tests__/components/SwitchControl.test.js

# Run all tests in this directory
npx jest inc/src/customizer/controls/__tests__/
```

## Writing Tests

### Test File Structure

Test files should import components using relative paths from the `__tests__/components/` directory:

```javascript
import ComponentName from '../components/ComponentName';
```

### Example Test

```javascript
import React from 'react';
import { render, screen } from '@testing-library/react';
import userEvent from '@testing-library/user-event';
import SwitchControl from '../components/SwitchControl';

describe('SwitchControl', () => {
  it('renders correctly', () => {
    render(<SwitchControl controlId="test" value="0" label="Test" />);
    expect(screen.getByText('Test')).toBeInTheDocument();
  });
});
```

## Available Components to Test

- `BackgroundControl.js`
- `ColorButtonControl.js`
- `DeviceSelector.js`
- `FontSelectorControl.js`
- `GlobalColorPicker.js`
- `GlobalPaletteControl.js`
- `NumberInputControl.js`
- `ResponsiveControl.js`
- `SelectBoxControl.js`
- `SliderControl.js`
- `SpacingControl.js`
- `SvgRadioButtonControl.js`
- `SwitchControl.js`
- `TabsControl.js`
- `ToggleButtonGroupControl.js`

## Configuration

Tests use the following setup:
- **Jest Config**: `jest.config.js` (root directory)
- **Babel Config**: `babel.config.js` (root directory)  
- **Test Setup**: `inc/src/customizer/controls/__tests__/setup.js`
- **WordPress Mocks**: `inc/src/customizer/controls/__tests__/mocks/wordpress/`

## Notes

- All WordPress packages (`@wordpress/*`) are automatically mocked
- CSS imports are mocked using `identity-obj-proxy`
- Tests run in a jsdom environment (simulated browser)
- WordPress Customizer API is mocked in the setup file

