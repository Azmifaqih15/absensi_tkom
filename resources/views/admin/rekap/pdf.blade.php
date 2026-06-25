<!DOCTYPE html>
<html>
<head>
    <title>Laporan Rekapitulasi Kehadiran</title>
    <style>
        /* Mengurangi margin kertas agar area cetak lebih luas */
        @page { margin: 0.5cm; }
        
        body { 
            font-family: Arial, sans-serif; 
            font-size: 8px; /* Dikecilkan lagi agar muat */
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 15px;
        }
        .header h2 {
            margin: 0;
            padding: 0;
            font-size: 14px;
            text-transform: uppercase;
        }
        .header p {
            margin: 3px 0 0 0;
            font-size: 10px;
            color: #666;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 10px;
            table-layout: fixed; /* KUNCI PENTING: Memaksa tabel tidak keluar batas kertas */
            word-wrap: break-word; /* Memaksa teks panjang turun ke bawah */
        }
        th, td { 
            border: 1px solid #333; 
            padding: 3px 2px; /* Padding diminimalkan */
            text-align: center; 
            vertical-align: middle;
            overflow: hidden;
        }
        th { 
            background-color: #e5e7eb; 
            font-weight: bold; 
            text-transform: uppercase; 
            font-size: 7px; /* Font header mapel dibuat sangat kecil */
        }
        .text-left { text-align: left; padding-left: 5px; }
        .text-bold { font-weight: bold; }
        
        /* Warna highlight */
        .bg-hadir { background-color: #ecfdf5; }
        .bg-izin { background-color: #eff6ff; }
        .bg-sakit { background-color: #fefce8; }
        .bg-alpha { background-color: #fef2f2; }
        .bg-mapel { background-color: #f8fafc; }
        .bg-persen { background-color: #f0fdfa; color: #047857; font-weight: 900;}
    </style>
</head>
<body>

    <div class="header">
        <h2>REKAP PRESENSI SMK AL-IRSYAD TEGAL</h2>
        <p>Periode: <strong>{{ $periode }}</strong></p>
    </div>

    <table>
        <thead>
            <tr>
                <th rowspan="2" style="width: 2%;">No</th>
                <th rowspan="2" class="text-left" style="width: 10%;">Nama Siswa</th>
                <th rowspan="2" style="width: 4%;">Kelas</th>
                
                <th colspan="4" style="width: 12%;">Absensi Harian</th>
                
                @if(count($allMapel) > 0)
                    <th colspan="{{ count($allMapel) }}" class="bg-mapel">Absen Tiap Mata Pelajaran</th>
                @endif
                
                <th rowspan="2" style="width: 5%;">Persen<br>Kehadiran</th>
            </tr>
            <tr>
                <th style="width: 3%;">Hadir</th>
                <th style="width: 3%;">Izin</th>
                <th style="width: 3%;">Sakit</th>
                <th style="width: 3%;">Alpha</th>
                
                @foreach($allMapel as $mapel)
                    <th class="bg-mapel" style="font-size: 6px;">{{ $mapel->nama_mapel }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @forelse($rekapData as $data)
                <tr>
                    <td>{{ $no++ }}</td>
                    <td class="text-left text-bold" style="font-size: 9px;">{{ $data['nama_lengkap'] }}</td>
                    <td>{{ $data['kelas'] }}</td>
                    
                    <td class="text-bold bg-hadir">{{ $data['hadir'] > 0 ? $data['hadir'] : '-' }}</td>
                    <td class="text-bold bg-izin">{{ $data['izin'] > 0 ? $data['izin'] : '-' }}</td>
                    <td class="text-bold bg-sakit">{{ $data['sakit'] > 0 ? $data['sakit'] : '-' }}</td>
                    <td class="text-bold bg-alpha">{{ $data['alpha'] > 0 ? $data['alpha'] : '-' }}</td>
                    
                    @foreach($allMapel as $mapel)
                        @php
                            $jmlHadirMapel = $data['rekap_mapel'][$mapel->id] ?? 0;
                        @endphp
                        <td class="text-bold">
                            {{ $jmlHadirMapel > 0 ? $jmlHadirMapel : '-' }}
                        </td>
                    @endforeach
                    
                    <td class="bg-persen">{{ $data['persentase'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ 8 + count($allMapel) }}" style="padding: 15px;">
                        Belum ada data siswa atau absensi pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>