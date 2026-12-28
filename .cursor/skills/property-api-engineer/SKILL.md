---
name: property-api-engineer
description: >-
  Builds and reviews a Laravel JSON API for property-development projects and
  sellable properties (units, lots, villas), including migrations, Eloquent
  relationships, form-request validation, seed data, and curl checks. Use when
  the user mentions Blue Wealth, a Project and Property API, property status
  available/reserved/sold, the BWP technical assessment, or a legacy PHP
  property listing that needs a security review.
---

# Property API engineer

Use this skill for a small property-development API: one project has many properties. Stay inside that model unless the user expands the brief.

## Domain

- **Project** — a development or estate. Fields: `id`, `name` (required), `code` (unique, nullable).
- **Property** — one sellable unit inside a project. Fields: `id`, `project_id`, `label`, `status`, `price` (nullable decimal), timestamps.
- Status values are only `available`, `reserved`, and `sold`.
- A Property belongs to a Project. A Project has many Properties.

Read [reference.md](reference.md) for the required seed rows and the acceptance checklist before changing data or routes.

## Request flow

1. `public/index.php` boots `bootstrap/app.php`.
2. `routes/api.php` is mounted at `/api`.
3. The router matches the method and path. `{property}` is the numeric id and resolves the `Property` model.
4. A form request validates the body. Failure stops here with `422` and `errors`.
5. The controller calls Eloquent. It does not assemble SQL from request strings.
6. An API resource returns `{ "data": ... }`. A missing model becomes `404` with `{ "message": "Property not found." }`.

## Implementation rules

- Put write rules in form requests, not only in the controller.
- Return money as a two-place decimal string, or `null`. Do not cast price to float.
- Unique label is per project, enforced in validation and by a unique index on `(project_id, label)`.
- The same label on two projects is valid.
- List endpoints accept an optional `project_id`. An unknown id is `422`, not an empty list.
- Include `properties_count` on `GET /api/projects`.
- Load `project` on `GET /api/properties/{id}` and on create/update responses.
- Do not add auth, pagination, extra tables, or a UI unless the user asks.
- Keep the reference seeder's project codes, names, labels, statuses, and prices exact. Register it from `DatabaseSeeder`.

## Routes

| Method | Path | Success |
| --- | --- | --- |
| GET | `/api/projects` | 200, `{ "data": [ ... ] }` |
| GET | `/api/properties` | 200, optional `?project_id=` |
| GET | `/api/properties/{id}` | 200 with `project`, or 404 |
| POST | `/api/properties` | 201, or 422 |
| PUT, PATCH | `/api/properties/{id}` | 200, or 422, or 404 |
| DELETE | `/api/properties/{id}` | 200 `{ "data": { "id", "deleted": true } }`, or 404 |

## After each change

1. From `laravel/`: `php artisan test`.
2. If seed or schema changed: `php artisan migrate:fresh --seed` and confirm two projects and five properties.
3. If a response field changed, update the root `README.md` curl examples.
4. If AI wrote the change, add a line to `AI_DISCLOSURE.md`.

## Legacy PHP review

When the task is a review of old PHP that lists or updates properties:

- Name each issue: injection, the loop variable reused for every row, N+1 queries, XSS, missing auth, and an update that always returns success.
- Fix it in one PHP file with prepared statements, an allow-list of statuses, escaped HTML, and the partner id taken from the authenticated user.
- Add a `php` demo that fails if a malicious status string can change the query.

## Examples

**Create a unit**

`POST /api/properties` with `{ "project_id": 1, "label": "Apt 103", "status": "available", "price": 470000 }` → `201` and `data.project.code`.

**Reject a duplicate**

The same label and `project_id` as an existing row → `422` and `errors.label`. The same label on another project → `201`.

**Reject a bad status**

`"status": "pending"` → `422` and `errors.status`. No row is written.
