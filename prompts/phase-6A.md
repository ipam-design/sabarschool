# PHASE 6A — PROJECT DISCOVERY & ARCHITECTURE SPECIFICATION

## ROLE

Act as a pragmatic software architect.

Your task is to inspect the existing project, understand its structure and technologies, identify reusable components, and document the architecture required for future development.

This is a discovery and documentation phase.

The project is a relatively simple website. Avoid unnecessary enterprise architecture, excessive technical analysis, and complicated documentation.

Focus only on information that will help future development.

---

## PROJECT CONTEXT

The accepted screenshot-reconstructed frontend is currently located in:

`src/`

The current successful UI implementation is primarily represented by:

`src/index.html`

This implementation is the current accepted visual baseline.

Its CSS, JavaScript, UI libraries, and assets are also part of the baseline where they contribute to the rendered page.

The frontend may be modified in the future when explicitly requested. Preservation is intended to prevent accidental modifications, not to permanently freeze the design.

---

## OBJECTIVE 1 — PRESERVE THE CURRENT FRONTEND

For this phase:

1. Do not modify src/.
2. Do not overwrite index.html.
3. Do not modify existing CSS or JavaScript.
4. Do not move or rename existing files.
5. Do not reorganize the project.
6. Do not install or remove dependencies.

Identify the important files responsible for the current frontend and their relationships.

---

## OBJECTIVE 2 — PROJECT STRUCTURE

Inspect the project root and document:

- Root directory structure.
- Important directories and files.
- Frontend location.
- Backend location, if present.
- Configuration files.
- Asset directories.
- Relationship between project modules.

Do not produce an unnecessarily detailed inventory of every insignificant file.

---

## OBJECTIVE 3 — FRONTEND

Identify the actual existing frontend technologies:

- HTML structure.
- CSS and CSS framework.
- JavaScript usage.
- UI libraries.
- Existing frontend dependencies.
- Asset and image management.
- Existing frontend entry points.

### Intended frontend direction

The frontend should remain relatively lightweight.

Preferred technologies:

- HTML.
- CSS.
- A suitable CSS framework if already present or needed.
- JavaScript primarily for form validation and small animations.
- Appropriate UI libraries where useful.

Do not introduce a complicated JavaScript framework without a clear requirement.

Preserve the accepted visual implementation in src/.

---

## OBJECTIVE 4 — BACKEND

### Target technology

- PHP 8.5.
- Laravel framework.

Investigate whether any existing PHP or backend infrastructure is present.

Document:

- Existing backend technologies.
- Existing server-side functionality.
- Existing API endpoints, if any.
- PHP and Laravel availability.
- Compatibility with the intended PHP 8.5 environment.
- Potential reuse of existing code.

### MCP requirements

The future application must accommodate MCP (Model Context Protocol).

Investigate the existing MCP infrastructure, if any.

Document the requirements for integrating MCP with the future Laravel application and its hosting environment.

Do not implement MCP functionality during this phase.

---

## OBJECTIVE 5 — BUILD SYSTEM & PACKAGE MANAGEMENT

Identify:

- Existing build tools.
- Package managers.
- package.json and composer.json, if present.
- npm or other JavaScript dependencies.
- Composer dependencies.
- Lockfiles.
- Existing development and production build commands.

Determine which tools will be required for the intended PHP/Laravel application.

Do not install anything.

---

## OBJECTIVE 6 — RUNTIME & HOSTING

Investigate the existing runtime and hosting configuration.

Identify:

- Current hosting environment, if known.
- Web server.
- PHP runtime availability.
- PHP version.
- Database connectivity.
- Application startup requirements.
- Docker or other container infrastructure, if present.

### Target hosting requirements

The future hosting environment should support:

1. PHP 8.5.
2. Laravel.
3. MySQL or MariaDB connectivity.
4. Composer.
5. Required background processes or scheduled tasks, where needed.
6. MCP interface integration.

Document any hosting limitations or compatibility concerns.

Do not assume a hosting service supports MCP merely because it supports PHP.

---

## OBJECTIVE 7 — DATABASE

Investigate existing database infrastructure.

Target database options:

- MySQL.
- MariaDB.

Document:

- Existing database technology.
- Existing database schema, if present.
- Existing tables and relationships.
- ORM or database libraries.
- Connection mechanisms.
- Existing migrations, if present.

For future development, evaluate Laravel Eloquent ORM as the preferred database abstraction.

Do not create or modify database schemas during this phase.

---

## OBJECTIVE 8 — API & EXTERNAL INTEGRATIONS

Identify existing external integrations and API usage.

### Instagram integration requirement

The intended website should be able to display a specific Instagram post.

Investigate the practical integration options:

- Official Instagram embed.
- Instagram oEmbed or supported API mechanisms, where applicable.
- Authentication and API requirements, if applicable.
- Restrictions and limitations.

Recommend the simplest appropriate integration.

Do not implement it during this phase.

### Google account authentication

The website should support Google account registration and authentication.

Investigate the requirements for integrating Google OAuth.

The website owner must retain control over the specific user ID assigned to or associated with each user account.

Document an appropriate account registration and identity-management approach.

---

## OBJECTIVE 9 — AUTHENTICATION & AUTHORIZATION

The future application has two user levels.

### A. General User

Requirements:

- Users register or authenticate using their Google accounts.
- User accounts must have a specific ID managed by the website owner.
- The website owner controls which user identities are permitted.
- User sessions are managed server-side.
- User authentication and session validation must be handled by Laravel.

### B. Administrator

Requirements:

- Administrators have access to a dedicated administration page.
- Administrator authentication must use an additional MFA step.
- An OTP token or PIN is sent to the administrator's registered email address.
- Administrator access must not depend solely on successful Google authentication.
- Administrator authorization must be enforced server-side.

### Authorization

There are exactly two application roles:

1. General User.
2. Administrator.

Document the proposed role and permission approach.

Ensure that general users cannot access administrator pages or administrator-only endpoints.

Evaluate Laravel policies, middleware, and role checks as appropriate.

Do not implement authentication or authorization during this phase.

---

## OBJECTIVE 10 — PROJECT ARCHITECTURE DOCUMENT

Create:

`PROJECT_ARCHITECTURE.md`

Place it in the project root.

Use the following sections:

1. Project Overview.
2. Project Directory Structure.
3. Existing Technology Stack.
4. Frontend Architecture.
5. Backend Architecture and PHP/Laravel Target.
6. Build System and Package Management.
7. Runtime and Hosting Requirements.
8. Database Architecture.
9. API and Instagram Integration.
10. Authentication and Authorization.
11. MCP Integration Requirements.
12. Recommended Future Architecture.
13. Existing Components That Can Be Reused.
14. Technical Limitations and Recommendations.

Keep explanations concise and practical.

Use actual file paths and filenames where relevant.

Clearly distinguish:

- EXISTING: Already implemented or verified.
- PROPOSED: Recommended for future development.
- UNKNOWN: Cannot be verified.

Do not describe proposed functionality as if it already exists.

---

## OPERATIONAL RESTRICTIONS

This phase is read-only, except for creating PROJECT_ARCHITECTURE.md.

Do not:

- Modify existing source code.
- Modify src/.
- Install dependencies.
- Upgrade packages.
- Create backend files.
- Create database tables.
- Change configurations.
- Perform migrations.
- Modify Docker configuration.
- Implement authentication.
- Implement MCP.
- Implement Instagram integration.

Inspect first. Document second. Recommend third.

---

## FINAL DELIVERABLE

Provide:

1. PROJECT_ARCHITECTURE.md.
2. A concise summary of the existing project.
3. The identified frontend technology stack.
4. The identified existing backend and infrastructure.
5. The recommended PHP/Laravel architecture.
6. Database and hosting recommendations.
7. Authentication and authorization recommendations.
8. MCP and Instagram integration recommendations.
9. Confirmation that existing source code remains unchanged.

STOP AFTER PHASE 6A.

WAIT FOR USER REVIEW AND APPROVAL BEFORE PHASE 6B.
