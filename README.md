# elementor-v4

A Claude skill for building WordPress pages in **Elementor 4** with its atomic elements.

Discovery tools such as `novamira/elementor-get-schema action=list` show only the atomic widgets. They hide
the atomic *elements*: `e-grid`, `e-accordion`, `e-tabs`, `e-list`, `e-form`, `e-carousel`,
`e-collection-loop` and `e-background-video`. So an agent tends to fall back to the classic
`nested-accordion`, `nested-tabs`, `form` or `nested-carousel`. This skill fixes that:

1. It reads the site's own registry first (`scripts/registry.php`, read-only). That gives the Elementor
   versions, every `e-*` element with its default children and Elementor's structure notes, and why the
   Pro carousel is missing when it is.
2. It maps each need (FAQ, tabs, form, slider…) to its atomic element.
3. It lists the traps found on real sites: hyphenated ids that silently break tabs and forms, a row as
   the default direction, 10px padding, opacity in %, stroke icons in `e-svg`…, and what is still v3
   (the navigation menu until Elementor 4.5).

## Files

- `skills/elementor-v4/SKILL.md`: workflow and rules.
- `skills/elementor-v4/references/elements.md`: structure and props of each atomic element (4.4.3).
- `skills/elementor-v4/references/gotchas.md`: traps and checks before calling it done.
- `skills/elementor-v4/scripts/registry.php`: read-only registry dump for `novamira/execute-php` or `wp eval-file`.

Background (Spanish): https://agenciarse.com/blog/elementor-4-elementos-atomicos-acordeon-pestanas-formularios/

MIT licence.
