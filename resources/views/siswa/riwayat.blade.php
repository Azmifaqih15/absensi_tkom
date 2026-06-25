@extends('layouts.app')

@section('title', 'Riwayat Presensi Saya')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Catatan Kehadiran Harian</h2>
            <p class="text-sm text-gray-500 mt-1">Pantau rekap absensi masuk, pelajaran, dan pulangmu setiap harinya.</p>
        </div>
        <a href="{{ route('siswa.dashboard') }}" class="inline-flex items-center text-sm font-bold text-green-600 bg-green-50 px-4 py-2 rounded-xl hover:bg-green-100 transition">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Dashboard
        </a>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[800px]">
                <thead class="bg-gray-50/80 text-gray-500 text-xs uppercase tracking-widest border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-5 font-bold">Tanggal</th>
                        <th class="px-4 py-5 font-bold text-center border-l border-gray-100 w-32">Absen Masuk</th>
                        <th class="px-4 py-5 font-bold text-center border-l border-gray-100">Absen Mata Pelajaran</th>
                        <th class="px-4 py-5 font-bold text-center border-l border-gray-100 w-32">Absen Pulang</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    
                    @php
                        // Kelompokkan data berdasarkan tanggal yang sama
                        $dataRiwayat = $riwayat instanceof \Illuminate\Pagination\LengthAwarePaginator ? $riwayat->items() : $riwayat;
                        $groupedRiwayat = collect($dataRiwayat)->groupBy(function($item) {
                            return \Carbon\Carbon::parse($item->waktu_absen)->format('Y-m-d');
                        });
                    @endphp

                    @forelse($groupedRiwayat as $tanggal => $absens)
                        @php
                            // Pisahkan data berdasarkan tipenya dalam hari tersebut
                            $masuk = $absens->where('tipe', 'masuk')->first();
                            $pulang = $absens->where('tipe', 'pulang')->first();
                            $mapels = $absens->where('tipe', 'mapel');
                        @endphp

                        <tr class="hover:bg-green-50/30 transition duration-200">
                            
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 rounded-xl bg-green-50 text-green-600 flex items-center justify-center mr-3 shadow-sm border border-green-100">
                                        <i class="far fa-calendar-alt"></i>
                                    </div>
                                    <div>
                                        <p class="font-extrabold text-gray-800 text-sm">
                                            {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d M Y') }}
                                        </p>
                                        <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider mt-0.5">
                                            {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l') }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-4 py-4 text-center border-l border-gray-50">
                                @if($masuk)
                                    <div class="inline-flex flex-col items-center justify-center">
                                        
                                        {{-- SEMBUNYIKAN JAM JIKA STATUSNYA IZIN/SAKIT/ALPHA --}}
                                        @if(in_array(strtolower($masuk->status), ['hadir', 'terlambat']))
                                            <span class="text-sm font-bold text-gray-800 bg-gray-100 px-2 py-0.5 rounded-md mb-1 border border-gray-200">
                                                {{ \Carbon\Carbon::parse($masuk->waktu_absen)->format('H:i') }}
                                            </span>
                                        @endif
                                        
                                        {{-- LOGIKA WARNA STATUS --}}
                                        @if(strtolower($masuk->status) == 'terlambat')
                                            <span class="text-[10px] font-black text-red-600 uppercase tracking-wide bg-red-50 px-2 rounded mt-1">Terlambat</span>
                                        @elseif(strtolower($masuk->status) == 'izin')
                                            <span class="text-xs font-black text-cyan-600 uppercase tracking-wide bg-cyan-50 px-3 py-1 rounded-md border border-cyan-100 shadow-sm">Izin</span>
                                        @elseif(strtolower($masuk->status) == 'sakit')
                                            <span class="text-xs font-black text-yellow-600 uppercase tracking-wide bg-yellow-50 px-3 py-1 rounded-md border border-yellow-100 shadow-sm">Sakit</span>
                                        @elseif(strtolower($masuk->status) == 'alpa' || strtolower($masuk->status) == 'alpha')
                                            <span class="text-xs font-black text-gray-600 uppercase tracking-wide bg-gray-200 px-3 py-1 rounded-md border border-gray-300 shadow-sm">Alpha</span>
                                        @else
                                            <span class="text-[10px] font-black text-emerald-600 uppercase tracking-wide bg-emerald-50 px-2 rounded mt-1">Hadir</span>
                                        @endif

                                    </div>
                                @else
                                    <span class="text-gray-300 font-bold">-</span>
                                @endif
                            </td>

                            <td class="px-4 py-4 text-center border-l border-gray-50">
                                @if($mapels->count() > 0)
                                    <div class="flex flex-wrap gap-2 justify-center max-w-[250px] mx-auto">
                                        @foreach($mapels as $mapel)
                                            <div class="flex flex-col items-center bg-green-50 border border-green-100 rounded-lg px-3 py-1.5 shadow-sm">
                                                <span class="text-[11px] font-bold text-green-700">
                                                    {{ $mapel->jadwal->mapel->nama_mapel ?? 'Mapel Tidak Diketahui' }}
                                                </span>
                                                <span class="text-[10px] font-mono text-green-500 mt-0.5">
                                                    <i class="far fa-clock mr-1"></i>{{ \Carbon\Carbon::parse($mapel->waktu_absen)->format('H:i') }} WIB
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-gray-300 font-bold italic text-xs">Belum scan mapel</span>
                                @endif
                            </td>

                            <td class="px-4 py-4 text-center border-l border-gray-50">
                                @if($pulang)
                                    <div class="inline-flex flex-col items-center justify-center bg-orange-50 border border-orange-100 rounded-xl px-3 py-1.5">
                                        <span class="text-sm font-black text-orange-700 font-mono">
                                            {{ \Carbon\Carbon::parse($pulang->waktu_absen)->format('H:i') }}
                                        </span>
                                        <span class="text-[9px] font-bold text-orange-500 uppercase tracking-wider mt-1">Pulang</span>
                                    </div>
                                @else
                                    <span class="text-gray-300 font-bold">-</span>
                                @endif
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-8 py-20 text-center">
                                <div class="inline-flex h-20 w-20 bg-gray-50 text-gray-300 rounded-full items-center justify-center mb-4 text-3xl shadow-inner border border-gray-100">
                                    <i class="fas fa-folder-open"></i>
                                </div>
                                <p class="text-gray-500 font-medium text-lg">Belum ada riwayat presensi yang terekam.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($riwayat->hasPages())
        <div class="p-6 border-t border-gray-50 bg-gray-50/30">
            {{ $riwayat->links() }}
        </div>
        @endif
    </div>
</div>
@endsection