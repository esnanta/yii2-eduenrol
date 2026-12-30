# Stage 04: Project Generator Integration

**Role:** WHAT TO IMPLEMENT.

**Authorization:** Approved by the maintainer. This is the active implementation task. Codex may edit existing checkbox markers only.

## Objective and references

Integrate the existing project generator and shared persistence foundation with the Stage 03 schema, after applying the approved database naming standardization. Prepare verified generator infrastructure for Stage 05; do not generate permanent domain models or MVC in this stage.

- [Project instructions](../../.agents/project.md), [TODO workflow](README.md), and their required references.
- [Stage 03 baseline](03-database-migration.md) and [legacy schema inventory](02-database-schema-inventory.md).
- [Existing generator](../modules/generator/README.md), its config, controller, components and Gii templates under project/modules/generator/.
- Yii2 News is the engineering reference only; main remains the read-only business reference.

## Approved database naming standardization

| Stage 03 logical table | Stage 04 logical table |
| --- | --- |
| event | admission_period |
| asset_category | digital_asset_category |
| asset | digital_asset |

Rename event_id to admission_period_id in applicant, applicant_almamater, applicant_document, applicant_family and applicant_grade. Rename asset_category_id to digital_asset_category_id in digital_asset. Review actual DDL and references for any additional occurrences of these approved FK columns. Other domain columns, such as asset_name, asset_type, asset_group and asset_url, retain their existing names and meanings; do not perform a blanket asset or event text replacement. Existing legacy public routes must be considered for compatibility in the relevant later functional stage.

Use a new dependency-ordered native Yii2 migration under common/migrations/project/db/ after the Stage 03 migrations. Do not change applied migration files, identities, legacy SQL, seed history, or the completed Stage 03 schema record. The new migration must work both after an existing Stage 03 installation and in the complete fresh-install chain.

Preserve all rows, IDs, UUIDs, audit fields, PKs, indexes, column definitions, FK relationships/actions and collation. Align affected FK/index names with the new logical naming where necessary; preserve equivalent constraints. Account for MySQL identifier length, constraint name collisions, implicit DDL commits, and partial-failure recovery. Resolve physical table names through the configured connection and native {{%name}} placeholders; support empty and nonempty DB_TABLE_PREFIX. Never copy data into duplicate tables, drop data, or silently accept partially renamed schemas. Preflight expected source/target tables, columns and dependent constraints before DDL. Provide a safe inverse down migration with equivalent preservation, or report a blocker if safe reversal cannot be implemented. No schema change beyond the approved renames.

Update tests/console/verify-project-schema.php for the final target using explicit legacy-to-target table/column and affected constraint mappings; continue comparing against the authoritative legacy DDL and approved persistence adaptations, preserve the strict metadata/seed/ledger checks, and include the new migration identity. Keep the Stage 03 verifier's separate test database safety. Verify the new migration against both existing Stage 03 data and a fresh installation, with representative synthetic rows and relationships, without real personal data.

## Generator integration

Reuse project/modules/generator/ and existing Gii development dependency; no replacement architecture or package changes. Register the console controller and required @project alias using minimal native Yii2 configuration; check the actual project README integration reference. Keep generator console-only.

Install the existing shared foundation templates in their target namespaces, adapting only as needed for compatibility:
- common/base/BaseActiveRecord.php, BaseQuery.php, BaseController.php
- common/behaviors/AuditBehavior.php, UuidBehavior.php, UploadBehavior.php

Inspect dependencies and actual starter-kit APIs. Preserve UTC audit writes, UUID VARCHAR(36), verlock optimistic locking, soft deletion and default filtering, actor nullability, safe attributes, and existing upload behavior. Do not change starter-kit authentication, core models or persistence schema. Keep project-persistance.php strict; do not weaken schema validation to admit excluded tables. Report any incompatibility outside approved scope.

Retain common\\models\\project (base and query subnamespaces), backend\\models\\search, backend\\controllers and @backend/views. Keep domain configuration separate from reusable generator engine. Preserve User relation mapping to common\\models\\User and resolve FK targets correctly without generating duplicate core models.

### Approved model groups

| Group | Logical tables | Count |
| --- | --- | ---: |
| master | office, employment, staff, course, document, educational_stage, income, occupation, religion, residence, semester, transportation, digital_asset_category | 13 |
| transaction | admission_period, applicant, applicant_almamater, applicant_document, applicant_family, applicant_grade, digital_asset | 7 |

Configure includedTables from these groups as a strict 20-table allowlist; retain exclusions for all starter-kit tables, counter, applicant_standing, dashblock, import_data, import_attribute, notification, site_link, deferred geography and obsolete logical names. Remove News-specific active resource/group configuration. Keep CRUD-specific business rules and permissions for later stages.

Ensure discovery strips only the configured prefix, accepts supported logical/physical table selections without ambiguity, returns stable unprefixed class names (AdmissionPeriod, DigitalAsset, DigitalAssetCategory), and generates prefix-aware tableName declarations for both empty and nonempty prefixes, including when generated under an empty prefix. Preserve schema-derived relations, validation, inheritance and query classes. Test representative renamed FK relations and the existing staff-to-User relation. Verify batch selection and exclusions; do not expand generator eligibility.

Preserve current dry-run semantics, interactive confirmation, path safety, generated schema markers and application-owned file preservation. Force behavior must remain explicit and reviewed; no force writes in this stage. Use temporary fixture paths for file-writing tests only, never permanent domain output. No new business CRUD or RBAC grants.

## Implementation checklist

- [ ] Read required references, confirm dev, and preserve existing working-tree changes.
- [ ] Inspect current Stage 03 schema migrations and all affected FK/column/index references; preserve the historical migration files.
- [ ] Implement the additive, prefix-aware naming migration with preflight, safe reversal and preserved rows/constraints.
- [ ] Adapt the existing schema verifier and prepare migration tests for fresh installation, upgrade from Stage 03, preserved data and relationships, reversal and repeat migration behavior on isolated test databases.
- [ ] Register generator console integration and aliases; confirm existing Gii development dependency.
- [ ] Install and review the six shared persistence foundation files; preserve strict contract and starter-kit compatibility.
- [ ] Configure the exact 13 master and 7 transaction logical tables; remove obsolete News configuration and preserve core exclusions and User relation mapping.
- [ ] Ensure prefix-aware discovery, selection, class naming, rendered tableName declarations and FK relations for both empty and nonempty prefixes.
- [ ] Preserve dry-run, path safety, explicit force behavior and application-owned file protection.
- [ ] Prepare focused generator tests covering allowlist, groups, persistence validation, foundation behavior, prefix compatibility, relation resolution, model rendering and file protection using isolated fixtures.
- [ ] Update existing generator README and project/README.md generator integration section only, and docs/project/console.md only as necessary for implemented rename migration behavior; no unrelated News documentation cleanup.
- [ ] Run syntax-only lint on affected PHP files and report actual results in the response.
- [ ] Review source and documentation diffs; verify that only existing checkbox markers changed in the active plan and protected instructions remain untouched.
- [ ] Provide necessary isolated test database preparation commands separately, if required; wait for actual prerequisites.
- [ ] Provide all relevant ready-to-run tests in one fenced code block, including migration and generator tests; review maintainer results and resolve in-scope defects.
- [ ] After prerequisite tests pass, provide the required application migration command separately; review maintainer migration results.
- [ ] Provide relevant generator preview commands together in a separate block after their schema prerequisites pass; review maintainer results without permanent generation.
- [ ] Confirm acceptance criteria and stop; do not start Stage 05.

## Acceptance criteria

- All 27 project-owned logical tables remain; the three renamed tables replace their Stage 03 names without duplicates or data loss. The six approved FK column renames preserve type, nullability, indexes and references. Core schema and migration history remain intact.
- Fresh install and upgrade converge to the same approved final schema; migration and verifier use configured prefix and do not assume physical t_ names.
- Generator console integration and six foundation classes work with existing Yii2 dependencies and persistence contract.
- Exactly 20 approved logical tables are eligible; excluded and starter-kit tables are not normal generation targets.
- Generated class names, tableName declarations and relations resolve correctly, including the renamed entities and existing User.
- Tests demonstrate audit, UUID, locking and soft deletion compatibility, dry-run no writes and application-owned file preservation.
- Maintainer tests pass, application naming migration succeeds and generator previews pass. No permanent domain MVC is generated.

## Maintainer verification

Use the existing test structure and actual commands, not invented routes. Codex executes only syntax lint. All tests, Yii commands, migrations and generator commands including dry-run are maintainer-executed.

Use a separate disposable MySQL test database with explicit TEST_DB_DSN and safety checks; ensure any migration preparation route really uses that connection. Never use the application database for testing. Test both empty and nonempty prefixes in separately prepared schemas; do not switch prefix on populated schema. Cover the unresolved Stage 03 empty-prefix check in the Stage 04 test chain without editing its historical checklist.

Group all relevant ready-to-run tests in one code block, including migration and generator tests. Test database preparation, application migration and generator previews each belong to their own command category. Wait only for genuine prerequisites; do not request confirmation after each related test. After tests pass, use the existing project/migrate route on the intended application database with confirmation; do not repeat project/setup. Provide generator/base, model-list and model dry-run previews as relevant after their schema prerequisites pass. Do not run actual generation or force overwrites. Report results and recommendations in the response only.

## Out of scope

Other database or column renames, production data transfer, permanent model/search/CRUD generation, domain workflows and validation, theme or Bootstrap 5 integration, RBAC implementation, new packages, unrelated News cleanup, deployment and Stage 05.

## Completion

- [ ] Source implementation complete.
- [ ] Syntax lint complete.
- [ ] Maintainer tests passed for approved migration and generator integration.
- [ ] Maintainer application migration complete.
- [ ] Maintainer generator previews passed.
- [ ] Stage 04 complete after review.

Only existing checkbox markers may be changed by Codex. No added context, logs, recommendations or changes to approved instructions. Report all results in the response to the maintainer.
