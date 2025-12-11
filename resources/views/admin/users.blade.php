@extends('tempelates.app')

@section('content')
<div class="container mx-auto p-4 md:p-8 max-w-6xl">
    <a href="{{ route('admin.index') }}" class="text-blue-400 hover:text-blue-500 text-sm">&larr; Back to Dashboard</a>
    <h1 class="text-3xl font-bold text-white my-4">
        Manage Users ({{ $users->count() }})
    </h1>

    <div class="bg-zinc-900 border border-zinc-800 rounded-lg overflow-hidden">
        <table class="w-full text-left text-gray-300">
            <thead class="bg-zinc-800 text-sm text-gray-400 uppercase">
                <tr>
                    <th class="p-4">Name</th>
                    <th class="p-4">Email</th>
                    <th class="p-4">Role</th>
                    <th class="p-4">Joined</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr class="border-b border-zinc-800">
                    <td class="p-4 font-semibold text-white">{{ $user->name }}</td>
                    <td class="p-4">{{ $user->email }}</td>
                    <td class="p-4">
                        @if($user->role == 'admin')
                            <span class="bg-red-600 text-white text-xs font-bold px-2 py-1 rounded">ADMIN</span>
                        @else
                            <span class="bg-blue-600 text-white text-xs font-bold px-2 py-1 rounded">USER</span>
                        @endif
                    </td>
                    <td class="p-4 text-sm">{{ $user->created_at->format('d M Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="p-4 text-center text-gray-500">No users found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection