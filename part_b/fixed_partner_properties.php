<?php

/**
 * Part B — fixed partner property listing and status update.
 *
 * The original CodeIgniter-style controller is reviewed in REVIEW.md.
 * This file keeps the same two jobs (list a partner's properties, update a status)
 * and can be run on its own: php part_b/fixed_partner_properties.php
 *
 * The database handle is passed in. Nothing reads $_GET or $_POST, and nothing
 * concatenates request data into SQL.
 */

declare(strict_types=1);

const ALLOWED_STATUSES = ['available', 'reserved', 'sold'];

/**
 * @return list<array{id: int, label: string, project_name: string}>
 */
function listPropertiesForPartner(PDO $db, int $partnerId, string $search): array
{
    $statement = $db->prepare(
        'SELECT properties.id, properties.label, projects.name AS project_name
         FROM properties
         INNER JOIN projects ON projects.id = properties.project_id
         WHERE properties.deleted = 0
           AND properties.partner_id = :partner_id
           AND properties.label LIKE :search ESCAPE :escape
         ORDER BY properties.id'
    );

    $statement->execute([
        'partner_id' => $partnerId,
        'search' => '%'.escapeLike($search).'%',
        'escape' => '\\',
    ]);

    $rows = [];
    foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $rows[] = [
            'id' => (int) $row['id'],
            'label' => (string) $row['label'],
            'project_name' => (string) $row['project_name'],
        ];
    }

    return $rows;
}

function renderPartnerPropertyList(int $partnerId, array $rows): string
{
    $items = '';
    foreach ($rows as $row) {
        $items .= '<li>'
            .htmlspecialchars($row['label'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
            .' &mdash; '
            .htmlspecialchars($row['project_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
            .'</li>';
    }

    $heading = htmlspecialchars((string) $partnerId, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

    return '<h1>Properties for partner '.$heading.'</h1><ul>'.$items.'</ul>';
}

/**
 * @return array{ok: bool, id: int, status: string}
 */
function updatePropertyStatus(PDO $db, int $id, string $status): array
{
    if (! in_array($status, ALLOWED_STATUSES, true)) {
        throw new InvalidArgumentException('Status must be available, reserved, or sold.');
    }

    $statement = $db->prepare(
        'UPDATE properties SET status = :status WHERE id = :id AND deleted = 0'
    );
    $statement->execute([
        'status' => $status,
        'id' => $id,
    ]);

    if ($statement->rowCount() !== 1) {
        throw new RuntimeException('Property not found.');
    }

    return ['ok' => true, 'id' => $id, 'status' => $status];
}

function escapeLike(string $value): string
{
    return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $value);
}

function assertTrue(bool $condition, string $message): void
{
    if (! $condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

if (PHP_SAPI === 'cli' && isset($argv[0]) && realpath($argv[0]) === __FILE__) {
    $db = new PDO('sqlite::memory:');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec(
        'CREATE TABLE projects (id INTEGER PRIMARY KEY, name TEXT NOT NULL);
         CREATE TABLE properties (
            id INTEGER PRIMARY KEY,
            project_id INTEGER NOT NULL,
            partner_id INTEGER NOT NULL,
            label TEXT NOT NULL,
            status TEXT NOT NULL,
            deleted INTEGER NOT NULL DEFAULT 0
         );
         INSERT INTO projects (id, name) VALUES (1, "Sunset Residences"), (2, "Ridge Estate");
         INSERT INTO properties (id, project_id, partner_id, label, status, deleted) VALUES
            (1, 1, 10, "Apt 101", "available", 0),
            (2, 2, 10, "Lot 7", "sold", 0),
            (3, 1, 99, "Apt 102", "reserved", 0),
            (4, 1, 10, "Hidden", "available", 1);'
    );

    $rows = listPropertiesForPartner($db, 10, 'apt');
    assertTrue(count($rows) === 1, 'search should return one row for this partner');
    assertTrue($rows[0]['label'] === 'Apt 101', 'expected Apt 101');
    assertTrue($rows[0]['project_name'] === 'Sunset Residences', 'each row must keep its own project name');

    $html = renderPartnerPropertyList(10, $rows);
    assertTrue(str_contains($html, 'Apt 101'), 'html should include the label');
    assertTrue(str_contains($html, 'Sunset Residences'), 'html should include that row\'s project');
    assertTrue(! str_contains($html, 'Ridge Estate'), 'html must not reuse a different row\'s project');

    $malicious = renderPartnerPropertyList(10, [[
        'id' => 1,
        'label' => '<script>alert(1)</script>',
        'project_name' => 'Ridge & Co',
    ]]);
    assertTrue(! str_contains($malicious, '<script>'), 'labels must be escaped');
    assertTrue(str_contains($malicious, '&amp;'), 'ampersands must be escaped');

    $updated = updatePropertyStatus($db, 1, 'reserved');
    assertTrue($updated['status'] === 'reserved', 'valid status should persist');

    $failed = false;
    try {
        updatePropertyStatus($db, 1, "sold'; DROP TABLE properties; --");
    } catch (InvalidArgumentException) {
        $failed = true;
    }
    assertTrue($failed, 'unexpected status must be rejected');
    assertTrue((int) $db->query('SELECT COUNT(*) FROM properties')->fetchColumn() === 4, 'table must still exist');

    $notFound = false;
    try {
        updatePropertyStatus($db, 999, 'sold');
    } catch (RuntimeException) {
        $notFound = true;
    }
    assertTrue($notFound, 'missing property must not report success');

    echo "Part B demo passed\n";
    echo $html."\n";
}
