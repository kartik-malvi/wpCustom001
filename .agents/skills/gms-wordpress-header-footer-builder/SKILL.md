---
name: gms-wordpress-header-footer-builder
description: Build WordPress headers and footers for the grow-my-security project. Use when Codex needs to create header.php and footer.php output, register menus, add template parts, or coordinate native theme markup with Elementor Theme Builder fallbacks.
---

# WordPress Header & Footer Builder

Create site chrome that works with WordPress first and Elementor second.

## Project Scope

- Target `wp-content/themes/<theme-slug>/header.php`, `footer.php`, and `template-parts/`.
- Register navigation in the theme instead of hard-coding menu markup.
- If Elementor is part of the task, keep native fallbacks intact.

## Workflow

1. Decide whether the site chrome should be native theme markup, Elementor-managed, or a hybrid.
2. Register menu locations and enqueue only the assets tied to the header or footer.
3. Split repeated pieces into template parts when the markup is not trivial.
4. Ensure `wp_head()` and `wp_footer()` remain in the right places.
5. Keep accessibility and responsive navigation behavior explicit.

## Output Rules

- Do not bury essential site navigation inside Elementor-only markup unless the user asked for that tradeoff.
- Use semantic landmarks and keyboard-accessible controls.
- Keep fallback branding, menus, and contact details editable through WordPress data where possible.
