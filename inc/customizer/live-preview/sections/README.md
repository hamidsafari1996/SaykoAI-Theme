# Dynamic CSS Sections

Each section file generates CSS variables for its corresponding customizer settings. The main `dynamic-styles.php` loads helpers and section files, then concatenates their output.

## Structure

- **helpers.php** – Shared extraction functions (`saykoai_extract_number`, `saykoai_extract_unit`, etc.)
- **sections/general/** – Layout, colors, typography, buttons, header, footer, sidebar, etc. (alongside `inc/customizer/options/general/`)
- **sections/post-types/** – Single post, categories, search, author, pages (alongside `inc/customizer/options/post-types/`)
- **sections/PMPro/** – Limit popup, login page, blocks, blocks-button, blocks-tag-a, tables, success tag (alongside `inc/customizer/options/PMPro/`)

## Section Conventions

1. **`:root` sections** (layout, colors, typography, etc.) – Return inner content only (` --var: value;`). The main file wraps them in `:root { }`.
2. **Standalone PMPro sections** – Return full rules (e.g. `\n:root { --var: value; }` or `.class { }`).
3. Each section defines a function `saykoai_dynamic_css_<section>()` that returns the CSS string.

## Implemented

- `sections/general/layout.php` – `saykoai_dynamic_css_layout()`
- `sections/general/colors.php` – `saykoai_dynamic_css_colors()`
- `sections/general/typography.php` – `saykoai_dynamic_css_typography()`
- `sections/general/buttons.php` – `saykoai_dynamic_css_buttons()`
- `sections/general/scroll-to-top.php` – `saykoai_dynamic_css_scroll_to_top()`
- `sections/general/breadcrumbs.php` – `saykoai_dynamic_css_breadcrumbs()`
- `sections/general/header.php` – `saykoai_dynamic_css_header()`
- `sections/general/footer.php` – `saykoai_dynamic_css_footer()`
- `sections/general/sidebar.php` – `saykoai_dynamic_css_sidebar()`
- `sections/general/gutenberg-palette.php` – `saykoai_dynamic_css_gutenberg_palette()`
- `sections/post-types/single-post.php` – `saykoai_dynamic_css_single_post()`
- `sections/post-types/categories.php` – `saykoai_dynamic_css_categories()`
- `sections/post-types/author.php` – `saykoai_dynamic_css_author()`
- `sections/post-types/search.php` – `saykoai_dynamic_css_search()`
- `sections/post-types/pages.php` – `saykoai_dynamic_css_pages()`
- `sections/post-types/error-404.php` – `saykoai_dynamic_css_error_404()` (placeholder, no vars yet)
- `sections/llm/single-chat.php` – `saykoai_dynamic_css_llm_single_chat()`

- `sections/pmpro/general.php` – `saykoai_dynamic_css_pmpro_general()` (Limit Popup)
- `sections/pmpro/membership-login-page.php` – `saykoai_dynamic_css_pmpro_membership_login_page()`
- `sections/pmpro/blocks-general.php` – `saykoai_dynamic_css_pmpro_blocks_general()`
- `sections/pmpro/blocks-button.php` – `saykoai_dynamic_css_pmpro_blocks_button()`
- `sections/pmpro/blocks-tag-a.php` – `saykoai_dynamic_css_pmpro_blocks_tag_a()`
- `sections/pmpro/tables.php` – `saykoai_dynamic_css_pmpro_tables()`
- `sections/pmpro/success-tag.php` – `saykoai_dynamic_css_pmpro_success_tag()`
