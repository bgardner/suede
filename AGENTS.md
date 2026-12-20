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
- Translate user-facing theme strings using the appropriate text domain and provide translator comments where context is needed.
- Escape dynamic output according to its context.
- Use `serialize_block_attributes()` for dynamically generated block attribute objects.
- Ensure serialized block attributes and rendered HTML remain consistent.
- Avoid unnecessary dependencies and abstractions.

## Design handoff

When creating an HTML mockup intended for WordPress implementation:

- Use the design tokens defined in `theme.json`.
- Define and reference WordPress preset custom properties for colors, font families, font sizes, and spacing when working outside WordPress.
- Reproduce fluid typography using `clamp()` with the configured minimum and maximum sizes and viewport widths. Do not substitute maximum values for fluid behavior.
- Match layout widths, root padding, block gaps, spacing, and font settings. Account for existing Global Styles when applicable.
- Introduce new tokens when required by the creative direction. Register reusable values in `theme.json` before referencing them in templates or patterns.
- Map compositions to native WordPress blocks and editable content before implementation. Identify unsupported interactions or required custom behavior before design approval.
- Prefer native responsive behavior. Introduce custom breakpoints only when necessary.
- Preserve typography, proportions, spacing, hierarchy, and responsive behavior during implementation.
- Keep page-specific content editable through the block editor.
- Compare the mockup and WordPress implementation at equivalent viewport widths, including 390px, 768px, and 1440px. Review navigation, column stacking, image cropping, text wrapping, and horizontal overflow.
- Do not compromise an approved design solely to accommodate Suede’s defaults.

## Page implementation

- Use the No Title template for designed pages that require a shared header and footer without a generated page title.
- Use the Blank template when the design requires an independent page structure.
- Establish a meaningful primary H1 on title-free pages without assigning H1 indiscriminately to reusable patterns.
- Keep page-specific content in the page editor rather than shared templates.
- Provide complete page compositions as patterns when reproducibility is required, documenting their intended page and template assignments.
- Configure homepage, posts page, and navigation assignments when site access is available.
- Document required configuration when direct site access is unavailable.
- Assign consistent navigation menus to the header and navigation overlay when both are used.
- Treat existing page content as the source of truth after initial pattern insertion.

## Theme structure

- `/templates/` contains page and post templates.
- `/parts/` contains reusable template parts.
- Root-level files within `/patterns/` contain essential patterns referenced by templates and template parts.
- Subdirectories within `/patterns/` contain optional creative patterns.
- `/styles/block/` contains optional block style variations.

## Building from Suede

Suede provides a technical foundation, not a prescribed aesthetic. When forking Suede to create an independent theme, establish a visual language appropriate to the project.

- Remove all optional pattern subdirectories from `/patterns/`.
- Place newly created patterns directly within `/patterns/` without introducing subdirectories.
- Remove `/styles/block/` and unused style variations.
- Remove unused assets, utilities, and supporting code after checking retained markup, templates, and saved content.
- Retain essential patterns, templates, and template parts until their replacements are established.
- Adapt design tokens, typography, colors, spacing, and layout settings to the project.
- When replacing typefaces, remove unused font files, unregister unused font families from `theme.json`, and update all associated references.
- Update the theme directory, metadata, text domain, PHP prefixes, namespaces, stylesheet handles, pattern identifiers and references, CSS custom properties, keyframes, and other theme-specific identifiers.
- Update visible credits, screenshots, and documentation while preserving applicable copyright, license, and attribution notices.
- Replace `DESIGN.md` with guidance specific to the new visual language.
- Verify dependencies and remove obsolete references when deleting files.

Retain only what serves the project. Do not preserve Suede’s creative decisions solely because they are included in the original theme.

## Validation

- Validate block markup, theme configuration, PHP syntax, and CSS against the target WordPress and PHP versions.
- Compare the approved design, frontend rendering, and editor views at equivalent effective viewport widths using matching content and image crops.
- Verify responsive behavior at mobile, tablet, and desktop viewport widths, including layout transitions and enlarged text.
- Verify accessibility and respect reduced-motion preferences.
- Ensure content remains editable through native WordPress tools.
- Check for placeholder content, links, and assets before production delivery.
- Report verified results, intentional differences, and untested behavior. Distinguish static validation from runtime testing.
