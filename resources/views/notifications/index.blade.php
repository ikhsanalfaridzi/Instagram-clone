@extends('tempelates.app')

@section('content')
<div class="p-6 text-white">

    <h1 class="text-xl font-bold mb-4">Notifications</h1>

    @forelse ($notifications as $notif)
        <div class="p-4 bg-zinc-900 border border-zinc-800 rounded mb-3">
            <p>{{ $notif->message }}</p>
            <span class="text-xs text-gray-500">
                {{ $notif->created_at->diffForHumans() }}
            </span>
        </div>
    @empty
        <p class="text-gray-400">No notifications yet.</p>
    @endforelse

</div>
@endsection
