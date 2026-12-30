# TODO: WHAT TO IMPLEMENT

**Role: WHAT TO IMPLEMENT.**

This directory contains approved or proposed implementation plans, checklists, progress records, and corresponding execution prompts.

## Naming convention

- `<task-name>.md`: WHAT TO IMPLEMENT, including requirements, scope, checklist, acceptance criteria, and progress.
- `<task-name>.prompt.md`: WHAT TO DO NEXT, concise instructions referencing the corresponding plan.

Use lowercase kebab-case for new tasks. Preserve existing filenames and references. Prompt files are optional.

## Workflow

1. Inspect the current implementation and prepare a proportional plan.
2. Present necessary plan changes or additions for maintainer approval before applying them.
3. Follow the corresponding prompt, implement focused changes, and update the checklist.
4. Record actual verification results and pending checks separately.
5. Do not commit or push any resulting changes.

The plan is authoritative for task scope and progress. Prompts reference it rather than duplicate it. Follow [project instructions](../../.agents/project.md), [AGENTS.md](../../AGENTS.md), [design principles](../../.agents/se_principle.md), and [testing principles](../../.agents/testing_principles.md). Keep usage documentation in the relevant README; never describe planned features as implemented. The maintainer opens the issue for non-trivial work before implementation.

## Baseline and scope

- Implementation: `dev`, observed remote commit `cdd786981779302d2df10faeac1fb93c495bbcec`.
- Legacy functional reference: `main`, observed remote commit `82197b5124f016a733442ed0c3eb6a5ea6021c` (read-only).
- Upstream: `esnanta/yii2-starter-kit`; exact upstream revision pending confirmation.
- Standardization: `esnanta/yii2-news`, `main` (engineering conventions only).
- Preserve functional equivalence, starter-kit files, and Modernize Bootstrap 5; implement approved technical changes incrementally.
- Local working branch and clean baseline provenance remain unverified. This findings document is recorded in the repository; the maintainer has approved the preparation and authorized Stage 02 analysis.

## Roadmap

| Stage | Scope | Exit gate | Status |
| --- | --- | --- | --- |
| 00 | Starter Kit Baseline | Confirm upstream revision and baseline | Pending confirmation |
| 01 | Project Instructions and Legacy Inventory | Approve initial inventory and roadmap | Completed (preparation approved) |
| 02 | [Database Analysis and Migration Plan](02-database-analysis.md) | Approve schema mapping and persistence decisions | Completed (fresh-install scope approved) |
| 03 | [Database Migration](03-database-migration.md) | Fresh schema verified; upgrade only if approved | Approved for implementation; verification pending |
| 04 | Project Generator Integration | EduEnrol settings and reviewed preview | Pending |
| 05 | Model Generation | Reviewed base models, application models and queries | Pending |
| 06 | Modernize Theme and Bootstrap 5 Integration | Backend/frontend assets and layouts compatible | Pending |
| 07 | User and RBAC Integration | Account lifecycle, role and ownership checks verified | Pending |
| 08 | Master Data Implementation | Generated CRUD and legacy validations verified | Pending |
| 09 | Applicant Management | Backend applicant management verified | Pending |
| 10 | Applicant Related Data | Family, almamater, grades and documents verified | Pending |
| 11 | Enrollment Business Workflow | Registration windows, finalization and applicable transitions verified | Pending |
| 12 | Frontend Integration | Applicant-facing forms, routes and journeys verified | Pending |
| 13 | Supporting Features | Existing reports, printing, assets and content verified | Pending |
| 14 | Functional Verification | Parity and security evidence against main | Pending |
| 15 | Installation and Release Verification | Fresh install, deployment and approved upgrade checks | Pending |

Stages 00–02 are gates for schema work. Resolve user references before migration, persistence contracts before generation, Bootstrap compatibility before extensive CRUD generation, and RBAC before exposing domain CRUD. Prepare further plans only when needed. No stage is verified without evidence.

## Initial findings

- Legacy uses PHP 8.1 platform, Yii ~2.0.48, Dektrium, Mootensai, mixed Bootstrap dependencies, SQL dumps and a global `tx_` prefix. Dev targets PHP 8.4, Yii ^2.0.55 and MySQL 8.4.
- Legacy domain includes Office, Staff, Event, Semester, Course, Counter, EducationalStage, Religion, Residence, Transportation, Employment, Occupation, Income, geographic reference data, Applicant and its Family, Almamater, Grade and Document records, Page and Asset resources. Grouping is provisional, not a statement of business rules.
- Legacy frontend handles applicant biodata, photo, summary, finalization and printing. Backend has permission-controlled applicant administration and a finalization toggle. Detailed rules must be traced in each stage.
- Existing project generator supports dry-run, protected application-owned files, and master/transaction CRUD. Its configured groups still contain News resources. The persistence contract requires audit columns, UUID, verlock and is_deleted; legacy Applicant does not declare is_deleted and uses Mootensai. Do not automatically normalize schema.
- Legacy Modernize paths are `backend/web/themes-modernize` and `frontend/web/themes-modernize`; target paths follow project instructions. Review asset duplication, Dektrium view mappings and actual widget needs.
- Reuse the starter-kit Content Module for overlapping legacy Page functionality; map legacy content to the existing schema using News migrations as engineering examples. Review user mapping, legacy file management and storage, and the unresolved ApplicantStanding relation. Preserve id-ID and Asia/Jakarta semantics. Do not copy hardcoded credentials; maintainer should review rotation if active.
- News `project/todo/README.md` was found and matches the existing conventions. News root `todo/README.md` and `docs/project/` were not found on inspected main; project installation documentation is under `project/README.md`. Do not claim a full file-by-file comparison.

## Subsequent approved decisions and repository observations

- The maintainer designated `sql/zttrhcuc_psb.sql` in `dev` as the authoritative legacy schema reference. Other legacy dumps and models are supporting evidence; the target schema requires separate approval.
- At observed `dev` revision `2179ad530786b68844b94a9df1b4d908802fd455`, Composer replaced SwiftMailer with `yiisoft/yii2-symfonymailer` `^4.0` and `npm-asset/font-awesome` with `npm-asset/fortawesome--fontawesome-free` `^5.15.4`. Runtime compatibility has not been verified.
- The current workflow is governed by [TODO README](README.md) and [project instructions](../../.agents/project.md); the initial workflow above is historical. Only the approved active plan authorizes work.

- The maintainer revised the database naming decision: use native Yii2 global `DB_TABLE_PREFIX` for all tables, not an explicit project-only prefix. This supersedes earlier physical naming examples. Stage 03 must correct the reported non-empty-prefix rejection and verify prefix-aware migration and schema checks. No automatic renaming of an existing database is authorized.

## Next action

Execute the approved [Stage 03 plan](03-database-migration.md) using its [execution prompt](03-database-migration.prompt.md). Stage 02 source analysis is complete. Stage 03 is limited to fresh-install migrations and their verification preparation; legacy data transfer remains separately gated. Use generic Project terminology in reusable infrastructure. The maintainer executes all runtime commands and tests. Stage 04 is not authorized.
