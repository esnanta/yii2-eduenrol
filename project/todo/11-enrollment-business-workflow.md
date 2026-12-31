# Stage 11: Enrollment Business Workflow

**Role:** WHAT TO IMPLEMENT.

**Authorization:** Planned only. Execution requires explicit maintainer approval after predecessor verification. This document does not authorize protected-file changes, package changes, migrations, or other separately restricted operations.

## Objective and dependencies

Reconstruct actual admission-period and enrollment lifecycle rules from main.

Prerequisite: [preceding stage](10-applicant-related-data.md) completed with required maintainer verification. Follow [project instructions](../../.agents/project.md), [TODO workflow](README.md), [test instructions](../../tests/AGENTS.md), [toolkit guide](../README.md), and applicable [console](../console.md) and [generator](../modules/generator/README.md) references. Use main as read-only functional reference and dev as implementation target.

## Checklist

- [x] Confirm authorization, prerequisite evidence, required references, dev branch and preservation of maintainer changes.
- [x] Analyze legacy event/admission period, counter, registration allocation, status transitions, dates, eligibility and workflow actions; identify actual sources and unresolved decisions.
- [ ] Map event semantics to AdmissionPeriod and existing applicant relations; preserve legacy identifier allocation and concurrency guarantees where applicable.
- [x] Generate approved AdmissionPeriod search and Transaction CRUD using the existing project generator via maintainer previews and commands; integrate Admission Periods under Transactions in the existing Starter Kit backend sidebar with RBAC-based visibility. Implement approved period management and workflow transitions in canonical application-owned models or justified services; use transactions for coupled writes and enforce authorization. Prepare required CRUD and workflow RBAC permission migrations for maintainer review and execution.
- [ ] Integrate required applicant related-data prerequisites and prevent invalid transitions, duplicate allocation, stale updates or cross-period inconsistency.
- [ ] Prepare deterministic workflow tests for valid/invalid transitions, boundary dates, concurrency where claimed and rollback; use synthetic records.
- [x] Run focused syntax-only lint, review source/diff, and report actual results and blockers.
- [x] Provide all ready-to-run relevant tests in one fenced code block; separate configuration, setup, migration, generator and build commands by purpose and wait only for genuine dependencies. Review maintainer results.
- [ ] Confirm acceptance criteria and stop; do not start the next stage.

## Acceptance criteria

- Approved legacy admission workflow and allocation semantics are preserved without inferred rules.
- AdmissionPeriod Transaction CRUD, Transactions sidebar navigation and required RBAC migrations are verified by the maintainer; relevant workflow, consistency, authorization and failure-mode checks pass.
- No unauthorized changes; existing approved contracts and historical records preserved.

## Boundaries

No public UI redesign, speculative workflow, real applicant data or unapproved schema/persistence changes. All project/ files remain protected except existing checkbox markers in the active task; request explicit file-specific authorization for any other change. Follow test isolation and maintainer-only runtime execution policy. Codex must not modify rules, plans or prompts, add context to task files, commit or push. Report findings and recommendations in the response only.
