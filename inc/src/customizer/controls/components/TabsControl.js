/**
 * Material-UI Tabs Control Component for WordPress Customizer
 * 
 * @package SaykoAI
 */

import { useState, useEffect, useRef } from '@wordpress/element';
import { __ } from '@wordpress/i18n';

// Material-UI Components (assuming they're available)
// If Material-UI is installed, these imports should work
let Box, Tabs, Tab, TabPanel, Fade;

try {
    // Try to import Material-UI components
    const mui = window.MaterialUI || window.MUI;
    if (mui) {
        Box = mui.Box;
        Tabs = mui.Tabs;
        Tab = mui.Tab;
        TabPanel = mui.TabPanel;
        Fade = mui.Fade;
    }
} catch (e) {
    // Fallback to custom implementation if Material-UI is not available
}

/**
 * Custom Tab Panel component for when Material-UI is not available
 */
const CustomTabPanel = ({ children, value, index, ...other }) => {
    return (
        <div
            role="tabpanel"
            hidden={value !== index}
            id={`simple-tabpanel-${index}`}
            aria-labelledby={`simple-tab-${index}`}
            {...other}
            className={`${value === index ? 'block' : 'hidden'} animate-fadeIn`}
        >
            {value === index && children}
        </div>
    );
};

/**
 * Accessibility props for tabs
 */
function a11yProps(index) {
    return {
        id: `simple-tab-${index}`,
        'aria-controls': `simple-tabpanel-${index}`,
    };
}

/**
 * Material-UI Tabs Control Component
 * 
 * @param {Object} props Component props
 * @returns {JSX.Element} Component
 */
const TabsControl = ({ 
    controlId, 
    sectionId,
    tabs,
    activeTab: initialActiveTab,
    availableTabs,
    isRtl,
    children,
    enableAnimations = true,
    showTabIcons = true,
    onTabChange = null
}) => {
    const [activeTab, setActiveTab] = useState(0); // Material-UI uses numeric indices
    const [isTransitioning, setIsTransitioning] = useState(false);
    const contentRef = useRef(null);
    
    // Filter tabs to only show available ones
    const filteredTabs = tabs.filter(tab => 
        !availableTabs.length || availableTabs.includes(tab.id)
    );

    // Convert tab ID to index and vice versa
    const getTabIndex = (tabId) => filteredTabs.findIndex(tab => tab.id === tabId);
    const getTabId = (index) => filteredTabs[index]?.id || '';

    // Initialize with the value from sessionStorage or default
    useEffect(() => {
        let initialIndex = 0;
        
        // Try to restore tab state from sessionStorage first
        try {
            const storedTab = sessionStorage.getItem(`saykoai_tab_${controlId}`);
            if (storedTab && filteredTabs.some(tab => tab.id === storedTab)) {
                initialIndex = getTabIndex(storedTab);
            } else if (initialActiveTab) {
                initialIndex = getTabIndex(initialActiveTab);
            }
        } catch (e) {
            // Silently fail if sessionStorage is not available
            if (initialActiveTab) {
                initialIndex = getTabIndex(initialActiveTab);
            }
        }
        
        setActiveTab(initialIndex);
        updateControlVisibility(getTabId(initialIndex));
    }, [initialActiveTab]);

    // Listen for section focus events to restore tab visibility
    useEffect(() => {
        const handleSectionFocus = (event) => {
            if (event.detail && event.detail.controlId === controlId) {
                const currentTabId = getTabId(activeTab);
                if (currentTabId) {
                    updateControlVisibility(currentTabId);
                }
            }
        };

        document.addEventListener('saykoai-section-focus', handleSectionFocus);
        
        return () => {
            document.removeEventListener('saykoai-section-focus', handleSectionFocus);
        };
    }, [activeTab, controlId]);

    // Handle tab change
    const handleTabChange = (event, newValue) => {
        if (activeTab === newValue || isTransitioning) return;
        
        const newTabId = getTabId(newValue);
        const currentTabId = getTabId(activeTab);
        
        if (enableAnimations) {
            setIsTransitioning(true);
            setTimeout(() => {
                setActiveTab(newValue);
                updateControlVisibility(newTabId);
                setIsTransitioning(false);
            }, 150);
        } else {
            setActiveTab(newValue);
            updateControlVisibility(newTabId);
        }
        
        // Focus on the section if provided
        if (sectionId) {
            wp.customize.section(sectionId).focus();
        }
        
        // Dispatch custom event for other controls to listen to
        const event_detail = new CustomEvent('saykoai-tab-change', {
            detail: { 
                tabId: newTabId, 
                controlId, 
                sectionId,
                previousTab: currentTabId,
                timestamp: Date.now()
            },
            bubbles: true
        });
        document.dispatchEvent(event_detail);
        
        // Call custom change handler if provided
        if (onTabChange && typeof onTabChange === 'function') {
            onTabChange(newTabId, currentTabId);
        }
        
        // Scroll to top of content area for better UX
        if (contentRef.current) {
            contentRef.current.scrollTop = 0;
        }
        
        // Store the active tab in sessionStorage to persist during customizer session
        try {
            sessionStorage.setItem(`saykoai_tab_${controlId}`, newTabId);
        } catch (e) {
            // Silently fail if sessionStorage is not available
        }
    };
    
    // Enhanced control visibility with smooth animations
    const updateControlVisibility = (tabId) => {
        filteredTabs.forEach(tab => {
            document.querySelectorAll(`.saykoai-tab-${tab.id}`).forEach(control => {
                control.classList.remove('saykoai-tab-active');
                control.classList.add('saykoai-tab-hidden');
            });
        });
    
        document.querySelectorAll(`.saykoai-tab-${tabId}`).forEach(control => {
            control.classList.remove('saykoai-tab-hidden');
            control.classList.add('saykoai-tab-active');
        });
    };

    // Show controls for the active tab with fade-in effect
    const showControls = (tabId) => {
        
        // Show controls for the active tab with fade-in effect
        setTimeout(() => {
            const activeControls = document.querySelectorAll(`.saykoai-tab-${tabId}`);
            activeControls.forEach((control, index) => {
                control.style.display = 'block';
                control.classList.add('saykoai-tab-active');
                
                if (enableAnimations) {
                    // Stagger the animations for a smoother effect
                    setTimeout(() => {
                        control.style.opacity = '1';
                        control.style.transform = 'translateY(0)';
                    }, index * 50);
                }
            });
        }, enableAnimations ? 150 : 0);
    };
    
    // Render Material-UI Tabs if available, fallback to custom implementation
    const renderTabs = () => {
        if (Box && Tabs && Tab) {
            // Material-UI implementation
            return (
                <Box sx={{ borderBottom: 1, borderColor: 'divider', marginBottom: 2 }}>
                    <Tabs 
                        value={activeTab} 
                        onChange={handleTabChange} 
                        aria-label={__('Settings tabs', 'saykoai')}
                        variant="fullWidth"
                        sx={{ minHeight: 48 }}
                    >
                        {filteredTabs.map((tab, index) => (
                            <Tab 
                                key={tab.id}
                                label={
                                    <div className="flex items-center gap-2">
                                        {showTabIcons && tab.icon && (
                                            <span className={`dashicons ${tab.icon} text-base`}></span>
                                        )}
                                        <span>{tab.title}</span>
                                    </div>
                                }
                                disabled={isTransitioning}
                                {...a11yProps(index)}
                                sx={{ 
                                    minHeight: 48,
                                    textTransform: 'none',
                                    fontSize: '14px',
                                    fontWeight: 500
                                }}
                            />
                        ))}
                    </Tabs>
                </Box>
            );
        } else {
            // Fallback custom implementation
            return (
                <div className="saykoai-custom-tabs">
                    <div className="saykoai-tab-list flex mb-4" role="tablist">
                        {filteredTabs.map((tab, index) => (
                            <button
                                key={tab.id}
                                type="button"
                                className={`saykoai-tab flex-1 py-3 px-4 ${activeTab === index ? 'bg-transparent border-t-2 border-[#66c71c] border-b-0 text-gray-700 dark:text-[#dcdee0] font-medium' : 'bg-gray-200 dark:bg-[#4d4e51] border-1 border-gray-300 text-gray-600 dark:text-[#dcdee0] font-normal'} cursor-${isTransitioning ? 'not-allowed' : 'pointer'} text-sm flex items-center justify-center gap-2 transition-all duration-200 ease-in-out`}
                                onClick={() => handleTabChange(null, index)}
                                role="tab"
                                aria-selected={activeTab === index}
                                aria-controls={`simple-tabpanel-${index}`}
                                id={`simple-tab-${index}`}
                                disabled={isTransitioning}
                            >
                                {showTabIcons && tab.icon && (
                                    <span className={`dashicons ${tab.icon} text-base`}></span>
                                )}
                                <span>{tab.title}</span>
                            </button>
                        ))}
                    </div>
                </div>
            );
        }
    };

    // Render tab panels
    const renderTabPanels = () => {
        const TabPanelComponent = (TabPanel || CustomTabPanel);
        
        return filteredTabs.map((tab, index) => (
            <TabPanelComponent key={tab.id} value={activeTab} index={index} />
        ));
    };

    return (
        <div 
            className={`saykoai-react-tabs-control w-full${isRtl ? ' rtl' : ''}`}
            ref={contentRef}
        >
            {renderTabs()}
            {renderTabPanels()}
            {/* Removed <style jsx> block, all styles are now Tailwind classes */}
        </div>
    );
};

export default TabsControl; 