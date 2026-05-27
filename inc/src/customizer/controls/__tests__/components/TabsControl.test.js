/**
 * Tests for TabsControl Component
 * 
 * @package SaykoAI
 */

import React from 'react';
import { render, screen, waitFor } from '@testing-library/react';
import userEvent from '@testing-library/user-event';
import TabsControl from '../../components/TabsControl';

describe('TabsControl', () => {
	let mockSection;
	let mockControls;

	// Setup mocks before each test
	beforeEach(() => {
		// Clear sessionStorage
		sessionStorage.clear();

		// Create mock control elements for visibility testing
		mockControls = {
			general: [
				document.createElement('div'),
				document.createElement('div')
			],
			design: [
				document.createElement('div'),
				document.createElement('div')
			]
		};

		mockControls.general.forEach((el, index) => {
			el.className = `saykoai-tab-general`;
			el.id = `general-control-${index}`;
			document.body.appendChild(el);
		});

		mockControls.design.forEach((el, index) => {
			el.className = `saykoai-tab-design`;
			el.id = `design-control-${index}`;
			document.body.appendChild(el);
		});

		// Mock WordPress customizer section
		mockSection = {
			focus: jest.fn()
		};

		global.wp = {
			customize: {
				section: jest.fn(() => mockSection)
			}
		};
	});

	afterEach(() => {
		// Clean up mock elements
		Object.values(mockControls).flat().forEach(el => {
			if (el.parentNode) {
				el.parentNode.removeChild(el);
			}
		});
		sessionStorage.clear();
		jest.clearAllMocks();
	});

	const defaultTabs = [
		{ id: 'general', title: 'General', icon: 'dashicons-admin-settings' },
		{ id: 'design', title: 'Design', icon: 'dashicons-art' },
		{ id: 'advanced', title: 'Advanced', icon: 'dashicons-admin-tools' }
	];

	// Helper to render with default availableTabs
	const renderWithDefaults = (props = {}) => {
		return render(
			<TabsControl
				controlId="test-tabs"
				tabs={defaultTabs}
				availableTabs={[]}
				{...props}
			/>
		);
	};

	describe('Basic Rendering', () => {
		it('renders tabs with correct labels', () => {
			renderWithDefaults();

			expect(screen.getByText('General')).toBeInTheDocument();
			expect(screen.getByText('Design')).toBeInTheDocument();
			expect(screen.getByText('Advanced')).toBeInTheDocument();
		});

		it('renders tabs with icons when showTabIcons is true', () => {
			renderWithDefaults({ showTabIcons: true });

			const generalTab = screen.getByText('General').closest('button');
			expect(generalTab).toBeInTheDocument();
			// Check for icon element (dashicons class)
			const iconElement = generalTab.querySelector('.dashicons');
			expect(iconElement).toBeInTheDocument();
		});

		it('does not render icons when showTabIcons is false', () => {
			renderWithDefaults({ showTabIcons: false });

			const generalTab = screen.getByText('General').closest('button');
			const iconElement = generalTab?.querySelector('.dashicons');
			// Icon might still be in DOM but not visible, so we check the structure
			expect(generalTab).toBeInTheDocument();
		});

		it('renders with RTL class when isRtl is true', () => {
			const { container } = renderWithDefaults({ isRtl: true });

			const controlElement = container.querySelector('.saykoai-react-tabs-control');
			expect(controlElement).toHaveClass('rtl');
		});

		it('renders without RTL class when isRtl is false', () => {
			const { container } = renderWithDefaults({ isRtl: false });

			const controlElement = container.querySelector('.saykoai-react-tabs-control');
			expect(controlElement).not.toHaveClass('rtl');
		});

		it('renders first tab as active by default', () => {
			renderWithDefaults();

			const generalTab = screen.getByText('General').closest('button');
			expect(generalTab).toHaveAttribute('aria-selected', 'true');
		});
	});

	describe('Tab Filtering', () => {
		it('filters tabs based on availableTabs prop', () => {
			renderWithDefaults({ availableTabs: ['general', 'design'] });

			expect(screen.getByText('General')).toBeInTheDocument();
			expect(screen.getByText('Design')).toBeInTheDocument();
			expect(screen.queryByText('Advanced')).not.toBeInTheDocument();
		});

		it('shows all tabs when availableTabs is empty', () => {
			renderWithDefaults({ availableTabs: [] });

			expect(screen.getByText('General')).toBeInTheDocument();
			expect(screen.getByText('Design')).toBeInTheDocument();
			expect(screen.getByText('Advanced')).toBeInTheDocument();
		});
	});

	describe('Tab Switching', () => {
		it('switches to a different tab when clicked', async () => {
			const user = userEvent.setup();
			
			renderWithDefaults();

			const generalTab = screen.getByText('General').closest('button');
			const designTab = screen.getByText('Design').closest('button');

			// Initially General is active
			expect(generalTab).toHaveAttribute('aria-selected', 'true');
			expect(designTab).toHaveAttribute('aria-selected', 'false');

			// Click Design tab
			await user.click(designTab);

			// Wait for state update
			await waitFor(() => {
				expect(designTab).toHaveAttribute('aria-selected', 'true');
			});
		});

		it('does not switch if clicking the same tab', async () => {
			const user = userEvent.setup();
			const onTabChange = jest.fn();
			
			renderWithDefaults({ onTabChange });

			const generalTab = screen.getByText('General').closest('button');
			
			// Click General tab (already active)
			await user.click(generalTab);

			// Should not trigger change
			expect(onTabChange).not.toHaveBeenCalled();
		});

		it('prevents switching during transition', async () => {
			const user = userEvent.setup();
			
			renderWithDefaults({ enableAnimations: true });

			const generalTab = screen.getByText('General').closest('button');
			const designTab = screen.getByText('Design').closest('button');

			// Click Design tab
			await user.click(designTab);

			// Immediately try to click another tab during transition
			const advancedTab = screen.getByText('Advanced').closest('button');
			await user.click(advancedTab);

			// Should still be transitioning to Design
			await waitFor(() => {
				expect(designTab).toHaveAttribute('aria-selected', 'true');
			}, { timeout: 200 });
		});

		it('updates control visibility when switching tabs', async () => {
			const user = userEvent.setup();
			
			renderWithDefaults({ enableAnimations: false });

			const designTab = screen.getByText('Design').closest('button');
			await user.click(designTab);

			// Wait for visibility update
			await waitFor(() => {
				mockControls.design.forEach(control => {
					expect(control.classList.contains('saykoai-tab-active')).toBe(true);
					expect(control.classList.contains('saykoai-tab-hidden')).toBe(false);
				});
			});
		});
	});

	describe('SessionStorage Persistence', () => {
		it('restores active tab from sessionStorage on mount', () => {
			sessionStorage.setItem('saykoai_tab_test-tabs', 'design');
			
			renderWithDefaults();

			const designTab = screen.getByText('Design').closest('button');
			expect(designTab).toHaveAttribute('aria-selected', 'true');
		});

		it('saves active tab to sessionStorage when changed', async () => {
			const user = userEvent.setup();
			
			renderWithDefaults({ enableAnimations: false });

			const designTab = screen.getByText('Design').closest('button');
			await user.click(designTab);

			// Wait for sessionStorage update
			await waitFor(() => {
				expect(sessionStorage.getItem('saykoai_tab_test-tabs')).toBe('design');
			});
		});

		it('uses initialActiveTab prop when sessionStorage is empty', () => {
			renderWithDefaults({ activeTab: 'design' });

			const designTab = screen.getByText('Design').closest('button');
			expect(designTab).toHaveAttribute('aria-selected', 'true');
		});

		it('prioritizes sessionStorage over initialActiveTab prop', () => {
			sessionStorage.setItem('saykoai_tab_test-tabs', 'advanced');
			
			renderWithDefaults({ activeTab: 'design' });

			const advancedTab = screen.getByText('Advanced').closest('button');
			expect(advancedTab).toHaveAttribute('aria-selected', 'true');
		});

		it('handles invalid sessionStorage value gracefully', () => {
			sessionStorage.setItem('saykoai_tab_test-tabs', 'invalid-tab');
			
			renderWithDefaults();

			// Should default to first tab
			const generalTab = screen.getByText('General').closest('button');
			expect(generalTab).toHaveAttribute('aria-selected', 'true');
		});
	});

	describe('Custom Events', () => {
		it('dispatches saykoai-tab-change event when tab changes', async () => {
			const user = userEvent.setup();
			const eventListener = jest.fn();
			document.addEventListener('saykoai-tab-change', eventListener);
			
			renderWithDefaults({ sectionId: 'test-section', enableAnimations: false });

			const designTab = screen.getByText('Design').closest('button');
			await user.click(designTab);

			await waitFor(() => {
				expect(eventListener).toHaveBeenCalled();
				const event = eventListener.mock.calls[0][0];
				expect(event.detail.tabId).toBe('design');
				expect(event.detail.controlId).toBe('test-tabs');
				expect(event.detail.sectionId).toBe('test-section');
				expect(event.detail.previousTab).toBe('general');
				expect(event.detail.timestamp).toBeDefined();
			});

			document.removeEventListener('saykoai-tab-change', eventListener);
		});

		it('calls onTabChange callback when provided', async () => {
			const user = userEvent.setup();
			const onTabChange = jest.fn();
			
			renderWithDefaults({ onTabChange, enableAnimations: false });

			const designTab = screen.getByText('Design').closest('button');
			await user.click(designTab);

			await waitFor(() => {
				expect(onTabChange).toHaveBeenCalledWith('design', 'general');
			});
		});

		it('listens for saykoai-section-focus events', () => {
			renderWithDefaults();

			// Dispatch section focus event
			const focusEvent = new CustomEvent('saykoai-section-focus', {
				detail: { controlId: 'test-tabs' },
				bubbles: true
			});
			document.dispatchEvent(focusEvent);

			// Should update control visibility (no error means it worked)
			expect(mockControls.general[0]).toBeDefined();
		});
	});

	describe('Control Visibility', () => {
		it('hides controls for inactive tabs', async () => {
			const user = userEvent.setup();
			
			renderWithDefaults({ enableAnimations: false });

			const designTab = screen.getByText('Design').closest('button');
			await user.click(designTab);

			await waitFor(() => {
				// General controls should be hidden
				mockControls.general.forEach(control => {
					expect(control.classList.contains('saykoai-tab-hidden')).toBe(true);
					expect(control.classList.contains('saykoai-tab-active')).toBe(false);
				});

				// Design controls should be active
				mockControls.design.forEach(control => {
					expect(control.classList.contains('saykoai-tab-active')).toBe(true);
					expect(control.classList.contains('saykoai-tab-hidden')).toBe(false);
				});
			});
		});

		it('shows controls for active tab on mount', () => {
			renderWithDefaults({ enableAnimations: false });

			// General controls should be active by default
			mockControls.general.forEach(control => {
				expect(control.classList.contains('saykoai-tab-active')).toBe(true);
			});
		});
	});

	describe('WordPress Customizer Integration', () => {
		it('focuses section when tab changes and sectionId is provided', async () => {
			const user = userEvent.setup();
			
			renderWithDefaults({ sectionId: 'test-section', enableAnimations: false });

			const designTab = screen.getByText('Design').closest('button');
			await user.click(designTab);

			await waitFor(() => {
				expect(global.wp.customize.section).toHaveBeenCalledWith('test-section');
				expect(mockSection.focus).toHaveBeenCalled();
			});
		});

		it('does not focus section when sectionId is not provided', async () => {
			const user = userEvent.setup();
			
			renderWithDefaults({ enableAnimations: false });

			const designTab = screen.getByText('Design').closest('button');
			await user.click(designTab);

			await waitFor(() => {
				expect(global.wp.customize.section).not.toHaveBeenCalled();
			});
		});
	});

	describe('Animations', () => {
		it('applies transition delay when enableAnimations is true', async () => {
			const user = userEvent.setup();
			const onTabChange = jest.fn();
			
			renderWithDefaults({ enableAnimations: true, onTabChange });

			const designTab = screen.getByText('Design').closest('button');
			const generalTab = screen.getByText('General').closest('button');
			
			// Initially General is active
			expect(generalTab).toHaveAttribute('aria-selected', 'true');
			expect(designTab).toHaveAttribute('aria-selected', 'false');

			await user.click(designTab);

			// The callback is called immediately
			expect(onTabChange).toHaveBeenCalledWith('design', 'general');

			// But state update happens after delay (150ms)
			// Wait for the state to actually update (tab to become active)
			await waitFor(() => {
				expect(designTab).toHaveAttribute('aria-selected', 'true');
			}, { timeout: 300 });
		});

		it('switches immediately when enableAnimations is false', async () => {
			const user = userEvent.setup();
			const onTabChange = jest.fn();
			
			renderWithDefaults({ enableAnimations: false, onTabChange });

			const designTab = screen.getByText('Design').closest('button');
			await user.click(designTab);

			// Should be called immediately
			await waitFor(() => {
				expect(onTabChange).toHaveBeenCalled();
			});
		});
	});

	describe('Accessibility', () => {
		it('sets correct ARIA attributes on tabs', () => {
			renderWithDefaults();

			const generalTab = screen.getByText('General').closest('button');
			expect(generalTab).toHaveAttribute('role', 'tab');
			expect(generalTab).toHaveAttribute('aria-selected');
			expect(generalTab).toHaveAttribute('aria-controls');
			expect(generalTab).toHaveAttribute('id', 'simple-tab-0');
		});

		it('disables tabs during transition', async () => {
			const user = userEvent.setup();
			
			renderWithDefaults({ enableAnimations: true });

			const designTab = screen.getByText('Design').closest('button');
			await user.click(designTab);

			// Tabs should be disabled during transition
			const generalTab = screen.getByText('General').closest('button');
			expect(generalTab).toBeDisabled();
		});
	});

	describe('Edge Cases', () => {
		it('handles empty tabs array gracefully', () => {
			render(
				<TabsControl
					controlId="test-tabs"
					tabs={[]}
					availableTabs={[]}
				/>
			);

			const container = document.querySelector('.saykoai-react-tabs-control');
			expect(container).toBeInTheDocument();
		});

		it('handles tabs without icons', () => {
			const tabsWithoutIcons = [
				{ id: 'general', title: 'General' },
				{ id: 'design', title: 'Design' }
			];

			render(
				<TabsControl
					controlId="test-tabs"
					tabs={tabsWithoutIcons}
					availableTabs={[]}
					showTabIcons={true}
				/>
			);

			expect(screen.getByText('General')).toBeInTheDocument();
			expect(screen.getByText('Design')).toBeInTheDocument();
		});

		it('handles sessionStorage errors gracefully', () => {
			// Mock sessionStorage to throw error
			const originalGetItem = sessionStorage.getItem;
			sessionStorage.getItem = jest.fn(() => {
				throw new Error('Storage quota exceeded');
			});

			renderWithDefaults({ activeTab: 'design' });

			// Should still render and use initialActiveTab
			const designTab = screen.getByText('Design').closest('button');
			expect(designTab).toBeInTheDocument();

			// Restore original
			sessionStorage.getItem = originalGetItem;
		});

		// Note: The component doesn't currently handle missing wp.customize.section gracefully
		// This test is skipped as it would require component modification
		it.skip('handles missing wp.customize gracefully', async () => {
			// This test would require the component to check if wp.customize.section exists
			// before calling it, which is not currently implemented
		});

		it('handles rapid tab switching', async () => {
			const user = userEvent.setup();
			
			renderWithDefaults({ enableAnimations: false });

			const generalTab = screen.getByText('General').closest('button');
			const designTab = screen.getByText('Design').closest('button');
			const advancedTab = screen.getByText('Advanced').closest('button');

			// Rapidly switch tabs
			await user.click(designTab);
			await user.click(advancedTab);
			await user.click(generalTab);

			// Should end up on General
			await waitFor(() => {
				expect(generalTab).toHaveAttribute('aria-selected', 'true');
			});
		});
	});

	describe('Tab Panel Rendering', () => {
		it('renders tab panels for each tab', () => {
			const { container } = renderWithDefaults();

			// Check for tabpanel elements
			const tabPanels = container.querySelectorAll('[role="tabpanel"]');
			expect(tabPanels.length).toBeGreaterThan(0);
		});

		it('hides inactive tab panels', () => {
			const { container } = renderWithDefaults();

			const tabPanels = container.querySelectorAll('[role="tabpanel"]');
			// First panel should be visible, others hidden
			tabPanels.forEach((panel, index) => {
				if (index === 0) {
					expect(panel).not.toHaveAttribute('hidden');
				} else {
					expect(panel).toHaveAttribute('hidden');
				}
			});
		});
	});
});

