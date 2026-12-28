# Reference data and checklist

## Required projects

| code | name |
| --- | --- |
| SUNSET | Sunset Residences |
| RIDGE | Ridge Estate |

## Required properties

| project | label | status | price |
| --- | --- | --- | --- |
| SUNSET | Apt 101 | available | 450000 |
| SUNSET | Apt 102 | reserved | 460000 |
| SUNSET | Penthouse A | available | 1200000 |
| RIDGE | Lot 7 | sold | 890000 |
| RIDGE | Apt 205 | available | 520000 |

Seed with `updateOrCreate` on `projects.code` and `firstOrCreate` on `(project_id, label)`. Do not rename these labels or codes.

## How the API works (defend in interview)

A request hits `laravel/public/index.php`, boots `bootstrap/app.php`, and loads `routes/api.php` under the `/api` prefix (so `Route::get('/projects')` is `GET /api/projects`).

```
Client → routes/api.php → Controller → (FormRequest on writes) → Eloquent → JsonResource → { "data": ... }
```

| Layer | File | Role |
| --- | --- | --- |
| Routes | `routes/api.php` | Maps HTTP methods to controllers. `{property}` is route-model binding: Laravel loads `Property` by primary key or returns 404. |
| Bootstrap | `bootstrap/app.php` | API routes get JSON error bodies. Failed model binding becomes `{ "message": "Property not found." }` at 404. |
| Reads | `ProjectController`, `PropertyController@index/show` | Query via Eloquent only (no raw SQL from user input). Optional `?project_id=` on the property list is validated with `exists:projects,id` so a bogus id is **422**, not an empty list. |
| Writes | `StorePropertyRequest`, `UpdatePropertyRequest` | All create/update rules live here. Invalid input never reaches the controller action — Laravel responds with **422** and `errors`. |
| Domain | `PropertyStatus` enum + `Property` casts | Only `available`, `reserved`, `sold` are accepted (`Rule::enum`). Status is stored as a string column but used as an enum in PHP. |
| Money | `Property` `decimal:2` cast | Price is kept as a fixed-scale decimal in the DB and JSON (e.g. `"450000.00"`), not a float, so cents are not rounded away. |
| Uniqueness | Migration `unique(['project_id', 'label'])` + `Rule::unique` | Label is unique **per project**, not globally. Same label on SUNSET and RIDGE is allowed. Update uses `ignore($property->id)` and the project id from the body if sent, else the row’s current project. |
| Responses | `PropertyResource`, `ProjectResource` | Every success payload is wrapped in `data`. Nested `project` appears only when `load('project')` or `with('project')` ran. `properties_count` only when `withCount('properties')` ran. |
| Seed | `BwpAssessmentReferenceSeeder` | Idempotent: re-seeding does not duplicate rows or change assessment IDs arbitrarily. |

**Verify:** from `laravel/`, run `php artisan test`. Use the curl examples in the repo root `README.md` for manual checks.

## Acceptance checklist

- [ ] `projects` and `properties` migrations exist, with a foreign key and timestamps.
- [ ] Property belongs to Project. Project has many Properties.
- [ ] `GET /api/projects` returns both codes and a property count.
- [ ] `GET /api/properties` returns the five rows. `?project_id=` limits them.
- [ ] `GET /api/properties/{id}` includes the project. An unknown id is 404.
- [ ] `POST` validates and returns 201. Invalid input returns 422 with `errors`.
- [ ] `PUT` and `PATCH` update. `DELETE` removes the row.
- [ ] Status is only `available`, `reserved`, or `sold`.
- [ ] Price is nullable, non-negative, at most two decimal places.
- [ ] Label is unique inside one project and allowed to repeat on another.
- [ ] `php artisan test` passes.
- [ ] Root README tells a reviewer to `cd laravel` before install, migrate, seed, and serve, and includes one GET curl and one POST curl.