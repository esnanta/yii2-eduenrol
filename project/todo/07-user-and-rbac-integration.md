# Stage 07: User and RBAC Integration

**Role:** WHAT TO IMPLEMENT.

**Authorization:** Planned only. Execution requires explicit maintainer approval after predecessor verification. This document does not authorize protected-file changes, package changes, migrations, or other separately restricted operations.

## Objective and dependencies

Preserve legacy authentication and authorization semantics using starter-kit User and native Yii2 RBAC.

Prerequisite: [preceding stage](06-modernize-theme-bootstrap-5-integration.md) completed with required maintainer verification. Follow [project instructions](../../.agents/project.md), [TODO workflow](README.md), [test instructions](../../tests/AGENTS.md), [toolkit guide](../README.md), and applicable [console](../console.md) and [generator](../modules/generator/README.md) references. Use main as read-only functional reference and dev as implementation target.

## Checklist

- [x] Confirm authorization, prerequisite evidence, required references, dev branch and preservation of maintainer changes.
- [x] Analyze main account, profile, login/logout, recovery, registration, staff linkage, roles and permission checks; map actual capabilities to existing starter-kit mechanisms.
- [ ] Review core User/profile/token and RBAC schema, existing roles and route access; identify gaps and obtain approval for new permissions/migrations before implementation.
- [x] Implement only approved account and access integrations, preserving core authentication and staff-to-User relation; avoid duplicate user or RBAC models.
- [x] Apply authorization at server-side action and record boundaries; align navigation visibility without treating it as security enforcement.
- [x] Prepare tests for guest, unauthorized and authorized requests, account lifecycle where applicable, and privilege escalation prevention.
- [x] Run focused syntax-only lint, review source/diff, and report actual results and blockers.
- [x] Provide all ready-to-run relevant tests in one fenced code block; separate configuration, setup, migration, generator and build commands by purpose and wait only for genuine dependencies. Review maintainer results.
- [ ] Confirm acceptance criteria and stop; do not start the next stage.

## Acceptance criteria

- Approved role/permission mapping preserves actual legacy access semantics; no duplicate authentication path.
- Relevant authentication, staff relation and authorization checks pass with least privilege.
- No unauthorized changes; existing approved contracts and historical records preserved.

## Boundaries

No production account transfer, invented roles, unapproved grants, unrelated CRUD or schema changes. All project/ files remain protected except existing checkbox markers in the active task; request explicit file-specific authorization for any other change. Follow test isolation and maintainer-only runtime execution policy. Codex must not modify rules, plans or prompts, add context to task files, commit or push. Report findings and recommendations in the response only.
