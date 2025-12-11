@extends('tempelates.app')

@section('content')

    <div class="container mx-auto p-4 md:p-8 max-w-5xl mt-8">

        <div class="md:flex md:space-x-8">

            <div class="w-full md:w-1/4 hidden md:block bg-black border border-zinc-800 rounded-lg">
                <nav class="py-4">
                    <a href="{{ route('profile.edit') }}"
                        class="block p-3 font-semibold border-l-2 border-white text-white">
                        Edit Profile
                    </a>
                    <a href="#" class="block p-3 text-gray-300 hover:bg-zinc-900">
                        Change Password
                    </a>
                    <a href="#" class="block p-3 text-gray-300 hover:bg-zinc-900">
                        Apps and Websites
                    </a>
                    <a href="#" class="block p-3 text-gray-300 hover:bg-zinc-900">
                        Privacy and Security
                    </a>
                </nav>
            </div>

            <div class="w-full md:w-3/4 bg-black border border-zinc-800 rounded-lg p-6 md:p-10">

                {{-- Tampilkan pesan sukses jika ada --}}
                @if (session('success'))
                    <div class="bg-green-700 text-white p-3 rounded-lg mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf {{-- Token Keamanan Laravel --}}
                    @method('PATCH') 

                    <div class="flex items-center mb-6">
                        <div class="w-16 md:w-1/4 md:text-right md:pr-4 flex-shrink-0">
                            <img src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : 'https://via.placeholder.com/150/000000/FFFFFF?text=A' }}"
                                class="h-12 w-12 rounded-full object-cover">
                        </div>
                        <div class="flex-grow">
                            <h2 class="text-xl font-light text-white">{{ auth()->user()->name }}</h2>

                            <input type="file" name="avatar" id="avatar" class="text-sm text-gray-400 mt-2
                                    file:mr-4 file:py-1 file:px-2 file:rounded-md 
                                    file:border-0 file:text-sm file:font-semibold 
                                    file:bg-zinc-800 file:text-blue-400 hover:file:bg-zinc-700
                                    cursor-pointer">

                            @error('avatar')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="md:flex md:items-center mb-4">
                        <div class="md:w-1/4 mb-1 md:mb-0">
                            <label for="name" class="font-semibold md:float-right md:pr-4 text-white">
                                Name
                            </label>
                        </div>
                        <div class="md:w-3/4">
                            <input type="text" id="name" name="name"
                                class="bg-black border border-zinc-700 rounded w-full py-2 px-3 text-gray-200 leading-tight focus:outline-none focus:ring-1 focus:ring-gray-400"
                                value="{{ old('name', auth()->user()->name) }}"> {{-- Tampilkan data 'name' yang ada --}}
                            <p class="text-xs text-gray-500 mt-1">
                                Help people discover your account...
                            </p>
                            @error('name')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="md:flex md:items-center mb-4">
                        <div class="md:w-1/4 mb-1 md:mb-0">
                            <label for="website" class="font-semibold md:float-right md:pr-4 text-white">
                                Website
                            </label>
                        </div>
                        <div class="md:w-3/4">
                            <input type="text" id="website" name="website"
                                class="bg-black border border-zinc-700 rounded w-full py-2 px-3 text-gray-200 leading-tight focus:outline-none focus:ring-1 focus:ring-gray-400"
                                placeholder="Website" value="{{ old('website', auth()->user()->website) }}"> {{-- Asumsi
                            kamu punya kolom 'website' --}}
                        </div>
                    </div>

                    <div class="md:flex md:items-start mb-4">
                        <div class="md:w-1/4 mb-1 md:mb-0">
                            <label for="bio" class="font-semibold md:float-right md:pr-4 pt-2 text-white">
                                Bio
                            </label>
                        </div>
                        <div class="md:w-3/4">
                            <textarea id="bio" name="bio" rows="4"
                                class="bg-black border border-zinc-700 rounded w-full py-2 px-3 text-gray-200 leading-tight focus:outline-none focus:ring-1 focus:ring-gray-400">{{ old('bio', auth()->user()->bio) }}</textarea>
                        </div>
                    </div>

                    <div class="md:flex md:items-center mt-6">
                        <div class="md:w-1/4">
                            {{-- Spacer --}}
                        </div>
                        <div class="md:w-3/4">
                            <button type="submit"
                                class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-1 px-4 rounded disabled:opacity-50">
                                Submit
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection