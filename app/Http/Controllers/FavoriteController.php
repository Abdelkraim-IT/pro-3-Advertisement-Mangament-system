<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use Illuminate\Http\Request;
use App\Models\Ad;
use App\Http\Resources\AdResource;
use Illuminate\Support\Str;
use App\Http\Traits\GeneralTrait;
class FavoriteController extends Controller
{
    use GeneralTrait;
    /**
     * Display a listing of the resource.
     */

public function addToFavorites($uuid)
{
    try {
        $ad = Ad::where('uuid', $uuid)->firstOrFail();
        $user = auth()->user();

        if ($user->favorites()->where('ad_id', $ad->id)->exists()) {
            return $this->apiResponse(null, false, 'Already in favorites.', 200);
        }

        $user->favorites()->attach($ad->id, [
            'uuid' => (string) Str::uuid()
        ]);

        return $this->apiResponse(null, true, 'Ad added to favorites.', 201);

    } catch (\Exception $ex) {
        return $this->apiResponse(null, false, $ex->getMessage(), 500);
    }
}





public function removeFromFavorites($uuid)
{
    try {
        $ad = Ad::where('uuid', $uuid)->firstOrFail();
        $user = auth()->user();

        if (!$user->favorites()->where('ad_id', $ad->id)->exists()) {
            return $this->apiResponse(null, false, 'Ad not found in favorites.', 404);
        }

        $user->favorites()->detach($ad->id);

        return $this->apiResponse(null, true, 'Ad removed from favorites.', 200);

    } catch (\Exception $ex) {
        return $this->apiResponse(null, false, $ex->getMessage(), 500);
    }
}


    
public function listFavorites()
{
    try {
        $favorites = auth()->user()->favorites()->with('category')->get();

        return $this->apiResponse(
            AdResource::collection($favorites),
            true,
            'Favorites loaded successfully.',
            200
        );

    } catch (\Exception $ex) {
        return $this->apiResponse(null, false, $ex->getMessage(), 500);
    }
}

    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Favorite $favorite)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Favorite $favorite)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Favorite $favorite)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Favorite $favorite)
    {
        //
    }
}
