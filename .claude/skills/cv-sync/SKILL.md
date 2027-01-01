---
name: cv-sync
description: Detects inconsistencies between the French and English versions of the CV, and between shared templates and their position overrides, then proposes the counterpart changes for approval. Use after editing any file under templates/ or config/, or when asked to sync, translate or propagate a CV change across languages or positions.
---

# CV synchronization

Read `README.md` first: it describes the translation and override mechanisms this procedure relies on.

## Scope

| Mechanism | What to compare |
|---|---|
| Translated config entries (`config/contact.php`) | Every language key is present and the values are equivalent |
| Per-language experiences (`templates/experiences/{lang}/*.php`, and `templates/positions/*/experiences/{lang}/*.php` if any) | Each file has a counterpart in every language, with the same structure |
| Per-language main templates (`templates/positions/*/main-{lang}.php`) | Same sections, same rendered templates in the same order, equivalent pitch |
| Per-language partials (`templates/partials/education-{lang}.php`, and `templates/positions/*/partials/education-{lang}.php` if any) | Each file has a counterpart in every language, with the same structure |
| Translated labels (`templates/partials/skills.php`, `templates/partials/toolbar.php`) | Every language key is present and the labels are equivalent |
| Shared content (`partials/profile`, `partials/contact`, `skills/*`, `config/{languages,positions,titles}.php`) | Nothing to translate: check the text stays in English and language-neutral |
| Position overrides (`templates/positions/*/{partials/*,skills/*}.php`) | Differences with the shared template they override |

Out of scope: `docs/` (temporary documents, never synchronized).

## Procedure

1. **Detect changes**: run `git status`, then `git diff HEAD` to include staged and untracked work.
2. **Identify the source**: the source language is the one that was modified.
   If both languages were modified, or if the context leaves any doubt, ask the user.
3. **Compare each pair** of files:
   - same number of `<li>`, in the same order
   - equivalent bold labels
   - identical tech tags, never translated
   - same links and HTML attributes
   - same figures
   - equivalent header (job title, company, location, period)
4. **Check overrides**: when a shared template changed, report the differences with its overrides.
   Never align an override automatically, it may diverge on purpose.
5. **Render full CVs (optional)**: if the server is running, render every position in every language through the generation API described in `README.md`.
   Check there is no PHP error and compare the rendered structure between languages.
6. **Report** the gaps as a table:

   | File | Gap | Proposed change |
   |---|---|---|

7. **Apply**: never edit files before the user approves the proposed changes.
8. **Review**: once changes are applied, offer to invoke the `cv-validator` agent for an external opinion.

## Translation rules

- US English spelling
- Commas rather than semicolons
- "divisé par": ÷2 → "halved", ÷3 → "cut threefold", ÷4 → "cut fourfold"
- Avoid literal translations that lengthen the line: the CV must fit 2 pages
- Never use the em dash

## Glossary

| French | English |
|---|---|
| Mentorat | Mentoring |
| Rentabilité | Cost Efficiency |
| Pilotage | Management |
| CDI | Full-time |
| ESN | IT consulting |
| Mission X | X engagement |
| Présent | Present |
| en reconversion | career-changer |
