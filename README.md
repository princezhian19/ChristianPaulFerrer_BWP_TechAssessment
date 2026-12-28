# Blue Wealth Property — technical assessment

**Name:** Christian Paul Ferrer

**Date:** 28 December 2026.

**Time spent:** 3 Hours - Honest coding, reviewing, AI-assisted development, documentation, and dedication for the assessment.

**Stack:** PHP 8.3.38, Laravel 13.11 (framework 13.49). The brief asks for Laravel 10 or newer and says 11 or 12 are fine. Laravel 13 is what `composer create-project` installed, and it meets the 10+ requirement.

**AI tools:** Cursor with Grok 4.7. Details are in `part_d/AI_DISCLOSURE.md` (copy also at repository root).

**Assumptions:** SQLite is the database, so a reviewer does not need MySQL. The API has no authentication, which matches the brief. Price is returned as a two-place decimal string. Part D's chosen improvement (stricter create and update validation) is implemented.

Reviewers should `cd laravel` before `composer install`, `php artisan migrate`, `php artisan db:seed`, and `php artisan serve`.

## Layout

```
README.md
AGENTS.md
part_b/REVIEW.md
part_b/fixed_partner_properties.php
part_c/written_answers.md
part_d/SPEC.md
part_d/AI_DISCLOSURE.md
part_d/ux_improvements.md
laravel/          ← Part A
```

Root-level `SPEC.md`, `AI_DISCLOSURE.md`, and `ux_improvements.md` are identical copies of the files in `part_d/`. The brief lists Part D under `part_d/`; either path is fine for reviewers.

The original exam HTML and the reference seeder stay at the root. The seeder that actually runs is `laravel/database/seeders/BwpAssessmentReferenceSeeder.php`.

## How a request flows

A project is a whole development, such as Sunset Residences (`SUNSET`). A property is one unit inside that development, such as Apt 101, with a status of `available`, `reserved`, or `sold`.

1. `php artisan serve` listens on port 8000. A request to `/api/properties` enters `laravel/public/index.php`.
2. `bootstrap/app.php` loads `routes/api.php` under the `/api` prefix.
3. The router picks the controller method. A URL like `/api/properties/1` loads the `Property` model. If that id does not exist, the app returns `404` and `{ "message": "Property not found." }`.
4. Create and update pass through a form request first. Invalid JSON never reaches the database. Laravel returns `422` and an `errors` object.
5. The controller uses Eloquent. `Property` belongs to `Project`. `Project` has many `Property` rows. The foreign key is `properties.project_id`.
6. An API resource turns the model into JSON wrapped in `data`. List routes return `data` as an array. A single property includes its `project`.

`GET /api/projects` adds `properties_count` with a count query, not by loading every unit. `GET /api/properties?project_id=1` adds a `where` on that foreign key. An unknown `project_id` is `422`.

The seeder writes the two required projects with `updateOrCreate` on `code`, then the five properties with `firstOrCreate` on project and label. Running `php artisan db:seed` again does not duplicate them.

## Run Part A

Requires PHP 8.2+ with `pdo_sqlite`, `mbstring`, `openssl`, `tokenizer`, `xml`, and `fileinfo`, plus Composer.

### If you see `php: command not found` (Windows)

PHP may be installed (for example via `winget install PHP.PHP.8.3`) but not visible in **Git Bash** until you **close and reopen** the terminal. Until then, from the `laravel` folder use:

```bash
./serve.sh          # start API at http://127.0.0.1:8000
./artisan.sh test
./artisan.sh migrate --seed
```

In **Command Prompt** or **PowerShell**, from `laravel`:

```bat
serve.cmd
```

Or add PHP to this shell session (Git Bash), then use `php artisan` as usual:

```bash
export PATH="/c/Users/$USER/AppData/Local/Microsoft/WinGet/Packages/PHP.PHP.8.3_Microsoft.Winget.Source_8wekyb3d8bbwe:$PATH"
```

### Normal setup (when `php -v` works)

```bash
cd laravel
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Use `cp .env.example .env` on macOS or Linux. `migrate --seed` runs `DatabaseSeeder`, which calls the reference seeder. To rebuild from scratch:

```bash
php artisan migrate:fresh --seed
```

API base URL: `http://127.0.0.1:8000`

Tests:

```bash
php artisan test
```

### Verify each endpoint

Seeded ids start at 1 for Sunset and 2 for Ridge when the database is fresh. Apt 101 is property `1`.

List projects (read):

```bash
curl -s -H "Accept: application/json" http://127.0.0.1:8000/api/projects
```

Expect `200` and two objects, `SUNSET` with `properties_count` 3 and `RIDGE` with `properties_count` 2.

List properties, then only Sunset:

```bash
curl -s -H "Accept: application/json" http://127.0.0.1:8000/api/properties
curl -s -H "Accept: application/json" "http://127.0.0.1:8000/api/properties?project_id=1"
```

One property, including its project:

```bash
curl -s -H "Accept: application/json" http://127.0.0.1:8000/api/properties/1
```

Create (write). Expect `201`:

```bash
curl -s -w "\nHTTP %{http_code}\n" -X POST http://127.0.0.1:8000/api/properties \
  -H "Content-Type: application/json" -H "Accept: application/json" \
  -d "{\"project_id\":1,\"label\":\"Apt 103\",\"status\":\"available\",\"price\":470000}"
```

The same command a second time, or a status of `pending`, returns `422` and `errors`.

Update and delete:

```bash
curl -s -X PATCH http://127.0.0.1:8000/api/properties/1 \
  -H "Content-Type: application/json" -H "Accept: application/json" \
  -d "{\"status\":\"reserved\"}"

curl -s -X DELETE http://127.0.0.1:8000/api/properties/6 \
  -H "Accept: application/json"
```

`PUT` accepts the same JSON body as `PATCH`. Delete returns `{ "data": { "id": 6, "deleted": true } }`.

## Part B

```bash
php part_b/fixed_partner_properties.php
```

The issue list is `part_b/REVIEW.md`.

## Parts C and D

- `part_c/written_answers.md` — Part C written answers (`Q1`, `Q2`, `Q3`). Part B stays in `part_b/`. Part C was AI-drafted and reviewed before submit; see `part_d/AI_DISCLOSURE.md`.
- `part_d/SPEC.md` (and root `SPEC.md`) — stricter validation (Part D), **implemented** in the API.
- `part_d/AI_DISCLOSURE.md` (and root `AI_DISCLOSURE.md`)
- `part_d/ux_improvements.md` (and root `ux_improvements.md`)

## Incomplete on purpose

- No login and no partner ownership on the API.
- No pagination and no `?status=` filter. Those were the other Part D options. Validation was the one that was built.

## Packaging a ZIP for HR

Name the archive `ChristianPaulFerrer_BWP_TechAssessment.zip` unless HR asked for a different name.

**Do not include** (reviewers recreate these from the README steps):

- `laravel/.env` — use `laravel/.env.example` only; run `php artisan key:generate` locally.
- `laravel/vendor/` — run `composer install` in `laravel/`.
- `laravel/database/database.sqlite`, `laravel/.phpunit.result.cache`, and cached files under `laravel/storage/framework/` (views, sessions, etc.).

Including `laravel/vendor/` is optional; it works but makes a very large ZIP. The exam HTML, reference seeder at the root, and `.cursor/` (if present) are fine to include.
