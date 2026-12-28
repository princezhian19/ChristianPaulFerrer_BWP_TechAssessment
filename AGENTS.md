# Agent notes for this assessment

Work from the repository root. The Laravel app is in `laravel/`. Do not add domain tables beyond `projects` and `properties` unless the brief changes.

- A project is a development (`SUNSET`, `RIDGE`). A property is one sellable unit inside it.
- Keep the reference seed exact: two projects and five properties, as in `database/seeders/BwpAssessmentReferenceSeeder.php`.
- JSON success bodies use `{ "data": ... }`. Validation failures stay Laravel's `422` shape with `errors`. A missing property is `404` and `{ "message": "Property not found." }`.
- Validate writes in form requests. Status is only `available`, `reserved`, or `sold`. Price is nullable, `0` or greater, at most two decimal places. A label is unique per project.
- Do not invent authentication, pagination, or a Blade UI for Part A.
- Do not commit `.env` or real secrets. Use `.env.example`.
- After a behaviour change, run `php artisan test` from `laravel/` and update the curl examples in the root `README.md` if a response changed.
- Record AI help in `part_d/AI_DISCLOSURE.md`.

The project skill for this workflow is `.cursor/skills/property-api-engineer/SKILL.md`.
