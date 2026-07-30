<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RoutingController extends Controller
{
    public function route(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'origin_id' => ['required', 'integer', 'exists:locations,id'],
            'destination_id' => [
                'required',
                'integer',
                'different:origin_id',
                'exists:locations,id',
            ],
        ]);

        $origin = Location::findOrFail($validated['origin_id']);
        $destination = Location::findOrFail($validated['destination_id']);

        $coordinates = sprintf(
            '%F,%F;%F,%F',
            $origin->longitude,
            $origin->latitude,
            $destination->longitude,
            $destination->latitude
        );

        $baseUrl = rtrim((string) config('services.routing.base_url'), '/');
        $url = $baseUrl.'/route/v1/driving/'.$coordinates;

        try {
            $response = Http::acceptJson()
                ->timeout((int) config('services.routing.timeout', 15))
                ->retry(2, 300)
                ->get($url, [
                    'overview' => 'full',
                    'geometries' => 'geojson',
                    'steps' => 'false',
                ]);
        } catch (ConnectionException $exception) {
            return response()->json([
                'message' => 'Server routing tidak dapat dihubungi.',
                'code' => 'ROUTING_UNAVAILABLE',
            ], 503);
        }

        if ($response->failed()) {
            return response()->json([
                'message' => 'Server routing mengembalikan respons gagal.',
                'code' => 'ROUTING_HTTP_ERROR',
            ], 502);
        }

        $payload = $response->json();
        $route = $payload['routes'][0] ?? null;

        if (($payload['code'] ?? null) !== 'Ok' || $route === null) {
            return response()->json([
                'message' => 'Rute antara dua lokasi tidak ditemukan.',
                'code' => $payload['code'] ?? 'NO_ROUTE',
            ], 422);
        }

        $distanceMeters = (float) ($route['distance'] ?? 0);
        $durationSeconds = (float) ($route['duration'] ?? 0);

        return response()->json([
            'data' => [
                'origin' => $origin,
                'destination' => $destination,
                'distance_m' => $distanceMeters,
                'duration_s' => $durationSeconds,
                'distance_text' => $this->formatDistance($distanceMeters),
                'duration_text' => $this->formatDuration($durationSeconds),
                'geometry' => $route['geometry'],
            ],
        ]);
    }

    private function formatDistance(float $meters): string
    {
        return $meters < 1000
            ? round($meters).' m'
            : number_format($meters / 1000, 2, ',', '.').' km';
    }

    private function formatDuration(float $seconds): string
    {
        $minutes = max(1, (int) ceil($seconds / 60));

        if ($minutes < 60) {
            return $minutes.' menit';
        }

        $hours = intdiv($minutes, 60);
        $remainingMinutes = $minutes % 60;

        return $remainingMinutes === 0
            ? $hours.' jam'
            : $hours.' jam '.$remainingMinutes.' menit';
    }
}
