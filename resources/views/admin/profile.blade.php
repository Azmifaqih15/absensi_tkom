@extends('layouts.app')

@section('title', 'Pengaturan Akun')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
        <div class="mb-6 border-b border-gray-100 pb-4 flex items-center space-x-4">
            <div class="h-16 w-16 bg-green-100 text-green-700 rounded-full flex items-center justify-center text-2xl font-bold border-2 border-green-200 uppercase">
                {{ substr(auth()->user()->name, 0, 1) }}
            </div>
            <div>
                <h3 class="text-xl font-bold text-gray-800">Profil Administrator</h3>
                <p class="text-sm text-gray-500">Perbarui nama, email, atau ganti password Anda di sini.</p>
            </div>
        </div>

        <form action="{{ route('admin.profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 text-red-700 rounded-2xl border border-red-200 shadow-sm">
                    <div class="flex items-center mb-2 text-sm font-bold">
                        <i class="fas fa-exclamation-triangle mr-2"></i> Gagal menyimpan perubahan:
                    </div>
                    <ul class="list-disc pl-5 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="space-y-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Nama Admin</label>
                        <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-green-500" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Email Admin (Untuk Login)</label>
                        <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-green-500" required>
                    </div>
                </div>

                <div class="pt-4 border-t border-gray-100 mt-4">
                    <label class="block text-sm font-bold text-red-600 mb-2">Ganti Password (Opsional)</label>
                    <input type="text" name="password" placeholder="Ketik password baru (Minimal 8 karakter)" class="w-full bg-red-50 border border-red-200 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-red-400 placeholder-red-300">
                    <p class="text-xs text-gray-400 mt-2">* Kosongkan kolom ini jika Anda tidak ingin mengubah password saat ini.</p>
                </div>

                <div class="flex items-center space-x-4 pt-6 border-t border-gray-100 mt-4">
                    <button type="submit" class="bg-green-600 text-white px-8 py-3 rounded-xl font-bold shadow-lg shadow-green-100 hover:bg-green-700 transition">
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection