<?php

namespace App\Http\Controllers;

use App\Models\Izin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IzinController extends Controller
{
    // Form untuk siswa mengajukan izin
    public function create()
    {
        return view('siswa.izin.create');
    }

    // Simpan pengajuan izin
    public function store(Request $request)
    {
        // 1. Validasi Inputan Form (Sudah ditambahkan kalender)
        $request->validate([
            'jenis' => 'required',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'keterangan' => 'required',
            'foto' => 'nullable|image|mimes:jpg,png,jpeg|max:2048' 
        ]);

        $path = null;
        if ($request->hasFile('foto')) {
            // Simpan ke folder public/bukti_izin
            $path = $request->file('foto')->store('bukti_izin', 'public');
        }

        // 2. Simpan ke Database beserta Tanggalnya
        Izin::create([
            'siswa_id' => Auth::user()->siswa->id,
            'jenis' => $request->jenis,
            'tanggal_mulai' => $request->tanggal_mulai,       // SEKARANG DATA TANGGAL DIBAWA!
            'tanggal_selesai' => $request->tanggal_selesai,   // SEKARANG DATA TANGGAL DIBAWA!
            'keterangan' => $request->keterangan,
            'foto_surat' => $path, 
            'status_persetujuan' => 'pending',
        ]);

        return redirect()->route('siswa.dashboard')->with('success', 'Pengajuan izin berhasil dikirim!');
    }
}