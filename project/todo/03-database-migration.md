# Stage 03: Database migration

**Role:** WHAT TO IMPLEMENT.

**Status:** Initial source implementation prepared; global-prefix correction approved and pending. Maintainer runtime verification blocked until the correction is complete. Stage 02 source analysis is complete. This is the only active implementation task.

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
| Domain tables | Create the 27 project-owned logical tables using Yii2 global `DB_TABLE_PREFIX`; both project and starter-kit physical table names follow the configured prefix. |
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

For each entry, map legacy `tx_<name>` to logical `{{%<name>}}`. With `DB_TABLE_PREFIX=t_` this resolves to `t_<name>`; with an empty prefix it resolves to `<name>`. The designated export has 38 tables: 27 retained project tables and 11 mapped to starter-kit mechanisms.

| Group | Retained names (without prefix) | Count |
| --- | --- | ---: |
| Master | office, employment, staff, course, document, educational_stage, income, occupation, religion, residence, semester, transportation | 12 |
| Enrollment | event, counter | 2 |
| Applicant | applicant, applicant_almamater, applicant_document, applicant_family, applicant_grade | 5 |
| Assets | asset_category, asset | 2 |
| Conditional | applicant_standing, dashblock, import_data, import_attribute, notification, site_link | 6 |
| Total | | 27 |

The first four groups excluding counter (20 tables) are the normalized mutable core tables. The other seven retain the legacy persistence definitions. Do not expand generator eligibility or modify the generator configuration in this stage.

Reuse starter-kit mechanisms for tx_page, tx_user, tx_profile, tx_token, tx_social_account, tx_session, tx_auth_assignment, tx_auth_item, tx_auth_item_child, tx_auth_rule and tx_migration. Preserve original starter-kit logical table names and migration identities; physical names follow the configured global prefix. The existing session/token/provider mechanisms need not be physical one-to-one copies. Do not import old migration ledgers or serialized RBAC rules. Do not create duplicate project Page or User implementations; `t_page` and `t_user` are valid physical names of the reused starter-kit tables when the prefix is `t_`. Retain the existing staff-user physical FK against the mapped starter-kit user table; do not add inferred applicant ownership or audit FKs without approval.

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

- [x] Read required instructions and Stage 02 evidence; verify dev and preserve unrelated changes. Confirm the approved 27-table mapping against the authoritative DDL.
- [ ] Preserve core DB and RBAC migrations and their ledgers. Revise the existing project migrations under common/migrations/project/db/ to use prefix-aware logical table names, retaining migration identities and dependency order.
- [x] Create parent/lookup and master tables first (office before employment/staff, category before asset); create event and counter with actual dependencies respected; create applicant before its related records; retain all six conditional tables, including import_data before import_attribute. Use a separate relation/index migration where useful; do not duplicate indexes or alter FK actions silently.
- [x] Apply the approved 20-table persistence normalization at creation time. Keep the counter and conditional definitions unchanged except table names and mapped FK endpoints. Document exact deltas against the source inventory.
- [x] Implement reversible down operations where safe, reversing FK/dependency order; explicitly document MySQL implicit DDL commits and rollback limitations. No destructive reset scripts or legacy SQL imports.
- [x] Prepare required reference seed migrations under common/migrations/project/seed/. Review course, document classification, educational_stage, employment, income, occupation, religion, residence, semester and transportation against supporting legacy data sources. Include only evidenced required values, stable keys and valid audit/UUID values for normalized tables; report unresolved sets rather than guessing. Seeds must not depend on project RBAC roles because the existing orchestration applies DB/seed before RBAC. Do not seed actual people, accounts, private files, applicants or fictional office/event defaults.
- [x] Preserve native starter-kit RBAC. Use common/migrations/project/rbac/ only for explicitly approved permissions; defer detailed enrollment permission translation to the appropriate task. Keep dummy/ optional and do not invoke dummy routes.
- [x] Review console/controllers/ProjectController.php and existing migration configuration. Reuse project/setup and project/migrate. Replace News-specific messages/comments with generic Project/project terminology (e.g. “Apply project migrations”, “Project migration history and RBAC must share the configured MySQL connection”), not EduEnrol-specific branding. Apply the same generic naming to other shared migration-related infrastructure touched by this task where straightforward and reusable. Keep domain-specific rules/data in project-owned migrations; do not introduce extra abstractions or perform a repository-wide rebranding. Preserve confirmation, database checks, migration paths, exit codes and core role validation. Report unrelated News-specific dummy/generator assumptions instead of implementing them.
- [x] Update relevant actual console documentation for implemented migration behavior; avoid claiming deferred commands/features work. Follow project documentation rules and avoid duplicate upstream guides.
- [x] Prepare focused schema/seed verification test scripts in the existing test structure. Cover the approved tables, column/key/default definitions, FK endpoints/actions, required seeds, original core tables/ledgers, and repeat migration behavior. Use isolated disposable test data, no production data or secrets. The maintainer executes runtime verification. The evaluation below includes syntax-only PHP lint as explicitly requested.
- [x] Review source changes and Git diff. Record implementation files, exact schema deltas, deferred issues and test preparation status in this plan only.
- [ ] Provide exact maintainer-only commands for the current verification gate, grouping related tests in one fenced code block and separating setup and migration commands. Wait for reported results before providing dependent commands; resolve issues within the approved scope without executing runtime commands.
- [ ] Record maintainer verification evidence and stop. Do not create or start Stage 04 automatically.

## Acceptance criteria

- A fresh disposable MySQL 8.4 database can be built through existing project setup/migration commands without importing the legacy dump.
- All 27 approved project logical tables exist with physical names resolved from `DB_TABLE_PREFIX`; all original starter-kit logical names and migration identities are preserved. Both empty and nonempty prefixes are supported. No duplicate legacy authentication, Page or RBAC tables are created; deferred geography remains outside scope.
- Domain columns, defaults, types, PKs, indexes, FK actions, collation and status semantics match the approved mapping, with the 20-table persistence changes documented and seven compatibility-first definitions preserved.
- Required reference seeds contain reviewed values only. Optional dummy and production data are excluded. Core and project migrations apply in dependency order and a repeat migration has no pending work.
- Shared migration infrastructure uses generic Project terminology and remains reusable without introducing unnecessary architecture. Existing target confirmation and safety checks remain intact.
- Verification scripts are prepared, maintainer results are recorded, and deviations are resolved or explicitly blocked. Source completion alone is not runtime verification.

## Maintainer verification

The earlier combined setup/migrate/verifier command chain is superseded. After completing and linting the global-prefix correction, prepare the verification gates below. At each gate provide only the actual commands needed now and wait for maintainer results. Do not execute any of these operations yourself.

1. **Test prerequisites:** Inspect the verifier bootstrap and ensure it targets an explicitly configured separate disposable MySQL 8.4 test database, never the application database. Use the intended global prefix (currently t_) and a separate fresh database for the empty-prefix case. Adapt the verifier or test harness to use the test connection safely if necessary. Where schema preparation requires core/project migrations, provide only the required test-database preparation commands in a separate block, with target confirmation and clear isolation instructions. Do not assume the application setup route uses TEST_DB_DSN.
2. **Schema and seed tests:** After test preparation succeeds, provide the relevant test/verifier commands together in one fenced code block. Verify all expected tables, metadata, FK actions, collations, seed IDs and migration histories. Exercise repeat migration behavior on the disposable test database as a distinct migration-test prerequisite or test-harness operation, then verify unchanged schema/history. Keep manual migration commands separate from test commands. Report failures and correct them before any application-database migration.
3. **Application migration:** Only after prerequisite tests pass and the maintainer confirms the intended fresh development target, provide the necessary existing project/setup or project/migrate route separately. Setup already applies the migrations; do not append a redundant migrate command. Preserve the configured DB_TABLE_PREFIX and confirm the target. Never switch prefixes on a populated database.
4. **Post-migration verification:** After the maintainer reports successful application migration, provide only the relevant post-migration checks in their own block, if needed. Record results in this plan. Stage 04 remains unauthorized.

Use actual available commands and scripts, not invented test routes. Do not provide future gate command blocks prematurely. Production data must not be used for verification.

## Implementation review

- `common/migrations/project/db/` orders reference tables, staff/assets/counter, applicants, then support tables. It creates all 27 project tables and retains all 32 physical project FK definitions, redirecting the staff FK to `user.id`. Down operations drop tables in reverse dependency order. MySQL can commit individual DDL statements even if a later statement fails. After a partial failure, retain the error and rehearse the fix against a new disposable database.
- The 20 normalized tables require DATETIME creation and VARCHAR(36) UUID, change existing integral lock and deletion flags to non-null default zero, and add `TINYINT NOT NULL DEFAULT 0` deletion flags where absent. Existing nullable audit fields, FK actions, source collations and business date types remain as defined. The counter and six conditional tables retain their source persistence fields. No UUID uniqueness constraint was added.
- The reference seed contains 68 non-personal rows with stable source IDs, new UUIDs, UTC creation dates and null historical actors. The only evidenced employment row references an operational office, so employment remains empty at setup. The seed is irreversible through migration rollback because its IDs may be referenced by later enrollment records.
- The initial `console/controllers/ProjectController.php` implementation retains confirmation and migration paths with generic project terminology, but its rejection of a nonempty prefix is now a known defect to correct. It preserves the core role checks and separate ledgers. See [project database setup](../../docs/project/console.md). Existing News dummy and generator assumptions remain deferred.
- `tests/console/verify-project-schema.php` is ready for maintainer execution. Source review checked DDL coverage, dependency order, seed scope and whitespace. Runtime results are pending.


## Evaluation and corrections

- Compared all four schema migrations to `sql/zttrhcuc_psb.sql`. The 27 table definitions, 32 foreign keys, original indexes, actions and table options match the approved mapping and 20-table persistence deltas. Each foreign key has a supporting index and points to a table available at creation time. Schema down methods reverse dependency order. The 68 seed rows remain limited to the nine approved catalog sets. Core migrations, legacy transfer, generator configuration and dummy data are outside the diff.
- The screenshot identified an IDE inspection on Yii's magic `driverName` property, which Yii documents with both read and write annotations. The controller and verifier now call `Connection::getDriverName()` directly. At that review, the controller retained generic Project terminology, the connection type guard, target confirmation, the now-obsolete prefix guard and separate migration ledgers. PHP syntax lint passes. The IDE inspection has not been rerun.
- Corrected the verifier to expect the starter-kit `rbac_auth_*` names rather than the unprefixed Yii defaults. It now also checks InnoDB, rejects unexpected secondary indexes, verifies complete contents of both fresh-install ledgers and keeps verifier failures from writing to the configured database log target.
- PHP 8.4.28 syntax lint passed on all seven Stage 03 PHP files: the four schema migrations, the reference seed migration, `console/controllers/ProjectController.php` and `tests/console/verify-project-schema.php`. No application tests, verifier, migrations, SQL or generators were executed during this review.
- The maintainer reported that setup stopped at the prefix guard with `DB_TABLE_PREFIX=t_`. The earlier implementation mixes prefix-aware starter-kit tables and ledgers with hardcoded project table names. The maintainer has explicitly approved native Yii2 global prefix naming for all tables, as documented in `.agents/project.md` and the revised Stage 02 decision. The empty-prefix requirement is superseded; no additional approval is needed for the corrective work listed below. Preserve the local prefix and correct the implementation before rerunning verification.
- The fresh installation, repeat run and schema/seed verifier still require maintainer execution. Employment remains unseeded because the only evidenced row requires an operational office. The global-prefix correction remains an implementation blocker; previous syntax lint and source review do not verify the corrected implementation.

## Approved corrective checklist: global table prefix

- [ ] Review all four project schema migrations, the reference seed, FK endpoints, indexes, raw SQL, ProjectController, schema verifier and core/RBAC/ledger configuration for prefix assumptions.
- [ ] Use native Yii2 `{{%name}}` references wherever supported, including create/drop tables, seeds and FK endpoints. Resolve physical names using the configured connection for metadata and non-expanding APIs. Do not hardcode `t_` or `tx_` in reusable code. Preserve approved schema definitions and migration identities.
- [ ] Remove the nonempty-prefix rejection from ProjectController and any equivalent verifier guard; preserve MySQL, shared connection, database confirmation, core role and exit-code safeguards. Do not change local .env.
- [ ] Ensure core tables and both migration ledgers follow the global prefix; do not create duplicate core tables. Report any additional upstream compatibility changes requiring approval.
- [ ] Update tests/console/verify-project-schema.php to resolve expected domain, core, RBAC and ledger names from the actual connection. Retain existing metadata and seed checks. Confirm no double prefix and no unprefixed duplicates in the expected fresh schema.
- [ ] Update permanent console setup documentation to describe the implemented global-prefix behavior. Keep task notes in this plan only.
- [ ] Run focused syntax-only lint on affected PHP files, resolve errors and record actual results here. Provide maintainer-only commands for the current gate, grouping related tests in one fenced code block and keeping setup and migrations separate. Wait for results before providing dependent commands; do not execute tests, SQL, migrations or generators.
- [ ] Wait for maintainer verification of the intended prefix and separate empty-prefix fresh database. Do not start Stage 04.

## Out of scope

Legacy production import/transfer, historical backfill and sentinel conversion, account/content data transfer, detailed project RBAC implementation, geographic tables, generator configuration and generation, MVC/business logic, theme integration, package changes, optional dummy implementation and unrelated News cleanup. Any further schema change requires maintainer approval.

## Progress

- [x] Stage 02 source analysis completed.
- [x] Stage 03 fresh-install scope and generic Project console naming approved by maintainer.
- [x] Initial source implementation and verifier prepared.
- [x] Initial syntax lint passed on seven PHP files before the global-prefix correction.
- [ ] Global-prefix correction complete; affected scripts linted and results recorded.
- [ ] Updated test scripts and current-gate command block delivered; disposable test preparation and application migration commands remain separate.
- [ ] Maintainer runtime verification complete.
- [ ] Stage 03 closed after review.

Runtime verification: not performed. Stage 04: not authorized.
