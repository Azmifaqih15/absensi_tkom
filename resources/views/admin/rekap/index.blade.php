@extends('layouts.app')

@section('title', 'Rekapitulasi Absensi Harian')

@section('content')
<div class="max-w-7xl mx-auto">
    
    {{-- BAGIAN ATAS: FILTER TANGGAL & TOMBOL EXPORT --}}
    <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 mb-6 flex flex-col md:flex-row md:items-end justify-between gap-4 relative z-20">
        <form action="{{ route('admin.rekap') }}" method="GET" class="flex flex-col sm:flex-row sm:items-end space-y-3 sm:space-y-0 sm:space-x-4">
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Pilih Tanggal Rekap</label>
                <input type="date" name="tanggal" value="{{ $tanggal }}" class="bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-green-500 text-sm font-bold text-gray-700 w-full sm:w-auto cursor-pointer">
            </div>
            <button type="submit" class="bg-green-600 text-white px-6 py-3 rounded-xl font-bold hover:bg-green-700 transition shadow-lg shadow-green-100 flex items-center justify-center">
                <i class="fas fa-filter mr-2"></i> Tampilkan
            </button>
        </form>

        <div class="flex items-center space-x-3 mt-4 md:mt-0 border-t md:border-none border-gray-100 pt-4 md:pt-0 w-full md:w-auto">
            
            {{-- TOMBOL TRIGGER MODAL EXCEL --}}
            <button type="button" onclick="document.getElementById('modalExcel').classList.remove('hidden')" class="flex-1 md:flex-none bg-emerald-500 text-white px-5 py-3 rounded-xl font-bold hover:bg-emerald-600 transition shadow-lg shadow-emerald-100 flex items-center justify-center cursor-pointer">
                <i class="fas fa-file-excel mr-2"></i> Cetak Excel
            </button>
            
            {{-- TOMBOL TRIGGER MODAL PDF --}}
            <button type="button" onclick="document.getElementById('modalPdf').classList.remove('hidden')" class="flex-1 md:flex-none bg-red-500 text-white px-5 py-3 rounded-xl font-bold hover:bg-red-600 transition shadow-lg shadow-red-100 flex items-center justify-center cursor-pointer">
                <i class="fas fa-file-pdf mr-2"></i> Cetak PDF
            </button>

        </div>
    </div>

    {{-- BAGIAN BAWAH: TABEL REKAP BUKU HARIAN --}}
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden relative z-10">
        <div class="p-6 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
            <h3 class="text-lg font-bold text-gray-800">
                Data Kehadiran: <span class="text-green-600">{{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}</span>
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[900px]">
                <thead class="bg-gray-50/80 text-gray-500 text-xs uppercase tracking-widest border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-5 font-bold">Nama Siswa & Kelas</th>
                        <th class="px-4 py-5 font-bold text-center border-l border-gray-100 w-32">Absen Masuk</th>
                        <th class="px-4 py-5 font-bold text-center border-l border-gray-100">Absen Mata Pelajaran</th>
                        <th class="px-4 py-5 font-bold text-center border-l border-gray-100 w-32">Absen Pulang</th>
                        <th class="px-4 py-5 font-bold text-center border-l border-gray-100 bg-gray-50">Akumulasi Izin/Sakit/Alpha</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    
                    @php
                        // Kelompokkan data absensi harian berdasarkan siswa_id
                        $dataAbsensi = $absensis instanceof \Illuminate\Pagination\LengthAwarePaginator ? $absensis->items() : $absensis;
                        $groupedSiswa = collect($dataAbsensi)->groupBy('siswa_id');
                    @endphp

                    @forelse($groupedSiswa as $siswa_id => $absens)
                        @php
                            $infoSiswa = $absens->first()->siswa;
                            $masuk = $absens->where('tipe', 'masuk')->first();
                            $pulang = $absens->where('tipe', 'pulang')->first();
                            $mapels = $absens->where('tipe', 'mapel');
                            
                            // Hitung akumulasi total Izin, Sakit, dan Alpha siswa ini dari keseluruhan database
                            $totalIzin = \App\Models\Absensi::where('siswa_id', $siswa_id)->where('status', 'izin')->count();
                            $totalSakit = \App\Models\Absensi::where('siswa_id', $siswa_id)->where('status', 'sakit')->count();
                            $totalAlpha = \App\Models\Absensi::where('siswa_id', $siswa_id)->whereIn('status', ['alpa', 'alpha'])->count();
                        @endphp

                        <tr class="hover:bg-green-50/30 transition duration-200">
                            
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 rounded-full bg-green-100 text-green-700 flex items-center justify-center mr-3 font-bold border border-green-200 uppercase">
                                        {{ substr($infoSiswa->nama_lengkap ?? 'A', 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-extrabold text-gray-800 text-sm">
                                            {{ $infoSiswa->nama_lengkap ?? 'Siswa Terhapus' }}
                                        </p>
                                        <p class="text-[11px] font-semibold text-gray-400 mt-0.5">
                                            <i class="fas fa-layer-group text-green-500 mr-1"></i> {{ $infoSiswa->kelas->nama_kelas ?? 'Tanpa Kelas' }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-4 py-4 text-center border-l border-gray-50">
                                @if($masuk)
                                    <div class="inline-flex flex-col items-center justify-center">
                                        
                                        {{-- JAM HANYA MUNCUL JIKA HADIR ATAU TERLAMBAT --}}
                                        @if(in_array(strtolower($masuk->status), ['hadir', 'terlambat']))
                                            <span class="text-sm font-bold text-gray-800 bg-gray-100 px-2 py-0.5 rounded-md mb-1 border border-gray-200">
                                                {{ \Carbon\Carbon::parse($masuk->waktu_absen)->format('H:i') }} WIB
                                            </span>
                                        @endif
                                        
                                        {{-- LOGIKA WARNA STATUS (DIPERBESAR JIKA IZIN/SAKIT) --}}
                                        @if(strtolower($masuk->status) == 'terlambat')
                                            <span class="text-[10px] font-black text-red-600 uppercase tracking-wide bg-red-50 px-2 rounded">Terlambat</span>
                                        @elseif(strtolower($masuk->status) == 'izin')
                                            <span class="text-xs font-black text-cyan-600 uppercase tracking-wide bg-cyan-50 px-3 py-1 rounded-md border border-cyan-100 shadow-sm mt-1">Izin</span>
                                        @elseif(strtolower($masuk->status) == 'sakit')
                                            <span class="text-xs font-black text-yellow-600 uppercase tracking-wide bg-yellow-50 px-3 py-1 rounded-md border border-yellow-100 shadow-sm mt-1">Sakit</span>
                                        @elseif(strtolower($masuk->status) == 'alpa' || strtolower($masuk->status) == 'alpha')
                                            <span class="text-xs font-black text-gray-600 uppercase tracking-wide bg-gray-200 px-3 py-1 rounded-md border border-gray-300 shadow-sm mt-1">Alpha</span>
                                        @else
                                            <span class="text-[10px] font-black text-emerald-600 uppercase tracking-wide bg-emerald-50 px-2 rounded">Hadir</span>
                                        @endif

                                    </div>
                                @else
                                    <span class="text-gray-300 font-bold">-</span>
                                @endif
                            </td>

                            <td class="px-4 py-4 text-center border-l border-gray-50">
                                @if($mapels->count() > 0)
                                    <div class="flex flex-wrap gap-2 justify-center max-w-md mx-auto">
                                        @foreach($mapels as $mapel)
                                            <div class="flex flex-col items-center bg-green-50 border border-green-100 rounded-lg px-3 py-1.5 shadow-sm">
                                                <span class="text-[11px] font-bold text-green-700">
                                                    {{ $mapel->jadwal->mapel->nama_mapel ?? 'Mapel Tidak Diketahui' }}
                                                </span>
                                                <span class="text-[10px] font-mono text-green-600 mt-0.5">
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
                                            {{ \Carbon\Carbon::parse($pulang->waktu_absen)->format('H:i') }} WIB
                                        </span>
                                        <span class="text-[9px] font-bold text-orange-500 uppercase tracking-wider mt-0.5">Sudah Pulang</span>
                                    </div>
                                @else
                                    <span class="text-gray-300 font-bold">-</span>
                                @endif
                            </td>

                            <td class="px-4 py-4 text-center border-l border-gray-50 bg-gray-50/50 w-72">
                                <div class="flex items-center justify-center gap-2">
                                    <div class="bg-cyan-50 border border-cyan-200 px-2 py-1.5 rounded-xl flex items-center space-x-1.5 shadow-sm min-w-[60px] justify-center">
                                        <span class="text-cyan-600"><i class="fas fa-envelope text-[10px]"></i></span>
                                        <div class="text-left leading-none">
                                            <span class="block text-[8px] font-black text-cyan-600 uppercase tracking-wide">Izin</span>
                                            <span class="text-xs font-black text-cyan-800">{{ $totalIzin }}x</span>
                                        </div>
                                    </div>

                                    <div class="bg-yellow-50 border border-yellow-200 px-2 py-1.5 rounded-xl flex items-center space-x-1.5 shadow-sm min-w-[60px] justify-center">
                                        <span class="text-yellow-600"><i class="fas fa-medkit text-[10px]"></i></span>
                                        <div class="text-left leading-none">
                                            <span class="block text-[8px] font-black text-yellow-600 uppercase tracking-wide">Sakit</span>
                                            <span class="text-xs font-black text-yellow-800">{{ $totalSakit }}x</span>
                                        </div>
                                    </div>
                                    
                                    <div class="bg-red-50 border border-red-200 px-2 py-1.5 rounded-xl flex items-center space-x-1.5 shadow-sm min-w-[60px] justify-center">
                                        <span class="text-red-500"><i class="fas fa-times-circle text-[10px]"></i></span>
                                        <div class="text-left leading-none">
                                            <span class="block text-[8px] font-black text-red-500 uppercase tracking-wide">Alpha</span>
                                            <span class="text-xs font-black text-red-700">{{ $totalAlpha }}x</span>
                                        </div>
                                    </div>
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-8 py-20 text-center">
                                <div class="inline-flex h-20 w-20 bg-gray-50 text-gray-300 rounded-full items-center justify-center mb-4 text-3xl shadow-inner border border-gray-100">
                                    <i class="fas fa-calendar-times"></i>
                                </div>
                                <p class="text-gray-500 font-medium text-lg">Tidak ada data absensi pada tanggal ini.</p>
                                <p class="text-gray-400 text-sm mt-1">Silakan pilih tanggal lain melalui filter di atas.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($absensis instanceof \Illuminate\Pagination\LengthAwarePaginator && $absensis->hasPages())
        <div class="p-6 border-t border-gray-50 bg-gray-50/30">
            {{ $absensis->appends(request()->query())->links() }}
        </div>
        @endif
    </div>

    {{-- MODAL CETAK EXCEL DINAMIS --}}
    <div id="modalExcel" class="fixed inset-0 z-50 hidden bg-gray-900/60 backdrop-blur-sm flex items-center justify-center transition-all duration-300">
        <div class="bg-white p-6 rounded-3xl shadow-xl w-full max-w-md border border-gray-100 relative transform transition-all">
            <div class="flex justify-between items-center mb-5">
                <div class="flex items-center space-x-3">
                    <div class="h-10 w-10 bg-emerald-50 text-emerald-500 flex items-center justify-center rounded-xl text-xl">
                        <i class="fas fa-file-excel"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">Cetak Rekap Excel</h3>
                </div>
                <button type="button" onclick="document.getElementById('modalExcel').classList.add('hidden')" class="text-gray-400 hover:text-emerald-500 transition cursor-pointer">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <form action="{{ route('admin.export.excel') }}" method="GET">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Dari Tanggal</label>
                        <input type="date" name="tgl_awal" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-emerald-500 font-medium text-gray-700">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Sampai Tanggal</label>
                        <input type="date" name="tgl_akhir" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-emerald-500 font-medium text-gray-700">
                    </div>
                    <button type="submit" onclick="setTimeout(() => document.getElementById('modalExcel').classList.add('hidden'), 500)" class="w-full bg-emerald-500 text-white py-3.5 rounded-xl font-bold shadow-lg shadow-emerald-100 hover:bg-emerald-600 transition mt-2 cursor-pointer">
                        <i class="fas fa-download mr-2"></i> DOWNLOAD EXCEL
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL CETAK PDF DINAMIS --}}
    <div id="modalPdf" class="fixed inset-0 z-50 hidden bg-gray-900/60 backdrop-blur-sm flex items-center justify-center transition-all duration-300">
        <div class="bg-white p-6 rounded-3xl shadow-xl w-full max-w-md border border-gray-100 relative transform transition-all">
            <div class="flex justify-between items-center mb-5">
                <div class="flex items-center space-x-3">
                    <div class="h-10 w-10 bg-red-50 text-red-500 flex items-center justify-center rounded-xl text-xl">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">Cetak Laporan PDF</h3>
                </div>
                <button type="button" onclick="document.getElementById('modalPdf').classList.add('hidden')" class="text-gray-400 hover:text-red-500 transition cursor-pointer">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <form action="{{ route('admin.export.pdf') }}" method="GET">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Dari Tanggal</label>
                        <input type="date" name="tgl_awal" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-red-500 font-medium text-gray-700">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Sampai Tanggal</label>
                        <input type="date" name="tgl_akhir" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-red-500 font-medium text-gray-700">
                    </div>
                    <button type="submit" onclick="setTimeout(() => document.getElementById('modalPdf').classList.add('hidden'), 500)" class="w-full bg-red-500 text-white py-3.5 rounded-xl font-bold shadow-lg shadow-red-100 hover:bg-red-600 transition mt-2 cursor-pointer">
                        <i class="fas fa-download mr-2"></i> DOWNLOAD PDF
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection