<?php

namespace Tests\Feature;

use App\Models\Location;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class RoutingApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_route_uses_locations_from_database(): void
    {
        Http::fake([
            '*' => Http::response([
                'code' => 'Ok',
                'routes' => [[
                    'distance' => 1500.5,
                    'duration' => 240.0,
                    'geometry' => [
                        'type' => 'LineString',
                        'coordinates' => [
                            [112.233, -7.546],
                            [112.240, -7.550],
                        ],
                    ],
                ]],
            ]),
        ]);

        $origin = Location::create([
            'name' => 'Awal',
            'latitude' => -7.546,
            'longitude' => 112.233,
        ]);
        $destination = Location::create([
            'name' => 'Tujuan',
            'latitude' => -7.550,
            'longitude' => 112.240,
        ]);

        $this->postJson('/api/routing/route', [
            'origin_id' => $origin->id,
            'destination_id' => $destination->id,
        ])->assertOk()
            ->assertJsonPath('data.distance_m', 1500.5)
            ->assertJsonPath('data.duration_text', '4 menit')
            ->assertJsonPath('data.geometry.type', 'LineString');
    }
}
