<?php

namespace App\Http\Controllers;

use App\Models\Reaction;
use Illuminate\Http\Request;
use App\Models\Ad;
use Illuminate\Support\Str;
use App\Http\Traits\GeneralTrait;

class ReactionController extends Controller
{
    use GeneralTrait;
    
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
public function createReaction(Request $request, $uuid)
{
    try {
        
        $ad = Ad::where('uuid', $uuid)->firstOrFail();

       
        $reaction = Reaction::updateOrCreate(

           [
        'user_id' => auth()->id(),
        'ad_id'   => $ad->id
           ],
           [
        'type' => $request->type ?? 'like',
        'uuid' => (string) Str::uuid()
           ]
);


        return $this->apiResponse($reaction, true, 'Reaction saved successfully.', 200);

    } catch (\Exception $ex) {
        return $this->apiResponse(null, false, $ex->getMessage(), 500);
    }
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
    public function show(Reaction $reaction)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Reaction $reaction)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Reaction $reaction)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Reaction $reaction)
    {
        //
    }
}
