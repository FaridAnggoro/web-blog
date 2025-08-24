<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    public function index()
    {
        $posts = Post::get();
        return view('blog', ['postList' => $posts]);
    }

    public function show($id)
    {
        $post = Post::findOrFail($id);
        return view('detail_blog', ['postDetail' => $post]);
    }

    public function add(Request $request)
    {
        return view('create_blog');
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

        return redirect('/blog');
    }

    public function edit($id)
    {
        $post = Post::findOrFail($id);
        return view('edit_blog', compact('post'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|max:100',
            'content' => 'required',
            'slug' => 'required',
            'image'   => 'nullable|image|mimes:jpeg,png,jpg,gif',
        ]);

        $post = Post::findOrFail($id);

        if ($post->user_id !== auth()->id()) {
            return redirect('/blog')->withErrors('Anda tidak punya izin untuk mengedit postingan ini.');
        }

        // Update field biasa
        $post->title   = $request->title;
        $post->content = $request->content;
        $post->slug    = $request->slug;

        // Kalau ada gambar baru
        if ($request->hasFile('image')) {
            // Hapus gambar lama (opsional)
            if ($post->image && file_exists(storage_path('app/public/image/' . $post->image))) {
                unlink(storage_path('app/public/image/' . $post->image));
            }

            // Simpan gambar baru
            $imageName = time() . '.' . $request->image->extension();
            $request->image->storeAs('public/image', $imageName);

            $post->image = $imageName;
        }

        $post->save();

        return redirect('/blog');
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);

        if ($post->user_id !== auth()->id()) {
            return redirect('/blog')->withErrors('Anda tidak punya izin untuk menghapus postingan ini.');
        }

        $post->delete();
        return redirect('/blog');
    }
}
