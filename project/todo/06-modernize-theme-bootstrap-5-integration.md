# Stage 06: Frontend Modernize Theme and Bootstrap 5 Integration

**Role:** WHAT TO IMPLEMENT.

**Authorization:** Planned only. Each part requires explicit maintainer approval. This document does not authorize protected-file changes, package changes, migrations, or other separately restricted operations.

## Objective and dependencies

Preserve the original Yii2 Starter Kit backend with AdminLTE and Bootstrap 4. Integrate Modernize Bootstrap 5 exclusively into the frontend using native Yii2 theme and asset mechanisms.

Prerequisite: [preceding stage](05-model-generation.md) completed with required maintainer verification. Follow [project instructions](../../.agents/project.md), [TODO workflow](README.md), [test instructions](../../tests/AGENTS.md), [toolkit guide](../README.md), and applicable [console](../console.md) and [generator](../modules/generator/README.md) references. Use main as read-only functional reference and dev as implementation target. The maintainer's frontend-only theme decision supersedes the previous dual-app theme scope; report conflicting governance text without editing it.

## Checklist

### Part A — Backend restoration

- [x] Confirm authorization, prerequisite evidence, required references, dev branch and preservation of maintainer changes.
- [x] Inspect backend theme configuration and backend-specific Modernize files; identify changes against the Starter Kit baseline and preserve unrelated work.
- [x] Remove backend Modernize theme and asset overrides from backend/config/web.php; remove only verified backend-specific Modernize integration files. Stop for approval if ownership or deletion scope is uncertain.
- [x] Preserve original backend controllers, layouts, assets, widgets, Bootstrap 4, routes and authentication behavior. Do not discard local controller changes; rollback is performed by the maintainer.
- [x] Preserve frontend files, shared Modernize assets and both Bootstrap dependencies; do not change global DI or generator configuration.
- [x] Prepare focused backend smoke/functional checks for login, logout, account/profile, timeline, navigation, RBAC and asset isolation.
- [x] Run focused syntax-only lint, review source/diff, and report actual results and blockers.
- [x] Provide relevant ready-to-run tests in one fenced code block; separate setup/build commands by purpose. Review maintainer verification results.
- [x] Confirm Part A acceptance criteria and stop. Wait for explicit Part B authorization.

### Part B — Frontend Modernize Integration

**Objective:** Restore the existing frontend Modernize presentation from `main` while preserving the Yii2 Starter Kit architecture and behavior in `dev`.

- [ ] Confirm Part A completion and maintainer authorization.
- [ ] Compare existing frontend layouts, views, assets, navigation, and widgets between `main` and `dev`.
- [ ] Reuse the existing Modernize implementation in `dev` and adapt it to match the presentation in `main`. Do not redesign or recreate existing compatible components.
- [ ] Align Modernize layouts with the original Starter Kit layout names and rendering contracts using native Yii2 Theme mechanisms.
- [ ] Adapt existing public and authentication views from `main` to the corresponding Starter Kit routes, models, form attributes, and view contracts.
- [ ] Preserve original Starter Kit controllers, application views, authentication behavior, and business logic.
- [ ] Review Bootstrap 5 asset and widget compatibility within frontend only. Prevent duplicate or incompatible Bootstrap assets.
- [ ] Preserve backend AdminLTE, Bootstrap 4, layouts, assets, and behavior.
- [ ] Review theme view overrides, fallback resolution, asset paths, and direct access protection for PHP view files.
- [ ] Prepare focused frontend functional and presentation verification, including backend regression checks.
- [ ] Run syntax-only lint and read-only source and diff inspection.
- [ ] Provide relevant maintainer verification commands in one fenced code block.
- [ ] Review maintainer verification results, confirm acceptance criteria, and stop.



## Acceptance criteria

### Part A

- Backend uses original Starter Kit AdminLTE layouts and Bootstrap 4 without Modernize or Bootstrap 5 assets.
- Original controller behavior, authentication, RBAC and timeline remain intact; maintainer checks pass.
- Frontend and shared assets remain unchanged.

### Part B Acceptance Criteria

- Frontend presentation remains consistent with the existing Modernize implementation in `main`.
- Native Yii2 theme integration preserves Starter Kit controller and view contracts.
- Existing authentication, navigation, validation, and public routes remain functional.
- Frontend uses Bootstrap 5 without conflicting Bootstrap assets.
- Backend remains on its original AdminLTE and Bootstrap 4 implementation.
- No unauthorized changes, unnecessary abstractions, or unrelated redesigns are introduced.

## Boundaries

No wholesale redesign, business CRUD, authentication replacement, controller changes for presentation, or unapproved dependencies. All project/ files remain protected except existing checkbox markers in the active task; request explicit file-specific authorization for any other change. Follow test isolation and maintainer-only runtime execution policy. Codex must not modify rules, plans or prompts, add context to task files, commit or push. Report findings and recommendations in the response only.
