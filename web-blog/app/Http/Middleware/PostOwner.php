<?php

namespace App\Http\Middleware;

use App\Models\Post;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostOwner
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $currentUser = Auth::user(); // ambil user yang sedang login
        $post = Post::findOrFail($request->id); // ambil data postingan
        if ($post->author != $currentUser->id) {
            return response()->json([
                'message' => 'Hak akses ditolak, karena berusaha untuk melakukan perubahan data postingan yang bukan milik anda!',
            ], 404);
        } // pengecekan hak akses
        return $next($request);
    }
}
