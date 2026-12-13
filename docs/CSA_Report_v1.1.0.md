# Configuration Status Accounting Report — v1.1.0
**Project:** EduTrack Student Portfolio & Assessment Management System  
**Course:** DEQ3093 Software Configuration Management  
**Report owner:** Umar, Configuration Manager  
**Release target:** v1.1.0  
**Status:** Populated from Issue and PR evidence (Issues #6, #7, #8; PRs #13, #14). Entries marked `[FILL]` must be completed from GitHub (tags, SHAs, URLs) before this report is final.

## 1. Configuration status summary
| CI ID | Item | Baseline/current status | Evidence recorded |
|---|---|---|---|
| CI-REQ-001 | SRS | v1.0.0-req | SRS approval PR `[FILL PR #]`, tag v1.0.0-req |
| CI-DES-001 | SDD | v1.0.0-des | Design review PR `[FILL PR #]`, tag v1.0.0-des |
| CI-DB-001 | Database schema | v1.0.0-des, **unchanged in v1.1.0** | CR-003 (Issue #8): index `idx_portfolio_user_created (user_id, created_at)` already exists in `database/schema.sql`; verified in source with screenshot; no commit required. CM review accepted the evidence. |
| CI-SRC-001 | Bootstrap/security helpers | v1.0.0-prod / v1.1.0 `[CONFIRM: changed or not]` | Commits `[FILL SHA]` |
| CI-SRC-002 | Authentication pages | v1.1.0 after CR-001 | CR-001 PR #13 (email trim + lowercase normalization); QA login regression `[FILL result/date]` |
| CI-SRC-003 | Dashboard/portfolio | v1.1.0 after CR-002 | CR-002 PR #14 (Feature/cr-002 → main, Print/Save as PDF); QA ownership/print checks `[FILL result/date]` |
| CI-SRC-004 | Assessment/admin pages | v1.0.0-prod, unchanged | Commit history `[FILL: confirm no changes]` |
| CI-CFG-001 | Environment example | v1.0.0-prod | Repository file |
| CI-CFG-002 | DB config example | v1.0.0-prod | Repository file |
| CI-TST-001 | Test cases | v1.1.0 | `tests/test_cases.md` now TC-001 to TC-029; regression PR `[FILL PR #]` |
| CI-TST-002 | Smoke test | v1.1.0 (updated) | Updated for CR-003 index check, CR-001 normalization check, test-case traceability and conflict-marker check; Actions log `[FILL URL]` |
| CI-CI-001 | GitHub Actions workflow | v1.0.0-prod / current | Actions run URL `[FILL]` (see section 5) |
| CI-DOC-001 | Release notes | v1.1.0 | Release notes PR `[FILL PR #]` |
| CI-DOC-002 | CSA report | v1.1.0 | This report |

## 2. Change request lifecycle
| CR | Issue | Summary | Decision | Implementation | Verification | Final status |
|---|---|---|---|---|---|---|
| CR-001 | #6 | Login email normalization | **Approved** via PM fast-track approval (critical authentication defect), 12 Dec 2026, by Project Manager (zulhilmiyusof03). Impact: Cost Low, Time Low, Risk Medium, Functionality High. | PR #13 by Lead Developer (ainanjhh01): trim whitespace and lowercase email input. Merge commit `[FILL SHA]`. | PM and CM reviews approved on PR #13. QA login regression: TC-002, TC-013 to TC-017 `[FILL result/date]`. | Decided on board. Set to Implemented/Closed after PR #13 is merged and QA evidence is attached `[CONFIRM]`. |
| CR-002 | #7 | Printable portfolio summary (Print/Save as PDF) | **Approved** by CCB, 12 Dec 2026. Voters: Zul, Shi Kaiyan. Impact: Cost Low, Time Medium, Risk Low, Functionality Medium. | PR #14 by Lead Developer (ainanjhh01), Feature/cr-002 → main. Merge commit `[FILL SHA]`. | PM and CM reviews approved on PR #14. QA ownership/print checks: TC-018 to TC-024 `[FILL result/date]`. | Decided on board. Set to Implemented/Closed after PR #14 is merged and QA evidence is attached `[CONFIRM]`. |
| CR-003 | #8 | Composite database index on `portfolio_items` | **Approved** by CCB, 12 Dec 2026. Voters: Zul, Shi Kaiyan. Impact: Cost Low, Time Low, Risk Medium, Functionality High. | **No code change and no PR.** Lead Developer verified that `idx_portfolio_user_created (user_id, created_at)` already exists in `database/schema.sql`. | CM review accepted the evidence; PM acknowledged (no scope, schedule or resource impact). Schema/index checks: TC-025 to TC-029 `[FILL result/date; EXPLAIN only if actually run]`. | Implemented by verification (no code change). Close after final CCB confirmation and closure documentation `[CONFIRM]`. |
| CR-004 | `[FILL #]` | Payment gateway integration | `[CONFIRM]` Deferred/rejected by CCB `[FILL date, voters, rationale]` | Not implemented | Not applicable | Decided / Deferred; retain in Issues and on the CSA board |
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
| FR-02 normalized email | SDD security design | src/register.php, src/login.php | TC-002, TC-013, TC-014, TC-015 | CR-001 (PR #13) |
| FR-03 authentication | SDD session flow | src/login.php, src/logout.php | TC-003, TC-016, TC-017, TC-021 | CR-001 (PR #13) |
| FR-04 dashboard | SDD presentation layer | src/dashboard.php | TC-004 | — |
| FR-05 portfolio | SDD data model | src/portfolio.php `[CONFIRM: print view file]`, database/schema.sql | TC-005, TC-018 to TC-020, TC-023, TC-024, TC-025 to TC-029 | CR-002 (PR #14) printable view; CR-003 (Issue #8) portfolio retrieval index, verified existing |
| FR-06 assessments | SDD data model | src/assessments.php | TC-006 | — (CR-003's index is on `portfolio_items`, so it does not affect assessments) |
| FR-02 normalized email | SDD security design | src/register.php, src/login.php | TC-002 | CR-001 |
| FR-03 authentication | SDD session flow | src/login.php, src/logout.php | TC-003 | CR-001 |
| FR-04 dashboard | SDD presentation layer | src/dashboard.php | TC-004 | — |
| FR-05 portfolio | SDD data model | src/portfolio.php | TC-005 | CR-002 if printable view is added |
| FR-06 assessments | SDD data model | src/assessments.php | TC-006 | CR-003 if index impacts retrieval |
| FR-07 admin access | SDD role checks | src/admin.php | TC-007 | — |
| NFR-01 password security | SDD security design | src/register.php, src/login.php | TC-008 | — |
| NFR-02 SQL safety | SDD data access | src/bootstrap.php and prepared statements | TC-009 | — |
| NFR-03 CSRF | SDD security design | src/bootstrap.php and POST forms | TC-010 | — |
| NFR-04 output encoding | SDD security design | `e()` helper and views | TC-011, TC-022 | CR-002 (print view must keep output escaped) |
| NFR-06 secret management | Deployment design | .gitignore, .env.example | Repository review | — |

## 4. CR statistics
| Measure | Count | Items |
|---|---|---|
| Submitted | 4 | CR-001, CR-002, CR-003, CR-004 |
| Approved for implementation | 3 | CR-001 (PM fast-track), CR-002 (CCB), CR-003 (CCB) |
| Deferred/rejected | 1 | CR-004 `[CONFIRM]` |
| Implemented with code change | 2 | CR-001 (PR #13), CR-002 (PR #14) `[CONFIRM merged]` |
| Resolved by verification (no code change) | 1 | CR-003 |
| Open/pending | 1 | CR-004, retained on the CSA board as Decided / Deferred |

Update the counts if the actual CCB decision on CR-004 differs. The deferred item must remain in the Issue tracker and CSA board.

## 5. Pipeline verification
- Workflow name: EduTrack CI
- Job/check name: `lint-and-verify`
- Trigger: push to `main`/`staging`, pull request to `main`/`staging`
- Actual run URL: `[FILL]`
- Run date/time: `[FILL]`
- Commit SHA: `[FILL]`
- Result: `[FILL: Pass/Fail]` (record only after a real green Actions run is captured)
- Failed runs and corrective commits: `[FILL or "None"]`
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
| v1.0.0-req | Requirement baseline | `[FILL]` | `[FILL]` | SRS PR/review `[FILL]` |
| v1.0.0-des | Design baseline | `[FILL]` | `[FILL]` | SDD/schema PR/review `[FILL]` |
| v1.0.0-prod | Frozen product baseline | `[FILL]` | `[FILL]` | Product PR/QA `[FILL]` |
| v1.1.0 | Approved change release | `[FILL]` | `[FILL]` | PR #13, PR #14, CR-003 verification (Issue #8), CCB decisions of 12 Dec 2026 |

## 7. Audit conclusion
The repository provides configuration identification through the CI Register, controlled changes through Issues and PRs (Issues #6 to #8, PRs #13 and #14), baseline identification through tags/releases, status accounting through the CSA board/report, and automated checks through GitHub Actions.

CR-003 is a documented case where verification showed the requested change already existed in the baseline, so the configuration baseline stayed unchanged and the CM recorded the outcome without a new commit.

The final audit conclusion must be completed only after the team verifies the real repository, approvals, workflow logs, branch rules and screenshots, and fills every `[FILL]` and `[CONFIRM]` entry above. `[FILL: auditor name, date]`
| v1.0.0-req | Requirement baseline | Fill from GitHub | Fill from GitHub | SRS PR/review |
| v1.0.0-des | Design baseline | Fill from GitHub | Fill from GitHub | SDD/schema PR/review |
| v1.0.0-prod | Frozen product baseline | Fill from GitHub | Fill from GitHub | Product PR/QA |
| v1.1.0 | Approved change release | Fill from GitHub | Fill from GitHub | Final PR/QA/PM approval |

## 7. Audit conclusion
The repository provides configuration identification through the CI Register, controlled changes through Issues and PRs, baseline identification through tags/releases, status accounting through the CSA board/report, and automated checks through GitHub Actions. The final audit conclusion must be completed only after the team verifies the real repository, approvals, workflow logs, branch rules, and screenshots.
