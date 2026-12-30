# Stage 13: Supporting Features

**Role:** WHAT TO IMPLEMENT.

**Authorization:** Planned only. Execution requires explicit maintainer approval after predecessor verification. This document does not authorize protected-file changes, package changes, migrations, or other separately restricted operations.

## Objective and dependencies

Implement only evidenced supporting features needed for functional parity.

Prerequisite: [preceding stage](12-frontend-integration.md) completed with required maintainer verification. Follow [project instructions](../../.agents/project.md), [TODO workflow](README.md), [test instructions](../../tests/AGENTS.md), [toolkit guide](../README.md), and applicable [console](../console.md) and [generator](../modules/generator/README.md) references. Use main as read-only functional reference and dev as implementation target.

## Checklist

- [ ] Confirm authorization, prerequisite evidence, required references, dev branch and preservation of maintainer changes.
- [ ] Inventory legacy digital assets, dashboards, notifications, imports, site links, applicant standings and deferred geography; establish actual usage and dependencies.
- [ ] Classify required, redundant, obsolete and deferred features; obtain explicit approval for each conditional resource or geographic scope before implementation.
- [ ] Implement approved digital_asset and digital_asset_category behavior not already covered, using existing storage and authorization mechanisms.
- [ ] Implement other approved supporting features incrementally; preserve compatibility-only tables unless separately authorized; avoid exposing generic CRUD for excluded tables.
- [ ] Prepare focused tests for actual feature behavior, permissions, file/import safety and failure handling as applicable.
- [ ] Run focused syntax-only lint, review source/diff, and report actual results and blockers.
- [ ] Provide all ready-to-run relevant tests in one fenced code block; separate configuration, setup, migration, generator and build commands by purpose and wait only for genuine dependencies. Review maintainer results.
- [ ] Confirm acceptance criteria and stop; do not start the next stage.

## Acceptance criteria

- Every required supporting feature is either verified or explicitly deferred by maintainer; no accidental activation of excluded resources.
- Relevant tests pass and no duplicate Starter Kit functionality is introduced.
- No unauthorized changes; existing approved contracts and historical records preserved.

## Boundaries

No blanket generation for excluded tables, speculative features, real import data or unapproved geographic/schema work. All project/ files remain protected except existing checkbox markers in the active task; request explicit file-specific authorization for any other change. Follow test isolation and maintainer-only runtime execution policy. Codex must not modify rules, plans or prompts, add context to task files, commit or push. Report findings and recommendations in the response only.
