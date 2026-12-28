<?php

namespace Tests\Feature;

use App\Models\Project;
use Database\Seeders\BwpAssessmentReferenceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PropertyApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(BwpAssessmentReferenceSeeder::class);
    }

    public function test_projects_list_includes_the_reference_rows_and_property_counts(): void
    {
        $response = $this->getJson('/api/projects');

        $response->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.code', 'SUNSET')
            ->assertJsonPath('data.0.name', 'Sunset Residences')
            ->assertJsonPath('data.0.properties_count', 3)
            ->assertJsonPath('data.1.code', 'RIDGE')
            ->assertJsonPath('data.1.name', 'Ridge Estate')
            ->assertJsonPath('data.1.properties_count', 2);
    }

    public function test_properties_list_returns_the_five_reference_rows(): void
    {
        $response = $this->getJson('/api/properties');

        $response->assertOk()->assertJsonCount(5, 'data');

        $this->assertSame(
            ['Apt 101', 'Apt 102', 'Penthouse A', 'Lot 7', 'Apt 205'],
            collect($response->json('data'))->pluck('label')->all()
        );

        $this->assertSame(
            ['available', 'reserved', 'available', 'sold', 'available'],
            collect($response->json('data'))->pluck('status')->all()
        );

        $this->assertSame(
            ['450000.00', '460000.00', '1200000.00', '890000.00', '520000.00'],
            collect($response->json('data'))->pluck('price')->all()
        );
    }

    public function test_properties_can_be_filtered_by_project_id(): void
    {
        $sunset = Project::query()->where('code', 'SUNSET')->firstOrFail();

        $response = $this->getJson('/api/properties?project_id='.$sunset->id);

        $response->assertOk()->assertJsonCount(3, 'data');
        $this->assertSame(
            ['Apt 101', 'Apt 102', 'Penthouse A'],
            collect($response->json('data'))->pluck('label')->all()
        );
    }

    public function test_unknown_project_filter_is_rejected(): void
    {
        $this->getJson('/api/properties?project_id=9999')
            ->assertStatus(422)
            ->assertJsonValidationErrors(['project_id']);
    }

    public function test_show_includes_the_parent_project(): void
    {
        $id = $this->getJson('/api/properties')->json('data.0.id');

        $this->getJson('/api/properties/'.$id)
            ->assertOk()
            ->assertJsonPath('data.label', 'Apt 101')
            ->assertJsonPath('data.project.code', 'SUNSET')
            ->assertJsonPath('data.project.name', 'Sunset Residences');
    }

    public function test_show_missing_property_returns_404(): void
    {
        $this->getJson('/api/properties/9999')
            ->assertNotFound()
            ->assertJsonPath('message', 'Property not found.');
    }

    public function test_store_creates_a_property(): void
    {
        $sunset = Project::query()->where('code', 'SUNSET')->firstOrFail();

        $response = $this->postJson('/api/properties', [
            'project_id' => $sunset->id,
            'label' => 'Apt 103',
            'status' => 'available',
            'price' => 470000,
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.label', 'Apt 103')
            ->assertJsonPath('data.status', 'available')
            ->assertJsonPath('data.price', '470000.00')
            ->assertJsonPath('data.project.code', 'SUNSET');

        $this->assertDatabaseHas('properties', [
            'project_id' => $sunset->id,
            'label' => 'Apt 103',
            'status' => 'available',
        ]);
    }

    public function test_store_rejects_invalid_status_duplicate_label_and_bad_price(): void
    {
        $sunset = Project::query()->where('code', 'SUNSET')->firstOrFail();

        $this->postJson('/api/properties', [
            'project_id' => $sunset->id,
            'label' => 'Apt 104',
            'status' => 'pending',
            'price' => 100,
        ])->assertStatus(422)->assertJsonValidationErrors(['status']);

        $this->postJson('/api/properties', [
            'project_id' => $sunset->id,
            'label' => 'Apt 101',
            'status' => 'available',
            'price' => 100,
        ])->assertStatus(422)->assertJsonValidationErrors(['label']);

        $this->postJson('/api/properties', [
            'project_id' => $sunset->id,
            'label' => 'Apt 105',
            'status' => 'available',
            'price' => -5,
        ])->assertStatus(422)->assertJsonValidationErrors(['price']);

        $this->postJson('/api/properties', [
            'project_id' => 9999,
            'label' => 'Apt 106',
            'status' => 'sold',
        ])->assertStatus(422)->assertJsonValidationErrors(['project_id']);
    }

    public function test_same_label_is_allowed_on_a_different_project(): void
    {
        $ridge = Project::query()->where('code', 'RIDGE')->firstOrFail();

        $this->postJson('/api/properties', [
            'project_id' => $ridge->id,
            'label' => 'Apt 101',
            'status' => 'reserved',
            'price' => null,
        ])->assertCreated()
            ->assertJsonPath('data.label', 'Apt 101')
            ->assertJsonPath('data.price', null)
            ->assertJsonPath('data.project.code', 'RIDGE');
    }

    public function test_patch_and_put_update_a_property(): void
    {
        $id = $this->getJson('/api/properties')->json('data.0.id');

        $this->patchJson('/api/properties/'.$id, [
            'status' => 'sold',
        ])->assertOk()
            ->assertJsonPath('data.status', 'sold')
            ->assertJsonPath('data.label', 'Apt 101');

        $this->putJson('/api/properties/'.$id, [
            'label' => 'Apt 101A',
            'price' => 455000.5,
        ])->assertOk()
            ->assertJsonPath('data.label', 'Apt 101A')
            ->assertJsonPath('data.price', '455000.50')
            ->assertJsonPath('data.status', 'sold');
    }

    public function test_delete_removes_the_property(): void
    {
        $id = $this->getJson('/api/properties')->json('data.4.id');

        $this->deleteJson('/api/properties/'.$id)
            ->assertOk()
            ->assertJsonPath('data.id', $id)
            ->assertJsonPath('data.deleted', true);

        $this->assertDatabaseMissing('properties', ['id' => $id]);

        $this->getJson('/api/properties/'.$id)->assertNotFound();
    }
}
