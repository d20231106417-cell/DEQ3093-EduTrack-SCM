# Configuration Item (CI) Register
**Register version:** 1.1.0-draft | **Owner:** Umar, Configuration Manager

Naming convention: `CI-[TYPE]-[NNN]`; versions use semantic versioning for releases and baseline tags for approved configuration states.

**How to read the version columns:**
- **Baseline of record** is the last tagged, approved state of the CI. It changes only when a tag is created.
- **Pending change** shows an approved change request that affects the CI. A CI moves to v1.1.0 only after its PR is merged, the test evidence is recorded and the v1.1.0 tag exists. Until then it is **not** treated as verified.

| CI ID | Configuration item | Repository path | Type | Baseline of record | Pending change (v1.1.0) | Owner |
|---|---|---|---|---|---|---|
| CI-REQ-001 | Software Requirements Specification | docs/SRS.md | Requirement | v1.0.0-req | None | Zul |
| CI-DES-001 | System Design Description | docs/SDD.md | Design | v1.0.0-des | None | Shi Kaiyan |
| CI-DB-001 | Database schema | database/schema.sql | Database | v1.0.0-des | None. CR-003 (Issue #8) found `idx_portfolio_user_created (user_id, created_at)` already in the schema; no commit required. | Shi Kaiyan |
| CI-SRC-001 | Application bootstrap/security helpers | src/bootstrap.php | Source | v1.0.0-prod | None recorded `[CONFIRM: unchanged]` | Aina |
| CI-SRC-002 | Authentication pages | src/login.php, src/register.php, src/logout.php | Source | v1.0.0-prod | CR-001 (Issue #6), PR #13: email trim + lowercase normalization. Pending merge, QA evidence and tag `[CONFIRM status]`. | Aina |
| CI-SRC-003 | Student portfolio and dashboard | src/dashboard.php, src/portfolio.php `[CONFIRM: add print view file if one was created]` | Source | v1.0.0-prod | CR-002 (Issue #7), PR #14 (Feature/cr-002 → main): Print/Save as PDF. Pending merge, QA evidence and tag `[CONFIRM status]`. | Aina |
| CI-SRC-004 | Assessment and administration pages | src/assessments.php, src/admin.php | Source | v1.0.0-prod | None | Aina |
| CI-CFG-001 | Runtime environment example | .env.example | Configuration | v1.0.0-prod | None | Umar |
| CI-CFG-002 | PHP database configuration example | config/database.example.php | Configuration | v1.0.0-prod | None | Umar |
| CI-TST-001 | QA test cases | tests/test_cases.md | Test | v1.0.0-prod | Extended to TC-001 to TC-029 for CR-001, CR-002 and CR-003. Pending regression PR `[FILL PR #]`. Execution results not yet recorded here. | Shi Kaiyan |
| CI-TST-002 | Automated smoke checks | tests/smoke_test.php | Test | v1.0.0-prod | Updated for CR-001 normalization, CR-003 index and test traceability checks. Pending PR `[FILL PR #]` and a green Actions run `[FILL URL]`. | Shi Kaiyan |
| CI-CI-001 | GitHub Actions pipeline | .github/workflows/ci.yml | Automation | v1.0.0-prod | None recorded `[CONFIRM: unchanged]` | Umar |
| CI-DOC-001 | Change and release history | RELEASE_NOTES.md | Documentation | v1.0.0-prod | v1.1.0 entry pending. Release notes PR `[FILL PR #]`. | Umar |
| CI-DOC-002 | CSA report and traceability | docs/CSA_Report_v1.1.0.md | SCM report | Draft (no tag yet) | Populated from Issue and PR evidence; `[FILL]` items remain until tags, SHAs and run URLs exist. | Umar |
| CI-DOC-003 | CI register (this file) | docs/CI_Register.md | SCM report | v1.0.0-prod | This update (1.1.0-draft). Pending PR `[FILL PR #]`. | Umar |

## Evidence status for v1.1.0 changes
| CR | Issue | PR | Decision | Merged | Test evidence | Verified |
|---|---|---|---|---|---|---|
| CR-001 | #6 | #13 | Approved (PM fast-track) | `[FILL: Yes/No, SHA]` | `[FILL: QA result]` | `[FILL: Yes only when merged and tested]` |
| CR-002 | #7 | #14 | Approved (CCB) | `[FILL: Yes/No, SHA]` | `[FILL: QA result]` | `[FILL: Yes only when merged and tested]` |
| CR-003 | #8 | None (no code change) | Approved (CCB) | Not applicable | `[FILL: schema/index check result]` | Index confirmed present in `database/schema.sql` by CM review; `[FILL]` DB-level check if run |

Update the Verified column only after the PR is merged and the test evidence is attached to the Issue or PR.

## Change control
Any modification to a registered CI must be associated with a commit and, when changing approved scope, a GitHub Issue (CR) and Pull Request. The Configuration Manager updates this register after an approved merge. Tags identify immutable snapshots; do not move or overwrite existing baseline tags.

When v1.1.0 is tagged, move each affected CI's "Pending change" entry into its baseline column (for example `v1.1.0`), record the tag's commit SHA in the CSA report, and bump the register version to 1.1.0.
