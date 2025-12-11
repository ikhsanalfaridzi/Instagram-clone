@extends('tempelates.app')

@section('content')

    <div class="container mx-auto max-w-5xl p-4 md:p-8 pt-6">
        <div class="flex justify-center">

            <div class="w-full lg:w-[600px]">

                <div class="flex space-x-4 overflow-x-auto p-3">

                    @foreach ($stories as $story)

                        @php
                            $isVideo = !empty($story->video);
                            $file = $isVideo ? $story->video : $story->image;
                            $type = $isVideo ? 'video' : 'image';
                        @endphp

                        <div class="text-center cursor-pointer"
                            onclick="openStory('{{ asset('storage/' . $file) }}', '{{ $type }}')">

                            {{-- Preview Foto --}}
                            @if (!$isVideo)
                                <img src="{{ asset('storage/' . $file) }}"
                                    class="w-16 h-16 rounded-full border-2 border-pink-500 object-cover">

                                {{-- Preview Video --}}
                            @else
                                <video class="w-16 h-16 rounded-full border-2 border-pink-500 object-cover" muted>
                                    <source src="{{ asset('storage/' . $file) }}" type="video/mp4">
                                </video>
                            @endif

                            <p class="text-xs mt-1 text-white">{{ $story->user->name }}</p>
                        </div>

                    @endforeach

                </div>

                <div class="space-y-6">
                    @forelse ($posts as $post)
                        <article class="bg-black border border-zinc-800 rounded-lg">
                            <header class="flex items-center p-3">
                                <img class="h-8 w-8 rounded-full object-cover"
                                    src="{{ $post->user->avatar ? asset('storage/' . $post->user->avatar) : 'https://via.placeholder.com/32/000000/FFFFFF?text=' . substr($post->user->name, 0, 1) }}"
                                    alt="Avatar">
                                <strong class="text-sm font-semibold text-white ml-3">{{ $post->user->name }}</strong>
                                <span class="text-gray-500 text-sm ml-2">· {{ $post->created_at->diffForHumans() }}</span>

                                @if ($post->user_id === auth()->id())
                                    <div class="ml-auto relative" x-data="{ open: false }">
                                        <button @click="open = !open" class="text-white text-xl"><i
                                                class="bi bi-three-dots"></i></button>
                                        <div x-show="open" @click.away="open = false"
                                            class="absolute right-0 mt-2 w-40 bg-zinc-900 border border-zinc-800 rounded-md shadow-lg z-10"
                                            style="display: none;">
                                            <a href="{{ route('post.edit', $post->id) }}"
                                                class="block px-4 py-2 text-sm text-gray-200 hover:bg-zinc-800">Edit Caption</a>
                                            <form action="{{ route('post.destroy', $post->id) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus post ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="block w-full text-left px-4 py-2 text-sm text-red-500 hover:bg-zinc-800">Delete
                                                    Post</button>
                                            </form>
                                        </div>
                                    </div>
                                @endif
                            </header>

                            <div>
                                @if ($post->image)
                                    <img src="{{ asset('storage/' . $post->image) }}" class="w-full h-auto object-cover"
                                        alt="post image">
                                @elseif ($post->video)
                                    <video src="{{ asset('storage/' . $post->video) }}" controls class="w-full h-auto object-cover"
                                        alt="post video"></video>
                                @endif
                            </div>

                            <footer class="p-3">
                                <div class="flex space-x-4 text-white text-2xl mb-2">
                                    <button><i class="bi bi-heart"></i></button>
                                    <button><i class="bi bi-chat"></i></button>
                                    <button><i class="bi bi-send"></i></button>
                                    <button class="ml-auto"><i class="bi bi-bookmark"></i></button>
                                </div>

                                <div class="text-sm font-semibold text-white mb-1">
                                    1,234 likes
                                </div>

                                <div class="text-sm text-white">
                                    <strong class="font-semibold">{{ $post->user->name }}</strong>
                                    <span class="font-light">{{ $post->caption }}</span>
                                </div>

                                <div class="text-sm text-gray-500 mt-1">
                                    View all 45 comments
                                </div>
                            </footer>
                        </article>
                    @empty
                        <div class="text-center text-gray-500 py-10">
                            <h2 class="text-2xl">Tidak ada postingan.</h2>
                            <p>Mulai follow seseorang untuk melihat feed kamu.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="hidden lg:block w-[320px] pl-8 pt-8">
                <div class="sticky top-8">

                    <div class="flex items-center mb-6">
                        <img class="h-14 w-14 rounded-full object-cover"
                            src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : 'https://via.placeholder.com/56/000000/FFFFFF?text=A' }}"
                            alt="Avatar">
                        <div class="ml-4">
                            <strong class="text-sm font-semibold text-white">{{ auth()->user()->name }}</strong>
                            <div class="text-sm text-gray-500">{{ auth()->user()->name }}</div>
                        </div>

                        <form method="POST" action="{{ route('logout') }}" class="ml-auto">
                            @csrf
                            <button type="submit" class="text-blue-500 text-xs font-semibold hover:text-white">
                                Switch
                            </button>
                        </form>
                    </div>

                    <div class="mt-8">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-sm font-semibold text-gray-500">Saran untuk Anda</h2>
                            <a href="#" class="text-xs font-semibold text-white hover:text-zinc-400">Lihat Semua</a>
                        </div>

                        <div class="space-y-4">

                            @foreach($suggestedUsers as $user)
                                <div class="flex items-center">
                                    <img class="h-8 w-8 rounded-full object-cover"
                                        src="{{ $user->avatar ? asset('storage/' . $user->avatar) : 'https://via.placeholder.com/32/000000/FFFFFF?text=' . substr($user->name, 0, 1) }}"
                                        alt="Avatar">
                                    <div class="ml-3">
                                        <strong class="text-sm font-semibold text-white">{{ $user->name }}</strong>
                                        <div class="text-xs text-gray-500">Disarankan untuk Anda</div>
                                    </div>
                                    <div class="ml-auto">
                                        @if(auth()->user()->following->contains($user->id))
                                            <form action="{{ route('follow.destroy') }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="user_id" value="{{ $user->id }}">
                                                <button type="submit" class="text-red-500 text-xs font-semibold">
                                                    Unfollow
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('follow.store') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="user_id" value="{{ $user->id }}">
                                                <button type="submit" class="text-blue-500 text-xs font-semibold">
                                                    Follow
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @endforeach

                            {{-- @if(!empty($suggestedUsers) && $suggestedUsers->count())
                                @foreach($suggestedUsers as $su)
                                    <div class="p-2">
                                        <img src="{{ asset('storage/' . ($su->image_profile ?? 'default.png')) }}"
                                            class="w-10 h-10 rounded-full">
                                        <div>{{ $su->name }}</div>
                                    </div>
                                @endforeach
                            @else
                                <p class="text-gray-400">No suggestions</p>
                            @endif --}}


                        </div>
                    </div>

                    <footer class="mt-8 text-xs text-zinc-600">
                        <p>&copy; 2025 INSTAGRAM CLONE</p>
                    </footer>
                </div>
            </div>

        </div>
    </div>

    <div id="storyModal" class="fixed inset-0 hidden bg-black bg-opacity-80 z-50 flex items-center justify-center">

        <span class="absolute top-4 right-8 text-white text-4xl cursor-pointer" onclick="closeStory()">&times;</span>

        <img id="storyImage" class="max-w-[90%] max-h-[90%] hidden">
        <video id="storyVideo" class="max-w-[90%] max-h-[90%] hidden" controls></video>

    </div>



@endsection

@push('script')
    <script>
        function openStory(src, type) {
            const modal = document.getElementById('storyModal');
            const img = document.getElementById('storyImage');
            const vid = document.getElementById('storyVideo');

            img.classList.add('hidden');
            vid.classList.add('hidden');
            vid.pause();

            if (type === "image") {
                img.src = src;
                img.classList.remove('hidden');
            } else {
                vid.src = src;
                vid.classList.remove('hidden');
            }

            modal.classList.remove('hidden');
        }

        function closeStory() {
            const modal = document.getElementById('storyModal');
            const vid = document.getElementById('storyVideo');

            vid.pause();
            modal.classList.add('hidden');
        }
    </script>

@endpush