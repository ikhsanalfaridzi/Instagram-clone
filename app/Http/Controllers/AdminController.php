<?php

namespace App\Http\Controllers;

use App\Models\Post; 
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; 
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AdminExport;

class AdminController extends Controller
{
    /**
     * Menampilkan dashboard utama
     */
    public function index()
    {
        // Kita kirim stats, misal jumlah user dan post
        $userCount = User::count();
        $postCount = Post::count(); // Hanya post aktif
        $trashedPostCount = Post::onlyTrashed()->count(); // Hanya post 'dihapus'

        return view('admin.index', [
            'userCount' => $userCount,
            'postCount' => $postCount,
            'trashedPostCount' => $trashedPostCount,
        ]);
    }

    /**
     * Menampilkan halaman daftar user
     */
    public function users()
    {
        $users = User::orderBy('name')->get();
        return view('admin.users', ['users' => $users]);
    }

    /**
     * Menampilkan halaman daftar post (termasuk yang di-soft-delete)
     */
    public function posts()
    {
        $posts = Post::with('user') // Ambil juga data user-nya
                     ->withTrashed() // <-- INI KUNCINYA: Ambil semua, termasuk yg di-trash
                     ->latest()
                     ->get();

        return view('admin.posts', ['posts' => $posts]);
    }

    /**
     * Mengembalikan post yang di-soft-delete
     */
    public function restorePost($id)
    {
        // Cari post HANYA di dalam 'sampah'
        $post = Post::onlyTrashed()->findOrFail($id);
        $post->restore(); // <-- Perintah mengembalikan

        return back()->with('success', 'Postingan berhasil di-restore.');
    }

    /**
     * Menghapus post secara permanen
     */
    public function forceDeletePost($id)
    {
        // Cari post di mana saja (termasuk 'sampah')
        $post = Post::withTrashed()->findOrFail($id);

        // 1. Hapus file gambar dari storage
        Storage::disk('public')->delete($post->image);

        // 2. Hapus permanen dari database
        $post->forceDelete();

        return back()->with('success', 'Postingan dihapus permanen.');
    }

    public function exportAdmin() 
{
    $users = User::select('id', 'name', 'email', 'role', 'created_at')->get();
    return Excel::download(new AdminExport($users), 'admin_export.xlsx');
}

public function chart()
{
    $userCount = \App\Models\User::count();
    $postCount = \App\Models\Post::whereNull('deleted_at')->count();
    $trashedPostCount = \App\Models\Post::onlyTrashed()->count();

    return response()->json([
        'labels' => ['Users', 'Active Posts', 'Trashed Posts'],
        'data'   => [$userCount, $postCount, $trashedPostCount]
    ]);
}

}