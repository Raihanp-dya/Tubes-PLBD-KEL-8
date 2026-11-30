# design-reference.md

**Scope:** Visual design language only, extracted from the reference screenshot. Every item below describes *appearance*. The existing target project remains the sole authority for structure, features, and behavior. Where a component is not present in the target project, ignore the corresponding notes.

All values are visual estimates read from the screenshot (a ~1024px-wide frame) and should be treated as approximate design tokens, not exact measurements.

---

## 1. Overall Visual Character

- **Mood:** Modern, clean, professional, data-focused.
- **Core concept:** A **dark chrome frame** (sidebar + top bar) surrounding a **single bright, light content panel**. The strong dark/light contrast creates a "floating light canvas" effect.
- **Density:** Medium. Compact controls and small labels, but generous padding inside cards.
- **Accent strategy:** Neutral black/white/grey UI with **pastel accent colors** used almost exclusively for data and small highlights.

---

## 2. Color Palette

### 2.1 Neutrals — Dark Chrome
| Role | Approx. Value | Notes |
|---|---|---|
| App/chrome background (sidebar, top bar area) | `#14151A` | Near-black with a very slight cool/blue tint |
| Active nav item background | `#1F2026` | Slightly lighter than chrome; subtle lift |
| Search field background | `#1E1F25` | Slightly lighter than chrome, low contrast |
| Search placeholder text | `#6B6D76` | Muted grey |
| Primary text on dark | `#FFFFFF` | Nav labels, logo wordmark, user name |
| Secondary text on dark | `#9A9CA5` | Inactive icons/labels, user subtitle |

### 2.2 Neutrals — Light Content
| Role | Approx. Value | Notes |
|---|---|---|
| Main content panel background | `#EEF2F6` | Very light cool grey-blue |
| Card background | `#FFFFFF` | Pure white |
| Primary text on light | `#111216` | Near-black |
| Secondary text on light | `#6E7079` | Axis labels, legend labels, helper text |
| Card/control border | `#D5D9DF` | Thin, light grey |
| Chart grid / track | `#ECEEF1` | Extremely faint |
| Outer page backdrop (around the frame) | `#7B7E84` | Mid grey; presentation backdrop only |

### 2.3 Accent / Data Colors (pastel set)
| Role | Approx. Value |
|---|---|
| Sky blue (primary accent) | `#8FDDF5` |
| Mint green | `#A5F2C5` |
| Soft orange / amber | `#F7B76A` |
| Coral red | `#F4706C` |
| Charcoal (data) | `#25262B` |

### 2.4 Small Highlight Colors
| Role | Approx. Value |
|---|---|
| Notification badge background | `#3FC1E0` (bright cyan/teal) with white text |
| Logo gradient | Teal/cyan → deep blue (`#4DD0E1` → `#2B5FD9`) |
| Active nav icon | Cyan-blue fill (`#3AA9E8`) as the only colored nav icon |

### 2.5 Color Usage Rules
- Saturated color is **rare in the UI chrome**; color is reserved for data visualizations and tiny status marks.
- The black accent (charcoal) is used for **primary buttons, selected states, and the dominant data series**.
- Pastels are always **flat fills** — no gradients on data elements.

---

## 3. Typography

### 3.1 Typeface
- **Family style:** Geometric/neo-grotesque sans-serif with friendly, open letterforms, similar to **Plus Jakarta Sans / Plus Jakarta-like geometric sans** (comparable alternatives: Manrope, Poppins-adjacent, DM Sans).
- One family used throughout; hierarchy is created through **size and weight**, not font mixing.

### 3.2 Hierarchy
| Level | Approx. Size | Weight | Color | Example Use |
|---|---|---|---|---|
| Page title | 20–22px | SemiBold (600) | `#111216` | "Dashboard" |
| Brand wordmark | 20px | SemiBold–Bold | White | Logo text |
| Card title | 13–14px | Medium–SemiBold (500–600) | `#111216` | Card headings |
| Nav label | 12–13px | Medium (500) | White (active) / `#C9CBD2` (inactive) | Sidebar items |
| Button label | 11px | Medium (500) | Dark on light / white on dark | Header action buttons |
| Control/filter label | 9–10px | Regular, label part muted | Muted label + dark bold value | Filter dropdowns |
| Chart axis / legend | 9–10px | Regular (400) | `#6E7079` | Axis ticks, legend text |
| Data value labels | 10–11px | Medium | `#111216` | End-of-bar numbers, percentages |
| User name | 10px | SemiBold | White | Top bar profile |
| User subtitle | 9px | Regular | `#9A9CA5` | Top bar profile |

### 3.3 Typographic Traits
- Sentence/Title case; **no uppercase tracking** styles.
- Tight, clean line-height (~1.2–1.4).
- In compound controls, the **label is muted and regular weight** while the **selected value is darker and bolder**.
- Tooltip text pairs a **tiny muted caption** with a **bold white value**.

---

## 4. Spacing & Whitespace

- **Base unit:** ~4px, with common steps of 8 / 12 / 16 / 20 / 24px.
- **Content panel inset from frame:** ~16px from the sidebar and top bar edges.
- **Content panel inner padding:** ~20px.
- **Gap between cards:** ~16–18px (horizontal and vertical).
- **Card inner padding:** ~20px horizontally, ~16–18px at top, with a clear gap between the card header and the chart.
- **Sidebar item vertical rhythm:** ~45px per item (generous, airy).
- **Sidebar item inner padding:** ~12–16px horizontal; icon-to-label gap ~10–12px.
- **Filter control gap:** ~8px between adjacent controls.
- **Header-to-filter row gap:** ~16px.
- **Chart-to-legend gap:** ~20–24px; legend items spaced ~20–24px apart, with ~6px between swatch and label.
- **Overall feel:** Generous outer margins, compact interior controls.

---

## 5. Layout Proportions & Alignment

- **Sidebar width:** ~190px, roughly 18–20% of frame width, left-aligned and full height, same dark color as the top bar (a seamless "L-shaped" chrome).
- **Top bar height:** ~65–70px; elements are vertically centered.
- **Content panel:** Occupies the remaining area as one large rounded light surface with a visible margin from the dark chrome on all sides.
- **Card grid:** Upper row is two cards of **roughly equal width** (~50/50) separated by a small gutter; the lower card spans the **full width** of the panel.
- **Card height ratios:** Upper cards ≈ 190px tall; lower wide card ≈ 250px tall.
- **Alignment:**
  - Page title left-aligned; action buttons right-aligned on the same baseline.
  - Card title left-aligned; secondary controls (dropdown, overflow icon) right-aligned in the card header.
  - Top-bar utilities (icons, profile) grouped and right-aligned; search is left-aligned beside the menu icon.
  - Legends are **centered** under their charts.
- Edges of the header, filter row, and cards share a common left and right alignment line.

---

## 6. Border Radius

| Element | Approx. Radius |
|---|---|
| Main content panel | 12–14px |
| Cards | 10–12px |
| Search field | 8px |
| Buttons and dropdown controls | 5–6px (subtle rounding, not pills) |
| Active nav item | 8px |
| Tooltip | 6–8px |
| Notification badge | Fully round (circle) |
| Avatar | Fully round (circle) |
| Chart bars (vertical) | Fully rounded caps (pill-shaped) |
| Stacked horizontal bars | Small rounding (~3–4px) on the outer end only; inner segment joins are square |
| Legend swatches | Square with ~1–2px rounding |

**Rule:** Containers are softly rounded (large radius); small controls are slightly rounded (small radius); data marks use pill/rounded caps.

---

## 7. Border Styles

- **Cards:** Essentially borderless; separation comes from white-on-light-grey contrast, with at most a hairline border.
- **Buttons/dropdowns (light surface):** **1px solid** border in a mid-light grey (`#C9CDD3`) on dropdowns; the two primary header buttons use a **darker 1px border (`#25262B`)** with white fill.
- **Filled buttons:** The primary action is solid near-black with no visible border; the secondary action is white with a thin dark-grey border.
- **Search field:** No visible border; defined by a slightly lighter fill.
- **Chart grid lines:** Dashed, extremely faint, 1px (vertical dashed grid in the horizontal bar chart).
- **No heavy outlines** anywhere; borders are always thin and low-contrast except on the outlined header buttons.

---

## 8. Shadows & Depth

- **Overall depth:** Mostly flat, with depth achieved through **color layering** (dark chrome → light panel → white cards).
- **Main content panel:** Very soft, diffuse shadow separating it from the dark background (barely perceptible).
- **Cards:** No noticeable shadow, or an extremely subtle one; they sit on the light-grey panel via color contrast.
- **Tooltip:** Dark solid fill with a small pointer; no pronounced shadow.
- **Search field and active nav item:** Depth via slight lightness shift only (inset-like), no drop shadows.

---

## 9. Background Treatments

- **Chrome background:** Flat solid near-black. No texture, gradient, or pattern.
- **Content panel:** Flat solid very light cool grey.
- **Cards:** Flat solid white.
- **Chart background tracks:** Vertical vertical-bar chart uses **faint light-grey column tracks** behind each bar (rounded, alternating very subtle shade), giving a ghost-column effect.
- **Highlighted/hovered data element:** A bar filled with **diagonal white-on-black hatch stripes** to indicate emphasis.
- No imagery backgrounds, no glassmorphism, no gradients (except the small logo mark).

---

## 10. UI Component Visual Appearance

> Apply these only to components that **already exist** in the target project.

### 10.1 Sidebar Navigation
- Dark background, icon + label in a single row.
- Inactive items: muted light-grey icon and label, no background.
- Active item: slightly lighter dark pill/rectangle background, white label, **colored (cyan-blue) icon**.
- Icons left-aligned in a consistent column; labels share a left edge.
- A small chevron appears at the right edge of expandable items, in muted grey.

### 10.2 Top Bar
- Seamless with the sidebar color.
- Search field: wide, dark-grey filled, rounded rectangle, search icon at left, muted placeholder text.
- Utility icons (mail, bell) are outlined white, evenly spaced; the notification badge is a small cyan circle with white numeral, overlapping the icon's top-right corner.
- Profile: small round avatar, then name (bold white) over subtitle (muted grey) stacked.

### 10.3 Buttons
- **Primary (filled):** Solid near-black, white label, ~5px radius, compact height (~24px).
- **Secondary (outline):** White fill, 1px dark border, dark label, ~5px radius.
- **Large header buttons:** ~28–30px tall with ~14–16px horizontal padding; outline style with a dark 1px border.
- **Compact action buttons (e.g., Submit/Reset):** ~22–24px tall, smaller text.

### 10.4 Dropdowns / Select Controls
- White fill, 1px light-grey border, ~5px radius, ~22–24px tall.
- Muted label text followed by a bolder value; a small chevron icon at the far right.
- Same visual style is reused for in-card dropdowns (slightly smaller).

### 10.5 Cards
- White surface, ~10–12px radius, no heavy border or shadow.
- Header row: title (medium/semibold) + small circular help icon (outlined, muted) at left; dropdown + three-dot overflow icon at right.

### 10.6 Tooltip
- Dark near-black rounded rectangle with a small downward pointer.
- Two columns of text: tiny muted caption above, bold white value below.
- Compact padding (~8–10px).

### 10.7 Charts (visual styling only)
- **Vertical bar chart:** Thick, rounded-capsule bars in solid charcoal; ghost tracks behind; axis labels in small muted text; faint horizontal gridlines are nearly invisible.
- **Donut chart:** Thick ring with a large empty center; flat pastel segments with no separator strokes (or hairline white); percentage labels placed outside the ring, connected by thin dark leader lines.
- **Stacked horizontal bars:** Uniform bar height (~14px) with consistent spacing between rows; segments are flat pastel/charcoal fills; the outer right end rounded; numeric total in dark text placed just beyond the bar end; the left end is square/flush with the axis.
- **Axes:** Small muted-grey ticks; no axis lines (or extremely faint); dashed vertical gridlines.
- **Legends:** Small square swatches + small muted label, in a horizontal row centered below the chart.

### 10.8 Icons
- See Section 11.

---

## 11. Icon Visual Style

- **Style:** **Outline/line icons**, consistent ~1.5px stroke, rounded line caps and joins.
- **Size:** ~16–18px for navigation and utilities; ~10–12px for chevrons and help icons.
- **Color:** Muted light grey on dark (inactive), white (utility icons), and one cyan-blue filled/duotone state for the active navigation icon.
- **Shape language:** Simple geometric silhouettes with slight rounding, minimal interior detail.
- **Small icons:** Chevrons are thin and muted; help ("?") icons are small outlined circles; overflow icon is three horizontal dots in a muted grey.
- Icon weight matches text weight visually — nothing bolder or more decorative than the labels beside it.

---

## 12. Visual Hierarchy

1. **Highest emphasis:** Page title (largest, boldest, near-black on the light panel) and the dark/solid elements (primary button, charcoal data series, tooltip).
2. **Second level:** Card titles and chart data (pastel color blocks create focal areas).
3. **Third level:** Controls and filters (outlined, small, low-contrast).
4. **Lowest emphasis:** Axis labels, legends, helper icons, placeholder text (small, muted grey).

**Hierarchy mechanisms:**
- **Contrast:** Dark chrome vs. bright panel anchors the whole composition.
- **Scale:** Only one large text size (page title); everything else is compact.
- **Color:** Pastel accents draw attention to data; the UI otherwise stays monochrome.
- **Weight:** Muted-regular labels paired with darker, bolder values.
- **Whitespace:** Generous card padding and gutters keep a dense data view feeling uncluttered.

---

## 13. Quick Reference — Design Tokens (Summary)

```
Colors
  chrome-bg:        #14151A
  chrome-raised:    #1F2026
  panel-bg:         #EEF2F6
  card-bg:          #FFFFFF
  text-primary:     #111216
  text-muted:       #6E7079
  text-on-dark:     #FFFFFF
  text-muted-dark:  #9A9CA5
  border-light:     #D5D9DF
  accent-blue:      #8FDDF5
  accent-mint:      #A5F2C5
  accent-amber:     #F7B76A
  accent-coral:     #F4706C
  accent-charcoal:  #25262B
  badge-cyan:       #3FC1E0

Radius
  panel: 12–14px | card: 10–12px | control: 5–6px | search: 8px | pill/circle: 999px

Spacing scale
  4 / 8 / 12 / 16 / 20 / 24px

Type scale
  22 / 14 / 12 / 11 / 10 / 9px  (single geometric sans, weights 400–600)

Stroke
  Icons 1.5px rounded | Borders 1px | Grid lines 1px dashed
```

---

## 14. Application Notes (Visual Only)

- Translate these tokens onto the **existing** layout, components, and pages of the target project without altering their structure or behavior.
- If the target uses a light-only theme, adopt the **neutral light panel + white card + black primary + pastel accent** relationships; if it has a sidebar/header, adopt the dark chrome treatment for those existing areas.
- Components absent from the target project should not be introduced to match the reference.
- When a target component has no direct counterpart described above, derive its look from the closest token set (radius, border, spacing, type scale) in this document.
