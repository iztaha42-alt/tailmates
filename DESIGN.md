---
name: Tailmates
description: The local paper's Pets & Animals classifieds, rebuilt as a working adoption and vet marketplace.
colors:
  ink: "#1c2b4a"
  ink-hover: "#2a3d63"
  ink-soft: "#46536f"
  salmon: "#f3b7a0"
  salmon-deep: "#e89c81"
  paper: "#f7f5f0"
  rule: "#ddd8cc"
  white: "#ffffff"
  signal: "#c8391f"
  signal-deep: "#a92e18"
  signal-tint: "#fbe4dd"
  go: "#2f7a5b"
  go-deep: "#1d5540"
  go-tint: "#e3f0ea"
  wait: "#94600b"
  wait-tint: "#f6ead2"
typography:
  display:
    fontFamily: "Archivo Narrow, Arial Narrow, ui-sans-serif, sans-serif"
    fontSize: "clamp(2.5rem, 6vw, 4.75rem)"
    fontWeight: 700
    lineHeight: 0.95
    letterSpacing: "-0.01em"
  headline:
    fontFamily: "Archivo Narrow, Arial Narrow, ui-sans-serif, sans-serif"
    fontSize: "1.875rem"
    fontWeight: 700
    lineHeight: 1.05
    letterSpacing: "-0.01em"
  lede-large:
    fontFamily: "Archivo Narrow, Arial Narrow, ui-sans-serif, sans-serif"
    fontSize: "clamp(1.9rem, 3.4vw, 3rem)"
    fontWeight: 700
    lineHeight: 1.02
    letterSpacing: "0.005em"
  lede:
    fontFamily: "Archivo Narrow, Arial Narrow, ui-sans-serif, sans-serif"
    fontSize: "17px"
    fontWeight: 700
    lineHeight: 1.12
    letterSpacing: "0.005em"
  lede-small:
    fontFamily: "Archivo Narrow, Arial Narrow, ui-sans-serif, sans-serif"
    fontSize: "15px"
    fontWeight: 700
    lineHeight: 1.12
    letterSpacing: "0.005em"
  code-num:
    fontFamily: "Archivo Narrow, Arial Narrow, ui-sans-serif, sans-serif"
    fontSize: "13px"
    fontWeight: 600
    fontFeature: "tnum"
  body:
    fontFamily: "Public Sans, ui-sans-serif, system-ui, sans-serif"
    fontSize: "15px"
    fontWeight: 400
    lineHeight: 1.5
    fontFeature: "tnum"
  body-long:
    fontFamily: "Public Sans, ui-sans-serif, system-ui, sans-serif"
    fontSize: "17px"
    fontWeight: 400
    lineHeight: 1.625
  label:
    fontFamily: "Public Sans, ui-sans-serif, system-ui, sans-serif"
    fontSize: "14px"
    fontWeight: 600
    lineHeight: 1.4
rounded:
  sm: "2px"
  DEFAULT: "4px"
  md: "6px"
  full: "9999px"
spacing:
  gutter: "20px"
  gutter-lg: "40px"
  grid-x: "20px"
  grid-y: "36px"
  section: "56px"
  rail: "280px"
  bar: "72px"
  container: "1440px"
components:
  button-primary:
    backgroundColor: "{colors.signal}"
    textColor: "{colors.white}"
    typography: "{typography.label}"
    rounded: "{rounded.md}"
    padding: "10px 16px"
  button-primary-hover:
    backgroundColor: "{colors.signal-deep}"
  button-ink:
    backgroundColor: "{colors.ink}"
    textColor: "{colors.white}"
    typography: "{typography.label}"
    rounded: "{rounded.md}"
    padding: "10px 16px"
  button-ink-hover:
    backgroundColor: "{colors.ink-hover}"
  button-quiet:
    backgroundColor: "{colors.white}"
    textColor: "{colors.ink}"
    typography: "{typography.label}"
    rounded: "{rounded.md}"
    padding: "10px 16px"
  input:
    backgroundColor: "{colors.white}"
    textColor: "{colors.ink}"
    typography: "{typography.body}"
    rounded: "{rounded.md}"
    padding: "10px 12px"
  status-positive:
    backgroundColor: "{colors.go-tint}"
    textColor: "{colors.go-deep}"
    rounded: "{rounded.DEFAULT}"
    padding: "2px 8px"
  status-pending:
    backgroundColor: "{colors.wait-tint}"
    textColor: "{colors.wait}"
    rounded: "{rounded.DEFAULT}"
    padding: "2px 8px"
  index-rail:
    backgroundColor: "{colors.salmon}"
    textColor: "{colors.ink}"
    width: "{spacing.rail}"
  index-rail-current:
    backgroundColor: "{colors.salmon-deep}"
    textColor: "{colors.ink}"
  shell-bar:
    backgroundColor: "{colors.ink}"
    textColor: "{colors.white}"
    height: "{spacing.bar}"
  page-current:
    backgroundColor: "{colors.ink}"
    textColor: "{colors.white}"
    rounded: "{rounded.sm}"
    size: "40px"
---

# Design System: Tailmates

## Overview

**Creative North Star: "The Pets & Animals Classifieds"**

Tailmates reads like the local paper's classified section rebuilt as a working marketplace. A navy ink shell bar frames every page; salmon newsprint carries the section index and section fronts; the warm off-white page is where the listings sit. Every animal is announced by a classified lede: bold condensed run-in caps that pack the facts an adopter scans for ("BISCUIT — BEAGLE, M, 2 YRS. NEUTERED, VACCINATED."), followed by a quiet tabular fact row. Categories carry classification numbers (100 All animals, 110 Dogs, 120 Cats ... 160 Reptiles), and vets live in their own classified section rather than a separate product.

The density is that of a well-set paper: tight condensed headings, ruled rows, tabular figures, and photographs held to one plate ratio so the grid reads as a page, not a feed. Colour is semantic before it is decorative: each hue means one thing sitewide, and nothing borrows another's meaning.

The world refuses the pastel paw-print card grid with an orange "Adopt don't shop" hero.

**Key Characteristics:**
- Navy ink shell bar and footer; salmon index rail and section bands; warm paper ground.
- Classified ledes in Archivo Narrow 700 caps; UI and body in Public Sans; figures always tabular.
- Numbered category codes set in condensed semibold numerals.
- Photos at one fixed 4:5 ratio everywhere.
- Heavy 3px ink rules open sections; 1px hairlines separate rows.
- One colour, one meaning: red acts, green confirms, amber waits, salmon classifies, ink selects.

## Colors

A newsprint palette: navy ink on warm paper, salmon classified stock, and three signal hues that each carry exactly one meaning.

### Primary
- **Classified Red** (signal): the primary action on a page ("List a pet", "Send adoption request", "Publish listing", "Sign in"), plus error text, invalid-field borders, the error banner and destructive actions ("Remove"). Shipped darker than the direction's #E0452B so white button text clears 5:1.
- **Pressed Red** (signal-deep): hover on the primary button; text on the error banner.
- **Red Wash** (signal-tint): the error banner ground only.

### Secondary
- **Classified Salmon** (salmon): the newsprint stock. The category index rail, the home section front, the no-photo plate, and text selection.
- **Deep Salmon** (salmon-deep): the current category in the index rail, and the underline on salmon-adjacent links.

### Tertiary
- **Approved Green** (go): positive status only (adopted badge on a photo, a "yes" tick in the health record). Never a button.
- **Deep Green** (go-deep) and **Green Wash** (go-tint): text and ground of positive status chips and the success banner.
- **Pending Amber** (wait) and **Amber Wash** (wait-tint): pending and reserved status only.

### Neutral
- **Newsprint Navy** (ink): shell bar, footer, all primary text, 3px section rules, secondary buttons, focus outlines, caret, checked controls, the current pagination page.
- **Lifted Navy** (ink-hover): hover on ink buttons.
- **Faded Ink** (ink-soft): secondary text, placeholders, fact-row text, table headers, category codes in headings.
- **Warm Paper** (paper): the page ground; hover ground inside white menus; checked-choice ground.
- **Hairline Stone** (rule): 1px row dividers on paper.
- **White** (white): inputs, raised panels, choice cards, text on ink and red.

### Named Rules
**The One Colour, One Meaning Rule.** Red is the primary action, errors and destructive actions. Green is positive status. Amber is pending. Salmon is the classified stock. No hue doubles for another role, and category colours never stand in for status.

**The Red Never Selects Rule.** Selection, hover and focus are never red. Current state is a Deep Salmon fill (index rail) or an ink fill (pagination); checked choices take an ink border; focus is a 3px ink outline.

**The No Green Buttons Rule.** Positive actions such as "Approve" and "Accept" are ink buttons. Green appears only after the fact, as status.

## Typography

**Display Font:** Archivo Narrow (with Arial Narrow, sans-serif), weights 500/600/700, self-hosted
**Body Font:** Public Sans (with ui-sans-serif, system-ui), weights 400 to 700, self-hosted

**Character:** a condensed newspaper grotesque for everything that announces (ledes, headings, numbers) against a plain civic sans for everything you operate. Tabular figures are switched on for the whole body.

### Hierarchy
- **Display** (700, clamp 2.5rem to 4.75rem, 0.95): the home section-front heading only.
- **Headline** (700, 1.875rem / 1.5rem, 1.05, -0.01em): page and section headings ("Browse by section", "Just listed", "Services & prices"); results heading at clamp 1.9rem to 2.4rem.
- **Lede, large** (700 caps, clamp 1.9rem to 3rem, 1.02): the animal detail H1, which is the listing's full lede.
- **Lede** (700 caps, 17px, 1.12, 0.005em): the per-listing classified lede; at 20px to 24px for vet rows and section links.
- **Lede, small** (700 caps, 15px): rail headings and filter legends ("Pets & animals", "Size", "Town"), sub-section heads.
- **Code numerals** (600 condensed, tabular): category codes (13px in the rail, 18px beside section names) and pagination digits.
- **Body** (400, 15px, tabular): UI text, table cells, fact rows (14px).
- **Body, long** (400, 17px, 1.625, max 68ch): animal descriptions.
- **Label** (600, 14px): form labels; hints 14px Faded Ink; status chips 13px semibold.

### Named Rules
**The Classified Lede Rule.** An animal is introduced by its lede, never by a bare name: name, em dash, breed, sex, age, then health facts, in condensed bold caps ending with a full stop.

**The Tabular Figures Rule.** Counts, fees, ages, codes and prices are set in tabular figures so columns of facts align.

## Layout

A 1440px container with 20px gutters (40px from 1024px). The browse page is a two-column classified page: a 280px salmon index rail running the full height of the viewport beside a results column. Listings sit in a grid of 2 columns on phones, 3 from 768px and 4 from 1280px, with 20px column gaps and 36px row gaps. The detail page splits 5:7 with the photo sticky on desktop. Vet profiles pair a services table with a sticky booking panel. Page sections are spaced 56px vertically. The shell bar is 72px tall.

On phones the index rail collapses into a "Sections & filters" disclosure, header search moves into the menu, and "List a pet" stays visible in the bar as a small red button. The rail opens automatically at 1024px and wider.

## Elevation & Depth

Flat by default. Depth comes from the ground changes between ink, salmon, paper and white, and from ruled lines rather than shadow. One soft navy-tinted shadow family lifts the few floating panels: the mobile menu, the home search card, the vet booking panel, and the add-service form.

### Shadow Vocabulary
- **Lifted panel** (`box-shadow: 0 10px 30px -14px rgba(28,43,74,.35)`): white panels that hold a form above the page. The menu dropdown uses the slightly heavier `0 12px 32px -8px` of the same tint.

### Named Rules
**The Rules, Not Cards Rule.** Listings, vet rows, request rows and table rows are separated by rules on the page ground, not boxed in cards. Shadow is reserved for a panel that holds a form or menu.

## Shapes

Gently softened corners: 6px on buttons, inputs, photos and panels; 4px on status chips; 2px on pagination squares; round only for the health-record tick dots. Sections open with a heavy 3px ink top rule (section headings, the request block, pagination, empty states, section links on home); rows divide with 1px Hairline Stone on paper or 15% ink on salmon. Photos are clipped to a fixed 4:5 plate.

## Components

### Buttons
Compact and plain: a solid fill, semibold 15px label, optional 16px line icon on the left.
- **Shape:** gently softened (6px), 10px by 16px padding; small size 6px by 12px at 14px; page-ending actions go to 12px by 24px at 16px.
- **Primary (red):** one per view, the page's main action. White text, darkens to Pressed Red on hover.
- **Ink:** every other committing action (apply filters, search, approve, accept, save details). Hovers to Lifted Navy.
- **Quiet:** white with a 25% ink border that firms to 60% on hover; edit, decline, cancel. Destructive quiet buttons take red text.
- **On ink grounds:** white fill with ink text hovering to salmon, or an outline at 40% white.
- **Hover / Focus:** 150ms colour transition; focus is the global 3px ink outline at 2px offset. Disabled at 50% opacity.

### Chips (status)
- **Style:** 13px semibold text on a wash, 4px corners, 2px by 8px padding. Green wash for approved/accepted/adopted, amber wash for pending/reserved, 8% ink for declined.
- **Photo badge:** on a listing photo, a solid green (adopted) or amber (reserved) tag in 12px bold caps, top left.

### Cards / Containers
- **Listing:** not a card. A 4:5 photo plate, the lede below at 17px, then a 14px fact row (pin icon and town, size, fee pushed right in ink semibold). The whole item is the link; hover underlines the lede and scales the photo 3% over 500ms.
- **No-photo plate:** a salmon 4:5 plate set like a text-only classified: code and section at top, the name in large lede caps, "No photo yet" at the foot.
- **Raised panel:** white, 6px corners, Lifted panel shadow, 20px to 28px padding.

### Inputs / Fields
- **Style:** white, 1px border at 25% ink, 6px corners, 10px by 12px padding, 15px text, Faded Ink placeholder.
- **Focus:** border goes full ink with a 2px ring at 15% ink. In the ink header the search field uses a salmon ring instead.
- **Error:** invalid fields take a Classified Red border; the message sits below in 14px medium red.
- **Choice cards:** white bordered rows (radio or checkbox inside) whose border turns ink when checked, with a paper ground or an inset ink line.

### Navigation
- **Shell bar:** ink, 72px. Wordmark in 30px Archivo Narrow 700, a white search field up to 560px, then Adopt / Vets / Dashboard / Sign in in 15px semibold white, the current item and hover in salmon, and the red "List a pet" button last. Below 1024px the links fold into a "Menu" disclosure that opens a white panel.
- **Index rail:** salmon, numbered rows with code, name and count, 1px rules between rows; the current section takes a Deep Salmon fill and bold weight; hover underlines at 2px.
- **Pagination:** opens on a 3px ink rule; a range count on the left; condensed numerals in 40px squares, the current page in an ink fill.
- **Footer:** ink, 80% white text, a demo-data notice under a 15% white hairline.

### Classified Lede (signature)
The run-in caps line that introduces every animal on listings, detail pages and vet rows. It is the system's identity: condensed bold caps, tight leading, a full stop at the end, facts in the order an adopter scans.

## Do's and Don'ts

### Do:
- **Do** introduce every animal with its classified lede in Archivo Narrow 700 caps, and keep the fact row to town, size and fee.
- **Do** hold every animal photo to the 4:5 plate, with the salmon no-photo plate as the fallback.
- **Do** reserve the red button for the page's one primary action; use ink buttons for every other commit, including approve and accept.
- **Do** show current state with a Deep Salmon fill on salmon or an ink fill on paper; show checked choices with an ink border.
- **Do** open sections with the 3px ink rule and divide rows with 1px hairlines.
- **Do** give categories their classification code (110 Dogs, 120 Cats ...) wherever a section is named.
- **Do** set counts, fees and prices in tabular figures.

### Don't:
- **Don't** use red for selection, hover, focus, or anything that is not a primary action, an error or a destructive action.
- **Don't** make a green button; green is status after the fact.
- **Don't** box listings in shadowed cards; separate them with space and rules.
- **Don't** crop animal photos to any ratio other than 4:5.
- **Don't** build the pastel paw-print card grid with an orange "Adopt don't shop" hero.
