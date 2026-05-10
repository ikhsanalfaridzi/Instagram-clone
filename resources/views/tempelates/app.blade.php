<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            /* Edge */
            scrollbar-width: none;
            /* Firefox */
        }
    </style>
</head>

<body class="bg-black text-gray-200">

    <div class="flex flex-col md:flex-row min-h-screen">

        <aside class="hidden md:flex md:flex-col w-64 border-r border-zinc-800 p-6 fixed h-full">
            <div class="flex-grow flex flex-col justify-between">

                <div class="space-y-4">
                    <div class="mb-8">
                        <img class="h-8 w-auto invert"
                            src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/2a/Instagram_logo.svg/1200px-Instagram_logo.svg.png"
                            alt="Instagram">
                    </div>

                    {{-- Home --}}
                    <div>
                        <a href="{{ route('home') }}" class="flex items-center space-x-4 p-3 rounded-lg hover:bg-zinc-900 
                                  {{ request()->is('home') ? 'font-bold' : '' }}">
                            <i
                                class="bi {{ request()->is('home') ? 'bi-house-door-fill' : 'bi-house-door' }} text-2xl"></i>
                            <span>Home</span>
                        </a>
                    </div>

                    {{-- Search --}}
                    <form action="{{ route('search.index') }}" method="GET" class="flex items-center">

                        <input type="text" name="q" placeholder="Search..."
                            class="bg-zinc-800 text-white text-sm rounded-l-md p-2 border border-zinc-700 focus:outline-none focus:border-zinc-500"
                            value="{{ request('q') ?? '' }}">

                        <button type="submit" class="bg-zinc-700 text-white p-2 rounded-r-md hover:bg-zinc-600">
                            <i class="bi bi-search"></i>
                        </button>

                    </form>

                    {{-- Create Post --}}
                    <div>
                        <a href="{{ route('post.create') }}" class="flex items-center space-x-4 p-3 rounded-lg hover:bg-zinc-900 
                                  {{ request()->is('post/create') ? 'font-bold' : '' }}">
                            <i
                                class="bi {{ request()->is('post/create') ? 'bi-plus-square-fill' : 'bi-plus-square' }} text-2xl"></i>
                            <span>Create</span>
                        </a>
                    </div>

                    <div>
                        <a href="{{ route('reels.index') }}" class="flex items-center space-x-4 p-3 rounded-lg hover:bg-zinc-900">
                            <i class="bi bi-film text-2xl"></i>
                            <span>Reels</span>
                        </a>
                    </div>
                    {{-- Messages --}}
                    <div>
                        <a href="{{ url('/messages') }}" class="flex items-center space-x-4 p-3 rounded-lg hover:bg-zinc-900">
                            <i class="bi bi-chat-dots text-2xl"></i>
                            <span>Messages</span>
                        </a>
                    </div>

                    {{-- Notifications --}}
                    <div>
                        <a href="{{ route('notification.index') }}" class="flex items-center space-x-4 p-3 rounded-lg hover:bg-zinc-900">
                            <i class="bi bi-heart text-2xl"></i>
                            <span>Notifications</span>
                        </a>
                    </div>

                    {{-- Profile (Dinamis) --}}
                    <div>
                        <a href="{{ route('profile.index') }}" class="flex items-center space-x-4 p-3 rounded-lg hover:bg-zinc-900 
                                  {{ request()->is('profile*') ? 'font-bold' : '' }}">
                            <img class="h-6 w-6 rounded-full object-cover {{ request()->is('profile*') ? 'border-2 border-white' : '' }}"
                                src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : 'https://via.placeholder.com/30/000000/FFFFFF?text=A' }}"
                                alt="Avatar">
                            <span>Profile</span>
                        </a>
                    </div>
                </div>

                <div>
                    {{-- Tombol Logout --}}
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="flex items-center space-x-4 p-3 rounded-lg hover:bg-zinc-900 w-full">
                            <i class="bi bi-box-arrow-left text-2xl"></i>
                            <span>Log Out</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <main class="flex-1 md:ml-64 pb-16 md:pb-0">
            @yield('content')
        </main>

        <nav class="md:hidden fixed bottom-0 left-0 right-0 h-14 bg-black border-t border-zinc-800
                    flex justify-around items-center z-30">

            <a href="{{ route('home') }}" class="text-2xl {{ request()->is('home') ? 'font-bold' : '' }}">
                <i class="bi {{ request()->is('home') ? 'bi-house-door-fill' : 'bi-house-door' }}"></i>
            </a>

            <a href="#" class="text-2xl">
                <i class="bi bi-search"></i>
            </a>

            <a href="{{ route('post.create') }}" class="text-2xl {{ request()->is('post/create') ? 'font-bold' : '' }}">
                <i class="bi {{ request()->is('post/create') ? 'bi-plus-square-fill' : 'bi-plus-square' }}"></i>
            </a>

            <a href="#" class="text-2xl">
                <i class="bi bi-film"></i>
            </a>
            <a href="#" class="text-2xl">
                <i class="bi bi-heart"></i>
            </a>

            <a href="{{ route('profile.index') }}">
                <img class="h-6 w-6 rounded-full object-cover {{ request()->is('profile*') ? 'border-2 border-white' : '' }}"
                    src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : 'https://via.placeholder.com/30/000000/FFFFFF?text=A' }}"
                    alt="Avatar">
            </a>
        </nav>
    </div>

    {{-- Toast untuk Notifikasi SUKSES (Hijau) --}}
    @if (session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" {{-- Hilang setelah 3 detik
            --}} x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 transform translate-y-2"
            x-transition:enter-end="opacity-100 transform translate-y-0"
            x-transition:leave="transition ease-in duration-300"
            x-transition:leave-start="opacity-100 transform translate-y-0"
            x-transition:leave-end="opacity-0 transform translate-y-2"
            class="fixed bottom-5 right-5 bg-green-600 text-white p-4 rounded-lg shadow-lg z-50" role="alert"
            style="display: none;">
            <p class="font-semibold">Sukses!</p>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    @if (session('error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" {{-- Error hilang lebih
            lama (5 detik) --}} x-transition
            class="fixed bottom-5 right-5 bg-red-600 text-white p-4 rounded-lg shadow-lg z-50" role="alert"
            style="display: none;">
            <p class="font-semibold">Error!</p>
            <p>{{ session('error') }}</p>
        </div>
    @endif

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

@stack('script')
</body>
</html>