<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SearchController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $key = env('GOOGLE_PLACE_API_KEY');
        $query = $request->get('q');

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'X-Goog-Api-Key' => $key,
            'X-Goog-FieldMask' => 'places.id,places.displayName,places.formattedAddress,places.location'
        ])->post('https://places.googleapis.com/v1/places:searchText', [
            'textQuery' => $query
        ]);
        return $response->body();
    }
}
