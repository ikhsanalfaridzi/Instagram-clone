<?php

namespace App\Http\Controllers;

use App\Models\Post; 
use App\Models\User;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; 
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AdminExport;

class AdminController extends Controller
{
    /**
     * Menampilkan dashboard utama dan statistik.
     */
    public function index()
    {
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
     * Menampilkan halaman daftar user.
     */
    public function users()
    {
        $users = User::orderBy('name')->get();
        return view('admin.users', ['users' => $users]);
    }

    /**
     * Menampilkan halaman daftar SEMUA post (termasuk yang di-soft-delete).
     */
    public function posts()
    {
        $posts = Post::with('user')
                     ->withTrashed() // Mengambil semua, termasuk yang dihapus
                     ->latest()
                     ->get();

        return view('admin.posts', ['posts' => $posts]);
    }

    /**
     * Menampilkan daftar post yang memiliki laporan (Reported Posts).
     * Ini adalah antrian moderasi.
     */
    public function reportedPosts()
    {
        // 1. Ambil Postingan yang ID-nya ada di tabel 'reports'
        $reportedPostIds = Report::pluck('post_id')->unique();
        
        // 2. Ambil Postingan yang sesuai dengan ID tersebut
        $posts = Post::with('user', 'reports') // Eager load user dan reports
                     ->whereIn('id', $reportedPostIds)
                     ->withTrashed() // Sertakan post yang sudah di-trash (untuk audit)
                     ->latest()
                     ->get();

        return view('admin.reported_posts', ['posts' => $posts]);
    }

    /**
     * Melakukan Soft Delete pada post (Menyembunyikan).
     * Metode ini harus ditambahkan agar aksi moderasi di reported_posts.blade.php berfungsi.
     */
    public function softDeletePost($id)
    {
        $post = Post::findOrFail($id);
        $post->delete(); // <-- Perintah Soft Delete (mengisi kolom deleted_at)

        return back()->with('success', 'Postingan berhasil disembunyikan (Soft Deleted).');
    }

    /**
     * Mengembalikan post yang di-soft-delete (Restore).
     */
    public function restorePost($id)
    {
        $post = Post::onlyTrashed()->findOrFail($id);
        $post->restore(); 

        return back()->with('success', 'Postingan berhasil di-restore.');
    }

    /**
     * Menghapus post secara permanen (Force Delete).
     */
    public function forceDeletePost($id)
    {
        $post = Post::withTrashed()->findOrFail($id);

        // 1. Hapus file gambar/video dari storage
        // Lebih aman menggunakan if/else untuk image dan video
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        } elseif ($post->video) {
            Storage::disk('public')->delete($post->video);
        }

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
            'data' => [$userCount, $postCount, $trashedPostCount]
        ]);
    }
}