<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\User;
use App\Http\Resources\UserFollowResource;
use App\Http\Traits\GeneralTrait;

class FollowController extends Controller

{  
    use GeneralTrait;

public function follow(Request $request, $uuid)
{
    $user = User::where('uuid', $uuid)->firstOrFail();

    
    if (auth()->user()->uuid === $user->uuid) {
        return $this->apiResponse(null, false, 'You cannot follow yourself', 400);
    }

   
    auth()->user()->following()->syncWithoutDetaching([$user->id]);

    return $this->apiResponse(null, true, 'Followed successfully', 200);
}

    public function unfollow(Request $request, $uuid)
    {
        $user = User::where('uuid', $uuid)->firstOrFail();

        auth()->user()->following()->detach($user->id);

        return $this->apiResponse(null, true, 'Unfollowed successfully', 200);
    }


public function following(Request $request)
{
    $user = auth()->user()->load('following');
    $user->following->makeHidden(['id', 'pivot']); 
    return $this->apiResponse($user->following, true, null, 200);
}

public function followers(Request $request)
{
    $user = auth()->user()->load('followers');
    $user->followers->makeHidden(['id', 'pivot']);
    return $this->apiResponse($user->followers, true, null, 200);
}



    public function followStats($uuid)
    {
        $user = User::where('uuid', $uuid)->firstOrFail();

        $data = [
            'followers_count' => $user->followers()->count(),
            'following_count' => $user->following()->count(),
            ];

        return $this->apiResponse($data, true, null, 200);
    }


}
