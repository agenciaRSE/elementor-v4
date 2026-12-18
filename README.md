<p align="center">
  <img src="assets/banner.svg" alt="Elementor v4 skill for Claude: build with atomic elements, not v3 widgets" width="100%">
</p>

<p align="center">
  <a href="https://agenciarse.com/en/claude-skills/elementor-v4/"><img alt="Website" src="https://img.shields.io/badge/website-agenciarse.com-ff3d8b?style=for-the-badge"></a>
  <img alt="Elementor" src="https://img.shields.io/badge/Elementor-4.4.3-92003B?style=for-the-badge&logo=elementor&logoColor=white">
  <img alt="Claude Code" src="https://img.shields.io/badge/Claude-Code%20%C2%B7%20Desktop%20%C2%B7%20claude.ai-8a5cff?style=for-the-badge">
  <a href="LICENSE"><img alt="MIT licence" src="https://img.shields.io/badge/licence-MIT-2ea043?style=for-the-badge"></a>
</p>

<p align="center">
  <b>A skill for Claude that builds Elementor 4 pages with atomic elements: accordions, tabs, forms, carousels, grids, lists and loops, instead of classic v3 widgets.</b>
</p>

<p align="center">
  <a href="#-the-problem">English</a> · <a href="#-en-español">Español</a> · <a href="https://agenciarse.com/skills-claude/elementor-v4/">Ficha en la web</a>
</p>

---

## 🧩 The problem

Elementor 4 ships atomic **elements**: containers with their own children, styled with global Classes and
Variables, with lean HTML. But the tools an AI uses to discover what a site offers only list the atomic
**widgets**. The elements are not in that list:

| Listed by discovery tools | Hidden from them |
|---|---|
| `e-heading` `e-paragraph` `e-button` `e-image` `e-svg` `e-youtube` `e-divider` `e-self-hosted-video` `e-google-maps` `e-component` `e-flexbox` `e-div-block` | **`e-grid` `e-accordion` `e-tabs` `e-list` `e-form` `e-carousel` `e-collection-loop` `e-background-video`** |

So Claude does what it knows: an FAQ becomes a v3 `nested-accordion`, tabs become `nested-tabs`, the
contact form is the classic `form` and the slider is `nested-carousel`. It works, but it is the old
system, with heavier markup and styles that ignore the site's design system.

## ✨ Before and after

You ask Claude: *"Add an FAQ with five questions and a contact form under the pricing table."*

| | Without the skill | With the skill |
|---|---|---|
| FAQ | `nested-accordion` (v3) | `e-accordion` with native `<details>`, `faq_schema` on, one `FAQPage` |
| Form | `form` (v3) | `e-form` with `e-form-honeypot` and the client's email as recipient |
| Layout | Containers with 10px padding, stacked by luck | `e-flexbox` set to column, padding reset, global classes reused |
| Ids | Whatever the script made up, `faq-tabs-1` | 7-hex ids: tabs and forms keep working |
| Check | "Done" | Desktop and 390 px mobile, form really sent, one FAQPage in the source |

## ⚙️ How it works

```mermaid
flowchart LR
    A[Task in an<br/>Elementor 4 site] --> B[Read the site's registry<br/>scripts/registry.php]
    B --> C[Pick the atomic element<br/>for each need]
    C --> D[Write the whole subtree<br/>required children, 7-hex ids]
    D --> E[Check it in a browser<br/>desktop + mobile]
    B -. e-carousel missing? .-> F[Says why: Pro below 4.4<br/>or licence without the feature]
```

1. **Registry first.** `scripts/registry.php` is read-only. It returns the Elementor and Pro versions, every
   `e-*` element with its default children, the structure notes Elementor writes for AI builders, the atomic
   experiments, and why the Pro carousel is missing when it is. The site is the source of truth, not a list
   that goes stale with every release.
2. **Need → element.** FAQ → `e-accordion`. Tabs → `e-tabs`. Slider → `e-carousel`. Cards → `e-grid`.
   Posts → `e-collection-loop`. The full map is below.
3. **Whole subtree.** Setting a prop does not create its children: the skill writes arrows, dots, autoplay
   controls, tab pairs and form messages itself.
4. **Traps avoided.** The silent ones that cost us hours on real sites (see below).
5. **Checked.** Real browser, desktop and mobile: tabs switch, the accordion opens, the form email arrives.

## 🗺️ Need → atomic element

| Need | Element | Since | Licence |
|---|---|:-:|:-:|
| Stacked or row layout | `e-flexbox` · `e-div-block` | 4.0 | Free |
| Columns, cards, galleries | `e-grid` | 4.2 | Free |
| FAQ, collapsible content | `e-accordion` (+ FAQPage schema) | 4.3 | Free |
| Tabs | `e-tabs` | 3.34 | Free |
| Bullet or icon list | `e-list` | 4.4 | Free |
| Map | `e-google-maps` | 4.4 | Free |
| Video background | `e-background-video` | 4.3 | Free |
| Video | `e-youtube` · `e-self-hosted-video` | 4.0 | Free |
| Reusable block | `e-component` | 3.35 | Free |
| Form | `e-form` + 13 `e-form-*` fields | 4.0 | Pro |
| Posts or products loop | `e-collection-loop` | 4.2 | Pro |
| Carousel, slider | `e-carousel` | 4.4 | Pro |
| Navigation menu | *none yet: classic Nav Menu* | 4.5 (planned) | |

## 🪤 Traps it knows about

> [!WARNING]
> **A hyphen in an id breaks tabs and forms without a single error.** Elementor writes
> `x-data="eTabs<id>"`. With `my-tabs`, up to 4.3.5 Alpine read a subtraction; from 4.3.6 Elementor leaves
> the component empty. Use 7 hex characters, like the editor does.

- **Local style ids** compile as classes per document: repeat one in the home and the footer and their
  styles cross.
- **`e-flexbox` is a row** by default. Flexbox, Div Block and Grid bring **10px padding**.
- **`e-grid` rows** do not collapse: set `grid-template-rows` to the real number of rows.
- **Opacity is a percentage**: `0.9` means 0.9 %.
- **`e-svg` forces `fill="currentColor"`**: stroke icons (Lucide) turn into blobs.
- **The form's default recipient is the site admin**, and `e-youtube` ships with privacy mode off.
- **The Pro carousel needs the licence feature** `atomic-carousel`: unlicensed Pro 4.4 does not register it.
- **No HTML widget layouts**: saving without `unfiltered_html` strips `<style>`, `<script>` and `<svg>`
  from the whole page.

Full list, with the version where each was seen: [`references/gotchas.md`](skills/elementor-v4/references/gotchas.md).

## 📦 What's inside

```text
skills/elementor-v4/
├── SKILL.md                 workflow and rules Claude follows
├── references/
│   ├── elements.md          structure, children and props of every atomic element
│   └── gotchas.md           traps and the checks before calling it done
└── scripts/
    └── registry.php         read-only registry dump (execute-php or wp eval-file)
```

## 🚀 Install

**Claude Code, as a plugin**

```text
/plugin marketplace add agenciaRSE/elementor-v4
/plugin install elementor-v4@elementor-v4
```

**Claude Code, by hand**: copy `skills/elementor-v4` into `~/.claude/skills/`.

**Claude Desktop and claude.ai**: download `elementor-v4.zip` from the
[latest release](https://github.com/agenciaRSE/elementor-v4/releases/latest) and upload it in
Settings → Capabilities → Skills.

Claude loads it on its own when you work on an Elementor 4 site or ask for an accordion, tabs, a form or a
carousel. To make sure, add this line to your `CLAUDE.md`:

```text
Before laying out or changing any section in an Elementor 4 site, load the elementor-v4 skill.
```

**To run the registry**, Claude needs a way to execute read-only PHP on the site: an MCP server with an
`execute-php` ability, WP-CLI over SSH (`wp eval-file`), or the tool you already use to manage WordPress.

## 🔄 Kept up to date

A scheduled agent reads Elementor's releases every week. When a new atomic element, prop or fix appears,
it updates `elements.md`, `gotchas.md`, the tables in this README and the skill's page, and bumps the
version. In between, the registry step protects you: whatever the site has registered wins.

---

## 🇪🇸 En español

**Un skill para Claude que monta las páginas de Elementor 4 con elementos atómicos (acordeones, pestañas,
formularios, carruseles, rejillas, listas y loops) en lugar de los widgets clásicos de v3.**

Las herramientas con las que una IA descubre qué ofrece una web solo listan los **widgets** atómicos. Los
**elementos** (`e-grid`, `e-accordion`, `e-tabs`, `e-list`, `e-form`, `e-carousel`, `e-collection-loop`,
`e-background-video`) no salen. Así que Claude acaba usando `nested-accordion`, `nested-tabs`, `form` o
`nested-carousel` de v3.

Con el skill, Claude:

1. **Lee primero el registro de la web** (`scripts/registry.php`, solo lectura): versiones, cada elemento
   `e-*` con sus hijos por defecto y las notas de estructura que Elementor escribe para la IA, y por qué
   falta el carrusel si falta.
2. **Elige el elemento atómico** para cada necesidad (tabla de arriba).
3. **Escribe el árbol entero**: flechas, puntos, pares de pestañas y mensajes del formulario.
4. **Evita las trampas** que nos encontramos en webs reales: ids con guion que rompen pestañas y
   formularios sin error, flexbox en fila, padding de 10 px, opacidad en %, iconos de trazo en `e-svg`…
5. **Lo comprueba** en escritorio y móvil, con el formulario enviado de verdad.

Un agente programado revisa cada semana las versiones nuevas de Elementor y pone al día el skill, este
README y la ficha de la web.

Instalación: igual que arriba. En Claude Desktop y claude.ai, sube `elementor-v4.zip` de la
[última versión](https://github.com/agenciaRSE/elementor-v4/releases/latest) en Ajustes → Capacidades → Skills.

Contexto: [Elementor 4: acordeones, pestañas y formularios atómicos sin sustos](https://agenciarse.com/blog/elementor-4-elementos-atomicos-acordeon-pestanas-formularios/).

---

<p align="center">
  Made by <a href="https://agenciarse.com/en/">AGENCIA RSE</a>, a WordPress and custom software studio in A Coruña, Spain.<br>
  We built it after making whole sites in Elementor 4 and watching the AI reach for v3 widgets every time.<br>
  <sub>MIT licence · Not affiliated with Elementor Ltd.</sub>
</p>
