# Stage 08: Master Data Implementation

**Role:** WHAT TO IMPLEMENT.

**Authorization:** Planned only. Execution requires explicit maintainer approval after predecessor verification. This document does not authorize protected-file changes, package changes, migrations, or other separately restricted operations.

## Objective and dependencies

Implement approved master data resources and legacy business behavior on the generated models.

Prerequisite: [preceding stage](07-user-and-rbac-integration.md) completed with required maintainer verification. Follow [project instructions](../../.agents/project.md), [TODO workflow](README.md), [test instructions](../../tests/AGENTS.md), [toolkit guide](../README.md), and applicable [console](../console.md) and [generator](../modules/generator/README.md) references. Use main as read-only functional reference and dev as implementation target.

## Checklist

- [ ] Confirm authorization, prerequisite evidence, required references, dev branch and preservation of maintainer changes.
- [ ] Analyze legacy models, search, controllers, views, routes, validation, usage and permissions for the 13 master tables; distinguish operational CRUD from seed/reference-only resources.
- [ ] Define resource-specific behavior and dependencies from main; obtain approval for unresolved business decisions or generator configuration changes.
- [ ] Use reviewed maintainer search/CRUD previews and generation only for approved resources, in dependency order; preserve generated base and application-owned files.
- [ ] Implement actual validation, filters, labels, relations, forms, navigation, permissions and deletion/reference restrictions in application-owned code; retain seed semantics.
- [ ] Prepare resource tests covering meaningful create/update/delete or restore, filtering, authorization and integrity failures as applicable.
- [ ] Run focused syntax-only lint, review source/diff, and report actual results and blockers.
- [ ] Provide all ready-to-run relevant tests in one fenced code block; separate configuration, setup, migration, generator and build commands by purpose and wait only for genuine dependencies. Review maintainer results.
- [ ] Confirm acceptance criteria and stop; do not start the next stage.

## Acceptance criteria

- Approved master resources work with the original Starter Kit backend layouts, Bootstrap 4 and RBAC; reference-only resources are not exposed unnecessarily. Modernize Bootstrap 5 remains frontend-only.
- Legacy rules and relationships are preserved; relevant tests and maintainer UI checks pass.
- No unauthorized changes; existing approved contracts and historical records preserved.

## Boundaries

No applicant workflows, blanket CRUD, force overwrites or changes to required seed meanings. All project/ files remain protected except existing checkbox markers in the active task; request explicit file-specific authorization for any other change. Follow test isolation and maintainer-only runtime execution policy. Codex must not modify rules, plans or prompts, add context to task files, commit or push. Report findings and recommendations in the response only.
