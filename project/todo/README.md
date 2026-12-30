# TODO — WHAT TO IMPLEMENT

**Role: WHAT TO IMPLEMENT.**

This is the sole project task management directory (`/project/todo/`). The maintainer owns implementation plans, checklists, context and execution prompts. Codex is an execution-only agent.

## Naming convention

- `<task-name>.md` — WHAT TO IMPLEMENT: requirements, scope, checklist, acceptance criteria, and progress.
- `<task-name>.prompt.md` — WHAT TO DO NEXT: concise instructions referencing the corresponding plan.

Use lowercase kebab-case for new tasks. Preserve existing filenames and references. Prompt files are optional.

## Codex document permissions

- Treat this README, project rules, prompts, completed tasks, historical findings and the active plan's instructions as read-only.
- The only permitted edit inside the active task document is changing an existing checkbox marker between `[ ]` and `[x]` based on actual evidence. Preserve all other text and formatting. Do not add, remove, reorder or rewrite checklist items.
- Do not add context, implementation notes, reports, lint/test logs, findings, decisions, recommendations or status prose to any task document. Report these concisely in the response to the maintainer instead. Do not create separate task-note files.
- Recommendations do not authorize scope changes. Wait for a revised approved plan when requirements must change.
- Permanent application usage documentation is editable only when explicitly required by the approved task, for implemented behavior; never use it for task notes or policy changes.
- Before handoff, verify that task-document edits contain only checkbox changes and no protected document was modified by Codex. Preserve existing maintainer edits.

## Workflow

1. Identify the currently approved implementation plan in this directory.
2. Stop and report the project status if no approved task is available.
3. Inspect the current implementation and follow the approved plan and its corresponding prompt, if available.
4. Report necessary scope changes or additional tasks as recommendations in the response; do not apply them or edit the plan.
5. Implement focused source-code changes and maintain the required test scripts. Run focused syntax-only lint on affected scripts and resolve syntax errors; do not execute tests or restricted runtime commands.
6. Update only existing checkbox markers in the active task document. Report findings, progress, actual lint results, verification results and outstanding issues in the response. Do not add context or create task notes.
7. Group all relevant ready-to-run test commands in one fenced code block, regardless of suite or script. Group related setup, migration, generator and other commands separately by category. Do not split related tests or request individual confirmation unless a genuine dependency requires it. Do not execute tests or restricted runtime commands.
8. Review reported verification results, resolve in-scope failures and report outstanding checks in the response. Wait for prerequisite tests to pass before providing application migration commands; prepare any required disposable test database separately. Do not provide dependent commands before their prerequisites pass; do not delay independent related tests.
9. Stop after completing the approved task. Wait for further maintainer instructions before starting another task.
10. Do not commit or push any resulting changes.

The approved plan is authoritative for task scope and progress. Roadmaps, findings, README files and prompts are not independent tasks. Follow the [project instructions](../../.agents/project.md) for execution and verification policy. Prompts must reference it rather than duplicate it. Follow [AGENTS.md](../../AGENTS.md) (HOW TO WORK), [design principles](../../.agents/se_principle.md) (HOW TO DESIGN), and applicable testing instructions. Keep usage documentation in the relevant README; never describe planned features as implemented.
