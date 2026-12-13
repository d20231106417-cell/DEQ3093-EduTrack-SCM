# Beginner Guide: Complete DEQ3093 Workflow Using GitHub.com Only

This guide deliberately uses the GitHub website. Do not use VS Code, Git Bash, Command Prompt, PowerShell, local Git, Codespaces or any local IDE. The application files can be created and edited with GitHub's browser interface.

## Before starting
1. Each team member creates/signs in to their own GitHub account at https://github.com/.
2. Choose one repository owner. Suggested repository name: `DEQ3093-EduTrack-SCM`.
3. Keep the repository Public if your lecturer requires public access. Do not upload real student data, passwords, private keys or personal information.
4. Repository owner opens GitHub → **+** (top-right) → **New repository**. Enter `DEQ3093-EduTrack-SCM`, choose Public, initialize with README, then **Create repository**.
5. Open **Settings → Collaborators** (or **Collaborators and teams**) → **Add people**. Invite Zul, Umar, Aina and Shi Kaiyan using their actual GitHub usernames. Never guess usernames. They accept the invitation from GitHub.

## Create folders and upload this project
GitHub does not create an empty folder by itself; a folder appears when a file is committed inside it.
1. Open the repository's **Code** tab.
2. Select **Add file → Upload files**.
3. Upload the contents of the supplied EduTrack project package. Preserve the folder structure (`src/`, `docs/`, `database/`, `tests/`, `.github/`, `config/`).
4. In **Commit changes**, use branch `main` for initial setup and message `chore: add EduTrack application and SCM documentation`.
5. Click **Commit changes**.
6. Open key files in the browser to confirm their contents and paths.

If uploading the ZIP itself, GitHub stores it as a ZIP and does not unpack it. Extract the package on a device only if necessary to select its contents for upload; all repository editing, branching, commits, review and SCM operations remain on GitHub.com. Alternatively, use **Add file → Create new file** and create files one at a time, using paths such as `docs/SRS.md`.

## Team contribution rule
Each member must perform their own meaningful commits from their own GitHub account. Do not share accounts or make commits pretending to be another member. The assignment says commit history is used to verify active contribution. Suggested ownership:
- Zul: SRS approval, project board, PM approvals and final release approval.
- Umar: CI Register, tags/releases, branch rules, CSA report and project status.
- Aina: application source, feature branches and pull requests.
- Shi Kaiyan: SDD/security review, test cases, regression evidence, QA approvals and impact analysis.

## Part A — three-tier library and baselines
The assignment's three tiers can be represented as:
- Dynamic Library: individual feature/hotfix branches.
- Controlled Library: `staging` branch; PR review and QA checks happen here.
- Static Library: protected `main` branch and tagged GitHub Releases.

### Create `staging`
1. Open the branch selector (currently `main`) above the file list.
2. Type `staging`, choose **Create branch: staging from main**.
3. Expected: branch selector can switch between `main` and `staging`.
4. Screenshot: branch selector showing `staging`.

### Requirement baseline
1. Ensure `docs/SRS.md` and `docs/CI_Register.md` have been reviewed and committed.
2. Open **Releases** (right side or repository sidebar) → **Draft a new release**.
3. In **Choose a tag**, type `v1.0.0-req`; select **Create new tag**.
4. Target `main`; title `Requirement Baseline v1.0.0-req`.
5. Describe approved SRS and initial CI Register; click **Publish release**.
6. Expected: tag and release appear. Screenshot the release page and tag.
7. Do not label the SRS approved until Zul/team approval is recorded in a PR or review comment.

### Design baseline
Repeat the release process using tag `v1.0.0-des`, title `Design Baseline v1.0.0-des`, target `main`, after `docs/SDD.md` and `database/schema.sql` have been reviewed and merged.

### Product baseline
1. Ensure the complete initial app, schema, tests, CI workflow and release notes are on `main`.
2. Draft release with tag `v1.0.0-prod`, title `Product Baseline v1.0.0-prod`.
3. Add `staging` branch if not already created.
4. Expected: all three tags visible under **Releases → Tags**.
5. Screenshot tags and release pages.

Note: GitHub's browser release UI creates a tag at the selected target. It is a lightweight tag created through GitHub, not necessarily an annotated Git tag. The assignment asks for formal baseline tags; document the tag target, release description, approval PR and commit SHA to make the baseline auditable.

## Part B — Issues for four change requests
1. Open **Issues → New issue**.
2. Select **Change Request (CR)** template.
3. Create the four Issues using the content in `docs/CR_FORMS.md`.
4. Add labels `change-request`, priority and decision labels as appropriate.
5. Record Cost, Time, Risk/Security and Functionality impact in the Issue.
6. PM can approve a low-risk change. High-impact changes require recorded CCB votes. A GitHub Issue comment is the decision record.
7. Add each Issue to the Project board and move through Submitted → Evaluated → Decided → Implemented → Verified → Closed. Keep CR-004 visible as Deferred; do not delete it.

## Part C — GitHub Projects / CSA
1. Open **Projects** (profile or organization navigation) → **New project** → **Board**.
2. Name it `DEQ3093 EduTrack CSA Change Log`.
3. Add a Status field with: Submitted, Evaluated, Decided, Implemented, Verified, Closed.
4. Add repository Issues to the project. Use the board to track each CR.
5. Screenshot the board showing all four CRs and their current statuses.

## Branches, browser commits and pull requests
For every approved change:
1. Open the repository branch selector.
2. Type a new branch name, e.g. `hotfix/cr-001-login` or `feature/cr-002-print-summary`.
3. Select **Create branch from staging** (or from the baseline specified by the change plan).
4. Open a file and click the pencil **Edit this file** icon.
5. Make the change in GitHub's editor.
6. Click **Commit changes**. Select **Commit directly to the new branch**; use a clear message such as `fix(auth): normalize email input for CR-001`.
7. Open **Pull requests → New pull request**. Set base `staging` and compare your feature branch.
8. Create PR, link the CR Issue, and wait for Actions.
9. A different teammate reviews **Files changed**, adds review comments and selects **Approve** (if repository settings permit).
10. After QA approval and green checks, click **Merge pull request → Confirm merge**.
11. Screenshot the PR conversation, approval, green Actions check and merge commit.

Do not commit approved feature changes directly to `main`. The `staging` branch is the controlled integration/QA library; `main` is the protected static library.

## Exact browser edits for the approved change requests

These edits are performed in GitHub's **Edit this file** page on the named feature branch. Keep the Issue open and link the resulting PR.

### CR-001 — email normalization hotfix
On `hotfix/cr-001-login`, open `src/login.php` and replace:
```php
// Baseline v1.0.0 behavior: trims surrounding whitespace only.
// CR-001 will add case normalization through an approved hotfix PR.
$email = trim((string)($_POST['email'] ?? ''));
```
with:
```php
// CR-001: normalize email case and surrounding whitespace.
$email = strtolower(trim((string)($_POST['email'] ?? '')));
```
On the same branch, open `src/register.php` and change:
```php
$email = trim((string)($_POST['email'] ?? ''));
```
to:
```php
$email = strtolower(trim((string)($_POST['email'] ?? '')));
```
Commit message: `fix(auth): normalize email input for CR-001`.
Expected: both registration and login use the same normalized email value. Password verification remains unchanged.

### CR-002 — printable portfolio summary
On `feature/cr-002-print-summary`, open `src/portfolio.php`. Immediately after the `page_header('My portfolio');` line, add:
```php
echo '<p><button type="button" onclick="window.print()">Print / Save as PDF</button></p>';
```
Open `src/assets/style.css` and append:
```css
@media print {
  header, footer, form, button, .eyebrow { display: none !important; }
  body { background: #fff; color: #000; }
  main { max-width: 100%; margin: 0; }
  .panel, article { box-shadow: none; border: 1px solid #bbb; break-inside: avoid; }
}
```
Commit message: `feat(portfolio): add print-friendly portfolio summary for CR-002`.
Expected: a signed-in student can use the browser's print dialog to print/save the portfolio page; the server query continues to filter by the current user's ID.

### CR-003 — composite index
On `feature/cr-003-query-index`, open `database/schema.sql`. In the `portfolio_items` table definition, add this line after the `created_at` column:
```sql
  INDEX idx_portfolio_user_created (user_id, created_at),
```
If that index is already present in the file, do not add a duplicate; instead record that the baseline already contains the required index and demonstrate the schema check. Commit message if an addition is needed: `perf(database): index portfolio owner and creation date for CR-003`.
Expected: schema imports successfully and the index supports user-scoped portfolio listing.

### CR-004 — deferred payment gateway
Do not add payment code or credentials. Record the CCB decision and reason in the Issue, add a `deferred` label, and retain the Issue in the CSA board.

## Genuine merge conflict using GitHub website
A real conflict requires two branches created from the same earlier version that both edit the same lines in the same file differently. Do not type fake conflict markers into a file and claim that as a merge conflict.

1. Ensure `staging` has a committed `RELEASE_NOTES.md`.
2. Create branch `feature/conflict-a` from `staging`. Edit the same v1.1.0 heading/paragraph in `RELEASE_NOTES.md`, commit on that branch.
3. Before merging A, create `feature/conflict-b` from the original `staging` commit. Edit the exact same lines differently and commit on B.
4. Open PR for branch A → `staging`; review and merge it.
5. Open PR for branch B → `staging`. GitHub should show **This branch has conflicts that must be resolved** if the edits overlap.
6. Click **Resolve conflicts** if GitHub offers it. In the browser conflict editor, keep both valid change descriptions, remove the conflict markers, click **Mark as resolved**, then **Commit merge**.
7. If GitHub does not offer the web conflict editor for that conflict, use the closest supported GitHub-only alternative: change the branches so the conflict is simple and try again, or have the branch owner update the same file using the GitHub editor after comparing the merged `staging` version, then create a fresh PR. Do not claim the second method is a conflict-editor resolution.
8. Screenshot the PR conflict banner, conflict editor with resolution, resolved commit and final merged PR.

GitHub's web conflict editor supports only certain text conflicts. Some conflicts (binary files, complex renames or unsupported merge cases) cannot be resolved in the browser. A local Git tool would normally be used, but that is excluded by your requirement.

## CI/CD with GitHub Actions
1. Confirm `.github/workflows/ci.yml` exists on `main` and `staging`.
2. Open **Actions** tab. If prompted, click **I understand my workflows, go ahead and enable them**.
3. Open **EduTrack CI** workflow. Push a commit or open a PR to trigger it.
4. Click the run and expand each job/step to inspect logs.
5. Expected: PHP syntax checks and repository smoke checks show green checkmarks.
6. Screenshot workflow summary and expanded log. Never fabricate a green run. If it fails, read the log, fix the source through GitHub's editor on a branch, and submit a new PR.

## Branch protection
1. Open **Settings → Rules → Rulesets → New ruleset → New branch ruleset** (or **Settings → Branches → Add branch protection rule**, depending on GitHub UI).
2. Name: `Protect main — EduTrack Static Library`.
3. Target branch: `main`.
4. Enable **Require a pull request before merging** and require one approval.
5. Enable **Require status checks to pass** and select `lint-and-verify` after the workflow has run at least once.
6. Enable **Block force pushes** and **Restrict deletions** if available.
7. Save/create ruleset and ensure enforcement is Active.
8. Screenshot the active rule.
Availability of rules and enforcement may depend on repository plan/visibility. If a setting is unavailable, document the limitation and use PR review plus restricted collaborator permissions as the fallback.

## GitHub Releases and v1.1.0
1. Merge the approved and tested `staging` changes to `main` through a final PR.
2. Confirm required review and Actions checks are green.
3. Open **Releases → Draft a new release**.
4. Create tag `v1.1.0` targeting the merged `main` commit; title `EduTrack v1.1.0`.
5. Describe CR-001, CR-002, CR-003 and explicitly state CR-004 remains deferred.
6. Publish release. Screenshot release page and tag.
7. Update the CSA board: CR-001/002/003 Closed; CR-004 remains Decided/Deferred.

## Evidence checklist
Capture genuine screenshots of:
- Repository homepage and collaborator list.
- `docs/SRS.md`, `docs/CI_Register.md`, `docs/SDD.md`, database schema.
- All three baseline tags/releases.
- `staging` and feature/hotfix branches.
- All four CR Issues and impact/approval comments.
- PRs, peer approvals, Actions checks and merge records.
- Actual conflict warning, browser resolution and merge.
- GitHub Actions run with expanded logs.
- Project board showing lifecycle statuses.
- Branch protection/ruleset.
- Final v1.1.0 release and Contributors page.

## Important GitHub-only limitations
- GitHub does not run a PHP/MySQL web application as a hosted production server. Use an institution-approved PHP/MySQL host for browser runtime demonstration; GitHub Actions provides automated checks only.
- GitHub Actions hosted runners execute workflow jobs in GitHub's infrastructure. No local environment is required.
- GitHub's web editor cannot resolve every merge conflict type.
- GitHub Projects UI and branch protection options can vary by plan, repository owner type and current interface.
- A GitHub Release/tag does not replace approval evidence; retain PRs, reviews, Issues and CI logs.
- The final PDF, Turnitin report and AI detection report must be assembled/generated and submitted through the lecturer's required Google Classroom workflow.
