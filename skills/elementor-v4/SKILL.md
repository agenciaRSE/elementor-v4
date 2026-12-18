---
name: elementor-v4
description: Build and edit Elementor 4 (atomic / v4) pages with the right atomic elements instead of classic v3 widgets. Use it BEFORE designing, laying out or changing any section, page, template, header or footer in a WordPress site built with Elementor 4.x, through Novamira, the orbitalia-web connector, MCP or by hand, and whenever the task needs an accordion, FAQ, tabs, form, carousel or slider, list, grid, loop, background video, video, map, SVG icon or reusable component. Also when the user says "Elementor 4", "v4", "atomic", "atómico", "acordeón", "pestañas", "carrusel" or "formulario" in an Elementor site.
---

# Elementor 4: build with atomic elements

Elementor 4 ships atomic **elements** (containers with children) that the usual discovery tools do not list.
`novamira/elementor-get-schema action=list` (Novamira 2.0.4 included) shows only widgets: `e-heading`,
`e-paragraph`, `e-button`, `e-image`, `e-svg`, `e-youtube`, `e-divider`, `e-self-hosted-video`,
`e-google-maps`, `e-component`, `e-flexbox`, `e-div-block`. It hides `e-grid`, `e-tabs`, `e-accordion`,
`e-list`, `e-form`, `e-carousel`, `e-collection-loop` and `e-background-video`. That is why they get
forgotten and the page ends up with v3 `nested-accordion`, `nested-tabs`, `form` or `nested-carousel`.

## Rule

In a site with the atomic editor active, every new section uses atomic elements. A classic v3 widget is
allowed only where the registry of that site has no atomic equivalent (see "Gaps"). Do not convert working
v3 pages just to change system; new sections go atomic.

## Step 1: read the site's registry (always, once per site and session)

The list below goes stale with every Elementor release. The site's own registry does not. Run
`scripts/registry.php` (read-only, no `<?php` tag) as the `code` of `novamira/execute-php`, through
whatever reaches the site: an MCP connector (`execute_ability`), the Novamira MCP, or the CLI:

```bash
python -c "import json,sys;json.dump({'code':open(sys.argv[1],encoding='utf-8').read()},open(sys.argv[2],'w'))" \
  "<this skill's directory>/scripts/registry.php" registry-input.json
novamira run novamira/execute-php --yes --input @registry-input.json
```

Over SSH, `wp eval-file` needs the file with a `<?php` line on top.

It returns the Elementor and Pro versions, every `e-*` element with its default children and Elementor's
own structure notes (`about`, written for AI builders: follow them), the atomic widgets, the atomic
experiments, and, when `e-carousel` is missing, the reason (Pro < 4.4, or a licence without the
`atomic-carousel` feature).

Then, before every layout change, read the site's design system again (another session may have changed
it): `elementor-list-global-classes`, variables, kit. Reuse classes and variables; local styles only for a
one-off tweak.

## Step 2: pick the element

| Need | Atomic element | Since / licence |
|---|---|---|
| Stacked or row layout | `e-flexbox` (row by default) / `e-div-block` | 4.0, free |
| Columns, cards, galleries | `e-grid` | 4.2, free |
| FAQ, collapsible | `e-accordion` (+ `faq_schema`) | 4.3, free |
| Tabs | `e-tabs` | 3.34, free |
| Bullet / icon list | `e-list` | 4.4, free |
| Map | `e-google-maps` | 4.4, free |
| Section with video behind | `e-background-video` | 4.3, free |
| Video | `e-youtube` / `e-self-hosted-video` | 4.0, free |
| Icon | `e-svg` | free |
| Reusable block | `e-component` | 3.35, free |
| Form | `e-form` + `e-form-*` fields | 4.0, Pro |
| Posts / products loop | `e-collection-loop` (+ `e-pagination`) | 4.2, Pro |
| Carousel / slider | `e-carousel` | 4.4, Pro + licence feature |

Structures, props and children of each: `references/elements.md`.

## Step 3: write the tree, then check it

- Write the whole subtree. Setting a prop (autoplay controls, pagination, icon open) does not create the
  child elements it needs.
- Keep the required children and their order (tabs: as many `e-tab` as `e-tab-content`, paired by index).
- Ids of `e-tabs`, `e-form` (and any Alpine-driven element): 7 hex characters, never a hyphen.
- Local style ids unique across the whole site, not only the page.
- Read the traps in `references/gotchas.md` before saving through Novamira or `$doc->save()`.
- Check the published page in a real browser, desktop and 390 px mobile: tabs switch, accordion opens,
  carousel swipes, the form really sends and the email arrives, only one `FAQPage` in the source.

## Gaps (no atomic equivalent yet)

- **Navigation menu**: classic Nav Menu widget. Atomic Mega Menu is planned for Elementor 4.5 (Q1 2027):
  run the registry again before assuming it is still missing.
- **Carousel without Pro 4.4 or without the licence feature**: OpenVault Mobile Carousel (global class
  `mobile-carousel` on an `e-flexbox`, `e-div-block` or `e-grid`; slides below the breakpoint only) or the
  v3 `nested-carousel` as last resort.
- **Dynamic content not accepted by an atomic element** (e.g. `e-youtube` refused an ACF URL field in
  4.3.5): keep that part in v3.
- **FAQ from an ACF repeater**: the atomic accordion has no repeater source; OpenVault Dynamic Widgets
  (classic widget, `<details>`, optional FAQPage).
- Background video per device, form anti-spam beyond honeypot and reCAPTCHA score, drag-and-drop upload,
  success/error modals: OpenVault add-ons that extend the atomic elements (Responsive Video Background,
  Spam Shield, Human Check, Drag and Drop File Upload, Form Modals). Check they are installed.
