<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class LocationController extends Controller
{
    private const DUPLICATE_RADIUS_METERS = 20.0;
    private const EARTH_RADIUS_METERS = 6_371_000.0;

    public function index(): JsonResponse
    {
        return response()->json([
            'data' => Location::query()->latest('id')->get(),
        ]);
    }

    public function show(Location $location): JsonResponse
    {
        return response()->json(['data' => $location]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validatePayload($request);
        $nearby = $this->findNearbyLocation(
            (float) $validated['latitude'],
            (float) $validated['longitude']
        );

        if ($nearby !== null) {
            return $this->duplicateResponse($nearby);
        }

        $location = DB::transaction(fn () => Location::create($validated));

        return response()->json([
            'message' => 'Lokasi berhasil ditambahkan.',
            'data' => $location,
        ], 201);
    }

    public function update(Request $request, Location $location): JsonResponse
    {
        $validated = $this->validatePayload($request, $location);
        $nearby = $this->findNearbyLocation(
            (float) $validated['latitude'],
            (float) $validated['longitude'],
            $location->id
        );

        if ($nearby !== null) {
            return $this->duplicateResponse($nearby);
        }

        DB::transaction(function () use ($location, $validated): void {
            $location->update($validated);
        });

        return response()->json([
            'message' => 'Lokasi berhasil diperbarui.',
            'data' => $location->fresh(),
        ]);
    }

    public function destroy(Location $location): JsonResponse
    {
        $location->delete();

        return response()->json([
            'message' => 'Lokasi berhasil dihapus.',
        ]);
    }

    private function validatePayload(Request $request, ?Location $location = null): array
    {
        return $request->validate([
            'name' => [
                'required',
                'string',
                'max:120',
                Rule::unique('locations', 'name')->ignore($location?->id),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);
    }

    /**
     * Cari kandidat dalam bounding box kecil, kemudian hitung jarak Haversine
     * agar aturan 20 meter tetap akurat di semua arah.
     *
     * @return array{location: Location, distance_m: float}|null
     */
    private function findNearbyLocation(float $latitude, float $longitude, ?int $ignoreId = null): ?array
    {
        $latDelta = self::DUPLICATE_RADIUS_METERS / 111_320.0;
        $cosLatitude = max(abs(cos(deg2rad($latitude))), 0.00001);
        $lngDelta = self::DUPLICATE_RADIUS_METERS / (111_320.0 * $cosLatitude);

        $query = Location::query()
            ->whereBetween('latitude', [$latitude - $latDelta, $latitude + $latDelta])
            ->whereBetween('longitude', [$longitude - $lngDelta, $longitude + $lngDelta]);

        if ($ignoreId !== null) {
            $query->where('id', '!=', $ignoreId);
        }

        foreach ($query->get() as $candidate) {
            $distance = $this->haversineDistance(
                $latitude,
                $longitude,
                (float) $candidate->latitude,
                (float) $candidate->longitude
            );

            if ($distance <= self::DUPLICATE_RADIUS_METERS) {
                return [
                    'location' => $candidate,
                    'distance_m' => round($distance, 2),
                ];
            }
        }

        return null;
    }

    private function haversineDistance(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $latDelta = deg2rad($lat2 - $lat1);
        $lngDelta = deg2rad($lng2 - $lng1);

        $a = sin($latDelta / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($lngDelta / 2) ** 2;

        return self::EARTH_RADIUS_METERS * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }

    private function duplicateResponse(array $nearby): JsonResponse
    {
        /** @var Location $existing */
        $existing = $nearby['location'];

        return response()->json([
            'message' => sprintf(
                'Lokasi terlalu dekat dengan "%s" (jarak %.2f meter). Minimal jarak antar lokasi adalah lebih dari 20 meter.',
                $existing->name,
                $nearby['distance_m']
            ),
            'code' => 'LOCATION_TOO_CLOSE',
            'nearby_location' => $existing,
            'distance_m' => $nearby['distance_m'],
        ], 422);
    }
}
