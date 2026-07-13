<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Raga Coffee Taman Milenial Bantul</title>

    <!-- Font Poppins via Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome untuk Icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Vite & Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-[Poppins] bg-[#F8F5F2] text-[#5D4037] antialiased overflow-x-hidden">

    <!-- ==================== 1. NAVBAR ==================== -->
    <header class="fixed w-full top-0 z-50 bg-[#F8F5F2]/90 backdrop-blur-md shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <h1 class="text-2xl md:text-3xl font-bold italic tracking-wider text-[#5D4037] font-serif">RagaCoffee TM</h1>
                </div>

                <!-- Menu Desktop -->
                <nav class="hidden md:flex space-x-8 font-medium text-sm uppercase tracking-wide">
                    <a href="#" class="hover:text-[#D4A373] transition duration-300">Beranda</a>
                    <a href="#about" class="hover:text-[#D4A373] transition duration-300">Tentang Kami</a>
                    <a href="#menu" class="hover:text-[#D4A373] transition duration-300">Menu</a>
                    <a href="#contact" class="hover:text-[#D4A373] transition duration-300">Kontak</a>
                </nav>

                <!-- Login Button -->
                <div class="flex items-center gap-4">
                    <a href="{{ route('login') }}" class="hidden md:inline-block bg-[#5D4037] text-white px-6 py-2.5 rounded-full font-medium text-sm hover:bg-[#4E342E] transition duration-300 shadow-md hover:shadow-lg">
                        Login Staff
                    </a>
                    
                    <!-- Mobile Menu Button -->
                    <button id="mobile-menu-btn" class="md:hidden text-[#5D4037] text-2xl focus:outline-none">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu Dropdown -->
            <div id="mobile-menu" class="hidden md:hidden bg-[#F8F5F2] border-t border-[#5D4037]/10 pb-4">
                <div class="flex flex-col space-y-2 pt-4 px-2">
                    <a href="#" class="block px-3 py-2 rounded-md text-base font-medium hover:bg-[#D4A373]/10">Beranda</a>
                    <a href="#about" class="block px-3 py-2 rounded-md text-base font-medium hover:bg-[#D4A373]/10">Tentang Kami</a>
                    <a href="#menu" class="block px-3 py-2 rounded-md text-base font-medium hover:bg-[#D4A373]/10">Menu</a>
                    <a href="#contact" class="block px-3 py-2 rounded-md text-base font-medium hover:bg-[#D4A373]/10">Kontak</a>
                    <a href="{{ route('login') }}" class="mt-2 block text-center bg-[#5D4037] text-white px-4 py-2 rounded-full">Login Staff</a>
                </div>
            </div>
        </div>
    </header>

    <!-- ==================== 2. HERO SECTION ==================== -->
    <section class="pt-32 pb-16 lg:pt-40 lg:pb-24 relative overflow-hidden bg-[#F8F5F2]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="flex flex-col lg:flex-row items-center gap-12">
                
                <!-- Text Content -->
                <div class="w-full lg:w-1/2 space-y-6 text-center lg:text-left">
                    <span class="inline-block py-1 px-3 rounded-full bg-[#D4A373]/20 text-[#D4A373] font-semibold text-xs uppercase tracking-wider">
                        Premium StreetCoffe
                    </span>
                    
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight text-[#5D4037]">
                        Nikmati Setiap <br> 
                        <span class="text-[#D4A373]">Momen</span> dengan <br>
                        Kopi Berkualitas
                    </h1>
                    
                    <p class="text-base sm:text-lg text-[#5D4037]/70 max-w-lg mx-auto lg:mx-0 leading-relaxed">
                        Kopi pilihan dengan cita rasa terbaik untuk menemani aktivitasmu setiap hari. Dibuat oleh barista profesional dengan biji kopi pilihan.
                    </p>
                    
                    <div class="flex flex-wrap gap-4 justify-center lg:justify-start pt-4">
                        <a href="#menu" class="bg-[#5D4037] text-white px-8 py-3.5 rounded-full font-medium hover:bg-[#4E342E] transition duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                            Lihat Menu
                        </a>
                        <a href="#about" class="border-2 border-[#5D4037] text-[#5D4037] px-8 py-3.5 rounded-full font-medium hover:bg-[#5D4037] hover:text-white transition duration-300">
                            Tentang Kami
                        </a>
                    </div>
                </div>

                <!-- Image Content -->
                <div class="w-full lg:w-1/2 flex justify-center lg:justify-end relative">
                    <!-- Decorative Background -->
                    <div class="absolute w-72 h-72 lg:w-96 lg:h-96 bg-[#D4A373]/20 rounded-full blur-3xl -z-10 top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2"></div>
                    
                    <!-- Placeholder Kopi - Ganti URL dengan gambar asli Anda -->
                    <img src="https://images.unsplash.com/photo-1509042239860-f550ce710b93?q=80&w=1000&auto=format&fit=crop" 
                         alt="Secangkir Kopi" 
                         class="w-3/4 sm:w-1/2 lg:w-full max-w-lg drop-shadow-2xl rounded-2xl object-cover hover:scale-105 transition duration-500">
                </div>
            </div>
        </div>
    </section>

        <!-- ==================== 3. ABOUT SECTION (Tanpa Gambar) ==================== -->
    <section id="about" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="max-w-4xl mx-auto text-center space-y-6">
                
                <!-- Label Atas -->
                <span class="inline-block text-[#D4A373] font-semibold uppercase tracking-widest text-sm bg-[#D4A373]/10 px-4 py-1 rounded-full">
                    Tentang Kami
                </span>
                
                <!-- Judul Utama -->
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-[#5D4037] leading-tight">
                    Raga Coffee: <br> 
                    <span class="text-[#D4A373]">Lebih dari Sekadar Kopi</span>
                </h2>
                
                <!-- Garis Dekoratif -->
                <div class="w-24 h-1 bg-[#D4A373] mx-auto rounded-full"></div>

                <!-- Isi Teks -->
                <div class="text-[#5D4037]/80 leading-relaxed text-base sm:text-lg space-y-5 max-w-3xl mx-auto">
                    <p>
                        Raga Coffee hadir untuk memberikan pengalaman menikmati kopi yang tak terlupakan. Kami percaya bahwa secangkir kopi yang baik bukan hanya tentang rasa, tetapi juga tentang momen, kehangatan, dan cerita di baliknya. 
                    </p>
                    <p>
                        Dengan biji kopi pilihan yang diolah secara profesional oleh barista terbaik, kami berkomitmen untuk menghadirkan cita rasa premium dalam setiap tegukan. Setiap cangkir yang kami sajikan adalah wujud dedikasi kami terhadap kualitas dan kepuasan pelanggan.
                    </p>
                    <p>
                        Lebih dari itu, Raga Coffee dirancang sebagai ruang ketiga bagi Anda — tempat di mana Anda dapat bekerja, bersosialisasi, atau sekadar menikmati waktu bersantai ditemani aroma kopi yang menggoda. Kami siap menjadi teman terbaik dalam setiap aktivitas harian Anda.
                    </p>
                </div>

                <!-- Tombol Aksi -->
                <div class="pt-6">
                    <a href="#menu" class="inline-block bg-[#5D4037] text-white px-8 py-3.5 rounded-full font-medium hover:bg-[#4E342E] transition duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                        Jelajahi Menu Kami &rarr;
                    </a>
                </div>
                
            </div>

        </div>
    </section>

        <!-- ==================== 4. BEST MENU SECTION (Update dari Gambar Asli) ==================== -->
    <section id="menu" class="py-20 bg-[#F8F5F2]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Section Header -->
            <div class="text-center mb-16">
                <span class="text-[#D4A373] font-semibold uppercase tracking-widest text-sm">Our Signature</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-[#5D4037] mt-2">OUR MENU</h2>
                <div class="w-24 h-1 bg-[#D4A373] mx-auto mt-4 rounded-full"></div>
            </div>

            <!-- Menu Wrapper Layout 2 Kolom (Seperti Papan Tulis) -->
            <div class="flex flex-col lg:flex-row gap-12 lg:gap-16">
                
                <!-- ===== KOLOM KIRI (COFFEE) ===== -->
                <div class="w-full lg:w-1/2 space-y-10">
                    
                    <!-- Kategori: SIGNATURE -->
                    <div>
                        <h3 class="text-2xl font-bold text-[#5D4037] border-b-2 border-[#D4A373]/30 pb-2 mb-4 flex justify-between">
                            <span class="text-[#D4A373]">SIGNATURE</span>
                        </h3>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center text-[#5D4037] border-b border-[#5D4037]/10 pb-2">
                                <span class="font-medium">RESPATI</span>
                                <span class="font-semibold text-[#D4A373]">18</span>
                            </div>
                            <div class="flex justify-between items-center text-[#5D4037] border-b border-[#5D4037]/10 pb-2">
                                <span class="font-medium">KINARYA</span>
                                <span class="font-semibold text-[#D4A373]">18</span>
                            </div>
                        </div>
                    </div>

                    <!-- Kategori: ESPRESSO BASED -->
                    <div>
                        <h3 class="text-2xl font-bold text-[#5D4037] border-b-2 border-[#D4A373]/30 pb-2 mb-4 flex justify-between">
                            <span class="text-[#D4A373]">ESPRESSO BASED</span>
                        </h3>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center text-[#5D4037] border-b border-[#5D4037]/10 pb-2">
                                <span class="font-medium">AMERICANO</span>
                                <span class="font-semibold text-[#D4A373]">7 / 10</span>
                            </div>
                            <div class="flex justify-between items-center text-[#5D4037] border-b border-[#5D4037]/10 pb-2">
                                <span class="font-medium">AMERICANO LEMON</span>
                                <span class="font-semibold text-[#D4A373]">13</span>
                            </div>
                        </div>
                    </div>

                    <!-- Kategori: MOCKTAIL -->
                    <div>
                        <h3 class="text-2xl font-bold text-[#5D4037] border-b-2 border-[#D4A373]/30 pb-2 mb-4 flex justify-between">
                            <span class="text-[#D4A373]">MOCKTAIL</span>
                        </h3>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center text-[#5D4037] border-b border-[#5D4037]/10 pb-2">
                                <span class="font-medium">LECOFF</span>
                                <span class="font-semibold text-[#D4A373]">16</span>
                            </div>
                            <div class="flex justify-between items-center text-[#5D4037] border-b border-[#5D4037]/10 pb-2">
                                <span class="font-medium">LATORIA</span>
                                <span class="font-semibold text-[#D4A373]">18</span>
                            </div>
                        </div>
                    </div>

                    <!-- Kategori: FAVORIT -->
                    <div>
                        <h3 class="text-2xl font-bold text-[#5D4037] border-b-2 border-[#D4A373]/30 pb-2 mb-4 flex justify-between">
                            <span class="text-[#D4A373]">FAVORIT</span>
                        </h3>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center text-[#5D4037] border-b border-[#5D4037]/10 pb-2">
                                <span class="font-medium">LATTE</span>
                                <span class="font-semibold text-[#D4A373]">15</span>
                            </div>
                            <div class="flex justify-between items-center text-[#5D4037] border-b border-[#5D4037]/10 pb-2">
                                <span class="font-medium">BUTTERSCOTCH</span>
                                <span class="font-semibold text-[#D4A373]">17</span>
                            </div>
                            <div class="flex justify-between items-center text-[#5D4037] border-b border-[#5D4037]/10 pb-2">
                                <span class="font-medium">HAZELNUT</span>
                                <span class="font-semibold text-[#D4A373]">17</span>
                            </div>
                            <div class="flex justify-between items-center text-[#5D4037] border-b border-[#5D4037]/10 pb-2">
                                <span class="font-medium">SALTED CARAMEL</span>
                                <span class="font-semibold text-[#D4A373]">18</span>
                            </div>
                            <div class="flex justify-between items-center text-[#5D4037] border-b border-[#5D4037]/10 pb-2">
                                <span class="font-medium">AREN</span>
                                <span class="font-semibold text-[#D4A373]">16</span>
                            </div>
                            <div class="flex justify-between items-center text-[#5D4037] border-b border-[#5D4037]/10 pb-2">
                                <span class="font-medium">BAILEYS</span>
                                <span class="font-semibold text-[#D4A373]">18</span>
                            </div>
                            <div class="flex justify-between items-center text-[#5D4037] border-b border-[#5D4037]/10 pb-2">
                                <span class="font-medium">CINNAMON</span>
                                <span class="font-semibold text-[#D4A373]">16</span>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- ===== KOLOM KANAN (NON COFFEE & OTHERS) ===== -->
                <div class="w-full lg:w-1/2 space-y-10">

                    <!-- Kategori: NON COFFEE -->
                    <div>
                        <h3 class="text-2xl font-bold text-[#5D4037] border-b-2 border-[#D4A373]/30 pb-2 mb-4 flex justify-between">
                            <span class="text-[#D4A373]">NON COFFEE</span>
                        </h3>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center text-[#5D4037] border-b border-[#5D4037]/10 pb-2">
                                <span class="font-medium">MATCHA</span>
                                <span class="font-semibold text-[#D4A373]">16</span>
                            </div>
                            <div class="flex justify-between items-center text-[#5D4037] border-b border-[#5D4037]/10 pb-2">
                                <span class="font-medium">RED VELVET</span>
                                <span class="font-semibold text-[#D4A373]">16</span>
                            </div>
                            <div class="flex justify-between items-center text-[#5D4037] border-b border-[#5D4037]/10 pb-2">
                                <span class="font-medium">CHOCO</span>
                                <span class="font-semibold text-[#D4A373]">16</span>
                            </div>
                            <div class="flex justify-between items-center text-[#5D4037] border-b border-[#5D4037]/10 pb-2">
                                <span class="font-medium">HIDDEN</span>
                                <span class="font-semibold text-[#D4A373]">15</span>
                            </div>
                        </div>
                    </div>

                    <!-- Kategori: THE LIGHT -->
                    <div>
                        <h3 class="text-2xl font-bold text-[#5D4037] border-b-2 border-[#D4A373]/30 pb-2 mb-4 flex justify-between">
                            <span class="text-[#D4A373]">THE LIGHT</span>
                        </h3>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center text-[#5D4037] border-b border-[#5D4037]/10 pb-2">
                                <span class="font-medium">LATTE</span>
                                <span class="font-semibold text-[#D4A373]">13</span>
                            </div>
                            <div class="flex justify-between items-center text-[#5D4037] border-b border-[#5D4037]/10 pb-2">
                                <span class="font-medium">BUTTERSCOTCH</span>
                                <span class="font-semibold text-[#D4A373]">13</span>
                            </div>
                            <div class="flex justify-between items-center text-[#5D4037] border-b border-[#5D4037]/10 pb-2">
                                <span class="font-medium">HAZELNUT</span>
                                <span class="font-semibold text-[#D4A373]">13</span>
                            </div>
                            <div class="flex justify-between items-center text-[#5D4037] border-b border-[#5D4037]/10 pb-2">
                                <span class="font-medium">SALTED CARAMEL</span>
                                <span class="font-semibold text-[#D4A373]">13</span>
                            </div>
                            <div class="flex justify-between items-center text-[#5D4037] border-b border-[#5D4037]/10 pb-2">
                                <span class="font-medium">AREN</span>
                                <span class="font-semibold text-[#D4A373]">13</span>
                            </div>
                            <div class="flex justify-between items-center text-[#5D4037] border-b border-[#5D4037]/10 pb-2">
                                <span class="font-medium">BAILEYS</span>
                                <span class="font-semibold text-[#D4A373]">13</span>
                            </div>
                            <div class="flex justify-between items-center text-[#5D4037] border-b border-[#5D4037]/10 pb-2">
                                <span class="font-medium">CINNAMON</span>
                                <span class="font-semibold text-[#D4A373]">13</span>
                            </div>
                        </div>
                    </div>

                    <!-- Kategori: HOT -->
                    <div>
                        <h3 class="text-2xl font-bold text-[#5D4037] border-b-2 border-[#D4A373]/30 pb-2 mb-4 flex justify-between">
                            <span class="text-[#D4A373]">HOT</span>
                        </h3>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center text-[#5D4037] border-b border-[#5D4037]/10 pb-2">
                                <span class="font-medium">FAVORIT / NON COFFEE</span>
                                <span class="font-semibold text-[#D4A373]">15</span>
                            </div>
                        </div>
                    </div>

                    <!-- Kategori: ADD ON -->
                    <div>
                        <h3 class="text-2xl font-bold text-[#5D4037] border-b-2 border-[#D4A373]/30 pb-2 mb-4 flex justify-between">
                            <span class="text-[#D4A373]">ADD ON</span>
                        </h3>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center text-[#5D4037] border-b border-[#5D4037]/10 pb-2">
                                <span class="font-medium">ESPRESSO</span>
                                <span class="font-semibold text-[#D4A373]">3</span>
                            </div>
                            <div class="flex justify-between items-center text-[#5D4037] border-b border-[#5D4037]/10 pb-2">
                                <span class="font-medium">ICE ON ANOTHER CUP</span>
                                <span class="font-semibold text-[#D4A373]">2</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>

    <!-- ==================== 5. WHY CHOOSE US ==================== -->
    <section class="py-20 bg-[#5D4037] text-[#F8F5F2]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Section Header -->
            <div class="text-center mb-16">
                <span class="text-[#D4A373] font-semibold uppercase tracking-widest text-sm">Keunggulan Kami</span>
                <h2 class="text-3xl sm:text-4xl font-bold mt-2">Kenapa Memilih Raga Coffee?</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                
                <div class="text-center group hover:-translate-y-2 transition duration-300 p-6 rounded-2xl hover:bg-[#F8F5F2]/10">
                    <div class="w-16 h-16 bg-[#D4A373] rounded-full flex items-center justify-center mx-auto mb-4 text-2xl text-[#5D4037] shadow-lg">
                        <i class="fas fa-seedling"></i>
                    </div>
                    <h4 class="text-lg font-bold mb-2">Biji Kopi Berkualitas</h4>
                    <p class="text-sm text-[#F8F5F2]/70">Dipilih langsung dari perkebunan terbaik untuk cita rasa yang sempurna.</p>
                </div>

                <div class="text-center group hover:-translate-y-2 transition duration-300 p-6 rounded-2xl hover:bg-[#F8F5F2]/10">
                    <div class="w-16 h-16 bg-[#D4A373] rounded-full flex items-center justify-center mx-auto mb-4 text-2xl text-[#5D4037] shadow-lg">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h4 class="text-lg font-bold mb-2">Barista Profesional</h4>
                    <p class="text-sm text-[#F8F5F2]/70">Tim kami berpengalaman dalam meracik setiap cangkir kopi dengan penuh seni.</p>
                </div>

                <div class="text-center group hover:-translate-y-2 transition duration-300 p-6 rounded-2xl hover:bg-[#F8F5F2]/10">
                    <div class="w-16 h-16 bg-[#D4A373] rounded-full flex items-center justify-center mx-auto mb-4 text-2xl text-[#5D4037] shadow-lg">
                        <i class="fas fa-chair"></i>
                    </div>
                    <h4 class="text-lg font-bold mb-2">Tempat Nyaman</h4>
                    <p class="text-sm text-[#F8F5F2]/70">Desain interior modern dan cozy, cocok untuk bekerja atau bersantai.</p>
                </div>

                <div class="text-center group hover:-translate-y-2 transition duration-300 p-6 rounded-2xl hover:bg-[#F8F5F2]/10">
                    <div class="w-16 h-16 bg-[#D4A373] rounded-full flex items-center justify-center mx-auto mb-4 text-2xl text-[#5D4037] shadow-lg">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <h4 class="text-lg font-bold mb-2">Harga Terjangkau</h4>
                    <p class="text-sm text-[#F8F5F2]/70">Kualitas premium dengan harga yang bersahabat untuk semua kalangan.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- ==================== 6. GALLERY ==================== -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center mb-16">
                <span class="text-[#D4A373] font-semibold uppercase tracking-widest text-sm">Portfolio</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-[#5D4037] mt-2">Gallery Kami</h2>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                @php
                    $galleries = [
                        'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=600&auto=format&fit=crop',
                        'https://images.unsplash.com/photo-1559925393-8be0ec4767c8?q=80&w=600&auto=format&fit=crop',
                        'https://images.unsplash.com/photo-1493857671505-72967e2e2764?q=80&w=600&auto=format&fit=crop',
                        'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?q=80&w=600&auto=format&fit=crop',
                        'https://images.unsplash.com/photo-1554118811-1e0d58224f24?q=80&w=600&auto=format&fit=crop',
                        'https://images.unsplash.com/photo-1509042239860-f550ce710b93?q=80&w=600&auto=format&fit=crop',
                    ];
                @endphp

                @foreach($galleries as $gallery)
                <div class="relative group overflow-hidden rounded-xl aspect-square cursor-pointer">
                    <img src="{{ $gallery }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500" alt="Gallery Raga Coffee">
                    <div class="absolute inset-0 bg-[#5D4037]/60 opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center">
                        <i class="fas fa-search-plus text-white text-3xl"></i>
                    </div>
                </div>
                @endforeach
            </div>

        </div>
    </section>

    <!-- ==================== 7. TESTIMONI ==================== -->
    <section class="py-20 bg-[#F8F5F2]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center mb-16">
                <span class="text-[#D4A373] font-semibold uppercase tracking-widest text-sm">Testimoni</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-[#5D4037] mt-2">Apa Kata Pelanggan Kami?</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <!-- Card 1 -->
                <div class="bg-white p-8 rounded-2xl shadow-md hover:shadow-xl transition duration-300 relative">
                    <i class="fas fa-quote-left text-[#D4A373] text-4xl mb-4 opacity-40"></i>
                    <p class="text-[#5D4037]/80 leading-relaxed mb-6">"Kopi di Raga Coffee benar-benar premium! Rasanya smooth dan aromanya bikin betah duduk lama di sini. Tempatnya juga aesthetic banget."</p>
                    <div class="flex items-center gap-4">
                        <img src="https://i.pravatar.cc/100?img=1" class="w-12 h-12 rounded-full object-cover border-2 border-[#D4A373]" alt="Avatar">
                        <div>
                            <h4 class="font-bold text-[#5D4037]">Andi Pratama</h4>
                            <p class="text-sm text-[#5D4037]/60">Freelancer</p>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="bg-white p-8 rounded-2xl shadow-md hover:shadow-xl transition duration-300 relative">
                    <i class="fas fa-quote-left text-[#D4A373] text-4xl mb-4 opacity-40"></i>
                    <p class="text-[#5D4037]/80 leading-relaxed mb-6">"Saya suka banget Matcha Latte-nya. Harganya terjangkau tapi kualitasnya tidak main-main. Pelayanan baristanya juga ramah."</p>
                    <div class="flex items-center gap-4">
                        <img src="https://i.pravatar.cc/100?img=5" class="w-12 h-12 rounded-full object-cover border-2 border-[#D4A373]" alt="Avatar">
                        <div>
                            <h4 class="font-bold text-[#5D4037]">Siti Rahma</h4>
                            <p class="text-sm text-[#5D4037]/60">Mahasiswa</p>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="bg-white p-8 rounded-2xl shadow-md hover:shadow-xl transition duration-300 relative">
                    <i class="fas fa-quote-left text-[#D4A373] text-4xl mb-4 opacity-40"></i>
                    <p class="text-[#5D4037]/80 leading-relaxed mb-6">"Tempat nongkrong favorit baru! Wi-Fi kencang, suasana cozy, dan kopinya enak. Sangat recommended buat yang mau kerja sambil ngopi."</p>
                    <div class="flex items-center gap-4">
                        <img src="https://i.pravatar.cc/100?img=12" class="w-12 h-12 rounded-full object-cover border-2 border-[#D4A373]" alt="Avatar">
                        <div>
                            <h4 class="font-bold text-[#5D4037]">Budi Santoso</h4>
                            <p class="text-sm text-[#5D4037]/60">Digital Marketer</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

        <!-- ==================== 8. FOOTER ==================== -->
    <footer id="contact" class="bg-[#4E342E] text-[#D7CCC8] pt-16 pb-8 relative overflow-hidden">
        <!-- Decoration Background -->
        <div class="absolute top-0 right-0 w-64 h-64 bg-[#D4A373]/5 rounded-full blur-3xl"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
                
                <!-- Brand & Sosmed -->
                <div class="col-span-1 lg:col-span-1">
                    <h2 class="text-2xl font-bold italic font-serif text-[#F8F5F2] mb-4">RagaCoffee</h2>
                    <p class="text-sm leading-relaxed mb-6 opacity-80">Temukan kenikmatan kopi berkualitas di setiap tegukan. Hadir untuk melengkapi hari-hari Anda.</p>
                    
                    <!-- Link Media Sosial Resmi -->
                    <div class="flex space-x-4">
                        <!-- Instagram -->
                        <a href="https://www.instagram.com/ragacoffee_?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" target="_blank" rel="noopener noreferrer" 
                           class="w-10 h-10 rounded-full bg-[#D7CCC8]/20 flex items-center justify-center text-[#F8F5F2] hover:bg-[#D4A373] hover:text-[#4E342E] transition duration-300 transform hover:scale-110">
                            <i class="fab fa-instagram text-lg"></i>
                        </a>
                        
                        <!-- TikTok -->
                        <a href="https://www.tiktok.com/@ragacoffee_?is_from_webapp=1&sender_device=pc" target="_blank" rel="noopener noreferrer" 
                           class="w-10 h-10 rounded-full bg-[#D7CCC8]/20 flex items-center justify-center text-[#F8F5F2] hover:bg-[#D4A373] hover:text-[#4E342E] transition duration-300 transform hover:scale-110">
                            <i class="fab fa-tiktok text-lg"></i>
                        </a>

                        <!-- WhatsApp Utama (Gabungan) -->
                        <a href="https://wa.me/6283197685491" target="_blank" rel="noopener noreferrer" 
                           class="w-10 h-10 rounded-full bg-[#D7CCC8]/20 flex items-center justify-center text-[#F8F5F2] hover:bg-[#25D366] hover:text-white transition duration-300 transform hover:scale-110">
                            <i class="fab fa-whatsapp text-lg"></i>
                        </a>
                    </div>
                </div>

                <!-- Alamat -->
                <div>
                    <h4 class="text-[#F8F5F2] font-bold mb-4 border-b-2 border-[#D4A373]/30 pb-2 inline-block">Alamat</h4>
                    <p class="text-sm opacity-80 leading-relaxed">486G+8JV, Jl. Gajah Mada, Kurahan, Bantul, Kec. Bantul, Kabupaten Bantul, Daerah Istimewa Yogyakarta 55711</p>
                </div>

                <!-- Kontak & Jam Operasional (Update WA) -->
                <div>
                    <h4 class="text-[#F8F5F2] font-bold mb-4 border-b-2 border-[#D4A373]/30 pb-2 inline-block">Hubungi Kami</h4>
                    
                    <div class="space-y-3 text-sm">
                        <!-- Nomor Vinda -->
                        <div class="flex items-start gap-3 opacity-80 hover:opacity-100 transition">
                            <div class="mt-1 bg-[#25D366] w-6 h-6 rounded-full flex items-center justify-center text-[#4E342E] text-xs">
                                <i class="fab fa-whatsapp"></i>
                            </div>
                            <div>
                                <span class="block text-[#F8F5F2] text-xs font-semibold uppercase tracking-wide">Vinda</span>
                                <a href="https://wa.me/6283197685491" target="_blank" class="hover:text-[#D4A373] transition">+62 831-9768-5491</a>
                            </div>
                        </div>

                        <!-- Nomor Opip -->
                        <div class="flex items-start gap-3 opacity-80 hover:opacity-100 transition">
                            <div class="mt-1 bg-[#25D366] w-6 h-6 rounded-full flex items-center justify-center text-[#4E342E] text-xs">
                                <i class="fab fa-whatsapp"></i>
                            </div>
                            <div>
                                <span class="block text-[#F8F5F2] text-xs font-semibold uppercase tracking-wide">Opip</span>
                                <a href="https://wa.me/6289672408990" target="_blank" class="hover:text-[#D4A373] transition">+62 896-7240-8990</a>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t border-[#D7CCC8]/20">
                        <p class="text-sm opacity-80">
                            <strong class="text-[#F8F5F2]">Jam Operasional</strong><br>
                            Senin - Minggu: 18.000 - 00.00 WIB
                        </p>
                    </div>
                </div>

                <!-- Quick Links & Call to Action -->
                <div>
                    <h4 class="text-[#F8F5F2] font-bold mb-4 border-b-2 border-[#D4A373]/30 pb-2 inline-block">Navigasi</h4>
                    <ul class="space-y-2 text-sm opacity-80">
                        <li><a href="#" class="hover:text-[#D4A373] transition duration-300 flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-[#D4A373]"></i> Beranda</a></li>
                        <li><a href="#about" class="hover:text-[#D4A373] transition duration-300 flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-[#D4A373]"></i> Tentang Kami</a></li>
                        <li><a href="#menu" class="hover:text-[#D4A373] transition duration-300 flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-[#D4A373]"></i> Menu</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-[#D4A373] transition duration-300 flex items-center gap-2"><i class="fas fa-lock text-[10px] text-[#D4A373]"></i> Login Staff</a></li>
                    </ul>
                </div>
            </div>

            <!-- Copyright -->
            <div class="border-t border-[#D7CCC8]/20 pt-8 text-center text-sm opacity-70 flex flex-col sm:flex-row justify-between items-center">
                <p>&copy; {{ date('Y') }} Raga Coffee. All Rights Reserved.</p>
                <p class="mt-2 sm:mt-0">Built with <i class="fas fa-heart text-[#D4A373]"></i> for Coffee Lovers.</p>
            </div>

        </div>
    </footer>

    <!-- ==================== JAVASCRIPT UNTUK MOBILE MENU ==================== -->
    <script>
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');

        if (mobileMenuBtn && mobileMenu) {
            mobileMenuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
                // Ganti ikon burger menjadi close (opsional)
                const icon = mobileMenuBtn.querySelector('i');
                if (mobileMenu.classList.contains('hidden')) {
                    icon.classList.remove('fa-times');
                    icon.classList.add('fa-bars');
                } else {
                    icon.classList.remove('fa-bars');
                    icon.classList.add('fa-times');
                }
            });
        }
    </script>
</body>
</html>