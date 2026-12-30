# Stage 05: Model Generation

**Role:** WHAT TO IMPLEMENT.

**Authorization:** Planned only. Execution requires explicit maintainer approval after predecessor verification. This document does not authorize protected-file changes, package changes, migrations, or other separately restricted operations.

## Objective and dependencies

Generate and review the permanent model layer for the approved 20 tables, without search or CRUD.

Prerequisite: [preceding stage](04.1-project-standardization-alignment.md) completed with required maintainer verification. Follow [project instructions](../../.agents/project.md), [TODO workflow](README.md), [test instructions](../../tests/AGENTS.md), [toolkit guide](../README.md), and applicable [console](../console.md) and [generator](../modules/generator/README.md) references. Use main as read-only functional reference and dev as implementation target.

## Checklist

- [ ] Confirm authorization, prerequisite evidence, required references, dev branch and preservation of maintainer changes.
- [ ] Confirm Stage 04.1 closure, current test standardization and actual maintainer verification evidence; resolve missing test references or report blockers. Do not assume the historical pending authorization text is current execution approval.
- [ ] Inspect existing model targets and schema; preserve application-owned files and starter-kit User. Confirm exact 13 master and 7 transaction tables from Stage 04.1 and current configuration.
- [ ] Provide maintainer generator/base, model-list and master/transaction model-group dry-run previews using documented flags; review proposed files and dependencies before writes.
- [ ] After approved previews, provide maintainer model-group master then transaction generation commands separately from tests; no force. Review generated base models, extended models and queries in common/models/project and actual namespaces.
- [ ] Check prefix-aware tableName, inheritance, rules, types, FK relations (including admission_period, digital_asset_category and User), inverse relations where supported, and excluded tables. Keep schema-owned base files generated and domain logic in application-owned models.
- [ ] Prepare focused tests in existing suites for model contract and representative relationships, safe attributes and persistence; preserve prior migration/generator coverage.
- [ ] Run focused syntax-only lint, review source/diff, and report actual results and blockers.
- [ ] Provide all ready-to-run relevant tests in one fenced code block; separate configuration, setup, migration, generator and build commands by purpose and wait only for genuine dependencies. Review maintainer results.
- [ ] Confirm acceptance criteria and stop; do not start the next stage.

## Acceptance criteria

- All 20 approved model sets exist and resolve with expected namespaces, relations and prefix behavior; no duplicate core models or excluded tables.
- Maintainer generation and relevant tests pass; generated schema ownership and existing customizations preserved.
- No unauthorized changes; existing approved contracts and historical records preserved.

## Boundaries

No search models, CRUD, theme, domain workflow implementation, force overwrite, schema or protected toolkit changes. All project/ files remain protected except existing checkbox markers in the active task; request explicit file-specific authorization for any other change. Follow test isolation and maintainer-only runtime execution policy. Codex must not modify rules, plans or prompts, add context to task files, commit or push. Report findings and recommendations in the response only.
