(function() {
    'use strict';

    const { registerPlugin } = wp.plugins;
    const { SelectControl, ToggleControl } = wp.components;
    const { __ } = wp.i18n;
    const { createElement: el, Component } = wp.element;
    const { useSelect, useDispatch } = wp.data;

    // Error boundary to catch render errors (e.g. when Options opens from block settings)
    class PluginSidebarErrorBoundary extends Component {
        constructor(props) {
            super(props);
            this.state = { hasError: false };
        }
        static getDerivedStateFromError() {
            return { hasError: true };
        }
        render() {
            if (this.state.hasError) {
                return null;
            }
            return this.props.children;
        }
    }

    const ICON = el('svg', {
        width: 24,
        height: 24,
        viewBox: '0 0 66 66',
        fill: 'none',
        xmlns: 'http://www.w3.org/2000/svg',
        role: 'img',
        'aria-hidden': true
    }, [
        el('circle', { cx: 33, cy: 33, r: 33, fill: '#000' }),
        el('path', {
            d: 'M32.6432 50.288C31.7152 50.288 30.7552 50.256 29.7632 50.192C28.8032 50.16 27.8112 50.096 26.7872 50C25.7952 49.872 24.8512 49.744 23.9552 49.616C23.0592 49.456 22.2432 49.28 21.5072 49.088V43.472C22.4672 43.568 23.5552 43.648 24.7712 43.712C25.9872 43.776 27.2512 43.824 28.5632 43.856C29.8752 43.888 31.1232 43.904 32.3072 43.904C33.5232 43.904 34.5632 43.808 35.4272 43.616C36.3232 43.392 37.0112 43.024 37.4912 42.512C37.9712 41.968 38.2112 41.232 38.2112 40.304V39.008C38.2112 37.952 37.8912 37.152 37.2512 36.608C36.6432 36.032 35.7632 35.744 34.6112 35.744H31.5872C28.1952 35.744 25.5872 35.008 23.7632 33.536C21.9712 32.032 21.0752 29.488 21.0752 25.904V24.176C21.0752 20.72 22.0672 18.192 24.0512 16.592C26.0352 14.992 28.8672 14.192 32.5472 14.192C33.8592 14.192 35.1552 14.256 36.4352 14.384C37.7472 14.512 38.9952 14.672 40.1792 14.864C41.3952 15.024 42.4352 15.2 43.2992 15.392V21.008C41.8272 20.912 40.1792 20.816 38.3552 20.72C36.5632 20.624 34.8992 20.576 33.3632 20.576C32.2752 20.576 31.2992 20.688 30.4352 20.912C29.6032 21.104 28.9632 21.488 28.5152 22.064C28.0672 22.64 27.8432 23.456 27.8432 24.512V25.472C27.8432 26.72 28.1952 27.616 28.8992 28.16C29.6032 28.704 30.6432 28.976 32.0192 28.976H35.5232C37.6672 28.976 39.4272 29.376 40.8032 30.176C42.2112 30.944 43.2512 32.016 43.9232 33.392C44.6272 34.768 44.9792 36.336 44.9792 38.096V40.112C44.9792 42.896 44.4512 45.024 43.3952 46.496C42.3712 47.968 40.9312 48.976 39.0752 49.52C37.2512 50.032 35.1072 50.288 32.6432 50.288Z',
            fill: '#fff'
        })
    ]);

    const TemplateSettingsContent = () => {
        const { editPost } = useDispatch('core/editor');

        const postType = useSelect(function(select) {
            return select('core/editor').getCurrentPostType();
        }, []);

        if (postType !== 'saykoai_template' && postType !== 'post' && postType !== 'page') {
            return null;
        }

        const driverType = useSelect(function(select) {
            if (postType !== 'saykoai_template') {
                return '';
            }
            const meta = select('core/editor').getEditedPostAttribute('meta') || {};
            return meta.saykoai_template_driver_type || '';
        }, [postType]);

        const isPostOrPage = postType === 'post' || postType === 'page';

        const disableHeader = useSelect(function(select) {
            if (!isPostOrPage) {
                return false;
            }
            const meta = select('core/editor').getEditedPostAttribute('meta') || {};
            const value = meta.saykoai_disable_header;
            return value === true || value === '1' || value === 1;
        }, [postType, isPostOrPage]);

        const disableFooter = useSelect(function(select) {
            if (!isPostOrPage) {
                return false;
            }
            const meta = select('core/editor').getEditedPostAttribute('meta') || {};
            const value = meta.saykoai_disable_footer;
            return value === true || value === '1' || value === 1;
        }, [postType, isPostOrPage]);

        const widthMode = useSelect(function(select) {
            if (!isPostOrPage) {
                return 'customizer';
            }
            const meta = select('core/editor').getEditedPostAttribute('meta') || {};
            const value = meta.saykoai_width_mode;
            return value === 'blocks' ? 'blocks' : 'customizer';
        }, [postType, isPostOrPage]);

        const paddingMode = useSelect(function(select) {
            if (!isPostOrPage) {
                return 'theme';
            }
            const meta = select('core/editor').getEditedPostAttribute('meta') || {};
            const value = meta.saykoai_padding_mode;
            return value === 'none' ? 'none' : 'theme';
        }, [postType, isPostOrPage]);

        const disableSidebar = useSelect(function(select) {
            if (!isPostOrPage) {
                return false;
            }
            const meta = select('core/editor').getEditedPostAttribute('meta') || {};
            const value = meta.saykoai_disable_sidebar;
            return value === true || value === '1' || value === 1;
        }, [postType, isPostOrPage]);

        const updateDriverType = function(value) {
            editPost({ meta: { saykoai_template_driver_type: value } });
        };

        const updateDisableHeader = function(value) {
            editPost({ meta: { saykoai_disable_header: value } });
        };

        const updateDisableFooter = function(value) {
            editPost({ meta: { saykoai_disable_footer: value } });
        };

        const updateWidthMode = function(value) {
            editPost({ meta: { saykoai_width_mode: value === 'blocks' ? 'blocks' : 'customizer' } });
        };

        const updatePaddingMode = function(value) {
            editPost({ meta: { saykoai_padding_mode: value === 'none' ? 'none' : 'theme' } });
        };

        const updateDisableSidebar = function(value) {
            editPost({ meta: { saykoai_disable_sidebar: value } });
        };

        const fields = [];

        if (postType === 'saykoai_template') {
            fields.push(
                el(SelectControl, {
                    label: __('Driver Type', 'saykoai'),
                    value: driverType,
                    options: [
                        { label: __('Select...', 'saykoai'), value: '' },
                        { label: __('Header', 'saykoai'), value: 'header' },
                        { label: __('Footer', 'saykoai'), value: 'footer' },
                        { label: __('Sidebar', 'saykoai'), value: 'sidebar' },
                        { label: __('Side Panel', 'saykoai'), value: 'side_panel' },
                        { label: __('Single Post', 'saykoai'), value: 'single_post' },
                        { label: __('Single Chat', 'saykoai'), value: 'single_chat' },
                        { label: __('Layout', 'saykoai'), value: 'layout' },
                    ],
                    onChange: updateDriverType,
                    __nextHasNoMarginBottom: true
                })
            );
        }

        if (isPostOrPage) {
            fields.push(
                el(ToggleControl, {
                    label: __('Disable Header', 'saykoai'),
                    checked: disableHeader,
                    onChange: updateDisableHeader,
                    __nextHasNoMarginBottom: false
                }),
                el(ToggleControl, {
                    label: __('Disable Footer', 'saykoai'),
                    checked: disableFooter,
                    onChange: updateDisableFooter,
                    __nextHasNoMarginBottom: false
                }),
                el(ToggleControl, {
                    label: __('Let blocks control width', 'saykoai'),
                    checked: widthMode === 'blocks',
                    onChange: function(checked) {
                        updateWidthMode(checked ? 'blocks' : 'customizer');
                    },
                    __nextHasNoMarginBottom: false
                }),
                el(ToggleControl, {
                    label: __('Remove page padding', 'saykoai'),
                    checked: paddingMode === 'none',
                    onChange: function(checked) {
                        updatePaddingMode(checked ? 'none' : 'theme');
                    },
                    __nextHasNoMarginBottom: false
                }),
                el(ToggleControl, {
                    label: __('Disable sidebar', 'saykoai'),
                    checked: disableSidebar,
                    onChange: updateDisableSidebar,
                    __nextHasNoMarginBottom: true
                })
            );
        }

        if (!fields.length) {
            return null;
        }

        return el('div', { className: 'saykoai-template-settings-content' }, fields);
    };

    const TemplateSettingsSidebar = () => {
        const PluginSidebar = (wp.editPost && wp.editPost.PluginSidebar) ||
            (wp.editor && wp.editor.PluginSidebar);
        if (!PluginSidebar || typeof PluginSidebar !== 'function') {
            return null;
        }

        const postType = useSelect(function(select) {
            return select('core/editor').getCurrentPostType();
        }, []);

        if (postType !== 'saykoai_template' && postType !== 'post' && postType !== 'page') {
            return null;
        }

        return el(
            PluginSidebar,
            {
                name: 'saykoai-template-settings-sidebar',
                title: __('Template Settings', 'saykoai'),
                icon: ICON
            },
            el(TemplateSettingsContent)
        );
    };

    registerPlugin('saykoai-template-settings', {
        render: function() {
            return el(PluginSidebarErrorBoundary, null, el(TemplateSettingsSidebar));
        },
        icon: ICON
    });
})();
