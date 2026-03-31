<?php

namespace App\Http\Controllers;

use App\Models\Ad;
use Illuminate\Http\Request;
use App\Http\Traits\GeneralTrait;
use Illuminate\Support\Str;
use App\Http\Resources\AdResource;
use App\Http\Resources\UserResource;
use App\Notifications\AdPublished;
use App\Models\AdReaction;
use App\Models\AdRating;
use App\Models\Category;
class AdController extends Controller
{
    use GeneralTrait;

    /**
     * Display a listing of the resource.
     */
    /*
  public function advertisements()
{
    try {
        $ads = Ad::latest()->get();

        
        if ($ads->isEmpty()) {
            return $this->apiResponse([], false, "No advertisements found", 404);
        }

        
        $adsResource = AdResource::collection($ads);

        return $this->apiResponse($adsResource, true, null, 200);

    } catch (\Exception $ex) {
        return $this->apiResponse(null, false, $ex->getMessage(), 500);
    }
}*/
public function advertisements()
{
    try {
        $ads = Ad::with(['user','comments.user', 'reactions.user','ratings']) 
                   ->latest()
                   ->get();

        if ($ads->isEmpty()) {
            return $this->apiResponse([], false, "No advertisements found", 404);
        }

        $adsResource = AdResource::collection($ads);
        return $this->apiResponse($adsResource, true, null, 200);

    } catch (\Exception $ex) {
        return $this->apiResponse(null, false, $ex->getMessage(), 500);
    }
}

public function myAds()
{
    try {
        $ads = Ad::with(['user','comments.user', 'reactions.user','ratings']) 
                   ->where('user_id', auth()->id()) 
                   ->latest()
                   ->get();

        if ($ads->isEmpty()) {
            return $this->apiResponse([], false, "You don't have any advertisements", 404);
        }

        $adsResource = AdResource::collection($ads);
        return $this->apiResponse($adsResource, true, null, 200);

    } catch (\Exception $ex) {
        return $this->apiResponse(null, false, $ex->getMessage(), 500);
    }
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
public function storeAd(Request $request)
{
    try {
        $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'required|string',
            'price'        => 'required|numeric|min:0',
            'category_name'=> 'required|string', 
            'images'       => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'video_path'   => 'nullable|file|mimes:mp4,mov,avi|max:50000', 
        ]);

        $category = Category::where('name', $request->category_name)->first();
        if (! $category) {
            return $this->apiResponse(null, false, 'Category not found', 404);
        }

        $adExists = Ad::where("title", $request->title)
                      ->where("user_id", auth()->id())
                      ->first();

        if ($adExists) {
            return $this->apiResponse(null, false, "This ad already exists", 409);
        }

    
        $imagePath = null; 
        if ($request->hasFile('images')) {
            $image = $request->file('images');
            $filename = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('ads/images'), $filename);
            $imagePath = 'ads/images/' . $filename; 
        }

      
        $videoPath = null;
        if ($request->hasFile('video_path')) {
            $video = $request->file('video_path');
            $filename = time() . '_' . $video->getClientOriginalName();
            $video->move(public_path('ads/videos'), $filename);
            $videoPath = 'ads/videos/' . $filename;
        }

        $isPaid = auth()->user()->is_subscribed ? true : false;

        $ad = Ad::create([
            'title'         => $request->title,
            'description'   => $request->description,
            'price'         => $request->price, 
            'video_path'    => $videoPath,
            'uuid'          => Str::uuid(),
            'user_id'       => auth()->id(), 
            'categories_id' => $category->id, 
            'images'        => $imagePath,
            'is_paid'       => $isPaid, 
            'expires_at'    => now()->addHours(12),
        ]);

        auth()->user()->notify(new AdPublished($ad));
        return $this->apiResponse($ad, true, 'Ad created successfully', 201);

    } catch (\Exception $ex) {
        return $this->apiResponse(null, false, $ex->getMessage(), 500);
    }
}

public function updateAd(Request $request, $uuid)
{
    try {
        $request->validate([
            'title'        => 'nullable|string|max:255',
            'description'  => 'nullable|string',
            'price'        => 'nullable|numeric|min:0',
            'category_name'=> 'nullable|string', 
            'images'       => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'video_path'   => 'nullable|file|mimes:mp4,mov,avi|max:50000',
        ]);

        $ad = Ad::where('uuid', $uuid)
                ->where('user_id', auth()->id())
                ->first();

        if (! $ad) {
            return $this->apiResponse(null, false, 'Ad not found', 404);
        }

        $category = Category::where('name', $request->category_name)->first();
        if (! $category) {
            return $this->apiResponse(null, false, 'Category not found', 404);
        }

        $imagePath = $ad->images;
        if ($request->hasFile('images')) {
            $image = $request->file('images');
            $filename = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('ads/images'), $filename);
            $imagePath = 'ads/images/' . $filename;
        }

        $videoPath = $ad->video_path;
        if ($request->hasFile('video_path')) {
            $video = $request->file('video_path');
            $filename = time() . '_' . $video->getClientOriginalName();
            $video->move(public_path('ads/videos'), $filename);
            $videoPath = 'ads/videos/' . $filename;
        }

        $ad->update([
           'title'         => $request->title ?? $ad->title,
           'description'   => $request->description ?? $ad->description,
           'price'         => $request->price ?? $ad->price,
           'video_path'    => $videoPath,
           'categories_id' => $category->id,
           'images'        => $imagePath,
        ]);

        return $this->apiResponse($ad, true, 'Ad updated successfully', 200);

    } catch (\Exception $ex) {
        return $this->apiResponse(null, false, $ex->getMessage(), 500);
    }
}


    /**
     * Display the specified resource.
     */
public function show($uuid)
{
    
    $ad = Ad::with(['user', 'comments.replies.user', 'reactions.user', 'ratings.user'])
            ->where('uuid', $uuid)
            ->firstOrFail();

   
    $ad->increment('views');

    $adResource = new AdResource($ad);

   
    return $this->apiResponse($adResource, true, 'Ad details loaded');
}

public function reactToAd(Request $request, $uuid)
{
    $request->validate([
        'liked' => 'required|boolean',
    ]);

    $ad = Ad::where('uuid', $uuid)->firstOrFail();

    $reaction = AdReaction::updateOrCreate(
        ['user_id' => auth()->id(), 'ad_id' => $ad->id],
        ['liked' => $request->liked]
    );

    return $this->apiResponse($reaction, true, 'Reaction saved.');
}

public function rateAd(Request $request, $uuid)
{
    $request->validate([
        'rating' => 'required|integer|min:1|max:5',
    ]);

    $ad = Ad::where('uuid', $uuid)->firstOrFail();

    $rating = AdRating::updateOrCreate(
        ['ad_id' => $ad->id, 'user_id' => auth()->id()],
        ['rating' => $request->rating]
    );

    return $this->apiResponse($rating, true, 'Rating saved.');
}


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ad $ad)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ad $ad)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ad $ad)
    {
        //
    }
}
