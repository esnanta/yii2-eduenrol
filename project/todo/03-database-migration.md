# Stage 03: Database migration

**Role:** WHAT TO IMPLEMENT.

**Status:** Approved for implementation and prefix compatibility correction; runtime verification pending. Stage 02 source analysis is complete. This is the only active implementation task.

## Objective and references

Implement the fresh-install EduEnrol database schema using native Yii2 migrations, preserving the starter-kit foundation and the approved domain semantics.

- [Project instructions](../../.agents/project.md) and [TODO workflow](README.md).
- [Completed Stage 02 analysis](02-database-analysis.md) and [schema inventory](02-database-schema-inventory.md).
- [Authoritative legacy DDL](../../sql/zttrhcuc_psb.sql) on dev; main is the read-only functional reference.
- Yii2 News common/migrations/ is the engineering reference, not a source of EduEnrol business data.

Use the Stage 02 inventory for exact columns, types, defaults, keys, collations, indexes and FK actions. Preserve those definitions except for the explicitly approved adaptations below. Report discrepancies or further schema changes for approval rather than guessing.

## Approved scope and decisions

| Decision | Approved direction |
| --- | --- |
| Installation | Fresh installation on a disposable MySQL 8.4 database first; no legacy production transfer. |
| Domain tables | Create the 27 project-owned logical tables listed below using native Yii2 global DB_TABLE_PREFIX. Both project and starter-kit physical names follow the configured prefix. |
| Conditional tables | Retain all six conditional tables with their legacy persistence definitions; do not generate their MVC. |
| Geographic references | Defer the four geographic tables until actual usage is confirmed. Do not change their natural keys. |
| Persistence | Normalize the 20 mutable core tables listed below; preserve the counter and six conditional tables. |
| Audit | UTC DATETIME for normalized audit timestamps; retain business date types and semantics. |
| Counter | Preserve VARCHAR(8) primary key and legacy allocation/persistence definitions. |
| Content and accounts | Reuse original starter-kit tables and migrations. No new duplicate Page, user or RBAC schema. |
| Required seeds | Include reviewed non-personal reference values with preserved keys and meanings; do not invent office/event records or seed real accounts/applicants. |
| Console | Reuse existing project/setup and project/migrate, using generic Project terminology for reusable infrastructure. |
| Optional dummy data | Excluded from Stage 03. |
| Future transfer | Historical data conversion, production transfer and detailed content/account/RBAC data migration are separate tasks. |

### Table mapping

For each entry, map legacy tx_<name> to logical {{%<name>}}. With DB_TABLE_PREFIX=t_, this resolves to t_<name>; with an empty prefix, it resolves to <name>. The designated export has 38 tables: 27 retained project tables and 11 mapped to starter-kit mechanisms.

| Group | Retained names (without prefix) | Count |
| --- | --- | ---: |
| Master | office, employment, staff, course, document, educational_stage, income, occupation, religion, residence, semester, transportation | 12 |
| Enrollment | event, counter | 2 |
| Applicant | applicant, applicant_almamater, applicant_document, applicant_family, applicant_grade | 5 |
| Assets | asset_category, asset | 2 |
| Conditional | applicant_standing, dashblock, import_data, import_attribute, notification, site_link | 6 |
| Total | | 27 |

The first four groups excluding counter (20 tables) are the normalized mutable core tables. The other seven retain the legacy persistence definitions. Do not expand generator eligibility or modify the generator configuration in this stage.

Reuse starter-kit mechanisms for tx_page, tx_user, tx_profile, tx_token, tx_social_account, tx_session, tx_auth_assignment, tx_auth_item, tx_auth_item_child, tx_auth_rule and tx_migration. Preserve original starter-kit logical table names and migration identities; their physical names follow the global prefix. The existing session/token/provider mechanisms need not be physical one-to-one copies. Do not import old migration ledgers or serialized RBAC rules. Do not create duplicate project Page or User tables; t_page and t_user are valid physical names of the existing starter-kit logical tables when DB_TABLE_PREFIX=t_. Retain the existing staff-user physical FK against the mapped starter-kit user table; do not add inferred applicant ownership or audit FKs without approval.

### Persistence adaptations

For the 20 normalized tables, use the existing project persistence contract as documented in Stage 02 and project/modules/generator/config/project-persistance.php:

- Preserve compatible existing id types, PK definitions, domain fields and status values.
- uuid: VARCHAR(36) NOT NULL; do not add a unique UUID index unless separately approved.
- created_at: UTC DATETIME NOT NULL; updated_at and deleted_at: nullable UTC DATETIME.
- created_by, updated_by, deleted_by: nullable, preserving compatible actor ID types.
- verlock: integral NOT NULL DEFAULT 0; is_deleted: compatible integral/boolean NOT NULL DEFAULT 0.
- Preserve business dates, existing FK actions, indexes and collations except for approved endpoint/name changes.
- Do not silently reinterpret legacy sentinel values or deletion semantics; historical backfill is outside this fresh-install task. If exact types, default expressions, or constraints conflict with the approved contract, report the issue and request approval for further changes.
- Preserve counter and conditional-table persistence as defined in the authoritative DDL, including missing fields and legacy key types. Do not weaken the generator validator to accommodate them.

## Implementation sequence and checklist

- [ ] Read required instructions and Stage 02 evidence; verify dev and preserve unrelated changes. Confirm the approved 27-table mapping against the authoritative DDL.
- [ ] Preserve core DB and RBAC migrations and their ledgers. Organize new schema migrations under common/migrations/project/db/ using native Yii2 Migration APIs, prefix-aware logical table names, unique migration identities and dependency-ordered timestamps.
- [ ] Create parent/lookup and master tables first (office before employment/staff, category before asset); create event and counter with actual dependencies respected; create applicant before its related records; retain all six conditional tables, including import_data before import_attribute. Use a separate relation/index migration where useful; do not duplicate indexes or alter FK actions silently.
- [ ] Apply the approved 20-table persistence normalization at creation time. Keep the counter and conditional definitions unchanged except table names and mapped FK endpoints. Document exact deltas against the source inventory.
- [ ] Implement reversible down operations where safe, reversing FK/dependency order; explicitly document MySQL implicit DDL commits and rollback limitations. No destructive reset scripts or legacy SQL imports.
- [ ] Prepare required reference seed migrations under common/migrations/project/seed/. Review course, document classification, educational_stage, employment, income, occupation, religion, residence, semester and transportation against supporting legacy data sources. Include only evidenced required values, stable keys and valid audit/UUID values for normalized tables; report unresolved sets rather than guessing. Seeds must not depend on project RBAC roles because the existing orchestration applies DB/seed before RBAC. Do not seed actual people, accounts, private files, applicants or fictional office/event defaults.
- [ ] Preserve native starter-kit RBAC. Use common/migrations/project/rbac/ only for explicitly approved permissions; defer detailed enrollment permission translation to the appropriate task. Keep dummy/ optional and do not invoke dummy routes.
- [ ] Review console/controllers/ProjectController.php and existing migration configuration. Reuse project/setup and project/migrate. Replace News-specific messages/comments with generic Project/project terminology (e.g. “Apply project migrations”, “Project migration history and RBAC must share the configured MySQL connection”), not EduEnrol-specific branding. Apply the same generic naming to other shared migration-related infrastructure touched by this task where straightforward and reusable. Keep domain-specific rules/data in project-owned migrations; do not introduce extra abstractions or perform a repository-wide rebranding. Preserve confirmation, database checks, migration paths, exit codes and core role validation. Report unrelated News-specific dummy/generator assumptions instead of implementing them.
- [ ] Update relevant permanent console documentation for implemented migration behavior only within this approved scope; avoid claiming deferred commands/features work or duplicating upstream guides. Keep all task notes in this implementation plan, not under `/docs/` or in separate task-note files.
- [ ] Prepare focused schema/seed verification test scripts in the existing test structure. Cover the approved tables, column/key/default definitions, FK endpoints/actions, required seeds, original core tables/ledgers, and repeat migration behavior. Use isolated disposable test data, no production data or secrets. Do not execute verification scripts, tests, SQL, Yii commands, builds or generators. Syntax-only lint of created or modified scripts is permitted.
- [ ] Run focused syntax-only lint on created or modified migration, console and test scripts (e.g. php -l); fix syntax errors and record actual results or blockers. Review source changes and Git diff. Record implementation files, exact schema deltas, deferred issues, lint results and test preparation status in this plan only.
- [ ] Provide exact maintainer-only verification commands in one fenced code block. Wait for reported results; resolve issues within the approved scope and update progress without executing runtime commands.
- [ ] Record maintainer verification evidence and stop. Do not create or start Stage 04 automatically.

## Corrective checklist: global table prefix

The maintainer reported the setup error “Project migrations require an empty DB_TABLE_PREFIX.” The previous empty-prefix requirement is superseded. Correct the current Stage 03 implementation in the local dev working tree, preserving unrelated changes.

- [ ] Review all Stage 03 migrations, seeds, FK endpoints, indexes, raw SQL, migration orchestration, schema verification script (tests/console/verify-project-schema.php if present), and existing core/RBAC configuration for physical-name assumptions.
- [ ] Replace hardcoded project physical table names with Yii2 {{%name}} references wherever supported. Use the configured connection to resolve actual names for metadata and any operations that do not expand placeholders. Check constraint/index names for collisions and correct reference resolution.
- [ ] Remove the guard that rejects a non-empty DB_TABLE_PREFIX in ProjectController or equivalent code. Preserve MySQL, target confirmation, DB/RBAC connection checks, role checks and migration exit handling. Do not change the maintainer's local .env automatically.
- [ ] Verify by source review that starter-kit DB and RBAC migrations, migration history tables, core user/content/storage references and seed paths use the configured prefix consistently. Preserve migration identities; if an upstream compatibility change is needed beyond the approved scope, report it for approval rather than rewriting applied migrations.
- [ ] Adapt the schema verifier to expect all physical names from the actual configured connection, including reused core tables and migration ledgers. Do not mistake prefixed core tables (e.g. t_user, t_page) for duplicate project tables. Prepare verification for t_ and empty prefixes on separate fresh disposable databases; do not switch prefixes on an existing populated database or create rename/drop scripts.
- [ ] Run syntax-only lint on affected PHP files and record results in this plan. Provide actual maintainer-only commands in a single fenced code block, with separate database/prefix prerequisites and expected evidence. Do not execute migration, SQL, generator or test commands.

## Acceptance criteria

- A fresh disposable MySQL 8.4 database can be built through existing project setup/migration commands without importing the legacy dump.
- All 27 approved project logical tables exist with physical names resolved from DB_TABLE_PREFIX; original starter-kit logical names and migration identities are preserved. No duplicate legacy authentication, Page or RBAC tables are created; deferred geography remains outside scope.
- Domain columns, defaults, types, PKs, indexes, FK actions, collation and status semantics match the approved mapping, with the 20-table persistence changes documented and seven compatibility-first definitions preserved.
- Required reference seeds contain reviewed values only. Optional dummy and production data are excluded. Core and project migrations apply in dependency order and a repeat migration has no pending work.
- Fresh-install and repeat migration verification support both non-empty and empty global prefixes on separate disposable databases. Schema verification resolves core and domain table names from the connection; a valid non-empty prefix is not rejected.
- Shared migration infrastructure uses generic Project terminology and remains reusable without introducing unnecessary architecture. Existing target confirmation and safety checks remain intact.
- Verification scripts are prepared, affected scripts are syntax-linted with actual results or blockers recorded, maintainer results are recorded, and deviations are resolved or explicitly blocked. Source completion and successful lint alone are not runtime verification.

## Maintainer verification

Use a new empty disposable development database, with dependencies already installed, environment configured, and DB_TABLE_PREFIX set to the intended global prefix (the maintainer currently uses t_). Verify the target shown by each existing console confirmation before accepting. Keep testing on a separate disposable test database where required. After implementation, Codex must provide one executable command block using the actual available setup/migrate routes and targeted verification scripts it prepared. Existing routes include php console/yii project/setup and php console/yii project/migrate (the latter checks repeat migration behavior). Do not provide invented test routes or destructive operations. Document prerequisites, expected evidence and any mutually exclusive alternatives. The maintainer executes the commands; Codex reviews reported results only.

## Out of scope

Legacy production import/transfer, historical backfill and sentinel conversion, account/content data transfer, detailed project RBAC implementation, geographic tables, generator configuration and generation, MVC/business logic, theme integration, package changes, optional dummy implementation and unrelated News cleanup. Any further schema change requires maintainer approval.

## Progress

- [x] Stage 02 source analysis completed.
- [x] Stage 03 fresh-install scope and generic Project console naming approved by maintainer.
- [ ] Source implementation complete, including global-prefix correction.
- [ ] Focused syntax lint complete; actual results recorded.
- [ ] Verification scripts prepared and command block delivered.
- [ ] Maintainer runtime verification complete.
- [ ] Stage 03 closed after review.

Syntax lint: not performed yet. Runtime verification: not performed. Stage 04: not authorized.
