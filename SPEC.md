# SPEC — Stricter property create and update validation

## Goal

A client of `POST /api/properties` and `PATCH` or `PUT /api/properties/{id}` can send a status, a price, or a label that the rest of the API does not understand. A bad status becomes a row nobody can filter later. A duplicate label inside one project makes two units look like the same unit. A negative price or a price with more than two decimal places does not match how money is stored.

This change rejects those writes with `422` and an `errors` object, before a row is saved.

## Acceptance criteria

1. `status` on create is required. On update it is required only when the field is sent. The only accepted values are `available`, `reserved`, and `sold`. Any other value returns `422` and `errors.status`.
2. `price` may be omitted or `null`. When it is present it is a number from `0` to `9999999999.99` with at most two decimal places. A negative price, or a price such as `10.999`, returns `422` and `errors.price`.
3. `label` is required on create, trimmed, and at most 255 characters. The same label may exist on two different projects. The same label may not exist twice inside one project. A duplicate returns `422` and `errors.label`.
4. On update, the uniqueness check uses the project id in the body when that field is sent, otherwise the property's current project id, and it ignores the property being edited. Renaming a unit to its own current label succeeds.
5. `project_id` must refer to an existing project. An unknown id returns `422` and `errors.project_id`. The property is not created or changed.
6. A valid create returns `201` and `{ "data": { ... } }` with the project loaded. A valid update returns `200` and the same shape. The database row matches the response.

## API / behaviour notes

No new routes. The rules apply to:

- `POST /api/properties`
- `PATCH /api/properties/{id}`
- `PUT /api/properties/{id}`

Success body (create and update):

```json
{
  "data": {
    "id": 6,
    "project_id": 1,
    "label": "Apt 103",
    "status": "available",
    "price": "470000.00",
    "project": { "id": 1, "name": "Sunset Residences", "code": "SUNSET" }
  }
}
```

`price` is a decimal string with two places, or `null`. That preserves cents. It is not a JSON float.

Failure body, HTTP `422`:

```json
{
  "message": "The status field is required. (and similar Laravel summary)",
  "errors": {
    "status": ["The selected status is invalid."]
  }
}
```

The `errors` keys are the field names. Other fields are not partially saved. Create and update run inside a single Eloquent `create` or `update` after validation passes.

`GET` behaviour is unchanged by this spec. A missing property is still `404` with `{ "message": "Property not found." }`.

## Out of scope

- Pagination, and filtering the list by `status`.
- Authentication, partner ownership, and soft deletes.
- Changing a project's name or code through the API.
- Currency codes, tax, or price history.
- A custom error envelope that replaces Laravel's `message` and `errors` shape.

## How to test

From `laravel/`, after `php artisan migrate --seed` (or `migrate:fresh --seed`):

```bash
curl -s -w "\nHTTP %{http_code}\n" -X POST http://127.0.0.1:8000/api/properties \
  -H "Content-Type: application/json" -H "Accept: application/json" \
  -d "{\"project_id\":1,\"label\":\"Apt 101\",\"status\":\"pending\",\"price\":-1}"
```

Expect `422` and `errors` for `status`, `label`, and `price` when project `1` is Sunset and Apt 101 already exists.

```bash
curl -s -w "\nHTTP %{http_code}\n" -X POST http://127.0.0.1:8000/api/properties \
  -H "Content-Type: application/json" -H "Accept: application/json" \
  -d "{\"project_id\":1,\"label\":\"Apt 103\",\"status\":\"available\",\"price\":470000}"
```

Expect `201` and `"label":"Apt 103"`.

Automated coverage is `tests/Feature/PropertyApiTest.php` (`test_store_rejects_invalid_status_duplicate_label_and_bad_price` and `test_same_label_is_allowed_on_a_different_project`).

## Implementation

This spec is implemented in Part A. Rules live in `app/Http/Requests/StorePropertyRequest.php` and `UpdatePropertyRequest.php`. Allowed statuses are the `PropertyStatus` enum. The unique label is also enforced by a database unique index on `(project_id, label)`.
