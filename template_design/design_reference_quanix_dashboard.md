# Design Reference — Quantic Analytics Dashboard

> A flexible UI design system inspired by the supplied dashboard screenshot. Use the visual language and component rules as a reference—not a rigid page template. Adapt layouts to the content, data density, screen size, and product requirements.

## 1. Design Direction & Vibe

- **Style:** modern SaaS analytics dashboard, quiet enterprise, minimal, refined, data-focused.
- **Mood:** calm, warm, precise, professional, slightly premium; avoid cold or overly futuristic styling.
- **Visual character:** light interface, soft neutral surfaces, subtle borders, rounded corners, restrained color accents, compact typography, and low-noise data visualizations.
- **Priority:** content and data readability first. Decorative elements should not compete with information.
- **Density:** moderately dense dashboard layout; use compact cards and tables while keeping clear spacing and hierarchy.
- **Avoid:** excessive gradients, strong shadows, glassmorphism, oversized headings, heavy outlines, saturated backgrounds, and unnecessary animation.

## 2. Color Palette

Use the screenshot's warm off-white and pale beige base with muted orange as the primary accent. The values below are suggested approximations and can be adjusted to match the product brand.

### Core tokens

| Token | Suggested value | Use |
|---|---|---|
| `--app-bg` | `#F4F1EA` | Warm overall canvas / page background |
| `--surface` | `#FFFFFF` | Main cards, dropdowns, popovers |
| `--surface-soft` | `#FAF8F4` | Soft inset areas and secondary surfaces |
| `--surface-warm` | `#F1E8D9` | Warm highlighted surface / selected area |
| `--border` | `#E7E2D9` | Subtle card and control borders |
| `--border-strong` | `#D6CFC4` | Emphasis borders, separators |
| `--text-primary` | `#202124` | Titles, main labels, key values |
| `--text-secondary` | `#686868` | Supporting labels and metadata |
| `--text-muted` | `#929292` | Timestamps, hints, chart labels |
| `--accent` | `#E98B58` | Primary accent, chart highlights, selected states |
| `--accent-hover` | `#D97845` | Hover / active accent |
| `--accent-soft` | `#FCE9DB` | Soft accent backgrounds |
| `--success` | `#55A879` | Positive trend, success state |
| `--success-soft` | `#EAF5EE` | Positive background |
| `--danger` | `#D96B70` | Negative trend, errors |
| `--danger-soft` | `#FBECEE` | Negative background |
| `--warning` | `#D9A84E` | Warning indicators |
| `--info` | `#8B91B5` | Secondary chart series / info |

### Chart palette

Charts may use a controlled, muted multi-color palette:

- Warm orange: `#E98B58`
- Peach: `#F2B28D`
- Muted yellow: `#E7D58C`
- Sage green: `#A9C78B`
- Muted blue: `#9AA8C5`
- Lavender: `#A8A3C5`
- Soft coral: `#D98F82`
- Gray: `#C7C7C7`

Use color consistently across series and legend. Do not rely on color alone to communicate meaning—also use labels, markers, or patterns where appropriate.

## 3. Typography

- Use a clean contemporary sans-serif such as **Inter**, **Geist**, **Manrope**, or a system UI font.
- Overall type should feel compact and neutral rather than expressive.
- **Page title:** 24–30 px, medium/semibold.
- **Section title / card title:** 13–16 px, medium/semibold.
- **Body:** 12–14 px, regular.
- **Data labels / table cells:** 11–13 px, regular or medium.
- **Micro-label / metadata:** 10–11 px, muted.
- **KPI value:** 20–28 px, medium/semibold depending on importance.
- Use tabular numerals for data, counters, dates, currency, and percentages when available.
- Maintain clear contrast. Avoid overly light text for important values.

## 4. Layout & Grid

### Desktop

- Use a centered dashboard shell with a comfortable maximum width.
- Main content can use a 12-column grid or flexible CSS grid.
- Typical page gutters: 24–32 px.
- Card gap: 14–20 px.
- Top navigation height: approximately 48–60 px.
- Dashboard content should use a responsive grid; do not force all widgets to equal widths.
- Prefer aligned card edges and consistent vertical rhythm.

### Flexible composition rules

Choose the layout based on content—not every page needs the same structure:

- **Overview / KPI page:** KPI cards first, followed by charts and breakdowns.
- **Data-heavy page:** table/list gets the dominant width; supporting stats can sit above or beside it.
- **Analytics page:** chart cards in a grid, with filters and legends near the relevant chart.
- **Detail page:** entity summary, key facts, timeline, related data, and actions.
- **Form page:** single-column form for focused tasks; two-column only for related fields and adequate width.
- **Activity page:** chronological list or timeline.
- **Empty state:** use a simple icon/illustration, concise explanation, and one primary action.

### Responsive behavior

- **Large desktop:** 3–4 cards per row where content supports it; wide tables and multi-chart grids.
- **Laptop/tablet:** reduce grid columns and card density; charts may stack or span wider.
- **Mobile:** single-column cards; compact navigation; tables may scroll horizontally or transform into structured rows/cards. Keep primary actions visible and accessible.
- Never allow text, controls, charts, or tables to overflow the viewport unintentionally.

## 5. App Shell & Navigation

### Header / top navigation

- A compact horizontal navigation bar on desktop.
- Brand/logo at the left.
- Main navigation items centered or grouped in a clear sequence.
- Utility actions on the right: search, notifications, settings, menu, profile/avatar.
- Background may be white or warm-white, with subtle border and rounded shell.
- Active navigation should be indicated subtly with text color, a small indicator, or soft background—not a large colorful block.
- On smaller screens, collapse navigation into a menu/drawer while keeping logo and key actions available.

### Page header

- Page title aligned left.
- Optional subtitle, breadcrumbs, date range, filters, search, or contextual actions.
- Actions should be grouped and aligned consistently.
- Page header can be compact for data-heavy pages.

## 6. Cards & Panels

- White or very light warm surface.
- Border: 1 px subtle neutral.
- Radius: approximately 10–16 px; use a consistent radius scale.
- Shadow: none or extremely subtle; prefer borders to heavy shadows.
- Padding: 14–20 px, adjusted for content density.
- Cards should have clear title, optional subtitle/metadata, content area, and optional footer/action.
- Avoid nested cards unless there is a clear hierarchy.
- Card heights may be equal within a row when alignment improves readability, but should otherwise be content-driven.

### Suggested radius scale

- Small controls: 6–8 px.
- Cards: 10–14 px.
- Main shell / modal: 14–18 px.
- Pills: fully rounded.

## 7. Tables

Tables are a flexible component and should not be styled as a fixed design. Use the following rules:

- Use a clean white surface with a subtle divider between header and rows.
- Header labels: 10–12 px, muted, medium weight; uppercase only when appropriate.
- Row text: 12–14 px.
- Row height: approximately 38–52 px depending on density.
- Avoid heavy grid lines; use light horizontal dividers.
- Numeric values should be right-aligned where it improves comparison.
- Status values may use small muted badges.
- Support sorting, filtering, pagination, search, bulk selection, and row actions when needed.
- Long content should truncate with a tooltip or wrap according to the table's purpose.
- On mobile, allow horizontal scrolling or use a card-based row representation.
- Empty tables should include an informative empty state and relevant action.

## 8. Lists

- Use compact rows with consistent spacing and clear alignment.
- Each row may include an icon/avatar, primary label, secondary detail, metric, status, and action.
- Use subtle background highlight for selected or hovered rows.
- Avoid heavy separators; use spacing or thin lines.
- For ranking lists, make ranking, metric, and trend easy to scan.
- For activity lists, include time/date and maintain chronological hierarchy.

## 9. KPI / Metric Cards

- KPI cards should emphasize one primary number.
- Label is smaller and muted; value is prominent; optional comparison is secondary.
- Optional trend indicator may include percentage, arrow, and color.
- Keep trend context explicit: compared with previous period, target, or forecast.
- Use accent color sparingly; not every metric should be highlighted.
- When multiple KPIs appear together, maintain consistent baseline and formatting.

## 10. Charts & Graphs

### General style

- Minimal chart decoration; no heavy background grid.
- Use light gridlines, muted axis labels, compact legends, and clear tooltips.
- Chart card titles should state what is being measured.
- Use consistent series colors and legend order.
- Keep data labels only where they improve clarity; avoid clutter.
- Include units and time range where relevant.
- Always provide a meaningful tooltip and accessible text/context when possible.

### Chart types—choose based on data

- **Line chart:** trends over time, comparisons, forecast vs actual.
- **Area chart:** volume or cumulative trend; use soft fills and avoid opaque fills.
- **Bar chart:** category comparison, ranking, discrete values.
- **Grouped bar chart:** compare multiple series across categories.
- **Stacked bar chart:** composition or total split; only when cumulative comparison makes sense.
- **Horizontal bar chart:** ranking, long category labels, percentages.
- **Histogram:** distribution across intervals.
- **Donut/pie:** limited categorical proportions; use only when part-to-whole is the key message and categories are few.
- **Scatter plot:** relationships between two numeric values.
- **Heatmap:** dense time/category patterns.
- **Sparkline:** compact trend inside a KPI/list row.
- **Progress bar:** completion against a defined target.

### Chart interactions

Where useful, support hover tooltips, legend toggling, zoom or date-range selection, drill-down, and export. Do not add interactions to every chart automatically; use them only when they provide real value.

## 11. Buttons & Actions

### Primary button

- Accent orange fill, dark/white text based on contrast.
- Compact, rounded shape.
- Use for the most important action in a page or form.
- Example actions: Create, Save, Apply, Submit, Generate.

### Secondary button

- White/warm surface, subtle border, neutral text.
- Use for supporting actions such as Cancel, Export, View, or Reset.

### Tertiary / ghost button

- No strong background or border.
- Use for inline actions, navigation, and low-priority controls.

### Icon button

- Small square/circle, transparent or lightly tinted surface.
- Always include accessible label/tooltip for icon-only actions.

### Button behavior

- Clear hover, focus, active, disabled, and loading states.
- Do not place multiple competing primary buttons in the same action group.
- Use destructive colors only for destructive actions and require confirmation when appropriate.

## 12. Forms & Inputs

- Inputs have subtle neutral borders, white/warm-white background, and 6–9 px radius.
- Labels are visible above fields; placeholders are supplemental, not a replacement for labels.
- Use consistent field heights, approximately 36–44 px.
- Validation messages are concise and placed near the field.
- Focus state uses a subtle accent border or ring.
- Group related fields; use sections for long forms.
- Use appropriate input types, masks, and autocomplete.
- Include helper text only when it clarifies format, requirements, or behavior.
- Selects, date pickers, checkboxes, radios, toggles, and file upload controls should use the same visual language.

## 13. Badges, Status, Tags & Progress

- Badges should be small, low-contrast, and semantic.
- Default: neutral gray.
- Success: soft green.
- Warning: soft yellow/orange.
- Error: soft red.
- Information: soft blue/lavender.
- Use pills for short statuses or tags; avoid using badges for entire headings or decorative labels.
- Progress bars should be thin, clean, and labeled when the exact percentage matters.

## 14. Filters, Search & Toolbar

- Place filters near the content they control.
- Search should have a recognizable input and optional clear action.
- Use compact controls and consistent spacing.
- Prefer filter chips or dropdowns when the filter count is high.
- Show active filters clearly and provide a way to clear them.
- Toolbars may wrap on smaller screens; avoid overflow.

## 15. Modal, Drawer & Popover

- White or warm-white surface, subtle border, soft shadow, rounded corners.
- Clear title and close action.
- Use modal for focused tasks or confirmations; drawer for side-detail and contextual workflows; popover for small menus and quick controls.
- Keep content scannable and avoid unnecessary full-screen overlays.
- Confirm destructive actions with a clear explanation and explicit action.

## 16. Icons & Imagery

- Use consistent line icons (Lucide-style or similar).
- Default icon stroke should be thin/medium; avoid mixing icon libraries or styles.
- Icons should support meaning, not replace labels for important actions.
- Avatars may be circular with subtle border.
- Images should be clean and purposeful; use restrained cropping and consistent aspect ratios.
- For analytics-focused pages, avoid decorative illustrations unless needed for empty states or onboarding.

## 17. Motion & Interaction

- Motion is subtle and functional.
- Use short transitions around 120–220 ms for hover, focus, selection, and menu state.
- Cards may have a slight lift or border change on hover, but do not animate all cards continuously.
- Loading states should use skeletons or restrained progress indicators.
- Charts may animate on initial load only when it does not delay understanding.
- Avoid excessive parallax, bounce, long entrance animations, and motion that distracts from data.
- Respect reduced-motion preferences.

## 18. Accessibility

- Maintain WCAG-conscious contrast for text and controls.
- Keyboard focus must be visible.
- Use semantic headings, buttons, links, labels, table headers, and form controls.
- Ensure touch targets are comfortably sized on mobile.
- Do not use color alone for status or chart meaning.
- Provide alt text for meaningful imagery and accessible names for icon-only controls.
- Charts should include textual summaries or data alternatives where practical.

## 19. Content & Data Formatting

- Keep labels short, precise, and consistent.
- Use locale-aware formatting for dates, numbers, currency, and percentages.
- Show units next to values (e.g., ms, requests, users, tokens, minutes).
- Use consistent precision; avoid excessive decimal places.
- Distinguish actual, target, forecast, and comparison values clearly.
- Avoid vague labels such as “Value” or “Data” when a more specific label is possible.

## 20. Flexible Component Selection

**Do not force the UI to use every component type.** Choose only the components that support the task and available information.

- Use a **table** when users need to compare many records or inspect exact values.
- Use a **list** when items are sequential, ranked, or individually scannable.
- Use a **chart** when patterns, trends, distribution, or comparisons are easier to understand visually.
- Use **KPI cards** for important summary values.
- Use **columns/grid** to group related content and balance the page.
- Use **buttons** for actions; use links for navigation.
- Use **forms** for data input and editing.
- Use **badges** for compact status/category indicators.
- Use **timeline** for chronological events.
- Use **tabs** only when content groups are mutually exclusive and tabs improve navigation.
- Use **accordion** for optional or long content that should not dominate the page.
- Use **modal/drawer** for focused workflows, quick details, or confirmation.
- Use **empty/loading/error states** intentionally.

## 21. Design Consistency Checklist

Before finalizing a screen, check:

- [ ] Does the page feel calm, warm, modern, and professional?
- [ ] Is the hierarchy clear without excessive font sizes or colors?
- [ ] Is the main task/action obvious?
- [ ] Are spacing, border, radius, and typography consistent?
- [ ] Are tables, lists, charts, and cards selected according to the content?
- [ ] Is information density appropriate for the task?
- [ ] Do charts have clear labels, units, legends, and tooltips?
- [ ] Are buttons and controls visually consistent and have states?
- [ ] Is the responsive behavior considered?
- [ ] Is accessibility considered?
- [ ] Have unnecessary decoration and interactions been removed?

## 22. Implementation Guidance

When implementing this reference in a real project:

1. Define color, typography, spacing, radius, border, and shadow tokens centrally.
2. Create reusable components for cards, KPI cards, tables, lists, chart containers, buttons, form fields, badges, navigation, and page headers.
3. Keep page layouts content-driven and responsive.
4. Use design tokens instead of hard-coded colors in individual components.
5. Allow component variants (compact, standard, spacious; primary, secondary, ghost; success, warning, error) where useful.
6. Do not duplicate component styles for every page; reuse the system and extend only when the content requires it.
7. Prioritize accessibility, readability, and maintainable implementation over pixel-perfect imitation of the screenshot.

---

## Quick Design Summary

**Warm neutral canvas + white cards + muted orange accent + subtle borders + compact sans-serif typography + calm data visualization + flexible responsive grid.** The reference is a design direction, not a fixed layout: build the structure that best serves the content while preserving this visual language.
