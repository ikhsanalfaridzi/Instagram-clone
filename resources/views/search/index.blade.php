@extends('tempelates.app') 

@section('content')
<div class="container mx-auto p-4 md:p-8 max-w-4xl">

    <form action="{{ route('search.index') }}" method="GET" class="mb-6">
        <input 
            type="text" 
            name="q" 
            placeholder="Search users or posts..." 
            class="w-full bg-zinc-800 text-white p-3 rounded-lg border border-zinc-700 focus:outline-none focus:border-zinc-500"
            value="{{ $query ?? '' }}"
        >
    </form>

    <div x-data="{ 
            @if ($query)
                /* Jika ada query, tab default adalah 'users' (jika ada) atau 'posts' */
                activeTab: '{{ $users->count() > 0 ? 'users' : 'posts' }}'
            @else
                /* Jika tidak ada query, tab default adalah 'posts' (mode Explore) */
                activeTab: 'posts'
            @endif
         }">
        
        @if ($query)
            <div class="flex space-x-6 border-b border-zinc-800 mb-6">
                <button 
                    @click="activeTab = 'users'" 
                    :class="{ 'border-white text-white': activeTab === 'users', 'border-transparent text-gray-500': activeTab !== 'users' }"
                    class="py-2 px-1 border-b-2 font-semibold"
                >
                    Users ({{ $users->count() }})
                </button>
                <button 
                    @click="activeTab = 'posts'" 
                    :class="{ 'border-white text-white': activeTab === 'posts', 'border-transparent text-gray-500': activeTab !== 'posts' }"
                    class="py-2 px-1 border-b-2 font-semibold"
                >
                    Posts ({{ $posts->count() }})
                </button>
            </div>

            <div x-show="activeTab === 'users'" class="space-y-4">
                @forelse ($users as $user)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <img class="h-12 w-12 rounded-full object-cover" 
                                 src="{{ $user->avatar ? asset('storage/' . $user->avatar) : 'https://via.placeholder.com/48/000000/FFFFFF?text=' . substr($user->name, 0, 1) }}" 
                                 alt="Avatar">
                            <div>
                                <a href="{{ route('profile.public', $user->name) }}" class="text-sm font-semibold text-white hover:underline">{{ $user->name }}</a>
                                <div class="text-xs text-gray-500">{{ $user->email }}</div>
                            </div>
                        </div>
                        </div>
                @empty
                    <p class="text-gray-400 text-center py-10">No users found matching "{{ $query }}".</p>
                @endforelse
            </div>

            <div x-show="activeTab === 'posts'">
                @if ($posts->isEmpty())
                    <p class="text-gray-400 text-center py-10">No posts found matching "{{ $query }}".</p>
                @else
                    <div class="grid grid-cols-3 gap-1 md:gap-4">
                        @foreach ($posts as $post)
                            <div class="aspect-square block w-full">
                                @if ($post->image)
                                    <img src="{{ asset('storage/' . $post->image) }}" class="w-full h-auto object-cover"
                                        alt="post image">
                                @elseif ($post->video)
                                    <video src="{{ asset('storage/' . $post->video) }}" controls class="w-full h-auto object-cover"
                                        alt="post video"></video>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        @else
            <h2 class="text-white font-semibold text-lg mb-4">Explore</h2>
            <div class="grid grid-cols-3 gap-1 md:gap-4">
                @forelse ($posts as $post)
                    <div class="aspect-square block w-full">
                        <img src="{{ asset('storage/' . $post->image) }}" class="w-full h-full object-cover" alt="post image">
                    </div>
                @empty
                     <p class="text-gray-400 col-span-3 text-center py-10">No posts to explore yet.</p>
                @endforelse
            </div>
        @endif
        
    </div>
</div>
@endsection