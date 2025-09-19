<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class LocationController extends Controller
{
    protected $base = 'https://api.countrystatecity.in/v1';

    protected function headers()
    {
        return [
            'X-CSCAPI-KEY' => config('services.csc.key'),
            'Accept' => 'application/json',
        ];
    }

    // GET /locations/countries
    public function countries()
    {
        return Cache::remember('csc_countries', 60 * 24, function () {
            $res = Http::withHeaders($this->headers())->get("{$this->base}/countries");
            if ($res->ok()) {
                return $res->json();
            }
            Log::error('CSC countries failed', $res->json() ?? []);
            return [];
        });
    }

    // GET /locations/states?country=IN
    public function states(Request $request)
    {
        $country = $request->query('country');
        if (!$country) return response()->json([], 400);

        $cacheKey = "csc_states_{$country}";

        return Cache::remember($cacheKey, 60 * 24, function () use ($country) {
            $res = Http::withHeaders($this->headers())->get("{$this->base}/countries/{$country}/states");
            if ($res->ok()) {
                return $res->json();
            }
            Log::error("CSC states failed for {$country}", $res->json() ?? []);
            return [];
        });
    }

    // GET /locations/cities?country=IN&state=MH
    public function cities(Request $request)
    {
        $country = $request->query('country');
        $state   = $request->query('state');
        if (!$country || !$state) return response()->json([], 400);

        $cacheKey = "csc_cities_{$country}_{$state}";

        return Cache::remember($cacheKey, 60 * 24, function () use ($country, $state) {
            $res = Http::withHeaders($this->headers())->get("{$this->base}/countries/{$country}/states/{$state}/cities");
            if ($res->ok()) {
                return $res->json();
            }
            Log::error("CSC cities failed for {$country}/{$state}", $res->json() ?? []);
            return [];
        });
    }
}
