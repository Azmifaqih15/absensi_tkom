<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login SI-ABSEN - SMK Al-Irsyad Tegal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 h-screen flex flex-col md:flex-row overflow-hidden">

    {{-- KELOMPOK KIRI: LOGO & INFORMASI SEKOLAH --}}
    {{-- Tersembunyi di HP, muncul berdampingan di layar besar --}}
    <aside class="w-full md:w-1/2 bg-[#E6F3EA] flex flex-col items-center justify-center p-12 hidden md:flex relative overflow-hidden">
        <div class="absolute top-[-10%] left-[-10%] w-96 h-96 bg-green-200 rounded-full mix-blend-multiply filter blur-3xl opacity-50"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-96 h-96 bg-green-300 rounded-full mix-blend-multiply filter blur-3xl opacity-50"></div>

        <div class="text-center relative z-10">
            <div class="flex items-center justify-center mb-8">
                <img src="{{ asset('images/logo-smk.png') }}" alt="Logo SMK Al Irsyad" class="w-40 h-auto drop-shadow-lg">
            </div>
            
            <h1 class="text-4xl font-extrabold text-gray-900 leading-tight tracking-tight">SMK AL-IRSYAD <br> TEGAL</h1>
            <p class="text-lg text-green-700 mt-6 max-w-sm mx-auto font-medium">
                Sistem Pengelola Kehadiran Siswa. <br>
            </p>
            
            <div class="flex items-center justify-center space-x-6 mt-12 pt-10 border-t border-green-300/50 w-full max-w-md mx-auto">
                 <div class="flex items-center text-green-800 text-sm font-semibold">
                    <i class="fas fa-envelope mr-2 text-green-600"></i> info@smkalirsyadtegal.sch.id
                 </div>
                 <div class="flex items-center text-green-800 text-sm font-semibold">
                    <i class="fab fa-whatsapp mr-2 text-green-600"></i> (0283) 351000
                 </div>
            </div>
        </div>
    </aside>

    {{-- KELOMPOK KANAN: FORM LOGIN --}}
    <main class="w-full md:w-1/2 bg-white flex flex-col items-center justify-center p-8 h-full relative z-10 shadow-[-20px_0_30px_-15px_rgba(0,0,0,0.05)]">
        <div class="w-full max-w-md bg-white p-2">
            
            <div class="text-center mb-10 pb-6 border-b border-gray-100">
                <div class="md:hidden flex justify-center mb-6">
                    <img src="{{ asset('images/logo-smk.png') }}" alt="Logo SMK Al Irsyad" class="w-24 h-auto drop-shadow-md">
                </div>
                
                <h2 class="text-3xl font-black text-gray-800">Login Sistem</h2>
                <p class="text-sm text-gray-500 mt-2">Selamat datang kembali! Silakan masuk ke akun Anda.</p>
            </div>

            @if (session('status'))
                <div class="mb-4 font-medium text-sm text-green-600 bg-green-50 p-3 rounded-xl border border-green-200">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-bold text-gray-700 mb-2">Email Akun</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400">
                            <i class="fas fa-envelope"></i>
                        </span>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                            placeholder="Masukkan email Anda" 
                            class="w-full pl-11 pr-4 py-4 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-[#16A34A] focus:border-transparent text-gray-800 transition shadow-sm">
                    </div>
                     @error('email')
                        <p class="text-xs text-red-600 mt-2 font-medium"> <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }} </p>
                     @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-bold text-gray-700 mb-2">Password</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400">
                            <i class="fas fa-lock"></i>
                        </span>
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                            placeholder="Masukkan password Anda"
                            class="w-full pl-11 pr-4 py-4 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-[#16A34A] focus:border-transparent text-gray-800 transition shadow-sm">
                    </div>
                     @error('password')
                        <p class="text-xs text-red-600 mt-2 font-medium"> <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }} </p>
                     @enderror
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label for="remember_me" class="flex items-center text-gray-600 cursor-pointer hover:text-gray-900 transition">
                        <input id="remember_me" type="checkbox" name="remember" class="rounded border-gray-300 text-[#16A34A] shadow-sm focus:ring-[#16A34A] h-4 w-4 mr-2 cursor-pointer">
                        <span class="font-medium">Ingat Saya</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="font-bold text-[#16A34A] hover:text-green-800 transition">Lupa Password?</a>
                    @endif
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-[#16A34A] p-4 rounded-xl text-white hover:bg-green-700 transition-all shadow-lg shadow-green-200 flex items-center justify-center group">
                        <span class="block font-bold text-lg mr-2">MASUK SEKARANG</span>
                        <i class="fas fa-arrow-right transform group-hover:translate-x-1 transition-transform"></i>
                    </button>
                </div>
            </form>

            <div class="text-center mt-12 pt-6 border-t border-gray-100">
                 <p class="text-xs text-gray-400 font-medium">
                    &copy; {{ date('Y') }} SMK AL-IRSYAD TEGAL. <br> 
                    <span class="text-gray-300">Sistem Informasi Absensi v1.0</span>
                 </p>
            </div>
        </div>
    </main>

</body>
</html>