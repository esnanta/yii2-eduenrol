# Yii2 EduEnrol — Project Instructions

**Role: PROJECT-SPECIFIC DEVELOPMENT RULES.**

## 1. Required References

Before starting any project task, read and follow:

- [AGENTS.md](../AGENTS.md) — HOW TO WORK.
- [Software Engineering Principles](se_principle.md) — HOW TO DESIGN.
- [Testing Principles](testing_principles.md) — HOW TO TEST.
- [TODO README](../project/todo/README.md) — WHAT TO IMPLEMENT.

These project-specific instructions complement the upstream starter-kit instructions. Do not duplicate or unnecessarily modify upstream instructions. If a required reference is missing, report it to the maintainer rather than inventing its contents or creating a task.

### Instruction Ownership and Responsibilities

The maintainer owns project rules, technical decisions, task scope and authorization. ChatGPT is the primary technical reviewer, planner and implementation agent for focused changes that can be safely inspected and verified with its available tools. Codex is a selective execution-only agent for changes requiring local repository tooling or more extensive implementation. The maintainer retains runtime and operational responsibilities under Section 14.

ChatGPT may prepare and revise governance, plans, prompts and checklists with maintainer approval, and implement approved source and documentation changes directly on `dev` under Section 4. Codex must not author or revise governance or plans.

Treat `/project/` as protected reusable infrastructure. Except for existing checkbox markers in the active task under `/project/todo/`, any change within `/project/` requires explicit maintainer authorization identifying the affected file and scope. An approved task does not implicitly authorize changes to protected files. Follow [the toolkit installation and deployment guide](../project/README.md) and [console commands](../project/console.md); use the managed console hooks rather than duplicating integration.

For Codex only:

- Treat AGENTS.md, .agents/ instructions, project/todo/README.md, execution prompts, completed tasks, historical findings and all approved task requirements as read-only. Do not create, delete, rename, rewrite or restore these documents from an older revision.
- In the active task document, the only permitted edits are existing checkbox markers: `[ ]` to `[x]`, or `[x]` to `[ ]` when evidence invalidates completion. Preserve every other character, checklist item, section, instruction, scope, decision and acceptance criterion. Do not add context, findings, logs, summaries, recommendations, new checklist items or status prose.
- Report implementation results, actual lint results, maintainer-reported test results, blockers, discrepancies and recommendations concisely in the response to the maintainer only. Never append them to task documents or create separate note files. Recommendations are not authorization; do not implement scope changes until the maintainer provides a revised approved plan.
- Permanent usage documentation may be updated only when expressly required by the approved task and only to describe implemented behavior. Never use it to change policy or record task notes.
- Read the active task and required references once per execution; inspect only source relevant to the approved change, including the corresponding implementation in `main` where applicable. Reuse verified findings and maintainer decisions. Use focused searches and diffs; avoid repository-wide inventories, repeated reads, speculative analysis and verbose reports. If instructions conflict or a prerequisite is missing, stop the affected work and report the conflict.
- Before handoff, inspect the documentation diff against the task-start working tree, preserving pre-existing maintainer changes. For the active task, verify that only checkbox markers changed. Correct any unauthorized edits made by Codex before reporting completion. Do not commit or push.

## 2. Project Foundation

Yii2 EduEnrol is based on Yii2 Starter Kit.

- Upstream: https://github.com/esnanta/yii2-starter-kit
- Project: https://github.com/esnanta/yii2-eduenrol
- Standardization reference: https://github.com/esnanta/yii2-news

The maintainer establishes a clean Yii2 Starter Kit baseline in `dev` before project-specific implementation begins. Record the upstream revision and the legacy reference revision. Follow the technology stack of the selected starter-kit baseline, including PHP 8.4 where applicable.

Preserve the upstream starter kit whenever possible. Reuse existing files, native Yii2 and PHP features, and existing extension mechanisms first. Make the smallest necessary change in application-owned files. Create files only when an approved requirement cannot reasonably be met by existing files or generator output; explain the necessity briefly. Do not create parallel structures, replacement implementations, wrappers or helpers merely for convenience.

Keep `/AGENTS.md` and the upstream software engineering and testing principles unchanged. Document unavoidable starter-kit modifications under `/docs/project/`.

Yii2 News is a reference for engineering conventions, generator implementation, migration organization, and development workflow, not a source of EduEnrol business requirements. Adapt its implementation selectively.

## 3. Primary Objective

The primary objective is to reorganize the existing Yii2 EduEnrol application using Yii2 Starter Kit as its foundation. This is incremental structural refactoring with approved technical changes, not a redesign of the application.

The existing Yii2 EduEnrol implementation in `main` is the authoritative reference for:

- Domain data relationships and the business meaning of the schema, subject to the authoritative SQL reference in Section 5.
- Business rules, validation, scenarios, and status transitions.
- Application workflows and existing features.
- Authentication and authorization requirements from a business perspective.
- Backend and frontend functionality and user-facing behavior.
- Existing public URLs and API contracts, where applicable.
- Existing frontend Modernize Bootstrap 5 visual presentation and layouts, using the maintainer-supplied theme in `dev` as the presentation baseline.

The completed implementation in `dev` must preserve functional equivalence with `main`, except for explicitly approved changes. Intermediate stages may be incomplete; record outstanding functionality and do not claim equivalence prematurely.

Changes may include file organization, namespaces, inheritance, generated MVC structure, technical database naming, removal of obsolete dependencies, and integration with starter-kit mechanisms.

Do not change business requirements, introduce unrelated features, or redesign existing workflows. Prefer the smallest changes necessary to achieve a maintainable and upgrade-friendly codebase.

## 4. Branch Policy

All implementation changes, including code, migrations, configuration, tests, and documentation, must be made exclusively on `dev`.

- Use `main` as the read-only reference for existing Yii2 EduEnrol functionality.
- Use `dev` as the starter-kit integration and development branch.
- The maintainer commits the clean starter-kit baseline before incremental implementation begins.
- Port functionality selectively from `main` to `dev`; do not blindly merge or copy legacy implementations.
- Preserve unrelated working-tree changes.
- Do not modify `main`.
- Codex must not commit or push. ChatGPT may commit approved changes directly to remote `dev` only when the maintainer explicitly authorizes remote changes. Check the current branch head and affected files, preserve concurrent changes, and use a non-forced update. Report the resulting commit and verification status. All other commits, pushes and merges belong to the maintainer.

Verify the working branch before modifying files. Avoid repetitive or unnecessary Git verification procedures. Integration into `main` requires explicit maintainer approval.

## 5. Database Compatibility and Migrations

The maintainer-designated [`sql/zttrhcuc_psb.sql`](../sql/zttrhcuc_psb.sql) in `dev` is the authoritative reference for the legacy domain database schema. Use its DDL as the baseline for table and column mappings; use legacy `main` models, SQL dumps and scripts as supporting evidence for business semantics, relationships and historical differences. Report discrepancies rather than silently replacing the designated schema reference. Treat the dump as read-only source material; do not import or execute it. The target schema remains subject to approved technical changes and maintainer approval. Preserve domain semantics and functional compatibility rather than requiring physical schema identity where approved technical changes apply.

### Database Table Prefix

Use `DB_TABLE_PREFIX` as the global table prefix through the native Yii2 database connection configuration. All project and starter-kit tables must follow the configured prefix; preserve their logical table names, including authentication, RBAC, content, migration and storage tables. This supersedes the earlier explicit project-only `t_` convention.

- Use Yii2 `{{%table_name}}` notation in migrations, models, FK endpoints, seed operations, RBAC and migration-ledger configuration wherever prefix expansion is supported. Do not hardcode physical prefixes such as `t_` or `tx_` in reusable database code.
- Resolve physical table names through the configured Yii2 connection/schema when inspecting metadata, raw SQL, generator discovery or verification scripts. Ensure explicit constraint/index names and metadata comparisons are compatible with the configured naming strategy.
- Support both empty and non-empty prefixes. For example, with `DB_TABLE_PREFIX=t_`, logical `{{%user}}` and `{{%applicant}}` resolve to `t_user` and `t_applicant`; with an empty prefix they resolve to `user` and `applicant`.
- Do not reject a valid non-empty prefix. Preserve migration class identities and keep DB and RBAC migration histories consistent with their configured table names.
- Review starter-kit prefix support before modifying upstream files. Any necessary compatibility correction must be minimal, documented and approved; do not create duplicate core tables or change business semantics.
- Changing the prefix does not rename or transfer existing physical tables. Fresh-install verification must use an isolated empty database; any existing-schema rename or transfer requires a separate approved task.

Preserve, except where explicitly approved:

- Domain tables, columns, names, types, lengths, nullability, and defaults.
- Primary keys, foreign keys, indexes, and constraints.
- Existing records, valid historical values, and data relationships.
- Status values and their meanings, and timestamp semantics.
- Migration identities and history where retained migrations or legacy upgrades apply.

The approved removal of Dektrium and adoption of starter-kit authentication and RBAC may require technical changes to user-related tables and references. Preserve the associated domain relationships and access requirements. Do not assume that a legacy user identifier can be reused without checking its mapping.

Preserve the original starter-kit migrations. Organize project-specific migrations under:

- `common/migrations/project/db/`
- `common/migrations/project/rbac/`
- `common/migrations/project/seed/`
- `common/migrations/project/dummy/`

Keep schema, RBAC, required seed data, and optional dummy data separate. Use native Yii2 migration APIs and PHP where practical. Preserve dependencies and execution order. Do not replay previously applied migrations or silently rewrite applied migration history.

Analyze legacy migrations before deciding which can be retained and which require an approved replacement or compatibility migration. A fresh installation must produce the approved target schema without requiring a legacy database.

The requirement and strategy for upgrading existing installations or transferring production data must be evaluated and approved separately. Do not assume legacy data can be discarded, overwrite production data, or perform destructive transformations. If legacy upgrades are required, use an approved, data-preserving migration strategy and verify convergence with the fresh-install target schema.

If further schema or persistence changes appear necessary, identify the incompatibility, explain the alternatives and impact, and obtain explicit maintainer approval before implementation.

## 6. Models and Generator

Use the project generator provided by:

`project/modules/generator/`

Use the Yii2 News generator as the standardization reference. Prefer adapting existing capabilities over creating a separate generator architecture. Keep project-specific configuration separate from upstream implementation whenever practical.

Use the approved EduEnrol database schema as the source of truth for model generation.

- Generate schema-owned Base Models from the database.
- Preserve application-specific validation, behaviors, relations, query scopes, constants, scenarios, and business logic in application-owned models.
- Use the project generator for missing MVC foundations (Models, Search Models, Controllers and Views). Do not handwrite or regenerate existing foundations unnecessarily. Provide exact generator commands for maintainer execution, including required previews; inspect the returned output before dependent customization.
- Reuse the master-data CRUD, transaction CRUD, and search generation conventions from Yii2 News, using Starter Kit Bootstrap 4 for backend views and Modernize Bootstrap 5 for frontend views where applicable.
- For specialized workflows, generate the applicable foundation first, then implement business-specific behavior in application-owned files. If existing generator capabilities cannot support the required foundation, report the limitation and agree on an extension before bypassing generation.
- Do not manually modify generated Base Models or overwrite application-owned files during routine regeneration.
- Support dry-run and preserve existing files by default. Review generated changes before integration.

Use the starter-kit persistence foundation for audit, UUID, optimistic locking, and soft deletion where compatible with the approved database and application behavior.

If the existing database does not satisfy a generator requirement:

1. Identify the exact incompatibility.
2. Review generator configuration and persistence implementation.
3. Evaluate compatibility with existing business behavior.
4. Report the alternatives and implications.
5. Obtain maintainer approval before changing the database or persistence contract.

Do not automatically modify the database or weaken the generator persistence contract. Do not put EduEnrol-specific business rules into general-purpose generator templates.

## 7. Native Yii2 Implementation

Follow Yii2 MVC conventions, DRY, KISS, and YAGNI. Prefer native Yii2 and PHP features and existing starter-kit implementations.

Dektrium User and Dektrium RBAC must not be carried into the new implementation, including `esnanta/dektrium-user`, `esnanta/dektrium-rbac`, and `dektrium` user or RBAC namespaces. Use starter-kit authentication, user management, and native Yii2 RBAC instead. Do not introduce legacy Dektrium wrappers or compatibility controllers.

Preserve business-specific access requirements, role and permission semantics, and the relationship between user accounts and applicant records. Distinguish account registration from enrollment or applicant registration according to the existing application.

Do not use legacy Mootensai persistence implementations, including:

- `mootensai\behaviors\UUIDBehavior`
- `mootensai\relation\RelationTrait`
- `mootensai\components\OptimisticLockValidator`

Replace legacy implementations with native Yii2 features and starter-kit persistence where compatible. Review validation, relationships, audit behavior, optimistic locking, soft deletion, and related-record persistence before replacing legacy code.

Use the project generator instead of Mootensai Enhanced Gii or Kartik Gii. Do not blindly import legacy Composer or npm dependencies. Evaluate each dependency against actual business and technical requirements, and follow upstream approval rules before adding, removing, or upgrading packages.

Do not introduce unnecessary dependencies, architectural layers, or abstractions. Do not rewrite working business logic merely to satisfy an architectural pattern.

## 8. MVC Structure

Preserve Yii2 MVC conventions. Keep canonical shared domain models under `common/models/` and schema-owned generated models under the generator-defined base-model namespace. Keep application-owned models separate from generated models.

Place project-specific backend MVC implementations under:

- `backend/controllers/`
- `backend/models/`
- `backend/models/search/`
- `backend/views/`

Place frontend MVC implementations under the corresponding `frontend/` directories. Keep the project generator under `project/modules/generator/`, not the domain MVC implementation.

Preserve original starter-kit modules wherever possible. Disable incompatible or unnecessary access paths rather than deleting original modules solely because the project does not use them.

Before relocating, generating, or implementing MVC for each resource, inspect the relevant existing models, search models, controllers, views, routes, validation, permissions and workflows in read-only `main`, then compare the available implementation in `dev`. Reuse compatible code and adapt it to the approved schema, generator and Starter Kit conventions rather than recreating existing behavior. Recommend improvements with their rationale and impact in the response; obtain approval before changing business behavior or expanding scope.

When relocating or implementing MVC files:

- Preserve controller actions, workflows, validation, scenarios, and business rules.
- Preserve search filters, sorting, forms, and input handling.
- Preserve existing functionality, access requirements, and persistence behavior.
- Update namespaces, imports, routes, and references as required.
- Review navigation, routing, RBAC, and direct access permissions.
- Prevent incompatible or duplicate write paths to the same database tables.

Use services or shared components only when justified by existing business responsibilities. Do not introduce a new workflow merely because MVC files have been relocated or generated.

## 9. Theme and Frontend Compatibility

Preserve the original Starter Kit backend, including AdminLTE, Bootstrap 4, layouts, assets, widgets and controller behavior. Integrate Modernize Bootstrap 5 exclusively into the frontend. Use `frontend/web/themes/modernize/` as the canonical and exclusive Modernize directory, including its existing `views/` and `assets/`. Adapt existing layouts and partials in place. Do not create `frontend/themes/`, relocate theme PHP views outside the supplied directory, or duplicate theme files. If a security or compatibility issue requires a different location, report it and obtain maintainer approval first. Use `main` as the functional reference, not as a reason to overwrite the supplied theme.

Use native Yii2 theme management, including `yii\base\Theme`, `pathMap`, `basePath`, `baseUrl`, layouts, and `yii\web\AssetBundle`.

Keep application and CRUD views in their normal MVC directories. Keep theme-specific layouts, navigation, headers, footers, presentation assets, and necessary view overrides in the theme structure. Preserve the supplied legacy applicant theme views as presentation references until their approved functional stages; adapt them as needed without duplicating canonical MVC or activating incomplete workflows. Do not move all business views into the theme or place business logic, persistence writes, redirects or authorization enforcement in layouts or asset bundles.

Preserve upstream Starter Kit controllers when integrating or changing themes. Use native Yii2 theme configuration, layout mapping, view overrides, widgets, and asset bundles to implement presentation changes. Any modification to upstream controller logic must be justified by a functional requirement and explicitly approved by the maintainer.

Establish frontend Bootstrap 5 compatibility while retaining backend Bootstrap 4. Prefer the existing frontend `frontend/assets/B5AdminModernizeAsset.php` for Modernize; review its paths, dependencies and overlap with existing bundle configuration before consolidating assets. Keep Bootstrap and widget overrides application-local; do not introduce another Modernize bundle. Review ActiveForm, GridView, pagination, navigation, modal, and third-party widget compatibility. Prevent incompatible or duplicate Bootstrap CSS and JavaScript from loading on the same page. Do not globally replace starter-kit assets without evaluating the impact and obtaining required approval.

Preserve existing visual presentation, layouts, navigation, public functionality, enrollment forms, and application workflows. Remove obsolete Dektrium-specific view mappings and adapt authentication views to the starter kit without reintroducing Dektrium.

Preserve existing public URLs and API contracts where applicable. Do not introduce new API features or redesign the interface without maintainer approval. Report unavoidable compatibility changes before implementation.

## 10. Starter Kit Preservation

Keep original starter-kit files and implementations as close to upstream as reasonably possible. Prefer, in order:

1. Existing starter-kit implementations.
2. Native Yii2 configuration and extension mechanisms.
3. Project-specific additions.
4. Minimal modifications to original starter-kit files.

Do not replace an entire starter-kit file or module when a smaller integration change is sufficient. Preserve original files in their original locations wherever practical.

The presence of an original starter-kit implementation does not require enabling it when its behavior is incompatible with EduEnrol. Review access paths and configuration to prevent incompatible upstream implementations from interfering with project functionality.

Document unavoidable upstream modifications in `docs/project/starter-kit-overrides.md`, including the affected files, reasons, and relevant upgrade implications.

The project must remain reasonably easy to update when a new starter-kit version becomes available.

## 11. Console Integration

Reuse existing starter-kit console commands wherever practical. Port legacy EduEnrol console functionality selectively.

Integrate the project generator and project migrations using the established directories, dependencies, and execution order. Preserve required application setup and maintenance behavior. Keep optional dummy data separate from normal installation.

Do not introduce unnecessary console commands or duplicate existing functionality. Ensure console integration does not introduce unapproved database changes.

Use `project/console.md` as the authoritative toolkit console reference. Document application-specific behavior separately only when necessary and expressly approved.

## 12. Project Documentation

Maintain concise project-specific documentation under `/docs/project/`. Prioritize:

- Starter-kit modifications.
- Important project-specific configuration.
- Essential maintenance and upgrade procedures.

Use `project/README.md` for installation, deployment and updates, and `project/console.md` for toolkit console commands. Do not duplicate existing starter-kit or toolkit documentation. Do not create unnecessary documentation files or empty placeholders.

Maintain the project README to reflect the current implementation while preserving relevant upstream guidance. Document implemented behavior only.

### Task Documentation

The maintainer controls implementation plans and their context under `/project/todo/`. ChatGPT may maintain approved plans, prompts and evidence-based checklists on the maintainer's behalf. Codex follows the documentation restrictions in Section 1. Report findings, results, outstanding issues and recommendations in the response; do not create separate task reports.

Do not create task-related notes, analysis reports, progress reports or temporary implementation documentation under `/docs/` or elsewhere. Create or update permanent application documentation under `/docs/` only when explicitly included in the approved task scope; document implemented behavior only.

## 13. Implementation Workflow

Follow `/project/todo/README.md`. The maintainer approves scope before implementation. Non-trivial work requires an approved implementation plan; a focused correction within an existing approved task does not require a new plan.

### Executor Selection

- Prefer ChatGPT for branch comparison, legacy analysis, planning, documentation, focused code/configuration/view changes, and focused test authoring when the necessary context and verification tools are available.
- Delegate to Codex only when local tooling, broad dependency inspection or complex multi-file implementation makes direct ChatGPT execution unsuitable. Provide a concise prompt referencing the approved task, relevant verified findings and unresolved work; do not ask Codex to repeat completed analysis or implementation.
- Assign generator, bulk mechanical and runtime operations to the maintainer as specified in Section 14. Do not manually reproduce generated output.
- Select the executor per coherent work item, avoid overlapping edits, and review the resulting diff before handoff. If direct execution is blocked, report the limitation and delegate only the remaining work.

### Task-driven Development

The sole task management directory is `/project/todo/`.

- Non-trivial development requires an explicitly approved implementation plan in this directory; focused corrections may use the existing approved scope.
- The roadmap is informational and does not authorize implementation of subsequent stages. README files, findings, and execution prompts are not independent implementation tasks.
- Work only on the currently authorized task and its approved scope. If no approved task is available, stop and report the current project status. If the intended task is ambiguous, request maintainer direction.
- Do not automatically create, start, or continue subsequent tasks. After completing the current task, update existing checkbox markers based on evidence, report outstanding decisions and verification requirements in the response, and wait for further maintainer instructions.
- Do not expand the approved scope or implement unrelated improvements without maintainer approval.

Use `main` as the functional reference and the starter-kit baseline in `dev` as the implementation foundation. Begin with a general legacy inventory, then analyze business rules in detail for each approved implementation stage.

The initial roadmap is:

| Stage | Scope |
| --- | --- |
| 00 | Starter Kit Baseline (maintainer) |
| 01 | Project Instructions and Legacy Inventory |
| 02 | Database Analysis and Migration Plan |
| 03 | Database Migration |
| 04 | Project Generator Integration |
| 04.1 | Project Standardization Alignment |
| 05 | Model Generation |
| 06 | Frontend Modernize Theme and Bootstrap 5 Integration |
| 07 | User and RBAC Integration |
| 08 | Master Data Implementation |
| 09 | Applicant Management |
| 10 | Applicant Related Data |
| 11 | Enrollment Business Workflow |
| 12 | Frontend Integration |
| 13 | Supporting Features |
| 14 | Functional Verification |
| 15 | Installation and Release Verification |

This roadmap is provisional and maintained by the maintainer. Codex may recommend refinements to stage boundaries or dependencies in its response, but must not create or edit stage plans or execution prompts.

For each functional group:

1. Analyze relevant legacy models, controllers, views, migrations, configuration, and workflows in `main`.
2. Identify business rules, relationships, validation, status transitions, authorization, and observable behavior.
3. Review compatibility with the approved target schema and starter-kit mechanisms.
4. Generate the required MVC foundation in `dev`.
5. Implement the existing business rules in application-owned code.
6. Provide relevant verification commands for the existing approved acceptance criteria.
7. Review the reported results before treating the stage as verified.

Analyze master data, applicants, related applicant records, enrollment workflows, and supporting features according to the actual legacy implementation. Do not infer business rules merely from model names.

Create execution prompts only for work delegated to Codex. Keep them concise and focused on the corresponding implementation plan. Do not repeat general project instructions in every prompt. Avoid unnecessary verification steps, redundant approval requests, and repetitive reports.

Do not expand approved scope without maintainer approval. Report unrelated improvement opportunities rather than implementing them automatically.

## 14. Execution and Verification Policy

### Agent-Executed Operations

ChatGPT and Codex may use available repository and development tools for ordinary source-code development within their assigned scope, including:

- Reading and searching repository files.
- Inspecting Git history and comparing branches.
- Reviewing source-code differences.
- Creating and editing implementation scripts, test scripts, fixtures and relevant test configuration within the approved task scope.
- Performing necessary read-only repository checks.
- Running focused syntax-only lint on created or modified source files and test scripts, such as `php -l` for PHP files. Do not use lint commands that indirectly execute tests, initialize the application, perform migrations or trigger other restricted runtime operations.

Resolve detected syntax errors before reporting implementation completion. Report actual lint results separately from runtime verification results in the response; a successful lint does not establish functional correctness. If lint cannot be executed, report the blocker without claiming success.

Perform these operations directly when needed. Do not delegate routine source-code inspection or Git verification to the maintainer. Keep repository checks proportional to the task.

### Maintainer-Executed Operations

The maintainer is responsible for bulk generation, large mechanical changes, application commands, all test execution and deployment, as well as Git operations reserved under Section 4. For large or repetitive work, provide the shortest verified command sequence or a concise handoff and wait for the required output. Do not manually reproduce work that existing generators or maintenance commands can perform.

Neither ChatGPT nor Codex may execute the following operations, directly or indirectly:

- Yii console commands.
- Database migrations and SQL operations.
- Model, CRUD, and search generator commands, including dry-run commands.
- Application setup and maintenance commands.
- Manual application tests, Codeception and all other automated tests. Syntax-only lint as permitted above is not test execution.
- Composer or npm installation and build commands.
- Docker, Make, or taskctl commands that execute application operations.
- Application servers, runtime services, or deployment commands.

Reuse existing scripts and tests first; add or modify them only to cover a concrete gap in the approved task. Provide exact commands for maintainer execution according to the command grouping and verification gates below. Use actual commands available in the current implementation. Do not provide unnecessary runtime verification commands for documentation-only or source-analysis tasks.

Keep commands and handoff concise and relevant; report only changed files, actual lint results, pending verification, blockers and actionable recommendations. Do not repeat the task, rules or completed analysis. Explain prerequisites, expected results, and important safety considerations only when necessary. Clearly identify alternative commands that should not both be executed. Do not include routine Git checks or destructive database operations in routine verification scripts.

### Command Grouping and Verification

Group maintainer-executed commands by purpose: one command category, one fenced code block for the relevant commands that are ready to run together.

- Put all relevant tests together in a single fenced code block. Do not split them by suite, script or individual test, or require confirmation between them, unless a genuine execution dependency requires it.
- Group related migration commands together in a separate block. Apply the same rule to setup, installation, generator, maintenance and deployment commands. Do not mix categories or provide unnecessary commands.
- Provide all relevant independent commands for the current verification step. Wait for results only when a subsequent operation depends on them; resolve failures before dependent operations.
- Do not provide application migration commands before required tests pass. Where tests need migrated schema, prepare a separate disposable test database and provide the necessary preparation commands separately. Never migrate the application database merely to prepare tests.
- Do not repeat setup or migration commands unnecessarily. Clearly identify alternatives and any real dependencies.
- Syntax-only lint is agent-executed when tooling is available; otherwise report it as pending. Tests and other restricted runtime operations remain maintainer-executed.

### Verification Results

When manual verification is required:

1. Complete the approved source-code implementation and prepare the required test scripts to the extent possible. Run focused syntax-only lint on affected scripts when the necessary tooling is available, resolve detected syntax errors, and perform a proportional read-only source-code and diff review. If lint is unavailable, report it as pending and provide the exact command for maintainer execution. Report actual lint results in the response to the maintainer.
2. Provide all relevant ready-to-run tests in one fenced code block. Group other necessary commands separately by category; identify genuine prerequisites and mutually exclusive alternatives.
3. Wait for the maintainer to report the execution results before providing dependent commands or proceeding with dependent work. Do not start the next task until required verification and explicit maintainer approval are complete.
4. Analyze the reported results and correct implementation issues where necessary.
5. Update only existing checkbox markers based on actual verification evidence; report results in the response.

Do not repeatedly request unrelated checks. Do not mark unexecuted, pending, or blocked tests as successful. Distinguish implementation completion from runtime verification completion.

Verification must prioritize:

- Conformance with the approved target database schema and preservation of domain data relationships.
- Existing business behavior, enrollment rules, and application workflows.
- Authentication and authorization compatibility.
- Model, relationship, and persistence compatibility.
- MVC functionality and generator consistency.
- Frontend Modernize Bootstrap 5 presentation and asset compatibility, and backend Starter Kit Bootstrap 4 preservation.
- Starter-kit preservation.
- Fresh-install compatibility and legacy upgrade compatibility if approved and applicable.

## Core Rule

Preserve the business rules, data relationships, application workflows, and functional behavior of Yii2 EduEnrol. Standardize the database and MVC implementation, replace obsolete dependencies, preserve the frontend Modernize Bootstrap 5 theme and original Bootstrap 4 backend, and minimize modifications to the upstream Yii2 Starter Kit. Implement all changes incrementally.

## Approved Technical Changes

The following project-level decisions are approved:

- Establish Yii2 Starter Kit as the clean baseline on `dev`, retaining `main` as the read-only functional reference.
- Use native Yii2 global `DB_TABLE_PREFIX` for both project-owned and starter-kit tables, preserving logical table names and migration identities except for explicitly approved renames.
- Standardize legacy logical names `event` to `admission_period`, `asset` to `digital_asset`, and `asset_category` to `digital_asset_category` through the approved Stage 04 additive migration. Align their foreign-key columns (`event_id`, `asset_category_id`) with the new names. Preserve existing data, relationships, migration history and business semantics; do not rewrite applied Stage 03 migrations.
- Remove Dektrium User and RBAC from the new implementation and adopt starter-kit authentication and native Yii2 RBAC.
- Standardize MVC generation through `project/modules/generator/`, using Yii2 News as the engineering reference.
- Preserve Modernize Bootstrap 5 exclusively in the frontend using native Yii2 theme mechanisms; retain the original Starter Kit backend with AdminLTE and Bootstrap 4.
- Implement existing business rules incrementally from `main`.
- Use `sql/zttrhcuc_psb.sql` in `dev` as the authoritative legacy schema reference, with the approved technical adaptations described in this document.
- Reuse the starter-kit Content Module instead of porting the overlapping legacy `Page` implementation. Adapt legacy content data to the starter-kit schema, preserving required content, business semantics, and public routes. Use Yii2 News `common/migrations/` as an engineering reference for the database adaptation. Do not introduce a duplicate Page write path; use the existing starter-kit content logical tables with the configured global prefix. Detailed data mappings and migration changes require maintainer approval.

These decisions approve the direction of technical changes, not arbitrary schema transformations, dependency changes, or unrelated workflow redesign. Detailed implementation plans remain subject to the approval workflow.

Persistence normalization, specific legacy user/data mappings, production-data migration requirements, and the precise Bootstrap 5 integration strategy must be evaluated at their respective stages. Additional database or persistence changes require explicit maintainer approval. Where a legacy upgrade path is required, approved technical changes must preserve valid data and business semantics and converge with the approved fresh-install target schema.
