# Stage 10: Applicant Related Data

**Role:** WHAT TO IMPLEMENT.

**Authorization:** Planned only. Execution requires explicit maintainer approval after predecessor verification. This document does not authorize protected-file changes, package changes, migrations, or other separately restricted operations.

## Objective and dependencies

Implement applicant almamater, document, family and grade behavior with correct ownership and integrity.

Prerequisite: [preceding stage](09-applicant-management.md) completed with required maintainer verification. Follow [project instructions](../../.agents/project.md), [TODO workflow](README.md), [test instructions](../../tests/AGENTS.md), [toolkit guide](../README.md), and applicable [console](../console.md) and [generator](../modules/generator/README.md) references. Use main as read-only functional reference and dev as implementation target.

## Checklist

- [ ] Confirm authorization, prerequisite evidence, required references, dev branch and preservation of maintainer changes.
- [ ] Analyze legacy related-data models, forms, controllers, upload handling, validation and parent/period relationships.
- [ ] Determine actual master-detail interaction, cardinality, required fields and edit restrictions; do not infer business rules from table names.
- [ ] Implement approved related-data models/search/CRUD using the existing generator where applicable, or embedded master-detail forms as justified by main; scope records to the correct applicant and admission period. Integrate contextual navigation within Applicant management; add standalone sidebar entries only if justified by legacy behavior. Prepare any required RBAC permission migration for maintainer review and execution.
- [ ] Reuse existing file storage/upload behavior for documents, with access control, safe validation and cleanup; preserve transactions and rollback when related writes are coupled.
- [ ] Prepare tests for parent ownership, cross-applicant access rejection, validation, file handling and atomicity where applicable.
- [ ] Run focused syntax-only lint, review source/diff, and report actual results and blockers.
- [ ] Provide all ready-to-run relevant tests in one fenced code block; separate configuration, setup, migration, generator and build commands by purpose and wait only for genuine dependencies. Review maintainer results.
- [ ] Confirm acceptance criteria and stop; do not start the next stage.

## Acceptance criteria

- All four related-data areas preserve legacy functionality and cannot be attached to an unauthorized or inconsistent applicant.
- Relevant persistence, authorization, upload and rollback tests pass; contextual navigation and any required RBAC migration are verified by the maintainer.
- No unauthorized changes; existing approved contracts and historical records preserved.

## Boundaries

No production uploads, new storage architecture, workflow transitions or unapproved schema changes. All project/ files remain protected except existing checkbox markers in the active task; request explicit file-specific authorization for any other change. Follow test isolation and maintainer-only runtime execution policy. Codex must not modify rules, plans or prompts, add context to task files, commit or push. Report findings and recommendations in the response only.
