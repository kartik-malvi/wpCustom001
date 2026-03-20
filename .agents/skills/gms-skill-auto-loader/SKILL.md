---
name: gms-skill-auto-loader
description: Route grow-my-security requests to the right local project skills. Use when Codex needs to pick the minimum combination of this project's Figma, WordPress, Elementor, importer, packaging, and prompt-improver skills for a given task.
---

# Skill Auto Loader

Pick the smallest project skill set that fully covers the request.

## Project Scope

- This skill routes only within the local `.agents/skills` pack for this repository.
- Prefer one primary skill plus `gms-prompt-improver` when the user request is vague.
- Add a second execution skill only when the task clearly spans two domains.

## Routing Rules

1. If the user starts from Figma tokens or style primitives, route to `gms-figma-design-token-extractor`.
2. If the user starts from Figma page structure for Elementor, route to `gms-figma-to-elementor-layout-mapper`.
3. If the task is exact visual implementation, add `gms-pixel-perfect-css-from-figma`.
4. If the task is a new theme or theme baseline, route to `gms-wordpress-theme-scaffolding`.
5. If the task is theme bootstrap or setup hooks, route to `gms-wordpress-functions-php-configurator`.
6. If the task is headers, footers, or page templates, route to the matching WordPress builder skill.
7. If the task is Elementor widget, JSON, Theme Builder, or globals work, route to the matching Elementor skill.
8. If the task is demo setup, exports, imports, or packaging, route to the importer, exporter, or packager skill.
9. If the task is section-specific image planning or prompt creation, route to `gms-section-image-brief-generator` and add `gms-ai-image-prompt-pack-builder` when prompts are needed.
10. If the task includes wiring generated images into Elementor or demo data, add `gms-wordpress-section-image-mapper`.
11. If the task is breakpoint-specific layout tuning, add `gms-responsive-layout-auditor`.
12. If the task is responsive type or line-break matching, add `gms-figma-responsive-type-mapper`.
13. If the request is mixed or underspecified, add `gms-prompt-improver` first.

## Common Combinations

- `gms-prompt-improver` + `gms-wordpress-theme-scaffolding`
- `gms-prompt-improver` + `gms-figma-design-token-extractor`
- `gms-figma-to-elementor-layout-mapper` + `gms-elementor-json-template-generator`
- `gms-figma-design-token-extractor` + `gms-elementor-global-styles-configurator`
- `gms-wordpress-theme-scaffolding` + `gms-wordpress-functions-php-configurator`
- `gms-one-click-demo-importer-plugin-builder` + `gms-wordpress-menu-and-settings-importer`
- `gms-section-image-brief-generator` + `gms-ai-image-prompt-pack-builder`
- `gms-ai-image-prompt-pack-builder` + `gms-wordpress-section-image-mapper`
- `gms-responsive-layout-auditor` + `gms-figma-responsive-type-mapper`

## Output Pattern

Before acting, summarize the routing in one short line:

- primary skill
- support skill if needed
- why that combination is sufficient
