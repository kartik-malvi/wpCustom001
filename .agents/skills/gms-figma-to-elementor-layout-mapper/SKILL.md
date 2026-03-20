---
name: gms-figma-to-elementor-layout-mapper
description: Map Figma layouts into Elementor structures for the grow-my-security project. Use when Codex needs to convert Figma frames into Elementor containers, sections, widgets, responsive rules, and reusable page composition plans.
---

# Figma-to-Elementor Layout Mapper

Turn Figma structure into editable Elementor structure before writing JSON or code.

## Project Scope

- Treat the mapping layer as the bridge between design tokens and Elementor artifacts.
- Prefer native Elementor containers and widgets before custom code.
- Escalate to custom widgets or CSS only when the design cannot be represented cleanly otherwise.

## Workflow

1. Break the Figma frame into sections, containers, widgets, and repeated patterns.
2. Decide which parts should become global templates, reusable sections, or page-local content.
3. Define responsive behavior at the container level before widget-level overrides.
4. Align colors, typography, spacing, and effects with the project token system.
5. Hand off the structure to JSON template generation, widget creation, or CSS work as needed.

## Output Rules

- Prefer editable Elementor structures over flattened one-off markup.
- Keep the mapping human-readable so later manual edits stay possible.
- Mark the points where custom widgets or custom CSS are truly required.
