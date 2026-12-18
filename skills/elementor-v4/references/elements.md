# Atomic elements: structure and props

Taken from Elementor and Elementor Pro 4.4.3 (registry, `$widget_description` and `get_props_schema()`,
2026-12-18). The site's registry (`scripts/registry.php`) wins over this file when they differ.

Prop values are stored wrapped: `{"$$type": "<type>", "value": …}`. Novamira 2.x says it wraps plain
scalars for atomic settings and style props; check the saved document (see `gotchas.md`).
Every element also takes `classes`, `attributes` and `display-conditions`.

## Layout

**e-flexbox**: div with `display:flex`, **row** by default. Set `flex-direction: column` to stack a
heading and a paragraph. Props: `tag`, `link`. Layout, spacing and background go in `styles`, not settings.

**e-div-block**: block div. Same props. `min-width: 30px` by default.

**e-grid**: CSS grid. Props: `tag`, `link`. Always set `grid-template-rows` to the real number of rows the
children fill; empty `fr` rows do not collapse and leave a blank band.

All three have `padding: 10px` by default: set it to 0 when nesting.

## Accordion (free, 4.3)

```
e-accordion
└─ e-accordion-item            (×N)
   ├─ e-accordion-item-header
   │  ├─ e-accordion-item-title      > e-paragraph (or heading)
   │  ├─ e-accordion-item-icon       > e-svg      (closed, optional)
   │  └─ e-accordion-item-icon-open  > e-svg      (only with different_open_icon)
   └─ e-accordion-item-content       > any elements
```

Uses native `<details>`/`<summary>`, no JavaScript for the toggle. Props of `e-accordion`:
`default_state` (`first_expanded` default, or all collapsed), `max_expanded` (`one` default, or multiple),
`show_icon` (true), `different_open_icon` (false), `icon_closed_rotation` (0), `icon_rotation` (180),
`faq_schema` (false). Removing the icon removes it from the HTML.

`faq_schema: true` prints one `FAQPage` JSON-LD (title = question, content = plain-text answer; items
with an empty side are skipped). It is not visible in the editor preview, only in the published source.
Google stopped FAQ rich results on 2026-05-07: turn it on only for a real Q&A list, and make sure the SEO
plugin or another block does not print a second `FAQPage` with the same questions.

## Tabs (free, 3.34)

```
e-tabs                         default-active-tab (0)
├─ e-tabs-menu
│  └─ e-tab                    (×N) > e-paragraph or e-heading (the label)
└─ e-tabs-content-area
   └─ e-tab-content            (×N) > any elements
```

Same number of `e-tab` and `e-tab-content`; tab N opens content N. Alpine.js: id must be alphanumeric.

## List (free, 4.4)

```
e-list                         tag (ul), show_markers (true)
└─ e-list-item                 (×N)
   ├─ e-list-item-marker       > e-svg (optional custom marker)
   └─ e-list-item-content      > e-paragraph (or other elements)
```

## Form (Pro, 4.0+)

```
e-form
├─ e-form-label + e-form-input / e-form-textarea / e-form-select / e-form-checkbox /
│  e-form-radio-button / e-form-date-picker / e-form-time-picker / e-form-file-upload
├─ e-form-hidden, e-form-honeypot (one), e-form-recaptcha-score (one)
├─ e-flexbox (row wrapper) > e-form-submit-button
├─ e-form-success-message > e-paragraph
└─ e-form-error-message   > e-paragraph
```

Default children: 3 label+input pairs, label+textarea, a flexbox, the submit button, success and error
messages. `e-form` props: `form-name`, `actions-after-submit` (`email` default; also email 2, webhook,
redirect, Mailchimp, popup), `email` / `email_2` ({to, from, message}; **the default `to` is the site admin
email: set the client's address**), `webhook_url`, `redirect_url`, `submissions_metadata`.
Field props (input): `type`, `placeholder`, `required`, `value`, `has-default-value`, `autocomplete`,
`readonly`. Select: `name`, `options` (key-value list), `multiple`. Alpine.js: id alphanumeric.
Spam: add `e-form-honeypot` always; `e-form-recaptcha-score` needs keys in Elementor › Settings ›
Integrations. 4.4.2 fixes radios/checkboxes with spaces in the value: keep Pro updated.

## Carousel (Pro 4.4, licence feature `atomic-carousel`)

```
e-carousel
├─ e-carousel-viewport                 (required, locked)
│  └─ e-carousel-container             (one, locked; gap = space between slides)
│     └─ e-carousel-slide              (×N) > any elements
├─ e-carousel-arrow-prev               > e-svg/text (optional, sibling of viewport)
├─ e-carousel-arrow-next               > e-svg/text
├─ e-carousel-pagination               > exactly one e-carousel-dot (prototype, cloned per snap)
└─ e-carousel-autoplay-controls        (only with autoplay + show_autoplay_button)
   ├─ e-carousel-autoplay-play         > e-svg (fa-solid fa-play)
   └─ e-carousel-autoplay-pause        > e-svg (fa-solid fa-pause)
```

Props: `carousel_name` (aria-label), `transition_type` (`slide` | `fade` | `none`; fade forces 1 per view),
`slides_per_view` (responsive, default 3), `slides_to_scroll` (responsive, 1), `equal_height` (true),
`loop`, `autoplay`, `autoplay_delay` (5000), `pause_on_hover`, `pause_on_interaction`,
`show_autoplay_button`, `autoplay_state`, `transition_speed`, `show_arrows`, `pagination_type`
(`none` | `dots`). Setting a prop does not create its children: write arrows, pagination and autoplay
controls yourself. Never put arrows or dots inside the viewport. Style the dot's Selected state.

## Loop (Pro, 4.2)

```
e-collection-loop              query, pagination, pagination_load_type (page_reload | ajax), empty_state
├─ e-collection-loop-layout
│  └─ e-collection-loop-item   (the repeated template)
├─ e-pagination                > e-pagination-prev, e-pagination-next (only with pagination)
└─ e-collection-loop-empty-state > e-heading (only with empty_state)
```

## Background video (free, 4.3)

```
e-background-video             source, autoplay, mute, loop (true), show_controls, start_time, end_time
├─ e-background-video-content  > any elements (on top of the video)
└─ e-background-video-controls
   ├─ e-background-video-play  > e-paragraph (label, required)
   └─ e-background-video-pause > e-paragraph (label, required)
```

Same file on every device: per-device video needs OpenVault Responsive Video Background.

## Widgets

- **e-heading**: `tag` (h2), `title`, `link`.
- **e-paragraph**: `paragraph`, `tag`, `link`.
- **e-button**: `text`, `link`, `tag` (`button`; use a link for navigation).
- **e-image**: `image` ({id, url}, size), `link`.
- **e-svg**: `svg` ({id, url}), `link`. See the fill trap in `gotchas.md`.
- **e-youtube**: `source` (URL), `autoplay`, `mute`, `loop`, `lazyload`, `player_controls`, `captions`,
  `privacy_mode` (**false by default: set true**, youtube-nocookie), `rel`, `start`, `end`.
- **e-self-hosted-video**: `source`, `autoplay`, `playsinline`, `mute`, `loop`, `controls`, `preload`,
  `poster_enabled`, `poster`, `start_time`, `end_time`. Autoplay on mobile needs `mute` + `playsinline`.
- **e-google-maps**: `location` (address), `zoom`.
- **e-divider**.
- **e-component**: `component_instance` (a saved component; 3.35+).
