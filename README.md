# CV Generator

A small PHP application that renders a resume as HTML, in several languages and for several target positions.
The PDF is produced with the browser's "Print to PDF" (A4, 2 pages maximum).

## Usage

```bash
bin/server.sh   # php -S localhost:8000 -t public
```

Open `http://localhost:8000`, pick a position, a language and a job title, submit, then print to PDF.

## Directory structure

```
/
├── .claude/                   Claude Code skills and agents (local settings are not versioned)
│   ├── agents/
│   └── skills/
├── bin/
│   └── server.sh              Starts the built-in PHP server
├── config/                    Data files, each returning a PHP array
│   ├── contact.php            Contact info, some entries translated per language
│   ├── languages.php          Available languages
│   ├── positions.php          Available positions
│   └── titles.php             Job titles offered by the form
├── public/                    Web root
│   ├── assets/                CSS, toolbar script and photo
│   └── index.php              Front controller
├── src/
│   ├── Autoloader.php
│   └── Core/                  Mini framework
│       ├── Application.php
│       ├── Config.php
│       ├── Contact.php
│       ├── Controller.php
│       ├── Selection.php
│       └── Template.php
└── templates/                 All CV content, rendered as PHP templates
    ├── pages/                 Templates rendered directly by the controller
    │   ├── cv.php             CV layout: <head>, toolbar, shared sidebar, then the position main content
    │   └── form.php
    ├── partials/              Components rendered by pages and main templates
    │   ├── contact.php
    │   ├── education-{lang}.php
    │   ├── profile.php
    │   ├── skills.php
    │   └── toolbar.php        Web-only toolbar, hidden when printing: print button, section tabs on mobile
    ├── experiences/           One file per job experience, translated per language
    │   ├── en/
    │   └── fr/
    ├── icons/                 Inline SVG icons (Lucide, Simple Icons), colored with currentColor
    ├── skills/                Skill tag lists shared by all positions
    └── positions/
        └── {position}/        Main templates (main-{lang}.php: pitch and experiences) and position-specific overrides
```

## Mini framework

Request lifecycle: `public/index.php` → `Core\Application` → `Core\Controller` → `Core\Template`.

- **`Application`** wires the dependencies:
  - `Config`
  - `Template`
  - Languages `Selection`
  - Positions `Selection`
  - `Contact`
  - `Controller`
- **`Config`** lazily loads `config/{name}.php` when `$config->{name}` is accessed.
- **`Selection`** holds a list of allowed entries and the selected key.
  Assigning an unknown key is ignored, so the previous selection (or default) is kept.
- **`Contact`** exposes `config/contact.php` entries.
  A translated entry returns the value of the selected language, a plain entry is returned as is.
- **`Controller`** renders `pages/form` on GET. On POST :
  1. reads the submitted fields (see [Generation API](#generation-api))
  2. adds `templates/positions/{position}` as the first template root
  3. renders the `pages/cv` layout with the `$lang`, `$title` and `$contact` placeholders,
     which renders `partials/toolbar`, the sidebar partials (`profile`, `contact`, `skills`, `education-{lang}`),
     then the `main-{lang}` template of the position
- **`Template`** resolves a template name against its roots, in order, and requires the first matching file.
  Templates render nested templates with `$this->render('name')`, and placeholders propagate to nested templates.

## Translation mechanisms

| Mechanism | Location | Rule |
|---|---|---|
| Translated config entries | `config/contact.php` | An entry is an array keyed by language code (`'fr' => …, 'en' => …`). Every language must be filled in. |
| Per-language templates | `templates/experiences/{lang}/*.php` | Same file name in each language folder, same structure. |
| Per-language main templates | `templates/positions/*/main-{lang}.php` | One main template per language and position, same structure. |
| Per-language partials | `templates/partials/education-{lang}.php` and their overrides | One file per language, same structure. |
| Translated labels | `templates/partials/skills.php`, `templates/partials/toolbar.php` | A label array keyed by language code, every language must be filled in. |
| Shared content | `templates/partials/profile.php`, `templates/partials/contact.php`, `templates/skills/*.php`, `config/{languages,positions,titles}.php` | Not translated. Text is kept in English (tags, labels). |

Main templates render experiences with `$this->render("experiences/{$lang}/name")`, so a language-specific experience is picked automatically.

## Override mechanism

The template roots are, in order:
1. `templates/positions/{position}/`
2. `templates/`

Any template (`partials/*`, `skills/*`, `experiences/{lang}/*`) can therefore be overridden for one position by creating the same relative path under its folder.
An override may diverge from the shared template on purpose.

Existing overrides:
- `positions/senior-php/skills/backend.php`, `positions/senior-php/skills/frontend.php`
- `positions/senior-python/skills/frontend.php`
- `positions/tech-lead/partials/education-{lang}.php`

## Screen and print rendering

- **Print**: `@media print` rules lay the CV out on 2 A4 pages and hide the toolbar.
- **Small screens**: mobile rules use `@media screen and (max-width: 768px)`.
  The `screen` keyword is required, since the printable width of an A4 page is below 768px.
- **Section tabs**: on small screens, the toolbar sticks to the top and shows links to the `#profile`, `#skills` and `#experiences` anchors.
  `pages/cv.php` and `partials/skills.php` carry these ids.
  `public/assets/toolbar.js` highlights the tab of the section being read; without it, the tabs remain plain links.

## Generation API

The form submission doubles as an API to render a complete CV, for scripts and AI agents.

- `GET /` returns the HTML form.
- `POST /` with `application/x-www-form-urlencoded` returns the full CV as HTML.

| Parameter | Values | Required |
|---|---|---|
| `position` | A key of `config/positions.php` (`senior-php`, `senior-python`, `tech-lead`) | Yes, an unknown value raises a "template not found" error |
| `lang` | A key of `config/languages.php` (`fr`, `en`) | No, defaults to `fr`, an unknown value is ignored |
| `title` | Job title shown in the header, the form offers `config/titles.php` values | No |
| `custom-title` | Free text, takes precedence over `title` | No |

Inputs are trimmed, stripped of tags and HTML-escaped.

```bash
curl -s -X POST http://localhost:8000 \
  -d position=tech-lead -d lang=en -d title="Tech Lead"
```