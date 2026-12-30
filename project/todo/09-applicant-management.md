# Stage 09: Applicant Management

**Role:** WHAT TO IMPLEMENT.

**Authorization:** Planned only. Execution requires explicit maintainer approval after predecessor verification. This document does not authorize protected-file changes, package changes, migrations, or other separately restricted operations.

## Objective and dependencies

Implement the applicant aggregate's core administrative behavior without duplicating later enrollment workflows.

Prerequisite: [preceding stage](08-master-data-implementation.md) completed with required maintainer verification. Follow [project instructions](../../.agents/project.md), [TODO workflow](README.md), [test instructions](../../tests/AGENTS.md), [toolkit guide](../README.md), and applicable [console](../console.md) and [generator](../modules/generator/README.md) references. Use main as read-only functional reference and dev as implementation target.

## Checklist

- [ ] Confirm authorization, prerequisite evidence, required references, dev branch and preservation of maintainer changes.
- [ ] Analyze main applicant model, controller, search, forms, identifiers, statuses, admission-period relation and permissions; document findings in response and request unresolved decisions.
- [ ] Review generated Applicant and AdmissionPeriod relations, master dependencies and current schema; identify legacy allocation/counter requirements for Stage 11.
- [ ] Generate approved applicant search/CRUD via maintainer previews and commands; implement application-owned validation, filtering, display and access rules from actual legacy behavior.
- [ ] Preserve applicant data privacy, immutable identifiers where required, optimistic locking, audit and reference integrity; defer workflow transitions to Stage 11.
- [ ] Prepare synthetic applicant tests for relevant successful and rejected operations, search, scoped authorization and stale updates.
- [ ] Run focused syntax-only lint, review source/diff, and report actual results and blockers.
- [ ] Provide all ready-to-run relevant tests in one fenced code block; separate configuration, setup, migration, generator and build commands by purpose and wait only for genuine dependencies. Review maintainer results.
- [ ] Confirm acceptance criteria and stop; do not start the next stage.

## Acceptance criteria

- Applicant management preserves approved legacy semantics and relationships without exposing unauthorized records.
- Relevant applicant lifecycle and request tests pass; workflow-dependent features explicitly deferred.
- No unauthorized changes; existing approved contracts and historical records preserved.

## Boundaries

No invented statuses, production applicant data, public registration or broad workflow redesign. All project/ files remain protected except existing checkbox markers in the active task; request explicit file-specific authorization for any other change. Follow test isolation and maintainer-only runtime execution policy. Codex must not modify rules, plans or prompts, add context to task files, commit or push. Report findings and recommendations in the response only.
