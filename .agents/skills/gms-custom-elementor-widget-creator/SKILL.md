---
name: gms-custom-elementor-widget-creator
description: Create custom Elementor widgets for the grow-my-security project. Use when Codex needs to register new Elementor widgets, define controls, enqueue widget assets, and render reusable branded sections inside a theme or plugin.
---

# Custom Elementor Widget Creator

Build Elementor widgets that are reusable, isolated, and safe to load conditionally.

## Project Scope

- Prefer widget code in a dedicated plugin or a clearly separated theme module.
- Use project paths under `wp-content/plugins/<plugin-slug>/` or `wp-content/themes/<theme-slug>/inc/elementor/`.
- Assume Elementor may be installed later, so guard integration points.

## Workflow

1. Decide whether the widget belongs in a plugin or the theme.
2. Register the widget through Elementor's public widget registration hooks.
3. Keep widget controls, render logic, and frontend assets separated.
4. Use semantic control names so future JSON templates can reference the same concepts.
5. Enqueue only the assets the widget actually needs.

## Output Rules

- Namespace classes and avoid global helper collisions.
- Fail safely when Elementor is inactive.
- Prefer native Elementor controls before adding custom JavaScript or CSS overrides.
