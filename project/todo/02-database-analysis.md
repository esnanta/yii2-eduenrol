# Stage 02: Database analysis and migration plan

**Status:** Approved for analysis; migration implementation remains subject to approval.

## Objective

Establish the target database design and migration strategy for EduEnrol on the starter-kit foundation. Use [`sql/zttrhcuc_psb.sql`](../../sql/zttrhcuc_psb.sql) in `dev` as the maintainer-designated authoritative legacy schema reference, legacy `main` as the read-only functional reference, and `dev` as the implementation target. Follow [project instructions](../../.agents/project.md), their required references, and [TODO workflow](README.md).

## Scope

Analyze source files and schema evidence only. Do not create or run migrations, execute SQL, generate MVC, port business logic, change application configuration or dependencies, or integrate themes. No application functionality changes. Runtime operations and commits by Codex remain subject to the repository execution policy.

## Checklist

- [ ] Record current legacy, dev and upstream baseline revisions; distinguish confirmed revisions from unknowns. Review current `composer.json` and `composer.lock` as the dependency reference; note relevant changes without modifying packages.
- [ ] Inspect the DDL in `sql/zttrhcuc_psb.sql` in `dev` as the authoritative legacy schema. Reconcile legacy SQL dumps under `assets/sql/`, `assets/update.sql`, geographic data scripts, authorization scripts, models and configuration as supporting evidence. Record discrepancies, migration history if present, and gaps requiring maintainer evidence. Do not import or execute the dump or substitute another schema source without maintainer approval.
- [ ] Inventory domain tables, columns, types, defaults, nullability, PKs, FKs, indexes, constraints, seed data, status values and timestamp semantics. Cite source paths and distinguish source-defined constraints from inferred relationships.
- [ ] Prepare explicit legacy-to-target table and column mappings, using `t_` for project-owned tables and preserving starter-kit table names. Do not introduce a global table prefix. Classify geographic references, content, storage, authentication and infrastructure separately.
- [ ] Reuse starter-kit Content Module for overlapping legacy Page functionality. Compare legacy Page schema and usage with starter-kit Page/content migrations and models. Specify field, identifier, slug/URL, status, publication, audit and content mappings where applicable; identify unsupported fields, related assets, collisions and preservation requirements. Do not create a parallel Page implementation. Review Yii2 News `common/migrations/`, especially its project schema, relation, seed and persistence changes, as engineering examples only; do not copy News business schema or data.
- [ ] Compare legacy Dektrium user, profile, token, role and permission data with starter-kit user and native RBAC structures. Propose account and applicant ownership mappings, audit/approval references, credential compatibility and unresolved migration decisions. Do not assume IDs are interchangeable.
- [ ] Compare each domain table with the generator and persistence contract in `project/modules/generator/config/` and existing foundation classes. Check PK types, UUID, audit columns, `verlock`, soft deletion, timestamp types, defaults and historical sentinel values. Present alternatives and impact before proposing schema normalization; do not weaken the contract or change schema automatically.
- [ ] Propose dependency-ordered migrations under `common/migrations/project/db/`, `rbac/`, `seed/` and `dummy/`. Preserve starter-kit migrations and migration history. Separate required reference data from optional dummy data. Review existing console setup/migration orchestration without executing it.
- [ ] Evaluate fresh installation versus legacy upgrade/data transfer, including content, accounts, applicant relationships, attachments, identifier collisions, rollback/backup and validation. Do not assume production data can be discarded. Identify required maintainer decisions and safe verification evidence.
- [ ] Record findings, exact source paths, proposed target schema and migration sequence, outstanding decisions and acceptance evidence in this plan or a clearly referenced supporting analysis under this TODO directory.

## Additional evidence carried forward from the original Stage 02 plan

- Verify the local working branch when a checkout is available; preserve unrelated changes. Baseline provenance and upstream revision still require confirmation.
- Include collations, actual DDL versus model-only relations (including ApplicantStanding), and any retained migration identities in the schema inventory. Example: legacy model explicitly names `tx_applicant`; proposed `t_applicant` must be checked against DDL.
- Trace all account references, including `user_id`, `created_by`, `updated_by`, `deleted_by` and `approved_by`; evaluate password hashes, legacy account statuses, role assignments and token/session policy.
- Compare soft-delete and restore behavior with the actual `BaseActiveRecord` and `BaseQuery` implementations. Review `console/controllers/ProjectController.php` for migration orchestration.
- Classify personal data without reproducing records or credentials. Document mapping evidence, ownership, relationships, schema differences, persistence compatibility, decisions and status; note rollback limitations.
- Preliminary evidence: legacy Applicant uses Mootensai and lacks a declared `is_deleted` attribute; starter-kit user/profile/token and RBAC migrations exist; generator configuration contains News resource groups. These are source observations, not verified target schema compatibility.
- Keep all supporting analysis under `project/todo/`. Any necessary metadata verification must use a safe development database, be maintainer-executed and avoid exposing personal data or secrets. Stage 03 runtime verification belongs to a disposable database after approval.

## Acceptance criteria

The inventory uses the designated SQL schema as its authoritative baseline, reconciles supporting sources or explicitly identifies missing evidence; mappings cover every discovered domain table and reused starter-kit table; Content Module reuse and legacy content mapping are documented; user references and persistence incompatibilities have explicit alternatives; migration order and seed separation are defined; fresh-install and any proposed legacy upgrade paths have distinct verification criteria. No unapproved schema or application changes occur.

## Verification and approval gate

Perform read-only repository inspection. If actual database metadata is needed, provide minimal read-only verification instructions for maintainer execution in one fenced code block, with prerequisites and expected evidence. Do not execute tests or runtime commands; no testing commands are required for source-only analysis. Never mark pending checks as passed. Report unresolved decisions and stop for maintainer approval of target schema and migration strategy before Stage 03.

## Progress

- [x] Content Module reuse approved as project direction.
- [x] `sql/zttrhcuc_psb.sql` designated by maintainer as authoritative legacy schema reference (DDL analysis pending).
- [ ] Detailed database analysis.
- [ ] Maintainer approval of target schema, persistence changes and migration/data-transfer strategy.
- Runtime verification: not performed; not required for source-only analysis unless missing evidence warrants maintainer checks.
