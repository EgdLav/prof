<?php

namespace App\Http\Controllers;

use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function get(Request $request): \Illuminate\Http\JsonResponse
    {
        $limit = $request->query('limit', 10);
        $search = $request->query('search', null);
        $query = Post::query()->whereHas('user', function ($q) {
            $q->where('status', 'active');
        });
        if ($search) $query->where('title', 'like', "%{$search}%");
        $posts = $query->paginate($limit);
        return response()->json(['data' => PostResource::Collection($posts)]);
    }

    public function getByUser(Request $request, User $user): \Illuminate\Http\JsonResponse
    {
        $limit = $request->query('limit', 10);
        $posts = $user->posts()->paginate($limit);
        return response()->json(['data' => [
            'nickname' => $user->nickname,
            'posts' => PostResource::Collection($posts)]
        ]);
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
        $v = validator($request->all(), [
            'title' => 'required|string|min:3',
            'description' => 'required|string|min:10',
            'img' => 'sometimes|image|mimes:jpeg,png,jpg|max:4608',
        ]);
        if ($v->fails()) {
            return $this->errors(errors: $v->errors());
        }
        $data = $v->validated();
        if ($request->hasFile('img')) {
            $imgName = Str::uuid() . '.' . $request->file('img')->getClientOriginalExtension();
            $request->file('img')->move(public_path('/images'), $imgName);
            $data['img'] = url('images/' . $imgName);
        } else $data['img'] = null;
        $data['user_id'] = auth()->id();
        $post = Post::create($data);
        return response()->json([
            'data' => new PostResource($post),
        ]);
    }

    public function update(Request $request, Post $post)
    {
        $v = validator($request->all(), [
            'title' => 'required|string|min:3',
            'description' => 'required|string|min:10',
            'img' => 'sometimes|image|mimes:jpeg,png,jpg|max:4608',
        ]);
        if ($v->fails()) {
            return $this->errors(errors: $v->errors());
        }
        $data = $v->validated();
        $user = auth()->user();
        if ($user['id'] != $post['id'])
            return $this->errors("GET OUT!!", code: 403);
        if ($request->hasFile('img')) {
            $imgName = Str::uuid() . '.' . $request->file('img')->getClientOriginalExtension();
            $request->file('img')->move(public_path('/images'), $imgName);
            $data['img'] = url('images/' . $imgName);
            if (file_exists($post['img']))
                unlink(public_path($post['img']));
        }
        $post->update($data);
        return response()->json(['data' => new PostResource($post)], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        //
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        if (auth()->id != $post['id']) {
            return $this->errors('GET OUT!!', code: 403);
        }
        if ($post->avatar && file_exists(public_path($post->avatar)))
            unlink(public_path($post->avatar));
        $post->delete();
        return response()->json([], 204);
    }

    public function like(Post $post)
    {
        $user = auth()->user();
        if ($post->likedBy()->contains($user->id)) {
            return $this->errors('There\'s already a like', code: 403);
        }
        $post->likedBy()->attach($user->id);
        return response()->json(['message' => 'success'], 201);
    }

    public function unlike(Post $post)
    {
        if (!$post->likedBy()->contains(auth()->user()->id)) {
            return $this->errors('no likes', code: 403);
        }
        $post->likedBy()->detach($post->id);
        return response()->json(['message' => 'success']);
    }
}
