@extends('layouts.app')

@section('title', 'Laporan Kehadiran Bulanan')

@section('content')
<div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 mb-8 no-print">
    <h3 class="font-bold text-gray-800 text-xl mb-6">Filter Laporan</h3>
    <form action="{{ route('admin.laporan') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Pilih Kelas</label>
            <select name="kelas_id" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2 outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">-- Pilih Kelas --</option>
                @foreach($kelas as $k)
                    <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Bulan</label>
            <select name="bulan" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2">
                @for($m=1; $m<=12; $m++)
                    <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                @endfor
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Tahun</label>
            <input type="number" name="tahun" value="{{ $tahun }}" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2">
        </div>
        <div class="flex items-end">
            <button type="submit" class="w-full bg-blue-600 text-white font-bold py-2 rounded-xl hover:bg-blue-700 transition">
                Tampilkan Laporan
            </button>
        </div>
    </form>
</div>

@if(count($laporan) > 0)
<div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-2xl font-black text-gray-800 uppercase tracking-tight">Rekapitulasi Kehadiran</h2>
            <p class="text-gray-500 text-sm">Periode: {{ date('F', mktime(0, 0, 0, $bulan, 1)) }} {{ $tahun }}</p>
        </div>
        <button onclick="window.print()" class="no-print bg-gray-800 text-white px-6 py-2 rounded-xl font-bold text-sm hover:bg-black transition">
            <i class="fas fa-print mr-2"></i> Cetak Laporan
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full border-collapse border border-gray-200">
            <thead>
                <tr class="bg-gray-50">
                    <th class="border border-gray-200 px-4 py-3 text-sm text-gray-700">No</th>
                    <th class="border border-gray-200 px-4 py-3 text-sm text-gray-700 text-left">Nama Siswa</th>
                    <th class="border border-gray-200 px-4 py-3 text-sm text-green-600">H</th>
                    <th class="border border-gray-200 px-4 py-3 text-sm text-orange-600">T</th>
                    <th class="border border-gray-200 px-4 py-3 text-sm text-blue-600">I</th>
                    <th class="border border-gray-200 px-4 py-3 text-sm text-purple-600">S</th>
                    <th class="border border-gray-200 px-4 py-3 text-sm text-red-600">A</th>
                    <th class="border border-gray-200 px-4 py-3 text-sm text-gray-800 font-bold">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($laporan as $index => $row)
                <tr class="text-center hover:bg-gray-50 transition">
                    <td class="border border-gray-200 px-4 py-3 text-sm text-gray-600">{{ $index + 1 }}</td>
                    <td class="border border-gray-200 px-4 py-3 text-sm text-gray-800 font-bold text-left">{{ $row['nama'] }}</td>
                    <td class="border border-gray-200 px-4 py-3 text-sm">{{ $row['hadir'] }}</td>
                    <td class="border border-gray-200 px-4 py-3 text-sm">{{ $row['terlambat'] }}</td>
                    <td class="border border-gray-200 px-4 py-3 text-sm">{{ $row['izin'] }}</td>
                    <td class="border border-gray-200 px-4 py-3 text-sm">{{ $row['sakit'] }}</td>
                    <td class="border border-gray-200 px-4 py-3 text-sm text-red-600 font-bold">{{ $row['alpa'] }}</td>
                    <td class="border border-gray-200 px-4 py-3 text-sm font-black bg-gray-50">
                        {{ array_sum(array_slice($row, 2)) }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="mt-8 grid grid-cols-2 text-xs text-gray-400 italic">
        <p>Keterangan: H (Hadir), T (Terlambat), I (Izin), S (Sakit), A (Alpa)</p>
        <p class="text-right">Dicetak pada: {{ now()->format('d/m/Y H:i') }}</p>
    </div>
</div>
@endif

<style>
    @media print {
        .no-print { display: none !important; }
        body { background: white !important; padding: 0 !important; }
        .bg-white { border: none !important; box-shadow: none !important; }
    }
</style>
@endsection