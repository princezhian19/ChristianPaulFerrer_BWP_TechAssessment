# Part B — Legacy code review

The snippet is a CodeIgniter 2-style controller with two actions: list properties for a partner, and update a property status. The replacement is `fixed_partner_properties.php`. Run it with `php part_b/fixed_partner_properties.php`. It uses an in-memory SQLite database and exits with an error if the checks fail.

## Issues and how the fix addresses them

- **SQL injection on the project lookup.** `project_id` is concatenated into SQL. A crafted id can change the query. The fix uses a single prepared statement with bound parameters.
- **SQL injection on the status update.** `status` and `id` are concatenated into `UPDATE`. The fix binds both values and only allows `available`, `reserved`, and `sold`.
- **The project name on every list item is wrong.** `$p` is overwritten on each loop, then the HTML loop uses that last `$p` for every row. A unit in Sunset can be printed with Ridge's name. The fix selects `projects.name` on the same row as the property, so each item carries its own project.
- **The list loads every property, then filters in PHP, and runs one query per row.** That is an N+1 query and it gets slower as the table grows. The `partner_id` check and the label search belong in SQL. The fix is one `JOIN` with both filters in the `WHERE` clause.
- **Missing query parameters.** `$_GET['partner_id']` and `$_GET['q']` are read with no `isset` check. A missing `q` makes `stripos` warn, and a missing partner id is an undefined index. The same pattern appears on `quick_update_status` with `$_POST['id']` and `$_POST['status']`. The fixed functions take typed arguments from validated input. An empty search matches every label for that partner.
- **Loose comparison on partner id.** `$row->partner_id == $partner_id` compares a database value to a raw query string, so PHP type juggling can surprise you. The fix compares integers in SQL with a bound `:partner_id`.
- **Anyone can pass any partner id.** The id comes from the query string, so one partner can read another's rows. The fixed function expects the id of the partner who is already signed in. The HTTP layer must take that id from the session, not from `$_GET`.
- **Cross-site scripting.** `partner_id`, `label`, and the project name are echoed into HTML. A label such as `<script>...` runs in the browser. The renderer escapes every value with `htmlspecialchars`.
- **The update always reports success.** `ok: true` is printed even when the id does not exist or the query fails. The fix checks `rowCount()` and throws when no row was updated. It also sets the PDO error mode to exceptions.
- **The update has no status allow-list.** Any string can be stored. The fix rejects anything outside `available`, `reserved`, and `sold` before it touches the database.
- **Logging the whole query string.** `error_log(print_r($_GET, true))` can store tokens or personal data in a log file. The fixed functions do not log the request. If an audit line is needed, log the authenticated partner id and the route, not the raw query.
- **HTML and SQL live in the controller.** The list sets `Content-Type: text/html` and builds markup beside the query. The update returns JSON with no content type. The fix splits three steps: query, render HTML, update status. The caller chooses the content type.
- **Deleted rows and `SELECT *`.** The original selects every column, including columns the page does not show. The fix selects only `id`, `label`, and the project name, and it keeps `deleted = 0` in the query.
- **No CSRF or auth check on the POST.** A CodeIgniter app of this era still needs the framework's CSRF protection and an auth filter on `quick_update_status`. Those belong on the controller. This file does not re-implement CodeIgniter; it removes the unsafe query so that filter has a safe method to call.

## What the demo checks

- Partner 10 searching for `apt` gets Apt 101 and Sunset Residences, not Ridge Estate.
- A label containing `<script>` is escaped, and `&` in a project name is escaped.
- A status of `sold'; DROP TABLE properties; --` is rejected, and the table is still there.
- A normal status change to `reserved` is stored.
- Updating a non-existent id throws instead of returning `ok: true`.
