# Execute Stage 03: Database migration

Work exclusively on dev. Read and follow [project instructions](../../.agents/project.md) and all required references. Follow [03-database-migration.md](03-database-migration.md) as the authoritative approved scope and checklist.

Review completed Stage 02 analysis and schema inventory. Implement the approved fresh-install migrations from sql/zttrhcuc_psb.sql, using Yii2 News migration conventions selectively. Preserve starter-kit migrations, domain semantics, approved relationships and persistence definitions. Reuse starter-kit authentication, RBAC and Content Module tables. Separate reviewed required seeds from optional dummy data.

Reuse the existing project migration console infrastructure; replace News-specific migration messages with generic Project terminology, not EduEnrol branding. Limit changes to the approved task.

Prepare relevant verification scripts, run focused syntax-only lint on affected scripts, resolve syntax errors, and review source changes. Record findings, progress, lint results and outstanding issues in the corresponding Stage 03 plan only; do not create task notes under /docs/ or elsewhere. Do not execute runtime commands, SQL, migrations, generators or tests. Provide all required maintainer-executed verification commands in a single fenced code block and wait for results.

Do not perform legacy production data transfer, generate models or MVC, change unrelated functionality, commit or push. Stop at the Stage 03 verification gate; do not create or start Stage 04 automatically.
