---
name: gms-elementor-json-template-generator
description: Generate Elementor JSON templates for the grow-my-security project. Use when Codex needs to create importable Elementor page, section, popup, or site-kit JSON from a design spec or an existing page structure.
---

# Elementor JSON Template Generator

Produce importable Elementor JSON that stays structured enough to edit after import.

## Project Scope

- Save generated template artifacts in a predictable project location, such as a theme `assets/elementor/` folder or a dedicated plugin folder.
- Prefer templates that match the project's token system and content model.
- Do not assume live Elementor database access unless the user explicitly provides it.

## Workflow

1. Identify the template type:
   page, section, popup, header, footer, or global kit data.
2. Map the layout to Elementor containers, widgets, settings, and responsive overrides.
3. Keep widget settings readable and grouped by role.
4. Use placeholders for site-specific URLs, IDs, and media when those values are unknown.
5. Validate that the JSON is import-oriented rather than database-dump oriented.

## Output Rules

- Prefer portable JSON over environment-bound exports.
- Keep repeated design choices aligned with shared tokens and global styles.
- If a layout cannot be represented cleanly in raw Elementor JSON, say so and pair it with custom CSS or widget code deliberately.
