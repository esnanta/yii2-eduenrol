# Stage 14: Functional Verification

**Role:** WHAT TO IMPLEMENT.

**Authorization:** Planned only. Execution requires explicit maintainer approval after predecessor verification. This document does not authorize protected-file changes, package changes, migrations, or other separately restricted operations.

## Objective and dependencies

Verify integrated application behavior against approved requirements and legacy reference.

Prerequisite: [preceding stage](13-supporting-features.md) completed with required maintainer verification. Follow [project instructions](../../.agents/project.md), [TODO workflow](README.md), [test instructions](../../tests/AGENTS.md), [toolkit guide](../README.md), and applicable [console](../console.md) and [generator](../modules/generator/README.md) references. Use main as read-only functional reference and dev as implementation target.

## Checklist

- [ ] Confirm authorization, prerequisite evidence, required references, dev branch and preservation of maintainer changes.
- [ ] Review acceptance evidence across Stages 03–13 and identify unresolved failures, missing coverage and approved deferrals.
- [ ] Build a risk-based regression matrix for authentication/RBAC, master data, applicants, related records, enrollment, frontend, supporting features and storage.
- [ ] Review test naming, placement, isolation and fixtures under tests/AGENTS.md; preserve existing coverage and add focused missing regression tests.
- [ ] Provide maintainer ready-to-run relevant suites together, with separate prerequisites; review actual results and distinguish environmental failures from assertions.
- [ ] Correct only approved in-scope defects; obtain authorization for broader changes. Verify relevant security, concurrency and legacy route behavior.
- [ ] Run focused syntax-only lint, review source/diff, and report actual results and blockers.
- [ ] Provide all ready-to-run relevant tests in one fenced code block; separate configuration, setup, migration, generator and build commands by purpose and wait only for genuine dependencies. Review maintainer results.
- [ ] Confirm acceptance criteria and stop; do not start the next stage.

## Acceptance criteria

- Required functional and integration checks pass with evidence; no unresolved release-blocking defects.
- Approved deferrals and unverified cases are explicitly reported, not marked passed.
- No unauthorized changes; existing approved contracts and historical records preserved.

## Boundaries

No new features, broad redesign, production data, unapproved dependency or toolkit changes. All project/ files remain protected except existing checkbox markers in the active task; request explicit file-specific authorization for any other change. Follow test isolation and maintainer-only runtime execution policy. Codex must not modify rules, plans or prompts, add context to task files, commit or push. Report findings and recommendations in the response only.
