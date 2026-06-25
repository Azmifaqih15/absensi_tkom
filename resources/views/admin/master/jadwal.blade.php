@extends('layouts.app')

@section('title', 'Manajemen Jadwal Pelajaran')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- KIRI: FORM TAMBAH JADWAL --}}
    <div class="col-span-1">
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 sticky top-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 border-b border-gray-100 pb-2">Tambah Jadwal Baru</h3>
            
            <form action="{{ route('admin.jadwal.store') }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Hari</label>
                        <select name="hari" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2 outline-none focus:ring-2 focus:ring-green-500">
                            <option value="">-- Pilih Hari --</option>
                            <option value="Senin">Senin</option>
                            <option value="Selasa">Selasa</option>
                            <option value="Rabu">Rabu</option>
                            <option value="Kamis">Kamis</option>
                            <option value="Jumat">Jumat</option>
                            <option value="Sabtu">Sabtu</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Kelas</label>
                        <select name="kelas_id" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2 outline-none focus:ring-2 focus:ring-green-500">
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($kelas as $k)
                                <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Mata Pelajaran</label>
                        <select name="mata_pelajaran_id" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2 outline-none focus:ring-2 focus:ring-green-500">
                            <option value="">-- Pilih Mapel --</option>
                            @foreach($mapels as $m)
                                <option value="{{ $m->id }}">{{ $m->kode_mapel }} - {{ $m->nama_mapel }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- PERBAIKAN: MENAMBAHKAN INPUT GURU PENGAJAR AGAR TIDAK ERROR NOT NULL --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Guru Pengajar</label>
                        <input type="text" name="guru_pengajar" required placeholder="Masukkan nama guru..." class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2 outline-none focus:ring-2 focus:ring-green-500">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Jam Mulai</label>
                            <input type="time" name="jam_mulai" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2 outline-none focus:ring-2 focus:ring-green-500">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Jam Selesai</label>
                            <input type="time" name="jam_selesai" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2 outline-none focus:ring-2 focus:ring-green-500">
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-green-600 text-white font-bold py-3 rounded-xl hover:bg-green-700 transition shadow-lg shadow-green-100 mt-4">
                        <i class="fas fa-save mr-2"></i> Simpan Jadwal
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- KANAN: TABEL DAFTAR JADWAL --}}
    <div class="col-span-1 lg:col-span-2">
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="text-lg font-bold text-gray-800">Daftar Jadwal Pelajaran</h3>
                <span class="bg-green-100 text-green-700 py-1 px-3 rounded-full text-xs font-bold">{{ count($jadwals) }} Jadwal Aktif</span>
            </div>
            <div class="overflow-x-auto p-4">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider rounded-xl">
                        <tr>
                            <th class="px-4 py-3 font-bold rounded-l-xl">Hari & Waktu</th>
                            <th class="px-4 py-3 font-bold">Kelas</th>
                            <th class="px-4 py-3 font-bold">Mata Pelajaran & Guru</th>
                            <th class="px-4 py-3 font-bold text-center rounded-r-xl">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($jadwals as $j)
                        <tr class="hover:bg-green-50/50 transition">
                            <td class="px-4 py-3">
                                <span class="font-bold text-gray-800 block">{{ $j->hari }}</span>
                                <span class="text-xs font-mono text-gray-500 bg-gray-100 px-2 py-0.5 rounded">{{ \Carbon\Carbon::parse($j->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($j->jam_selesai)->format('H:i') }}</span>
                            </td>
                            <td class="px-4 py-3 font-bold text-green-600 text-sm">
                                {{ $j->kelas->nama_kelas ?? 'N/A' }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="font-semibold text-gray-800 text-sm block">{{ $j->mapel->nama_mapel ?? 'N/A' }}</span>
                                {{-- MENAMPILKAN NAMA GURU DI TABEL --}}
                                <span class="text-[11px] text-gray-400 bg-gray-50 px-2 py-0.5 rounded border border-gray-100">
                                    <i class="fas fa-chalkboard-teacher mr-1"></i> {{ $j->guru_pengajar ?? 'Guru Belum Ditentukan' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <form action="{{ route('admin.jadwal.destroy', $j->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="h-8 w-8 bg-red-50 text-red-500 rounded-lg flex items-center justify-center hover:bg-red-500 hover:text-white transition m-auto" title="Hapus">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-4 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <i class="far fa-calendar-times text-4xl text-gray-200 mb-3"></i>
                                    <p class="text-gray-400 italic">Belum ada jadwal yang diatur.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection