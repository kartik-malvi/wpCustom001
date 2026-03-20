---
name: gms-responsive-layout-auditor
description: Audit and tune responsive layout behavior for the grow-my-security project. Use when Codex needs to compare desktop, tablet, and mobile layouts against design references and tighten section widths, spacing, stacking, alignment, and overflow behavior.
---

# Responsive Layout Auditor

Close the gap between a desktop-first implementation and the real responsive design.

## Project Scope

- Work primarily in `wp-content/themes/grow-my-security/style.css` and related Elementor widget markup.
- Treat desktop, tablet, and mobile as separate layout targets, not one fluid guess.
- Prefer fixing shared layout primitives before adding one-off overrides.

## Workflow

1. Identify the intended breakpoints from the design reference.
2. Compare section-by-section behavior:
   width, stacking, alignment, spacing, safe areas, and interaction density.
3. Normalize the shared layout system first:
   containers, section gutters, grids, and media sizing.
4. Add widget-level responsive overrides only where the design clearly diverges.
5. Verify that the same section remains coherent across all target widths.

## Output Rules

- Avoid desktop-perfect but mobile-fragile CSS.
- Call out where the implementation is blocked by missing tablet/mobile references.
- Prefer predictable breakpoints over ad hoc magic-number patches.
