/**
 * Thin wrapper around :root CSS custom properties (testable, single responsibility).
 *
 * @package SaykoAI
 */
export class CssRoot {
    /**
     * @param {HTMLElement} [root]
     */
    constructor(root = typeof document !== 'undefined' ? document.documentElement : null) {
        this.root = root;
    }

    /**
     * @param {string} name
     * @param {string} value
     */
    set(name, value) {
        if (this.root) {
            this.root.style.setProperty(name, value);
        }
    }

    /**
     * @param {string} name
     */
    remove(name) {
        if (this.root) {
            this.root.style.removeProperty(name);
        }
    }
}
