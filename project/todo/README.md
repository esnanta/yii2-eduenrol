# TODO — WHAT TO IMPLEMENT

**Role: WHAT TO IMPLEMENT.**

This is the sole project task management directory (`/project/todo/`). This directory contains approved or proposed implementation plans, checklists, progress records, and corresponding execution prompts.

## Naming convention

- `<task-name>.md` — WHAT TO IMPLEMENT: requirements, scope, checklist, acceptance criteria, and progress.
- `<task-name>.prompt.md` — WHAT TO DO NEXT: concise instructions referencing the corresponding plan.

Use lowercase kebab-case for new tasks. Preserve existing filenames and references. Prompt files are optional.

## Workflow

1. Identify the currently approved implementation plan in this directory.
2. Stop and report the project status if no approved task is available.
3. Inspect the current implementation and follow the approved plan and its corresponding prompt, if available.
4. Present necessary scope changes or additional tasks for maintainer approval before applying them.
5. Implement focused source-code changes and maintain the required test scripts. Run focused syntax-only lint on affected scripts and resolve syntax errors; do not execute tests or restricted runtime commands.
6. Update the corresponding task document with the checklist, findings, decisions, progress, actual lint results, verification results and outstanding issues. Do not create separate task notes under `/docs/` or elsewhere. Update permanent application documentation under `/docs/` only when explicitly approved in the task scope.
7. When maintainer verification is required, provide its commands in a single fenced code block. Do not execute tests or other restricted runtime commands.
8. Review reported verification results and record outstanding checks separately.
9. Stop after completing the approved task. Wait for further maintainer instructions before starting another task.
10. Do not commit or push any resulting changes.

The approved plan is authoritative for task scope and progress. Roadmaps, findings, README files and prompts are not independent tasks. Follow the [project instructions](../../.agents/project.md) for execution and verification policy. Prompts must reference it rather than duplicate it. Follow [AGENTS.md](../../AGENTS.md) (HOW TO WORK), [design principles](../../.agents/se_principle.md) (HOW TO DESIGN), and applicable testing instructions. Keep usage documentation in the relevant README; never describe planned features as implemented.
