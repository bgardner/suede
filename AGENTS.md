
# AGENTS.md

Suede is a refined WordPress block theme for creative design and AI-assisted development.

## Foundation

- Read `theme.json` to understand available design tokens, global styles, and layout settings.
- Treat `theme.json` as the source of truth for implemented design tokens and settings.
- Read `DESIGN.md` when working within Suede’s visual language.
- Inspect existing templates, patterns, block styles, and assets before introducing new ones.
- Follow explicit project requirements when they differ from Suede’s design defaults.

## Development

- Prefer native WordPress blocks, settings, and capabilities.
- Use `theme.json` for global design decisions.
- Use block attributes for individual design decisions.
- Use block styles for optional visual treatments.
- Introduce custom CSS, JavaScript, or PHP only when necessary.
- Never reference undefined preset slugs, unsupported block attributes, or unregistered styles.
- Preserve existing preset slugs and identifiers when maintaining Suede itself.
- Ensure serialized block attributes and rendered HTML remain consistent.
- Avoid unnecessary dependencies and abstractions.

## Design handoff

When creating an HTML mockup intended for WordPress implementation:

- Use the design tokens defined in `theme.json`.
- Use WordPress preset custom properties in the mockup and preserve fluid token behavior.
- Introduce new tokens when required by the creative direction.
- Design compositions that translate into native WordPress blocks.
- Preserve typography, proportions, spacing, hierarchy, and responsive behavior during implementation.
- Keep page-specific content editable through the block editor.
- Do not compromise an approved design solely to accommodate Suede’s defaults.

## Theme structure

- `/templates/` contains page and post templates.
- `/parts/` contains reusable template parts.
- Root-level files within `/patterns/` contain essential patterns referenced by templates and template parts.
- Subdirectories within `/patterns/` contain optional creative patterns.
- `/styles/block/` contains optional block style variations.

## Building from Suede

Suede provides a technical foundation, not a prescribed aesthetic. When forking Suede to create an independent theme, establish a visual language appropriate to the project.

- Remove optional pattern subdirectories from `/patterns/`.
- Remove custom pattern category registrations from `functions.php` when removing optional patterns.
- Remove `/styles/block/` and unused style variations.
- Remove unused assets, utilities, and supporting code.
- Retain essential patterns, templates, and template parts until their replacements are established.
- Adapt design tokens, typography, colors, spacing, and layout settings to the project.
- When replacing typefaces, remove unused font files, unregister unused font families from `theme.json`, and update all associated references.
- Update theme metadata, identifiers, text domains, and namespaces to reflect the new theme.
- Replace `DESIGN.md` with guidance specific to the new visual language.
- Verify dependencies and remove obsolete references when deleting files.

Retain only what serves the project. Do not preserve Suede’s creative decisions solely because they are included in the original theme.

## Validation

- Validate block markup and theme configuration.
- Verify consistency between the approved design, frontend rendering, and Site Editor.
- Verify responsive behavior and accessibility.
- Respect reduced-motion preferences.
- Ensure content remains editable through native WordPress tools.
