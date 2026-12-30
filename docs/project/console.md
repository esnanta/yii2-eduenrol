# Project database setup

For a fresh project installation, configure an empty MySQL 8.4 database and the intended global `DB_TABLE_PREFIX` in `.env` (for example, `t_`). The approved naming policy uses the configured prefix for both starter-kit and project tables. The current Stage 03 implementation requires a prefix compatibility correction before this workflow can be verified with a nonempty prefix; see the [active Stage 03 plan](../../project/todo/03-database-migration.md). Do not clear the intended prefix to bypass the guard. After the correction, install application dependencies as needed before running `php console/yii project/setup` from the repository root. Check the database in the confirmation prompt. Changing a prefix does not rename existing tables.

`project/setup` prepares directories, permissions and keys. It applies the starter-kit database migrations, project schema and required reference seeds in the database ledger, then applies native RBAC migrations through the separate RBAC ledger and checks the core roles. `project/migrate` applies those same migrations without repeating file setup. The original `app/setup` route applies starter-kit migrations only.

Required seeds cover course, document classification, education stage, income, occupation, religion, residence, semester and transportation. Employment depends on office configuration. Add operational offices, events and their associated data through the appropriate application workflow when available.

See the [Stage 03 verification instructions](../../project/todo/03-database-migration.md#maintainer-verification) for the fresh-install checks.
