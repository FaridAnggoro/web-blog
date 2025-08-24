<?php

namespace App\Http\Controllers;

use App\Http\Resources\PostDetailResource;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('writer:id,username')->get();
        return PostDetailResource::collection($posts); // mengambil semua data
    }

    public function show($id)
    {
        $post = Post::with('writer:id,username')->findOrFail($id);
        return new PostDetailResource($post); // mengambil satu data
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:100',
            'content' => 'required',
            'slug' => 'required',
        ]);


        $image = null;
        // upload file gambar
        if ($request->file) {
            $fileName = $this->generateRandomString();
            $extension = $request->file->extension();
            $image = $fileName . '.' . $extension;

            // upload file gambar
            Storage::putFileAs('image', $request->file, $image);
        }

        $request['image'] = $image;
        $request['author'] = Auth::user()->id; // ambil user yang sedang login
        $post = Post::create($request->all());
        return response()->json([
            'message' => 'Data berhasil ditambahkan.',
            'data' => new PostDetailResource($post->loadMissing('writer:id,username'))
        ]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|max:100',
            'content' => 'required',
            'slug' => 'required',
        ]);

        $post = Post::findOrFail($id);
        $post->update($request->all());
        return response()->json([
            'message' => 'Data berhasil diperbarui.',
            'data' => new PostDetailResource($post->loadMissing('writer:id,username'))
        ]);
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();
        return response()->json([
            'message' => 'Data berhasil dihapus.',
            'data' => new PostDetailResource($post->loadMissing('writer:id,username'))
        ]);
    }

    function generateRandomString($length = 30)
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';

        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[random_int(0, $charactersLength - 1)];
        }

        return $randomString;
    }
}
