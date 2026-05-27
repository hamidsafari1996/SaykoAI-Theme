/**
 * Registry for preview bindings (single responsibility: manage binding execution).
 *
 * @package SaykoAI
 */

export class PreviewBindingRegistry {
    /**
     * @param {object} wp
     * @param {object} services
     */
    constructor(wp, services = {}) {
        this.wp = wp;
        this.services = services;
        this.bindings = [];
    }

    /**
     * @param {string} name
     * @param {(context: {wp: object} & object) => void} handler
     * @returns {PreviewBindingRegistry}
     */
    register(name, handler) {
        this.bindings.push({ name, handler });
        return this;
    }

    run() {
        const context = { wp: this.wp, ...this.services };
        this.bindings.forEach(({ name, handler }) => {
            try {
                handler(context);
            } catch (error) {
                console.error(`[SaykoAI Preview] ${name} binding failed:`, error);
            }
        });
    }
}
