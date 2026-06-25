@extends('layouts.app')
@section('title', 'Ajukan Izin / Sakit')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
    <form action="{{ route('siswa.izin.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="space-y-6">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Jenis Pengajuan</label>
                <select name="jenis" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-green-500">
                    <option value="izin">Izin (Ada Keperluan)</option>
                    <option value="sakit">Sakit (Butuh Istirahat)</option>
                </select>
            </div>

            {{-- 
                Catatan: Bagian Tanggal Mulai & Selesai saya biarkan agar tampilan tidak rusak, 
                tapi di database saat ini kita menggunakan created_at otomatis.
            --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Dari Tanggal</label>
                    <input type="date" name="tanggal_mulai" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-green-500" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Sampai Tanggal</label>
                    <input type="date" name="tanggal_selesai" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-green-500" required>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Alasan / Keterangan</label>
                <textarea name="keterangan" rows="3" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-green-500" placeholder="Jelaskan alasan Anda..." required></textarea>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Unggah Bukti (Foto Surat)</label>
                {{-- PERBAIKAN: name diubah dari 'bukti_foto' menjadi 'foto' agar sesuai dengan Controller --}}
                <input type="file" name="foto" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100">
            </div>

            <button type="submit" class="w-full bg-green-600 text-white py-4 rounded-xl font-bold shadow-lg hover:bg-green-700 transition">
                KIRIM PENGAJUAN
            </button>
        </div>
    </form>
</div>
@endsection