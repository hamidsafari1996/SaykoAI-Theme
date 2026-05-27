<?php
/**
 * Group title
 *
 * @package SaykoAI
 */

/**
 * Implement group title
 */
class SaykoAI_Group_Title extends WP_Customize_Section {
    /**
     * Type of this section.
     *
     * @var string
     */
    public $type = 'saykoai-group-title';

    /**
     * Special categorization for the section.
     *
     * @var string
     */
    public $kind = 'default';

    /**
     * Output
     */
    public function render() {
        $description = $this->description;
        $class = 'accordion-section control-section control-section-' . esc_attr( $this->type ) . ' saykoai-group-title cannot-expand';

        if ('divider' === $this->kind) {
            $class = 'accordion-section control-section control-section-' . esc_attr( $this->type ) . ' saykoai-group-divider cannot-expand';
        }

        if ('option' === $this->kind) {
            $class = 'accordion-section control-section control-section-' . esc_attr( $this->type ) . ' saykoai-option-title cannot-expand';
        }

        ?>

        <li
            id="accordion-section-<?php echo esc_attr($this->id); ?>"
            class="<?php echo esc_attr($class); ?> py-6 px-3">
            <?php if (! empty($this->title) && strpos($this->title, '</div>') === false || $this->kind === 'divider') { ?>
            <h3 class="category-section-title dark:!text-saykoai-green font-medium" tabindex="-1">
                <?php echo esc_html( $this->title ); ?>
            </h3>
            <?php } else { ?>
                <?php echo esc_html( $this->title ); ?>
            <?php } ?>

            <?php if (! empty($description)) { ?>
                <span class="description"><?php echo esc_html($description); ?></span>
            <?php } ?>
        </li>
        <?php
    }
} 