@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    <div class="bg-gradient-to-r from-blue-900 to-blue-700 rounded-3xl p-8 text-white shadow-lg relative overflow-hidden">
        <div class="absolute top-[-20%] right-[-10%] w-64 h-64 bg-white opacity-10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-[-20%] left-[-10%] w-40 h-40 bg-white opacity-10 rounded-full blur-2xl"></div>
        
        <div class="relative z-10 flex items-center space-x-6">
            <div class="h-20 w-20 bg-white text-blue-900 rounded-full flex items-center justify-center text-3xl font-black shadow-inner">
                {{ substr(auth()->user()->name, 0, 1) }}
            </div>
            <div>
                <h2 class="text-3xl font-extrabold mb-1">Halo, {{ explode(' ', auth()->user()->name)[0] }}! 👋</h2>
                <p class="text-blue-100 text-lg">Selamat datang di Portal Informasi Kehadiran Siswa.</p>
                <p class="text-sm text-blue-200 mt-2"><i class="fas fa-info-circle mr-1"></i> Absensi harian dilakukan menggunakan mesin Face Recognition di sekolah.</p>
            </div>
        </div>
    </div>

    <div>
        <h3 class="text-lg font-bold text-gray-800 mb-4 px-2">Statistik Kehadiran (Bulan Ini)</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            
            <div class="bg-white p-6 rounded-3xl border border-emerald-100 shadow-sm flex items-center space-x-4">
                <div class="h-14 w-14 bg-emerald-50 text-emerald-600 rounded-full flex items-center justify-center text-2xl">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Hadir</p>
                    <h4 class="text-2xl font-black text-gray-800">{{ $hadir ?? 0 }} <span class="text-sm font-semibold text-gray-500">Hari</span></h4>
                </div>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-red-100 shadow-sm flex items-center space-x-4">
                <div class="h-14 w-14 bg-red-50 text-red-500 rounded-full flex items-center justify-center text-2xl">
                    <i class="fas fa-clock"></i>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Terlambat</p>
                    <h4 class="text-2xl font-black text-gray-800">{{ $terlambat ?? 0 }} <span class="text-sm font-semibold text-gray-500">Hari</span></h4>
                </div>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-cyan-100 shadow-sm flex items-center space-x-4">
                <div class="h-14 w-14 bg-cyan-50 text-cyan-600 rounded-full flex items-center justify-center text-2xl">
                    <i class="fas fa-envelope-open-text"></i>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Surat Izin</p>
                    <h4 class="text-2xl font-black text-gray-800">{{ $izin ?? 0 }} <span class="text-sm font-semibold text-gray-500">Kali</span></h4>
                </div>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-yellow-100 shadow-sm flex items-center space-x-4">
                <div class="h-14 w-14 bg-yellow-50 text-yellow-600 rounded-full flex items-center justify-center text-2xl">
                    <i class="fas fa-medkit"></i>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Sakit</p>
                    <h4 class="text-2xl font-black text-gray-800">{{ $sakit ?? 0 }} <span class="text-sm font-semibold text-gray-500">Kali</span></h4>
                </div>
            </div>

        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
        <a href="{{ route('siswa.riwayat') }}" class="group bg-white p-6 rounded-3xl border border-gray-100 shadow-sm hover:shadow-md transition flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="h-12 w-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-xl group-hover:scale-110 transition">
                    <i class="fas fa-history"></i>
                </div>
                <div>
                    <h4 class="font-bold text-gray-800 text-lg">Cek Riwayat Presensi</h4>
                    <p class="text-sm text-gray-500">Lihat detail absensi harian dan mapel.</p>
                </div>
            </div>
            <i class="fas fa-chevron-right text-gray-300 group-hover:text-blue-600 transition"></i>
        </a>

        <a href="{{ route('siswa.izin.create') }}" class="group bg-white p-6 rounded-3xl border border-gray-100 shadow-sm hover:shadow-md transition flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="h-12 w-12 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center text-xl group-hover:scale-110 transition">
                    <i class="fas fa-file-medical-alt"></i>
                </div>
                <div>
                    <h4 class="font-bold text-gray-800 text-lg">Ajukan Surat Izin/Sakit</h4>
                    <p class="text-sm text-gray-500">Kirim keterangan jika tidak bisa ke sekolah.</p>
                </div>
            </div>
            <i class="fas fa-chevron-right text-gray-300 group-hover:text-purple-600 transition"></i>
        </a>
    </div>

</div>
@endsection