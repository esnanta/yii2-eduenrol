# TODO — WHAT TO IMPLEMENT

**Role: WHAT TO IMPLEMENT.**

This directory contains approved or proposed implementation plans, checklists, progress records, and corresponding execution prompts.

## Naming convention

- `<task-name>.md` — WHAT TO IMPLEMENT: requirements, scope, checklist, acceptance criteria, and progress.
- `<task-name>.prompt.md` — WHAT TO DO NEXT: concise instructions referencing the corresponding plan; use only when delegating work to Codex.

Use lowercase kebab-case for new tasks. Preserve existing filenames and references. Prompt files are optional.

## Workflow

1. ChatGPT inspects the current implementation, compares the relevant legacy behavior, and prepares a proportional plan. Present necessary scope or plan changes for maintainer approval before applying them.
2. Select the executor according to the project instructions: prefer ChatGPT for focused changes, delegate only necessary local or complex implementation to Codex, and reserve generator and runtime operations for the maintainer. A focused correction within an approved task does not require a new plan or prompt.
3. Implement only the approved scope. ChatGPT may maintain approved task documents; Codex may change only existing checkbox markers in the active task and must follow its execution prompt without revising the plan.
4. Review the resulting diff, update checklists based on evidence, and report actual verification results and pending checks separately in the response. Do not treat unexecuted checks as passed.
5. Follow the project branch policy: Codex never commits or pushes; ChatGPT may commit directly to `dev` only with explicit maintainer authorization. The maintainer retains runtime verification and integration authority.

The plan is authoritative for task scope and progress. Prompts must reference it rather than duplicate it. Follow [AGENTS.md](../../AGENTS.md) (HOW TO WORK), [project instructions](../../.agents/project.md), [design principles](../../.agents/se_principle.md) (HOW TO DESIGN), and applicable testing instructions. Keep usage documentation in the relevant README; never describe planned features as implemented.
