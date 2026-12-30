# Project database setup

For a fresh project installation, configure an empty MySQL 8.4 database and set the intended global `DB_TABLE_PREFIX` in `.env`. Yii applies it to project tables, starter-kit tables and both migration ledgers. With `DB_TABLE_PREFIX=t_`, for example, the applicant and user tables are `t_applicant` and `t_user`. An empty prefix yields `applicant` and `user`.

Install the application dependencies and run `php console/yii project/setup` from the repository root. Check the database in the confirmation prompt. Use a separate empty database to verify a different prefix. Changing the prefix does not rename existing tables.

`project/setup` prepares directories, permissions and keys. It applies the starter-kit database migrations, project schema and required reference seeds in the database ledger, then applies native RBAC migrations through the separate RBAC ledger and checks the core roles. `project/migrate` applies those same migrations without repeating file setup. The original `app/setup` route applies starter-kit migrations only.

Required seeds cover course, document classification, education stage, income, occupation, religion, residence, semester and transportation. Employment depends on office configuration. Add operational offices, events and their associated data through the appropriate application workflow when available.

The schema naming migration renames the admission period and digital asset tables and their foreign-key columns in place. For an existing development schema, back up the database and stop application writes before running `project/migrate`. MySQL commits DDL statements individually. The migration checks the expected schema before applying changes and attempts to undo completed statements if it encounters an error. If recovery fails, restore the pre-migration backup before rerunning.

See the [Stage 03 verification instructions](../../project/todo/03-database-migration.md#maintainer-verification) for the fresh-install checks.
