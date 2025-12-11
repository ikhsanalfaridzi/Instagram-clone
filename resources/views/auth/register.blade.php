<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign up - Instagram</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-black text-gray-200">

    <div class="flex flex-col items-center justify-center min-h-screen py-10">
        
        <div class="w-full max-w-sm p-10 bg-black border border-zinc-800 rounded-lg">
            
            <div class="flex justify-center mb-6">
                <img class="h-10 w-auto invert" src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/2a/Instagram_logo.svg/1200px-Instagram_logo.svg.png" alt="Instagram">
            </div>
            
            <h2 class="text-center text-lg font-semibold text-gray-400 mb-6">
                Sign up to see photos and videos from your friends.
            </h2>

            <form action="{{ route('register') }}" method="POST">
                @csrf 
                
                <div class="space-y-3">
                    {{-- Input Email --}}
                    <div>
                        <input 
                            type="email" 
                            name="email"
                            placeholder="Email"
                            class="w-full px-3 py-2 bg-zinc-900 border border-zinc-700 rounded-md text-sm
                                   placeholder-gray-500 text-gray-200
                                   focus:outline-none focus:ring-1 focus:ring-zinc-500"
                            value="{{ old('email') }}">
                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    {{-- Input Full Name --}}
                    <div>
                        <input 
                            type="text" 
                            name="name"
                            placeholder="Full Name"
                            class="w-full px-3 py-2 bg-zinc-900 border border-zinc-700 rounded-md text-sm
                                   placeholder-gray-500 text-gray-200
                                   focus:outline-none focus:ring-1 focus:ring-zinc-500"
                            value="{{ old('name') }}">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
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
                        @error('password')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    {{-- Input Konfirmasi Password --}}
                    <div>
                        <input 
                            type="password" 
                            name="password_confirmation"
                            placeholder="Confirm Password"
                            class="w-full px-3 py-2 bg-zinc-900 border border-zinc-700 rounded-md text-sm
                                   placeholder-gray-500 text-gray-200
                                   focus:outline-none focus:ring-1 focus:ring-zinc-500">
                    </div>

                    <p class="text-xs text-gray-500 text-center py-2">
                        By signing up, you agree to our Terms, Privacy Policy and Cookies Policy.
                    </p>

                    {{-- Tombol Submit --}}
                    <button 
                        type="submit"
                        class="w-full py-2 px-4 bg-blue-500 text-white font-semibold rounded-md
                               hover:bg-blue-600 disabled:opacity-50">
                        Sign up
                    </button>
                </div>
            </form>
        </div>

        <div class="w-full max-w-sm p-6 mt-4 bg-black border border-zinc-800 rounded-lg text-center">
            <p class="text-sm">
                Have an account? 
                <a href="{{ route('login') }}" class="font-semibold text-blue-500 hover:underline">
                    Log in
                </a>
            </p>
        </div>
    </div>

</body>
</html>