<?php

/**
 * BWP Software Engineer Technical Assessment — Part A required seed data.
 *
 * Candidates must persist exactly these projects and properties (adapt namespaces
 * and class names to your app). Copy into e.g. database/seeders/BwpAssessmentReferenceSeeder.php,
 * register from DatabaseSeeder, then `php artisan db:seed`.
 *
 * This file is not auto-wired; integrate it into your submission’s Laravel app.
 */

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Property;
use Illuminate\Database\Seeder;

class BwpAssessmentReferenceSeeder extends Seeder
{
    public function run(): void
    {
        // updateOrCreate by code: safe to re-run; names stay aligned with the brief.
        $sunset = Project::query()->updateOrCreate(
            ['code' => 'SUNSET'],
            ['name' => 'Sunset Residences']
        );
        $ridge = Project::query()->updateOrCreate(
            ['code' => 'RIDGE'],
            ['name' => 'Ridge Estate']
        );

        $rows = [
            ['project_id' => $sunset->id, 'label' => 'Apt 101',      'status' => 'available', 'price' => 450000],
            ['project_id' => $sunset->id, 'label' => 'Apt 102',      'status' => 'reserved',  'price' => 460000],
            ['project_id' => $sunset->id, 'label' => 'Penthouse A',  'status' => 'available', 'price' => 1200000],
            ['project_id' => $ridge->id,  'label' => 'Lot 7',        'status' => 'sold',      'price' => 890000],
            ['project_id' => $ridge->id,  'label' => 'Apt 205',      'status' => 'available', 'price' => 520000],
        ];

        // firstOrCreate on (project_id, label): idempotent; status/price set only on insert.
        foreach ($rows as $row) {
            Property::query()->firstOrCreate(
                [
                    'project_id' => $row['project_id'],
                    'label' => $row['label'],
                ],
                [
                    'status' => $row['status'],
                    'price' => $row['price'],
                ]
            );
        }
    }
}
