# Traps found building real sites in Elementor 4

Each trap says where and when it was seen. Version-bound ones: check them again on newer versions.

## Silent breakage

- **Ids of Alpine-driven elements** (`e-tabs`, `e-form`): Elementor writes `x-data="eTabs<id>"`. With a
  hyphen in the id (`ej-tabs`), up to 4.3.5 Alpine evaluated a subtraction; from 4.3.6 Elementor leaves
  the component empty. Either way tabs do not switch and the form does not send, with no console error.
  Use 7 hex characters, like the editor does. Applies to any id you generate yourself.
- **Local style ids** compile as classes in each document's CSS. The same style id in the home and the
  footer template crosses styles between them. Make them unique across the whole site.
- **Pro carousel missing** with Pro ≥ 4.4: the licence lacks the `atomic-carousel` feature (unlicensed or
  expired Pro). `registry.php` says so. Do not fake it with v3 widgets without telling the user.
- **`e-form-file-upload` › `file-types`: no spaces after the commas.** Write `.pdf,.dwg,.jpg`. With
  `.pdf, .dwg, .jpg` the validator strips the dot before the space, so only the first type passes and every
  other file gets "This file type is not allowed" (Pro 4.4, Dec 2026). Types WordPress does not allow
  (`.dwg`) also need a filter on `wp_check_filetype_and_ext`. Test by sending a real file of each kind.

## Defaults that break the layout

- `e-flexbox` is a **row**. Stacked content needs `flex-direction: column`.
- `e-flexbox`, `e-div-block` and `e-grid` have **padding 10px**; it adds up when nesting.
- `e-div-block` has `min-width: 30px` (a 2px line comes out 30px wide).
- `e-grid` has `grid-template-rows: 2fr`-style tracks: set the real number of rows.
- `opacity` is a **percentage**: `0.9` means 0.9 %, almost invisible. Use `90`.
- `flex-grow` takes integers only.
- `text-align`: `start | center | end | justify` (not left/right).
- Nothing adapts by itself on mobile: set tablet and mobile variants (`variants[]` with
  `meta.breakpoint`), not suffixed keys like v3.

## e-svg

- Forces `fill="currentColor"` on the `<svg>`. Stroke icons (Lucide, Feather) turn into blobs: put
  `fill="none"` on every child shape.
- Add `.e-svg-base svg { display: block }` (global CSS) so the icon does not drop because of line-height.

## Saving through Novamira

Seen with Elementor 4.3.5 + Novamira 1.12.12 (2026-10-26). Novamira 2.0.4 says it wraps scalars for
atomic settings and styles: still read the document back after saving.

- Replacing the content of a **published** page through Novamira (`elementor-set-content`) can leave the global class index of the old content: the page then loads no `global-<id>-frontend-*.css` and shows default blue buttons and broken grids, while the draft you copied from looks fine (4.4.4, Dec 2026). Check `count(get_post_meta($id, '_elementor_used_global_class'))` against the source page. Fix: delete the metas `_elementor_used_global_class` and `_elementor_global_class_usage_indexed` of that page, run `do_action('elementor/atomic-widgets/styles/clear', ['global', $id])`, and purge the page cache. Do it before generating critical CSS.
- `elementor-set-content` dropped `styles` on elements other than `e-flexbox` / `e-div-block`
  (`e-grid`, `e-tabs*`, `e-accordion*`, `e-form`), did not wrap scalar settings of those, and refused
  `source` on `e-self-hosted-video`.
- Fix that worked: save through Elementor itself with already wrapped values:
  `\Elementor\Plugin::$instance->documents->get( $id )->save( [ 'elements' => $tree ] );`
- After saving, `elementor-get-content` and compare: `styles` present, values wrapped, ids as written.

## Never

- Lay out a section with the HTML widget, a `wp:html` block or inline CSS/JS. Saving without
  `unfiltered_html` strips `<style>`, `<script>` and `<svg>` from the whole page.
- Write `_elementor_data` by hand with `update_post_meta`: the CSS is not regenerated and caches keep the
  old version. Use the Novamira abilities or `$doc->save()`, then clear the document cache.
- Duplicate a style that already exists as a global class or variable.

## Dynamic content

- `e-youtube` refused the URL from an ACF field in 4.3.5 (product page, 2026-10): that block stayed v3.
- The atomic accordion has no repeater source: FAQ from ACF needs another widget.

## Before calling it done

- Real browser, desktop and 390 px, top to bottom, after accepting cookies and loading fonts: horizontal
  overflow, overlaps, button widths, centred CTAs and submit.
- Tabs switch, accordion opens and closes, carousel swipes and the arrows work.
- Send the form for real and check the email arrives (and the `to` is the client's, not the admin's).
- View source: one `FAQPage` at most, no duplicate of the SEO plugin's.
