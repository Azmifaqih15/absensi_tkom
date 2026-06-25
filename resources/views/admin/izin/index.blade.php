@extends('layouts.app')

@section('title', 'Verifikasi Izin & Sakit')

@section('content')
<div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
    <h3 class="font-bold text-gray-800 text-xl mb-6">Daftar Pengajuan Siswa</h3>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-gray-50 text-gray-400 text-xs uppercase">
                    <th class="px-6 py-4">Siswa</th>
                    <th class="px-6 py-4">Jenis</th>
                    <th class="px-6 py-4">Tanggal Pengajuan</th>
                    <th class="px-6 py-4">Bukti</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($izins as $i)
                <tr>
                    <td class="px-6 py-4">
                        <p class="font-bold text-gray-800">{{ $i->siswa->nama_lengkap }}</p>
                        <p class="text-xs text-gray-500">{{ $i->siswa->kelas->nama_kelas }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $i->jenis == 'sakit' ? 'bg-red-50 text-red-600' : 'bg-yellow-50 text-yellow-600' }}">
                            {{ strtoupper($i->jenis) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        {{ $i->created_at->translatedFormat('d F Y') }}
                    </td>
                    <td class="px-6 py-4">
                        @if($i->foto_surat)
                            <a href="{{ asset('storage/'.$i->foto_surat) }}" target="_blank" class="text-blue-600 hover:underline text-sm font-bold">
                                <i class="fas fa-image mr-1"></i> Lihat Foto
                            </a>
                        @else
                            <span class="text-gray-400 text-xs italic">Tanpa Bukti</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        @if($i->status_persetujuan == 'pending')
                            <span class="text-yellow-600 font-bold animate-pulse text-xs uppercase">Menunggu</span>
                        @elseif($i->status_persetujuan == 'disetujui')
                            <span class="text-green-600 font-bold text-xs uppercase">Disetujui</span>
                        @else
                            <span class="text-red-600 font-bold text-xs uppercase">Ditolak</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        @if($i->status_persetujuan == 'pending')
                        <div class="flex space-x-2">
                            <form action="{{ route('admin.izin.update', $i->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="disetujui">
                                <button class="bg-green-600 text-white px-3 py-1 rounded-lg text-xs font-bold hover:bg-green-700 transition">Setujui</button>
                            </form>
                            <form action="{{ route('admin.izin.update', $i->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="ditolak">
                                <button class="bg-gray-200 text-gray-700 px-3 py-1 rounded-lg text-xs font-bold hover:bg-gray-300 transition">Tolak</button>
                            </form>
                        </div>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection