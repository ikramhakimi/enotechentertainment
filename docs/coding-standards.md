# Coding Standards

## Purpose
This document defines project coding standards for consistency, readability, and maintainability.

## 1) PHP Standards

### 1.1 Variable Naming
- Use `snake_case` for PHP variable names.
- Page template variables should follow:
  - `$page_title`
  - `$page_current`

### 1.2 Assignment Alignment
- Align `=` for related assignment blocks when variables are grouped together.
- Good:

```php
$page_title   = 'Artists - VOLTA RECORDS';
$page_current = 'artists';
```

- Avoid uneven spacing outside grouped assignment blocks.

### 1.3 Template Architecture (Front Controller)
- `index.php` handles URL routing and resolves page templates from `views/pages/*.php`.
- `layout.php` is the central wrapper that renders:
  - `layout('layout-start', ...)`
  - page content (`$content`)
  - `layout('layout-end')`
- Page templates in `views/pages/*.php` should only:
  - set `$page_title` and `$page_current`
  - compose page content using `component(...)`

Example (`views/pages/home.php`):

```php
<?php
$page_title   = 'VOLTA RECORDS — Music Without Limits';
$page_current = 'home';
?>
<?php component('home/hero'); ?>
<?php component('home/ticker'); ?>
<?php component('home/artists'); ?>
<?php component('home/release'); ?>
<?php component('home/news'); ?>
<?php component('home/cta'); ?>
<?php component('footer'); ?>
```

### 1.4 Component Structure and Naming
- Global/shared components:
  - `views/components/*.php`
- Shared section templates (cross-page):
  - `views/components/sections/*.php`
- Page-scoped components:
  - `views/components/<page>/<section>.php`
- For home page, standard file naming is:
  - `views/components/home/hero.php`
  - `views/components/home/ticker.php`
  - `views/components/home/artists.php`
  - `views/components/home/release.php`
  - `views/components/home/news.php`
  - `views/components/home/cta.php`
- For reusable hero sections across pages, use:
  - `views/components/sections/hero.php`

## 2) HTML, Class Naming, and Accessibility

### 2.1 Component Root Naming Convention
- Root classes should follow component type + template name:
  - `section-<name>` for `views/components/sections/<name>.php`
  - `grid-<name>` for `views/components/grids/<name>.php`
  - `card-<name>` for `views/components/cards/<name>.php`
- Examples:
  - `section-hero`
  - `grid-artists`
  - `card-artist`
- Use one clear root block per component template.
- Legacy classes like `home-*` can remain on existing templates temporarily, but new or migrated templates should follow `section-*`, `grid-*`, or `card-*`.

### 2.2 BEM Convention
- Use BEM for reusable structure:
  - Block: `card-artist`
  - Element: `card-artist__info`
  - Modifier: `card-artist--v1`
- Shared section blocks also follow BEM:
  - Block: `section-hero`
  - Element: `section-hero__title`

```html
<div class="grid-artists">
  <a class="card-artist card-artist--v1">
    <div class="card-artist__bg"></div>
    <div class="card-artist__info"></div>
  </a>
</div>
```

- Keep element names semantic and stable (for example: `__title`, `__meta`, `__actions`, `__image`).
- Use modifiers for variations (`--v1`, `--featured`, `--compact`) instead of ad-hoc utility names.

### 2.3 Navigation and Links
- Use real routes with `href` for navigation.
- Use `page_url(...)` helper for internal links.
- Do not depend on JavaScript-only routing for core page navigation.

### 2.4 Interaction Semantics
- Use semantic elements for interactions:
  - `a` for navigation
  - `button` for actions
- If a `div` or `span` must be interactive, include:
  - `role="button"`
  - `tabindex="0"`
  - keyboard support (`Enter` and `Space`)

### 2.5 Hybrid Tailwind Pattern
- Prefer a hybrid approach for reusable components:
  - Keep semantic BEM classes (`card-artist`, `card-artist__info`) for component identity.
  - Add Tailwind utility classes in markup for common layout behavior (`relative`, `absolute`, `inset-0`, `flex`, `items-center`).
  - Keep complex visual styling in component CSS (gradients, variant modifiers, animation timing, art direction).
- Do not remove semantic block/element classes when adding utilities.

### 2.6 Typography Layer
- Centralize typography rules in `assets/css/font.css`:
  - `font-family: var(--font-mono);` is exposed via `.font-mono`
  - `font-family: var(--font-display);` is exposed via `.font-display`
  - all `letter-spacing` declarations
  - all `font-size` declarations
  - all `text-transform` declarations
  - all `text-decoration` declarations
  - all `color: var(--...)` declarations
  - all `font-weight` declarations
- Apply `.font-mono` and `.font-display` directly in templates/components instead of declaring `font-family` in component CSS.
- Keep `style.css` and `assets/css/components/*.css` focused on layout, spacing, and visual behavior.
- Load order must remain:
  - `tailwind.css`
  - `style.css`
  - `font.css`
  - `responsive.css`

## 3) JavaScript Standards

### 3.1 Event Binding
- Do not use inline handlers such as `onclick`.
- Use `addEventListener` in JavaScript files.

### 3.2 Global Scope
- Avoid attaching functions to `window` unless strictly required.
- Prefer module/local scope and explicit event wiring.

### 3.3 Defensive DOM Access
- Check that an element exists before using it.
- Keep behavior graceful on pages where specific elements are absent.

## 4) Verification Checklist
- Run PHP syntax checks after PHP changes:

```bash
find . -name '*.php' -print0 | xargs -0 -n1 php -l
```

- Confirm no inline event handlers:

```bash
rg -n 'onclick="' views includes assets/js
```

- Confirm component roots follow naming convention:

```bash
rg -n 'class="(section|grid|card)-' views/components
```
