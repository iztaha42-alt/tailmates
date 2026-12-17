---
name: Tailmates
description: A pet show where the prize is a home. Adoption and vet marketplace on Laravel, Blade and a re-skinned Bootstrap 5.
colors:
  plum: "#2a1247"
  plum-soft: "#5b4f6e"
  purple: "#5a1e9e"
  purple-deep: "#45147d"
  purple-bright: "#7434c4"
  on-purple: "#ddd0f2"
  lilac: "#f1ebfa"
  lilac-deep: "#e4d8f6"
  rule: "#ddd2ee"
  white: "#ffffff"
  gold: "#f2b632"
  gold-deep: "#d9961a"
  signal: "#c0362c"
  signal-deep: "#9d2a22"
  go: "#2c7a58"
  wait: "#8f5d0a"
typography:
  display:
    fontFamily: "Bricolage Grotesque, ui-sans-serif, system-ui, sans-serif"
    fontSize: "clamp(2.6rem, 5.6vw, 5.25rem)"
    fontWeight: 800
    lineHeight: 0.95
    letterSpacing: "-0.035em"
  headline:
    fontFamily: "Bricolage Grotesque, ui-sans-serif, system-ui, sans-serif"
    fontSize: "clamp(2.1rem, 4vw, 3rem)"
    fontWeight: 800
    lineHeight: 1.02
    letterSpacing: "-0.025em"
  title:
    fontFamily: "Bricolage Grotesque, ui-sans-serif, system-ui, sans-serif"
    fontSize: "1.375rem"
    fontWeight: 800
    lineHeight: 1.1
    letterSpacing: "-0.02em"
  body:
    fontFamily: "Public Sans, ui-sans-serif, system-ui, sans-serif"
    fontSize: "0.9375rem"
    fontWeight: 400
    lineHeight: 1.55
    fontFeature: "tnum"
  label:
    fontFamily: "Public Sans, ui-sans-serif, system-ui, sans-serif"
    fontSize: "0.8125rem"
    fontWeight: 700
    lineHeight: 1.4
  code:
    fontFamily: "Bricolage Grotesque, ui-sans-serif, system-ui, sans-serif"
    fontSize: "0.8125rem"
    fontWeight: 700
    letterSpacing: "0em"
    fontFeature: "tnum"
rounded:
  sm: "6px"
  input: "10px"
  photo: "12px"
  card: "16px"
  float: "18px"
  pill: "999px"
spacing:
  card-inset: "10px"
  tile: "18px"
  exhibitor: "24px"
  gutter-mobile: "20px"
  gutter-desktop: "48px"
components:
  button-primary:
    backgroundColor: "{colors.purple}"
    textColor: "{colors.white}"
    rounded: "{rounded.pill}"
    padding: "10px 18px"
  button-primary-hover:
    backgroundColor: "{colors.purple-deep}"
  button-gold:
    backgroundColor: "{colors.gold}"
    textColor: "{colors.plum}"
    rounded: "{rounded.pill}"
    padding: "10px 18px"
  button-outline:
    backgroundColor: "{colors.white}"
    textColor: "{colors.plum}"
    rounded: "{rounded.pill}"
    padding: "10px 18px"
  input:
    backgroundColor: "{colors.white}"
    textColor: "{colors.plum}"
    rounded: "{rounded.input}"
    padding: "11px 14px"
  entry-card:
    backgroundColor: "{colors.white}"
    textColor: "{colors.plum}"
    rounded: "{rounded.card}"
    padding: "{spacing.card-inset}"
  entry-card-newest:
    backgroundColor: "{colors.purple}"
    textColor: "{colors.white}"
    rounded: "{rounded.card}"
    padding: "{spacing.card-inset}"
  top-bar:
    backgroundColor: "{colors.plum}"
    textColor: "{colors.white}"
    height: "72px"
  class-rail:
    backgroundColor: "{colors.purple}"
    textColor: "{colors.white}"
    width: "290px"
---

# Design System: Tailmates

## Overview

**Creative North Star: "Best in Show"**

Tailmates is run as a pet show where the prize is a home. Every animal is an entry with a typed number ("Entry 007") in a numbered show class (110 Dogs, 120 Cats, up to 160). The ring is a deep rosette-purple field; entries are white cards lifted off a lilac ground; the shell bar and footer are aubergine, the show programme's front and back covers. When an animal is adopted its entry wears a gold rosette, and that landing is the one decisive moment the whole system is built to stage.

Density is a marketplace's: grids of 2 to 4 entry cards, a purple class rail with codes, counts and filters, plain forms. Spectacle is reserved for the home ring (floating entries, overlapping class tiles); inner pages are working rooms and stay restrained. Bootstrap 5 is imported compiled and re-skinned through its CSS variables, so stock Bootstrap markup inherits the world.

**Key Characteristics:**
- Purple fields, lilac ground, white entries, aubergine shell.
- One coded index: class codes and entry numbers, set in the display face with tabular figures.
- Status is written, not tinted: a ribbon across the photo.
- Gold is the prize. It fills only rosettes and the "List a pet" pill.
- One motion law, rise and settle, used everywhere and switched off under reduced motion.

## Colors

Each colour has one job. Purple acts, aubergine frames, lilac grounds, gold rewards, and status colours speak only for status.

### Primary
- **Rosette Purple** (`purple`): the ring. Hero and section bands (`bg-ring`, a radial from Bright Ring Purple at 80% 30% through Rosette Purple to Pressed Purple), the class rail, primary buttons, links, entry numbers, focus outlines on light grounds, the newest entry's card.
- **Pressed Purple** (`purple-deep`): hover and pressed purple; the dark edge of the ring gradient.
- **Bright Ring Purple** (`purple-bright`): only the lit centre of the ring gradient.
- **Ring Mist** (`on-purple`): secondary text on purple (rail codes, the newest entry's record line).

### Secondary
- **Ribbon Gold** (`gold`, `gold-deep` for the rosette's shadow side and pressed pill): the prize. As a fill it appears on the rosette and the "List a pet" pill and nowhere else. On dark grounds it is also the lit state: nav hover/active text, focus outlines on purple and aubergine, the small group headings in the rail and footer, the newest entry's number, checked rail filters, and `::selection`.

### Tertiary (status only)
- **Signal Red** (`signal`, `signal-deep`): errors, invalid fields, the error band, destructive actions. Never decoration.
- **Go Green** (`go`): adopted, approved, accepted. The adopted ribbon, success band, success pills.
- **Wait Amber** (`wait`): pending and reserved. The reserved ribbon and pending pills.

### Neutral
- **Aubergine** (`plum`): top bar, footer, `html` background, body and heading text, the Shelters & rescues tile.
- **Faded Aubergine** (`plum-soft`): secondary text on light grounds (record lines, meta, form help).
- **Lilac** (`lilac`): the page ground. Never cream, never grey.
- **Deep Lilac** (`lilac-deep`): hover and selected grounds on lilac, empty photo wells.
- **Lilac Rule** (`rule`): hairlines, table rules, modal dividers.
- **White** (`white`): entry cards, tiles, inputs, the ring's search pill.

### Named Rules
**The One Job Rule.** A colour is used for its job and no other. If a new element needs a colour, find the job it shares; do not borrow purple for status or green for decoration.

**The Gold Is the Prize Rule.** Gold fills only a rosette or the "List a pet" pill. A second gold-filled thing on a screen cheapens the rosette.

**The Status Is Not Brand Rule.** Red, green and amber appear only when they carry a state, and always with words (ribbon text, pill text, band text).

## Typography

**Display Font:** Bricolage Grotesque 600/700/800 (with ui-sans-serif, system-ui)
**Body Font:** Public Sans 400/500/600/700 (with ui-sans-serif, system-ui)

**Arabic Display Font:** Cairo 600/700/800
**Arabic Body Font:** IBM Plex Sans Arabic 400/500/600/700

All four are loaded through `vite.config.js` with the Laravel fonts plugin (`bunny()`); do not add a CDN link. Every stack carries both scripts, so a stray Latin or Arabic word always has a matching face; on `[dir=rtl]` pages the Arabic face leads.

**Arabic, right to left:** the site is bilingual (English, Arabic). Arabic pages set `dir="rtl"`, load Bootstrap's RTL build, and use logical properties (`inset-inline-*`, `padding-inline-*`) so layout mirrors. Arabic letters join, so tracking is always 0 in Arabic, and headings get more line height (display 1.25, headings 1.3, body 1.7). Forward/back arrows carry `.icon-flip`; other icons never mirror. Emails, phones, URLs and passwords stay left to right inside Arabic forms. Digits stay Western (0–9).

**Character:** Bricolage at 800 is the show announcer, loud and slightly quirky in tight negative tracking; Public Sans is the clerk, plain and legible at 15px. Body numerals are tabular site-wide.

### Hierarchy
- **Display** (800, clamp(2.6rem, 5.6vw, 5.25rem), 0.95): the home ring headline and an animal's name on its page.
- **Headline** (800, clamp(2.1rem, 4vw, 3rem), 1.02): page titles. Section heads step down to clamp(1.75rem, 2.6vw, 2.25rem).
- **Title** (800, 1.375rem, 1.1): entry names on cards, class tile names, float card names (1.25rem). Exhibitor names use the 700 lede style.
- **Body** (400, 0.9375rem, 1.55): all UI and prose; prose capped at 68ch with 1.65 line height.
- **Label** (700, 0.8125–0.875rem): form labels, entry numbers, rail and footer group heads, status pills. Sentence case; no uppercase tracking.
- **Code** (Bricolage 700, tabular): class codes and entry numbers only.

### Named Rules
**The One Coded Index Rule.** Class codes 110–160 and "Entry 00N" numbers are the only codes in the system. Do not invent order numbers, SKU-style tags or numbered section kickers.

**The Every Animal Is an Entry Rule.** Wherever an animal appears as a card or a float, it carries its "Entry 00N" number and, on cards, its class code and name.

## Layout

Content sits in `tm-wrap`: max 1440px, 20px side gutters, 48px from 992px. Entry grids run 1 / 2 / 3 / 4 columns (sm / md / xl on browse; sm / lg on home) with 24px gaps. Browse is a two-column room: a 290px purple class rail fixed to the full viewport height under the 72px bar on desktop, collapsing to a toggle above the grid on mobile. The home ring carries 120px of bottom padding so the seven class tiles (2 / 4 / 7 columns) can overlap its lower edge by 88px. Photos keep one fixed 4:5 ratio everywhere.

**The Newest Leads Rule.** The first entry on a list sorted newest-first (home "Just entered", browse page 1 under the default sort) renders in full purple. Only one per list, and only when it truly is the newest.

## Elevation & Depth

Depth is a soft, purple-tinted lift: white things rise off lilac, and floats rise off purple. No hard offset shadows, no grey shadows, no borders on cards.

### Shadow Vocabulary
- **Lift** (`0 18px 40px -20px rgba(42, 18, 71, 0.45)`): every card, entry, tile, exhibitor and modal at rest.
- **Lift Hover** (`0 26px 50px -22px rgba(42, 18, 71, 0.55)`): the same surfaces on hover, paired with a 4–6px rise.
- **Float** (`0 30px 60px -24px rgba(20, 0, 50, 0.65)`): things sitting on the purple ring (float cards, the search pill).
- **Rosette drop** (`drop-shadow(0 8px 10px rgba(42, 18, 71, 0.35))`): the rosette only.

## Shapes

Gently rounded cards (16px) hold slightly tighter photos (12px) inset by 10px, so each entry reads as a mounted print. Everything clickable that is not a card is a pill (999px): buttons, search fields, rail items, pagination, status pills. Inputs are 10px; option tiles 12px; thumbnails 8px. The two non-rectangular forms are the ribbon (a flag with a notched tail, clipped by polygon) and the rosette (a drawn SVG: pleated ring, two tails, purple centre).

## Components

### Buttons
- **Shape:** ribbon pills (999px), 700 weight, 15px, icon gap 8px; press nudges down 1px.
- **Primary:** Rosette Purple, white text; hover Pressed Purple.
- **Gold pill:** Ribbon Gold with aubergine text, hover #ffc94d. Reserved for "List a pet".
- **Outline:** white with a 20% aubergine border; hover turns border and text purple. Used for Cancel and secondary actions.
- **On purple:** `btn-light` (white) and `btn-outline-light` (45% white border).
- **Google:** "Continue with Google" keeps Google's own white button (#1f1f1f text, #747775 border, the four-colour G). Never restyle it in brand colours. An "or" rule follows it.

### Inputs / Fields
- **Style:** white, 22% aubergine border, 10px corners, 11px 14px padding, purple caret and accent colour.
- **Focus:** purple border plus a 0.2rem 18% purple halo. Global `:focus-visible` is a 3px purple outline, gold on dark grounds.
- **Error:** Signal Red border and 600-weight message; no warning icon inside the field.
- **Option tiles:** radio or checkbox inside a white 12px tile; checked state is a purple inset ring on #faf7fe (role picker, filters).

### Entry card (signature)
White 16px card, 10px inset, 4:5 photo (12px), then "Entry 00N · 110 Dogs" in purple code, the name in Bricolage 800, a record line, and a meta row (town, size, fee pushed right). The whole card is one link via the name. Hover rises 4px, deepens the lift and scales the photo to 1.04. With no photo the well shows the class icon and the name set large.

### Ribbon and rosette (signature)
Status other than available is written on the photo as a ribbon from the left edge: Wait Amber "Reserved", Go Green "Adopted". The adopted entry also wears the gold rosette over its top-right corner (larger on the animal page). The rosette is decorative (`aria-hidden`); the ribbon text carries the status. The only other rosette is the brand mark beside the wordmark.

### Class tiles and class rail
Home tiles: white, 16px, icon in a lilac circle that turns purple on hover, name in Bricolage 800, "110 · 12 waiting". The Shelters & rescues tile is aubergine with a gold icon. The browse rail is purple: gold group heads, class rows as pills with the code in Ring Mist, the active class a white pill with aubergine text.

### Navigation
Aubergine 72px bar: rosette mark and Bricolage 800 wordmark, a white pill search, 700-weight links that turn gold on hover and active, and the gold "List a pet" pill at the end. On mobile the pill stays in the bar beside a pill-shaped Menu toggle.

### Exhibitor card
White 16px card, 24px padding: a purple initial disc, kind in purple label, name, town, and the waiting count in Bricolage 800 purple.

### Bands, tables, modal
Flash messages are full-width bands (Go Green or Signal Red, white text). Tables are borderless with lilac rules and a 2px purple underline on headers. Destructive forms confirm in a Bootstrap modal, never `window.confirm`.

### Motion
One law, rise and settle: `cubic-bezier(0.16, 1, 0.3, 1)`. Sections opt in with `data-reveal` / `data-reveal-group` and rise 22px as they enter, siblings 70ms apart; content is visible by default and only hidden when the head script adds `motion-ok`. Float cards arrive then bob slowly. The rosette's landing (scale 1.6 and -24deg to rest, 0.9s, 0.35s late) is the one decisive state change. Entry photos carry a `view-transition-name` and glide into the animal's page on cross-document navigation. `prefers-reduced-motion` removes all of it, view transitions included.

## Do's and Don'ts

### Do:
- **Do** give every animal its "Entry 00N" number and class code wherever it appears as a card.
- **Do** write status as ribbon text on the photo, in Wait Amber or Go Green.
- **Do** lead a newest-first list with the newest entry in full purple, once.
- **Do** use the soft purple lift for depth and the one easing curve for every transition.
- **Do** keep content visible without JavaScript; motion is an opt-in layer.

### Don't:
- **Don't** fill anything with gold except a rosette or the "List a pet" pill.
- **Don't** put a rosette on any entry that is not adopted, or use it as a generic badge.
- **Don't** add codes, numbers or tags beyond class codes and entry numbers.
- **Don't** use red, green or amber outside status, errors and destructive actions.
- **Don't** use cream or grey grounds, hard offset shadows, or bordered cards.
- **Don't** restyle the Google button in brand colours.
- **Don't** add small gold or purple kicker lines above headings.
