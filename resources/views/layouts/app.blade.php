<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Absensi Digital Sekolah</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 flex h-screen overflow-hidden">

    <aside class="w-64 bg-green-800 text-white flex-shrink-0 hidden md:flex flex-col shadow-xl">
        <div class="p-6 flex items-center space-x-3 border-b border-green-700">
            <!-- LOGO SEKOLAH TANPA BACKGROUND KOTAK PUTIH -->
            <img src="{{ asset('images/logo-smk.png') }}" alt="Logo SMK" class="h-12 w-auto object-contain">
            
            <span class="font-bold text-lg tracking-wider">AL-IRSYAD</span>
        </div>
        
        <nav class="flex-1 mt-6 px-4 space-y-1 overflow-y-auto">
            @if(auth()->user()->role == 'admin')
                <p class="text-xs font-semibold text-green-300 uppercase mb-2 px-4">Menu Admin</p>
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 py-3 px-4 rounded-xl hover:bg-green-700 transition {{ request()->routeIs('admin.dashboard') ? 'bg-green-700' : '' }}">
                    <i class="fas fa-chart-line w-5"></i> <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.siswa') }}" class="flex items-center space-x-3 py-3 px-4 rounded-xl hover:bg-green-700 transition {{ request()->routeIs('admin.siswa*') ? 'bg-green-700' : '' }}">
                    <i class="fas fa-users w-5"></i> <span>Data Siswa</span>
                </a>
                <a href="{{ route('admin.rekap') }}" class="flex items-center space-x-3 py-3 px-4 rounded-xl hover:bg-green-700 transition {{ request()->routeIs('admin.rekap') ? 'bg-green-700' : '' }}">
                    <i class="fas fa-file-invoice w-5"></i> <span>Rekap Absensi</span>
                </a>
                <a href="{{ route('admin.izin.index') }}" class="flex items-center space-x-3 py-3 px-4 rounded-xl hover:bg-green-700 transition {{ request()->routeIs('admin.izin*') ? 'bg-green-700' : '' }}">
                    <i class="fas fa-envelope-open-text w-5"></i> <span>Verifikasi Izin</span>
                </a>
                
                <p class="text-xs font-semibold text-green-300 uppercase mb-2 mt-6 px-4 border-t border-green-700 pt-4">Data Master</p>
                <a href="{{ route('admin.mapel') }}" class="flex items-center space-x-3 py-3 px-4 rounded-xl hover:bg-green-700 transition {{ request()->routeIs('admin.mapel') ? 'bg-green-700' : '' }}">
                    <i class="fas fa-book w-5"></i> <span>Mata Pelajaran</span>
                </a>
                <a href="{{ route('admin.jadwal') }}" class="flex items-center space-x-3 py-3 px-4 rounded-xl hover:bg-green-700 transition {{ request()->routeIs('admin.jadwal') ? 'bg-green-700' : '' }}">
                    <i class="far fa-calendar-alt w-5"></i> <span>Jadwal Pelajaran</span>
                </a>
                
                <p class="text-xs font-semibold text-green-300 uppercase mb-2 mt-6 px-4 border-t border-green-700 pt-4">Pengaturan</p>
                <a href="{{ route('admin.profile') }}" class="flex items-center space-x-3 py-3 px-4 rounded-xl hover:bg-green-700 transition {{ request()->routeIs('admin.profile') ? 'bg-green-700' : '' }}">
                    <i class="fas fa-user-cog w-5"></i> <span>Pengaturan Akun</span>
                </a>

            @else
                <p class="text-xs font-semibold text-green-300 uppercase mb-2 px-4">Menu Siswa</p>
                <a href="{{ route('siswa.dashboard') }}" class="flex items-center space-x-3 py-3 px-4 rounded-xl hover:bg-green-700 transition {{ request()->routeIs('siswa.dashboard') ? 'bg-green-700' : '' }}">
                    <i class="fas fa-fingerprint w-5"></i> <span>Presensi</span>
                </a>
                <a href="{{ route('siswa.riwayat') }}" class="flex items-center space-x-3 py-3 px-4 rounded-xl hover:bg-green-700 transition {{ request()->routeIs('siswa.riwayat') ? 'bg-green-700' : '' }}">
                    <i class="fas fa-history w-5"></i> <span>Riwayat Saya</span>
                </a>
                <a href="{{ route('siswa.izin.create') }}" class="flex items-center space-x-3 py-3 px-4 rounded-xl hover:bg-green-700 transition {{ request()->routeIs('siswa.izin*') ? 'bg-green-700' : '' }}">
                    <i class="fas fa-calendar-plus w-5"></i> <span>Ajukan Izin</span>
                </a>
            @endif
        </nav>

        <div class="p-4 border-t border-green-700">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center space-x-3 py-3 px-4 w-full rounded-xl hover:bg-red-600 transition text-red-300 hover:text-white">
                    <i class="fas fa-sign-out-alt w-5"></i> <span>Keluar Sistem</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 flex flex-col overflow-hidden">
        <header class="bg-white border-b border-gray-200 h-16 flex items-center justify-between px-8 z-10">
            <h2 class="text-xl font-semibold text-gray-800">@yield('title')</h2>
            <div class="flex items-center space-x-4">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-bold text-gray-800 leading-none">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-500 capitalize">{{ auth()->user()->role }}</p>
                </div>
                <div class="h-10 w-10 bg-green-100 rounded-full flex items-center justify-center text-green-800 font-bold border border-green-200 uppercase">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-8">
            @if(session('success'))
                <div class="mb-6 flex items-center p-4 bg-green-50 text-green-700 rounded-2xl border border-green-200 shadow-sm">
                    <i class="fas fa-check-circle mr-3"></i>
                    <p class="text-sm font-medium">{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 flex items-center p-4 bg-red-50 text-red-700 rounded-2xl border border-red-200 shadow-sm">
                    <i class="fas fa-exclamation-triangle mr-3"></i>
                    <p class="text-sm font-medium">{{ session('error') }}</p>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

</body>
</html>