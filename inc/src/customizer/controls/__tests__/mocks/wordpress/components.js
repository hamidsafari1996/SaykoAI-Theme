/**
 * Mock for @wordpress/components
 * Provides minimal component mocks for testing
 */

export const Button = ({ children, onClick, ...props }) => (
	<button onClick={onClick} {...props}>
		{children}
	</button>
);

export const TextControl = ({ label, value, onChange, ...props }) => (
	<div>
		{label && <label>{label}</label>}
		<input
			type="text"
			value={value || ''}
			onChange={(e) => onChange && onChange(e.target.value)}
			{...props}
		/>
	</div>
);

// Add other components as needed for testing

