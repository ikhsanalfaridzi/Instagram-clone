@extends('tempelates.app')

@section('content')
<div class="container mx-auto p-4 md:p-8 max-w-2xl mt-8">
    <div class="bg-black border border-zinc-800 rounded-lg p-6 md:p-10">
        <h1 class="text-2xl font-light text-white mb-6">Edit Caption</h1>

        <form action="{{ route('post.update', $post->id) }}" method="POST">
            @csrf
            @method('PATCH') 

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-300 mb-2">Image (Cannot be changed)</label>
                <img src="{{ asset('storage/' . $post->image) }}" class="w-full h-auto object-cover rounded-lg">
            </div>

            <div class="mb-6">
                <label for="caption" class="block text-sm font-semibold text-gray-300 mb-2">Caption</label>
                <textarea name="caption" id="caption" rows="5" 
                          class="bg-black border border-zinc-700 rounded w-full py-2 px-3 
                                 text-gray-200 leading-tight focus:outline-none 
                                 focus:ring-1 focus:ring-gray-400"
                >{{ old('caption', $post->caption) }}</textarea>
                @error('caption') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <button type="submit" 
                    class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-4 rounded w-full">
                Save Changes
            </button>
        </form>
    </div>
</div>
@endsection