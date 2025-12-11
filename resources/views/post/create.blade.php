@extends('tempelates.app')

@section('content')
<div class="container mx-auto p-4 md:p-8 max-w-2xl mt-8">
    <div class="bg-black border border-zinc-800 rounded-lg p-6 md:p-10">
        <h1 class="text-2xl font-light text-white mb-6">Create New Post</h1>

        <form action="{{ route('post.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label for="image" class="block text-sm font-semibold text-gray-300 mb-2">Image</label>
                <input type="file" name="image" id="image" 
                       class="text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 
                              file:rounded-md file:border-0 file:text-sm file:font-semibold 
                              file:bg-zinc-800 file:text-blue-400 hover:file:bg-zinc-700">
                @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="video" class="block text-sm font-semibold text-gray-300 mb-2">Video</label>
                <input type="file" name="video" id="video" 
                       class="text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 
                              file:rounded-md file:border-0 file:text-sm file:font-semibold 
                              file:bg-zinc-800 file:text-blue-400 hover:file:bg-zinc-700">
                @error('video') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>


            <div class="mb-6">
                <label for="caption" class="block text-sm font-semibold text-gray-300 mb-2">Caption</label>
                <textarea name="caption" id="caption" rows="5" 
                          class="bg-black border border-zinc-700 rounded w-full py-2 px-3 
                                 text-gray-200 leading-tight focus:outline-none 
                                 focus:ring-1 focus:ring-gray-400"
                >{{ old('caption') }}</textarea>
                @error('caption') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <button type="submit" 
                    class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-4 rounded w-full">
                Share
            </button>
        </form>
    </div>
</div>
@endsection