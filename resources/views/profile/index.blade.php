@extends('tempelates.app') 

@section('content')

<div x-data="{ openModal: '', selectedPostId: null }" class="container mx-auto p-4 md:p-8 max-w-4xl">

    <header class="mb-6">
        <div class="flex flex-col md:flex-row items-center">
            
            <div class="flex-shrink-0 mb-4 md:mb-0 md:mr-16">
                <img src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : 'https://via.placeholder.com/150/000000/FFFFFF?text=A' }}" 
                     class="w-24 h-24 md:w-36 md:h-36 rounded-full object-cover border-2 border-zinc-800 p-1">
            </div>

            <div class="flex-grow">
                
                <div class="hidden md:flex items-center space-x-4 mb-4">
                    <h1 class="text-2xl font-light text-white">{{ auth()->user()->name }}</h1>
                    <a href="{{ route('profile.edit') }}" class="bg-zinc-800 hover:bg-zinc-700 text-white font-semibold py-1 px-3 rounded text-sm">Edit Profile</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-2xl text-gray-200 hover:text-gray-400">
                            <i class="bi bi-gear"></i>
                        </button>
                                <a
                              href="{{ route('profile.export') }}" 
                          class="bg-blue-600 hover:bg-blue-700 text-white font-semibold mb-2 py-1 px-2 rounded">Export (.xlsx)</a>
                    </form>
                </div>

                <div class="md:hidden flex items-center justify-center space-x-4 mb-4">
                    <h1 class="text-2xl font-light text-white">{{ auth()->user()->name }}</h1>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-2xl text-gray-200 hover:text-gray-400">
                            <i class="bi bi-gear"></i>
                        </button>
                    </form>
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
                    <p class="font-semibold text-white">{{ auth()->user()->name }}</p>
                    <p class="text-white whitespace-pre-line">{{ auth()->user()->bio }}</p>
                </div>
            </div>
        </div>

        <a href="{{ route('profile.edit') }}" class="md:hidden block w-full bg-zinc-800 hover:bg-zinc-700 font-semibold py-2 px-3 rounded text-sm text-center mt-4 text-white">
            Edit Profile
        </a>

        <div class="md:hidden mt-4">
            <p class="font-semibold text-white">{{ auth()->user()->name }}</p>
            <p class="text-white whitespace-pre-line">{{ auth()->user()->bio }}</p>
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

    <div class="flex space-x-4 p-2 overflow-x-auto no-scrollbar mb-6">
        @for ($i = 1; $i <= 5; $i++)
        <div class="flex-shrink-0 text-center w-16">
            <img class="h-16 w-16 rounded-full border-2 border-zinc-700 object-cover p-0.5" 
                 src="https://via.placeholder.com/60/CCCCCC/FFFFFF?text=H{{$i}}" alt="highlight">
            <span class="text-xs font-medium block truncate mt-1">Highlight {{$i}}</span>
        </div>
        @endfor
        <div class="flex-shrink-0 text-center w-16">
            <div class="h-16 w-16 rounded-full border-2 border-zinc-700 flex items-center justify-center text-gray-500">
                <i class="bi bi-plus text-3xl"></i>
            </div>
            <span class="text-xs font-medium block truncate mt-1">New</span>
        </div>
    </div>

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
                    @if ($post->image)
                                    <img src="{{ asset('storage/' . $post->image) }}" class="w-full h-auto object-cover"
                                        alt="post image">
                                @elseif ($post->video)
                                    <video src="{{ asset('storage/' . $post->video) }}" controls class="w-full h-auto object-cover"
                                        alt="post video"></video>
                                @endif
            </button>
        @empty
        <div class="col-span-3 text-center text-gray-500 py-10">
            <h2 class="text-2xl">Belum ada postingan.</h2>
            <p>Klik tombol "+" untuk membuat postingan pertamamu.</p>
        </div>
        @endforelse
    </div>

    <div 
        x-show="openModal !== ''" x-transition:enter="transition ease-out duration-300"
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
            x-show="openModal !== ''"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 transform scale-90"
            x-transition:enter-end="opacity-100 transform scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 transform scale-100"
            x-transition:leave-end="opacity-0 transform scale-90"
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
                            </div>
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
                        @if ($post->image)
                                    <img src="{{ asset('storage/' . $post->image) }}" class="w-full h-auto object-cover"
                                        alt="post image">
                                @elseif ($post->video)
                                    <video src="{{ asset('storage/' . $post->video) }}" controls class="w-full h-auto object-cover"
                                        alt="post video"></video>
                                @endif
                    </div>
                    
                    <div class="w-full md:w-1/3 flex flex-col text-white p-4 h-1/2 md:h-full">
                        
                        <header class="flex items-center space-x-3 pb-4 border-b border-zinc-800">
                             <img src="{{ $post->user->avatar ? asset('storage/' . $post->user->avatar) : 'https://via.placeholder.com/32/000000/FFFFFF?text=' . substr($post->user->name, 0, 1) }}" 
                                  class="h-8 w-8 rounded-full object-cover">
                             <strong class="text-sm font-semibold">{{ $post->user->name }}</strong>

                             @if ($post->user_id === auth()->id())
                                <div class="ml-auto relative" x-data="{ open: false }">
                                    <button @click="open = !open" class="text-white"><i class="bi bi-three-dots"></i></button>
                                    <div x-show="open" @click.away="open = false" 
                                         class="absolute right-0 mt-2 w-40 bg-zinc-900 border border-zinc-800 rounded-md shadow-lg z-20"
                                         style="display: none;">
                                        <a href="{{ route('post.edit', $post->id) }}" class="block px-4 py-2 text-sm text-gray-200 hover:bg-zinc-800">Edit Caption</a>
                                        <form action="{{ route('post.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus post ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-500 hover:bg-zinc-800">Delete Post</button>
                                        </form>
                                    </div>
                                </div>
                             @endif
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
                            <div class="text-sm font-semibold text-white">1,234 likes</div> <div class="text-xs text-gray-500 uppercase mt-1">{{ $post->created_at->diffForHumans() }}</div>
                        </footer>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</div> 
@endsection