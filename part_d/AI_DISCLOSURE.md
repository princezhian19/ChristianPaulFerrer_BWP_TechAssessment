# AI disclosure

AI was used on this submission. I am responsible for reading, running, and explaining every part of it. I reviewed all AI-assisted work and can explain my choices in an interview.

## Tools used

- **Cursor**, with the Grok coding assistant (Grok 4.7), December 2026.
- No other AI tools were used for this assessment pack.

## Which parts, and roughly what for

| Part | AI role |
| --- | --- |
| **A** | Scaffold Laravel app, models, migrations, form requests, API resources, routes, reference seeder, feature tests, run instructions. |
| **B** | Review legacy controller, issue list, fixed PHP file, demo checks. |
| **C** | Draft and polish the three written answers in `part_c/written_answers.md`; I reviewed them before submit. |
| **D** | Draft `SPEC.md`, this disclosure, and `ux_improvements.md`; align Part D folder with the brief. |
| **Project rules** | Draft `AGENTS.md` and `.cursor/skills/property-api-engineer/` so later edits follow the same API conventions. |

## What I asked for, kept, changed, or rejected

- **Asked** for a submission that meets the exam routes, the exact Sunset and Ridge seed, and an explanation of the request flow.
- **Kept** Laravel's normal pieces: Eloquent relationships, form requests, `{ "data": ... }` API resources, `422` validation, and `404` for a missing model.
- **Kept** one Part D improvement only: stricter create and update validation (allowed status, price bounds, unique label per project). It is **implemented** in Part A, not only specified.
- **Rejected** authentication, pagination, a status filter on `GET /api/properties`, Blade pages, and extra domain tables beyond `projects` and `properties`.
- **Rejected** returning `price` as a JSON float. Money is stored as `decimal(12, 2)` and returned as a two-place string so cents are not rounded by floating point.
- **Rejected** a hand-written SQL layer in Part A. Queries go through Eloquent. Part B uses PDO prepared statements because that snippet is not a Laravel app.

## How I verified the result

- `php artisan test` from `laravel/`.
- `php part_b/fixed_partner_properties.php`.
- `php artisan migrate:fresh --seed`, then `curl` against `php artisan serve` for list, filtered list, create, rejected create, update, and delete.
- Compared seeded labels, statuses, and prices with `BwpAssessmentReferenceSeeder.php`.
- Read diffs and PHPDoc added for interview defence; ran tests again after validation changes.

## Risks or mistakes caught

- **Laravel version.** `composer create-project` installed Laravel 13. The brief allows 10+ and mentions 11 or 12 as examples. The README records the exact version so a reviewer is not surprised.
- **Update uniqueness.** An early draft of the update rule could treat a property's own label as a duplicate. The unique rule now ignores the current id; the feature test updates Apt 101 without forcing a new label first.
- **No API auth.** Matches the brief; not safe to expose as a public production API without adding authentication and authorization.