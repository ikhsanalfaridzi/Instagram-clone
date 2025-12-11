<?php

namespace App\Http\Controllers;

use App\Models\Follow;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Notification;

class FollowController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Follow $follow)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Follow $follow)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Follow $follow)
    {
        //
    }

    public function store(Request $request)
{
    $request->validate(['user_id' => 'required|exists:users,id']);

    $userToFollow = User::find($request->user_id);
    $currentUser = auth()->user();

    // menambahkan follow
    $currentUser->following()->attach($userToFollow->id);

    // TAMBAH NOTIFIKASI
    Notification::create([
        'user_id' => $userToFollow->id,
        'message' => $currentUser->name . ' started following you',
    ]);

    return back()->with('success', 'Berhasil follow ' . $userToFollow->name);
}




    /**
     * Unfollow seorang user.
     */
    public function destroy(Request $request)
{
    $request->validate(['user_id' => 'required|exists:users,id']);

    $userToUnfollow = User::find($request->user_id);
    $currentUser = auth()->user();

    // menghapus follow
    $currentUser->following()->detach($userToUnfollow->id);

    return back()->with('success', 'Berhasil unfollow ' . $userToUnfollow->name);
}

}
