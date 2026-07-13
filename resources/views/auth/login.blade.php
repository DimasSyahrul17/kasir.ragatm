<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Staff - Raga Coffee</title>

    <!-- Font Poppins & Serif via Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">

    <!-- Vite & Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-[Poppins] bg-[#F8F5F2] antialiased min-h-screen flex items-center justify-center p-4 sm:p-6 lg:p-8 relative overflow-hidden">

    <!-- BACKGROUND DEKORASI -->
    <div class="absolute -top-32 -left-32 w-[80vh] h-[80vh] bg-[#5D4037]/10 rounded-full blur-3xl"></div>
    <div class="absolute -bottom-32 -right-32 w-[80vh] h-[80vh] bg-[#D4A373]/10 rounded-full blur-3xl"></div>

    <!-- CARD LOGIN UTAMA -->
    <div class="w-full max-w-[420px] bg-white rounded-3xl shadow-[0_20px_50px_-12px_rgba(93,64,55,0.15)] p-8 sm:p-10 relative z-10">
        
        <!-- HEADER LOGIN -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold italic tracking-wide text-[#5D4037] font-[Playfair_Display] mb-2">
                RagaCoffee
            </h1>
            <div class="w-12 h-[3px] bg-[#D4A373] mx-auto rounded-full mb-4"></div>
            <h2 class="text-2xl font-bold text-[#5D4037]">Login Staff</h2>
            <p class="text-[#8D6E63] text-sm mt-1 max-w-[250px] mx-auto leading-relaxed">
                Silakan login untuk mengakses Sistem Kasir Raga Coffee.
            </p>
        </div>

        <!-- FORM LOGIN -->
        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf

            <!-- ================== FIELD EMAIL (KOSONG) ================== -->
            <div>
                <label for="email" class="block text-sm font-medium text-[#5D4037] mb-1.5">Email</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <!-- Icon Email (Amplop) -->
                        <svg class="h-5 w-5 text-[#8D6E63]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                        </svg>
                    </div>
                    
                    <input 
                        id="email" 
                        type="email" 
                        name="email" 
                        value="{{ old('email') }}" 
                        required 
                        autofocus 
                        autocomplete="email"
                        placeholder="" 
                        class="block w-full pl-10 pr-3 py-3 border border-[#D7CCC8] rounded-lg focus:ring-2 focus:ring-[#D4A373] focus:border-[#D4A373] text-[#5D4037] placeholder-[#8D6E63]/60 transition duration-200 outline-none bg-[#FCFAF7] @error('email') border-red-400 ring-red-400 @enderror"
                    >
                </div>
                <!-- Error Message -->
                @error('email')
                    <p class="mt-1.5 text-sm text-red-500 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- ================== FIELD PASSWORD (KOSONG) ================== -->
            <div>
                <label for="password" class="block text-sm font-medium text-[#5D4037] mb-1.5">Password</label>
                <div class="relative" x-data="{ showPassword: false }">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-[#8D6E63]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    
                    <input 
                        :type="showPassword ? 'text' : 'password'" 
                        id="password" 
                        name="password" 
                        required 
                        autocomplete="current-password"
                        placeholder="" 
                        class="block w-full pl-10 pr-10 py-3 border border-[#D7CCC8] rounded-lg focus:ring-2 focus:ring-[#D4A373] focus:border-[#D4A373] text-[#5D4037] placeholder-[#8D6E63]/60 transition duration-200 outline-none bg-[#FCFAF7] @error('password') border-red-400 ring-red-400 @enderror"
                    >
                    
                    <!-- Toggle Password -->
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center cursor-pointer text-[#8D6E63] hover:text-[#5D4037] transition" @click="showPassword = !showPassword">
                        <svg x-show="!showPassword" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg x-show="showPassword" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                        </svg>
                    </div>
                </div>
                @error('password')
                    <p class="mt-1.5 text-sm text-red-500 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- CHECKBOX & FORGOT PASSWORD -->
            <div class="flex items-center justify-between">
                <label class="flex items-center cursor-pointer group">
                    <input type="checkbox" name="remember" class="w-4 h-4 text-[#D4A373] border-[#D7CCC8] rounded focus:ring-[#D4A373] transition duration-200 cursor-pointer" {{ old('remember') ? 'checked' : '' }}>
                    <span class="ml-2 block text-sm text-[#5D4037] group-hover:text-[#D4A373] transition">Ingat Saya</span>
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-sm font-medium text-[#D4A373] hover:text-[#5D4037] transition duration-200">
                        Lupa Password?
                    </a>
                @endif
            </div>

            <!-- TOMBOL LOGIN -->
            <div>
                <button type="submit" class="w-full bg-[#5D4037] text-white py-3.5 px-4 rounded-lg font-semibold hover:bg-[#4E342E] focus:outline-none focus:ring-4 focus:ring-[#D4A373]/30 transition duration-300 shadow-md hover:shadow-lg transform active:scale-[0.98] flex justify-center items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                    Login
                </button>
            </div>

        </form>

        <!-- ================== TOMBOL KEMBALI (DI BAWAH) ================== -->
        <div class="mt-6 text-center">
            <a href="/" class="inline-flex items-center justify-center gap-2 text-[#8D6E63] hover:text-[#5D4037] transition duration-200 text-sm font-medium group">
                <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                Kembali ke Beranda
            </a>
        </div>

    </div>

    <!-- ALPINE JS -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
</body>
</html>