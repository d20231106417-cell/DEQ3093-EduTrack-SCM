# Four Change Request Forms — EduTrack

Create each as a separate GitHub Issue using `.github/ISSUE_TEMPLATE/change_request.yml`. These are proposed scenarios for the assignment simulation; the team must record actual approval votes and implementation evidence.

## CR-001 — Critical authentication defect
- Requester: Shi Kaiyan (QA Lead)
- Affected CIs: CI-SRC-001, CI-SRC-002
- Priority: Critical
- Description: Valid users may be rejected when an email address includes surrounding whitespace or uppercase characters.
- Justification: Authentication should treat equivalent email addresses consistently.
- Impact analysis:
  - Cost: Low; limited code and regression effort.
  - Time: Urgent hotfix; short implementation and QA window.
  - Risk/Security: Medium; authentication is security-sensitive, so test normalization and avoid weakening password verification.
  - Functionality: Restores expected login behaviour without changing account permissions.
- Authority: PM fast-track approval may be recorded due to critical defect; QA must verify.
- Branch: `hotfix/cr-001-login`
- Verification: valid credentials work with case/whitespace variants; invalid password still fails.

## CR-002 — New requirement: printable portfolio summary
- Requester: Zul (Project Manager / stakeholder representative)
- Affected CIs: CI-REQ-001, CI-SRC-003, CI-TST-001, CI-DOC-001
- Priority: Medium
- Description: Add a print-friendly portfolio summary so a student can print/save their own portfolio page as PDF using the browser print function.
- Justification: Students need a portable summary of learning evidence.
- Impact analysis:
  - Cost: Low; uses browser print stylesheet/HTML, no paid PDF library.
  - Time: Moderate; UI and access-control regression testing required.
  - Risk/Security: Low to medium; ensure only the signed-in student's data is shown.
  - Functionality: Adds a printable view without changing stored data.
- Authority: Formal CCB review/vote.
- Branch: `feature/cr-002-print-summary`
- Verification: print view displays the current user's entries and does not expose another user's records.

## CR-003 — Performance improvement
- Requester: Aina (Lead Developer)
- Affected CIs: CI-DB-001, CI-SRC-003, CI-TST-001
- Priority: High
- Description: Add/verify a composite index to support frequent user-scoped portfolio/assessment listing.
- Justification: Keep user-specific record retrieval efficient as records grow.
- Impact analysis:
  - Cost: Low; schema change and import/verification effort.
  - Time: Short to moderate; database migration and QA needed.
  - Risk/Security: Low; index does not change authorization logic; verify schema compatibility.
  - Functionality: No intended user-visible change; improves query performance.
- Authority: Formal CCB review/vote.
- Branch: `feature/cr-003-query-index`
- Verification: schema imports successfully and query plans can use the index in a MySQL test environment.

## CR-004 — Deferred high-risk integration
- Requester: Zul (Project Manager / stakeholder representative)
- Affected CIs: CI-REQ-001, CI-CFG-001, CI-SRC-004
- Priority: Low business priority / High technical risk
- Description: Integrate a live third-party payment gateway into EduTrack.
- Justification: Proposed as a future fee-payment enhancement, but it is outside the current portfolio/assessment scope.
- Impact analysis:
  - Cost: High; provider fees, compliance and ongoing support.
  - Time: High; provider onboarding, sandbox and certification work.
  - Risk/Security: High; financial data, secrets, payment compliance and external dependency risk.
  - Functionality: Adds payment processing unrelated to the core assignment prototype.
- Authority: Formal CCB vote; decision: Deferred/Rejected for v1.1.0.
- Branch: None; do not implement in this release.
- Status accounting: Retain the Issue and board item as Decided / Deferred. Never delete it.
