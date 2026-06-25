@extends('layouts.app')

@section('title', 'Data Siswa')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- HEADER & TOMBOL TAMBAH --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Manajemen Data Siswa</h2>
            <p class="text-gray-500 text-sm mt-1">Kelola data profil, NIS, dan penempatan kelas siswa.</p>
        </div>
        {{-- SUDAH DIPERBAIKI MENGGUNAKAN ROUTE --}}
        <a href="{{ route('admin.siswa.create') }}" class="inline-flex items-center justify-center px-6 py-3 bg-green-600 text-white font-semibold rounded-xl hover:bg-green-700 transition shadow-lg shadow-green-200">
            <i class="fas fa-plus mr-2"></i> Tambah Siswa Baru
        </a>
    </div>

    {{-- ALERT NOTIFIKASI SUKSES --}}
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-6 py-4 rounded-2xl flex items-center shadow-sm">
            <i class="fas fa-check-circle text-2xl mr-3"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    {{-- TABEL DATA SISWA --}}
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-100">
                        <th class="px-6 py-4 font-bold text-center w-16">No</th>
                        <th class="px-6 py-4 font-bold">Nama & Akun</th>
                        <th class="px-6 py-4 font-bold">NIS</th>
                        <th class="px-6 py-4 font-bold">Kelas</th>
                        <th class="px-6 py-4 font-bold">L/P</th>
                        <th class="px-6 py-4 font-bold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($siswas as $index => $siswa)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-center text-gray-500 font-medium">
                                {{ $index + 1 }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 flex-shrink-0 bg-green-100 text-green-600 rounded-full flex items-center justify-center font-bold text-lg mr-3">
                                        {{ substr($siswa->nama_lengkap, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-gray-800">{{ $siswa->nama_lengkap }}</div>
                                        <div class="text-xs text-gray-500"><i class="fas fa-envelope mr-1"></i> {{ $siswa->user->email ?? 'Tidak ada email' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-md text-sm font-semibold border border-gray-200">
                                    {{ $siswa->nis }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-medium text-gray-700">
                                @if($siswa->kelas)
                                    <span class="text-emerald-600 bg-emerald-50 px-2 py-1 rounded border border-emerald-100">
                                        <i class="fas fa-layer-group mr-1"></i> {{ $siswa->kelas->nama_kelas }}
                                    </span>
                                @else
                                    <span class="text-red-500 text-sm italic">Belum diatur</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-gray-600 font-medium">
                                {{-- INI SUDAH SAYA PERBAIKI AGAR MEMBACA DATA ASLI --}}
                                {{ $siswa->jenis_kelamin }}
                            </td>
                            <td class="px-6 py-4 text-center space-x-2 flex justify-center">
                                
                                {{-- TOMBOL EDIT SUDAH DIPERBAIKI --}}
                                <a href="{{ route('admin.siswa.edit', $siswa->id) }}" class="h-8 w-8 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center hover:bg-blue-600 hover:text-white transition" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                
                                {{-- TOMBOL HAPUS SUDAH DIPERBAIKI --}}
                                <form action="{{ route('admin.siswa.destroy', $siswa->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data siswa ini? Semua data absensi terkait juga bisa ikut terhapus!');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="h-8 w-8 bg-red-50 text-red-600 rounded-lg flex items-center justify-center hover:bg-red-600 hover:text-white transition" title="Hapus">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                                <div class="text-5xl mb-4 text-gray-200"><i class="fas fa-folder-open"></i></div>
                                <p class="text-lg font-medium">Belum ada data siswa.</p>
                                <p class="text-sm mt-1">Silakan klik tombol "Tambah Siswa Baru" untuk mulai memasukkan data.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection