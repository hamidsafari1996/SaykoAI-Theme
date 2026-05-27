
/**
 * @param {object} wp
 */
export function registerLlmSingleChatPreview(wp) {
    wp.customize('llm_single_chat_layout', (value) => {
        value.bind((newValue) => {
            try {
                const layoutData = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                const layout = layoutData && layoutData.selected ? layoutData.selected : 'wide';

                document.documentElement.style.setProperty(
                    '--theme-customizer-llm-single-chat-layout',
                    layout
                );

                const wrapper = document.querySelector('.single-chat-wrapper');
                if (wrapper) {
                    wrapper.classList.remove('layout-narrow', 'layout-wide', 'layout-none');
                    wrapper.classList.add(`layout-${layout}`);
                }
            } catch (e) {
                console.error('Error updating LLM single chat layout:', e);
            }
        });
    });
}
