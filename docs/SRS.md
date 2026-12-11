# Software Requirements Specification (SRS)
**Configuration Item:** CI-REQ-001 | **Version:** 1.0.0 | **Status:** Proposed for group approval

## 1. Purpose and scope
EduTrack is a student portfolio and assessment management prototype. It supports student account registration, authentication, portfolio evidence capture, and viewing assessment feedback. An administrator can view the account directory. This is an educational prototype, not an institution-wide production SIS.

## 2. Stakeholders
- Students: manage their portfolio and view their own assessment records.
- Lecturer/administrator: review the account directory and manage assessment data through controlled institutional processes.
- SCM team: maintain traceability, controlled changes, testing and releases.

## 3. Functional requirements
| ID | Requirement |
|---|---|
| FR-01 | A student shall be able to register with a name, valid email and password. |
| FR-02 | The system shall normalize email addresses by trimming whitespace and converting to lowercase during registration and login. |
| FR-03 | A registered user shall be able to sign in and sign out. |
| FR-04 | A signed-in student shall see a dashboard with portfolio and assessment counts. |
| FR-05 | A student shall create and view their own portfolio entries. |
| FR-06 | A student shall view only their own assessment records. |
| FR-07 | An administrator shall access a role-protected account overview. |
| FR-08 | The application shall provide a printable booking/report-style export extension only after an approved change request; this baseline does not include it. |

## 4. Non-functional requirements
| ID | Requirement |
|---|---|
| NFR-01 | Passwords shall be stored using PHP's password hashing API, never as plaintext. |
| NFR-02 | Database access shall use PDO prepared statements. |
| NFR-03 | State-changing forms shall validate a session CSRF token. |
| NFR-04 | Output from user-controlled fields shall be HTML-escaped. |
| NFR-05 | Authenticated sessions shall be regenerated after successful login. |
| NFR-06 | Secrets and real student data shall not be committed to the public repository. |
| NFR-07 | The application shall use utf8mb4 for database text. |

## 5. User requirements
- UR-01: Students need a simple way to document learning evidence.
- UR-02: Students need to review marks and lecturer feedback.
- UR-03: Authorized staff need role-restricted access to administrative information.

## 6. Constraints and assumptions
PHP 8.2+, MySQL 8+, and a PHP-capable host are assumed for runtime use. The GitHub repository is the SCM source of truth. The GitHub Actions workflow performs syntax and repository checks; a passing workflow does not replace manual browser/database acceptance testing.

## 7. Acceptance criteria
A test account can register, log in, add a portfolio item, view it, view an empty or populated assessment list, and log out. A student cannot open the admin page. The automated workflow passes on pull requests and pushes.
