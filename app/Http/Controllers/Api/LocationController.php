<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class LocationController extends Controller
{
    public function reverse(Request $request)
    {
        $validated = $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $latitude = (float) $validated['latitude'];
        $longitude = (float) $validated['longitude'];

        // Same location ke liye baar-baar API call nahi hogi
        $cacheKey = 'reverse_location_' . md5(
            round($latitude, 5) . '_' . round($longitude, 5)
        );

        try {
            $location = Cache::remember(
                $cacheKey,
                now()->addDay(),
                function () use ($latitude, $longitude) {

                    $response = Http::timeout(15)
                        ->withHeaders([
                            'User-Agent' => config('services.nominatim.user_agent'),
                        ])
                        ->get('https://nominatim.openstreetmap.org/reverse', [
                            'lat' => $latitude,
                            'lon' => $longitude,
                            'format' => 'jsonv2',
                            'addressdetails' => 1,
                            'zoom' => 18,
                        ]);

                    $response->throw();

                    $result = $response->json();
                    $address = $result['address'] ?? [];

                    return [
                        'formatted_address' => $result['display_name'] ?? null,
                        'house_number' => $address['house_number'] ?? null,
                        'road' => $address['road'] ?? null,
                        'area' => $address['suburb']
                            ?? $address['neighbourhood']
                            ?? $address['residential']
                            ?? null,
                        'city' => $address['city']
                            ?? $address['town']
                            ?? $address['village']
                            ?? $address['municipality']
                            ?? null,
                        'district' => $address['state_district']
                            ?? $address['county']
                            ?? null,
                        'state' => $address['state'] ?? null,
                        'pincode' => $address['postcode'] ?? null,
                        'country' => $address['country'] ?? null,
                    ];
                }
            );

            return response()->json([
                'status' => true,
                'message' => 'Location fetched successfully',
                'data' => [
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    ...$location,
                ],
            ], 200);

        } catch (\Throwable $e) {

            return response()->json([
                'status' => false,
                'message' => 'Unable to fetch address. Please try again.',
            ], 502);
        }
    }
}
