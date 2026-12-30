# TODO — WHAT TO IMPLEMENT

**Role: WHAT TO IMPLEMENT.**

This directory contains approved or proposed implementation plans, checklists, progress records, and corresponding execution prompts.

## Naming convention

- `<task-name>.md` — WHAT TO IMPLEMENT: requirements, scope, checklist, acceptance criteria, and progress.
- `<task-name>.prompt.md` — WHAT TO DO NEXT: concise instructions referencing the corresponding plan.

Use lowercase kebab-case for new tasks. Preserve existing filenames and references. Prompt files are optional.

## Workflow

1. The maintainer owns plans, prompts, rules and authorization. Codex implements only the explicitly approved active task.
2. Codex may change only existing checkbox markers in the active task document; all other task content, completed tasks, prompts and rules remain read-only.
3. Report findings, recommendations, actual verification results and pending checks in the response only. Do not add context, logs or checklist items. Proposed changes require maintainer approval.
4. Follow the protected `/project/` boundary in the project instructions. An approved task does not implicitly authorize changes to protected files.
5. Do not commit or push any resulting changes.

The plan is authoritative for task scope and progress. Prompts must reference it rather than duplicate it. Follow [AGENTS.md](../../AGENTS.md) (HOW TO WORK), [project instructions](../../.agents/project.md), [design principles](../../.agents/se_principle.md) (HOW TO DESIGN), and [testing principles](../../.agents/testing_principles.md) (HOW TO TEST). Use [installation and deployment](../README.md) and [console commands](../console.md) as the toolkit usage references. Keep usage documentation in the relevant README; never describe planned features as implemented.
