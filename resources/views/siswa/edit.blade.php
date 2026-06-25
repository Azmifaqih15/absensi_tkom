@extends('layouts.app')

@section('title', 'Edit Data Siswa')

@section('content')
<div class="max-w-4xl mx-auto bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Edit Data Siswa: {{ $siswa->nama_lengkap }}</h2>
        <p class="text-gray-500 text-sm mt-1">Ubah informasi data profil atau kredensial akun login siswa bersangkutan.</p>
    </div>
    
    {{-- Menampilkan Error Validasi (Jika Ada) --}}
    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-600 px-6 py-4 rounded-xl mb-6">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.siswa.update', $siswa->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">NIS (Nomor Induk Siswa)</label>
                <input type="text" name="nis" value="{{ old('nis', $siswa->nis) }}" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition" required>
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $siswa->nama_lengkap) }}" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition" required>
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Email (Untuk Login)</label>
                <input type="email" name="email" value="{{ old('email', $siswa->user->email ?? '') }}" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition" required>
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Password Baru <span class="text-xs text-red-500 font-normal">(Kosongkan jika tidak diubah)</span></label>
                <input type="password" name="password" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition" placeholder="••••••••">
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Kelas</label>
                <select name="kelas_id" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition" required>
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}" {{ old('kelas_id', $siswa->kelas_id) == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Jenis Kelamin</label>
                <select name="jk" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition" required>
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="L" {{ old('jk', $siswa->jenis_kelamin) == 'Laki-laki' || old('jk', $siswa->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="P" {{ old('jk', $siswa->jenis_kelamin) == 'Perempuan' || old('jk', $siswa->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>
            
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-gray-700 mb-2">No. WhatsApp (Aktif)</label>
                <input type="text" name="no_wa" value="{{ old('no_wa', $siswa->no_wa_ortu) }}" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition" required>
            </div>
        </div>

        <div class="mt-8 flex items-center gap-4 border-t border-gray-100 pt-6">
            <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-200"><i class="fas fa-save mr-2"></i> Update Data</button>
            <a href="{{ route('admin.siswa') }}" class="bg-gray-100 text-gray-600 px-8 py-3 rounded-xl font-bold hover:bg-gray-200 transition">Batal</a>
        </div>
    </form>
</div>
@endsection