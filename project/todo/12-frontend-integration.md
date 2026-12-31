# Stage 12: Frontend Integration

**Role:** WHAT TO IMPLEMENT.

**Authorization:** Planned only. Execution requires explicit maintainer approval after predecessor verification. This document does not authorize protected-file changes, package changes, migrations, or other separately restricted operations.

## Objective and dependencies

Restore legacy public routes, content and applicant-facing enrollment functionality using the integrated frontend.

Prerequisite: [preceding stage](11-enrollment-business-workflow.md) completed with required maintainer verification. Follow [project instructions](../../.agents/project.md), [TODO workflow](README.md), [test instructions](../../tests/AGENTS.md), [toolkit guide](../README.md), and applicable [console](../console.md) and [generator](../modules/generator/README.md) references. Use main as read-only functional reference and dev as implementation target.

## Checklist

- [ ] Confirm authorization, prerequisite evidence, required references, dev branch and preservation of maintainer changes.
- [ ] Inventory public routes, pages, content, forms, login/access requirements and enrollment steps from main; map to current Starter Kit content and approved workflows.
- [ ] Reuse and adapt the supplied Modernize applicant and public theme views in dev after reviewing their corresponding MVC and workflows in main; implement public presentation and registration interactions using canonical models and approved workflow rules. Avoid recreating compatible views or duplicating domain logic in controllers.
- [ ] Preserve required URL compatibility and observable behavior; reuse Starter Kit Page/content mechanisms, not duplicate legacy Page write paths.
- [ ] Review form validation, CSRF, upload/access control, privacy and applicable rate/abuse safeguards; maintain Modernize presentation.
- [ ] Prepare functional/acceptance tests for actual public journeys, validation failures, authorization and responsive behavior.
- [ ] Run focused syntax-only lint, review source/diff, and report actual results and blockers.
- [ ] Provide all ready-to-run relevant tests in one fenced code block; separate configuration, setup, migration, generator and build commands by purpose and wait only for genuine dependencies. Review maintainer results.
- [ ] Confirm acceptance criteria and stop; do not start the next stage.

## Acceptance criteria

- Approved public journeys and route compatibility work with shared workflow and content mechanisms.
- Relevant frontend functional and maintainer browser checks pass.
- No unauthorized changes; existing approved contracts and historical records preserved.

## Boundaries

No new public API, speculative features, legacy data transfer or unapproved redesign. All project/ files remain protected except existing checkbox markers in the active task; request explicit file-specific authorization for any other change. Follow test isolation and maintainer-only runtime execution policy. Codex must not modify rules, plans or prompts, add context to task files, commit or push. Report findings and recommendations in the response only.
