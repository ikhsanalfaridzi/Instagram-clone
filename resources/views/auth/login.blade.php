<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Instagram</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        /* CSS kustom */
    </style>
</head>
<body class="bg-black text-gray-200">

    <div class="flex flex-col items-center justify-center min-h-screen">
        
        <div class="w-full max-w-sm p-10 bg-black border border-zinc-800 rounded-lg">
            
            <div class="flex justify-center mb-8">
                <img class="h-10 w-auto invert" src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/2a/Instagram_logo.svg/1200px-Instagram_logo.svg.png" alt="Instagram">
            </div>
            <form action="{{ route('login') }}" method="POST">
                @csrf
                
                <div class="space-y-3">
                    {{-- Input Email/Username --}}
                    <div>
                        <input 
                            type="text" 
                            name="email"
                            placeholder="Email or username"
                            class="w-full px-3 py-2 bg-zinc-900 border border-zinc-700 rounded-md text-sm
                                   placeholder-gray-500 text-gray-200
                                   focus:outline-none focus:ring-1 focus:ring-zinc-500">
                    </div>
                    
                    {{-- Input Password --}}
                    <div>
                        <input 
                            type="password" 
                            name="password"
                            placeholder="Password"
                            class="w-full px-3 py-2 bg-zinc-900 border border-zinc-700 rounded-md text-sm
                                   placeholder-gray-500 text-gray-200
                                   focus:outline-none focus:ring-1 focus:ring-zinc-500">
                    </div>

                    {{-- Tombol Submit --}}
                    <button 
                        type="submit"
                        class="w-full py-2 px-4 bg-blue-500 text-white font-semibold rounded-md
                               hover:bg-blue-600 disabled:opacity-50">
                        Log In
                    </button>
                </div>
                @if ($errors->any())
                    <div class="text-red-500 text-sm mt-4">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

            </form>
        </div>

        <div class="w-full max-w-sm p-6 mt-4 bg-black border border-zinc-800 rounded-lg text-center">
            <p class="text-sm">
                Don't have an account? 
                <a href="{{ route('register') }}" class="font-semibold text-blue-500 hover:underline">
                    Sign up
                </a>
            </p>
        </div>

    </div>

</body>
</html>