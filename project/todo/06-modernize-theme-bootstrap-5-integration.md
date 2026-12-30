# Stage 06: Modernize Theme and Bootstrap 5 Integration

**Role:** WHAT TO IMPLEMENT.

**Authorization:** Planned only. Execution requires explicit maintainer approval after predecessor verification. This document does not authorize protected-file changes, package changes, migrations, or other separately restricted operations.

## Objective and dependencies

Integrate the existing Modernize theme from main into backend and frontend using native Yii2 theme and asset mechanisms before CRUD.

Prerequisite: [preceding stage](05-model-generation.md) completed with required maintainer verification. Follow [project instructions](../../.agents/project.md), [TODO workflow](README.md), [test instructions](../../tests/AGENTS.md), [toolkit guide](../README.md), and applicable [console](../console.md) and [generator](../modules/generator/README.md) references. Use main as read-only functional reference and dev as implementation target.

## Checklist

- [ ] Confirm authorization, prerequisite evidence, required references, dev branch and preservation of maintainer changes.
- [ ] Inventory legacy layouts, navigation, assets, licenses, widgets and actual public/admin presentation; inspect dev asset pipeline and installed Bootstrap/widget dependencies.
- [ ] Plan target backend/web/themes/modernize and frontend/web/themes/modernize; keep normal business views in MVC locations and theme overrides limited to presentation.
- [ ] Implement native Theme pathMap/basePath/baseUrl and AssetBundle integration; preserve upstream views where compatible and avoid duplicate/incompatible Bootstrap CSS/JS.
- [ ] Review ActiveForm, GridView, pagination, modal, navigation, validation and responsive behavior; adapt authentication presentation without Dektrium.
- [ ] Prepare focused smoke/functional checks for asset resolution, frontend/backend layout, forms and widgets. Request explicit approval before package or protected toolkit changes.
- [ ] Run focused syntax-only lint, review source/diff, and report actual results and blockers.
- [ ] Provide all ready-to-run relevant tests in one fenced code block; separate configuration, setup, migration, generator and build commands by purpose and wait only for genuine dependencies. Review maintainer results.
- [ ] Confirm acceptance criteria and stop; do not start the next stage.

## Acceptance criteria

- Both apps render existing Modernize presentation with compatible Bootstrap 5 assets and no duplicate framework bundles.
- Representative forms, widgets and navigation work; maintainer asset build and relevant checks pass.
- No unauthorized changes; existing approved contracts and historical records preserved.

## Boundaries

No wholesale redesign, business CRUD, authentication replacement or unapproved dependencies. All project/ files remain protected except existing checkbox markers in the active task; request explicit file-specific authorization for any other change. Follow test isolation and maintainer-only runtime execution policy. Codex must not modify rules, plans or prompts, add context to task files, commit or push. Report findings and recommendations in the response only.
