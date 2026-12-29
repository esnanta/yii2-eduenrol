# Execute Stage 02: Database analysis and migration plan

Work exclusively on `dev`. Read and follow [project instructions](../../.agents/project.md) and all required references. Use [the Stage 02 plan](02-database-analysis.md) as the authoritative scope and checklist.

Inspect legacy `main` read-only, the starter-kit foundation in `dev`, and Yii2 News `common/migrations/`. Reconcile schema sources, prepare explicit table and column mappings, and evaluate user references, persistence compatibility, migration order and data preservation.

Reuse the starter-kit Content Module for overlapping legacy Page functionality. Analyze how legacy content data maps to the existing starter-kit schema; do not introduce duplicate Page tables or write paths.

Update the plan with evidence, checklist progress, proposed target schema, unresolved decisions and any necessary maintainer-only verification. Distinguish confirmed findings from assumptions.

Do not create or execute migrations, run SQL or application commands, generate MVC, change application functionality, commit or push. Stop at the Stage 03 approval gate and present the proposed database design and migration strategy to the maintainer.
