@extends('layouts.app')

@section('title', 'Tambah Data Siswa')

@section('content')
<div class="max-w-4xl mx-auto bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Tambah Data Siswa Baru</h2>
        <p class="text-gray-500 text-sm mt-1">Lengkapi form di bawah ini untuk menambahkan data siswa dan membuat akun login.</p>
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

    <form action="{{ route('admin.siswa.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">NIS (Nomor Induk Siswa)</label>
                <input type="text" name="nis" value="{{ old('nis') }}" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500 transition" required placeholder="Contoh: 2304001">
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500 transition" required placeholder="Nama sesuai ijazah">
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Email (Untuk Login)</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500 transition" required placeholder="siswa@gmail.com">
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Password Login</label>
                <input type="password" name="password" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500 transition" required placeholder="Minimal 8 karakter">
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Kelas</label>
                <select name="kelas_id" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500 transition" required>
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}" {{ old('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Jenis Kelamin</label>
                <select name="jk" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500 transition" required>
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="L" {{ old('jk') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="P" {{ old('jk') == 'P' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>
            
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-gray-700 mb-2">No. WhatsApp (Aktif)</label>
                <input type="text" name="no_wa" value="{{ old('no_wa') }}" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500 transition" required placeholder="Contoh: 08123456789">
            </div>
        </div>

        <div class="mt-8 flex items-center gap-4 border-t border-gray-100 pt-6">
            <button type="submit" class="bg-green-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-green-700 transition shadow-lg shadow-green-200"><i class="fas fa-save mr-2"></i> Simpan Data</button>
            <a href="{{ route('admin.siswa') }}" class="bg-gray-100 text-gray-600 px-8 py-3 rounded-xl font-bold hover:bg-gray-200 transition">Batal</a>
        </div>
    </form>
</div>
@endsection