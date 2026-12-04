# Design Reference: "ASCEND" Dashboard Visual Language
 
> Implementation-oriented visual specification extracted from **one** reference screenshot (1600 × 1200 px canvas, single desktop viewport).
> Scope: visual styling only. No functionality, behavior, or framework guidance is implied.
 
---
 
## 0. How to Read This Document
 
**Confidence tags** (used on every measurement and color):
 
| Tag | Meaning |
|---|---|
| **[O]** | **Observed**: the element, hue, or shape is clearly visible. Exact value still measured by eye. |
| **[E]** | **Estimated**: value inferred from proportions or visual judgment; may be ±10–15%. |
| **[N/A]** | Not observable in the screenshot. Do **not** invent. |
 
**Units:** All pixel values are in **screenshot pixels** (1600 × 1200 canvas). The artboard is ~1436 px wide, so treat values as a *1× desktop reference at ≈1440 px* wide. Preserve the **ratios** if scaling.
 
**HEX values:** No pixel sampling was possible; every HEX is an **approximation** by visual match, even where the hue itself is [O].
 
**Limitations of the source:** Single viewport, single page state, no hover/focus/pressed screenshots, no responsive variants, no sidebar, tables, forms (other than a search field), or modals.
 
---
 
## 1. Visual Identity
 
### 1.1 Style Direction
- **Modern, soft, minimal "fintech/e-commerce analytics" aesthetic** [O].
- **Soft UI / light neumorphic-adjacent layering**: nested light-gray and white surfaces with very soft shadows, no hard dividers [O].
- **One dominant brand accent (vivid violet/purple)** against a near-monochrome neutral base, with small, saturated semantic and chart accents (teal, green, black, yellow, red) [O].
- **Rounded everywhere**: large radii on containers, full pill radii on controls, circular icon buttons [O].
### 1.2 Visual Personality
- Clean, airy, friendly, premium, lightweight.
- Generous whitespace inside cards; low information density per card.
- Light-weight large numerals create an elegant, editorial look rather than a heavy "data-dense" one.
### 1.3 Layout Composition
Layers from outside in [O]:
 
1. **Page background**: flat light gray.
2. **Artboard / app frame**: very large rounded container, slightly lighter than the page, with a diffuse soft shadow.
3. **Top navigation row**: floating pill-shaped groups (no full-width bar).
4. **Two content panels** side by side (a wide left panel, a narrower right panel), each a large rounded, near-white container.
5. **Cards** inside panels: white, rounded, hairline-bordered.
### 1.4 Visual Hierarchy
1. **Brand-colored filled card** (Total Balance) is the strongest focal point: the only large solid-color block.
2. **Large light-weight numerals** (≈ 38–42 px) are the primary data emphasis across cards.
3. **Gauge and bar chart** are secondary focal points, rendered in the brand purple.
4. **Card titles** (medium weight, ~18 px) anchor each card.
5. **Gray captions / labels** (~13–14 px) are tertiary.
6. **Product imagery** is the only photographic content and sits in a muted gray tile.
### 1.3 Content Organization Pattern
Every card follows: **Title (top-left) → optional icon button (top-right) → primary value or visualization → supporting caption/metadata**.
 
---
 
## 2. Color System
 
### 2.1 Brand / Primary
| Token | HEX (approx.) | Tag | Usage observed |
|---|---|---|---|
| `primary` | **#6C33F0** | [O] hue / [E] HEX | Active nav pill, Total Balance card fill, active tab pill, active chart bar, gauge progress arc, progress-bar fills, tooltip "↑ 329" pill, "Product" donut ring and legend square |
| `primary-stripe-light` | **#8F63F7** | [E] | Lighter diagonal stripes on active bar and one progress bar (white overlay ≈ 20–25 % on primary) |
| `primary-handle` | #6C33F0 with 2 px white ring | [E] | Slider handle on the highlighted progress bar |
 
### 2.2 Secondary / Chart Accents
| Token | HEX (approx.) | Tag | Usage |
|---|---|---|---|
| `accent-teal` | **#7DE8D6** | [O] hue / [E] HEX | "Service" donut ring and legend square |
| `accent-green` | **#22C73E** | [O] hue / [E] HEX | "Merchandise" donut ring and legend square |
| `accent-black` | **#1A1A1A** | [O] hue / [E] HEX | "Events" donut ring and legend square |
| `accent-yellow` | **#FFE83D** | [O] hue / [E] HEX | Discount badges ("-30%", "-20%") |
 
### 2.3 Semantic Colors (as visually used)
| Token | HEX (approx.) | Tag | Usage |
|---|---|---|---|
| `positive-text` | **#1BA33A** | [E] | "+$1,837" delta text, "$1,982" highlight, up-arrows |
| `positive-bg` | **#DDF7E1** | [E] | Pill behind "↑ 24,92%" |
| `negative-text` | **#E5392F** | [E] | Down-arrow beside the Revenue value |
| `negative-bg` | **#FFE3E1** | [E] | Pill behind "7 days" tag (text in red) |
| `negative-tag-text` | **#E5392F** | [E] | "7 days" text |
 
> Note: green is used for upward/positive, red for downward/negative/alert tag. These are the only semantic color roles visible.
 
### 2.4 Backgrounds & Surfaces
| Token | HEX (approx.) | Tag | Usage |
|---|---|---|---|
| `bg-page` | **#EFEFEF** | [E] | Outermost canvas |
| `bg-artboard` | **#F6F6F6** | [E] | Large rounded app frame |
| `bg-panel` | **#FAFAFA** | [E] | Left and right content panels (fading slightly toward #F4F4F4 at edges) |
| `surface-card` | **#FFFFFF** | [O] | Standard cards (Total Income, Total Spending, Statistic, Savings, Top Product, Monthly Target, Income Breakdown), nav pills |
| `surface-card-primary` | `primary` | [O] | Total Balance card |
| `surface-muted` | **#F3F3F3** | [E] | Inactive tab pills, dropdown pills, circular icon buttons on white cards, search field fill (appears slightly lighter/whiter) |
| `surface-track` | **#EFEFEF** | [E] | Progress-bar tracks, gauge track, inactive donut ring tracks, inactive chart bars |
| `surface-image-tile` | **#F5F5F5** | [E] | Product image tile background |
 
### 2.5 Text Colors
| Token | HEX (approx.) | Tag | Usage |
|---|---|---|---|
| `text-primary` | **#161616** | [E] | Titles, large numerals, nav labels, list labels, prices |
| `text-secondary` | **#6F6F6F** | [E] | Captions, legend labels (Product / Service…), "Hello", axis labels may appear slightly darker (#2B2B2B) |
| `text-tertiary` | **#9A9A9A** | [E] | Search placeholder, strikethrough original prices, "Target/Revenue/Today" labels |
| `text-on-primary` | **#FFFFFF** | [O] | Text on purple surfaces and on the black tooltip |
| `text-on-yellow` | **#1A1A1A** | [E] | "-30%" / "-20%" badge text |
 
### 2.6 Border Colors
| Token | HEX (approx.) | Tag | Usage |
|---|---|---|---|
| `border-card` | **#EBEBEB** | [E] | 1 px outline on white cards |
| `border-divider` | **#EDEDED** | [E] | Horizontal hairlines (Monthly Target divider; Income Breakdown rows) |
| `border-white-ring` | #FFFFFF | [E] | Ring around slider handle |
 
### 2.7 Other
| Token | Value | Tag | Usage |
|---|---|---|---|
| `tooltip-dark` | **#111111** | [O] | "82%" tooltip pill on slider handle |
| `logo-gradient` | Magenta/pink → violet → orange-red accent | [O] | Logo mark only; not reused elsewhere |
 
---
 
## 3. Typography System
 
### 3.1 Font Family
- **Single sans-serif family throughout** [O].
- Approximate category: **modern geometric sans** (round counters, single-story-feeling "a" not confirmed; open apertures; closely resembles *Plus Jakarta Sans / Urbanist / Satoshi / General Sans* style) [E].
- No serif, mono, or display secondary face observed.
- Numerals are **proportional, clean, and light** at large sizes.
- A fallback should be a neutral geometric/grotesque sans.
### 3.2 Scale (estimated)
| Role | Size | Weight | Line-height | Letter-spacing | Color | Tag |
|---|---|---|---|---|---|---|
| Display numeral (Total Balance / Income / Spending, Savings amount, "+68%") | ~38–42 px | **Light–Regular (300–400)** | ~1.1 | slightly tight (≈ −0.5 to −1 %) | white on primary / `text-primary` | [E] |
| Gauge center numeral ("76,65%") | ~40 px | Light–Regular (300–400) | ~1.1 | slightly tight | `text-primary` | [E] |
| Card title ("Total Balance", "Statistic", "Savings", "Monthly Target", "Income Breakdown") | ~18 px | **Medium (500)** | ~1.3 | normal | `text-primary` / white | [E] |
| Section title ("Top Product") | ~20 px | Medium (500) | ~1.3 | normal | `text-primary` | [E] |
| Nav label | ~18 px | Regular (400); active = Medium (500) | ~1.2 | normal | `text-primary`; active white | [E] |
| Brand wordmark ("ASCEND") | ~21 px | **Bold (700)**, uppercase | ~1.1 | slightly wide (+1–2 %) | `text-primary` | [E] |
| List label / value (2nd Store rows, Income Breakdown amounts, product name) | ~16 px | Regular (400) | ~1.4 | normal | `text-primary` | [E] |
| Price (current) | ~18 px | Medium (500) | ~1.3 | normal | `text-primary` | [E] |
| Price (original, struck) | ~13 px | Regular (400) | ~1.3 | normal | `text-tertiary`, line-through | [E] |
| Stat value under gauge ("$19k") | ~20 px | Regular–Medium | ~1.2 | normal | `text-primary` | [E] |
| Tab / pill label ("Consumer Delight", "Weekly", "January") | ~14 px | Regular (400) | ~1.2 | normal | white on primary; `text-primary` on muted | [E] |
| Axis labels (mon–sun), legend labels, user greeting name | ~14–16 px | Regular (400) | ~1.2 | normal | `text-secondary` / `text-primary` | [E] |
| Caption / helper ("+$1,837 than last month.", gauge caption, "Exemplary Service…") | ~13–15 px | Regular (400) | ~1.5 | normal | `text-secondary` | [E] |
| Micro labels ("Target", "Revenue", "Today", "Hello", donut labels) | ~12–14 px | Regular (400) | ~1.3 | normal | `text-tertiary` / `text-secondary` | [E] |
| Badge / tag text ("-30%", "7 days") | ~12 px | Regular–Medium | ~1 | normal | per badge | [E] |
 
### 3.3 Typography Rules
1. **Large numerals are light/regular weight, never bold.** Hierarchy comes from size and color, not weight.
2. **Titles are medium (500)**; there is no heavy (700+) text except the brand wordmark.
3. **Case:** Sentence/Title case everywhere; weekday labels are **lowercase** ("mon", "tue"); only the brand wordmark is uppercase.
4. **Alignment:** Left-aligned by default; the Monthly Target gauge content and caption are center-aligned; chart labels are center-aligned under bars.
5. **Number formatting seen:** `$8,136.25`, `$1,200/$2000`, `76,65%`, `24,92%`, `$902.837`, `$19k`. Currency symbol precedes the amount; the original product price is struck through next to current price. (Separators are inconsistent in the source; preserve whichever the target site's locale uses.)
6. **Emphasis inside body text:** a single phrase is colored (green) instead of bolded (e.g., "+$1,837", "$1,982").
---
 
## 4. Spacing and Layout
 
### 4.1 Overall Frame (all [E])
| Item | Value |
|---|---|
| Canvas | 1600 × 1200 |
| Artboard (app frame) | ~1436 × 1016, inset ~82 px left/right, ~92 px top |
| Artboard radius | ~48–56 px |
| Header row height | ~50 px (controls), row sits ~20 px below artboard top |
| Header → panels gap | ~20 px |
| Panel (left) | ~908 px wide × ~903 px tall |
| Panel (right) | ~472 px wide × ~903 px tall |
| Gap between panels | ~20 px |
| Panel padding | ~20 px on all sides |
| Panel radius | ~36–40 px |
 
### 4.2 Grid & Column Proportions
- **Two-column macro layout:** left ≈ **66 %**, right ≈ **34 %** (ratio ≈ 1.92 : 1) [E].
- **Left panel uses a 3-column card grid** (3 equal columns of ~279 px with ~14 px gutters) [E]:
  - Row 1: three equal cards (1 col each).
  - Row 2: one card spanning **2 columns** (Statistic, ~573 px) + one card **1 column** (Savings, ~279 px).
  - Row 3: one card spanning **all 3 columns** (Top Product, ~866 px).
- **Right panel is a single column** with two stacked full-width cards (~430 px wide each).
- **Top Product inner grid:** 4 equal columns (~194 px each) with ~20 px gutter [E].
- **Income Breakdown ring row:** 4 equal columns.
- **Monthly Target stat row:** 3 equal columns.
### 4.3 Card Dimensions (estimated)
| Card | W × H |
|---|---|
| Total Balance / Total Income / Total Spending | ~279 × 142 |
| Statistic | ~573 × 366 |
| Savings | ~279 × 366 |
| Top Product | ~866 × 324 |
| Monthly Target | ~430 × 433 |
| Income Breakdown | ~430 × 415 |
 
### 4.4 Spacing Rules
- **Gap between sibling cards:** ~14 px (inside left panel), ~14 px stacked (right panel) [E].
- **Card inner padding:** ~19–20 px [E].
- **Title position:** top-left, ~20 px from top and left card edge.
- **Icon button position:** top-right, ~16–20 px from edges.
- **Primary value** sits low in the card, leaving ~30–50 px between title and value in the short stat cards.
- **List rows (Savings, Income Breakdown):** ~55 px row pitch in Income Breakdown with hairline dividers; Savings rows ~63 px pitch.
- **Within product tile:** image tile → name gap ~12 px → price ~4 px → swatches ~8 px.
- **Header controls** are separated by ~10–12 px gaps; groups (logo | nav | search | actions) are separated by ~25–80 px.
### 4.5 Alignment
- Cards and panels share outer edges (flush to panel padding); all card edges align to the grid.
- Text in cards aligns on a common left inset (~20 px).
- Values/amounts in lists are **right-aligned** to the card's inner right edge.
- Left labels and right values share the same baseline.
### 4.6 Responsive Characteristics
**[N/A]**: only one desktop viewport provided. Nothing about breakpoints may be inferred.
 
---
 
## 5. Component Styling
 
### 5.1 Header / Navigation Bar
The header is **not a full-width bar**; it is a row of separate floating pill containers.
 
- **Brand pill:** white (`surface-card`), fully rounded, ~137 × 50 px. Contains logo mark (~26 px, multi-color gradient) + wordmark "ASCEND" (bold, uppercase, ~21 px) [E].
- **Nav pill group:** white, fully rounded, ~626 × 50 px, contains 5 text items spaced evenly (~35–40 px between labels) [E].
  - **Item (inactive):** text `text-primary`, ~18 px, regular; no background.
  - **Item (active, "Dashboard"):** filled `primary` pill, white text, ~141 × 44 px, fully rounded, sitting inset ~3–4 px within the group [O].
- **Search field:** white pill, ~238 × 50 px; left magnifier icon (~22 px, outline, `text-primary`) + placeholder text `text-tertiary` ~18 px [O]. No border visible; relies on contrast with the artboard.
- **Notification button:** white circle ~50 px with outline bell icon (~22 px) [O].
- **User pill:** white pill ~158 × 50 px, containing circular avatar (~44 px), two-line text (small gray greeting ~12 px + name ~16 px medium), and a chevron-down icon (~14 px) [O].
- **Settings button:** white circle ~50 px with outline gear icon (~22 px) [O].
- Hover/focus/pressed: **[N/A]**.
### 5.2 Sidebar
**[N/A]**: none present.
 
### 5.3 Buttons
Only two button-like patterns exist:
 
**A. Circular icon button (card corner action)**
- Shape: circle, ~44–48 px diameter [E].
- Icon: arrow pointing up-right (↗), ~20 px, 1.5–2 px stroke, outline [O].
- On white cards: fill `surface-muted` (#F3F3F3), icon `text-primary`.
- On the primary-colored card: fill **white**, icon `primary`/dark.
- No visible border or shadow.
- Position: top-right of every main card; **absent** on Statistic is replaced by tab pills, and on Top Product by a dropdown pill.
- States: **[N/A]**.
**B. Pill buttons / tabs** (see 5.8 for the toggle group)
 
### 5.4 Cards
**Standard card**
- Fill: `surface-card` (#FFFFFF) [O].
- Border: **1 px** `border-card` (#EBEBEB) [E].
- Radius: **~28 px** [E].
- Shadow: none to extremely faint (essentially flat; depth comes from the panel-on-panel contrast) [E].
- Padding: ~20 px.
**Primary (highlight) card** (Total Balance)
- Fill `primary` (#6C33F0), no visible border, same radius and size as sibling cards.
- Title and value in white; icon button white.
**Panel container** (wrapping groups of cards)
- Fill `bg-panel`, radius ~36–40 px, very soft diffuse shadow/glow visible at edges [E], no border.
**Product tile (sub-card)**
- Image area ~194 × 170 px, radius ~20 px, fill `surface-image-tile`, with a soft light-gray vignette toward the bottom/right [E].
- Photo is a cut-out/studio model photo placed bottom-aligned within the tile.
### 5.5 Tables
**[N/A]**: no tables. (Income Breakdown list is a legend-style list, see 5.12.)
 
### 5.6 Forms and Input Fields
- Only a **search input** is visible (see 5.1). No labels, no validation states, no other fields.
### 5.7 Dropdowns
Three dropdown triggers are visible, all with the same pattern [O]:
- **"Weekly ⌄"** (in Statistic header) and **"January ⌄"** (in Top Product header): pill, fill `surface-muted`, text ~14 px `text-primary`, trailing chevron-down icon (~12 px), height ~30–32 px, radius full.
- **User menu chevron** in user pill (icon only).
- Open/menu state: **[N/A]**.
### 5.8 Segmented Tabs / Pill Toggle Group
Located in the Statistic card header [O]:
- Container: none (pills sit inline, ~8 px apart).
- **Active tab** ("Consumer Delight"): fill `primary`, white text, ~14 px, height ~32 px, horizontal padding ~12 px, fully rounded.
- **Inactive tab** ("Visitor Analysis"): fill `surface-muted`, `text-primary` text, same size/shape.
### 5.9 Badges and Labels
| Badge | Fill | Text | Size | Shape | Position |
|---|---|---|---|---|---|
| Discount ("-30%", "-20%") | `accent-yellow` | `text-on-yellow`, ~12 px | ~44 × 24 px | full pill | top-right inside product tile, ~10 px inset |
| Period tag ("7 days") | `negative-bg` | `negative-tag-text`, ~12 px | ~54 × 24 px | full pill | bottom-left area of Statistic card |
| Delta chip ("↑ 24,92%") | `positive-bg` | `positive-text`, ~13 px with small up-arrow | ~72 × 24 px | full pill | centered below gauge value |
| Chart tooltip ("↑ 329") | `primary` | white, ~14 px with up-arrow | ~64 × 28 px | full pill (possibly small tail) | above the active bar |
| Slider tooltip ("82%") | `tooltip-dark` | white, ~14 px | ~54 × 28 px | full pill | above slider handle |
 
### 5.10 Modals
**[N/A]**.
 
### 5.11 Icons
- **Style:** outline/line icons, ~1.5–2 px stroke, rounded caps and joins, monochrome `text-primary` [O].
- **Sizes:** nav action icons ~22 px; card-corner arrow ~20 px; chevrons ~12–14 px; trend arrows ~18 px; badge arrows ~10–12 px.
- **Icons seen:** magnifier, bell, gear, chevron-down, arrow up-right, arrow-up, arrow-down, small waving-hand emoji next to "Hello".
- **Trend arrows** are colored (green = up, red = down) and are the only colored icons besides the logo.
- **Logo mark:** multi-color gradient (magenta/pink → violet, with warm accent), layered geometric shape.
### 5.12 Other Visible Components
 
**a) Semi-circular gauge (Monthly Target)** [O]
- Arc spans ~180° (slightly more than a half-circle visible, open at bottom), outer diameter ~380 px, stroke thickness ~40–44 px [E].
- Track: `surface-track`. Progress: `primary`, **round end caps**.
- Center stack (centered): large numeral → delta chip → 2-line gray caption (green highlighted amount).
- Below: hairline divider, then 3 stat columns: micro label (gray) above value (~20 px) with leading colored arrow icon.
**b) Vertical capsule bar chart (Statistic)** [O]
- 7 bars, each ~44–46 px wide, ~10–12 px gap, fully rounded top and bottom (capsule).
- Heights vary (~95–205 px); bottoms align to a common baseline.
- **Inactive bars:** `surface-track` with subtle diagonal-stripe/hatched texture (very low contrast) [E].
- **Active bar** (thu): `primary` with diagonal lighter stripes (~45° texture), taller than neighbors, tooltip pill above.
- No gridlines, no y-axis, no bar outlines [O].
- X labels: lowercase weekday, ~14 px, centered below each bar.
**c) Horizontal progress bars (Savings)** [O]
- Row layout: label left, amount right (`$x/$y`), bar below.
- Track height ~11–12 px, fully rounded, `surface-track`.
- Fill: `primary`, rounded ends. One row uses the **striped** primary fill and has a **circular handle** (~14–16 px, primary with white ring) plus a dark percentage tooltip above it.
**d) Mini donut rings (Income Breakdown header row)** [O]
- 4 rings, ~66 px diameter, stroke ~6–7 px, round caps, track `surface-track`.
- Ring colors: primary, teal, green, black. Each progress arc is a partial segment with rotation offsets; label beneath each ring (~14 px gray, centered).
**e) Legend list (Income Breakdown)** [O]
- Row: 10 px rounded square color chip → bold-ish percentage (~16 px) → gray label (~14 px) → right-aligned amount (~16 px).
- Rows separated by 1 px `border-divider` lines, ~55 px pitch.
**f) Product card meta** [O]
- Name (16 px) → price row (current price 18 px medium + struck-through original) → 3 color swatch dots (~10 px, ~6 px gap; filled colors + one hollow white with light border).
**g) Avatar** [O]: circular, ~44 px, photographic.
 
---
 
## 6. Visual Effects
 
### 6.1 Border Radius Scale (estimated)
| Level | Value | Used on |
|---|---|---|
| `radius-xl` | ~48–56 px | Artboard frame |
| `radius-lg` | ~36–40 px | Content panels |
| `radius-md` | ~28 px | Cards |
| `radius-sm` | ~20 px | Product image tiles |
| `radius-xs` | ~2–3 px | Legend squares |
| `radius-full` | 999 px | Nav pills, buttons, tabs, dropdowns, badges, bars, progress tracks, circular icon buttons, avatar, donuts |
 
### 6.2 Shadows
- **Artboard:** large, very diffuse, low-opacity gray shadow below the frame (visible as a soft gray bloom at the bottom of the canvas) [O/E].
- **Panels:** faint soft glow/shadow at edges giving a floating feel [E].
- **Cards:** essentially none; separation is via 1 px border + white-on-off-white contrast [E].
- **Buttons/pills:** none observed.
- **No hard or colored drop shadows.**
### 6.3 Borders
- Cards: 1 px light-gray.
- Dividers: 1 px light-gray hairlines.
- Slider handle: ~2 px white ring.
- Hollow swatch: 1 px light-gray outline.
- Pills/buttons: no border.
### 6.4 Interaction States
- **Observable "selected" states only:** active nav item, active tab, active chart bar, highlighted slider.
- Hover, focus, pressed, disabled: **[N/A]**. Do not invent.
### 6.5 Backgrounds & Textures
- Flat light neutrals for page/frames; subtle lightening between nesting levels.
- **Diagonal stripe texture** (~45°, thin, evenly spaced) on the active bar, the highlighted progress fill, and (more faintly) on inactive bars.
- Product tiles carry a soft gray gradient/vignette.
- No full-bleed imagery, no patterns, no dark mode observed.
### 6.6 Decorative Elements
- Stripe texture on data fills (above).
- Soft glow on panels.
- Emoji (👋) beside "Hello".
- No illustrations, dividers with ornaments, or gradients on controls (the only gradient is the logo mark).
---
 
## 7. Design Consistency Rules
 
1. **Single accent rule:** One violet (`primary`) is the *only* brand color. It marks "active/selected" and "primary data." Do not introduce additional brand colors.
2. **Chart palette rule:** Multi-category data uses exactly: violet → teal → green → black.
3. **Semantic color rule:** green = positive/up, red = negative/down/alert; used for text, arrows, and tinted pills (tinted background ~10–15 % + saturated text).
4. **Surface layering rule:** page (#EFEFEF) → frame (#F6F6F6) → panel (#FAFAFA) → card (#FFFFFF). Each step is lighter and more rounded than its parent.
5. **Radius rule:** radius scales with container size (frame > panel > card > tile); every interactive control is a full pill/circle.
6. **Card anatomy rule:** title top-left, corner arrow button top-right, primary value/visual, then secondary gray caption.
7. **Numeral rule:** very large numerals are light/regular weight with tight tracking; labels are small and gray.
8. **Emphasis rule:** color (green) or size, never bold, for in-text emphasis.
9. **Selected vs unselected control rule:** selected = solid `primary` + white text; unselected = `surface-muted` or transparent + dark text.
10. **Data-viz rule:** rounded caps on every bar, arc, ring, and track; no gridlines, axes, or outlines; light-gray tracks behind fills.
11. **Iconography rule:** one outline icon family, consistent stroke, rounded joins; icons are monochrome unless indicating trend direction.
12. **Elevation rule:** flat cards with hairline borders; depth is reserved for large containers via diffuse shadow.
13. **Spacing rhythm:** ~14 px between cards, ~20 px between/inside panels and cards, ~10 px between pills.
14. **Alignment rule:** labels left, amounts right, chart labels centered; all card content shares a ~20 px left inset.
15. **Tag/badge rule:** small (≈ 24 px high), fully rounded, 12–13 px text, pastel-tinted background with saturated text (except yellow discount, which uses dark text).
---
 
## 8. Quick Token Summary
 
| Category | Tokens (all approximate) |
|---|---|
| Brand | `primary #6C33F0` · `primary-stripe-light #8F63F7` |
| Accents | `teal #7DE8D6` · `green #22C73E` · `black #1A1A1A` · `yellow #FFE83D` |
| Semantic | `positive #1BA33A / bg #DDF7E1` · `negative #E5392F / bg #FFE3E1` |
| Surfaces | `page #EFEFEF` · `frame #F6F6F6` · `panel #FAFAFA` · `card #FFFFFF` · `muted #F3F3F3` · `track #EFEFEF` · `image-tile #F5F5F5` |
| Text | `primary #161616` · `secondary #6F6F6F` · `tertiary #9A9A9A` · `on-primary #FFFFFF` |
| Borders | `card #EBEBEB` · `divider #EDEDED` |
| Radius | `56 / 40 / 28 / 20 / 3 / full` |
| Spacing | `card gap 14` · `panel gap/padding 20` · `card padding 20` · `pill gap 8–12` |
| Type | Geometric sans · numerals 38–42 light · titles 18 medium · body 16 · captions 13–14 · tabs 14 |
 
---
 
## 9. Not Observable (Do Not Infer)
 
- Hover, focus, active, pressed, disabled, loading, and error states.
- Responsive behavior, breakpoints, or mobile layout.
- Sidebar, tables, modals, form validation, checkboxes, radios, toggles.
- Dark theme.
- Animation, transitions, or motion.
- Exact font name, exact HEX values, and exact pixel dimensions (all estimated from a single raster image).
 