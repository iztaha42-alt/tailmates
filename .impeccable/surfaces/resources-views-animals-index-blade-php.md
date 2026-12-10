---
version: 1
slug: "resources-views-animals-index-blade-php"
primary_target: "resources/views/animals/index.blade.php"
related_targets: ["resources/views"]
---

# Marketplace (animals browse, listing detail, vets)

Scope: the Tailmates app shell and its marketplace surfaces (home, animal browse, animal detail, list-a-pet form, vets directory, vet profile, dashboard). Visitor mode: Operate.

Audience/job: adopters narrowing down animals by category, size, age and town, then sending a request; listers posting and managing requests; pet owners finding a vet service and requesting an appointment.

## Direction contract

THESIS: Tailmates is the local paper's "Pets & Animals" classifieds rebuilt as a working marketplace. Every animal gets a classified lede: bold condensed run-in caps packing the facts an adopter scans for. Refuses the pastel paw-print card grid with an orange "Adopt don't shop" hero.

OWN-WORLD: Navy ink #1C2B4A shell bar; salmon classified newsprint #F3B7A0 for the category index rail and section bands; warm off-white ground #F7F5F0; red for the primary action only (shipped as #C8391F for 5:1 white-text contrast; the same red also marks errors and destructive actions, never selection, hover or focus); green #2F7A5B for positive status only. Archivo Narrow 700 for ledes and headings, Public Sans for UI and body. Categories carry classification numbers (110 Dogs, 120 Cats...). Photos at one fixed 4:5 ratio. Facts in tabular figures. Each colour means one thing sitewide; category colours never double as status.

STORY: The visitor sees immediately that animals are waiting, scans ledes, narrows with the index rail, opens one, and sends a request. Vets read as their own classified section ("Services: Veterinary").

FIRST VIEWPORT: Navy top bar (wordmark, search, Adopt / Vets nav, sign in, red "List a pet"). Below, a salmon index rail left (280px) with numbered categories and counts, size/sex filters; right, page heading and a 4-column grid of 4:5 photo listings each led by its caps lede and a tabular fact row (town, size, fee; age already sits in the lede and size is a primary filter, so the row carries size instead of repeating age). Primary action: "List a pet" in the bar; per listing, open → "Request to adopt".

FORM: Classified column, candidate 7 of 7 on the grounded list; seed:bba18afd201fef7d. Raises: one-colour-one-meaning (orienteering), fixed 4:5 plates (botanical), tabular fact columns (datamatics), claims backed by fact lines (monochrome product).

FINISH: unreviewed and undocumented is unfinished; this build ends with the finish review, the verdict, DESIGN.md, and every shipping raster carrying its provenance
