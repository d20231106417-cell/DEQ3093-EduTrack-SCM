# EduTrack QA Test Cases
**Test CI:** CI-TST-001 | **QA owner:** Shi Kaiyan

| Test ID | Requirement | Steps | Expected result |
|---|---|---|---|
| TC-001 | FR-01 | Register with valid name, email and 10+ character password | Account is created |
| TC-002 | FR-02 | Register/login with email containing uppercase or surrounding spaces | Email is normalized |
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
