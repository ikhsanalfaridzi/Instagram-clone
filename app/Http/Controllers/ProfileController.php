<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Post;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage; 
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UsersExport;
use Illuminate\Support\Facades\Response;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $user = auth()->user();
    $following_list = $user->following;
    $followers_list = $user->followers;

    $posts = $user->posts; 

    return view('profile.index', [
        'following_list' => $following_list,
        'followers_list' => $followers_list,
        'posts' => $posts, 
    ]);
}

    public function showHome()
{
    // feed posts
    $posts = Post::latest()->paginate(10);

    // stories: 1 post terbaru per user (sesuai logika kamu)
    $stories = Post::orderBy('created_at', 'desc')
        ->get()
        ->groupBy('user_id')
        ->map(function ($group) {
            return $group->first();
        });

    // suggested users: ambil user yang bukan diri sendiri dan belum di-follow
    $currentUser = auth()->user();

    // ambil id yang sudah di-follow (pakai relasi following di User model)
    $followingIds = $currentUser->following()->pluck('users.id')->toArray();

    // tambahkan id sendiri supaya nggak muncul
    $exclude = array_merge($followingIds, [$currentUser->id]);

    $suggestedUsers = User::whereNotIn('id', $exclude)
        ->latest()
        ->take(5)
        ->get();

    return view('home', compact('posts', 'stories', 'suggestedUsers'));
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
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit()
    {
        return view('profile.edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $request->validate([
            'name' => 'nullable|string|max:255',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'bio' => 'nullable|string|max:1000',
            'website' => 'nullable|string|max:255', 
        ]);

        $user = auth()->user(); 

        $dataToUpdate = [
            'name' => $request->name,
            'bio' => $request->bio,
            'website' => $request->website,
        ];

        if ($request->hasFile('avatar')) {
            
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            $path = $request->file('avatar')->store('avatars', 'public');

            $dataToUpdate['avatar'] = $path;
        }
        
        $user->update($dataToUpdate);
        
        return redirect()->route('profile.edit')->with('success', 'Profile updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    /**
     * Memproses data dari form register.
     */
    public function storeRegister(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // 2. Buat user baru (tanpa 'username')
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user', 
        ]);
        
        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    /**
 * Menampilkan halaman login DAN daftar akun yang diingat.
 */
public function showLogin()
{
    // 1. Ambil array ID user yang diingat dari session
    $accountIds = session('remembered_users', []);

    // 2. Ambil data user dari database berdasarkan ID tadi
    $rememberedUsers = User::whereIn('id', $accountIds)->get();

    // 3. Kirim data user itu ke view login
    return view('auth.login', [
        'rememberedUsers' => $rememberedUsers
    ]);
}

    /**
     * Memproses data dari form login.
     */
    public function storeLogin(Request $request)
{
    // 1. Validasi
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    // 2. Coba Login
    if (auth()->attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();

        // Ambil ID user dari session 'remembered_users'
        $accountIds = session('remembered_users', []);
        // Tambahkan ID user yang baru login
        if (!in_array(auth()->id(), $accountIds)) {
            $accountIds[] = auth()->id();
        }
        // Simpan kembali ke session
        session(['remembered_users' => $accountIds]);
        $user = auth()->user();

        if ($user->role == 'admin') {
            // Jika admin, kirim ke dashboard admin
            return redirect()->route('admin.index');
        }

        // Jika user biasa, kirim ke home
        return redirect()->route('home');
    }

    // 3. Jika Gagal Login
    return back()->withErrors([
        'email' => 'Email atau password salah.',
    ])->onlyInput('email');
}

public function showPublicProfile(User $user) // <-- $user otomatis didapat dari rute
{
    // 1. Cek jika user mencoba melihat profilnya sendiri
    if ($user->id === auth()->id()) {
        return redirect()->route('profile.index');
    }

    // 2. Ambil data untuk profil publik
    $posts = $user->posts()->get(); // Ambil post milik user tsb
    $followers_list = $user->followers; // Ambil daftar follower user tsb
    $following_list = $user->following; // Ambil daftar following user tsb

    // 3. Cek apakah KITA (user yg login) sudah mem-follow user ini
    $isFollowing = auth()->user()->following()->where('following_user_id', $user->id)->exists();

    // 4. Kirim semua data ke view baru
    return view('profile.public', [
        'user' => $user, // Data user yang profilnya dilihat
        'posts' => $posts,
        'followers_list' => $followers_list,
        'following_list' => $following_list,
        'isFollowing' => $isFollowing, // Status follow (true/false)
    ]);
}

    /**
     * Memproses logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login'); // Arahkan kembali ke halaman login
    }

    public function export(Request $request) // Pastikan nama method-nya 'exportData'
    {
        // 1. Dapatkan pengguna yang sedang login
        $user = Auth::user();

        // 2. Kumpulkan semua data (Ini masih sama dan sudah benar)
        $posts = $user->posts()->select('posts.*')->get();

        $fileName = 'data-post_' . $user->name . '_' . now()->format('Y-m-d') . '.xlsx'; // Ganti jadi .xlsx
        return Excel::download(new UsersExport($user, $posts), $fileName);
    }
}