# Stage 02: Database analysis and migration plan

**Role: WHAT TO IMPLEMENT.**

**Status:** Proposed, awaiting maintainer approval. Depends on Stage 00 baseline confirmation and Stage 01 inventory approval. No application changes or runtime verification have been performed.

## Objective

Establish a source-backed target schema preserving EduEnrol domain semantics, compatible with the starter-kit and project generator. Produce a plan for Stage 03, not executable migrations.

## Scope and evidence

Inspect `main` read-only: SQL dumps under `assets/sql/01-main/` and duplicate dumps under `assets/sql/`, `assets/update.sql`, geographic data dumps, auth and role scripts, base/application models, relevant controller persistence and console configuration. Determine dump chronology and reconcile contradictions without importing data. Inspect `dev` core migrations, user/RBAC models, persistence foundation, `project/modules/generator/config/`, and `console/controllers/ProjectController.php`. Review News migration organization and relevant schema/persistence migrations selectively. Do not copy News domain requirements.

## Checklist

- [ ] Verify local dev branch and record upstream and legacy revisions; preserve unrelated changes.
- [ ] Inventory all schema sources and migration identities, distinguish historical from current schema; record provenance and contradictions.
- [ ] Inventory actual domain and infrastructure tables, columns, types, nullability, defaults, PKs, FKs, indexes, constraints, collations, status and timestamp semantics. Reconcile model-only relations (including ApplicantStanding) and actual DDL.
- [ ] Build explicit legacy-to-target table map. Example `tx_applicant` to `t_applicant` is proposed from confirmed model name; validate against DDL. Keep original starter-kit names and no global prefix. Classify geographic data and Page/Document/Asset ownership and collisions.
- [ ] Trace user_id, created_by, updated_by, deleted_by, approved_by and all other account references. Compare identity types, legacy statuses, password hashes, role assignments, token/session policy and applicant ownership; propose a safe mapping or identify missing evidence. Never assume IDs match.
- [ ] Compare every project table with generator and BaseActiveRecord/BaseQuery contract: primary key, audit types/nullability, UUID, verlock, is_deleted and soft-delete/restore semantics. Identify exceptions and alternatives; do not normalize columns or weaken generator without approval.
- [ ] Identify required reference/seed data versus optional dummy data; classify personal data without reproducing records or credentials.
- [ ] Propose ordered migrations under `common/migrations/project/db`, `rbac`, `seed`, `dummy`; preserve core migrations and retained migration identities; specify dependency order, rollback limitations and fresh-install convergence.
- [ ] Evaluate whether a legacy upgrade/data transfer is needed; propose separate approved mapping, reconciliation, backup and rollback strategy if required. No production operations.
- [ ] Document open decisions, evidence paths, candidate target schema, and Stage 03 acceptance criteria; present for approval.

## Required deliverable

Update this plan with findings or a linked detailed analysis under `project/todo/` only when needed. Include tables with legacy physical name, target name, ownership, evidence, relationships, schema differences, persistence compatibility, decision and status. Include a migration sequence and data strategy; separate confirmed facts from proposals.

## Acceptance criteria

- Every identified domain table is mapped or explicitly excluded with evidence and rationale.
- Conflicting schema sources are reconciled or recorded as blockers; field and relation semantics are preserved unless explicitly approved.
- User/account mapping and generator incompatibilities are resolved or explicitly gated before dependent migration work.
- Fresh-install plan is independent of legacy DB; upgrade requirement is an explicit maintainer decision.
- No migration PHP, generated MVC, business logic, package, theme, or runtime changes. No commit or push.

## Verification policy

Agent performs source and Git inspection only. No Yii console, SQL, migrations, generators (including dry run), PHP lint, tests, Composer/npm, Docker/Make/taskctl application operations. If actual database metadata is indispensable, provide a narrowly scoped read-only query for maintainer execution with a safe development database prerequisite; await evidence before marking the item verified. Do not expose data or secrets. Stage 03 verification will use actual project commands only after approval, on a disposable database. Do not execute them in Stage 02.

## Progress

- Initial evidence: legacy Applicant model explicitly names `tx_applicant`, uses Mootensai and audit fields; generator contract expects `is_deleted` and specific PK/audit/UUID constraints. DDL comparison pending.
- Initial evidence: core migration creates `user`, `user_profile` and separate user token/RBAC migrations exist. Identity conversion pending.
- Initial evidence: project migration directories and console integration exist; generator groups contain News resources. No changes proposed to source at this stage.
- Pending decisions: authoritative legacy dump/live schema, upstream revision, legacy data upgrade scope, user ID mapping, persistence normalization, geographic ownership and content/storage collisions.
- Verification: static preliminary inventory only; runtime not run, not claimed successful.
