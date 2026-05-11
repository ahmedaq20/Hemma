# Massar Premium SaaS Dashboard Design System

This system translates the requested dashboard direction into an implementation-ready Laravel, TailwindCSS, FilamentPHP, and Bootstrap theme. No image was available in the thread, so the extraction is based on the stated visual target: dark neon enterprise sidebar, clean white dashboard surfaces, soft shadows, generous spacing, fintech readability, and first-class Arabic RTL support.

## 1. Visual Identity

The interface should feel calm, precise, and operational. The sidebar carries the brand energy through deep ocean blue, cyan glow, glass-like active states, and high contrast navigation. The content surface stays quiet: soft gray app background, white cards, low-contrast borders, restrained shadows, and generous spacing.

Design language:

- Premium enterprise minimalism.
- Fintech-grade trust and clarity.
- Dark navigation with neon cyan accents.
- White analytical work surfaces.
- Low visual noise and high scan speed.
- RTL-first Arabic dashboard ergonomics.

UX philosophy:

- Make navigation memorable, but keep task surfaces calm.
- Use whitespace as hierarchy, not decoration.
- Give data room to breathe without lowering information value.
- Keep actions predictable and close to the content they affect.
- Use semantic color only for state, risk, progress, or alerts.
- Preserve layout stability during loading, filtering, and empty states.

Interface personality:

- Confident, controlled, and professional.
- Modern without looking playful.
- Polished enough for executives, dense enough for operators.
- Comfortable for long work sessions.

## 2. Color System

Primary identity:

- Deep Ocean Blue: `#06101d`, `#09172a`, `#0d2038`
- Neon Cyan Blue: `#16c8ff`, `#38d7ff`, `#7be7ff`
- Electric Blue Glow: `rgba(22, 200, 255, 0.42)`

Light theme:

- App background: `#f6f8fb`
- Soft section background: `#f9fafc`
- Card surface: `#ffffff`
- Raised surface: `#ffffff`
- Muted surface: `#f3f6fa`
- Primary text: `#0f172a`
- Secondary text: `#334155`
- Muted text: `#64748b`
- Subtle text: `#94a3b8`
- Border: `#e5eaf1`
- Soft border: `#eef2f7`

Dark theme:

- App background: `#06101d`
- Section background: `#09172a`
- Card surface: `#0d2038`
- Raised surface: `#102a46`
- Muted surface: `#142f4d`
- Primary text: `#f8fafc`
- Secondary text: `#dbeafe`
- Muted text: `#a8b5c7`
- Border: `rgba(148, 163, 184, 0.18)`

Status colors:

- Success: `#16a34a`, soft `#ecfdf3`
- Warning: `#f59e0b`, soft `#fff7e6`
- Danger: `#dc2626`, soft `#fef2f2`
- Info: `#0284c7`, soft `#eef8ff`

Implementation source:

- CSS variables live in `resources/css/design-system.css`.
- Tailwind tokens live in `tailwind.config.js`.
- Bootstrap variables are mapped through `--bs-*` variables in the CSS layer.

## 3. Sidebar

The sidebar is the main brand object. It should read as a premium dark navigation rail rather than a flat menu. Its layered background combines a deep ocean gradient with a cyan radial glow. Active items use a translucent blue/cyan surface, cyan text, and a soft glow shadow.

Rules:

- Desktop width: 260-280px.
- Collapsed width: 84-88px.
- Item height: 44-48px.
- Icon size: 20px.
- Radius: 12px.
- Item gap: 4-6px.
- Section padding: 14-20px.

Behavior:

- Hover: subtle background reveal and 1px lift.
- Active: persistent glow and cyan text.
- Open groups: soft white overlay, not full glow.
- Mobile: off-canvas drawer with dark overlay and blur.
- Collapse: fade labels before shrinking width.
- Keyboard: arrow navigation, visible cyan focus ring, Escape closes drawer.

RTL:

- Sidebar sits on the right in RTL shells.
- Use logical spacing and avoid hardcoded left/right offsets.
- Directional icons should be mirrored only when they imply movement.

## 4. Navbar

The navbar is a quiet productivity bar. It should be sticky, detached, lightly blurred, and visually subordinate to the page content.

Rules:

- Height: 72px.
- Radius: 20px when detached.
- Background: white at 84 percent opacity with `backdrop-filter: blur(18px)`.
- Border: soft neutral.
- Shadow: low elevation.

Recommended modules:

- Page title and optional breadcrumb.
- Command search trigger with `/` or `Ctrl/Cmd + K`.
- Notification center with grouped events.
- Profile menu with role context.
- Date range selector on analytics pages.

Responsive behavior:

- Mobile keeps menu, title, notifications, and profile.
- Search becomes an icon that opens the command palette.
- Long page titles clamp to one line.

## 5. Card System

Cards are white work surfaces with soft depth. They should look calm and expensive, not decorative.

Rules:

- Radius: 16px.
- Padding: 24px desktop, 18px mobile.
- Border: `1px solid var(--ds-border-soft)`.
- Shadow: `var(--ds-shadow-card)`.
- Header gap: 12-16px.
- Internal section gap: 16-24px.

KPI card anatomy:

- Label: 13-14px, muted.
- Value: 28-32px, weight 700.
- Icon box: 40-44px, tinted semantic or brand background.
- Delta badge: compact, semantic, non-aggressive.
- Helper text: one muted line.

States:

- Hover: border shifts toward cyan, card lifts 2px.
- Loading: skeleton blocks preserve the final layout.
- Empty: muted icon, clear title, short helper, optional action.
- Error: soft danger callout with retry action.

Responsive grid:

- KPI cards: `repeat(auto-fit, minmax(240px, 1fr))`.
- Analytics: 2:1 layout on desktop, single column below large tablet.
- Tables: full-width card with sticky header.

## 6. Charts And Data Visualization

Charts should feel executive-level: precise, soft, and readable.

Principles:

- Use cyan/blue for the primary series.
- Reserve green, orange, and red for meaning.
- Avoid rainbow palettes.
- Use smooth lines and moderate stroke.
- Reduce grid line contrast.
- Keep legends compact and close to chart titles.
- Tooltips should be white, rounded, and shadowed.

ApexCharts baseline:

```js
export const massarApexTheme = {
  chart: {
    fontFamily: 'Inter, Cairo, sans-serif',
    toolbar: { show: false },
    background: 'transparent'
  },
  colors: ['#16c8ff', '#3b82f6', '#16a34a', '#f59e0b', '#dc2626'],
  stroke: { curve: 'smooth', width: 3 },
  grid: { borderColor: '#eef2f7', strokeDashArray: 4 },
  xaxis: {
    labels: { style: { colors: '#64748b', fontSize: '12px' } },
    axisBorder: { show: false },
    axisTicks: { show: false }
  },
  yaxis: {
    labels: { style: { colors: '#64748b', fontSize: '12px' } }
  },
  tooltip: {
    theme: 'light',
    style: { fontSize: '13px' }
  }
};
```

Chart.js baseline:

```js
export const massarChartJsTheme = {
  color: '#64748b',
  font: { family: 'Inter, Cairo, sans-serif', size: 12 },
  plugins: {
    legend: {
      labels: { usePointStyle: true, boxWidth: 8, boxHeight: 8 }
    },
    tooltip: {
      backgroundColor: '#ffffff',
      titleColor: '#0f172a',
      bodyColor: '#334155',
      borderColor: '#e5eaf1',
      borderWidth: 1,
      padding: 12
    }
  },
  scales: {
    x: { grid: { display: false }, border: { display: false } },
    y: { grid: { color: '#eef2f7', borderDash: [4, 4] }, border: { display: false } }
  }
};
```

## 7. Typography

Arabic fonts:

- Cairo for primary UI.
- IBM Plex Sans Arabic for dense operational text.
- Alexandria for premium headings if desired.

English fonts:

- Inter for product UI.
- Plus Jakarta Sans for display headings.

Scale:

- Page title: 30/38, weight 800.
- Section title: 20/28, weight 700.
- Card title: 15/22, weight 700.
- Body: 14/22, weight 400-500.
- Small: 13/20.
- Caption: 12/18.
- KPI value: 30/38, weight 800.

Rules:

- Keep letter spacing at 0 for Arabic and dashboard text.
- Use tabular numbers for metrics and table numeric columns.
- Do not scale type with viewport width except controlled heading clamps.
- Prefer line-height over font size for Arabic readability.

## 8. Layout And Spacing

Spacing is based on an 8px system:

- 4px: icon/text micro gaps.
- 8px: compact control gaps.
- 12px: input and badge internal rhythm.
- 16px: default component gap.
- 24px: card padding and grid gap.
- 32px: page section gap.
- 40px: major dashboard region gap.
- 48px: page-level separation.

Dashboard composition:

- Page title row.
- KPI grid.
- Primary analytics row.
- Secondary widgets.
- Data table or activity stream.

Container:

- Desktop content padding: 32px.
- Tablet: 24px.
- Mobile: 16px.
- Max width: 1480px.

## 9. Component System

Buttons:

- Primary: blue to cyan gradient, subtle shadow.
- Secondary: white surface with border.
- Ghost: transparent with soft blue hover.
- Danger: semantic red, no glow.
- Heights: 36px compact, 40px default, 44px large.

Inputs:

- Height: 42px.
- Radius: 12px.
- Border: soft neutral.
- Focus: cyan ring.
- Prefix icons for search and filters.

Tables:

- Header: soft gray background, muted uppercase only where useful.
- Row height: 56-64px.
- Hover: soft cyan-gray.
- Sticky header for long tables.
- Numeric cells use tabular numbers.

Dropdowns:

- Radius: 16px.
- Shadow: card depth.
- Items: 40px minimum touch height.
- Motion: fade and 4px slide.

Modals:

- Sizes: 480, 640, 840px.
- Backdrop: `var(--ds-overlay)` with blur.
- Header and footer fixed.
- Body scrolls independently.

Badges:

- Radius: full.
- Soft backgrounds.
- Semantic color only when meaningful.

Empty states:

- Icon in muted circle.
- Short title.
- One-line explanation.
- Primary action only when it moves the workflow forward.

## 10. Motion System

Motion tokens:

- Fast: 120ms.
- Base: 180ms.
- Slow: 260ms.
- Ease: `cubic-bezier(.2, .8, .2, 1)`.

Rules:

- Hover transitions stay under 180ms.
- Cards lift 2px maximum.
- Sidebar collapse uses 260ms.
- Dropdowns fade and move 4px.
- Skeleton shimmer is slow and low contrast.
- Respect `prefers-reduced-motion`.

## 11. TailwindCSS Architecture

Use `ds-*` names for design-system tokens:

- `ds.ocean.*`
- `ds.cyan.*`
- `ds.blue.*`
- `ds.surface.*`
- `ds.text.*`
- `ds.border.*`

Naming conventions:

- CSS components use `.ds-*`.
- Bootstrap overrides are variable-driven.
- Blade components should expose variants like `primary`, `secondary`, `ghost`, `danger`.
- Avoid hardcoded colors in views.

Dark mode:

- Support `.dark`, `[data-theme="dark"]`, and `[data-style="dark"]`.
- Do not duplicate component classes for dark mode when variables can switch.

RTL strategy:

- Use logical CSS properties: `padding-inline`, `margin-inline`, `inset-inline`.
- Use Bootstrap RTL utilities already present in the project.
- Prefer `ms-*` and `me-*` instead of `ml-*` and `mr-*`.

## 12. FilamentPHP Strategy

When Filament is added, the same tokens should drive the panel:

- Set primary color to blue/cyan.
- Override sidebar background with the ocean gradient.
- Use the same card radius and shadow.
- Apply table density and sticky headers.
- Map form focus rings to `--ds-focus-ring`.
- Keep Arabic `dir="rtl"` at the panel root.

Recommended Filament theme file:

```css
@import "../../../../resources/css/design-system.css";

.fi-sidebar {
  background:
    radial-gradient(circle at 22% 0%, rgba(22, 200, 255, 0.20), transparent 16rem),
    linear-gradient(180deg, var(--ds-ocean-950), var(--ds-ocean-900));
}
```

## 13. Bootstrap Compatibility

Bootstrap is supported by mapping `--bs-*` variables to design-system tokens:

- `--bs-primary`
- `--bs-body-bg`
- `--bs-body-color`
- `--bs-heading-color`
- `--bs-border-color`
- `--bs-border-radius`
- `--bs-card-border-radius`

Project-specific overrides in `resources/css/design-system.css` upgrade cards, navbar, sidebar, buttons, forms, tables, dropdowns, badges, and pagination without requiring every Blade file to be rewritten.

## 14. Accessibility And Productivity

Required improvements:

- Visible focus rings on every interactive element.
- Keyboard-friendly sidebar and dropdowns.
- Command palette for global search.
- Saved filters for enterprise tables.
- Density switcher for long data screens.
- Loading, empty, error, and permission states for every data widget.
- Notification center with grouped alerts.
- Persistent user preferences for theme, language, density, and sidebar state.
- Responsive table alternatives on mobile.
- Data export and date comparison for charts.

The final product direction is a premium Arabic-ready SaaS dashboard where the navigation is visually distinctive, the content is quiet and readable, and the component system can scale across Laravel Blade, Tailwind utilities, Bootstrap screens, and future Filament panels.
