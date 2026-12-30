# Stage 15: Installation and Release Verification

**Role:** WHAT TO IMPLEMENT.

**Authorization:** Planned only. Execution requires explicit maintainer approval after Stage 14 verification. Protected-file changes and separately restricted operations require specific approval.

## Objective and dependencies

Verify release readiness using the standardized toolkit and approved application scope.

Prerequisite: [Stage 14](14-functional-verification.md) completed with required maintainer verification. Follow [project instructions](../../.agents/project.md), [TODO workflow](README.md), [test instructions](../../tests/AGENTS.md), [installation and deployment](../README.md), and [console commands](../console.md).

## Checklist

- [ ] Confirm authorization, prerequisite evidence, dev branch, required references and preservation of maintainer changes.
- [ ] Review the release candidate, Stage 14 evidence, dependency requirements, environment settings and managed hooks.
- [ ] Prepare maintainer fresh-install and existing-install update verification on separate disposable environments; preserve migration history, configured prefixes and backups.
- [ ] Verify production dependency installation, asset build, documented setup/migrate procedures, frontend/backend/storage access and shared hosting protections through maintainer execution.
- [ ] Review secret handling, default credentials, permissions, HTTPS, upload protections, deployment rollback and recovery; report documentation gaps for approval.
- [ ] Review any legacy data transfer requirement separately; do not imply fresh-install verification proves production migration compatibility.
- [ ] Run focused syntax-only lint if PHP files change; review diffs and report actual results.
- [ ] Group ready-to-run relevant tests in one fenced block and setup, migration, build and deployment verification commands separately by purpose. Review maintainer results.
- [ ] Confirm acceptance criteria, report release blockers and stop.

## Acceptance criteria

- Fresh installation and approved update path verified; production configuration and deployment checks pass on appropriate non-production environments.
- Release blockers resolved or explicitly accepted by the maintainer; unverified cases remain clearly identified.
- No unauthorized changes; release, merge and actual production deployment remain maintainer-owned.

## Boundaries

No production deployment, release tag, merge, commit or push by Codex, unapproved legacy transfer, or protected toolkit edits. All project/ files remain protected except existing checkbox markers in the active task. Follow repository test isolation and maintainer-only runtime execution policy. Do not revise rules, plans or prompts. Report findings and recommendations in the response only.
