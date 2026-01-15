<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\VideoPosts\StoreVideoPostRequest;
use App\Http\Requests\VideoPosts\UpdateVideoPostRequest;
use App\Http\Resources\CommentCollection;
use App\Http\Resources\VideoPostResource;
use App\Models\VideoPost;
use Illuminate\Http\Request;

class VideoPostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $videoPosts = VideoPost::all();
        return VideoPostResource::collection($videoPosts);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreVideoPostRequest $request)
    {

        $videoPost = VideoPost::create($request->validated());

        return new VideoPostResource($videoPost);
    }

    /**
     * Display the specified resource.
     */
    public function show(VideoPost $videoPost)
    {

        $comments = $videoPost->comments()
            ->with(['comments'])
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->cursorPaginate(5);

        return response()->json([
            'videoPost' => new VideoPostResource($videoPost),
            'comments' => new CommentCollection($comments),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateVideoPostRequest $request, VideoPost $videoPost)
    {

        $videoPost->update($request->validated());

        return new VideoPostResource($videoPost);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VideoPost $videoPost)
    {
        $videoPost->delete();
        return response()->noContent();
    }
}
