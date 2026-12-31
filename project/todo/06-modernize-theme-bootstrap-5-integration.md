# Stage 06: Frontend Modernize Theme and Bootstrap 5 Integration

**Role:** WHAT TO IMPLEMENT.

**Authorization:** Planned only. Each part requires explicit maintainer approval. This document does not authorize protected-file changes, package changes, migrations, or other separately restricted operations.

## Objective and dependencies

Preserve the original Yii2 Starter Kit backend with AdminLTE and Bootstrap 4. Integrate Modernize Bootstrap 5 exclusively into the frontend using native Yii2 theme and asset mechanisms.

Prerequisite: [preceding stage](05-model-generation.md) completed with required maintainer verification. Follow [project instructions](../../.agents/project.md), [TODO workflow](README.md), [test instructions](../../tests/AGENTS.md), [toolkit guide](../README.md), and applicable [console](../console.md) and [generator](../modules/generator/README.md) references. Use main as read-only functional reference and dev as implementation target.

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

**Objective:** Integrate the maintainer-supplied Modernize layouts, views and assets already present in `dev` while preserving Starter Kit behavior. Use `main` as the read-only functional reference and compare relevant source before adapting it.

- [ ] Confirm Part A completion and Part B authorization; preserve all maintainer changes.
- [ ] Inspect relevant frontend layouts, views, assets, routes and widgets in main and dev. Use the existing `frontend/web/themes/modernize/views/` as the presentation baseline; do not recreate or redesign compatible components.
- [ ] Adapt existing layouts/main.php, header.php, footer.php and left.php to Starter Kit view and layout contracts. Review left-admin.php usage; do not expose backend administration through frontend navigation. Add only necessary layout overrides for other Starter Kit layout names.
- [ ] Reuse `frontend/assets/B5AdminModernizeAsset.php`; reconcile its basePath/baseUrl with the actual `frontend/web/themes/modernize/` assets. Review its CSS, JS, dependencies and overlap with `common/assets/ModernizeAsset.php` and frontend assetManager configuration. Prefer a single coherent frontend bundle strategy; prevent duplicate Bootstrap CSS/JS and jQuery. Remove redundant code only after checking references and preserving required assets; request approval if deletion scope is uncertain. Do not create a third bundle.
- [ ] Adapt existing site and authentication presentation to Starter Kit routes, form attributes and native Theme pathMap. In particular, map the legacy site/login.php presentation to the user/sign-in/login contract (identity, password, rememberMe), preserving reset, signup, activation and OAuth behavior where available. Review other reachable views for Bootstrap 4 fallback conflicts.
- [ ] Remove persistence writes, redirects and obsolete authentication assumptions from active layout rendering; handle guest and authenticated users without applicant records safely. Use actual Starter Kit routes, encoded output and native authorization checks. Do not introduce applicant business logic into layouts.
- [ ] Review existing site/index.php and registration partials for legacy Event references, missing data and unavailable widgets. Keep the visual structure; use compatible existing data only, or a safe presentation fallback. Defer enrollment rules, registration availability and applicant MVC to their approved functional stages; do not invent behavior or change upstream controllers for presentation.
- [ ] Preserve existing applicant, applicant-almamater, applicant-family, applicant-document and applicant-grade theme views as references for later stages. Do not activate incomplete routes or generate business CRUD in Part B.
- [ ] Review theme mapping, layout nesting, partial resolution, asset URLs and direct HTTP access protection for PHP views. Keep configuration and Bootstrap/widget overrides frontend-local; preserve backend AdminLTE, Bootstrap 4, assets, controllers and behavior.
- [ ] Prepare focused frontend functional and presentation checks covering homepage, error, authentication, navigation, guest/authenticated rendering, assets and backend regression. Request approval before package or protected-file changes.
- [ ] Run syntax-only lint and read-only source/diff inspection; report actual results, blockers and recommendations.
- [ ] Provide relevant ready-to-run tests in one fenced code block, with other commands grouped separately by purpose.
- [ ] Review maintainer verification results, confirm Part B acceptance criteria, and stop.

## Acceptance criteria

### Part A

- Backend uses original Starter Kit AdminLTE layouts and Bootstrap 4 without Modernize or Bootstrap 5 assets.
- Original controller behavior, authentication, RBAC and timeline remain intact; maintainer checks pass.
- Frontend and shared assets remain unchanged.

### Part B Acceptance Criteria

- Frontend presentation preserves the supplied Modernize layout and view structure in `dev`, with functional compatibility assessed against `main`.
- Native Yii2 theme integration preserves Starter Kit controller and view contracts.
- Existing reachable Starter Kit authentication, navigation, validation and public routes remain functional; layout rendering is safe without applicant data and performs no persistence writes or redirects. Deferred business features remain outside Part B.
- Frontend uses a coherent Bootstrap 5 asset pipeline based on the existing frontend bundle, without duplicate or conflicting Bootstrap assets.
- Backend remains on its original AdminLTE and Bootstrap 4 implementation.
- No unauthorized changes, unnecessary abstractions, or unrelated redesigns are introduced.

## Boundaries

No wholesale redesign, business CRUD, authentication replacement, controller changes for presentation, or unapproved dependencies. All project/ files remain protected except existing checkbox markers in the active task; request explicit file-specific authorization for any other change. Follow test isolation and maintainer-only runtime execution policy. Codex must not modify rules, plans or prompts, add context to task files, commit or push. Report findings and recommendations in the response only.
