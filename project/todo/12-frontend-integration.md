# Stage 12: Frontend Integration

**Role:** WHAT TO IMPLEMENT.

**Authorization:** Planned only. Execution requires explicit maintainer approval after predecessor verification. This document does not authorize protected-file changes, package changes, migrations, or other separately restricted operations.

## Objective and dependencies

Restore legacy frontend navigation, public routes, content and applicant-facing enrollment functionality using the integrated frontend. Preserve existing business rules and approved workflow semantics while improving implementation in accordance with Yii 2 conventions.

Prerequisite: [preceding stage](11-enrollment-business-workflow.md) completed with required maintainer verification. Follow [project instructions](../../.agents/project.md), [TODO workflow](README.md), [test instructions](../../tests/AGENTS.md), [toolkit guide](../README.md), and applicable [console](../console.md) and [generator](../modules/generator/README.md) references. Use main as read-only functional reference and dev as implementation target.

## Checklist

### 12.1 Legacy inventory and frontend navigation

- [x] Confirm authorization, prerequisite evidence, required references, dev branch and preservation of maintainer changes.
- [x] Inventory public and authenticated menu items, hierarchy, ordering, labels, destinations, visibility conditions, public routes, pages, content, forms, login/access requirements and enrollment steps from main; map to current Starter Kit content, existing Modernize views and approved workflows. Identify missing destinations, legacy business rules and conflicts with approved dev behavior.
- [x] Restore the frontend menu structure from main using existing Modernize layouts in frontend/web/themes/modernize and existing navigation mechanisms where compatible. Map destinations to canonical dev routes; preserve guest/authenticated and permission-dependent visibility, including enrollment availability conditions. Report unavailable destinations rather than inventing routes or implementing later increments prematurely.
- [x] Review navigation source/diff, perform focused syntax-only lint, provide relevant maintainer browser checks and obtain approval before 12.2.

### 12.2 Public content and routes

- [x] Reuse and adapt supplied Modernize public views; preserve required URL compatibility and observable behavior. Reuse Starter Kit Page/content mechanisms, not duplicate legacy Page write paths.
- [x] Verify public destinations and navigation integration; report results and obtain maintainer approval before 12.3.

### 12.3 Applicant registration and enrollment

- [x] Reuse and adapt supplied Modernize applicant views after reviewing corresponding MVC and workflows in main. Implement registration and enrollment interactions using canonical models and approved workflow rules, including admission-period eligibility, registration allocation and Applicant::addChildData() during applicant creation.
- [x] Preserve legacy business rules and approved dev semantics. Improve validation, authorization, transactions and MVC implementation using Yii 2 conventions; avoid recreating compatible views or duplicating domain logic in controllers. Report conflicting rules or proposed changes to business behavior for maintainer decisions before implementation.
- [x] Review registration and enrollment source/diff and obtain maintainer approval before 12.4.

### 12.4 Applicant access and related data

- [x] Integrate applicant authentication, ownership-scoped access and related-data interactions using existing models, relations and approved workflows. Complete navigation destinations and visibility conditions introduced in 12.1.
- [x] Review form validation, CSRF, upload/access control, privacy and applicable rate/abuse safeguards; maintain Modernize presentation.
- [x] Review source/diff and obtain maintainer approval before 12.5.

### 12.5 Functional verification

- [ ] Prepare functional/acceptance tests for actual public journeys, navigation and menu visibility, validation failures, authorization, enrollment rules and responsive behavior.
- [ ] Run focused syntax-only lint, review source/diff, and report actual results and blockers.
- [ ] Provide all ready-to-run relevant tests in one fenced code block; separate configuration, setup, migration, generator and build commands by purpose and wait only for genuine dependencies. Review maintainer results.
- [ ] Confirm acceptance criteria and stop; do not start the next stage.

For each increment, perform focused source review and syntax-only lint of changed PHP files, provide relevant maintainer verification commands or browser checks, report actual results and blockers, and stop for maintainer approval. Do not mark verification complete without evidence.

## Acceptance criteria

- Frontend menu hierarchy, ordering, destinations and conditional visibility preserve required legacy behavior within the existing Modernize presentation; any deviations are approved by the maintainer.
- Approved public journeys and route compatibility work with shared workflow and content mechanisms.
- Existing business rules and approved enrollment semantics are preserved; implementation improvements follow Yii 2 conventions without unapproved behavioral changes.
- Relevant frontend functional and maintainer browser checks pass.
- No unauthorized changes; existing approved contracts and historical records preserved.

## Boundaries

No new public API, speculative features, legacy data transfer or unapproved redesign. All project/ files remain protected except existing checkbox markers in the active task; request explicit file-specific authorization for any other change. Follow test isolation and maintainer-only runtime execution policy. Codex must not modify rules, plans or prompts, add context to task files, commit or push. Report findings and recommendations in the response only.
