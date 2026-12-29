# AGENTS.md

Suede is a refined foundation for creative design and AI-assisted development.

## Foundation

- Read `theme.json` to understand available design tokens, global styles, and layout settings.
- Treat `theme.json` as the source of truth for implemented design tokens and settings.
- Read `DESIGN.md` when working within Suede’s visual language.
- Inspect existing templates, patterns, block styles, and assets before introducing new ones.
- Follow explicit project requirements when they differ from Suede’s design defaults.

## Progressive discovery

Prioritize the guidance relevant to the current task and inspect additional files when necessary.

- **Designing within Suede:** Read `theme.json` and `DESIGN.md`.
- **Establishing an independent identity:** Read `theme.json` and Building from Suede.
- **Creating an HTML mockup:** Read Design tokens and Design handoff.
- **Building templates or patterns:** Inspect the relevant templates, template parts, and patterns.
- **Implementing an approved design:** Read Design handoff and Page implementation.
- **Adding functionality:** Inspect `functions.php` and determine whether native WordPress functionality already addresses the requirement.
- **Creating a child theme:** Read Child themes and inspect the parent files being extended.

## Design tokens

- Name color presets by semantic role rather than literal color value.
- Prefer role-based font family identifiers when establishing a new design system.
- Name spacing preset slugs according to their reference pixel values.
- Maintain a coherent, intentional scale for typography, spacing, and layout.
- Use registered presets and custom properties for recurring design values.
- Introduce new presets when they serve a distinct, reusable purpose.
- Use literal values for isolated design decisions that do not warrant a shared token.
- Use `currentColor` or existing color tokens for borders, icons, and related details where appropriate.
- Review fluid typography settings when changing layout widths or the typographic scale.
- Maintain accessible focus indicators and sufficient color contrast.
- Remove obsolete presets when establishing an independent design system.

## Typography

- Use system font stacks when appropriate to the project.
- Source custom typefaces from reputable providers and verify their licensing and redistribution terms.
- Prefer locally hosted WOFF2 files over externally hosted font services.
- Store bundled font files in `/assets/fonts/` and register them in `theme.json`.
- Prefer variable fonts when they provide the required styles and weights efficiently.
- Use FontTools when converting or optimizing font files, preserving required glyph coverage, OpenType features, and licensing metadata.
- Ensure bundled fonts have GPL-compatible licenses and document their sources and licenses in `readme.txt`.
- Remove unused font files and registrations when changing typefaces.

## Development

- Prefer native WordPress blocks, settings, and capabilities.
- Use dynamic blocks for contextual content and inherited queries for archive, index, and search templates. Preserve pagination and appropriate empty states.
- Prefer native block layout controls, including Columns, Row, Stack, and Grid, over custom CSS for equivalent layouts. Introduce custom layout behavior only when native capabilities cannot achieve the intended design.
- Use `theme.json` for global design decisions.
- Use block attributes for individual design decisions.
- Prefer registered block styles for reusable, optional visual treatments and behaviors that should be selectable in the block editor. Use custom classes for contextual or composition-specific requirements.
- Introduce custom CSS, JavaScript, or PHP only when necessary.
- Never reference undefined preset slugs, unsupported block attributes, or unregistered styles.
- When maintaining Suede itself, preserve existing preset slugs, block style names, utility classes, pattern slugs, font file paths, and other identifiers, including those that appear unused. Child themes and Suede Patterns depend on them. This does not apply to independent themes built from Suede.
- Preserve intentional overrides of WordPress core defaults. Verify their effects before removing apparently redundant declarations.
- Follow WordPress coding standards and maintain consistent formatting.
- Document the rationale for non-obvious implementation decisions.
- Translate user-facing theme strings using the appropriate text domain and provide translator comments where context is needed.
- Use `esc_html_e()` and `esc_attr_e()` to print translated strings. Use `__()` for values passed to `serialize_block_attributes()`.
- Escape dynamic output according to its context.
- Use `serialize_block_attributes()` for dynamically generated block attribute objects.
- Ensure serialized block attributes and rendered HTML remain consistent.
- Avoid unnecessary dependencies and abstractions.

## Design handoff

When creating an HTML mockup intended for WordPress implementation:

- Establish a distinct creative direction before designing individual sections. Treat typography, scale, composition, density, color, imagery, and rhythm as a cohesive system. Avoid generic compositions, repetitive patterns, and decoration that does not contribute to the project’s identity.
- Use the project’s design tokens defined in `theme.json`. When establishing an independent visual identity, configure the project’s tokens before creating the mockup.
- Define and reference WordPress preset custom properties for colors, font families, font sizes, and spacing when working outside WordPress.
- Reproduce fluid typography using `clamp()` with the configured minimum and maximum font sizes and viewport widths. Calculate the preferred value using linear interpolation between those endpoints. Do not substitute maximum values for fluid behavior.

  For a font size scaling from 32px to 60px between viewport widths of 320px and 1440px:

  ```css
  font-size: clamp(32px, calc(24px + 2.5vw), 60px);
  ```

  Derive these values from the project’s configuration rather than treating the example as a default.

- Match layout widths, root padding, block gaps, spacing, and font settings. Account for existing Global Styles when applicable.
- Introduce new tokens when required by the creative direction. Register reusable values in `theme.json` before referencing them in templates or patterns.
- Map compositions to native WordPress blocks and editable content before implementation. Identify unsupported interactions or required custom behavior before design approval.
- Use native block alignment and layout settings to establish full-width backgrounds and constrained content where appropriate.
- Prefer native responsive behavior. Introduce custom breakpoints only when necessary.
- Preserve essential native functionality and responsive behavior where the approved design does not explicitly define a replacement.
- Preserve typography, proportions, spacing, hierarchy, and responsive behavior during implementation.
- Keep page-specific content editable through the block editor.
- Compare the mockup and WordPress implementation at equivalent viewport widths, including 390px, 768px, and 1440px. Review navigation, column stacking, image cropping, text wrapping, and horizontal overflow.
- Do not compromise an approved design solely to accommodate Suede’s defaults.

## Page implementation

- Use the No Title template for designed pages that require a shared header and footer without a generated page title.
- Use the Blank template when the design requires an independent page structure.
- Establish a meaningful primary H1 on title-free pages without assigning H1 indiscriminately to reusable patterns.
- Keep page-specific content in the page editor rather than shared templates.
- Avoid introducing a dedicated `front-page.html` template unless the homepage requires a distinct structural layout.
- Provide complete page compositions as patterns when reproducibility is required, documenting their intended page and template assignments.
- Configure homepage, posts page, and navigation assignments when site access is available.
- Document required configuration when direct site access is unavailable.
- Assign consistent navigation menus to the header and navigation overlay when both are used.
- Treat existing page content as the source of truth after initial pattern insertion.
- Set the top margin of adjacent full-width sections to 0 so the global block gap does not separate their backgrounds.

## Theme structure

- `/templates/` contains page and post templates.
- `/parts/` contains reusable template parts.
- Root-level files within `/patterns/` contain essential patterns referenced by templates and template parts.
- Subdirectories within `/patterns/` contain optional creative patterns.
- `/styles/block/` contains optional block style variations.
- `/assets/fonts/` contains bundled typefaces.
- `/assets/images/` contains bundled imagery.

## Building from Suede

Suede provides a technical foundation, not a prescribed aesthetic. When forking Suede to create an independent theme, establish a visual language appropriate to the project.

- Establish the project’s typography, colors, spacing, layout settings, and design tokens in `theme.json` before creating mockups or page compositions.
- Remove all optional pattern subdirectories from `/patterns/`.
- Place newly created patterns directly within `/patterns/` without introducing subdirectories.
- Remove `/styles/block/` and unused style variations.
- Retain essential patterns, templates, and template parts until their replacements are established.
- Review inherited templates and patterns for visual decisions that do not serve the project.
- Review inherited CSS, including sticky header and scroll-reveal behavior, motion properties, transitions, typography overrides, and utilities. Retain only behavior appropriate to the project.
- Review inherited `theme.json` settings, presets, and global, element, and block styles, including embedded CSS. Remove or adapt colors, gradients, duotone filters, shadows, border radii, spacing, viewport settings, and other design decisions that do not serve the new design system.
- Review literal color values and other hard-coded design decisions to ensure they reflect the new visual identity.
- When replacing typefaces, remove unused font files, unregister unused font families from `theme.json`, and update all associated references.
- Remove unused assets, utilities, and supporting code after checking retained markup, templates, and saved content.
- Update the theme directory, metadata, text domain, PHP prefixes, namespaces, stylesheet handles, pattern identifiers and references, CSS custom properties, keyframes, and other theme-specific identifiers.
- Update visible credits, screenshots, and documentation.
- Retain the root-level `LICENSE` file containing the full GNU GPL license text. Preserve applicable copyright and attribution notices and maintain consistent licensing metadata throughout the theme.
- Replace `DESIGN.md` with guidance specific to the new visual language.
- Update `AGENTS.md` to reflect the resulting theme’s architecture, conventions, retained behaviors, and workflow while preserving applicable development and validation principles. Document any retained utilities, controls, and opt-out mechanisms.
- Verify dependencies and remove obsolete references when deleting files.

Retain only what serves the project. Do not preserve Suede’s creative decisions solely because they are included in the original theme.

## Child themes

To distribute a design that depends on Suede, create a child theme. To create an independent theme, follow Building from Suede.

- Set `Template: suede` and `Update URI: false` in the `style.css` header. Omit `Update URI` for themes hosted on WordPress.org, or set it to the update source when one exists.
- Prefix the directory, text domain, and pattern slugs with `suede-`. Keep the display name independent.
- Include only what differs from Suede. Inherit everything else.
- Treat preset lists in `theme.json` as replacements, not additions. When changing colors, fonts, font sizes, or spacing, include every Suede preset the child still needs and preserve its slug.
- When overriding `styles.css` in `theme.json`, preserve Suede’s rules unless intentionally replacing them.
- Reference Suede's font files with their existing `file:./` paths. Do not copy them.
- Do not enqueue Suede's stylesheet. Suede already loads it.
- Convert templates, template parts, and Global Styles customized in the database into theme files. Skip unused templates.
- Remove site-specific data from exported markup: `theme` attributes, navigation `ref` values, attachment IDs, and absolute URLs.
- Bundle demo images only when their license permits redistribution.
- Test by installing the packaged child theme on a clean site with Suede installed. Confirm that inherited fonts, templates, and patterns load from Suede.
- Document required setup and any content the theme cannot package.

## Validation

- Validate block markup, theme configuration, PHP syntax, and CSS against the target WordPress and PHP versions.
- Run WordPress Theme Check when available and review reported issues against the project’s distribution requirements.
- Compare the approved design, frontend rendering, and editor views at equivalent effective viewport widths using matching content and image crops.
- Verify responsive behavior at mobile, tablet, and desktop viewport widths, including layout transitions and enlarged text.
- Verify accessibility, keyboard navigation, visible focus indicators, and reduced-motion preferences.
- Ensure content remains editable through native WordPress tools.
- Check for placeholder content, links, and assets before production delivery.
- Report verified results, intentional differences, and untested behavior. Distinguish static validation from runtime testing.
