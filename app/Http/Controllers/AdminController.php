<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Support\Str;
use App\Models\{Ad, User, Comment, Visitor};
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Traits\GeneralTrait;

class AdminController extends Controller
{
    use GeneralTrait;

public function addAdmin(Request $request)
{
    try {
        $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users',
            'password'  => 'required|min:6',
            
        ]);

        $input = $request->all();
        $input['password'] = bcrypt($input['password']);
        $input['uuid'] = Str::uuid()->toString();
        $input['role_id'] = 1; 

        $user = User::create($input);

        return $this->apiResponse($user, true, 'Admin user created successfully', 200);

    } catch (\Exception $ex) {
        return $this->apiResponse(null, false, $ex->getMessage(), 500);
    }
}

public function stats()
{
    try {
        $visitorsCount = Visitor::count();
        $adsCount = Ad::count();
        $mostPopularAd = Ad::orderBy('views', 'desc')->first();
        $mostActiveCategory = Ad::select('categories_id', DB::raw('count(*) as total'))
                                ->groupBy('categories_id')
                                ->orderByDesc('total')
                                ->with('category')
                                ->first();

        $data = [
            'visitors_count' => $visitorsCount,
            'ads_count' => $adsCount,
            'most_popular_ad' => $mostPopularAd ? [
                'uuid' => $mostPopularAd->uuid,
                'title' => $mostPopularAd->title,
                'views' => $mostPopularAd->views,
            ] : null,
            'most_active_category' => $mostActiveCategory ? [
                'categories_id' => $mostActiveCategory->categories_id,
                'category_name' => $mostActiveCategory->category->name ?? 'unknown',
                'ads_count' => $mostActiveCategory->total,
            ] : null,
        ];

        return $this->apiResponse($data, true, 'Statistics loaded');
    } catch (\Exception $ex) {
        return $this->apiResponse(null, false, $ex->getMessage(), 500);
    }
}

public function adStats($uuid)
{
    try {
        $ad = Ad::where('uuid', $uuid)
                ->withCount(['comments', 'reactions', 'ratings']) 
                ->firstOrFail();

        $data = [
            'uuid' => $ad->uuid,
            'title' => $ad->title,
            'views' => $ad->views,
            'comments_count' => $ad->comments_count,
            'reactions_count' => $ad->reactions_count,
            'ratings_count' => $ad->ratings_count,
            'category' => $ad->category ? $ad->category->name : null,
            'user' => $ad->user ? $ad->user->name : null,
        ];

        return $this->apiResponse($data, true, 'Ad statistics loaded');
    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $ex) {
        return $this->apiResponse(null, false, 'Ad not found.', 404);
    } catch (\Exception $ex) {
        return $this->apiResponse(null, false, $ex->getMessage(), 500);
    }
}


    public function updateAdStatus(Request $request, $uuid)
{
    try {
        $request->validate([
            'status' => 'required|in:rejected,paid,pending'
        ]);

        $ad = Ad::where('uuid', $uuid)->firstOrFail();
        $ad->status = $request->status;
        $ad->save();

        return $this->apiResponse($ad, true, 'Ad status updated');
    } catch (\Illuminate\Validation\ValidationException $ve) {
        return $this->apiResponse($ve->errors(), false, 'Validation error.', 422);
    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $ex) {
        return $this->apiResponse(null, false, 'Ad not found.', 404);
    } catch (\Exception $ex) {
        return $this->apiResponse(null, false, $ex->getMessage(), 500);
    }
}
public function deleteAd($uuid)
{
    try {
        $ad = Ad::where('uuid', $uuid)->firstOrFail();
        $ad->delete();

        return $this->apiResponse('Ad deleted', true, null, 200);
    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $ex) {
        return $this->apiResponse(null, false, 'Ad not found.', 404);
    } catch (\Exception $ex) {
        return $this->apiResponse(null, false, $ex->getMessage(), 500);
    }
}
      public function deleteAds($uuid)
    {
        $ad = Ad::where('uuid', $uuid)->firstOrFail();
        $ad->delete();

        return $this->apiResponse('Ad deleted', true,null,200,);
    }
    

public function blockUser($uuid)
{
    try {
        $user = User::where('uuid', $uuid)->firstOrFail();
        $user->blocked = !$user->blocked;
        $user->save();

        $message = $user->blocked 
            ? 'User has been blocked.' 
            : 'User has been unblocked.';

        return $this->apiResponse($user, true, $message, 200);
    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $ex) {
        return $this->apiResponse(null, false, 'User not found.', 404);
    } catch (\Exception $ex) {
        return $this->apiResponse(null, false, $ex->getMessage(), 500);
    }
}
public function listUsers()
{
    try {
        $users = User::select('uuid', 'name', 'email', 'blocked')->where('role_id', 2)->get();
        return $this->apiResponse($users, true, 'User list');
    } catch (\Exception $ex) {
        return $this->apiResponse(null, false, $ex->getMessage(), 500);
    }
}
    /**
     * Display a listing of the resource.
     */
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
    public function show(Admin $admin)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Admin $admin)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Admin $admin)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Admin $admin)
    {
        //
    }
}
