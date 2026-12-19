# AGENTS.md

Suede is a WordPress block theme designed to support traditional site building and AI-assisted development.

## Foundation

- Read `theme.json` to understand available design tokens, global styles, and layout settings.
- Read `DESIGN.md` when working within Suede’s visual language.
- Inspect existing templates, patterns, block styles, and assets before introducing new ones.
- Follow explicit project requirements when they differ from Suede’s design defaults.

## Development

- Prefer native WordPress blocks, settings, and capabilities.
- Use `theme.json` for global design decisions.
- Use block attributes for individual design decisions.
- Use block styles for optional visual treatments.
- Introduce custom CSS, JavaScript, or PHP only when necessary.
- Never invent preset slugs, block attributes, or registered styles.
- Preserve existing preset slugs and identifiers when modifying Suede.
- Ensure serialized block attributes and rendered HTML remain consistent.

## Theme structure

- `/templates/` contains page and post templates.
- `/parts/` contains reusable template parts.
- `/patterns/essential/` contains foundational patterns referenced by templates and template parts.
- Other pattern directories contain optional creative patterns.
- `/styles/block/` contains optional block style variations.

## Building from Suede

When using Suede as the foundation for a new theme, adapt its design system to the project rather than treating its visual defaults as requirements.

Remove unused patterns, block styles, assets, and utilities where appropriate. Preserve essential functionality and verify dependencies before removing files.

## Validation

- Validate block markup and theme configuration.
- Verify responsive behavior and accessibility.
- Respect reduced-motion preferences.
- Ensure content remains editable through native WordPress tools.
- Avoid unnecessary dependencies and abstractions.
