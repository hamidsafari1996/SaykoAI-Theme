
/**
 * @param {object} wp
 */
export function registerNotificationsPreview(wp) {
    const applyResponsiveSides = (data, prefix) => {
        if (!data || !data._is_responsive) {
            return;
        }
        const devices = [
            ['desktop', ''],
            ['tablet', '-tablet'],
            ['mobile', '-mobile'],
        ];
        devices.forEach(([device, suffix]) => {
            const box = data[device];
            if (!box || typeof box !== 'object') {
                return;
            }
            const unit = box.unit || 'px';
            ['top', 'right', 'bottom', 'left'].forEach((side) => {
                if (box[side] !== undefined && !isNaN(parseFloat(box[side]))) {
                    document.documentElement.style.setProperty(
                        `--theme-customizer-${prefix}-${side}${suffix}`,
                        `${box[side]}${unit}`
                    );
                }
            });
        });
    };

    const applyResponsiveSpacingShorthand = (data, prefix) => {
        if (!data || !data._is_responsive) {
            return;
        }
        applyResponsiveSides(data, prefix);
        const devices = [
            ['desktop', ''],
            ['tablet', '-tablet'],
            ['mobile', '-mobile'],
        ];
        devices.forEach(([device, suffix]) => {
            const box = data[device];
            if (!box || typeof box !== 'object') {
                return;
            }
            const unit = box.unit || 'px';
            const top = box.top ?? 0;
            const right = box.right ?? 0;
            const bottom = box.bottom ?? 0;
            const left = box.left ?? 0;
            document.documentElement.style.setProperty(
                `--theme-customizer-${prefix}${suffix}`,
                `${top}${unit} ${right}${unit} ${bottom}${unit} ${left}${unit}`
            );
        });
    };

    const bindResponsiveSpacingSetting = (settingId, prefix, withShorthand = false) => {
        wp.customize(settingId, (setting) => {
            const update = (val) => {
                try {
                    const data = typeof val === 'string' ? JSON.parse(val) : val;
                    if (withShorthand) {
                        applyResponsiveSpacingShorthand(data, prefix);
                    } else {
                        applyResponsiveSides(data, prefix);
                    }
                } catch (_) {}
            };
            setting.bind(update);
            update(setting.get());
        });
    };

    const colorSettings = [
        ['notification_text_color', '--theme-customizer-notification-text-color'],
        ['notification_border_color', '--theme-customizer-notification-border-color'],
        ['notification_success_bg_color', '--theme-customizer-notification-success-bg-color'],
        ['notification_error_bg_color', '--theme-customizer-notification-error-bg-color'],
        ['notification_info_bg_color', '--theme-customizer-notification-info-bg-color'],
    ];

    colorSettings.forEach(([settingId, cssVar]) => {
        wp.customize(settingId, (value) => {
            value.bind((newValue) => {
                document.documentElement.style.setProperty(cssVar, newValue);
            });
        });
    });

    wp.customize('notification_border_style', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-notification-border-style', newValue);
        });
    });

    bindResponsiveSpacingSetting('notification_padding', 'notification-padding');
    bindResponsiveSpacingSetting('notification_border_width', 'notification-border-width', true);
    bindResponsiveSpacingSetting('notification_border_radius', 'notification-border-radius');
}
