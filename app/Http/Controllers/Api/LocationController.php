<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use App\Models\Banner;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Branch;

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
                'debug' => config('app.debug') ? $e->getMessage() : null,
            ], 502);
        }
    }


    public function home(Request $request)
    {
        $validated = $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $latitude = (float) $validated['latitude'];
        $longitude = (float) $validated['longitude'];

        // Find nearest eligible branch
        
        $distanceFormula = "
            (
                6371 * ACOS(
                    LEAST(1, GREATEST(-1,
                        COS(RADIANS(?)) *
                        COS(RADIANS(latitude)) *
                        COS(RADIANS(longitude) - RADIANS(?)) +
                        SIN(RADIANS(?)) *
                        SIN(RADIANS(latitude))
                    ))
                )
            )
        ";

        $branch = Branch::query()
            ->select([
                'id',
                'branch_name',
                'branch_code',
                'phone',
                'address',
                'latitude',
                'longitude',
                'delivery_radius_km',
            ])
            ->selectRaw(
                "$distanceFormula AS distance_km",
                [$latitude, $longitude, $latitude]
            )
            ->where('is_active', 1)
            ->where('accepting_orders', 1)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->whereRaw("$distanceFormula <= delivery_radius_km", [
                $latitude,
                $longitude,
                $latitude
            ])
            ->orderBy('distance_km')
            ->first();


        if (!$branch) {
            return response()->json([
                'status' => false,
                'message' => 'Delivery is not available at your location.',
                'data' => null,
            ], 404);
        }

        // Fetch customer address
        try {
            $location = Cache::remember(
                'home_location_' . md5(
                    round($latitude, 5) . '_' . round($longitude, 5)
                ),
                now()->addDay(),
                function () use ($latitude, $longitude) {

                    $response = Http::timeout(15)
                        ->withHeaders([
                            'User-Agent' => config('services.nominatim.user_agent'),
                        ])
                        ->get(
                            'https://nominatim.openstreetmap.org/reverse',
                            [
                                'lat' => $latitude,
                                'lon' => $longitude,
                                'format' => 'jsonv2',
                                'addressdetails' => 1,
                                'zoom' => 18,
                            ]
                        );

                    $response->throw();

                    $address = $response->json('address', []);

                    return [
                        'formatted_address' => $response->json('display_name'),
                        'area' => $address['suburb']
                            ?? $address['neighbourhood']
                            ?? $address['residential']
                            ?? null,
                        'city' => $address['city']
                            ?? $address['town']
                            ?? $address['village']
                            ?? $address['municipality']
                            ?? null,
                        'state' => $address['state'] ?? null,
                        'pincode' => $address['postcode'] ?? null,
                        'country' => $address['country'] ?? null,
                    ];
                }
            );

        } catch (\Throwable $e) {
            $location = [
                'formatted_address' => null,
                'area' => null,
                'city' => null,
                'state' => null,
                'pincode' => null,
                'country' => null,
            ];
        }

        $now = now();

        // Branch-specific active banners
        $banners = Banner::where('branch_id', $branch->id)
            ->where('is_active', 1)
            ->where(function ($query) use ($now) {
                $query->whereNull('start_date')
                    ->orWhere('start_date', '<=', $now);
            })
            ->where(function ($query) use ($now) {
                $query->whereNull('end_date')
                    ->orWhere('end_date', '>=', $now);
            })
            ->orderBy('sort_order')
            ->get();

        // Branch-specific categories
        $categories = Category::where('branch_id', $branch->id)
            ->where('is_active', 1)
            ->orderBy('id')
            ->get();

        // Branch-specific available menu items
        $products = MenuItem::where('branch_id', $branch->id)
            ->where('is_available', 1)
            ->whereHas('category', function ($query) {
                $query->where('is_active', 1);
            })
            ->with('category:id,category_name')
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Home data fetched successfully.',

            'data' => [
                'location' => [
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    ...$location,
                ],

                'branch' => [
                    'id' => $branch->id,
                    'branch_name' => $branch->branch_name,
                    'branch_code' => $branch->branch_code,
                    'phone' => $branch->phone,
                    'address' => $branch->address,
                    'distance_km' => round(
                        (float) $branch->distance_km,
                        2
                    ),
                ],

                'banners' => $banners,
                'categories' => $categories,
                'products' => $products,
            ],
        ]);
    }

    
    public function categoryProducts(Request $request, $branchId, $categoryId)
    {
        $branch = Branch::where('id', $branchId)
            ->where('is_active', 1)
            ->where('accepting_orders', 1)
            ->first();

        if (!$branch) {
            return response()->json([
                'status' => false,
                'message' => 'Branch not found or currently unavailable.',
                'data' => null,
            ], 404);
        }

        // Verify category belongs to selected branch
        $category = Category::where('id', $categoryId)
            ->where('branch_id', $branch->id)
            ->where('is_active', 1)
            ->first();

        if (!$category) {
            return response()->json([
                'status' => false,
                'message' => 'Category not found.',
                'data' => null,
            ], 404);
        }

        // Fetch products of selected category and branch
        $products = MenuItem::where('branch_id', $branch->id)
            ->where('category_id', $category->id)
            ->where('is_available', 1)
            ->orderByDesc('id')
            ->paginate(20);

        return response()->json([
            'status' => true,
            'message' => 'Category products fetched successfully.',

            'data' => [
                'branch' => [
                    'id' => $branch->id,
                    'branch_name' => $branch->branch_name,
                ],

                'category' => [
                    'id' => $category->id,
                    'category_name' => $category->category_name,
                    'image' => $category->image,
                ],

                'products' => $products,
            ],
        ]);
    }


}
