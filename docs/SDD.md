# Software Design Description (SDD)
**Configuration Item:** CI-DES-001 | **Version:** 1.0.0 | **Status:** Proposed for group approval

## 1. Architecture
EduTrack uses a simple three-layer PHP web structure:
1. Presentation: PHP pages in `src/` render HTML forms and views.
2. Application: `src/bootstrap.php` centralizes session, authorization, CSRF, escaping and page helpers.
3. Data: MySQL tables defined in `database/schema.sql`; PDO prepared statements provide access.

```mermaid
flowchart TD
  Browser[Student or Admin Browser] --> Pages[PHP Page Controllers]
  Pages --> Helpers[Bootstrap and Security Helpers]
  Helpers --> DB[(MySQL Database)]
  Actions[GitHub Pull Requests] --> CI[GitHub Actions Checks]
  CI --> Review[QA Review and Merge]
```

## 2. Use-case model
```mermaid
flowchart LR
  Student((Student)) --> Register[Register]
  Student --> Login[Sign in]
  Student --> Portfolio[Create and view portfolio]
  Student --> Assessments[View own assessments]
  Student --> Logout[Sign out]
  Admin((Administrator)) --> AdminView[View account overview]
```

## 3. Entity relationship model
```mermaid
erDiagram
  USERS ||--o{ PORTFOLIO_ITEMS : owns
  USERS ||--o{ ASSESSMENTS : receives
  USERS {
    bigint id PK
    varchar name
    varchar email UK
    varchar password_hash
    enum role
  }
  PORTFOLIO_ITEMS {
    bigint id PK
    bigint user_id FK
    varchar title
    text description
  }
  ASSESSMENTS {
    bigint id PK
    bigint user_id FK
    varchar title
    decimal score
    text feedback
  }
```

## 4. Security design
Passwords use `password_hash`/`password_verify`; SQL uses PDO prepared statements; output is escaped; CSRF tokens protect POST forms; sessions regenerate on login; role checks protect administration. Deployment must use HTTPS, secure cookie settings, least-privilege database credentials and backups. Production hardening and independent security testing remain outside this student prototype.

## 5. Deployment/configuration
Runtime configuration is supplied through environment variables or an untracked `config/database.local.php`. `config/database.example.php` contains non-secret defaults. Never store credentials in the repository.
