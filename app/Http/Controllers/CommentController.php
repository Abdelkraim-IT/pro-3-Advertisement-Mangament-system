<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use App\Models\Ad;
use Illuminate\Support\Str;
use App\Http\Traits\GeneralTrait;
use App\Notifications\CommentRepliedNotification;
class CommentController extends Controller
{
    use GeneralTrait;
    /**
     * Display a listing of the resource.
     */
    public function createComment(Request $request, $uuid)
{
    try {
        
        $ad = Ad::where('uuid', $uuid)->firstOrFail();

       
        if (!$request->filled('comment')) {
            return $this->apiResponse(null, false, 'Comment content is required.', 422);
        }

        
        $comment = Comment::create([
            'user_id' => auth()->id(),
            'ad_id'   => $ad->id,
            'uuid'    => (string) Str::uuid(),
            'comment' => $request->comment
        ]);

        return $this->apiResponse($comment, true, 'Comment added successfully.', 201);

    } catch (\Exception $ex) {
        return $this->apiResponse(null, false, $ex->getMessage(), 500);
    }
}
public function storeComment(Request $request, $uuid)
{
    try {
        $ad = Ad::where('uuid', $uuid)->firstOrFail();

        $comment = Comment::create([
            'uuid'    => (string) Str::uuid(),
            'ad_id'     => $ad->id,
            'user_id'   => auth()->id(),
            'comment'      => $request->comment,
            'parent_id' => $request->parent_id 
        ]);
           
           
        if ($request->filled('parent_id')) {
            $parentComment = Comment::find($request->parent_id);
            if ($parentComment && $parentComment->user_id !== auth()->id()) {
                $parentComment->user->notify(new CommentRepliedNotification($comment));
            }
        }
         
        
        return $this->apiResponse($comment, true, null,  201);
    } catch (\Exception $ex) {
        return $this->apiResponse(null, false, $ex->getMessage(), 500);
    }
}


public function getCommentsWithReplies($uuid)
{
    try {
      
        $ad = Ad::where('uuid', $uuid)->firstOrFail();

        
        $comments = $ad->comments()
                       ->with(['replies.user', 'user']) 
                       ->whereNull('parent_id')        
                       ->latest()
                       ->get();

        return $this->apiResponse($comments, true, 'Comments loaded successfully.', 200);

    } catch (\Exception $ex) {
        return $this->apiResponse(null, false, $ex->getMessage(), 500);
    }
}
public function getCommentsWithReplies1($uuid)
{
    try {
        
        $ad = Ad::select('id')->where('uuid', $uuid)->firstOrFail();

        
        $comments = $ad->comments()
            ->with([
                'user:id,name',                  
                'replies' => function ($q) {
                    $q->with('user:id,name')     
                      ->select('id', 'comment', 'parent_id', 'user_id', 'created_at'); 
                }
            ])
            ->whereNull('parent_id')
            ->select('id', 'comment', 'ad_id', 'user_id', 'created_at')  
            ->latest()
            ->get();

        return $this->apiResponse($comments, true, 'Comments loaded successfully.', 200);

    } catch (\Exception $ex) {
        return $this->apiResponse(null, false, $ex->getMessage(), 500);
    }
}
public function getNotifications()
{
    $notifications = auth()->user()->notifications()->latest()->get();

    return $this->apiResponse($notifications, true, 'User notifications', 200);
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
    public function show(Comment $comment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Comment $comment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Comment $comment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Comment $comment)
    {
        //
    }
}
