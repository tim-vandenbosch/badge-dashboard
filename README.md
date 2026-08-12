# Badge Dashboard

A simple, self-hosted dashboard for tracking GitHub Actions workflow badges across
multiple projects. Built with **CodeIgniter 4** + **CodeIgniter Shield** (auth) +
**jQuery** (async form handling, animations) + **MySQL**.

Each user manages their own tree of **projects → categories → badges**. A badge
displays the live status of a GitHub Actions workflow by rendering the standard
GitHub badge image:

```html
<a href="https://github.com/OWNER/REPO/actions/workflows/FILE">
  <img src="https://github.com/OWNER/REPO/actions/workflows/FILE/badge.svg" alt="LABEL">
</a>
```

---

## Requirements

- PHP **8.2+** with extensions: `intl`, `mbstring`, `mysqli`, `json`, `xml`
- Composer 2.x
- MySQL 5.7+ / 8.0+ (or MariaDB 10.3+)

---

## Setup

```bash
# 1. Install PHP dependencies (downloads CodeIgniter 4 + Shield)
composer install

# 2. Create the database
mysql -uroot -e "CREATE DATABASE badge_dashboard CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 3. Copy the env template and adjust if needed
cp .env.example .env
# (defaults are already: host=127.0.0.1, user=root, pass=empty, db=badge_dashboard)

# 4. Run all migrations (creates Shield tables + your own)
php spark migrate --all

# 5. Seed a demo user + a sample project/category/badge
php spark db:seed DemoSeeder

# 6. Start the dev server
php spark serve --host=127.0.0.1 --port=8080
```

Then open <http://127.0.0.1:8080/> and log in with the seeded credentials:

```
demo@example.com / password1234
```

You can also register a new account from the login page — every new user gets
their own empty project tree.

---

## Concepts

| Level     | Fields                                                                                   |
|-----------|------------------------------------------------------------------------------------------|
| Project   | `name`, `github_owner`, `github_repo` (e.g. `e-torch-eu`, `sapp`)                        |
| Category  | `name` (e.g. `CI`, `Deployments`, `Security`)                                            |
| Badge     | `label` (display text, e.g. `Production build`), `workflow_file` (e.g. `production.yml`) |

All three are scoped to the logged-in user. One user's data is invisible to
others.

---

## Adding things

From the dashboard:

- **Add project** — fill in name + GitHub owner + repo. The form submits via
  fetch (jQuery) and the new card slides in without a page reload.
- Inside a project card: **Add category** — fill in a name. Categories appear
  under their project.
- Inside a category: **Add badge** — fill in a label and the workflow file name
  (the part after `.github/workflows/`, including the `.yml`). The new badge
  appears immediately with the live GitHub status image.

To delete or edit a project/category/badge, use the pencil / trash icons on each
row.

---

## How the badge URL is built

Given a project `(github_owner=OWNER, github_repo=REPO)` and a badge
`(workflow_file=FILE)`, the rendered HTML is:

```html
<a href="https://github.com/OWNER/REPO/actions/workflows/FILE">
  <img src="https://github.com/OWNER/REPO/actions/workflows/FILE/badge.svg" alt="LABEL">
</a>
```

So a badge with `workflow_file = production.yml` for project `e-torch-eu/sapp`
renders as the exact example from the GitHub Actions docs. You can verify
any badge by visiting the `actions/workflows/FILE/badge.svg` URL directly.

---

## Project layout

```
app/
  Config/
    Auth.php, AuthGroups.php, AuthToken.php   ← CodeIgniter Shield
    Routes.php                                ← your routes
    Filters.php                               ← aliases: 'session' = SessionAuth
  Controllers/
    DashboardController.php
    ProjectsController.php
    CategoriesController.php
    BadgesController.php
  Database/
    Migrations/2026-08-11-1200xx_CreateXxxTable.php
    Seeds/DemoSeeder.php
  Models/
    ProjectModel.php, CategoryModel.php, BadgeModel.php
  Views/
    layout.php
    dashboard/index.php
    projects/{index,_card,_form,_form_fields}.php
    categories/{index,_block,_form,_form_fields}.php
    badges/{index,_form,_form_fields,_row}.php
public/
  assets/js/
    jquery.min.js     ← jQuery 3.7.1 (vendored, not hotlinked)
    dashboard.js      ← async form submit + animations
```

---

## CI / CD

Three GitHub Actions workflows are configured under `.github/workflows/`:

| File | Trigger | What it does |
| --- | --- | --- |
| `ci.yml` | push to `feature/*`, `bugfix/*`, `hotfix/*`, `release/*`, `copilot/*`; PRs against `main`/`acceptance`/`production` | Spins up PHP 8.4 + MySQL 8, validates composer, runs the PHPUnit test suite (`composer test`), syntax-checks every PHP file under `app/`. |
| `acceptance_deploy.yml` | push to `acceptance` branch | Same build as CI (dependencies only, no tests). FTP deploy step is present but commented out — uncomment and add `FTP_HOST_ACC` / `FTP_USER_ACC` / `FTP_PASS_ACC` secrets to ship to an acceptance server. |
| `production.yml` | push to `production` branch | Production build with `--no-dev`, no test step. FTP deploy step present but commented out — wire up `FTP_HOST` / `FTP_USER` / `FTP_PASSWORD` secrets to ship live. |

Branch convention: `feature/<slug>`, `bugfix/<slug>`, `hotfix/<slug>`, `release/<slug>`,
`copilot/<slug>` for development. Promotion to acceptance / production happens by
merging into the `acceptance` or `production` long-lived branches.

---

## Security

- Authentication: **CodeIgniter Shield** (email + password, session-based).
- CSRF: enabled by default; every form includes `csrf_field()` and AJAX requests
  carry the token.
- Authorization: every controller query is scoped by `auth()->id()` — users can
  only see/modify their own projects, categories, and badges.
- The `.env` file (with DB credentials) is git-ignored. Use `.env.example` as
  the template.

---

## License

MIT (same as CodeIgniter 4).
