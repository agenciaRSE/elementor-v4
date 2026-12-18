# Keeping the skill up to date

A scheduled agent follows this file every week. A person can follow it too.

## 1. What changed in Elementor

Current baseline: the versions in the newest `CHANGELOG.md` entry.

Sources, in this order:

1. Elementor (free) releases: https://github.com/elementor/elementor/releases and its `readme.txt` changelog.
2. Elementor Pro changelog: https://elementor.com/pro/changelog/
3. Elementor developers blog and roadmap: https://developers.elementor.com/ and https://elementor.com/roadmap/
4. The free source, to confirm: clone `elementor/elementor` at the new tag (`git clone --depth 1 --branch <tag>`)
   and look in `modules/atomic-widgets/` and every other module for classes with `ELEMENT_TYPE = 'e-…'` or
   `get_element_type()` returning `e-…`. For each one read `$widget_description`, `define_props_schema()` and
   the default children. Pro's source is not public: rely on its changelog for Pro elements (form, loop,
   carousel, menu).

Look for: new atomic elements or widgets, new props or children, elements that left beta, fixes to a trap
listed in `gotchas.md`, new traps, licence or version requirements, and the atomic menu (planned for 4.5).

Stop here when there is no new stable version since the baseline, or nothing atomic changed: no commit.
Ignore betas and release candidates, except to note in the summary what is coming.

## 2. Update the skill (this repo)

Only what the sources confirm. Never guess a prop name: if the source does not show it, leave it out.

- `skills/elementor-v4/references/elements.md`: new elements, structures and props; the versions in its first line.
- `skills/elementor-v4/references/gotchas.md`: mark fixed traps with the version that fixed them (keep the
  entry: older sites still have the bug); add new ones with their source.
- `skills/elementor-v4/SKILL.md`: the "pick the element" table and the "Gaps" section.
- `README.md`: the Elementor badge version, the "Hidden from them" list, the "Need → atomic element" table
  and the traps, in English and in the Spanish section.
- `.claude-plugin/plugin.json` and `.claude-plugin/marketplace.json`: bump the version (patch for fixes and
  wording, minor for new elements).
- `CHANGELOG.md`: a new entry on top, `## <version>`, with the date, the Elementor and Pro versions checked
  and what changed.

Commit on `main` and push. The `release` workflow publishes `elementor-v4.zip` for the new version.

## 3. Update the skill's page (agenciaRSE/agenciarse-web)

Only if you can push to that repository. In `src/data/skills.ts`, entry `'elementor-v4'`, both `es` and `en`:

- `version` and the `Versión` / `Version` fact.
- The `Para webs con` / `For sites with` fact (tested Elementor version).
- `features` and `faqs` when what they say changed (for example the navigation menu once 4.5 ships it).

Rules of that site: Spanish from Spain, `tú`; never name the tool used to run PHP on WordPress; claim
nothing that is not in this repository. Run `npm ci && npm run build` (it must end with "page(s) built"),
then commit on `main` and push: the push deploys.

## 4. Summary

End with a short summary: versions checked, what changed, files touched in each repository, and anything
left for a person (for example a trap that needs testing on a real site).
