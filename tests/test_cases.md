# EduTrack QA Test Cases


Test CI: CI-TST-001 | QA owner: Shi Kaiyan

| Test ID | Requirement | Steps | Expected result |
|---|---|---|---|
| TC-001 | FR-01 | Register with valid name, email and 10+ character password | Account is created |
| TC-002 | FR-02 / CR-001 | Register with email containing uppercase or surrounding spaces (e.g. `  Student@Example.COM  `) | Email is trimmed and lowercased; stored as `student@example.com` |
| TC-003 | FR-03 | Sign in with valid credentials, then sign out | Session starts and ends |
| TC-004 | FR-04 | Open dashboard as student | Portfolio and assessment counts appear |
| TC-005 | FR-05 | Add a portfolio entry and reload | Entry is saved and displayed to its owner |
| TC-006 | FR-06 | Open assessments as student | Only that student's assessment rows appear |
| TC-007 | FR-07 | Open admin page as student | HTTP 403 / access denied |
| TC-008 | NFR-01 | Inspect user record after registration | Password is a hash, not plaintext |
| TC-009 | NFR-02 | Submit apostrophe/SQL-like text in form fields | Data is treated as input, not SQL |
| TC-010 | NFR-03 | Submit POST without valid CSRF token | Request is rejected |
| TC-011 | NFR-04 | Save HTML-like text in portfolio description | Text is displayed escaped |
| TC-012 | CI/CD | Open PR with PHP changes | GitHub Actions syntax and smoke checks pass |
| TC-013 | FR-02 / CR-001 | Register an account, then log in with the email typed with leading and trailing spaces | Login succeeds |
| TC-014 | FR-02 / CR-001 | Log in with the same email typed in uppercase or mixed case (e.g. `STUDENT@EXAMPLE.COM`) | Login succeeds |
| TC-015 | FR-02 / CR-001 | Register a second account whose email differs from an existing one only by letter case or spaces | Registration is rejected as a duplicate email |
| TC-016 | FR-03 / CR-001 | Log in with a correctly formatted email and a wrong password | Login is rejected with a generic error; no session is created |
| TC-017 | FR-03 / CR-001 | Submit the login form with empty email and/or password | Validation error is shown; no session is created |
| TC-018 | FR-05 / CR-002 | Open the portfolio page as a student and click Print/Save as PDF | Browser print dialog opens |
| TC-019 | FR-05 / CR-002 | As Student A with entries, open the printable portfolio view | Only Student A's entries are shown; no other student's data appears |
| TC-020 | FR-05 / CR-002 | As Student A, change the user/portfolio ID in the print URL to Student B's ID | Access is denied (HTTP 403) or only Student A's own data is shown |
| TC-021 | FR-03 / CR-002 | Open the printable portfolio URL while signed out | User is redirected to login; no portfolio data is shown |
| TC-022 | NFR-04 / CR-002 | Save HTML-like text in a portfolio entry, then open the printable view | Text is displayed escaped in the print view |
| TC-023 | FR-05 / CR-002 | Open the printable view as a student with no portfolio entries | Empty-state message is shown; no error occurs |
| TC-024 | FR-05 / CR-002 | Use Save as PDF from the print dialog | PDF is generated and shows readable portfolio content; navigation and buttons are hidden |
| TC-025 | CR-003 | Inspect `database/schema.sql`, `portfolio_items` table definition | Index `idx_portfolio_user_created (user_id, created_at)` is defined |
| TC-026 | CR-003 | Import `database/schema.sql` into a clean database | Import completes without errors; `portfolio_items` is created |
| TC-027 | CR-003 | Run `SHOW INDEX FROM portfolio_items` after import | `idx_portfolio_user_created` appears once, with columns in order `user_id`, `created_at` |
| TC-028 | CR-003 | Run `EXPLAIN SELECT ... FROM portfolio_items WHERE user_id = ? ORDER BY created_at DESC` | Query plan uses `idx_portfolio_user_created` |
| TC-029 | CR-003 | Add, view, edit and delete portfolio entries after the schema check | All operations work; entries are listed in correct `created_at` order; no regression |
