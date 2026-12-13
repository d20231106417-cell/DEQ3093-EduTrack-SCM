# Configuration Status Accounting Report — v1.1.0
**Project:** EduTrack Student Portfolio & Assessment Management System  
**Course:** DEQ3093 Software Configuration Management  
**Report owner:** Umar, Configuration Manager  
**Release target:** v1.1.0  
**Status:** Template to be completed from actual GitHub evidence after merges and QA

## 1. Configuration status summary
| CI ID | Item | Baseline/current status | Evidence to record |
|---|---|---|---|
| CI-REQ-001 | SRS | v1.0.0-req | SRS approval PR and tag |
| CI-DES-001 | SDD | v1.0.0-des | Design review PR and tag |
| CI-DB-001 | Database schema | v1.0.0-des; updated only via approved CR-003 | CR-003 PR and schema test |
| CI-SRC-001 | Bootstrap/security helpers | v1.0.0-prod / v1.1.0 | Commits and PR |
| CI-SRC-002 | Authentication pages | v1.1.0 after CR-001 | CR-001 PR and QA result |
| CI-SRC-003 | Dashboard/portfolio | v1.1.0 after CR-002 | CR-002 PR and QA result |
| CI-SRC-004 | Assessment/admin pages | v1.0.0-prod unless changed | Commit history |
| CI-CFG-001 | Environment example | v1.0.0-prod | Repository file |
| CI-CFG-002 | DB config example | v1.0.0-prod | Repository file |
| CI-TST-001 | Test cases | v1.1.0 | Regression PR |
| CI-TST-002 | Smoke test | v1.0.0-prod / updated if needed | Actions logs |
| CI-CI-001 | GitHub Actions workflow | v1.0.0-prod / current | Actions run URL |
| CI-DOC-001 | Release notes | v1.1.0 | Release notes PR |
| CI-DOC-002 | CSA report | v1.1.0 | This report |

Update the status and evidence columns with real tag names, commit SHAs, PR numbers, test run URLs and dates. Do not leave the report claiming that a change is verified until its real evidence exists.

## 2. Change request lifecycle
| CR | Summary | Decision | Implementation | Verification | Final status |
|---|---|---|---|---|---|
| CR-001 | Login email normalization | PM approval required; record comment | hotfix PR | QA login regression | Closed after proof |
| CR-002 | Printable portfolio summary | CCB approval required; record votes | feature PR | ownership/print checks | Closed after proof |
| CR-003 | Composite database index | CCB approval required; record votes | feature PR | MySQL schema/index check | Closed after proof |
| CR-004 | Payment gateway integration | Deferred/rejected by CCB | Not implemented | Not applicable | Decided / Deferred; retain |

## 3. End-to-end traceability matrix
| Requirement | Design | Code | Test | Change Request |
|---|---|---|---|---|
| FR-01 registration | SDD account flow | src/register.php | TC-001 | — |
| FR-02 normalized email | SDD security design | src/register.php, src/login.php | TC-002 | CR-001 |
| FR-03 authentication | SDD session flow | src/login.php, src/logout.php | TC-003 | CR-001 |
| FR-04 dashboard | SDD presentation layer | src/dashboard.php | TC-004 | — |
| FR-05 portfolio | SDD data model | src/portfolio.php | TC-005 | CR-002 if printable view is added |
| FR-06 assessments | SDD data model | src/assessments.php | TC-006 | CR-003 if index impacts retrieval |
| FR-07 admin access | SDD role checks | src/admin.php | TC-007 | — |
| NFR-01 password security | SDD security design | src/register.php, src/login.php | TC-008 | — |
| NFR-02 SQL safety | SDD data access | src/bootstrap.php and prepared statements | TC-009 | — |
| NFR-03 CSRF | SDD security design | src/bootstrap.php and POST forms | TC-010 | — |
| NFR-04 output encoding | SDD security design | `e()` helper and views | TC-011 | — |
| NFR-06 secret management | Deployment design | .gitignore, .env.example | Repository review | — |

## 4. CR statistics
Expected assignment scenario: 4 submitted; 3 approved for implementation (CR-001, CR-002, CR-003); 1 deferred/rejected (CR-004). Update counts if the actual CCB decision differs. The deferred item must remain in the Issue tracker and CSA board.

## 5. Pipeline verification
Record:
- Workflow name: EduTrack CI
- Job/check name: `lint-and-verify`
- Trigger: push to `main`/`staging`, pull request to `main`/`staging`
- Actual run URL:
- Run date/time:
- Commit SHA:
- Result: Pending until a real green Actions run is captured.
- Failed runs and corrective commits:

## 6. Baseline and release register
| Tag | Purpose | Target commit SHA | Release URL | Approval evidence |
|---|---|---|---|---|
| v1.0.0-req | Requirement baseline | Fill from GitHub | Fill from GitHub | SRS PR/review |
| v1.0.0-des | Design baseline | Fill from GitHub | Fill from GitHub | SDD/schema PR/review |
| v1.0.0-prod | Frozen product baseline | Fill from GitHub | Fill from GitHub | Product PR/QA |
| v1.1.0 | Approved change release | Fill from GitHub | Fill from GitHub | Final PR/QA/PM approval |

## 7. Audit conclusion
The repository provides configuration identification through the CI Register, controlled changes through Issues and PRs, baseline identification through tags/releases, status accounting through the CSA board/report, and automated checks through GitHub Actions. The final audit conclusion must be completed only after the team verifies the real repository, approvals, workflow logs, branch rules, and screenshots.
