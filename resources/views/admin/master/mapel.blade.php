@extends('layouts.app')

@section('title', 'Data Mata Pelajaran')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    {{-- KIRI: FORM TAMBAH MAPEL --}}
    <div class="col-span-1">
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold text-gray-800 mb-4 border-b border-gray-100 pb-2">Tambah Mapel Baru</h3>
            
            <form action="{{ route('admin.mapel.store') }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Kode Mapel</label>
                        <input type="text" name="kode_mapel" placeholder="Contoh: MTK" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2 outline-none focus:ring-2 focus:ring-green-500 uppercase">
                        @error('kode_mapel') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Nama Mata Pelajaran</label>
                        <input type="text" name="nama_mapel" placeholder="Contoh: Matematika" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2 outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    <button type="submit" class="w-full bg-green-600 text-white font-bold py-3 rounded-xl hover:bg-green-700 transition shadow-lg shadow-green-100 mt-2">
                        <i class="fas fa-save mr-2"></i> Simpan Mapel
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- KANAN: TABEL DAFTAR MAPEL --}}
    <div class="col-span-1 md:col-span-2">
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                <h3 class="text-lg font-bold text-gray-800">Daftar Mata Pelajaran</h3>
                <span class="bg-green-100 text-green-700 py-1 px-3 rounded-full text-xs font-bold">{{ count($mapels) }} Mapel</span>
            </div>
            <div class="overflow-x-auto p-4">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider rounded-xl">
                        <tr>
                            <th class="px-4 py-3 font-bold rounded-l-xl">No</th>
                            <th class="px-4 py-3 font-bold">Kode</th>
                            <th class="px-4 py-3 font-bold">Nama Mata Pelajaran</th>
                            <th class="px-4 py-3 font-bold text-center rounded-r-xl">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($mapels as $index => $m)
                        <tr class="hover:bg-green-50/50 transition">
                            <td class="px-4 py-3 text-sm text-gray-600">{{ $index + 1 }}</td>
                            <td class="px-4 py-3 font-mono text-sm font-bold text-green-600">{{ $m->kode_mapel }}</td>
                            <td class="px-4 py-3 text-sm font-semibold text-gray-800">{{ $m->nama_mapel }}</td>
                            <td class="px-4 py-3 text-center">
                                <form action="{{ route('admin.mapel.destroy', $m->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus mapel ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="h-8 w-8 bg-red-50 text-red-500 rounded-lg flex items-center justify-center hover:bg-red-500 hover:text-white transition m-auto" title="Hapus">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-gray-400 italic">Belum ada mata pelajaran.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection