# Configuration Item (CI) Register
**Register version:** 1.0.0 | **Owner:** Umar, Configuration Manager

Naming convention: `CI-[TYPE]-[NNN]`; versions use semantic versioning for releases and baseline tags for approved configuration states.

| CI ID | Configuration item | Repository path | Type | Baseline/version | Owner |
|---|---|---|---|---|---|
| CI-REQ-001 | Software Requirements Specification | docs/SRS.md | Requirement | v1.0.0-req | Zul |
| CI-DES-001 | System Design Description | docs/SDD.md | Design | v1.0.0-des | Shi Kaiyan |
| CI-DB-001 | Database schema | database/schema.sql | Database | v1.0.0-des | Shi Kaiyan |
| CI-SRC-001 | Application bootstrap/security helpers | src/bootstrap.php | Source | v1.0.0-prod | Aina |
| CI-SRC-002 | Authentication pages | src/login.php, src/register.php, src/logout.php | Source | v1.0.0-prod | Aina |
| CI-SRC-003 | Student portfolio and dashboard | src/dashboard.php, src/portfolio.php | Source | v1.0.0-prod | Aina |
| CI-SRC-004 | Assessment and administration pages | src/assessments.php, src/admin.php | Source | v1.0.0-prod | Aina |
| CI-CFG-001 | Runtime environment example | .env.example | Configuration | v1.0.0-prod | Umar |
| CI-CFG-002 | PHP database configuration example | config/database.example.php | Configuration | v1.0.0-prod | Umar |
| CI-TST-001 | QA test cases | tests/test_cases.md | Test | v1.0.0-prod | Shi Kaiyan |
| CI-TST-002 | Automated smoke checks | tests/smoke_test.php | Test | v1.0.0-prod | Shi Kaiyan |
| CI-CI-001 | GitHub Actions pipeline | .github/workflows/ci.yml | Automation | v1.0.0-prod | Umar |
| CI-DOC-001 | Change and release history | RELEASE_NOTES.md | Documentation | v1.0.0-prod | Umar |
| CI-DOC-002 | CSA report and traceability | docs/CSA_Report_v1.1.0.md | SCM report | v1.1.0 | Umar |

## Change control
Any modification to a registered CI must be associated with a commit and, when changing approved scope, a GitHub Issue (CR) and Pull Request. The Configuration Manager updates this register after an approved merge. Tags identify immutable snapshots; do not move or overwrite existing baseline tags.
