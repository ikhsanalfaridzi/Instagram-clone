@extends('tempelates.app')

@section('content')
<div class="flex h-screen bg-black text-white">
    <!-- MAIN CONTENT -->
    <div class="flex-1 overflow-y-auto p-10 space-y-10">
@method('POST')
        <h1 class="text-2xl font-bold mb-4">Reels</h1>

        @foreach($reels as $reel)
            <div class="flex justify-center">
                <video 
                    class="w-[400px] rounded-xl shadow-lg border border-zinc-700"
                    controls 
                    autoplay 
                    muted
                    loop
                >
                    <source src="{{ asset('storage/' . $reel->video) }}">
                </video>
            </div>
        @endforeach

    </div>

</div>
@endsection
