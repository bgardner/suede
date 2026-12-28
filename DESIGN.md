# Suede

Suede is a refined WordPress block theme for creative design and AI-assisted development. Its default visual language favors strong typography, generous space, deliberate contrast, purposeful imagery, and confident composition.

Suede isn’t designed around a collection of styles. It’s designed around a system of decisions.

## Principles

- Prefer fewer, stronger ideas. Decide what deserves attention and give it scale, weight, and room. Remove anything that weakens the message.
- Hierarchy before decoration. Establish priority through type, spacing, form, and contrast. Let those elements work before adding anything more.
- Space makes things matter. Give content enough room to breathe. Apply it with true purpose, not just for visual effect or unnecessary decoration.
- Repetition creates coherence. Use consistent patterns to build familiarity and rhythm. Introduce variation only when the content calls for it.
- Restraint, not minimalism. Be selective while preserving balance, character, and depth. Compositions should always feel confident and complete.

## How to apply this system

Use this file to guide design decisions, including when generating or modifying an experience with AI. Apply explicit project requirements first, then Suede’s principles, then its defaults. Use expressive choices to adapt the defaults while preserving hierarchy, coherence, legibility, and purpose.

Treat the primary typeface, typography settings, palette, widths, spacing scale, and interface treatments as defaults. Alternative typefaces, oversized display type, overlap, rounded geometry, and changes in visual mode are deliberate choices rather than automatic additions. Introduce them only when they serve a specific content or compositional need.

When modifying an existing experience, preserve its established decisions unless the request requires changing them. Resolve unspecified details through the existing system before introducing new treatments. Do not turn a local change into an unsolicited redesign.

This file defines design intent. Treat `theme.json` as the source of truth for implemented design tokens and settings. For WordPress work, inspect registered styles, patterns, templates, and relevant assets before using named capabilities. Reuse existing presets and native controls where they support the intended result. Do not invent preset slugs, block styles, assets, or supported controls. Identify discrepancies between design intent and implementation before proceeding.

## Visual thesis

Before building a new composition, establish a clear visual thesis appropriate to the subject, audience, content, location, and purpose. For an existing composition, identify its thesis before making changes.

Determine what should dominate, what should support it, what should create contrast or tension, what should repeat, where the composition should change visual mode, and what can be removed. Form a brief internal plan for these relationships before implementing sections. State the rationale when it helps review the work; do not require a separate approval step for routine design decisions.

Establish a visual world rather than treating a neutral canvas as the default. Decide how color fields, imagery, typography, and negative space should define the atmosphere of the experience. A composition may remain predominantly light, predominantly dark, image-led, or move between visual modes. Choose according to the subject and purpose rather than alternating treatments for variety.

Centered layouts, card grids, split compositions, and repeated section structures are valid when the content benefits from them. Do not select them automatically because they are familiar or easy to generate. Restraint does not require small typography, empty sections, or uniformly quiet composition.

## Composition

Every composition should have a clear visual priority. Establish what deserves attention first, then make supporting elements visibly subordinate. Where the experience requires action, make the primary next step easy to identify without giving every link equal prominence.

Use controlled contrast to create tension and hierarchy. Pair large with small, dense with open, image with type, and dominant with quiet. Restraint should limit competing ideas, not their scale.

Design relationships rather than assembling components. Begin with the relationship the content should create, then introduce only the elements needed to construct it. Do not place content in cards or bordered containers unless grouping, comparison, or interaction benefits from that structure.

Let important elements carry meaningful visual weight. Typography and imagery may become architectural elements within a composition. When something deserves presence, give it sufficient scale and territory while keeping supporting content readable and useful.

Allow elements to extend beyond the primary grid, overlap, layer, or share compositional space when doing so strengthens hierarchy, atmosphere, or visual relationships. Preserve legibility, access to controls, and a sensible reading order. Expressive positioning must have a workable narrow-screen treatment and must not produce unintended horizontal scrolling.

Create rhythm through repetition and change. Repeat structures to establish order, then vary them when the content requires a change in emphasis, pace, or mode. Avoid both mechanically identical sections and a new visual treatment for every section.

Before adding an element, determine whether hierarchy, typography, space, imagery, or contrast can accomplish the same purpose.

## Design system

### Typography

Use **Google Sans** as the primary typeface for headings, body copy, navigation, and interface elements. Establish hierarchy through scale, weight, spacing, and contrast rather than introducing additional typefaces.

Use **Google Sans Code** as the complementary monospace typeface for code, technical references, metadata, and select interface details. Its use should be purposeful, reinforcing structure and precision without becoming decorative.

Maintain typographic continuity throughout the composition. Favor deliberate changes in scale over excessive variation in weight. Use generous line spacing for sustained reading and tighter line spacing for display typography. Let hierarchy and proportion create expression while preserving clarity and restraint.

Use italics for emphasis, quotations, titles, and moments of editorial expression. Prefer native italic or slant capabilities when available.

A secondary or accent typeface may be introduced when it strengthens the subject or editorial character. Assign it a defined role, such as display headings or quotations, and preserve the primary face for supporting typography. Do not add typefaces solely to create variety.

Set body text at **18px**, **400** weight, with **0.01em** letter spacing and a **1.75 line height**. Headings default to **500** weight, no added letter spacing, and a **1.0 line height**. Increase heading line spacing when smaller or multiline headings benefit from it. Use **600** weight selectively for strong emphasis rather than as a default display weight.

Use the type scale **12, 14, 16, 18, 20, 24, 30, 36, 48, and 60px** as the standard hierarchy. Sizes above 18px scale fluidly with the viewport. Display type may exceed 60px when its role requires greater presence; treat this as an intentional extension, not a new default. Avoid arbitrary intermediate sizes when the existing scale establishes the relationship.

Keep supporting copy visibly subordinate without shrinking essential information into metadata. Reserve the smallest sizes for brief secondary information, not sustained reading.

Use **12px** uppercase type, **0.05em** letter spacing, and **500** weight for buttons, navigation links, form labels, and quote citations. Use the **Eyebrow** block style for introductory labels and section markers, which follows the same treatment at **14px**. Reserve uppercase typography for brief interface and editorial elements rather than sustained reading or prominent display typography.

Control wrapping through available width, type size, and balanced text where appropriate. Avoid isolated final words when they weaken the composition, but do not force desktop line breaks that become awkward on smaller screens. Keep heading semantics independent of visual size.

Apply `-webkit-font-smoothing: antialiased` and `-moz-osx-font-smoothing: grayscale` where supported, particularly for light text on dark backgrounds.

### Color

Build primarily with Base (`base`, `#ffffff`) and Contrast (`contrast`, `#000000`). Use Accent (`accent`, `#aa6600`) for emphasis, interaction, and moments of identity. Accent may become a dominant field color when the visual thesis supports it.

Use Surface (`surface`, `#eeeeee`), Subtle (`subtle`, `#999999`), and Muted (`muted`, `#666666`) to establish hierarchy, distinguish content areas, and introduce tonal variation. Prefer the core palette over unrelated grays or secondary colors.

Introduce transparency selectively when the composition benefits from it. Always evaluate color contrast against the actual background to preserve readability.

Maintain strong contrast for primary and secondary text. Reserve low-contrast tones for nonessential borders, backgrounds, overlays, and subtle depth. Do not assume a muted preset is suitable for text on every surface.

Use **Fade Down**, **Fade Up**, **Fade Right**, or **Fade Left** when imagery needs contrast for overlaid content or controlled tonal depth. Choose the direction according to the text position and image. Check legibility across the entire text area and responsive crop rather than assuming the gradient is sufficient. Introduce another gradient only when these treatments cannot meet a specific functional need.

### Layout and spacing

Use two global layout widths according to content. Introduce narrower local constraints when the composition benefits from a more focused measure.

- **640px:** Sustained reading and long-form text.
- **1280px:** Broad page compositions, navigation, grids, columns, and substantial imagery.

Treat **1280px** as the primary composition width for page sections, not a requirement that every element fill it. Backgrounds may span the viewport while inner content generally sits within a centered container. Explicitly constrain inner content of full-width blocks, including Cover blocks, to the theme’s wide alignment. Reading copy may retain its 640px measure within a wider composition. Do not constrain multi-column sections to the reading measure.

Use the **30** spacing preset for horizontal page gutters and the global block gap. Preserve consistent edge space across viewport widths and account for the theme’s root-padding-aware alignments when composing full-width sections.

Use the spacing scale **10, 20, 30, 40, 60, 80, and 100px** for composition. The 10px and 20px presets are fixed, while larger presets scale fluidly with the viewport. Use smaller values to connect related elements and larger values to separate sections, ideas, or changes in visual mode. Major sections should usually receive more space than their internal relationships.

Compact interface gaps, icon-to-label spacing, and control padding may require values below 20px. Reuse the project’s existing compact spacing values; where none exist, establish a small consistent set rather than choosing a new value for each element.

Space must establish rhythm, focus, or hierarchy. Do not increase it merely to make a composition feel luxurious or minimal. Reduce large spacing on smaller screens while preserving the distinction between related content and separate sections.

### Responsive behavior

Preserve hierarchy as the canvas narrows. Scale or simplify typography, spacing, imagery, and composition deliberately rather than mechanically collapsing the desktop layout.

Stack elements when their proportions or reading measure become compromised. Preserve a sensible document, reading, and keyboard order when changing visual arrangement. Remove or reduce offsets and overlaps before they obscure content or controls.

Give significant imagery a deliberate narrow-screen crop and focal point. Scale display type without crowding supporting content. Adapt navigation before labels become cramped or wrap unintentionally. Avoid fixed heights that clip content when text wraps or users enlarge it.

Review representative narrow, intermediate, and wide viewports, including widths between layout changes. A successful desktop composition does not establish responsive correctness.

### Accessibility

Maintain readable contrast, legible typography, semantic headings, meaningful link text, accessible control names, and visible keyboard focus. Preserve access to content and controls when text is enlarged.

Provide text alternatives for informative imagery and treat purely decorative imagery accordingly. Do not use color, icons, hover, or motion as the sole means of conveying information or enabling an action.

Respect reduced-motion preferences. Accessibility should reinforce Suede’s clarity and restraint throughout the experience.

### Shape and depth

Favor square, direct geometry for buttons, form controls, separators, and primary interface elements. When rounded geometry supports the subject or visual thesis, choose from the established radius scale of **4, 8, 12, 20, and 40px**. Apply the chosen geometry consistently within each control family rather than varying corners arbitrarily from element to element.

Use borders and rules sparingly, typically at **1px**, to define structure. Avoid outlining every content group.

Treat shadows as accents, not ambient decoration. Suede’s shadow vocabulary includes two tonal shadows (Soft and Strong) and one offset shadow (Solid), all derived from Contrast. Use tonal shadows to create separation and depth, and offset shadows for graphic emphasis. Avoid routine card shadows across the interface.

### Interaction

Inline text links should remain visibly identifiable, normally through an underline. Navigation may use a consistent treatment appropriate to its context, with clear current and interactive states. Hover may shift toward the accent color where contrast remains readable.

Primary buttons default to an Accent background with Base text, 12px uppercase type, 500 weight, 0.05em letter spacing, a 1.5 line height, and 15px vertical and 25px horizontal padding. Both filled and outline buttons use a 1px solid Accent border, with outline buttons using a transparent background. On hover, filled buttons become transparent with Contrast text, while outline buttons become Accent-filled with Base text. Buttons have square corners by default. Choose alternative corner geometry according to the composition and apply it consistently throughout the experience.

Check each button state against its actual background. On dark or image-led surfaces where the default treatment loses clarity, adapt foreground, background, border, and focus colors using the core palette. Preserve the established typography, padding, corner geometry, and interaction pattern. Keep primary and secondary actions distinguishable.

Interactive feedback should be immediate but quiet. Prefer color and border changes; use restrained transforms only when they clarify interaction. Provide visible focus states and distinct active, selected, or disabled states where applicable. Do not make an essential action discoverable only on hover.

### Iconography

Favor **Google Material Symbols Sharp**, with **200** weight and **48px optical size**, when introducing interface and supporting iconography. Use SVG assets through native Image blocks where appropriate. Use **32px** as a reference size for supporting icons and adjust displayed dimensions according to the control or composition.

Use simple, recognizable symbols to clarify meaning, navigation, or interaction. Maintain consistent weight and treatment, using `currentColor` where appropriate. Do not add icons to every heading, feature, or list item for decoration. Give icon-only controls accessible names; hide decorative icons from assistive technology when adjacent text already provides their meaning.

## Imagery

Imagery should reinforce the subject, character, and purpose of the experience while carrying meaningful visual weight. Prefer fewer, substantial images over small decorative imagery.

Hero imagery may be full-width, contained, layered, or integrated into the composition. Choose the treatment according to the visual thesis rather than defaulting to a full-width Cover block. When overlaying text, select imagery and tonal treatments that preserve legibility across crops and viewport sizes.

Choose cropping, focal point, scale, and positioning according to the composition while preserving subject details essential to the content. Do not use imagery merely to fill space, and avoid embedding essential copy or controls inside images.

When generating imagery, favor grounded color, credible subjects, and tonal qualities that complement the system. Do not equate refinement with generic beige interiors, empty architecture, or stock luxury imagery regardless of the subject.

## Motion

Motion should reinforce hierarchy, focus, and interaction without calling attention to itself. Use motion selectively to introduce content, clarify interaction, or add depth. Do not animate every section automatically.

Use **Fade In** for subtle introductions and **Fade In Up** when directional movement strengthens the composition. Entrance animations should play once as content enters the viewport. Apply motion to groups of related elements to preserve their visual relationships.

In WordPress, use Suede’s **Fade In** (`is-style-fade-in`) and **Fade In Up** (`is-style-fade-in-up`) block styles on Group blocks. Wrap other blocks in a Group when entrance motion is desired. Preserve the existing CSS-based implementation without introducing JavaScript, custom attributes, or additional animation controls.

Use **250ms** for quick interface transitions and **500ms** for larger visual movement, with **ease-out** timing. For directional entrance motion, use a travel distance of **30px**. Use the **Zoom** (`is-style-zoom`) block style on Cover, Image, and Post Featured Image blocks for a restrained hover scale of **1.05**. Contain the enlargement within the intended image area and reserve zoom for imagery.

Scroll reveal is enabled by default at viewport widths of **600px and above** in supporting browsers when reduced motion is not requested. Add `no-scroll-reveal` to the Group inside the header template part to disable it.

Treat motion as progressive enhancement. Content must remain immediately visible when animation is unsupported or reduced motion is requested. Meaning, navigation, and interaction must survive with motion disabled.

## Review

Before delivering a new composition or meaningful revision, check the rendered result against these questions:

- Is the primary visual priority clear, with supporting content visibly subordinate?
- Do typography, imagery, and space express a coherent thesis rather than a generic template?
- Do repeated elements behave consistently, with variation justified by content?
- Do widths, spacing, and grouping communicate useful relationships?
- Does the composition retain its intent across narrow, intermediate, and wide viewports?
- Are text, controls, and every interaction state readable and accessible on their actual backgrounds?
- Does the experience remain usable with keyboard input, enlarged text, and motion disabled?
- Are referenced presets, assets, and capabilities verified in the implementation?
- Can anything be removed without weakening meaning, function, or character?

When rendered verification is unavailable, distinguish design intent from verified behavior. Do not claim checks that were not performed.

## Application

Treat these specifications as design guidance, not templates. Preserve Suede’s visual character when working within its established aesthetic. Apply the underlying principles according to content, context, and medium. Variation should strengthen the composition rather than add novelty.

When building an independent theme from Suede, establish a visual language appropriate to the project and replace this document accordingly. Refer to `AGENTS.md` for development, implementation, and validation guidance.
