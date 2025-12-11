<?php

namespace App\Http\Controllers;

use App\Models\Post; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PostController extends Controller
{
    /**
     * CREATE: Menampilkan halaman form upload
     */
    public function create()
    {
        return view('post.create');
    }

    /**
     * CREATE: Menyimpan data post baru
     */
    public function store(Request $request)
    {
        // 1. Validasi
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5048',
            'video' => 'nullable|mimetypes:video/mp4,video/avi,video/mpeg,video/quicktime|max:30000',
            'caption' => 'nullable|string|max:2000',

        ]);

        // 2. Simpan gambar
        $imagePath = Null;
        $videoPath = Null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('posts/images', 'public');
        }
        if ($request->hasFile('video')) {
            $videoPath = $request->file('video')->store('posts/videos', 'public');
        }

        // 3. Simpan ke database
        auth()->user()->posts()->create([
            'image' => $imagePath,
            'video' => $videoPath,
            'caption' => $request->caption,
        ]);

        // 4. Redirect ke home dengan pesan sukses
        return redirect()->route('home')->with('success', 'Postingan berhasil dibuat!');
    }

    /**
     * UPDATE: Menampilkan halaman form edit (hanya caption)
     */
    public function edit(Post $post) // <-- Ini namanya Route Model Binding
    {
        // Cek otorisasi: hanya pemilik post yang boleh edit
        if ($post->user_id !== auth()->id()) {
            abort(403); // 403 = Forbidden
        }

        return view('post.edit', [
            'post' => $post
        ]);
    }

    /**
     * UPDATE: Menyimpan data editan caption
     */
    public function update(Request $request, Post $post)
    {
        // Cek otorisasi
        if ($post->user_id !== auth()->id()) {
            abort(403);
        }

        // Validasi
        $request->validate([
            'caption' => 'nullable|string|max:2000',
        ]);

        // Update datanya
        $post->update([
            'caption' => $request->caption,
        ]);

        return redirect()->route('profile.index')->with('success', 'Caption berhasil di-update!');
    }

    /**
     * DELETE: Menghapus postingan
     */
    public function destroy(Post $post)
    {
        // Cek otorisasi
        if ($post->user_id !== auth()->id()) {
            abort(403);
        }

        // 1. Hapus file gambar dari storage
        Storage::disk('public')->delete($post->image);

        // 2. Hapus data dari database
        $post->delete();

        return back()->with('success', 'Postingan berhasil dihapus.');
    }
}