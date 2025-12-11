@extends('tempelates.app')

@section('content')
    <div class="container mx-auto p-4 md:p-8 max-w-6xl">
        <a href="{{ route('admin.index') }}" class="text-blue-400 hover:text-blue-500 text-sm">&larr; Back to Dashboard</a>
        <h1 class="text-3xl font-bold text-white my-4">
            Manage Posts ({{ $posts->count() }})
        </h1>

        <div class="bg-zinc-900 border border-zinc-800 rounded-lg overflow-hidden">
            <table class="w-full text-left text-gray-300">
                <thead class="bg-zinc-800 text-sm text-gray-400 uppercase">
                    <tr>
                        <th class="p-4">Image</th>
                        <th class="p-4">User</th>
                        <th class="p-4">Caption</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($posts as $post)
                        <tr class="border-b border-zinc-800 {{ $post->trashed() ? 'opacity-50 bg-zinc-950' : '' }}">
                            <td class="p-4">
                                @if ($post->image)
                                    <img src="{{ asset('storage/' . $post->image) }}" class="w-16 h-16 object-cover rounded">
                                @elseif ($post->video)
                                    <video class="w-16 h-16 rounded" muted>
                                        <source src="{{ asset('storage/' . $post->video) }}">
                                    </video>    
                                @else
                                    <span class="text-gray-400 text-sm">Unknown file</span>
                                @endif
                            </td>
                            <td class="p-4 text-sm font-semibold text-white">{{ $post->user->name ?? 'User Deleted' }}</td>
                            <td class="p-4 text-sm">{{ Str::limit($post->caption, 50) }}</td>
                            <td class="p-4 text-sm">
                                @if($post->trashed())
                                    <span class="text-red-500 font-bold">Deleted</span>
                                @else
                                    <span class="text-green-500 font-bold">Active</span>
                                @endif
                            </td>
                            <td class="p-4 text-sm">
                                @if($post->trashed())
                                    {{-- 1. Tombol RESTORE --}}
                                    <form action="{{ route('admin.posts.restore', $post->id) }}" method="POST" class="inline-block">
                                        @csrf
                                        <button type="submit" class="text-green-500 hover:text-green-400 font-bold">Restore</button>
                                    </form>
                                    <span class="text-zinc-600">|</span>
                                    <form action="{{ route('admin.posts.forceDelete', $post->id) }}" method="POST"
                                        class="inline-block"
                                        onsubmit="return confirm('HAPUS PERMANEN? Data ini tidak bisa kembali!');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-500 font-bold">Force
                                            Delete</button>
                                    </form>
                                @else
                                    <form action="{{ route('post.destroy', $post->id) }}" method="POST"
                                        onsubmit="return confirm('Pindahkan post ini ke sampah?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-400 font-bold">Delete
                                            (Soft)</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-4 text-center text-gray-500">No posts found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection