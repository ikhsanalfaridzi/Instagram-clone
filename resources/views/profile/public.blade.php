@extends('tempelates.app')

@section('content')

<div x-data="{ openModal: '', selectedPostId: null }" class="container mx-auto p-4 md:p-8 max-w-4xl">

    <header class="mb-6">
        <div class="flex flex-col md:flex-row items-center">

            <div class="flex-shrink-0 mb-4 md:mb-0 md:mr-16">
                <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : 'https://via.placeholder.com/150/000000/FFFFFF?text=' . substr($user->name, 0, 1) }}" 
                     class="w-24 h-24 md:w-36 md:h-36 rounded-full object-cover border-2 border-zinc-800 p-1">
            </div>

            <div class="flex-grow">

                <div class="hidden md:flex items-center space-x-4 mb-4">
                    <h1 class="text-2xl font-light text-white">{{ $user->name }}</h1>

                    @if ($isFollowing)
                        <form action="{{ route('follow.destroy') }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="user_id" value="{{ $user->id }}">
                            <button type="submit" class="bg-zinc-800 hover:bg-zinc-700 text-white font-semibold py-1 px-3 rounded text-sm">
                                Following
                            </button>
                        </form>
                    @else
                        <form action="{{ route('follow.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="user_id" value="{{ $user->id }}">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-1 px-3 rounded text-sm">
                                Follow
                            </button>
                        </form>
                    @endif

                    {{-- Tombol Message (masih palsu) --}}
                    <a href="#" class="bg-zinc-800 hover:bg-zinc-700 text-white font-semibold py-1 px-3 rounded text-sm">
                        Message
                    </a>

                </div>

                <div class="md:hidden flex items-center justify-center space-x-4 mb-4">
                    <h1 class="text-2xl font-light text-white">{{ $user->name }}</h1>
                </div>

                <div class="hidden md:flex space-x-8 mb-4">
                    <div><strong class="font-semibold text-white">{{ $posts->count() }}</strong> posts</div>

                    <button @click="openModal = 'followers'" class="text-left">
                        <strong class="font-semibold text-white">{{ $followers_list->count() }}</strong> followers
                    </button>

                    <button @click="openModal = 'following'" class="text-left">
                        <strong class="font-semibold text-white">{{ $following_list->count() }}</strong> following
                    </button>
                </div>

                <div class="hidden md:block">
                    <p class="font-semibold text-white">{{ $user->name }}</p>
                    <p class="text-white whitespace-pre-line">{{ $user->bio }}</p>
                </div>
            </div>
        </div>

        <div class="md:hidden grid grid-cols-2 gap-2 w-full mt-4">
            @if ($isFollowing)
                <form action="{{ route('follow.destroy') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="user_id" value="{{ $user->id }}">
                    <button type="submit" class="w-full bg-zinc-800 hover:bg-zinc-700 text-white font-semibold py-2 px-3 rounded text-sm">
                        Following
                    </button>
                </form>
            @else
                <form action="{{ route('follow.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="user_id" value="{{ $user->id }}">
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-3 rounded text-sm">
                        Follow
                    </button>
                </form>
            @endif
            {{-- Tombol Message (Mobile) --}}
            <a href="#" class="w-full text-center bg-zinc-800 hover:bg-zinc-700 text-white font-semibold py-2 px-3 rounded text-sm">
                Message
            </a>
        </div>


        <div class="md:hidden mt-4">
            <p class="font-semibold text-white">{{ $user->name }}</p>
            <p class="text-white whitespace-pre-line">{{ $user->bio }}</p>
        </div>

        <div class="md:hidden flex justify-around border-t border-b border-zinc-800 py-2 mt-4 text-center">
            <div class="text-center">
                <strong class="block font-semibold text-white">{{ $posts->count() }}</strong>
                <span class="text-gray-400 text-sm">posts</span>
            </div>

            <button @click="openModal = 'followers'" class="text-center">
                <strong class="block font-semibold text-white">{{ $followers_list->count() }}</strong>
                <span class="text-gray-400 text-sm">followers</span>
            </button>

            <button @click="openModal = 'following'" class="text-center">
                <strong class="block font-semibold text-white">{{ $following_list->count() }}</strong>
                <span class="text-gray-400 text-sm">following</span>
            </button>
        </div>
    </header>

    <div class="border-t border-zinc-800">
        <div class="flex justify-center space-x-12">
            <a href="#" class="flex items-center space-x-1 py-3 border-t-2 border-gray-200 font-semibold text-sm text-gray-200">
                <i class="bi bi-grid-3x3"></i>
                <span>POSTS</span>
            </a>
            <a href="#" class="flex items-center space-x-1 py-3 text-gray-500 font-semibold text-sm">
                <i class="bi bi-person-bounding-box"></i>
                <span>TAGGED</span>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-3 gap-1 md:gap-4">
        @forelse ($posts as $post)
            <button @click="selectedPostId = {{ $post->id }}" class="aspect-square block w-full focus:outline-none">
                <img src="{{ asset('storage/' . $post->image) }}" class="w-full h-full object-cover"
                     alt="post image">
            </button>
        @empty
        <div class="col-span-3 text-center text-gray-500 py-10">
            <h2 class="text-2xl">Belum ada postingan.</h2>
        </div>
        @endforelse
    </div>

    <div 
        x-show="openModal !== ''" 
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-black bg-opacity-70 z-40 flex items-center justify-center"
        style="display: none;"
    >
        <div 
            @click.away="openModal = ''"
            class="bg-zinc-900 rounded-lg w-full max-w-sm h-[400px] flex flex-col"
        >
            <div class="flex items-center justify-between p-3 border-b border-zinc-800">
                <h2 x-show="openModal === 'followers'" class="font-semibold text-white">Followers</h2>
                <h2 x-show="openModal === 'following'" class="font-semibold text-white">Following</h2>
                <button @click="openModal = ''" class="text-white text-xl">
                    <i class="bi bi-x"></i>
                </button>
            </div>

            <div class="overflow-y-auto p-4 space-y-3">
                <div x-show="openModal === 'followers'">
                    @forelse($followers_list as $user)
                        <div class="flex items-center">
                            <img class="h-10 w-10 rounded-full object-cover" 
                                 src="{{ $user->avatar ? asset('storage/' . $user->avatar) : 'https://via.placeholder.com/40/000000/FFFFFF?text=' . substr($user->name, 0, 1) }}" 
                                 alt="Avatar">
                            <div class="ml-3">
                                <a href="{{ route('profile.public', $user->name) }}" class="text-sm font-semibold text-white hover:underline">{{ $user->name }}</a>
                                <div class="text-xs text-gray-500">{{ $user->email }}</div>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center">No followers yet.</p>
                    @endforelse
                </div>

                <div x-show="openModal === 'following'">
                    @forelse($following_list as $user)
                        <div class="flex items-center">
                            <img class="h-10 w-10 rounded-full object-cover" 
                                 src="{{ $user->avatar ? asset('storage/' . $user->avatar) : 'https://via.placeholder.com/40/000000/FFFFFF?text=' . substr($user->name, 0, 1) }}" 
                                 alt="Avatar">
                            <div class="ml-3">
                                <a href="{{ route('profile.public', $user->name) }}" class="text-sm font-semibold text-white hover:underline">{{ $user->name }}</a>
                                <div class="text-xs text-gray-500">{{ $user->email }}</div>
                            d/iv>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center">Not following anyone yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    <div 
        x-show="selectedPostId !== null" 
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-black bg-opacity-80 z-50 flex items-center justify-center p-4"
        style="display: none;"
    >
        <button @click="selectedPostId = null" class="absolute top-4 right-4 text-white text-3xl z-50">
            <i class="bi bi-x"></i>
        </button>

        <div 
            @click.away="selectedPostId = null"
            class="bg-black border border-zinc-800 w-full max-w-5xl h-[90vh] flex flex-col md:flex-row"
        >
            @foreach($posts as $post)
                <div x-show="selectedPostId === {{ $post->id }}" class="flex flex-col md:flex-row w-full h-full" style="display: none;">

                    <div class="w-full md:w-2/3 bg-zinc-900 flex items-center justify-center h-1/2 md:h-full">
                        <img src="{{ asset('storage/' . $post->image) }}" class="max-h-full max-w-full object-contain">
                    </div>

                    <div class="w-full md:w-1/3 flex flex-col text-white p-4 h-1/2 md:h-full">

                        <header class="flex items-center space-x-3 pb-4 border-b border-zinc-800">
                             <img src="{{ $post->user->avatar ? asset('storage/' . $post->user->avatar) : 'https://via.placeholder.com/32/000000/FFFFFF?text=' . substr($post->user->name, 0, 1) }}" 
                                  class="h-8 w-8 rounded-full object-cover">
                             <strong class="text-sm font-semibold">{{ $post->user->name }}</strong>
                        </header>

                        <div class="py-4 flex-grow overflow-y-auto no-scrollbar">
                            @if($post->caption)
                            <div class="flex items-start space-x-3 mb-4">
                                <img src="{{ $post->user->avatar ? asset('storage/' . $post->user->avatar) : 'https://via.placeholder.com/32/000000/FFFFFF?text=' . substr($post->user->name, 0, 1) }}" 
                                     class="h-8 w-8 rounded-full object-cover">
                                <div>
                                    <strong class="text-sm font-semibold">{{ $post->user->name }}</strong>
                                    <p class="text-sm whitespace-pre-line">{{ $post->caption }}</p>
                                </div>
                            </div>
                            @endif
                        </div>

                        <footer class="border-t border-zinc-800 pt-4">
                            <div class="flex space-x-4 text-white text-2xl mb-2">
                                <button><i class="bi bi-heart"></i></button>
                                <button><i class="bi bi-chat"></i></button>
                                <button><i class="bi bi-send"></i></button>
                                <button class="ml-auto"><i class="bi bi-bookmark"></i></button>
                            </div>
                            <div class="text-sm font-semibold text-white">1,234 likes</div>
                            <div class="text-xs text-gray-500 uppercase mt-1">{{ $post->created_at->diffForHumans() }}</div>
                        </footer>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    </div> 
@endsection