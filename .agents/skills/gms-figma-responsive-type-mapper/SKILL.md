---
name: gms-figma-responsive-type-mapper
description: Map Figma typography across breakpoints for the grow-my-security project. Use when Codex needs to match heading, body, button, and label sizing and line-height behavior across desktop, tablet, and mobile.
---

# Figma Responsive Type Mapper

Match the type scale to the design, not just the desktop screenshot.

## Project Scope

- Focus on tokens and shared selectors before widget-specific typography.
- Work mainly in `style.css` and only add widget overrides where the design requires them.
- Assume Figma may define different font sizes, line heights, tracking, and max-widths by breakpoint.

## Workflow

1. Read the target type specs for desktop, tablet, and mobile.
2. Map them into shared heading, body, button, eyebrow, and utility scales.
3. Adjust content max-widths where typography relies on a specific measure.
4. Apply section-level overrides only for intentional design exceptions.
5. Recheck line breaks and wrapping at each breakpoint.

## Output Rules

- Don’t force a single `clamp()` scale if the design uses materially different breakpoints.
- Keep heading rhythm and paragraph measure aligned with the design.
- Explicitly note when exact type matching is blocked by missing Figma measurements.
