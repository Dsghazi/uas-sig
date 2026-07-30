<?php

namespace Tests\Feature;

use App\Models\Location;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocationApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_location_crud_works(): void
    {
        $created = $this->postJson('/api/locations', [
            'name' => 'Kampus A',
            'description' => 'Gedung utama',
            'latitude' => -7.5460000,
            'longitude' => 112.2330000,
        ])->assertCreated()->json('data');

        $this->getJson('/api/locations')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Kampus A');

        $this->putJson('/api/locations/'.$created['id'], [
            'name' => 'Kampus Utama',
            'description' => 'Gedung utama diperbarui',
            'latitude' => -7.5460000,
            'longitude' => 112.2330000,
        ])->assertOk()->assertJsonPath('data.name', 'Kampus Utama');

        $this->deleteJson('/api/locations/'.$created['id'])->assertOk();
        $this->assertDatabaseMissing('locations', ['id' => $created['id']]);
    }

    public function test_location_within_twenty_meters_is_rejected(): void
    {
        Location::create([
            'name' => 'Lokasi Pertama',
            'latitude' => -7.5460000,
            'longitude' => 112.2330000,
        ]);

        // Sekitar 11 meter ke utara.
        $this->postJson('/api/locations', [
            'name' => 'Lokasi Terlalu Dekat',
            'latitude' => -7.5459000,
            'longitude' => 112.2330000,
        ])->assertUnprocessable()
            ->assertJsonPath('code', 'LOCATION_TOO_CLOSE');
    }

    public function test_location_outside_twenty_meters_is_accepted(): void
    {
        Location::create([
            'name' => 'Lokasi Pertama',
            'latitude' => -7.5460000,
            'longitude' => 112.2330000,
        ]);

        // Sekitar 33 meter ke utara.
        $this->postJson('/api/locations', [
            'name' => 'Lokasi Aman',
            'latitude' => -7.5457000,
            'longitude' => 112.2330000,
        ])->assertCreated();
    }
}
