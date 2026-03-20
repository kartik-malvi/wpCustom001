---
name: gms-wordpress-functions-php-configurator
description: Configure functions.php for the grow-my-security WordPress project. Use when Codex needs to add theme supports, menus, image sizes, asset enqueues, helper includes, cleanup hooks, or safe integrations without turning functions.php into a dump file.
---

# WordPress functions.php Configurator

Treat `functions.php` as a bootstrap file, not a catch-all.

## Project Scope

- Target `wp-content/themes/<theme-slug>/functions.php`.
- Prefer loading focused files from `inc/` when the logic is larger than a few hooks.
- Keep plugin behavior out of the theme unless it is presentation-specific.

## Workflow

1. Identify whether the change belongs in the theme or a plugin.
2. Add only the hooks, filters, and support flags relevant to the requested feature.
3. Group related setup into named functions or include files.
4. Keep asset loading separate from theme support and admin behavior.
5. Guard optional integrations such as Elementor or WooCommerce.

## Output Rules

- Avoid anonymous functions for non-trivial logic.
- Do not mix business logic, content imports, and theme bootstrap in one file.
- Preserve load order and use WordPress hooks instead of ad hoc execution at file scope.
