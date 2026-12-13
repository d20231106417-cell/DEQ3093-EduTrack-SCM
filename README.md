# EduTrack — Student Portfolio & Assessment Management System

DEQ3093 Software Configuration Management (SCM) Group Assignment 1.

## Project overview
EduTrack is a small PHP/MySQL learning application prototype. It lets authenticated students view a portfolio dashboard, add portfolio entries, and view assessment results. A lecturer/admin can review student records. It is intentionally designed to be manageable through GitHub's official website: create/edit files in the browser, create branches, commit, open pull requests, review, merge, tag releases, and inspect Actions.

## Team roles
| Member | Role |
|---|---|
| Zul | Project Manager |
| Umar | Configuration Manager |
| Aina | Lead Developer |
| Shi Kaiyan | QA Lead + System/Security Architect |

## Requirements
- PHP 8.2+
- MySQL 8+
- A PHP/MySQL hosting environment for interactive runtime use.
- GitHub Actions runs automated PHP syntax and static smoke checks; it does not require a local IDE.

## GitHub-only setup
Follow `docs/GITHUB_WEB_WORKFLOW.md` in order. Do not use local Git, terminal commands, VS Code, Codespaces, or a local IDE.

## Project structure
- `docs/` — SRS, design, CI register, CSA report, traceability, workflow guide.
- `src/` — PHP application pages and reusable helpers.
- `database/` — schema and sample data.
- `tests/` — manual test cases and automated smoke checks.
- `.github/` — Actions workflow, issue forms, PR template.
- `config/` — example environment configuration only.

## Security notes
Copy `config/database.example.php` to a private deployment configuration outside the public repository when deploying. Never commit real passwords, API keys, student personal data, or production credentials. This educational prototype uses password hashing, prepared statements, CSRF tokens, session regeneration, and role checks. It is not a production-certified student information system.

## Baselines
Create the assignment's three baseline tags only after the corresponding approved files have been committed:
- `v1.0.0-req` — approved requirements.
- `v1.0.0-des` — approved design and database design.
- `v1.0.0-prod` — frozen initial product, tests, and release notes.

The final `v1.1.0` release follows the approved CR workflow. A tag/release is not evidence of approval by itself; retain the PR and review history.

Continue 
