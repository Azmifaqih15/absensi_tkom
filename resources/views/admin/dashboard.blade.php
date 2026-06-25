@extends('layouts.app')

@section('title', 'Dashboard Admin Utama')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 flex items-center space-x-4">
            <div class="h-14 w-14 bg-green-50 text-green-600 rounded-2xl flex items-center justify-center text-2xl">
                <i class="fas fa-user-graduate"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Siswa</p>
                <h3 class="text-2xl font-bold text-gray-800">{{ $stats['total_siswa'] ?? 0 }}</h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 flex items-center space-x-4">
            <div class="h-14 w-14 bg-green-50 text-green-600 rounded-2xl flex items-center justify-center text-2xl">
                <i class="fas fa-check-double"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Hadir</p>
                <h3 class="text-2xl font-bold text-green-600">{{ $stats['hadir_hari_ini'] ?? 0 }}</h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 flex items-center space-x-4">
            <div class="h-14 w-14 bg-yellow-50 text-yellow-600 rounded-2xl flex items-center justify-center text-2xl">
                <i class="fas fa-envelope-open-text"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Izin Pending</p>
                <h3 class="text-2xl font-bold text-yellow-600">{{ $stats['izin_pending'] ?? 0 }}</h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 flex items-center space-x-4">
            <div class="h-14 w-14 bg-red-50 text-red-600 rounded-2xl flex items-center justify-center text-2xl">
                <i class="fas fa-clock"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Terlambat</p>
                <h3 class="text-2xl font-bold text-red-600">{{ $stats['terlambat_today'] ?? 0 }}</h3>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        <div class="lg:col-span-2 bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-6">
                <h3 class="font-bold text-gray-800 text-lg">Tren Kehadiran Minggu Ini</h3>
                <span class="text-xs font-bold text-green-600 bg-green-50 px-3 py-1 rounded-full uppercase italic">Update Otomatis</span>
            </div>
            <div class="relative h-64">
                <canvas id="attendanceChart"></canvas>
            </div>
        </div>

        <div class="bg-gradient-to-br from-green-600 to-green-800 p-8 rounded-3xl shadow-xl text-white flex flex-col justify-between">
            <div>
                <h3 class="text-xl font-bold mb-2">Pusat Kendali Admin</h3>
                <p class="text-green-100 text-sm opacity-90 leading-relaxed">Gunakan pintasan ini untuk manajemen data siswa dan laporan secara cepat.</p>
            </div>
            <div class="space-y-3 mt-6">
                <a href="{{ route('admin.siswa.create') ?? '#' }}" class="flex items-center justify-between w-full bg-white/10 hover:bg-white/20 p-4 rounded-2xl transition group border border-white/10">
                    <span class="font-semibold text-sm">Tambah Siswa Baru</span>
                    <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition"></i>
                </a>
                <a href="{{ route('admin.rekap') ?? '#' }}" class="flex items-center justify-between w-full bg-white/10 hover:bg-white/20 p-4 rounded-2xl transition group border border-white/10">
                    <span class="font-semibold text-sm">Cetak Rekapitulasi</span>
                    <i class="fas fa-file-pdf text-xs group-hover:translate-x-1 transition"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-8 border-b border-gray-50 flex items-center justify-between">
            <h3 class="font-bold text-gray-800">Log Kehadiran Terakhir</h3>
            <a href="{{ route('admin.rekap') ?? '#' }}" class="text-green-600 text-sm font-bold hover:underline">Semua Aktivitas</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 text-gray-400 text-xs uppercase tracking-widest">
                    <tr>
                        <th class="px-8 py-4">Nama Siswa</th>
                        <th class="px-8 py-4">Tipe</th>
                        <th class="px-8 py-4">Waktu</th>
                        <th class="px-8 py-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($recent_absensi ?? [] as $absen)
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="px-8 py-4">
                            <div class="flex items-center space-x-3">
                                <div class="h-9 w-9 bg-green-100 text-green-700 rounded-full flex items-center justify-center font-bold text-xs uppercase">
                                    {{ substr($absen->siswa->nama_lengkap, 0, 1) }}
                                </div>
                                <p class="font-bold text-gray-800 text-sm">{{ $absen->siswa->nama_lengkap }}</p>
                            </div>
                        </td>
                        <td class="px-8 py-4 text-xs font-semibold text-gray-500 capitalize">{{ $absen->tipe }}</td>
                        <td class="px-8 py-4 text-xs font-mono text-gray-600">{{ \Carbon\Carbon::parse($absen->waktu_absen)->format('H:i') }} WIB</td>
                        <td class="px-8 py-4 text-center">
                            @if($absen->status == 'hadir')
                                <span class="px-3 py-1 bg-green-100 text-green-700 rounded-lg text-[10px] font-black uppercase">Hadir</span>
                            @elseif($absen->status == 'terlambat')
                                <span class="px-3 py-1 bg-red-100 text-red-700 rounded-lg text-[10px] font-black uppercase">Terlambat</span>
                            @else
                                <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-lg text-[10px] font-black uppercase">{{ $absen->status }}</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-8 py-10 text-center text-gray-400 italic text-sm">Belum ada aktivitas terekam.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const ctx = document.getElementById('attendanceChart').getContext('2d');
            
            // 💥 Taktik Anti Error 500: Parsing data dari Controller Laravel
            const dataGrafik = JSON.parse('{!! json_encode($stats["grafik_hadir"] ?? [0, 0, 0, 0, 0]) !!}');
            
            // Mengubah Gradient Grafik ke Hijau (#198754 / RGB 25,135,84)
            let gradient = ctx.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, 'rgba(25, 135, 84, 0.4)');
            gradient.addColorStop(1, 'rgba(25, 135, 84, 0.0)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    // 💥 Hanya Senin sampai Jumat
                    labels: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'],
                    datasets: [{
                        label: 'Siswa Hadir',
                        
                        // 💥 Data dinamis berdasarkan jumlah siswa yang hadir
                        data: dataGrafik,
                        
                        borderColor: '#198754', 
                        backgroundColor: gradient,
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#198754', 
                        pointRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { 
                            beginAtZero: true, 
                            
                            // 💥 MENGUNCI SKALA DARI 0 SAMPAI 100
                            min: 0,
                            max: 100,
                            
                            grid: { borderDash: [5, 5] } 
                        },
                        x: { 
                            grid: { display: false } 
                        }
                    }
                }
            });
        });
    </script>
@endsection