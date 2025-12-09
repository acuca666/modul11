<?php

namespace App\Http\Controllers;

use App\Models\post;
use Illuminate\Http\Request;


class PostController extends Controller
{
    public function index()
    {
       $posts = post::all();
        $posts->each(function ($post) {
            if ($post->image) {
                $post->image = asset('storage/' . $post->image);
            }
        });
        return response()->json($posts);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'article' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

       return response()->json(post::create($request->all()), 201);
    }

    public function show($id)
    {
        return post::find($id);

        if (!$post) {
            return response()->json(['message' => 'Post not found'], 404);
        }
        return response()->json($post);
    }

    public function update(Request $request, $id)
    {
        $post = post::find($id);
        if (!$post) {
            return response()->json(['message' => 'Post not found'], 404);
        }

        $request->validate([
            'title' => 'string|max:255',
            'author' => 'string|max:255',
            'article' => 'nullable',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['title', 'author', 'article', 'image']);

        if ($request->hasFile('image')) {
            if ($post->image && \Storage::exists('public/' . $post->image)) {
                Storage::disk('public')->delete($post->image);
            }

            $image = $request->file('image');
            $imagename = time() . '_' . $image->getClientOriginalName();
            $imagepath = $image->storeAs('images', $imagename, 'public');
            $data['image'] = $imagepath;

        }

        $post->update($data);
        
        if ($post->image) {
            $post->image_url = asset('storage/' . $post->image);
        }
        return response()->json($post);
    }

    public function destroy($id)
    {
       $post = post::find($id);
       if (!$post) {
           return response()->json(['message' => 'Post not found'], 404);
       }

       if ($post->image && \Storage::exists('public/' . $post->image)) {
           \Storage::disk('public')->delete($post->image);
       }

       $post->delete();
       return response()->json(['message' => 'Post deleted successfully']);
    }
}
